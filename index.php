<?php
require __DIR__ . '/catalog.php';
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');
$NM_PRODUCTS = nm_public_products(__DIR__);

// Бөлісу сілтемесі: nurbo.store/?p=ID -> preview-де сол телефонның фотосы мен бағасы
$OG = [
    'title' => 'NURBOMOBILE (nurbo.store) — купить iPhone и Samsung | телефоны',
    'desc'  => 'NURBOMOBILE (nurbo store): телефоны iPhone и Samsung с фото, ценой и состоянием. Закажите в корзине и оформите заказ через WhatsApp.',
    'url'   => 'https://nurbo.store/',
    'img'   => 'https://nurbo.store/og-image.jpg?v=2',
    'w'     => 1200, 'h' => 630, 'alt' => 'NURBO MOBILE',
];
$reqId = isset($_GET['p']) && is_string($_GET['p']) ? $_GET['p'] : '';
if ($reqId !== '') {
    foreach ($NM_PRODUCTS as $sp) {
        if ($sp['id'] !== $reqId) { continue; }
        $ttl = $sp['name'] . ($sp['subtitle']['ru'] !== '' ? ', ' . $sp['subtitle']['ru'] : '');
        $dp = $sp['specs']['ru'];
        $dp[] = $sp['price'] ? number_format($sp['price'], 0, '', ' ') . ' ₸' : 'Цену уточняйте';
        $OG['title'] = ($sp['sold'] ? 'Продан: ' : '') . $ttl . ' — NURBOMOBILE';
        $OG['desc']  = implode(' · ', $dp);
        $OG['url']   = 'https://nurbo.store/?p=' . rawurlencode($sp['id']);
        if (!empty($sp['images'][0])) {
            $rel = ltrim(preg_replace('/\?.*$/', '', (string)$sp['images'][0]), '/');
            $big = preg_replace('#^(images|uploads)/#', '$1/lg/', $rel);
            $use = is_file(__DIR__ . '/' . $big) ? $big : $rel;
            if (preg_match('#^(images|uploads)/(lg/)?[A-Za-z0-9._-]+$#', $use) && is_file(__DIR__ . '/' . $use)) {
                $OG['img'] = 'https://nurbo.store/' . $use;
                $dim = @getimagesize(__DIR__ . '/' . $use);
                if ($dim) { $OG['w'] = (int)$dim[0]; $OG['h'] = (int)$dim[1]; }
                $OG['alt'] = $ttl;
            }
        }
        break;
    }
}
function nm_h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?><!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, viewport-fit=cover">
  <title>NURBOMOBILE (nurbo.store) — купить iPhone и Samsung | телефоны</title>
  <meta name="description" content="NURBOMOBILE (nurbo store): телефоны iPhone и Samsung с фото, ценой и состоянием. Закажите в корзине и оформите заказ через WhatsApp.">
  <meta name="keywords" content="nurbostore, nurbo store, nurbo.store, NURBOMOBILE, iPhone, Samsung, телефоны, купить iPhone, iPhone 13, iPhone 13 Pro, смартфоны Казахстан">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="https://nurbo.store/">
  <meta name="theme-color" content="#4f46e5">
  <script>
    (function () {
      var t = null;
      try { t = localStorage.getItem("nurbo_theme"); } catch (e) {}
      if (t !== "dark" && t !== "light") t = (window.matchMedia && matchMedia("(prefers-color-scheme: dark)").matches) ? "dark" : "light";
      document.documentElement.setAttribute("data-theme", t);
      var m = document.querySelector('meta[name="theme-color"]'); if (m) m.setAttribute("content", t === "dark" ? "#0f1020" : "#4f46e5");
    })();
  </script>
  <link rel="icon" href="favicon.ico" sizes="any">
  <link rel="icon" href="favicon.svg" type="image/svg+xml">
  <link rel="apple-touch-icon" href="apple-touch-icon.png">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="NURBOMOBILE">
  <meta property="og:title" content="<?php echo nm_h($OG['title']); ?>">
  <meta property="og:description" content="<?php echo nm_h($OG['desc']); ?>">
  <meta property="og:url" content="<?php echo nm_h($OG['url']); ?>">
  <meta property="og:image" content="<?php echo nm_h($OG['img']); ?>">
  <meta property="og:image:type" content="image/jpeg">
  <meta property="og:image:width" content="<?php echo (int)$OG['w']; ?>">
  <meta property="og:image:height" content="<?php echo (int)$OG['h']; ?>">
  <meta property="og:image:alt" content="<?php echo nm_h($OG['alt']); ?>">
  <meta property="og:locale" content="ru_RU">
  <meta property="og:locale:alternate" content="kk_KZ">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?php echo nm_h($OG['title']); ?>">
  <meta name="twitter:description" content="<?php echo nm_h($OG['desc']); ?>">
  <meta name="twitter:image" content="<?php echo nm_h($OG['img']); ?>">
  <script type="application/ld+json"><?php echo nm_jsonld($NM_PRODUCTS); ?></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css?v=42">
</head>
<body>
  <header class="topbar">
    <div class="brand" id="brandTop" role="button" tabindex="0" aria-label="NURBOMOBILE">
      <span class="logo">NM</span>
      <span class="brand-name">NURBOMOBILE</span>
    </div>
    <div class="actions">
      <button class="round" id="lang" type="button" data-i18n-aria="langAria">RU</button>
      <button class="round" id="theme" type="button" data-i18n-aria="themeAria">
        <svg class="i-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
        <svg class="i-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
      </button>
      <button class="cart-btn" id="cartOpen" type="button" data-i18n-aria="openCart">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/><path d="M2 3h3l2.7 11.5a2 2 0 0 0 2 1.5h7.7a2 2 0 0 0 2-1.5L21 7H6"/></svg>
        <span class="badge" id="cartCount">0</span>
      </button>
    </div>
  </header>

  <main class="container">
    <h1 class="sr-only" data-i18n="h1">NURBOMOBILE — телефоны iPhone и Samsung</h1>
    <section class="hero">
      <div class="hero-head">
        <div class="hero-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.2 8.2-8 9-4.8-.8-8-4.5-8-9V6l8-3z"/><path d="M8.5 12l2.5 2.5L15.5 10"/></svg></div>
        <h2 data-i18n="heroTitle">Проверенные телефоны</h2>
      </div>
      <p class="sr-only" data-i18n="heroLead">Телефоны проходят серьёзную проверку до того, как попасть к клиенту. Только качественные и самые выгодные модели.</p>
      <div class="marquee">
        <div class="marquee-track">
          <div class="pills-set">
        <span class="pill"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.7 2.7L16 9.5"/></svg><span data-i18n="pVer">Проверка перед выдачей</span></span>
        <span class="pill"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.2 8.2-8 9-4.8-.8-8-4.5-8-9V6l8-3z"/><path d="M8.5 12l2.5 2.5L15.5 10"/></svg><span data-i18n="pWar">Гарантия</span></span>
        <span class="pill"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l1.8 4.7L18.5 9.5l-4.7 1.8L12 16l-1.8-4.7L5.5 9.5l4.7-1.8z"/><path d="M19 15l.8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8z"/></svg><span data-i18n="pClean">1 год бесплатной чистки</span></span>
        <span class="pill"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13M5 12v8a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-8M8.5 8a2.5 2.5 0 1 1 0-5C11 3 12 8 12 8s1-5 3.5-5a2.5 2.5 0 1 1 0 5"/></svg><span data-i18n="pGifts">Стекло, чехол, iCloud и перенос данных — бесплатно</span></span>
      </div>
          <div class="pills-set" aria-hidden="true">
        <span class="pill"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.7 2.7L16 9.5"/></svg><span data-i18n="pVer">Проверка перед выдачей</span></span>
        <span class="pill"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.2 8.2-8 9-4.8-.8-8-4.5-8-9V6l8-3z"/><path d="M8.5 12l2.5 2.5L15.5 10"/></svg><span data-i18n="pWar">Гарантия</span></span>
        <span class="pill"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l1.8 4.7L18.5 9.5l-4.7 1.8L12 16l-1.8-4.7L5.5 9.5l4.7-1.8z"/><path d="M19 15l.8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8z"/></svg><span data-i18n="pClean">1 год бесплатной чистки</span></span>
        <span class="pill"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13M5 12v8a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-8M8.5 8a2.5 2.5 0 1 1 0-5C11 3 12 8 12 8s1-5 3.5-5a2.5 2.5 0 1 1 0 5"/></svg><span data-i18n="pGifts">Стекло, чехол, iCloud и перенос данных — бесплатно</span></span>
      </div>
        </div>
      </div>
    </section>
    <div class="seg" id="seg" role="tablist"><button type="button" class="on" data-kind="phone" data-i18n="secPhones">Телефоны</button><button type="button" data-kind="acc" data-i18n="secAcc">Аксессуары</button></div>
    <input class="search" id="search" type="search" data-i18n-ph="search" data-i18n-aria="searchAria" autocomplete="off">
    <nav class="chips" id="chips"></nav>
    <section class="grid" id="grid" aria-live="polite"></section>
    <noscript><p>NURBOMOBILE (nurbo.store): <?php echo nm_noscript_text($NM_PRODUCTS); ?>. Включите JavaScript для каталога. WhatsApp: +7 700 729 05 05.</p></noscript>
    <p class="empty" id="empty" hidden data-i18n="nothing">Ничего не найдено</p>
  </main>
  <footer class="site-foot"><p>© 2026 NURBOMOBILE · <span data-i18n="rights">Все права защищены</span></p></footer>

  <!-- Галерея -->
  <div class="lightbox" id="lightbox" hidden>
    <div class="lb-top">
      <span id="lbCounter">1 / 1</span>
      <button class="icon-btn" id="lbClose" type="button" data-i18n-aria="close">×</button>
    </div>
    <div class="lb-stage"><img id="lbImg" alt=""></div>
    <div class="lb-nav">
      <button class="icon-btn" id="lbPrev" type="button" data-i18n-aria="prev">‹</button>
      <button class="icon-btn" id="lbNext" type="button" data-i18n-aria="next">›</button>
    </div>
  </div>

  <!-- Корзина -->
  <div class="sheet" id="sheet" hidden>
    <div class="sheet-head">
      <h2 data-i18n="cartTitle">Ваш товар</h2>
      <button class="icon-btn light" id="cartClose" type="button" data-i18n-aria="close">×</button>
    </div>
    <div class="sheet-items" id="cartItems"></div>
    <div class="sheet-foot">
      <button type="button" class="acc-promo" id="accPromo" hidden><span class="tx"><b data-i18n="promoT"></b><span data-i18n="promoS"></span></span><span class="go" data-i18n="promoGo"></span></button>
      <p class="trade-note" data-i18n="tradeNote"></p>
      <div class="total"><span data-i18n="total">Итого</span><strong id="cartTotal">0 ₸</strong></div>
      <button class="wa-btn" id="waSend" type="button" data-i18n="send">Отправить заказ в WhatsApp</button>
    </div>
  </div>

  <!-- Сайтты жаңартқанда осы нөмірді (v) 1-ге үлкейтіңіз: браузер жаңа файлдарды алады -->
  <script>window.SITE_V = "42";</script>
  <script>window.__PRODUCTS = <?php echo nm_json_inline($NM_PRODUCTS); ?>;</script>
  <script src="products.js?v=42"></script>
  <script src="app.js?v=42"></script>
</body>
</html>
