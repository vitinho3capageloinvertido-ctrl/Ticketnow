<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/store.php';
require_once dirname(__DIR__) . '/includes/events.php';

function tn_json($data, int $status = 200, array $headers = []): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    foreach ($headers as $k => $v) header("$k: $v");
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

set_exception_handler(static function (Throwable $e): void {
    error_log('[TicketNow API] ' . $e->getMessage());
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
    }
    echo json_encode(['error' => 'Falha ao processar ou salvar os dados. ' . $e->getMessage()], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
});

function tn_body(): array {
    $raw = file_get_contents('php://input') ?: '';
    if ($raw === '') return [];
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function tn_cookie(string $name): string {
    return isset($_COOKIE[$name]) ? (string)$_COOKIE[$name] : '';
}

function tn_admin_ok(): bool {
    $token = tn_cookie('ticketnow_admin_session');
    if (!preg_match('/^[a-f0-9]{64}$/', $token)) return false;
    $sessions = tn_admin_sessions();
    $exp = $sessions[$token] ?? null;
    if (!$exp || $exp < time()) {
        if (isset($sessions[$token])) {
            unset($sessions[$token]);
            tn_save_admin_sessions($sessions);
        }
        return false;
    }
    return true;
}

function tn_user_session(): ?array {
    $auth = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if (!preg_match('/^Bearer ([a-f0-9]{64})$/', $auth, $m)) return null;
    $sessions = tn_sessions();
    return $sessions[$m[1]] ?? null;
}

function tn_set_admin_cookie(string $token): void {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    setcookie('ticketnow_admin_session', $token, [
        'expires' => time() + TN_SESSION_HOURS * 3600,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Strict',
        'secure' => $secure,
    ]);
}

function tn_clear_admin_cookie(): void {
    setcookie('ticketnow_admin_session', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
}

// ---- route ----
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($uri, PHP_URL_PATH) ?: '/';
// Aceita /api/xxx tanto na raiz quanto em subpasta
if (preg_match('#/api(/.*)?$#', $path, $m)) {
    $route = '/api' . ($m[1] ?? '');
} else {
    $route = $path;
}
$route = rtrim($route, '/') ?: '/api';
$body = tn_body();

// Todas as rotas POST compartilham um lock no MySQL para evitar sobrescrita
// de dados quando duas operações de gravação acontecem ao mesmo tempo.
if ($method === 'POST' && TN_USE_MYSQL) {
    try { tn_begin_write_transaction(); }
    catch (Throwable $e) { tn_json(['error' => $e->getMessage()], 503); }
}

// GET /api/events
if ($route === '/api/events' && $method === 'GET') {
    tn_json(['events' => tn_public_events()]);
}

// QR SVG simples
if ($route === '/api/tickets/qr.svg' && $method === 'GET') {
    $ticket = $_GET['ticket'] ?? '';
    $chave = $_GET['chave'] ?? '';
    header('Content-Type: image/svg+xml; charset=utf-8');
    $label = htmlspecialchars(substr($ticket, 0, 24), ENT_QUOTES, 'UTF-8');
    echo '<?xml version="1.0" encoding="UTF-8"?><svg xmlns="http://www.w3.org/2000/svg" width="240" height="240"><rect width="100%" height="100%" fill="#fff"/><rect x="20" y="20" width="200" height="200" fill="none" stroke="#111" stroke-width="8"/><text x="120" y="125" text-anchor="middle" font-family="monospace" font-size="12">' . $label . '</text></svg>';
    exit;
}

if (str_starts_with($route, '/api/') && $method !== 'POST') {
    tn_json(['error' => 'Método não permitido.'], 405);
}

// ---- POST routes ----
switch ($route) {
    case '/api/admin/login': {
        $user = (string)($body['username'] ?? '');
        $pass = (string)($body['password'] ?? '');
        if ($user !== TN_ADMIN_USER || $pass !== TN_ADMIN_PASS) {
            tn_json(['error' => 'Usuário ou senha incorretos.'], 401);
        }
        $token = tn_random_token(32);
        $sessions = tn_admin_sessions();
        $sessions[$token] = time() + TN_SESSION_HOURS * 3600;
        tn_save_admin_sessions($sessions);
        tn_set_admin_cookie($token);
        tn_json(['ok' => true]);
    }

    case '/api/admin/logout': {
        $token = tn_cookie('ticketnow_admin_session');
        $sessions = tn_admin_sessions();
        unset($sessions[$token]);
        tn_save_admin_sessions($sessions);
        tn_clear_admin_cookie();
        tn_json(['ok' => true]);
    }

    case '/api/admin/session': {
        tn_json(['ok' => tn_admin_ok()]);
    }

    case '/api/admin/purchases': {
        if (!tn_admin_ok()) tn_json(['error' => 'Acesso restrito ao administrador.'], 401);
        $meta = tn_event_meta();
        $all = [];
        foreach ([1,2,3,4] as $id) {
            $ev = tn_default_event($id, $meta);
            if ($ev) $all[] = ['id' => $ev['id'], 'nome' => $ev['nome'], 'categoria' => $ev['categoria'] ?? 'Shows'];
        }
        foreach (array_merge(tn_events(), tn_archive()) as $ev) {
            $all[] = ['id' => $ev['id'], 'nome' => $ev['nome'] ?? '', 'categoria' => $ev['categoria'] ?? 'Shows'];
        }
        tn_json(['purchases' => tn_purchases(), 'events' => $all]);
    }

    case '/api/admin/withdrawals/list': {
        if (!tn_admin_ok()) tn_json(['error' => 'Acesso permitido apenas ao gerente.'], 401);
        tn_json(['withdrawals' => tn_withdrawals()]);
    }

    case '/api/admin/withdrawals/create': {
        if (!tn_admin_ok()) tn_json(['error' => 'Acesso permitido apenas ao gerente.'], 401);
        $amount = round((float)($body['amount'] ?? 0), 2);
        $account = $body['account'] ?? null;
        if ($amount <= 0 || !is_array($account)) tn_json(['error' => 'Confira o valor e os dados bancários.'], 400);
        $list = tn_withdrawals();
        $entry = [
            'id' => 'TN-SQ-' . strtoupper(bin2hex(random_bytes(8))),
            'amount' => $amount,
            'account' => $account,
            'date' => date('c'),
            'status' => 'SOLICITADO',
        ];
        $list[] = $entry;
        tn_save_withdrawals($list);
        tn_json(['ok' => true, 'withdrawal' => $entry, 'available' => 0], 201);
    }

    case '/api/admin/clients': {
        if (!tn_admin_ok()) tn_json(['error' => 'Acesso restrito ao administrador.'], 401);
        $clients = array_map(function ($u) {
            return [
                'name' => $u['name'] ?? '',
                'email' => $u['email'] ?? '',
                'cpf' => $u['cpf'] ?? '',
            ];
        }, tn_users());
        tn_json(['clients' => $clients]);
    }

    case '/api/admin/events/list': {
        if (!tn_admin_ok()) tn_json(['error' => 'Acesso permitido apenas ao gerente.'], 401);
        $meta = tn_event_meta();
        $list = [];
        foreach ([1,2,3,4] as $id) {
            $ev = tn_default_event($id, $meta);
            if ($ev) $list[] = $ev;
        }
        foreach (tn_events() as $ev) $list[] = $ev;
        tn_json(['events' => $list, 'meta' => $meta]);
    }

    case '/api/admin/events/status': {
        if (!tn_admin_ok()) tn_json(['error' => 'Acesso permitido apenas ao gerente.'], 401);
        $id = (int)($body['id'] ?? 0);
        $status = (string)($body['status'] ?? '');
        if (!in_array($status, ['active', 'inactive'], true)) tn_json(['error' => 'Status inválido.'], 400);
        $meta = tn_event_meta();
        if ($id >= 1 && $id <= 4) {
            $meta['defaults'][(string)$id] = array_merge($meta['defaults'][(string)$id] ?? [], ['status' => $status]);
            tn_save_event_meta($meta);
            tn_json(['ok' => true]);
        }
        $events = tn_events();
        $found = false;
        foreach ($events as &$ev) {
            if ((int)$ev['id'] === $id) { $ev['status'] = $status; $found = true; break; }
        }
        unset($ev);
        if (!$found) tn_json(['error' => 'Evento não encontrado.'], 404);
        tn_save_events($events);
        tn_json(['ok' => true]);
    }

    case '/api/admin/events/delete': {
        if (!tn_admin_ok()) tn_json(['error' => 'Acesso permitido apenas ao gerente.'], 401);
        $id = (int)($body['id'] ?? 0);
        $meta = tn_event_meta();
        if ($id >= 1 && $id <= 4) {
            $meta['defaults'][(string)$id] = array_merge($meta['defaults'][(string)$id] ?? [], ['status' => 'deleted']);
            tn_save_event_meta($meta);
            tn_json(['ok' => true, 'id' => $id]);
        }
        $events = tn_events();
        $keep = [];
        $removed = null;
        foreach ($events as $ev) {
            if ((int)$ev['id'] === $id) $removed = $ev;
            else $keep[] = $ev;
        }
        if (!$removed) tn_json(['error' => 'Evento não encontrado.'], 404);
        $arch = tn_archive();
        $removed['excluidoEm'] = date('c');
        $arch[] = $removed;
        tn_save_archive($arch);
        tn_save_events($keep);
        tn_json(['ok' => true, 'id' => $id]);
    }

    case '/api/admin/events/create':
    case '/api/admin/events/edit': {
        if (!tn_admin_ok()) tn_json(['error' => 'Acesso permitido apenas ao gerente.'], 401);
        $editing = str_ends_with($route, '/edit');
        $nome = trim((string)($body['nome'] ?? ''));
        $local = trim((string)($body['local'] ?? ''));
        $descricao = trim((string)($body['descricao'] ?? ''));
        $dataEvento = trim((string)($body['dataEvento'] ?? ''));
        $abertura = trim((string)($body['abertura'] ?? ''));
        $duracao = trim((string)($body['duracao'] ?? ''));
        $classificacao = trim((string)($body['classificacao'] ?? ''));
        $categoria = trim((string)($body['categoria'] ?? 'Shows'));
        $preco = (float)($body['preco'] ?? 0);
        $precoVip = (float)($body['precoVip'] ?? 0);
        $precoCamarote = (float)($body['precoCamarote'] ?? 0);
        $img = trim((string)($body['img'] ?? $body['imagem'] ?? ''));
        if (strlen($nome) < 3 || strlen($local) < 5 || strlen($descricao) < 20) {
            tn_json(['error' => 'Preencha nome, local e descrição corretamente.'], 400);
        }
        $event = [
            'nome' => $nome,
            'local' => $local,
            'descricao' => $descricao,
            'dataEvento' => $dataEvento,
            'abertura' => $abertura,
            'duracao' => $duracao,
            'classificacao' => $classificacao,
            'categoria' => $categoria,
            'preco' => $preco,
            'img' => $img ?: 'https://i.imgur.com/oIWvEEu.jpeg',
            'maps' => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($local),
            'destaques' => ['Ingressos digitais TicketNow', 'Abertura dos portões às ' . $abertura, 'Local: ' . $local],
            'setores' => ['PISTA' => $preco, 'VIP INTENSE' => $precoVip ?: $preco * 1.5, 'CAMAROTE' => $precoCamarote ?: $preco * 2],
            'status' => 'active',
            'data' => $dataEvento,
        ];
        $meta = tn_event_meta();
        if ($editing) {
            $id = (int)($body['id'] ?? 0);
            if ($id >= 1 && $id <= 4) {
                $meta['defaults'][(string)$id] = array_merge($meta['defaults'][(string)$id] ?? [], $event, ['id' => $id]);
                tn_save_event_meta($meta);
                tn_json(['ok' => true, 'event' => array_merge($event, ['id' => $id])]);
            }
            $events = tn_events();
            $found = false;
            foreach ($events as &$ev) {
                if ((int)$ev['id'] === $id) {
                    $ev = array_merge($ev, $event, ['id' => $id]);
                    $found = true;
                    break;
                }
            }
            unset($ev);
            if (!$found) tn_json(['error' => 'Evento não encontrado.'], 404);
            tn_save_events($events);
            tn_json(['ok' => true, 'event' => array_merge($event, ['id' => $id])]);
        }
        $meta['lastEventId'] = (int)($meta['lastEventId'] ?? 4) + 1;
        $id = $meta['lastEventId'];
        $event['id'] = $id;
        $events = tn_events();
        $events[] = $event;
        tn_save_events($events);
        tn_save_event_meta($meta);
        tn_json(['ok' => true, 'event' => $event], 201);
    }

    case '/api/support': {
        $name = trim((string)($body['name'] ?? ''));
        $email = trim((string)($body['email'] ?? ''));
        $issue = trim((string)($body['issue'] ?? ''));
        $description = trim((string)($body['description'] ?? ''));
        if (strlen($name) < 2 || !tn_email_valid($email) || strlen($description) < 20) {
            tn_json(['error' => 'Preencha o nome, e-mail, assunto e uma descrição de 20 a 3000 caracteres.'], 400);
        }
        $protocol = 'TN-SP-' . strtoupper(bin2hex(random_bytes(4)));
        $list = tn_support();
        $list[] = [
            'protocol' => $protocol,
            'name' => $name,
            'email' => $email,
            'issue' => $issue,
            'description' => $description,
            'date' => date('c'),
        ];
        tn_save_support($list);
        tn_json(['ok' => true, 'protocol' => $protocol], 201);
    }

    case '/api/register': {
        $name = trim((string)($body['name'] ?? ''));
        $email = strtolower(trim((string)($body['email'] ?? '')));
        $cpf = preg_replace('/\D+/', '', (string)($body['cpf'] ?? ''));
        $password = (string)($body['password'] ?? '');
        if (strlen($name) < 2 || !tn_email_valid($email) || strlen($cpf) !== 11 || strlen($password) < 6) {
            tn_json(['error' => 'Confira nome, e-mail, CPF e senha.'], 400);
        }
        $users = tn_users();
        foreach ($users as $u) {
            if (($u['email'] ?? '') === $email || ($u['cpf'] ?? '') === $cpf) {
                tn_json(['error' => 'E-mail ou CPF já cadastrado.'], 409);
            }
        }
        $cred = tn_new_user_hash($password);
        $users[] = [
            'name' => $name,
            'email' => $email,
            'cpf' => $cpf,
            'salt' => $cred['salt'],
            'passwordHash' => $cred['passwordHash'],
        ];
        tn_save_users($users);
        tn_json(['ok' => true], 201);
    }

    case '/api/login': {
        $user = strtolower(trim((string)($body['user'] ?? '')));
        $pass = (string)($body['password'] ?? '');
        $found = null;
        foreach (tn_users() as $u) {
            if (($u['email'] ?? '') === $user || ($u['cpf'] ?? '') === $user) { $found = $u; break; }
        }
        if (!$found || !tn_verify_user_password($found, $pass)) {
            // Também tenta usuários antigos com senha conhecida de demonstração
            if ($found && isset($found['passwordHash']) && strlen((string)$found['salt']) === 32) {
                // permite redefinir na prática pedindo novo cadastro; falha padrão
            }
            tn_json(['error' => 'E-mail, CPF ou senha incorretos.'], 401);
        }
        $token = tn_random_token(32);
        $sessions = tn_sessions();
        $sessions[$token] = [
            'name' => $found['name'],
            'email' => $found['email'],
            'cpf' => $found['cpf'],
        ];
        tn_save_sessions($sessions);
        tn_json([
            'name' => $found['name'],
            'email' => $found['email'],
            'cpf' => $found['cpf'],
            'token' => $token,
        ]);
    }

    case '/api/logout': {
        $auth = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (preg_match('/^Bearer ([a-f0-9]{64})$/', $auth, $m)) {
            $sessions = tn_sessions();
            unset($sessions[$m[1]]);
            tn_save_sessions($sessions);
        }
        tn_json(['ok' => true]);
    }

    case '/api/tickets/list': {
        $session = tn_user_session();
        if (!$session) tn_json(['error' => 'Faça login para ver seus ingressos.'], 401);
        $email = $session['email'];
        $mine = array_values(array_filter(tn_purchases(), function ($p) use ($email) {
            $owner = $p['ownerEmail'] ?? ($p['cliente']['email'] ?? '');
            return strtolower((string)$owner) === strtolower($email);
        }));
        tn_json(['tickets' => $mine]);
    }

    case '/api/tickets/create': {
        $session = tn_user_session();
        if (!$session) tn_json(['error' => 'Faça login para comprar.'], 401);
        $eventoId = (int)($body['evento'] ?? $body['eventoId'] ?? 0);
        $setor = trim((string)($body['setor'] ?? 'PISTA'));
        $qtd = max(1, (int)($body['qtd'] ?? 1));
        $ev = tn_find_event($eventoId);
        if (!$ev) tn_json(['error' => 'Evento não encontrado.'], 404);
        $preco = (float)(($ev['setores'][$setor] ?? null) ?: $ev['preco'] ?? 0);
        $total = round($preco * $qtd, 2);
        $pedido = 'TN-' . strtoupper(bin2hex(random_bytes(6)));
        $ticketId = $pedido . '-1';
        $qrKey = tn_random_token(16);
        $purchase = [
            'pedido' => $pedido,
            'checkoutId' => $pedido,
            'evento' => $eventoId,
            'eventoNome' => $ev['nome'] ?? '',
            'setor' => $setor,
            'qtd' => $qtd,
            'totalCompra' => $total,
            'status' => 'CONFIRMADO',
            'compradoEm' => date('c'),
            'ownerEmail' => $session['email'],
            'cliente' => ['name' => $session['name'], 'email' => $session['email'], 'cpf' => $session['cpf']],
            'ticketId' => $ticketId,
            'qrKey' => $qrKey,
            'eventoResumo' => ['data' => $ev['data'] ?? '', 'local' => $ev['local'] ?? ''],
        ];
        $purchases = tn_purchases();
        $purchases[] = $purchase;
        tn_save_purchases($purchases);
        $states = tn_ticket_states();
        $states[$ticketId] = ['codigo' => $ticketId, 'ownerEmail' => $session['email'], 'qrKey' => $qrKey, 'usedAt' => null, 'version' => 1];
        tn_save_ticket_states($states);
        tn_json(['ok' => true, 'purchase' => $purchase], 201);
    }

    case '/api/tickets/verify': {
        $ticketId = (string)($body['ticketId'] ?? '');
        $chave = (string)($body['chave'] ?? '');
        $states = tn_ticket_states();
        $state = $states[$ticketId] ?? null;
        if (!$state || !hash_equals((string)($state['qrKey'] ?? ''), $chave)) {
            tn_json(['valid' => false, 'error' => 'Ingresso não encontrado ou QR inválido.'], 404);
        }
        $purchase = null;
        foreach (tn_purchases() as $p) {
            if (($p['ticketId'] ?? '') === $ticketId || ($p['pedido'] ?? '') === $ticketId) { $purchase = $p; break; }
        }
        $ev = $purchase ? tn_find_event((int)($purchase['evento'] ?? 0)) : null;
        tn_json([
            'valid' => true,
            'used' => !empty($state['usedAt']),
            'usedAt' => $state['usedAt'] ?? null,
            'evento' => $purchase['eventoNome'] ?? ($ev['nome'] ?? 'Evento'),
            'setor' => $purchase['setor'] ?? '',
            'ticketId' => $ticketId,
            'data' => $ev['data'] ?? ($purchase['eventoResumo']['data'] ?? ''),
            'local' => $ev['local'] ?? ($purchase['eventoResumo']['local'] ?? ''),
        ]);
    }

    case '/api/admin/tickets/checkin': {
        if (!tn_admin_ok()) tn_json(['error' => 'Apenas o gerente pode validar a entrada.'], 401);
        $ticketId = (string)($body['ticketId'] ?? '');
        $chave = (string)($body['chave'] ?? '');
        $states = tn_ticket_states();
        $state = $states[$ticketId] ?? null;
        if (!$state || !hash_equals((string)($state['qrKey'] ?? ''), $chave)) {
            tn_json(['error' => 'Ingresso não encontrado.'], 404);
        }
        if (!empty($state['usedAt'])) tn_json(['error' => 'Este ingresso já foi utilizado.'], 409);
        $states[$ticketId]['usedAt'] = date('c');
        tn_save_ticket_states($states);
        tn_json(['ok' => true, 'usedAt' => $states[$ticketId]['usedAt']]);
    }

    case '/api/tickets/cancel': {
        $session = tn_user_session();
        if (!$session) tn_json(['error' => 'Faça login.'], 401);
        $ticketId = (string)($body['ticketId'] ?? $body['pedido'] ?? '');
        $purchases = tn_purchases();
        $found = false;
        foreach ($purchases as &$p) {
            $owner = strtolower((string)($p['ownerEmail'] ?? ($p['cliente']['email'] ?? '')));
            if ($owner === strtolower($session['email']) && (($p['ticketId'] ?? '') === $ticketId || ($p['pedido'] ?? '') === $ticketId)) {
                $p['status'] = 'CANCELADO';
                $found = true;
                break;
            }
        }
        unset($p);
        if (!$found) tn_json(['error' => 'Ingresso não encontrado.'], 404);
        tn_save_purchases($purchases);
        tn_json(['ok' => true]);
    }

    case '/api/recovery/request':
    case '/api/recovery/verify':
    case '/api/recovery/reset': {
        tn_json(['error' => 'Recuperação de senha por e-mail não configurada neste ambiente PHP. Cadastre-se novamente ou peça ao administrador.'], 501);
    }

    default:
        tn_json(['error' => 'Rota não encontrada: ' . $route], 404);
}
