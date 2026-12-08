<?php
declare(strict_types=1);

function tn_event_defaults(): array {
    return [
        1 => [
            'id' => 1, 'nome' => 'SHOW NACIONAL', 'data' => '20 SET', 'local' => 'JD EUROPA - SP',
            'preco' => 89.9, 'classificacao' => '+16', 'duracao' => '8 horas', 'abertura' => '20:00',
            'img' => 'https://i.imgur.com/oIWvEEu.jpeg',
            'maps' => 'https://www.google.com/maps/search/?api=1&query=Jardim+Europa+Sao+Paulo',
            'descricao' => 'Uma noite especial com grandes atrações nacionais, estrutura completa e experiência pensada para o público que quer viver o show de perto.',
            'destaques' => ['Show com atrações nacionais', 'Estrutura completa para o público', 'Abertura dos portões às 20:00'],
            'dataEvento' => '2026-09-20', 'categoria' => 'Shows',
            'setores' => ['PISTA' => 89.9, 'VIP INTENSE' => 134.85, 'CAMAROTE' => 179.8],
        ],
        2 => [
            'id' => 2, 'nome' => 'STAND UP COMEDY', 'data' => '22 SET', 'local' => 'PINHEIROS - SP',
            'preco' => 89.9, 'classificacao' => '+10', 'duracao' => '3 horas', 'abertura' => '18:00',
            'img' => 'https://i.imgur.com/hUmnZBS.jpeg',
            'maps' => 'https://www.google.com/maps/search/?api=1&query=Pinheiros+Sao+Paulo',
            'descricao' => 'Uma noite leve e divertida para reunir amigos, rir e aproveitar uma programação de humor em um ambiente descontraído.',
            'destaques' => ['Humor e entretenimento ao vivo', 'Programação para curtir com amigos', 'Abertura dos portões às 18:00'],
            'dataEvento' => '2026-09-22', 'categoria' => 'Comédia',
            'setores' => ['PISTA' => 89.9, 'VIP INTENSE' => 134.85, 'CAMAROTE' => 179.8],
        ],
        3 => [
            'id' => 3, 'nome' => 'MC IG', 'data' => '20 OUT', 'local' => 'BLUMENAU - SC',
            'preco' => 129.9, 'classificacao' => '+18', 'duracao' => '5 horas', 'abertura' => '19:00',
            'img' => 'https://i.imgur.com/ZcefrRq.jpeg',
            'maps' => 'https://www.google.com/maps/search/?api=1&query=Blumenau+SC',
            'descricao' => 'Uma noite de música urbana e muita energia, preparada para quem quer viver o show de perto e aproveitar uma experiência intensa.',
            'destaques' => ['Show com alta energia', 'Experiência para o público +18', 'Abertura dos portões às 19:00'],
            'dataEvento' => '2026-10-20', 'categoria' => 'Funk',
            'setores' => ['PISTA' => 129.9, 'VIP INTENSE' => 194.85, 'CAMAROTE' => 259.8],
        ],
        4 => [
            'id' => 4, 'nome' => 'TURMA DO PAGODE', 'data' => '29 OUT', 'local' => 'BARRA DA TIJUCA - RJ',
            'preco' => 79.9, 'classificacao' => '+14', 'duracao' => '4 horas', 'abertura' => '18:00',
            'img' => 'https://i.imgur.com/U6wHhDt.jpeg',
            'maps' => 'https://www.google.com/maps/search/?api=1&query=Barra+da+Tijuca+Rio+de+Janeiro',
            'descricao' => 'Pagode ao vivo com clima de festa, amigos e aquele repertório que todo mundo canta junto.',
            'destaques' => ['Pagode ao vivo', 'Ambiente ideal para grupos', 'Abertura dos portões às 18:00'],
            'dataEvento' => '2026-10-29', 'categoria' => 'Pagode',
            'setores' => ['PISTA' => 79.9, 'VIP INTENSE' => 119.85, 'CAMAROTE' => 159.8],
        ],
    ];
}

function tn_default_status(int $id, array $meta): string {
    $d = $meta['defaults'][$id] ?? $meta['defaults'][(string)$id] ?? null;
    if (is_array($d) && isset($d['status'])) return (string)$d['status'];
    if (is_string($d)) return $d;
    return 'active';
}

function tn_default_event(int $id, array $meta): ?array {
    $all = tn_event_defaults();
    if (!isset($all[$id])) return null;
    if (tn_default_status($id, $meta) === 'deleted') return null;
    $ev = $all[$id];
    $override = $meta['defaults'][$id] ?? $meta['defaults'][(string)$id] ?? null;
    if (is_array($override)) {
        foreach (['nome','data','local','preco','classificacao','duracao','abertura','img','maps','descricao','dataEvento','categoria','setores','status'] as $k) {
            if (array_key_exists($k, $override)) $ev[$k] = $override[$k];
        }
    }
    $ev['status'] = tn_default_status($id, $meta) === 'inactive' ? 'inactive' : 'active';
    return $ev;
}

function tn_public_events(): array {
    $meta = tn_event_meta();
    $list = [];
    foreach ([1,2,3,4] as $id) {
        $ev = tn_default_event($id, $meta);
        if ($ev && ($ev['status'] ?? 'active') !== 'inactive') $list[] = $ev;
    }
    foreach (tn_events() as $ev) {
        if (($ev['status'] ?? 'active') === 'active') $list[] = $ev;
    }
    usort($list, fn($a,$b) => (int)$a['id'] <=> (int)$b['id']);
    return $list;
}

function tn_find_event(int $id): ?array {
    $meta = tn_event_meta();
    if ($id >= 1 && $id <= 4) return tn_default_event($id, $meta);
    foreach (tn_events() as $ev) {
        if ((int)$ev['id'] === $id) return $ev;
    }
    return null;
}
