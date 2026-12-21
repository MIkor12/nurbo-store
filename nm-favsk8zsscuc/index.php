<?php
/**
 * NURBOMOBILE — жабық админ панелі (PHP 7.4+).
 * Деректер: ../data/products.json (серверде, Git-ке кірмейді)
 * Суреттер: ../uploads/ және ../uploads/lg/
 */
// Алғашқы орнату коды (SHA-256). Кодтың өзі кодта жоқ — тек оның хэші.
const SETUP_HASH = '9c9894441d59b268c5b07b46222596871cc4a46b235e08b0970aa714f292dfb8';

$ROOT = dirname(__DIR__);
$DATA = $ROOT . '/data';
$UP   = $ROOT . '/uploads';

header('X-Robots-Tag: noindex, nofollow, noarchive');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');
header('Cache-Control: no-store');

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
      || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
session_name('nmadm');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => dirname($_SERVER['SCRIPT_NAME']) . '/',
    'secure'   => $https,
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();

// ---------------------------------------------------------------- көмекші функциялар
function jout($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
function fail($msg, $code = 400) { jout(['ok' => false, 'error' => $msg], $code); }
function ensure_dir($d) { if (!is_dir($d)) { @mkdir($d, 0755, true); } }
function atomic_write($file, $content) {
    $tmp = $file . '.' . bin2hex(random_bytes(4)) . '.tmp';
    if (file_put_contents($tmp, $content, LOCK_EX) === false) { return false; }
    return @rename($tmp, $file);
}
function load_cfg($DATA) {
    $f = $DATA . '/config.php';
    if (!is_file($f)) { return null; }
    $c = include $f;
    return is_array($c) ? $c : null;
}
function client_key() {
    return sha1(($_SERVER['REMOTE_ADDR'] ?? 'x'));
}
function throttle_check($DATA, $bucket, $max = 5, $window = 900) {
    $f = $DATA . '/attempts.json';
    $all = is_file($f) ? json_decode((string)file_get_contents($f), true) : [];
    if (!is_array($all)) { $all = []; }
    $k = $bucket . ':' . client_key();
    $now = time();
    $list = array_values(array_filter($all[$k] ?? [], function ($t) use ($now, $window) { return $t > $now - $window; }));
    return count($list) < $max;
}
function throttle_hit($DATA, $bucket, $window = 900) {
    ensure_dir($DATA);
    $f = $DATA . '/attempts.json';
    $all = is_file($f) ? json_decode((string)file_get_contents($f), true) : [];
    if (!is_array($all)) { $all = []; }
    $k = $bucket . ':' . client_key();
    $now = time();
    $all[$k] = array_values(array_filter($all[$k] ?? [], function ($t) use ($now, $window) { return $t > $now - $window; }));
    $all[$k][] = $now;
    atomic_write($f, json_encode($all));
}
function throttle_clear($DATA, $bucket) {
    $f = $DATA . '/attempts.json';
    if (!is_file($f)) { return; }
    $all = json_decode((string)file_get_contents($f), true);
    if (!is_array($all)) { return; }
    unset($all[$bucket . ':' . client_key()]);
    atomic_write($f, json_encode($all));
}
function csrf_ok() {
    $h = $_SERVER['HTTP_X_CSRF'] ?? '';
    return isset($_SESSION['csrf']) && is_string($h) && hash_equals($_SESSION['csrf'], $h);
}
function need_auth() {
    if (empty($_SESSION['auth'])) { fail('Требуется вход', 401); }
}
function need_post() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { fail('Нужен POST', 405); }
    if (!csrf_ok()) { fail('Сессия устарела. Обновите страницу.', 403); }
}
function read_json_body() {
    $raw = file_get_contents('php://input');
    $d = json_decode((string)$raw, true);
    return is_array($d) ? $d : [];
}
function load_products($DATA, $ROOT) {
    $f = $DATA . '/products.json';
    if (!is_file($f)) { $f = $ROOT . '/seed.json'; }
    $d = is_file($f) ? json_decode((string)file_get_contents($f), true) : null;
    if (!is_array($d) || !isset($d['products']) || !is_array($d['products'])) { $d = ['products' => []]; }
    return $d;
}
function save_products($DATA, $d) {
    ensure_dir($DATA);
    return atomic_write($DATA . '/products.json', json_encode($d, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
}
function valid_img_path($p) {
    return is_string($p) && (preg_match('#^uploads/[a-f0-9]{16}\.jpg$#', $p) || preg_match('#^images/(lg/)?[A-Za-z0-9_-]+\.jpg$#', $p));
}
function delete_image_files($ROOT, $path) {
    if (!preg_match('#^uploads/([a-f0-9]{16}\.jpg)$#', (string)$path, $m)) { return; } // images/ папкасын ешқашан өшірмейміз
    @unlink($ROOT . '/uploads/' . $m[1]);
    @unlink($ROOT . '/uploads/lg/' . $m[1]);
}
function dir_size($dir) {
    $s = 0;
    if (!is_dir($dir)) { return 0; }
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $f) { if ($f->isFile()) { $s += $f->getSize(); } }
    return $s;
}

// ---------------------------------------------------------------- тауарды дайындау
$COLORS = [
    'black'    => ['Чёрный', 'Қара'],
    'white'    => ['Белый', 'Ақ'],
    'gold'     => ['Золотой', 'Алтын түсті'],
    'silver'   => ['Серебристый', 'Күміс түсті'],
    'graphite' => ['Графитовый', 'Графит'],
    'blue'     => ['Синий', 'Көк'],
    'sky'      => ['Небесно-голубой', 'Аспан көк'],
    'green'    => ['Зелёный', 'Жасыл'],
    'red'      => ['Красный', 'Қызыл'],
    'purple'   => ['Фиолетовый', 'Күлгін'],
    'pink'     => ['Розовый', 'Қызғылт'],
    'yellow'   => ['Жёлтый', 'Сары'],
    'titan'    => ['Титановый', 'Титан'],
];
function lc_first($s) { return function_exists('mb_strtolower') ? mb_strtolower($s, 'UTF-8') : strtolower($s); }

function build_product($in, $old, $COLORS) {
    $str = function ($v, $max) {
        $v = trim((string)$v);
        $v = preg_replace('/[\x00-\x1F\x7F]/u', ' ', $v);
        return function_exists('mb_substr') ? mb_substr($v, 0, $max, 'UTF-8') : substr($v, 0, $max);
    };
    $kind = (($in['kind'] ?? '') === 'accessory') ? 'accessory' : 'phone';
    $compat = $str($in['compat'] ?? '', 80);
    $orig = !empty($in['original']);
    $name = $str($in['name'] ?? '', 60);
    $cat  = $str($in['category'] ?? '', 30);
    if ($name === '') { fail('Укажите название'); }
    if ($cat === '') { fail('Выберите категорию'); }

    $mem = isset($in['mem']) && $in['mem'] !== '' && $in['mem'] !== null ? (int)$in['mem'] : null;
    if ($mem !== null && ($mem < 1 || $mem > 4096)) { fail('Некорректный объём памяти'); }
    $battery = isset($in['battery']) && $in['battery'] !== '' && $in['battery'] !== null ? (int)$in['battery'] : null;
    if ($battery !== null && ($battery < 1 || $battery > 100)) { fail('Ёмкость должна быть от 1 до 100%'); }
    $price = isset($in['price']) && $in['price'] !== '' && $in['price'] !== null ? (int)$in['price'] : null;
    if ($price !== null && ($price < 0 || $price > 100000000)) { fail('Некорректная цена'); }

    $ck = (string)($in['colorKey'] ?? '');
    if ($ck === 'other') {
        $cRu = $str($in['colorRu'] ?? '', 40); $cKz = $str($in['colorKz'] ?? '', 40);
        if ($cRu === '' && $cKz !== '') { $cRu = $cKz; }
        if ($cKz === '' && $cRu !== '') { $cKz = $cRu; }
        $cRu = $cRu === '' ? '' : lc_first($cRu); $cKz = $cKz === '' ? '' : lc_first($cKz);
    } elseif (isset($COLORS[$ck])) {
        $cRu = lc_first($COLORS[$ck][0]); $cKz = lc_first($COLORS[$ck][1]);
    } else { $ck = ''; $cRu = ''; $cKz = ''; }

    $repair = isset($in['repair']) ? (string)$in['repair'] : (!empty($in['repaired']) ? 'yes' : 'no');
    if (!in_array($repair, ['yes', 'no', 'none'], true)) { $repair = 'no'; }
    $repaired = ($repair === 'yes');
    $box      = !empty($in['box']);
    $gifts    = !empty($in['gifts']);
    $giftKz   = $str($in['giftKz'] ?? '', 120);
    $giftRu   = $str($in['giftRu'] ?? '', 120);

    $imgs = [];
    foreach ((array)($in['images'] ?? []) as $p) {
        if (!valid_img_path($p)) { fail('Некорректный путь к фото'); }
        $imgs[] = $p;
    }
    if (count($imgs) > 12) { fail('Не более 12 фото на товар'); }

    $memTxt = $mem === null ? '' : (($mem >= 1024 && $mem % 1024 === 0) ? ($mem / 1024) . ' ТБ' : $mem . ' ГБ');
    $subRu = array_filter([$memTxt, $cRu]);
    $subKz = array_filter([$memTxt, $cKz]);
    $specRu = []; $specKz = [];
    if ($kind === 'accessory') {
        $subRu = array_filter([$compat, $cRu]); $subKz = array_filter([$compat, $cKz]);
        if ($orig) { $specRu[] = 'Оригинал'; $specKz[] = 'Түпнұсқа'; }
        if ($box) { $specRu[] = 'В упаковке'; $specKz[] = 'Қорапта'; }
        $mem = null; $battery = null; $repaired = false; $repair = 'none'; $gifts = false;
    } elseif (true) {
    if ($battery !== null) { $specRu[] = 'Ёмкость ' . $battery . '%'; $specKz[] = 'Ёмкость ' . $battery . '%'; }
    if ($repair !== 'none') {
        $specRu[] = $repaired ? 'Ремонтировался' : 'Не ремонтировался';
        $specKz[] = $repaired ? 'Жөнделген' : 'Жөнделмеген';
    }
    if ($box) { $specRu[] = 'С коробкой'; $specKz[] = 'Қорабымен'; }
    }

    $id = $old['id'] ?? (preg_replace('/[^a-z0-9]+/', '-', strtolower(@iconv('UTF-8', 'ASCII//TRANSLIT', $name) ?: 'phone')) . '-' . bin2hex(random_bytes(3)));
    $id = trim($id, '-');
    if ($id === '' || $id[0] === '-') { $id = 'phone-' . bin2hex(random_bytes(3)); }

    $p = [
        'id'       => $id,
        'category' => $cat,
        'name'     => $name,
        'subtitle' => ['kz' => implode(', ', $subKz), 'ru' => implode(', ', $subRu)],
        'specs'    => ['kz' => $specKz, 'ru' => $specRu],
        'price'    => $price,
        'images'   => $imgs,
        'sold'     => !empty($in['sold']),
        'hidden'   => !empty($in['hidden']),
        'kind' => $kind, 'compat' => $compat, 'original' => $orig,
        // форманы қайта толтыру үшін шикі өрістер
        'mem' => $mem, 'colorKey' => $ck, 'colorRu' => $cRu, 'colorKz' => $cKz,
        'battery' => $battery, 'repaired' => $repaired, 'repair' => $repair, 'box' => $box,
        'gifts' => $gifts, 'giftKz' => $giftKz, 'giftRu' => $giftRu,
    ];
    if ($gifts && ($giftKz !== '' || $giftRu !== '')) {
        $p['note'] = ['kz' => $giftKz !== '' ? $giftKz : $giftRu, 'ru' => $giftRu !== '' ? $giftRu : $giftKz];
    }
    return $p;
}

// ---------------------------------------------------------------- сурет өңдеу (GD)
function save_variant($im, $maxW, $path, $q) {
    $sw = imagesx($im); $sh = imagesy($im);
    if ($sw > $maxW) {
        $nh = (int)round($sh * $maxW / $sw);
        $dst = imagecreatetruecolor($maxW, $nh);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $im, 0, 0, 0, 0, $maxW, $nh, $sw, $sh);
    } else {
        $dst = imagecreatetruecolor($sw, $sh);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopy($dst, $im, 0, 0, 0, 0, $sw, $sh);
    }
    imageinterlace($dst, true);
    $ok = imagejpeg($dst, $path, $q);
    imagedestroy($dst);
    return $ok;
}
function process_upload($tmp, $UP) {
    if (!function_exists('imagecreatefromstring')) { fail('На сервере нет библиотеки GD'); }
    $info = @getimagesize($tmp);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) { fail('Загружайте только JPG, PNG или WEBP'); }
    if ($info[0] < 100 || $info[1] < 100) { fail('Фото слишком маленькое'); }
    if ($info[0] * $info[1] > 30000000) { fail('Фото слишком большое (не более 30 мегапикселей)'); }
    $im = @imagecreatefromstring((string)file_get_contents($tmp));
    if (!$im) { fail('Не удалось прочитать фото'); }
    if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
        $ex = @exif_read_data($tmp);
        $o = $ex['Orientation'] ?? 1;
        $deg = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
        if ($deg !== 0) { $r = imagerotate($im, $deg, 0); if ($r) { imagedestroy($im); $im = $r; } }
    }
    ensure_dir($UP); ensure_dir($UP . '/lg');
    $name = bin2hex(random_bytes(8)) . '.jpg';
    $ok1 = save_variant($im, 800, $UP . '/' . $name, 80);
    $ok2 = save_variant($im, 1080, $UP . '/lg/' . $name, 82);
    imagedestroy($im);
    if (!$ok1 || !$ok2) { @unlink($UP . '/' . $name); @unlink($UP . '/lg/' . $name); fail('Не удалось сохранить фото (нет прав на запись в папку?)', 500); }
    return 'uploads/' . $name;
}

// ---------------------------------------------------------------- маршрутизация
$a = $_GET['a'] ?? '';
$cfg = load_cfg($DATA);

if ($a === 'state') {
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
    $mode = $cfg === null ? 'setup' : (empty($_SESSION['auth']) ? 'login' : 'app');
    jout(['mode' => $mode, 'csrf' => $_SESSION['csrf'], 'colors' => $COLORS]);
}

if ($a === 'setup') {
    need_post();
    if ($cfg !== null) { fail('Уже настроено', 403); }
    if (!throttle_check($DATA, 'setup')) { fail('Слишком много попыток. Повторите через 15 минут.', 429); }
    $b = read_json_body();
    $code = strtoupper(trim((string)($b['code'] ?? '')));
    $pw = (string)($b['password'] ?? '');
    if (!hash_equals(SETUP_HASH, hash('sha256', $code))) { throttle_hit($DATA, 'setup'); fail('Неверный код настройки', 403); }
    if (strlen($pw) < 10) { fail('Пароль — не менее 10 символов'); }
    ensure_dir($DATA);
    $php = "<?php\nreturn " . var_export(['hash' => password_hash($pw, PASSWORD_DEFAULT)], true) . ";\n";
    if (!atomic_write($DATA . '/config.php', $php)) { fail('Нет прав на запись в папку data/', 500); }
    @file_put_contents($DATA . '/index.html', '');
    @file_put_contents($DATA . '/.htaccess', "Require all denied\nDeny from all\n");
    throttle_clear($DATA, 'setup');
    session_regenerate_id(true);
    $_SESSION['auth'] = 1; $_SESSION['csrf'] = bin2hex(random_bytes(16));
    jout(['ok' => true, 'csrf' => $_SESSION['csrf']]);
}

if ($a === 'login') {
    need_post();
    if ($cfg === null) { fail('Сначала выполните настройку', 403); }
    if (!throttle_check($DATA, 'login')) { fail('Слишком много неудачных попыток. Повторите через 15 минут.', 429); }
    $b = read_json_body();
    if (!password_verify((string)($b['password'] ?? ''), $cfg['hash'])) {
        throttle_hit($DATA, 'login');
        usleep(400000);
        fail('Неверный пароль', 403);
    }
    throttle_clear($DATA, 'login');
    session_regenerate_id(true);
    $_SESSION['auth'] = 1; $_SESSION['csrf'] = bin2hex(random_bytes(16));
    jout(['ok' => true, 'csrf' => $_SESSION['csrf']]);
}

if ($a === 'logout') {
    need_post();
    $_SESSION = [];
    session_destroy();
    jout(['ok' => true]);
}

if ($a === 'list') {
    need_auth();
    $d = load_products($DATA, $ROOT);
    jout(['ok' => true, 'products' => $d['products'], 'disk' => dir_size($UP)]);
}

if ($a === 'save') {
    need_auth(); need_post();
    $b = read_json_body();
    $d = load_products($DATA, $ROOT);
    $in = $b['product'] ?? [];
    $id = isset($in['id']) ? (string)$in['id'] : '';
    $idx = null;
    foreach ($d['products'] as $i => $p) { if ($id !== '' && $p['id'] === $id) { $idx = $i; } }
    $old = $idx !== null ? $d['products'][$idx] : [];
    $np = build_product($in, $old, $COLORS);
    if ($idx === null) {
        array_unshift($d['products'], $np);            // жаңа телефон тізімнің басына
    } else {
        $d['products'][$idx] = $np;
        foreach ((array)($old['images'] ?? []) as $oi) {  // алынып тасталған суреттерді өшіреміз
            if (!in_array($oi, $np['images'], true)) { delete_image_files($ROOT, $oi); }
        }
    }
    if (!save_products($DATA, $d)) { fail('Не удалось сохранить (нет прав на запись в data/?)', 500); }
    jout(['ok' => true, 'product' => $np]);
}

if ($a === 'delete') {
    need_auth(); need_post();
    $b = read_json_body();
    $id = (string)($b['id'] ?? '');
    $d = load_products($DATA, $ROOT);
    $keep = [];
    foreach ($d['products'] as $p) {
        if ($p['id'] === $id) { foreach ((array)($p['images'] ?? []) as $im) { delete_image_files($ROOT, $im); } }
        else { $keep[] = $p; }
    }
    $d['products'] = $keep;
    if (!save_products($DATA, $d)) { fail('Не удалось сохранить', 500); }
    jout(['ok' => true]);
}

if ($a === 'move') {
    need_auth(); need_post();
    $b = read_json_body();
    $id = (string)($b['id'] ?? ''); $dir = (int)($b['dir'] ?? 0) < 0 ? -1 : 1;
    $d = load_products($DATA, $ROOT);
    $ps = $d['products'];
    foreach ($ps as $i => $p) {
        if ($p['id'] === $id) {
            if (isset($b['to'])) {
                // нақты орынға жылжыту (0-ден басталады)
                $to = max(0, min(count($ps) - 1, (int)$b['to']));
                $it = array_splice($ps, $i, 1);
                array_splice($ps, $to, 0, $it);
            } else {
                $j = $i + $dir;
                if ($j >= 0 && $j < count($ps)) { $t = $ps[$i]; $ps[$i] = $ps[$j]; $ps[$j] = $t; }
            }
            break;
        }
    }
    $d['products'] = array_values($ps);
    if (!save_products($DATA, $d)) { fail('Не удалось сохранить', 500); }
    jout(['ok' => true]);
}

if ($a === 'toggle') {
    need_auth(); need_post();
    $b = read_json_body();
    $id = (string)($b['id'] ?? ''); $field = (string)($b['field'] ?? '');
    if (!in_array($field, ['sold', 'hidden'], true)) { fail('Неверное поле'); }
    $d = load_products($DATA, $ROOT);
    foreach ($d['products'] as $i => $p) {
        if ($p['id'] === $id) { $d['products'][$i][$field] = empty($p[$field]); }
    }
    if (!save_products($DATA, $d)) { fail('Не удалось сохранить', 500); }
    jout(['ok' => true]);
}

if ($a === 'upload') {
    need_auth(); need_post();
    if (empty($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        $err = $_FILES['file']['error'] ?? -1;
        fail($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE ? 'Файл слишком большой для сервера' : 'Не удалось загрузить');
    }
    if ($_FILES['file']['size'] > 15 * 1024 * 1024) { fail('Файл не более 15 МБ'); }
    $path = process_upload($_FILES['file']['tmp_name'], $UP);
    jout(['ok' => true, 'path' => $path]);
}

if ($a === 'cleanup') {
    need_auth(); need_post();
    $d = load_products($DATA, $ROOT);
    $used = [];
    foreach ($d['products'] as $p) { foreach ((array)($p['images'] ?? []) as $im) { $used[basename($im)] = true; } }
    $n = 0;
    foreach ((array)glob($UP . '/*.jpg') as $f) {
        if (!isset($used[basename($f)]) && preg_match('/^[a-f0-9]{16}\.jpg$/', basename($f))) {
            @unlink($f); @unlink($UP . '/lg/' . basename($f)); $n++;
        }
    }
    jout(['ok' => true, 'removed' => $n, 'disk' => dir_size($UP)]);
}

if ($a === 'backup') {
    need_auth();
    $d = load_products($DATA, $ROOT);
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="products-' . date('Y-m-d') . '.json"');
    echo json_encode($d, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// ---------------------------------------------------------------- HTML қабық
header('Content-Type: text/html; charset=utf-8');
?><!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<meta name="robots" content="noindex, nofollow, noarchive">
<title>Панель</title>
<link rel="icon" href="../favicon.ico">
<style>
:root{--brand:#4f46e5;--brand-dark:#4338ca;--ink:#111827;--muted:#6b7280;--line:#e5e7f3;--bg:#fff;--soft:#f3f4fb;--ok:#15803d;--bad:#dc2626}
*{box-sizing:border-box;-webkit-tap-highlight-color:transparent;touch-action:manipulation}
body{margin:0;font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;background:var(--soft);color:var(--ink)}
button,input,select,textarea{font:inherit;color:inherit}
button{cursor:pointer}
.wrap{max-width:720px;margin:0 auto;padding:14px}
.bar{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:12px}
.bar h1{font-size:20px;margin:0}
.btn{border:0;border-radius:12px;padding:11px 16px;font-weight:700;background:var(--brand);color:#fff}
.btn:active{background:var(--brand-dark)}
.btn.sec{background:#fff;color:var(--ink);border:1px solid var(--line)}
.btn.bad{background:#fff;color:var(--bad);border:1px solid #f3c1c1}
.btn.sm{padding:8px 12px;font-size:14px;border-radius:10px}
.btn:disabled{opacity:.5}
.card{background:#fff;border:1px solid var(--line);border-radius:16px;padding:12px;margin-bottom:10px}
.row{display:flex;gap:12px}
.thumb{flex:none;width:72px;height:72px;border-radius:12px;background:var(--soft) center/cover no-repeat}
.grow{flex:1;min-width:0}
.t{font-weight:800}.s{color:var(--muted);font-size:14px}
.badge{display:inline-block;padding:2px 9px;border-radius:999px;font-size:12px;font-weight:700;margin-right:4px}
.b-sold{background:#fee2e2;color:#991b1b}.b-hid{background:#e5e7eb;color:#374151}
.acts{display:flex;flex-wrap:wrap;gap:6px;margin-top:10px}
label.f{display:block;margin:0 0 12px}
label.f>span{display:block;font-size:13px;color:var(--muted);margin-bottom:5px}
input[type=text],input[type=number],input[type=password],select,textarea{width:100%;padding:12px 13px;border:1px solid var(--line);border-radius:12px;background:#fff;font-size:16px}
.two{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.chk{display:flex;align-items:center;gap:10px;padding:10px 0;font-size:16px}
.chk input{width:22px;height:22px}
.photos{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-bottom:10px}
.ph{position:relative;border-radius:12px;overflow:hidden;background:var(--soft);aspect-ratio:3/4}
.ph img{width:100%;height:100%;object-fit:cover;display:block}
.ph .c{position:absolute;left:5px;top:5px;background:var(--brand);color:#fff;font-size:11px;font-weight:700;border-radius:999px;padding:2px 8px}
.ph .ctl{position:absolute;left:0;right:0;bottom:0;display:flex;justify-content:space-between;background:rgba(0,0,0,.45)}
.ph .ctl button{flex:1;border:0;background:transparent;color:#fff;padding:7px 0;font-size:16px}
.card .ao{display:none}.card.acc .ao{display:block}.card.acc .ao.chk{display:flex}.card.acc .po{display:none!important}.card.acc .two{grid-template-columns:1fr}
.kindsw{display:flex;gap:6px;margin-bottom:12px}.kindsw button{flex:1}.kindsw .btn:not(.sec){pointer-events:none}
.msg{padding:10px 12px;border-radius:12px;margin-bottom:12px;font-size:14px}
.msg.err{background:#fee2e2;color:#991b1b}.msg.ok{background:#dcfce7;color:#166534}
.foot{color:var(--muted);font-size:13px;margin-top:14px;display:flex;flex-wrap:wrap;gap:8px 14px;align-items:center}
.foot a,.foot button{color:var(--brand);background:none;border:0;padding:0;text-decoration:underline;font-size:13px}
.center{max-width:380px;margin:12vh auto 0}
.sticky{position:sticky;bottom:0;background:linear-gradient(transparent,var(--soft) 30%);padding:16px 0 10px}
.prog{height:6px;border-radius:6px;background:var(--line);overflow:hidden;margin:6px 0 10px}.prog i{display:block;height:100%;background:var(--brand);width:0}
</style>
</head>
<body>
<div class="wrap" id="app"><p style="color:#6b7280">Загрузка…</p></div>
<script>
(function () {
  "use strict";
  var app = document.getElementById("app");
  var S = { csrf: "", colors: {}, products: [], disk: 0, editing: null, flash: null, busy: false };

  function esc(s) { return String(s == null ? "" : s).replace(/[&<>"']/g, function (c) { return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]; }); }
  function mb(n) { return (n / 1048576).toFixed(n > 10485760 ? 0 : 1) + " МБ"; }
  function api(action, body, isForm) {
    var opt = { method: body === undefined ? "GET" : "POST", credentials: "same-origin", headers: { "X-CSRF": S.csrf } };
    if (body !== undefined) {
      if (isForm) opt.body = body; else { opt.body = JSON.stringify(body); opt.headers["Content-Type"] = "application/json"; }
    }
    return fetch("?a=" + action, opt).then(function (r) {
      return r.json().catch(function () { return { ok: false, error: "Некорректный ответ сервера (возможно, ошибка PHP)" }; }).then(function (j) { j._status = r.status; return j; });
    });
  }
  function flash(type, text) { S.flash = { type: type, text: text }; }
  function flashHtml() { if (!S.flash) return ""; var f = S.flash; S.flash = null; return '<div class="msg ' + f.type + '">' + esc(f.text) + "</div>"; }

  function boot() {
    api("state").then(function (st) {
      S.csrf = st.csrf; S.colors = st.colors || {};
      if (st.mode === "setup") return viewSetup();
      if (st.mode === "login") return viewLogin();
      loadList();
    });
  }

  // ---------- кіру / орнату
  function viewSetup() {
    app.innerHTML = '<div class="center card"><h1 style="margin-top:0">Первая настройка</h1>' + flashHtml() +
      '<p class="s">Введите код настройки и придумайте свой пароль (не менее 10 символов).</p>' +
      '<label class="f"><span>Код настройки</span><input type="text" id="code" autocomplete="off" autocapitalize="characters" placeholder="XXXX-XXXX-XXXX-XXXX"></label>' +
      '<label class="f"><span>Новый пароль</span><input type="password" id="pw" autocomplete="new-password"></label>' +
      '<button class="btn" style="width:100%" id="go">Настроить</button></div>';
    document.getElementById("go").onclick = function () {
      api("setup", { code: document.getElementById("code").value, password: document.getElementById("pw").value }).then(function (j) {
        if (j.ok) { S.csrf = j.csrf; loadList(); } else { flash("err", j.error || "Ошибка"); viewSetup(); }
      });
    };
  }
  function viewLogin() {
    app.innerHTML = '<div class="center card"><h1 style="margin-top:0">Вход</h1>' + flashHtml() +
      '<label class="f"><span>Пароль</span><input type="password" id="pw" autocomplete="current-password"></label>' +
      '<button class="btn" style="width:100%" id="go">Войти</button></div>';
    var pw = document.getElementById("pw"); pw.focus();
    function go() {
      api("login", { password: pw.value }).then(function (j) {
        if (j.ok) { S.csrf = j.csrf; loadList(); } else { flash("err", j.error || "Ошибка"); viewLogin(); }
      });
    }
    document.getElementById("go").onclick = go;
    pw.onkeydown = function (e) { if (e.key === "Enter") go(); };
  }

  // ---------- тізім
  function loadList() {
    api("list").then(function (j) {
      if (j._status === 401) { return viewLogin(); }
      if (!j.ok) { flash("err", j.error || "Не удалось загрузить список"); }
      S.products = j.products || []; S.disk = j.disk || 0; viewList();
    });
  }
  function viewList() {
    var h = '<div class="bar"><h1>Товары (' + S.products.length + ')</h1><button class="btn" id="add">+ Добавить</button></div>' + flashHtml();
    if (!S.products.length) h += '<div class="card s">Пока нет товаров. Нажмите «+ Добавить».</div>';
    else h += '<input type="search" id="q" placeholder="Поиск: название, категория, цвет…" autocomplete="off" style="margin-bottom:10px" value="' + esc(S.q || "") + '">';
    h += '<div id="items">' + itemsHtml() + '</div>';
    h += FOOT();
    app.innerHTML = h;
    wireList();
  }
  function itemsHtml() {
    var q = (S.q || "").trim().toLowerCase(), h = "", n = 0;
    S.products.forEach(function (p, i) {
      if (q) {
        var hay = [p.name, p.category, p.compat, p.colorRu, p.colorKz, p.subtitle && p.subtitle.ru, p.subtitle && p.subtitle.kz, p.price, p.sold ? "продан сатылды" : "", p.hidden ? "скрыт" : "", p.kind === "accessory" ? "аксессуар" : "телефон"].join(" ").toLowerCase();
        if (hay.indexOf(q) < 0) return;
      }
      n++;
      var img = (p.images && p.images[0]) ? "../" + p.images[0] : "";
      h += '<div class="card"><div class="row"><div class="thumb" style="background-image:url(\'' + esc(img) + '\')"></div><div class="grow">' +
        '<div class="t">' + esc(p.name) + '</div><div class="s">' + esc((p.subtitle && p.subtitle.ru) || "") + '</div>' +
        '<div class="s">' + (p.price ? esc(String(p.price).replace(/\B(?=(\d{3})+(?!\d))/g, " ")) + " ₸" : "цену уточнять") + '</div>' +
        '<div style="margin-top:4px">' + (p.kind === "accessory" ? '<span class="badge b-hid" style="background:#e0e7ff;color:#3730a3">Аксессуар</span>' : "") + (p.sold ? '<span class="badge b-sold">Продан</span>' : "") + (p.hidden ? '<span class="badge b-hid">Скрыт</span>' : "") + '</div></div></div>' +
        '<div class="acts">' +
        '<button class="btn sm" data-edit="' + i + '">Изменить</button>' +
        '<button class="btn sm sec" data-sold="' + i + '">' + (p.sold ? "Вернуть в продажу" : "Отметить проданным") + '</button>' +
        '<button class="btn sm sec" data-hide="' + i + '">' + (p.hidden ? "Показать" : "Скрыть") + '</button>' +
        '<button class="btn sm sec" data-pos="' + i + '" title="Изменить позицию" style="font-weight:800;border-color:#4f46e5;color:#3730a3">№ ' + (i + 1) + '</button>' +
        '<button class="btn sm sec" data-top="' + i + '"' + (i === 0 ? " disabled" : "") + '>↑ В начало</button>' +
        '<button class="btn sm bad" data-del="' + i + '">Удалить</button></div>' +
        (S.pos === p.id ? '<div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-top:10px;padding-top:10px;border-top:1px dashed var(--line)">' +
          '<span class="s" style="width:100%">Новая позиция (1–' + S.products.length + '):</span>' +
          '<input type="number" id="posin" inputmode="numeric" min="1" max="' + S.products.length + '" value="' + (i + 1) + '" style="width:100px">' +
          '<button class="btn sm" data-go="' + i + '">Переместить</button>' +
          '<button class="btn sm sec" data-poscancel="1">Отмена</button></div>' : "") +
        '</div>';
    });
    if (q && !n) h = '<div class="card s">Ничего не найдено.</div>';
    return h;
  }
  function FOOT() {
    return '<div class="foot"><span>Фото: ' + mb(S.disk) + '</span>' +
      '<a href="?a=backup">Резервная копия (JSON)</a>' +
      '<button id="clean">Удалить неиспользуемые фото</button>' +
      '<a href="../" target="_blank" rel="noopener">Открыть сайт</a>' +
      '<button id="out">Выйти</button></div>';
  }
  function wireList() {
    var qi = document.getElementById("q");
    if (qi) qi.oninput = function () { S.q = qi.value; document.getElementById("items").innerHTML = itemsHtml(); };
    document.getElementById("add").onclick = function () { S.editing = blank(); viewForm(); };
    document.getElementById("out").onclick = function () { api("logout", {}).then(function () { S.csrf = ""; boot(); }); };
    document.getElementById("clean").onclick = function () {
      api("cleanup", {}).then(function (j) { flash(j.ok ? "ok" : "err", j.ok ? "Удалено фото: " + j.removed : j.error); loadList(); });
    };
    app.onkeydown = function (e) {
      if (e.key === "Enter" && e.target && e.target.id === "posin") {
        e.preventDefault();
        var g = app.querySelector("[data-go]"); if (g) g.click();
      }
    };
    app.onclick = function (e) {
      var b = e.target.closest("button"); if (!b) return;
      var ds = b.dataset, p;
      if (ds.edit !== undefined) { S.editing = JSON.parse(JSON.stringify(S.products[+ds.edit])); viewForm(); }
      else if (ds.sold !== undefined) act("toggle", { id: S.products[+ds.sold].id, field: "sold" });
      else if (ds.hide !== undefined) act("toggle", { id: S.products[+ds.hide].id, field: "hidden" });
      else if (ds.top !== undefined) { S.pos = null; act("move", { id: S.products[+ds.top].id, to: 0 }, "Перемещено в начало"); }
      else if (ds.pos !== undefined) {
        var pid = S.products[+ds.pos].id;
        S.pos = S.pos === pid ? null : pid;
        document.getElementById("items").innerHTML = itemsHtml();
        var pin = document.getElementById("posin"); if (pin) { pin.focus(); pin.select(); }
      }
      else if (ds.poscancel !== undefined) { S.pos = null; document.getElementById("items").innerHTML = itemsHtml(); }
      else if (ds.go !== undefined) {
        var inp = document.getElementById("posin"), n = parseInt(inp && inp.value, 10);
        if (!n || n < 1) n = 1;
        if (n > S.products.length) n = S.products.length;
        var mid = S.products[+ds.go].id; S.pos = null;
        act("move", { id: mid, to: n - 1 }, "Перемещено на позицию " + n);
      }
      else if (ds.del !== undefined) {
        p = S.products[+ds.del];
        if (confirm("Удалить «" + p.name + "» вместе с фото?")) act("delete", { id: p.id });
      }
    };
  }
  function act(action, body, okText) {
    api(action, body).then(function (j) { if (!j.ok) flash("err", j.error || "Ошибка"); else if (okText) flash("ok", okText); loadList(); });
  }

  // ---------- форма
  function blank() {
    return { id: "", kind: "phone", compat: "", original: false, category: "iPhone", name: "", mem: "", colorKey: "black", colorRu: "", colorKz: "", battery: "", repaired: false, box: false,
      gifts: true, giftKz: "Сыйлыққа: стекло, чехол, iCloud", giftRu: "В подарок: стекло, чехол, iCloud", price: "", images: [], sold: false, hidden: false };
  }
  var BRANDS = ["iPhone", "Samsung", "Redmi", "Poco", "Oppo", "Xiaomi"];
  var MODELS = {
    iPhone: ["iPhone X", "iPhone XR", "iPhone XS", "iPhone XS Max", "iPhone 11", "iPhone 11 Pro", "iPhone 11 Pro Max", "iPhone 12 mini", "iPhone 12", "iPhone 12 Pro", "iPhone 12 Pro Max",
      "iPhone 13 mini", "iPhone 13", "iPhone 13 Pro", "iPhone 13 Pro Max", "iPhone 14", "iPhone 14 Plus", "iPhone 14 Pro", "iPhone 14 Pro Max", "iPhone 15", "iPhone 15 Plus", "iPhone 15 Pro", "iPhone 15 Pro Max",
      "iPhone 16", "iPhone 16 Plus", "iPhone 16 Pro", "iPhone 16 Pro Max", "iPhone 17", "iPhone 17 Air", "iPhone 17 Pro", "iPhone 17 Pro Max", "iPhone 18", "iPhone 18 Pro", "iPhone 18 Pro Max"]
  };
  function modelsFor(brand) { return MODELS[brand] || []; }
  function modelOptsHtml(brand, name) {
    var list = modelsFor(brand), low = String(name || "").toLowerCase(), cur = "";
    list.forEach(function (m) { if (m.toLowerCase() === low) cur = m; });
    var other = !!name && !cur;
    return '<option value="">— Выберите модель —</option>' + list.map(function (m) { return '<option' + (m === cur ? " selected" : "") + ">" + esc(m) + "</option>"; }).join("") +
      '<option value="__other"' + (other || (!list.length) ? " selected" : "") + ">Другая модель…</option>";
  }
  function cats() {
    var c = ["Чехлы", "Зарядки", "Кабели", "Наушники"];
    S.products.forEach(function (p) { if (p.kind === "accessory" && c.indexOf(p.category) < 0) c.push(p.category); });
    if (S.editing && S.editing.kind === "accessory" && S.editing.category && c.indexOf(S.editing.category) < 0) c.push(S.editing.category);
    return c;
  }
  function viewForm() {
    var p = S.editing, isNew = !p.id;
    var colorOpts = Object.keys(S.colors).map(function (k) { return '<option value="' + k + '"' + (p.colorKey === k ? " selected" : "") + ">" + esc(S.colors[k][0]) + "</option>"; }).join("") +
      '<option value="other"' + (p.colorKey === "other" ? " selected" : "") + ">Другой цвет…</option>" +
      '<option value=""' + (!p.colorKey ? " selected" : "") + ">Не указывать</option>";
    var repairVal = p.repair || (p.repaired ? "yes" : "no");
    var memList = [32, 64, 128, 256, 512, 1024];
    if (p.mem && memList.indexOf(+p.mem) < 0) { memList.push(+p.mem); memList.sort(function (a, b) { return a - b; }); }
    var memOpts = '<option value="">—</option>' + memList.map(function (m) { return '<option value="' + m + '"' + (+p.mem === m ? " selected" : "") + ">" + (m >= 1024 && m % 1024 === 0 ? (m / 1024) + " ТБ" : m + " ГБ") + "</option>"; }).join("");
    var catOpts = cats().map(function (c) { return '<option' + (p.category === c ? " selected" : "") + ">" + esc(c) + "</option>"; }).join("") + '<option value="__new">Новая категория…</option>';
    var brandList = BRANDS.slice();
    if (p.kind !== "accessory" && p.category && brandList.indexOf(p.category) < 0) brandList.push(p.category);
    var brandCur = p.kind === "accessory" ? "iPhone" : (p.category || "iPhone");
    var brandOpts = brandList.map(function (b) { return '<option' + (brandCur === b ? " selected" : "") + ">" + esc(b) + "</option>"; }).join("");
    var modelOther = p.kind !== "accessory" && p.name && !modelsFor(brandCur).some(function (m) { return m.toLowerCase() === String(p.name).toLowerCase(); });
    app.innerHTML = '<div class="bar"><h1>' + (isNew ? (p.kind === "accessory" ? "Новый аксессуар" : "Новый телефон") : "Изменить") + '</h1><button class="btn sec sm" id="back">← Назад</button></div>' + flashHtml() +
      (isNew ? '<div class="kindsw"><button class="btn' + (p.kind === "accessory" ? " sec" : "") + '" data-k="phone">Телефон</button><button class="btn' + (p.kind === "accessory" ? "" : " sec") + '" data-k="accessory">Аксессуар</button></div>' : "") +
      '<div class="card' + (p.kind === "accessory" ? " acc" : "") + '">' +
      '<label class="f po"><span>Марка</span><select id="brand">' + brandOpts + '</select></label>' +
      '<label class="f po"><span>Название (модель)</span><select id="model">' + modelOptsHtml(brandCur, p.name) + '</select></label>' +
      '<label class="f po" id="modelOtherBox" style="display:' + (modelOther || !modelsFor(brandCur).length ? "block" : "none") + '"><span>Название модели (вручную)</span><input type="text" id="modelOther" maxlength="60" value="' + esc(modelOther ? p.name : "") + '"></label>' +
      '<label class="f ao"><span>Название</span><input type="text" id="name" maxlength="60" placeholder="Чехол Silicone" value="' + esc(p.kind === "accessory" ? p.name : "") + '"></label>' +
      '<label class="f ao"><span>Для какого телефона / модель (например: iPhone 14, Type-C 20W)</span><input type="text" id="compat" maxlength="80" value="' + esc(p.compat) + '"></label>' +
      '<label class="chk ao"><input type="checkbox" id="orig"' + (p.original ? " checked" : "") + '> Оригинал</label>' +
      '<label class="f ao"><span>Категория</span><select id="cat">' + catOpts + '</select></label>' +
      '<input class="ao" type="text" id="catnew" placeholder="Название новой категории" style="display:none;margin:-4px 0 12px">' +
      '<label class="f po"><span>Память</span><select id="mem">' + memOpts + '</select></label>' +
      '<label class="f"><span>Цвет</span><select id="color">' + colorOpts + '</select></label>' +
      '<div class="two" id="colorOther" style="display:' + (p.colorKey === "other" ? "grid" : "none") + '">' +
      '<label class="f"><span>Цвет (по-русски)</span><input type="text" id="cru" value="' + esc(p.colorRu) + '"></label>' +
      '<label class="f"><span>Цвет (по-казахски)</span><input type="text" id="ckz" value="' + esc(p.colorKz) + '"></label></div>' +
      '<div class="two"><label class="f po"><span>Ёмкость, %</span><input type="number" inputmode="numeric" id="bat" placeholder="91" value="' + esc(p.battery) + '"></label>' +
      '<label class="f"><span>Цена, ₸</span><input type="number" inputmode="numeric" id="price" placeholder="179000" value="' + esc(p.price) + '"></label></div>' +
      '<label class="f po"><span>Ремонт</span><select id="rep">' + [["no", "Не ремонтировался"], ["yes", "Ремонтировался"], ["none", "Не указывать"]].map(function (o) { return '<option value="' + o[0] + '"' + (repairVal === o[0] ? " selected" : "") + ">" + o[1] + "</option>"; }).join("") + '</select></label>' +
      '<label class="chk"><input type="checkbox" id="box"' + (p.box ? " checked" : "") + '> ' + (p.kind === "accessory" ? "В упаковке" : "С коробкой") + '</label>' +
      '<label class="chk po"><input type="checkbox" id="gifts"' + (p.gifts ? " checked" : "") + '> Показывать строку «В подарок»</label>' +
      '<label class="chk"><input type="checkbox" id="hid"' + (p.hidden ? " checked" : "") + '> Скрыть на сайте</label>' +
      '</div>' +
      '<div class="card"><div class="t" style="margin-bottom:8px">Фото <span class="s">(первое — главное)</span></div><div class="photos" id="photos"></div>' +
      '<div class="prog" id="prog" style="display:none"><i></i></div>' +
      '<input type="file" id="file" accept="image/*" multiple style="display:none">' +
      '<button class="btn sec" id="pick" style="width:100%">+ Добавить фото</button></div>' +
      '<div class="sticky"><button class="btn" id="save" style="width:100%;padding:15px">Сохранить</button></div>';

    var $ = function (id) { return document.getElementById(id); };
    function drawPhotos() {
      $("photos").innerHTML = p.images.map(function (src, i) {
        return '<div class="ph"><img src="../' + esc(src) + '" alt="">' + (i === 0 ? '<span class="c">Главное</span>' : "") +
          '<div class="ctl"><button data-l="' + i + '" ' + (i === 0 ? "disabled" : "") + '>‹</button><button data-x="' + i + '">✕</button><button data-r="' + i + '" ' + (i === p.images.length - 1 ? "disabled" : "") + '>›</button></div></div>';
      }).join("");
    }
    drawPhotos();
    $("photos").onclick = function (e) {
      var b = e.target.closest("button"); if (!b) return; var d = b.dataset, i;
      if (d.x !== undefined) { p.images.splice(+d.x, 1); }
      else if (d.l !== undefined) { i = +d.l; if (i > 0) { var t = p.images[i]; p.images[i] = p.images[i - 1]; p.images[i - 1] = t; } }
      else if (d.r !== undefined) { i = +d.r; if (i < p.images.length - 1) { var t2 = p.images[i]; p.images[i] = p.images[i + 1]; p.images[i + 1] = t2; } }
      drawPhotos();
    };
    $("cat").onchange = function () { $("catnew").style.display = this.value === "__new" ? "block" : "none"; };
    $("color").onchange = function () { $("colorOther").style.display = this.value === "other" ? "grid" : "none"; };
    function refillModels() {
      var b = $("brand").value, list = modelsFor(b);
      $("model").innerHTML = modelOptsHtml(b, "");
      $("modelOtherBox").style.display = list.length ? "none" : "block";
    }
    $("brand").onchange = refillModels;
    $("model").onchange = function () { $("modelOtherBox").style.display = this.value === "__other" ? "block" : "none"; };
    $("back").onclick = function () { S.editing = null; loadList(); };
    $("pick").onclick = function () { $("file").click(); };
    $("file").onchange = function () {
      var files = Array.prototype.slice.call(this.files); this.value = "";
      if (!files.length) return;
      var room = 12 - p.images.length; files = files.slice(0, Math.max(0, room));
      var done = 0, prog = $("prog"); prog.style.display = "block"; prog.firstChild.style.width = "0";
      $("pick").disabled = true; $("save").disabled = true;
      (function next() {
        if (done >= files.length) { prog.style.display = "none"; $("pick").disabled = false; $("save").disabled = false; drawPhotos(); return; }
        shrink(files[done]).then(function (blob) {
          var fd = new FormData(); fd.append("file", blob, "photo.jpg");
          return api("upload", fd, true);
        }).then(function (j) {
          if (j.ok) { p.images.push(j.path); drawPhotos(); } else { alert((files[done].name || "фото") + ": " + (j.error || "ошибка")); }
        }).catch(function () { alert("Ошибка при загрузке"); }).then(function () {
          done++; prog.firstChild.style.width = Math.round(done / files.length * 100) + "%"; next();
        });
      })();
    };
    function collect() {
      var acc = p.kind === "accessory";
      var cat = acc ? ($("cat").value === "__new" ? $("catnew").value.trim() : $("cat").value) : $("brand").value;
      var nm = acc ? $("name").value : ($("model").value === "__other" ? $("modelOther").value : $("model").value);
      return { id: p.id, kind: p.kind, compat: $("compat").value, original: $("orig").checked, name: nm, category: cat, mem: $("mem").value, colorKey: $("color").value, colorRu: $("cru").value, colorKz: $("ckz").value,
        battery: $("bat").value, price: $("price").value, repair: $("rep").value, box: $("box").checked, gifts: $("gifts").checked,
        giftKz: p.giftKz || "Сыйлыққа: стекло, чехол, iCloud", giftRu: p.giftRu || "В подарок: стекло, чехол, iCloud", sold: !!p.sold, hidden: $("hid").checked, images: p.images };
    }
    var ks = document.querySelector(".kindsw");
    if (ks) ks.onclick = function (e) {
      var b = e.target.closest("button"); if (!b || b.dataset.k === p.kind) return;
      var cur = collect(); cur.kind = b.dataset.k;
      cur.category = cur.kind === "accessory" ? "Чехлы" : "iPhone"; cur.name = "";
      S.editing = cur; viewForm();
    };
    $("save").onclick = function () {
      var out = collect();
      $("save").disabled = true;
      api("save", { product: out }).then(function (j) {
        if (j.ok) { flash("ok", "Сохранено ✓"); S.editing = null; loadList(); }
        else { $("save").disabled = false; flash("err", j.error || "Ошибка"); var m = document.querySelector(".msg"); if (m) m.remove(); app.insertAdjacentHTML("afterbegin", flashHtml()); window.scrollTo(0, 0); }
      });
    };
  }

  // ---------- суретті жүктер алдында браузерде кішірейту
  function shrink(file) {
    return new Promise(function (resolve) {
      if (!window.createImageBitmap || !file.type || file.type.indexOf("image/") !== 0) return resolve(file);
      var mk = createImageBitmap(file, { imageOrientation: "from-image" }).catch(function () { return createImageBitmap(file); });
      mk.then(function (bmp) {
        var max = 1600, k = Math.min(1, max / Math.max(bmp.width, bmp.height));
        var c = document.createElement("canvas"); c.width = Math.round(bmp.width * k); c.height = Math.round(bmp.height * k);
        var ctx = c.getContext("2d"); ctx.fillStyle = "#fff"; ctx.fillRect(0, 0, c.width, c.height); ctx.drawImage(bmp, 0, 0, c.width, c.height);
        c.toBlob(function (b) { resolve(b || file); }, "image/jpeg", 0.86);
      }).catch(function () { resolve(file); });
    });
  }

  boot();
})();
</script>
</body>
</html>
