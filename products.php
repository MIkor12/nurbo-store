<?php
// Қоғамдық тауар тізімі: data/products.json (админ панелі жазады), болмаса seed.json
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');
$root = __DIR__;
$f = is_file($root . '/data/products.json') ? $root . '/data/products.json' : $root . '/seed.json';
$d = is_file($f) ? json_decode((string)file_get_contents($f), true) : null;
function fix_spec_ru($s) { return preg_replace('/^Батарея\b/u', 'Ёмкость', (string)$s); }
function fix_spec_kz($s) { return preg_replace('/^Батарея\b/u', 'Сыйымдылық', (string)$s); }
$out = [];
if (is_array($d) && isset($d['products']) && is_array($d['products'])) {
    foreach ($d['products'] as $p) {
        if (!is_array($p) || !empty($p['hidden']) || empty($p['id']) || empty($p['name'])) { continue; }
        $e = [
            'id' => (string)$p['id'],
            'category' => (string)($p['category'] ?? ''),
            'name' => (string)$p['name'],
            'subtitle' => ['kz' => (string)($p['subtitle']['kz'] ?? ''), 'ru' => (string)($p['subtitle']['ru'] ?? '')],
            'specs' => ['kz' => array_values(array_map('fix_spec_kz', (array)($p['specs']['kz'] ?? []))), 'ru' => array_values(array_map('fix_spec_ru', (array)($p['specs']['ru'] ?? [])))],
            'price' => isset($p['price']) && $p['price'] !== null ? (int)$p['price'] : null,
            'images' => array_values((array)($p['images'] ?? [])),
            'sold' => !empty($p['sold']),
            'kind' => (($p['kind'] ?? '') === 'accessory') ? 'accessory' : 'phone',
        ];
        if (!empty($p['note']) && is_array($p['note'])) { $e['note'] = ['kz' => (string)($p['note']['kz'] ?? ''), 'ru' => (string)($p['note']['ru'] ?? '')]; }
        $out[] = $e;
    }
}
echo json_encode(['products' => $out], JSON_UNESCAPED_UNICODE);
