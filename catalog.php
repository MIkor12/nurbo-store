<?php
// Қоғамдық каталог: products.php және басты бет (index.php) бірге қолданады.
// Тікелей ашқанда ештеңе шығармайды, тек функциялар анықтайды.

function nm_fix_spec($s) { return preg_replace('/^Батарея\b/u', 'Ёмкость', (string)$s); }

function nm_public_products($root) {
    $f = is_file($root . '/data/products.json') ? $root . '/data/products.json' : $root . '/seed.json';
    $d = is_file($f) ? json_decode((string)file_get_contents($f), true) : null;
    $out = [];
    if (!is_array($d) || !isset($d['products']) || !is_array($d['products'])) { return $out; }
    foreach ($d['products'] as $p) {
        if (!is_array($p) || !empty($p['hidden']) || empty($p['id']) || empty($p['name'])) { continue; }
        $e = [
            'id' => (string)$p['id'],
            'category' => (string)(isset($p['category']) ? $p['category'] : ''),
            'name' => (string)$p['name'],
            'subtitle' => ['kz' => (string)(isset($p['subtitle']['kz']) ? $p['subtitle']['kz'] : ''), 'ru' => (string)(isset($p['subtitle']['ru']) ? $p['subtitle']['ru'] : '')],
            'specs' => [
                'kz' => array_values(array_map('nm_fix_spec', (array)(isset($p['specs']['kz']) ? $p['specs']['kz'] : []))),
                'ru' => array_values(array_map('nm_fix_spec', (array)(isset($p['specs']['ru']) ? $p['specs']['ru'] : []))),
            ],
            'price' => (isset($p['price']) && $p['price'] !== null) ? (int)$p['price'] : null,
            'images' => array_values((array)(isset($p['images']) ? $p['images'] : [])),
            'sold' => !empty($p['sold']),
            'kind' => ((isset($p['kind']) ? $p['kind'] : '') === 'accessory') ? 'accessory' : 'phone',
        ];
        if (!empty($p['note']) && is_array($p['note'])) {
            $e['note'] = ['kz' => (string)(isset($p['note']['kz']) ? $p['note']['kz'] : ''), 'ru' => (string)(isset($p['note']['ru']) ? $p['note']['ru'] : '')];
        }
        $out[] = $e;
    }
    return $out;
}

// <script> ішіне қауіпсіз JSON
function nm_json_inline($data) {
    return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
}

// Google-ға арналған құрылымдалған деректер (Store + WebSite + ItemList)
function nm_jsonld($products) {
    $base = 'https://nurbo.store/';
    $items = [];
    $pos = 0;
    foreach ($products as $p) {
        // Google фотосыз Product-ты қате деп санайды: фотосы жоқ тауарды құрылымдалған деректерге қоспаймыз
        if (empty($p['images'])) { continue; }
        $pos++;
        $name = $p['name'] . ($p['subtitle']['ru'] !== '' ? ' ' . $p['subtitle']['ru'] : '');
        $descParts = $p['specs']['ru'];
        if (!empty($p['note']['ru'])) { $descParts[] = $p['note']['ru']; }
        $prod = ['@type' => 'Product', 'name' => $name];
        if (!empty($p['images'])) { $prod['image'] = $base . ltrim(preg_replace('/\?.*$/', '', $p['images'][0]), '/'); }
        $brand = null;
        if (stripos($p['category'], 'iphone') !== false || stripos($p['name'], 'iphone') !== false) { $brand = 'Apple'; }
        elseif (stripos($p['category'], 'samsung') !== false) { $brand = 'Samsung'; }
        elseif (stripos($p['category'], 'xiaomi') !== false) { $brand = 'Xiaomi'; }
        if ($brand) { $prod['brand'] = ['@type' => 'Brand', 'name' => $brand]; }
        if ($descParts) { $prod['description'] = implode(', ', $descParts) . '.'; }
        if ($p['price']) {
            $prod['offers'] = [
                '@type' => 'Offer',
                'price' => (string)$p['price'],
                'priceCurrency' => 'KZT',
                'availability' => $p['sold'] ? 'https://schema.org/OutOfStock' : 'https://schema.org/InStock',
                'itemCondition' => $p['kind'] === 'accessory' ? 'https://schema.org/NewCondition' : 'https://schema.org/UsedCondition',
                'url' => $base . '#' . $p['id'],
            ];
        }
        $items[] = ['@type' => 'ListItem', 'position' => $pos, 'item' => $prod];
    }
    $graph = [
        ['@type' => 'Store', '@id' => $base . '#store', 'name' => 'NURBOMOBILE',
         'alternateName' => ['NURBO STORE', 'nurbostore', 'Nurbo Mobile'], 'url' => $base,
         'logo' => $base . 'icon-192.png', 'image' => $base . 'images/og.jpg', 'telephone' => '+77007290505',
         'description' => 'Магазин телефонов iPhone и Samsung. Заказ через WhatsApp.'],
        ['@type' => 'WebSite', '@id' => $base . '#website', 'url' => $base, 'name' => 'NURBOMOBILE',
         'inLanguage' => ['ru', 'kk'], 'publisher' => ['@id' => $base . '#store']],
    ];
    if ($items) { $graph[] = ['@type' => 'ItemList', 'name' => 'Каталог NURBOMOBILE', 'itemListElement' => $items]; }
    return nm_json_inline(['@context' => 'https://schema.org', '@graph' => $graph]);
}

function nm_noscript_text($products) {
    $parts = [];
    foreach ($products as $p) {
        $t = $p['name'] . ($p['subtitle']['ru'] !== '' ? ' ' . $p['subtitle']['ru'] : '');
        if ($p['price']) { $t .= ' — ' . number_format($p['price'], 0, '', ' ') . ' ₸'; }
        $parts[] = htmlspecialchars($t, ENT_QUOTES, 'UTF-8');
    }
    return $parts ? implode('; ', $parts) : '';
}
