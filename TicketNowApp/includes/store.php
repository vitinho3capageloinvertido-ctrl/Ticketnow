<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

/**
 * Camada única de persistência. No modo MySQL, cada arquivo lógico vira um
 * registro JSON em tn_json_store. Isso mantém compatibilidade com o sistema
 * legado e permite migrar automaticamente os arquivos /data na primeira leitura.
 */
function tn_data_path(string $file): string {
    return TN_DATA_DIR . DIRECTORY_SEPARATOR . basename($file);
}

function tn_db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    if (!extension_loaded('pdo_mysql')) {
        throw new RuntimeException('A extensão pdo_mysql do PHP não está habilitada. Ative-a no php.ini do XAMPP.');
    }
    $host = TN_DB_HOST;
    $port = (int)TN_DB_PORT;
    $dbName = TN_DB_NAME;
    $baseDsn = "mysql:host={$host};port={$port};charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 5,
    ];
    try {
        $server = new PDO($baseDsn, TN_DB_USER, TN_DB_PASS, $options);
        $server->exec('CREATE DATABASE IF NOT EXISTS `' . str_replace('`', '``', $dbName) . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        $pdo = new PDO($baseDsn . ';dbname=' . $dbName, TN_DB_USER, TN_DB_PASS, $options);
        $pdo->exec("CREATE TABLE IF NOT EXISTS tn_json_store (
            store_key VARCHAR(120) NOT NULL PRIMARY KEY,
            payload LONGTEXT NOT NULL,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        return $pdo;
    } catch (Throwable $e) {
        error_log('[TicketNow DB] ' . $e->getMessage());
        throw new RuntimeException('Não foi possível conectar ao MySQL do TicketNow. Confira o MySQL no XAMPP e as credenciais em includes/config.php. Detalhe: ' . $e->getMessage(), 0, $e);
    }
}

function tn_read_json(string $file, $fallback = []) {
    $key = basename($file);
    if (TN_USE_MYSQL) {
        $db = tn_db();
        $stmt = $db->prepare('SELECT payload FROM tn_json_store WHERE store_key = ?');
        $stmt->execute([$key]);
        $row = $stmt->fetch();
        if ($row === false) {
            // Migração idempotente: importa o JSON antigo sem sobrescrever dados já existentes.
            $path = tn_data_path($key);
            $legacy = $fallback;
            if (is_file($path)) {
                $raw = file_get_contents($path);
                if ($raw !== false && trim($raw) !== '') {
                    $decoded = json_decode($raw, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) $legacy = $decoded;
                    else error_log('[TicketNow] JSON legado inválido: ' . $path . ' (' . json_last_error_msg() . ')');
                }
            }
            $json = json_encode($legacy, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
            $insert = $db->prepare('INSERT IGNORE INTO tn_json_store (store_key, payload) VALUES (?, ?)');
            $insert->execute([$key, $json]);
            $stmt->execute([$key]);
            $row = $stmt->fetch();
        }
        $data = json_decode((string)($row['payload'] ?? ''), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log('[TicketNow] JSON inválido no MySQL (' . $key . '): ' . json_last_error_msg());
            throw new RuntimeException('Os dados armazenados em ' . $key . ' estão corrompidos. Nenhuma informação foi sobrescrita.');
        }
        return is_array($data) ? $data : $fallback;
    }

    $path = tn_data_path($key);
    if (!is_file($path)) return $fallback;
    $raw = file_get_contents($path);
    if ($raw === false || trim($raw) === '') return $fallback;
    $data = json_decode($raw, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log('[TicketNow] JSON inválido: ' . $path . ' (' . json_last_error_msg() . ')');
        throw new RuntimeException('O arquivo de dados ' . $key . ' está corrompido. Nenhuma informação foi sobrescrita.');
    }
    return is_array($data) ? $data : $fallback;
}

function tn_write_json(string $file, $data): bool {
    $key = basename($file);
    try {
        $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
        if (TN_USE_MYSQL) {
            $stmt = tn_db()->prepare('INSERT INTO tn_json_store (store_key, payload) VALUES (?, ?) ON DUPLICATE KEY UPDATE payload = VALUES(payload)');
            return $stmt->execute([$key, $json]);
        }
        $path = tn_data_path($key);
        if (!is_dir(dirname($path)) && !mkdir(dirname($path), 0775, true) && !is_dir(dirname($path))) {
            throw new RuntimeException('Não foi possível criar o diretório de dados. Verifique as permissões de /data.');
        }
        $tmp = $path . '.tmp.' . bin2hex(random_bytes(6));
        $written = file_put_contents($tmp, $json, LOCK_EX);
        if ($written === false || $written !== strlen($json)) {
            @unlink($tmp);
            throw new RuntimeException('Falha ao gravar o arquivo ' . $key . '. Verifique as permissões de /data.');
        }
        if (!rename($tmp, $path)) {
            @unlink($tmp);
            throw new RuntimeException('Falha ao finalizar a gravação de ' . $key . '.');
        }
        return true;
    } catch (Throwable $e) {
        error_log('[TicketNow persistência] ' . $e->getMessage());
        throw new RuntimeException('Não foi possível salvar os dados (' . $key . '): ' . $e->getMessage(), 0, $e);
    }
}

// Serializa requisições que alteram dados para impedir perda de atualizações
// em operações concorrentes de leitura-modificação-gravação do código legado.
function tn_begin_write_transaction(): void {
    if (!TN_USE_MYSQL) return;
    $db = tn_db();
    $lockName = 'ticketnow_' . substr(hash('sha256', TN_DB_NAME), 0, 40);
    $stmt = $db->prepare('SELECT GET_LOCK(?, 10)');
    $stmt->execute([$lockName]);
    if ((int)$stmt->fetchColumn() !== 1) throw new RuntimeException('O sistema está ocupado salvando outra operação. Tente novamente.');
    register_shutdown_function(static function () use ($db, $lockName): void {
        try { $stmt = $db->prepare('SELECT RELEASE_LOCK(?)'); $stmt->execute([$lockName]); } catch (Throwable $e) { error_log('[TicketNow] Falha ao liberar lock: ' . $e->getMessage()); }
    });
}

function tn_users(): array { return tn_read_json('users.json', []); }
function tn_save_users(array $u): bool { return tn_write_json('users.json', $u); }
function tn_events(): array { return tn_read_json('events.json', []); }
function tn_save_events(array $e): bool { return tn_write_json('events.json', $e); }
function tn_event_meta(): array { return tn_read_json('events-meta.json', ['lastEventId' => 4, 'defaults' => []]); }
function tn_save_event_meta(array $m): bool { return tn_write_json('events-meta.json', $m); }
function tn_archive(): array { return tn_read_json('events-archive.json', []); }
function tn_save_archive(array $a): bool { return tn_write_json('events-archive.json', $a); }
function tn_purchases(): array { return tn_read_json('purchases.json', []); }
function tn_save_purchases(array $p): bool { return tn_write_json('purchases.json', $p); }
function tn_ticket_states(): array { return tn_read_json('ticket-states.json', []); }
function tn_save_ticket_states(array $t): bool { return tn_write_json('ticket-states.json', $t); }
function tn_support(): array { return tn_read_json('support-requests.json', []); }
function tn_save_support(array $s): bool { return tn_write_json('support-requests.json', $s); }
function tn_withdrawals(): array { return tn_read_json('withdrawals.json', []); }
function tn_save_withdrawals(array $w): bool { return tn_write_json('withdrawals.json', $w); }
function tn_sessions(): array { return tn_read_json('sessions.json', []); }
function tn_save_sessions(array $s): bool { return tn_write_json('sessions.json', $s); }
function tn_admin_sessions(): array { return tn_read_json('admin-sessions.json', []); }
function tn_save_admin_sessions(array $s): bool { return tn_write_json('admin-sessions.json', $s); }

function tn_pw_hash(string $password, string $salt): string {
    return hash('sha256', $salt . $password . $salt);
}
function tn_new_user_hash(string $password): array {
    return ['salt' => 'bcrypt', 'passwordHash' => password_hash($password, PASSWORD_DEFAULT)];
}
function tn_verify_user_password(array $user, string $password): bool {
    $hash = (string)($user['passwordHash'] ?? '');
    $salt = (string)($user['salt'] ?? '');
    if ($salt === 'bcrypt' || str_starts_with($hash, '$2y$') || str_starts_with($hash, '$2a$')) return password_verify($password, $hash);
    if (strlen($salt) === 32 && strlen($hash) === 128) {
        $alt = hash('sha256', $salt . $password . $salt);
        if (hash_equals($hash, $alt)) return true;
    }
    return hash_equals($hash, hash('sha256', $salt . $password));
}
function tn_random_token(int $bytes = 32): string { return bin2hex(random_bytes($bytes)); }
function tn_email_valid(string $email): bool { return (bool)filter_var($email, FILTER_VALIDATE_EMAIL); }
function tn_valid_password(string $password): bool {
    if (strlen($password) < 6 || strlen($password) > 128) return false;
    return (bool)preg_match('/[A-Z]/', $password) && (bool)preg_match('/[^a-zA-Z0-9]/', $password);
}
