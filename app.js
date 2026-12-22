(function () {
  "use strict";

  // ---------- Тілдер / Языки ----------
  var I18N = {
    ru: {
      title: "NURBOMOBILE — купить iPhone и Samsung | телефоны",
      desc: "NURBOMOBILE (nurbo store): телефоны iPhone и Samsung с фото, ценой и состоянием. Закажите в корзине и оформите заказ через WhatsApp.",
      h1: "NURBOMOBILE — телефоны iPhone и Samsung",
      search: "iPhone, цвет, ёмкость, цена", searchAria: "Поиск",
      all: "Все", cart: "Ваш товар", cartTitle: "Ваш товар", openCart: "Открыть ваш товар",
      nothing: "Ничего не найдено", cartEmpty: "Вы ещё ничего не выбрали",
      total: "Итого",
      send: "Отправить заказ в WhatsApp",
      add: "Выбрать", sold: "Продан", goCart: "Оформить заказ", ask: "Цену уточняйте", askShort: "цену уточнить",
      close: "Закрыть", heroTitle: "Проверенные телефоны", heroLead: "Телефоны проходят серьёзную проверку до того, как попасть к клиенту. Только качественные и самые выгодные модели.", pVer: "Проверка перед выдачей", pWar: "Гарантия", pClean: "1 год бесплатной чистки", rights: "Все права защищены", shareAria: "Поделиться", copied: "Ссылка скопирована", promoT: "Чехол, зарядка, кабель", promoS: "Оригинальные аксессуары", promoGo: "Смотреть →", secPhones: "Телефоны", secAcc: "Аксессуары", pTrade: "Trade-in: принимаем старый телефон в зачёт", tradeNote: "Нужен trade-in? Напишите в WhatsApp модель вашего старого телефона — оценим.", pGifts: "Стекло, чехол, iCloud и перенос данных — бесплатно", langAria: "Язык: русский / казахский", themeAria: "Сменить тему: день / ночь", prev: "Назад", next: "Вперёд",
      ttTitle: "Заказ почти готов", ttText: "TikTok не открывает WhatsApp. Нажмите ⋯ вверху справа и выберите «Открыть в браузере». Корзина сохранится.",
      ttLink: "Скопировать ссылку на заказ", ttOrder: "Скопировать текст заказа", copiedOrder: "Текст заказа скопирован", copyFail: "Не удалось скопировать",
      greet: "Здравствуйте! Заказ с сайта NURBOMOBILE."
    },
    kz: {
      title: "NURBOMOBILE — iPhone, Samsung телефондарын сатып алу",
      desc: "NURBOMOBILE (nurbo store): iPhone және Samsung телефондары — фото, баға, күйі. Себетке салып, тапсырысты WhatsApp арқылы беріңіз.",
      h1: "NURBOMOBILE — iPhone және Samsung телефондары",
      search: "iPhone, түс, ёмкость, баға", searchAria: "Іздеу",
      all: "Барлығы", cart: "Сіздің тауарыңыз", cartTitle: "Сіздің тауарыңыз", openCart: "Тауарыңызды ашу",
      nothing: "Ештеңе табылмады", cartEmpty: "Әлі ештеңе таңдалмады",
      total: "Барлығы",
      send: "WhatsApp-қа тапсырыс жіберу",
      add: "Таңдау", sold: "Сатылды", goCart: "Тапсырыс беру", ask: "Бағасын сұраңыз", askShort: "баға сұралады",
      close: "Жабу", heroTitle: "Тексерістен өткен телефондар", heroLead: "Тұтынушыларымызға берілмей жатып мықты тексерістен өткен жоғары сападағы ең қолайлы телефондар.", pVer: "Берер алдында тексеріледі", pWar: "Кепілдік", pClean: "1 жыл тегін тазалау", rights: "Барлық құқықтар қорғалған", shareAria: "Бөлісу", copied: "Сілтеме көшірілді", promoT: "Чехол, зарядка, кабель", promoS: "Түпнұсқа аксессуарлар", promoGo: "Көру →", secPhones: "Телефондар", secAcc: "Аксессуарлар", pTrade: "Trade-in: ескі телефонды айырбастауға аламыз", tradeNote: "Trade-in керек пе? WhatsApp-қа ескі телефоныңыздың үлгісін жазыңыз — бағалаймыз.", pGifts: "Стекло, чехол, iCloud, деректерді көшіру тегін", langAria: "Тіл: орысша / қазақша", themeAria: "Тақырыпты ауыстыру: күн / түн", prev: "Алдыңғы", next: "Келесі",
      ttTitle: "Тапсырыс дайын болуға жақын", ttText: "TikTok WhatsApp-ты ашпайды. Жоғарғы оң жақтағы ⋯ белгісін басып, «Браузерде ашу» («Открыть в браузере») дегенді таңдаңыз. Таңдаған тауарыңыз сақталады.",
      ttLink: "Тапсырыс сілтемесін көшіру", ttOrder: "Тапсырыс мәтінін көшіру", copiedOrder: "Тапсырыс мәтіні көшірілді", copyFail: "Көшіру мүмкін болмады",
      greet: "Сәлеметсіз бе! NURBOMOBILE сайтынан тапсырыс."
    }
  };
  var lang = "ru"; // клиенттер кіргенде әдепкі тіл — орысша
  try { var saved = localStorage.getItem("nurbo_lang"); if (saved === "ru" || saved === "kz") lang = saved; } catch (e) {}
  function T(key) { return I18N[lang][key]; }
  // { kz: ..., ru: ... } болса — таңдалған тілді қайтарады
  function L(v) {
    return (v && typeof v === "object" && !Array.isArray(v)) ? (v[lang] || v.ru || v.kz) : v;
  }

  var IN_TIKTOK = /BytedanceWebview|musical_ly|trill|ultralite|TikTok/i.test(navigator.userAgent);
  var $ = function (id) { return document.getElementById(id); };
  var grid = $("grid"), chipsEl = $("chips"), searchEl = $("search"), emptyEl = $("empty");
  var ALL = "__all";
  var state = { category: ALL, query: "", kind: "phone", cart: load() };
  function kindOf(p) { return p.kind === "accessory" ? "acc" : "phone"; }

  function load() {
    try { return JSON.parse(localStorage.getItem("nurbo_cart")) || {}; } catch (e) { return {}; }
  }
  function save() {
    try { localStorage.setItem("nurbo_cart", JSON.stringify(state.cart)); } catch (e) {}
  }
  function esc(s) {
    return String(s).replace(/[&<>"']/g, function (c) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
    });
  }
  function money(n) { return n.toLocaleString("ru-RU").replace(/\u00a0/g, " ") + " ₸"; }
  function byId(id) { return PRODUCTS.filter(function (p) { return p.id === id; })[0]; }

  // Уақытша сурет (images бос болса)
  function placeholder(name, i) {
    var hue = (name.length * 37 + i * 40) % 360;
    var svg = '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="750">' +
      '<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1">' +
      '<stop offset="0" stop-color="hsl(' + hue + ',60%,86%)"/><stop offset="1" stop-color="hsl(' + (hue + 40) + ',55%,70%)"/>' +
      '</linearGradient></defs><rect width="600" height="750" fill="url(#g)"/>' +
      '<rect x="205" y="170" width="190" height="410" rx="34" fill="rgba(255,255,255,.55)" stroke="rgba(0,0,0,.18)" stroke-width="6"/>' +
      '<text x="300" y="640" font-family="Arial" font-size="34" font-weight="700" text-anchor="middle" fill="rgba(0,0,0,.45)">' + esc(name) + '</text></svg>';
    return "data:image/svg+xml;charset=utf-8," + encodeURIComponent(svg);
  }
  // Галереяда жоғары сапалы нұсқа (images/lg/) ашылады
  function bigSrc(src) {
    src = src.split("?")[0];
    if (src.indexOf("images/") === 0) return "images/lg/" + src.slice(7);
    if (src.indexOf("uploads/") === 0) return "uploads/lg/" + src.slice(8);
    return src;
  }
  function imagesOf(p) {
    if (p.images && p.images.length) {
      return p.images.map(function (src) { return src + "?v=" + (window.SITE_V || "1"); });
    }
    return [0, 1, 2, 3].map(function (i) { return placeholder(p.name, i); });
  }

  // ---------- Статикалық мәтіндер ----------
  function applyStatic() {
    document.documentElement.lang = lang === "kz" ? "kk" : "ru";
    document.title = T("title");
    var meta = document.querySelector('meta[name="description"]');
    if (meta) meta.setAttribute("content", T("desc"));
    var n, i;
    n = document.querySelectorAll("[data-i18n]");
    for (i = 0; i < n.length; i++) n[i].textContent = T(n[i].getAttribute("data-i18n"));
    n = document.querySelectorAll("[data-i18n-ph]");
    for (i = 0; i < n.length; i++) n[i].setAttribute("placeholder", T(n[i].getAttribute("data-i18n-ph")));
    n = document.querySelectorAll("[data-i18n-aria]");
    for (i = 0; i < n.length; i++) n[i].setAttribute("aria-label", T(n[i].getAttribute("data-i18n-aria")));
    $("lang").textContent = lang.toUpperCase();
  }

  // ---------- Санаттар ----------
  function renderChips() {
    var cats = [ALL];
    PRODUCTS.forEach(function (p) { if (kindOf(p) === state.kind && cats.indexOf(p.category) < 0) cats.push(p.category); });
    chipsEl.innerHTML = cats.map(function (c) {
      return '<button type="button" class="chip' + (c === state.category ? " active" : "") + '" data-cat="' + esc(c) + '">' +
        esc(c === ALL ? T("all") : c) + "</button>";
    }).join("");
  }
  chipsEl.addEventListener("click", function (e) {
    var b = e.target.closest(".chip");
    if (!b) return;
    state.category = b.dataset.cat;
    renderChips(); renderGrid();
  });
  var segEl = $("seg");
  segEl.addEventListener("click", function (e) {
    var b = e.target.closest("button");
    if (!b || b.dataset.kind === state.kind) return;
    state.kind = b.dataset.kind; state.category = ALL;
    var bs = segEl.querySelectorAll("button");
    for (var i = 0; i < bs.length; i++) bs[i].classList.toggle("on", bs[i] === b);
    renderChips(); renderGrid();
  });
  searchEl.addEventListener("input", function () {
    state.query = normSearch(searchEl.value);
    renderGrid();
  });

  // ---------- Карточкалар ----------
  // Карточкалар БІР РЕТ салынады, кейін тек жасырылады/көрсетіледі немесе мәтіні жаңартылады —
  // сонда суреттер қайта жүктелмейді, жыпылықтау болмайды
  // Іздеу: атауы, санаты, түсі, жады, ёмкость (%), жөндеу күйі және баға бойынша (ё=е, бос орындарсыз да табады)
  function normSearch(t) { return String(t || "").toLowerCase().replace(/ё/g, "е").replace(/\s+/g, " ").trim(); }
  function hayOf(p) {
    if (p._hay) return p._hay;
    var price = p.price ? String(p.price) + " " + money(p.price) + " " + Math.round(p.price / 1000) + "к" : "";
    p._hay = normSearch([p.name, p.category, p.subtitle.kz, p.subtitle.ru, (p.specs.kz || []).join(" "), (p.specs.ru || []).join(" "), price].join(" "));
    return p._hay;
  }
  function matchesQuery(p, q) {
    if (!q) return true;
    var hay = hayOf(p), compactHay = hay.replace(/\s/g, ""), compactQ = q.replace(/\s/g, "");
    if (compactHay.indexOf(compactQ) >= 0) return true;
    return q.split(" ").every(function (tok) { return hay.indexOf(tok) >= 0; });
  }
  // Баға ауқымы: "300 мың / 300к / 300 тыс / 300000" -> 300 000–399 999 ₸, сонымен қатар алдыңғы 250 000–299 999 ₸
  function parseMoneyQuery(q) {
    var m = /^(\d{1,4})\s*(мың|мын|тыс|тысяч|тысячи|т|к|k)\.?$/.exec(q);
    var base = null;
    if (m) base = parseInt(m[1], 10) * 1000;
    else {
      var c = q.replace(/\s/g, "");
      if (/^\d{5,7}$/.test(c) && parseInt(c, 10) % 100000 === 0) base = parseInt(c, 10);
    }
    if (!base) return null;
    return { lo: base, hi: base + 99999, backLo: Math.max(0, base - 50000) };
  }
  var gridBuilt = false;
  function renderGrid() {
    if (!gridBuilt) { grid.innerHTML = PRODUCTS.map(cardHtml).join(""); gridBuilt = true; }
    var shown = 0, mq = parseMoneyQuery(state.query), ranked = [];
    PRODUCTS.forEach(function (p) {
      var card = grid.querySelector('.card[data-id="' + p.id + '"]');
      if (!card) return;
      var okCat = kindOf(p) === state.kind && (state.category === ALL || p.category === state.category);
      var ok;
      if (mq) {
        // алдымен 300–399 мың (арзаннан қымбатқа), содан кейін 250–299 мың (300-ге жақыны бірінші)
        var pr = p.price || 0;
        var key = null;
        if (pr >= mq.lo && pr <= mq.hi) key = pr - mq.lo;
        else if (pr >= mq.backLo && pr < mq.lo) key = 1e9 + (mq.lo - pr);
        ok = okCat && key !== null;
        if (ok) ranked.push({ card: card, key: key });
      } else {
        ok = okCat && matchesQuery(p, state.query);
        card.style.order = "";
      }
      card.hidden = !ok;
      if (ok) shown++;
    });
    ranked.sort(function (a, b) { return a.key - b.key; });
    ranked.forEach(function (r, i) { r.card.style.order = String(i); });
    emptyEl.hidden = shown > 0;
    var hasAcc = PRODUCTS.some(function (p) { return kindOf(p) === "acc"; });
    segEl.hidden = !hasAcc;
  }
  // Тіл ауысқанда тек мәтіндер жаңарады (суреттер тұрған орнында қалады)
  function refreshCardTexts() {
    var cards = grid.querySelectorAll(".card");
    for (var i = 0; i < cards.length; i++) {
      var c = cards[i], p = byId(c.dataset.id);
      if (!p) continue;
      c.querySelector(".sub").textContent = L(p.subtitle);
      c.querySelector(".specs").innerHTML = (L(p.specs) || []).map(function (t) { return "<li>" + esc(t) + "</li>"; }).join("");
      var note = c.querySelector(".note");
      if (note) note.textContent = L(p.note);
      c.querySelector(".price").textContent = p.price ? money(p.price) : T("ask");
      c.classList.toggle("is-sold", !!p.sold);
    }
  }
  var W_CHECK = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.7 2.7L16 9.5"/></svg>';
  var W_SHIELD = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.2 8.2-8 9-4.8-.8-8-4.5-8-9V6l8-3z"/><path d="M8.5 12l2.5 2.5L15.5 10"/></svg>';
  var W_SPARK = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l1.8 4.7L18.5 9.5l-4.7 1.8L12 16l-1.8-4.7L5.5 9.5l4.7-1.8z"/><path d="M19 15l.8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8z"/></svg>';
  var W_SHARE = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 15V3"/><path d="M8 7l4-4 4 4"/><path d="M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>';
  var W_SWAP = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 8h13l-3-3"/><path d="M20 16H7l3 3"/></svg>';
  function addLabel(qty) { return qty ? T("goCart") : T("add"); }
  function cardHtml(p) {
    var imgs = imagesOf(p);
    var qty = state.cart[p.id] || 0;
    return '<article class="card" data-id="' + esc(p.id) + '">' +
      '<div class="gallery"><div class="slides">' +
      imgs.map(function (src, i) {
        return '<img src="' + esc(src) + '" alt="' + esc(p.name) + '" loading="lazy" data-i="' + i + '">';
      }).join("") +
      '</div><div class="dots">' +
      imgs.map(function (_, i) { return "<i" + (i === 0 ? ' class="on"' : "") + "></i>"; }).join("") +
      "</div></div>" +
      '<div class="head"><div class="ht"><h3>' + esc(p.name) + "</h3>" +
      '<p class="sub">' + esc(L(p.subtitle)) + "</p></div>" +
      '<button type="button" class="share" data-share="' + esc(p.id) + '" aria-label="' + esc(T("shareAria")) + '">' + W_SHARE + "</button></div>" +
      '<ul class="specs">' + (L(p.specs) || []).map(function (s) { return "<li>" + esc(s) + "</li>"; }).join("") + "</ul>" +
      (p.note ? '<p class="note">' + esc(L(p.note)) + "</p>" : "") +
            (p.kind === "accessory" ? "" : '<div class="warranty">' +
      '<div class="row">' + W_CHECK + '<span data-i18n="pVer">' + esc(T("pVer")) + "</span></div>" +
      '<div class="row">' + W_SHIELD + '<span data-i18n="pWar">' + esc(T("pWar")) + "</span></div>" +
      '<div class="row">' + W_SPARK + '<span data-i18n="pClean">' + esc(T("pClean")) + "</span></div>" +
      '<div class="row">' + W_SWAP + '<span data-i18n="pTrade">' + esc(T("pTrade")) + "</span></div></div>") +
'<div class="price' + (p.price ? "" : " ask") + '">' + (p.price ? money(p.price) : esc(T("ask"))) + "</div>" +
      '<button type="button" class="add' + (qty ? " in" : "") + '" data-add="' + esc(p.id) + '"' + (p.sold ? " disabled" : "") + ">" +
      esc(p.sold ? T("sold") : addLabel(qty)) + "</button></article>";
  }

  grid.addEventListener("click", function (e) {
    var sh = e.target.closest("[data-share]");
    if (sh) { shareProduct(byId(sh.dataset.share)); return; }
    var add = e.target.closest("[data-add]");
    if (add) {
      // тауар себетте болса — себетке өтеміз, болмаса — салады
      if (state.cart[add.dataset.add]) $("cartOpen").onclick(); else changeQty(add.dataset.add, 1);
      return;
    }
    var img = e.target.closest(".slides img");
    if (img) {
      var p = byId(img.closest(".card").dataset.id);
      openLightbox(imagesOf(p).map(bigSrc), +img.dataset.i);
    }
  });
  // ---------- Бөлісу ----------
  var toastEl = null, toastTimer;
  function toast(msg) {
    if (!toastEl) { toastEl = document.createElement("div"); toastEl.className = "toast"; document.body.appendChild(toastEl); }
    toastEl.textContent = msg; toastEl.classList.add("show");
    clearTimeout(toastTimer); toastTimer = setTimeout(function () { toastEl.classList.remove("show"); }, 2000);
  }
  function copyOld(t) {
    return new Promise(function (res, rej) {
      var ta = document.createElement("textarea"), ok = false;
      ta.value = t; ta.readOnly = true; ta.style.cssText = "position:fixed;top:0;left:0;opacity:0;font-size:16px";
      document.body.appendChild(ta);
      try { ta.focus({ preventScroll: true }); ta.select(); ta.setSelectionRange(0, t.length); ok = document.execCommand("copy"); } catch (e) {}
      document.body.removeChild(ta);
      if (ok) res(); else rej(new Error("copy"));
    });
  }
  // clipboard API жоқ болса немесе рұқсат бермесе — ескі тәсіл
  function copyText(t) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
      try { return navigator.clipboard.writeText(t).catch(function () { return copyOld(t); }); } catch (e) {}
    }
    return copyOld(t);
  }
  function shareProduct(p) {
    if (!p) return;
    var url = location.origin + location.pathname + "#" + p.id;
    var sub = L(p.subtitle);
    var bat = (L(p.specs) || []).filter(function (x) { return /^(Ёмкость|Ёмкость|Батарея)/.test(x); })[0];
    var text = p.name + (sub ? ", " + sub : "") + (bat ? ", " + bat : "") + " — " + (p.price ? money(p.price) : T("askShort"));
    if (navigator.share) {
      navigator.share({ title: p.name, text: text, url: url }).catch(function () {});
    } else {
      copyText(text + "\n" + url).then(function () { toast(T("copied")); }).catch(function () { window.prompt("", url); });
    }
  }
  // Сілтеме арқылы нақты карточкаға өту: nurbo.store/#id
  function openFromHash() {
    var id = decodeURIComponent((location.hash || "").slice(1));
    var p = id && byId(id);
    if (!p) return;
    state.kind = kindOf(p); state.category = ALL; state.query = ""; searchEl.value = "";
    var bs = segEl.querySelectorAll("button");
    for (var i = 0; i < bs.length; i++) bs[i].classList.toggle("on", bs[i].dataset.kind === state.kind);
    renderChips(); renderGrid();
    var card = grid.querySelector('.card[data-id="' + p.id + '"]');
    if (!card) return;
    card.scrollIntoView({ block: "start" });
    card.classList.add("flash");
    setTimeout(function () { card.classList.remove("flash"); }, 2200);
  }
  window.addEventListener("hashchange", openFromHash);

  // Нүктелерді жаңарту (свайп кезінде)
  grid.addEventListener("scroll", function (e) {
    var s = e.target;
    if (!s.classList || !s.classList.contains("slides")) return;
    var i = Math.round(s.scrollLeft / s.clientWidth);
    var dots = s.parentNode.querySelectorAll(".dots i");
    for (var k = 0; k < dots.length; k++) dots[k].className = k === i ? "on" : "";
  }, true);

  // ---------- Галерея ----------
  var lb = $("lightbox"), lbImg = $("lbImg"), lbCounter = $("lbCounter");
  var lbList = [], lbIdx = 0;
  function openLightbox(list, i) {
    lbList = list; lbIdx = i; lb.hidden = false; document.body.classList.add("lock"); showLb();
  }
  function showLb() {
    if (typeof resetZoom === "function") resetZoom(false);
    lbImg.src = lbList[lbIdx];
    lbCounter.textContent = (lbIdx + 1) + " / " + lbList.length;
  }
  function stepLb(d) { lbIdx = (lbIdx + d + lbList.length) % lbList.length; showLb(); }
  function closeLb() { lb.hidden = true; if (typeof resetZoom === "function") resetZoom(false); if ($("sheet").hidden) document.body.classList.remove("lock"); }
  $("lbPrev").onclick = function () { stepLb(-1); };
  $("lbNext").onclick = function () { stepLb(1); };
  $("lbClose").onclick = closeLb;
  // Жест: екі саусақпен жақындату (pinch), үлкейгенде сүйреу, қос түрту; 1x кезінде —
  // жоғары/төмен итеру (жабу) және оңға/солға сырғыту (ауыстыру)
  var lbStage = lb.querySelector(".lb-stage");
  var lbBars = lb.querySelectorAll(".lb-top, .lb-nav");
  var MAX_ZOOM = 4;
  var zoom = { s: 1, x: 0, y: 0 };
  var gest = null;          // { type: "swipe" | "pan" | "pinch", ... }
  var lastTap = { t: 0, x: 0, y: 0 };

  function applyZoom(animate) {
    lbImg.style.transition = animate ? "transform .2s ease" : "none";
    lbImg.style.transform = (zoom.s === 1 && !zoom.x && !zoom.y) ? "" :
      "translate(" + zoom.x + "px," + zoom.y + "px) scale(" + zoom.s + ")";
  }
  function resetZoom(animate) { zoom = { s: 1, x: 0, y: 0 }; applyZoom(animate); }
  function clampZoom() {
    var r = lbStage.getBoundingClientRect();
    var iw = lbImg.naturalWidth || r.width, ih = lbImg.naturalHeight || r.height;
    var k = Math.min(r.width / iw, r.height / ih);
    var mx = Math.max(0, (iw * k * zoom.s - r.width) / 2);
    var my = Math.max(0, (ih * k * zoom.s - r.height) / 2);
    zoom.x = Math.min(mx, Math.max(-mx, zoom.x));
    zoom.y = Math.min(my, Math.max(-my, zoom.y));
  }
  function stageCenter() {
    var r = lbStage.getBoundingClientRect();
    return { x: r.left + r.width / 2, y: r.top + r.height / 2 };
  }
  function dist(a, b) { return Math.sqrt(Math.pow(a.clientX - b.clientX, 2) + Math.pow(a.clientY - b.clientY, 2)); }
  function swipeReset(animate) {
    lbStage.style.transition = animate ? "transform .2s ease" : "none";
    lbStage.style.transform = "";
    lb.style.background = "";
    for (var i = 0; i < lbBars.length; i++) lbBars[i].style.opacity = "";
  }
  function toggleZoomAt(cx, cy) {
    if (zoom.s > 1) { resetZoom(true); return; }
    var c = stageCenter(), ns = 2.5;
    zoom.s = ns;
    zoom.x = (cx - c.x) * (1 - ns);
    zoom.y = (cy - c.y) * (1 - ns);
    clampZoom(); applyZoom(true);
  }

  lb.addEventListener("touchstart", function (e) {
    if (e.touches.length >= 2) {
      swipeReset(false);
      var t0 = e.touches[0], t1 = e.touches[1], c = stageCenter();
      var mx = (t0.clientX + t1.clientX) / 2 - c.x, my = (t0.clientY + t1.clientY) / 2 - c.y;
      gest = { type: "pinch", d0: dist(t0, t1) || 1, s0: zoom.s, x0: zoom.x, y0: zoom.y, mx0: mx, my0: my };
      lbImg.style.transition = "none";
      return;
    }
    var t = e.touches[0];
    if (zoom.s > 1) {
      gest = { type: "pan", sx: t.clientX, sy: t.clientY, x0: zoom.x, y0: zoom.y, moved: false };
      lbImg.style.transition = "none";
    } else {
      gest = { type: "swipe", sx: t.clientX, sy: t.clientY, drag: null };
      lbStage.style.transition = "none";
    }
  }, { passive: true });

  lb.addEventListener("touchmove", function (e) {
    if (!gest) return;
    if (gest.type === "pinch" && e.touches.length >= 2) {
      e.preventDefault();
      var t0 = e.touches[0], t1 = e.touches[1], c = stageCenter();
      var ns = Math.min(MAX_ZOOM, Math.max(0.7, gest.s0 * dist(t0, t1) / gest.d0));
      var mx = (t0.clientX + t1.clientX) / 2 - c.x, my = (t0.clientY + t1.clientY) / 2 - c.y;
      // жақындату орталығы саусақтардың астында қалатындай
      var cxp = (gest.mx0 - gest.x0) / gest.s0, cyp = (gest.my0 - gest.y0) / gest.s0;
      zoom.s = ns; zoom.x = mx - cxp * ns; zoom.y = my - cyp * ns;
      applyZoom(false);
      return;
    }
    var t = e.touches[0];
    if (!t) return;
    var dx = t.clientX - gest.sx, dy = t.clientY - gest.sy;
    if (gest.type === "pan") {
      e.preventDefault();
      if (Math.abs(dx) > 4 || Math.abs(dy) > 4) gest.moved = true;
      zoom.x = gest.x0 + dx; zoom.y = gest.y0 + dy;
      clampZoom(); applyZoom(false);
      return;
    }
    if (gest.type === "swipe") {
      if (!gest.drag) {
        if (Math.abs(dx) < 8 && Math.abs(dy) < 8) return;
        gest.drag = Math.abs(dy) > Math.abs(dx) ? "v" : "h";
      }
      if (gest.drag === "v") {
        e.preventDefault();
        var k = Math.min(Math.abs(dy) / 400, 1);
        lbStage.style.transform = "translateY(" + dy + "px) scale(" + (1 - k * 0.15) + ")";
        lb.style.background = "rgba(15,16,48," + (1 - k * 0.75) + ")";
        for (var i = 0; i < lbBars.length; i++) lbBars[i].style.opacity = 1 - k;
      }
    }
  }, { passive: false });

  lb.addEventListener("touchend", function (e) {
    if (!gest) return;
    var g = gest;
    if (g.type === "pinch") {
      if (e.touches.length === 1) {
        // бір саусақ қалса — сүйреуге ауысамыз
        var rt = e.touches[0];
        if (zoom.s < 1.05) { resetZoom(true); gest = null; return; }
        clampZoom(); applyZoom(true);
        gest = { type: "pan", sx: rt.clientX, sy: rt.clientY, x0: zoom.x, y0: zoom.y, moved: true };
        return;
      }
      if (zoom.s < 1.05) resetZoom(true); else { clampZoom(); applyZoom(true); }
      gest = null; return;
    }
    var t = e.changedTouches[0], dx = t.clientX - g.sx, dy = t.clientY - g.sy;
    gest = null;
    if (g.type === "pan") {
      if (!g.moved) { // қос түрту — кішірейту
        var now = Date.now();
        if (now - lastTap.t < 300 && Math.abs(t.clientX - lastTap.x) < 30 && Math.abs(t.clientY - lastTap.y) < 30) {
          lastTap.t = 0; toggleZoomAt(t.clientX, t.clientY);
        } else lastTap = { t: now, x: t.clientX, y: t.clientY };
      }
      return;
    }
    if (g.drag === "v") {
      if (Math.abs(dy) > 90) {
        lbStage.style.transition = "transform .18s ease-in";
        lbStage.style.transform = "translateY(" + (dy < 0 ? "-" : "") + "100vh)";
        setTimeout(function () { closeLb(); swipeReset(false); }, 170);
      } else swipeReset(true);
    } else if (g.drag === "h") {
      if (Math.abs(dx) > 50) stepLb(dx < 0 ? 1 : -1);
    } else if (Math.abs(dx) < 10 && Math.abs(dy) < 10) { // қос түрту — үлкейту
      var now2 = Date.now();
      if (now2 - lastTap.t < 300 && Math.abs(t.clientX - lastTap.x) < 30 && Math.abs(t.clientY - lastTap.y) < 30) {
        lastTap.t = 0; toggleZoomAt(t.clientX, t.clientY);
      } else lastTap = { t: now2, x: t.clientX, y: t.clientY };
    }
  });
  lb.addEventListener("touchcancel", function () {
    gest = null; swipeReset(true);
    if (zoom.s < 1.05) resetZoom(true);
  });

  // ---------- Себет ----------
  var sheet = $("sheet");
  function changeQty(id, d) {
    var q = (state.cart[id] || 0) + d;
    if (q <= 0) delete state.cart[id]; else state.cart[id] = q;
    save(); updateUi();
    if (IN_TIKTOK && /[?&]cart=/.test(location.search)) setCartInUrl(cartParam());
  }
  function cartEntries() {
    return Object.keys(state.cart).map(function (id) { return { p: byId(id), q: state.cart[id] }; })
      .filter(function (x) { return x.p && !x.p.sold; });
  }
  function updateUi() {
    var entries = cartEntries();
    var count = entries.reduce(function (s, x) { return s + x.q; }, 0);
    $("cartCount").textContent = count;
    var hasAccP = PRODUCTS.some(function (p) { return kindOf(p) === "acc" && !p.sold; });
    $("accPromo").hidden = !(hasAccP && entries.length);
    var tn = document.querySelector(".trade-note");
    if (tn) tn.hidden = !entries.some(function (x) { return x.p.kind !== "accessory"; });
    // карточкалардағы батырмалар
    var btns = grid.querySelectorAll("[data-add]");
    for (var i = 0; i < btns.length; i++) {
      var q = state.cart[btns[i].dataset.add] || 0;
      var pr = byId(btns[i].dataset.add);
      var sold = !!(pr && pr.sold);
      btns[i].textContent = sold ? T("sold") : addLabel(q);
      btns[i].disabled = sold;
      btns[i].classList.toggle("in", !!q && !sold);
    }
    // себет парағы
    var total = entries.reduce(function (s, x) { return s + (x.p.price || 0) * x.q; }, 0);
    $("cartTotal").textContent = money(total);
    $("waSend").disabled = !entries.length;
    $("cartItems").innerHTML = entries.length ? entries.map(function (x) {
      return '<div class="line"><div class="line-top"><span>' + esc(x.p.name) + " " + esc(L(x.p.subtitle).split(",")[0]) + "</span><span>" +
        (x.p.price ? money(x.p.price) : esc(T("ask"))) + '</span></div>' +
        '<div class="qty"><button type="button" data-q="-1" data-id="' + esc(x.p.id) + '">−</button><span>' + x.q +
        '</span><button type="button" data-q="1" data-id="' + esc(x.p.id) + '">+</button></div></div>';
    }).join("") : '<p class="cart-empty">' + esc(T("cartEmpty")) + "</p>";
  }
  $("cartItems").addEventListener("click", function (e) {
    var b = e.target.closest("[data-q]");
    if (b) changeQty(b.dataset.id, +b.dataset.q);
  });
  // iPhone: пернетақта ашылғанда себет парағы көрінетін аймаққа сыятындай болсын
  var vv = window.visualViewport;
  function fitSheet() {
    if (!vv || sheet.hidden) return;
    sheet.style.height = vv.height + "px";
    sheet.style.top = vv.offsetTop + "px";
    sheet.style.bottom = "auto";
  }
  if (vv) { vv.addEventListener("resize", fitSheet); vv.addEventListener("scroll", fitSheet); }
  $("cartOpen").onclick = function () {
    sheet.hidden = false; document.body.classList.add("lock"); fitSheet();
  };
  $("accPromo").onclick = function () {
    $("cartClose").onclick();
    var b = segEl.querySelector('[data-kind="acc"]');
    if (b) b.click();
    segEl.scrollIntoView({ behavior: "smooth", block: "start" });
  };
  $("cartClose").onclick = function () {
    sheet.hidden = true; document.body.classList.remove("lock");
    sheet.style.height = sheet.style.top = sheet.style.bottom = "";
  };
  document.addEventListener("keydown", function (e) {
    if (e.key !== "Escape") return;
    if (!ttModal.hidden) closeTt(); else if (!lb.hidden) closeLb(); else if (!sheet.hidden) $("cartClose").onclick();
  });

  // ---------- WhatsApp ----------
  function orderText() {
    var entries = cartEntries(), total = 0;
    var lines = entries.map(function (x, i) {
      total += (x.p.price || 0) * x.q;
      return (i + 1) + ". " + x.p.name + " (" + L(x.p.subtitle) + ") × " + x.q + " — " + (x.p.price ? money(x.p.price * x.q) : T("askShort"));
    });
    return T("greet") + "\n\n" + lines.join("\n") +
      "\n\n" + T("total") + ": " + money(total);
  }
  $("waSend").onclick = function () {
    if (IN_TIKTOK) { leaveTikTok(); return; }
    window.open("https://wa.me/" + WA_NUMBER + "?text=" + encodeURIComponent(orderText()), "_blank", "noopener");
  };

  // ---------- TikTok ішкі браузері wa.me сілтемесін бұғаттайды ----------
  // Себет URL-ге жазылады (?cart=id:саны,id:саны) да, сайт сыртқы браузерде ашылады
  function cartParam() {
    return cartEntries().map(function (x) { return encodeURIComponent(x.p.id) + ":" + x.q; }).join(",");
  }
  function setCartInUrl(val) {
    var rest = location.search.slice(1).split("&").filter(function (s) { return s && s.split("=")[0] !== "cart"; });
    if (val) rest.push("cart=" + val);
    try { history.replaceState(null, "", location.pathname + (rest.length ? "?" + rest.join("&") : "") + location.hash); } catch (e) {}
  }
  function orderPath() { return location.host + "/?cart=" + cartParam(); }

  var ttModal = $("ttModal"), stopWait = null;
  $("ttPhone").textContent = "+" + WA_NUMBER.replace(/^(\d)(\d{3})(\d{3})(\d{2})(\d{2})$/, "$1 $2 $3 $4 $5");
  function closeTt() { ttModal.hidden = true; }
  $("ttClose").onclick = closeTt;
  ttModal.addEventListener("click", function (e) { if (e.target === ttModal) closeTt(); });
  function copyBtn(id, getText, okKey) {
    $(id).onclick = function () {
      copyText(getText()).then(function () { toast(T(okKey)); }, function () { toast(T("copyFail")); });
    };
  }
  copyBtn("ttLink", function () { return "https://" + orderPath(); }, "copied");
  copyBtn("ttOrder", orderText, "copiedOrder");

  function leaveTikTok() {
    if (stopWait) stopWait();
    setCartInUrl(cartParam());
    var ua = navigator.userAgent, target = "";
    if (/Android/i.test(ua)) target = "intent://" + orderPath() + "#Intent;scheme=https;action=android.intent.action.VIEW;end";
    else if (/iPhone|iPad|iPod/i.test(ua) || (/Macintosh/i.test(ua) && navigator.maxTouchPoints > 1)) target = "x-safari-https://" + orderPath();
    if (!target) { ttModal.hidden = false; return; }
    // 1,5 секундта бет жасырылмаса — сыртқы браузер ашылмады, нұсқау көрсетеміз
    var timer = setTimeout(function () { stopWait(); ttModal.hidden = false; }, 1500);
    function onVis() { if (document.hidden) stopWait(); }
    stopWait = function () {
      clearTimeout(timer); stopWait = null;
      document.removeEventListener("visibilitychange", onVis);
      window.removeEventListener("pagehide", stop);
    };
    function stop() { if (stopWait) stopWait(); }
    document.addEventListener("visibilitychange", onVis);
    window.addEventListener("pagehide", stop);
    try { location.href = target; } catch (e) {}
  }

  // ?cart= сілтемесімен кіру: тек бар тауарлар алынады, баға әрқашан каталогтан
  function openFromCart() {
    var m = /[?&]cart=([^&]*)/.exec(location.search);
    if (!m) return;
    var raw = "", next = {};
    try { raw = decodeURIComponent(m[1]); } catch (e) {}
    raw.split(",").forEach(function (s) {
      var a = /^(.+):(\d{1,2})$/.exec(s), p = a && byId(a[1]);
      if (p && !p.sold && +a[2] > 0) next[p.id] = +a[2];
    });
    if (Object.keys(next).length) {
      state.cart = next; save(); updateUi();
      $("cartOpen").onclick();
    }
    if (!IN_TIKTOK) setCartInUrl("");
  }

  // ---------- Тіл ауыстырғыш RU ⇄ KZ ----------
  function render() { applyStatic(); renderChips(); renderGrid(); refreshCardTexts(); updateUi(); }
  $("lang").onclick = function () {
    lang = lang === "ru" ? "kz" : "ru";
    try { localStorage.setItem("nurbo_lang", lang); } catch (e) {}
    render();
  };

  // ---------- Күндіз / түн ----------
  $("theme").onclick = function () {
    var cur = document.documentElement.getAttribute("data-theme") === "dark" ? "dark" : "light";
    var next = cur === "dark" ? "light" : "dark";
    document.documentElement.setAttribute("data-theme", next);
    try { localStorage.setItem("nurbo_theme", next); } catch (e) {}
    var m = document.querySelector('meta[name="theme-color"]');
    if (m) m.setAttribute("content", next === "dark" ? "#0f1020" : "#4f46e5");
  };

  // Логотипті / атауды басса — беттің басына көтеріледі
  function toTop() {
    if (location.hash) { try { history.replaceState(null, "", location.pathname + location.search); } catch (e) {} }
    window.scrollTo({ top: 0, behavior: "smooth" });
  }
  var brandEl = $("brandTop");
  brandEl.addEventListener("click", toTop);
  brandEl.addEventListener("keydown", function (e) { if (e.key === "Enter" || e.key === " ") { e.preventDefault(); toTop(); } });

  // Сервер тізімді бетке тікелей салады (window.__PRODUCTS): сонда ескі/өшірілген тауарлар жыпылықтамайды
  var inlineLoaded = Array.isArray(window.__PRODUCTS);
  if (inlineLoaded) {
    PRODUCTS.length = 0;
    window.__PRODUCTS.forEach(function (p) { PRODUCTS.push(p); });
  }

  render();
  openFromHash();
  if (inlineLoaded || !window.fetch) openFromCart();

  // Тауарларды серверден (админ панелінен) жүктеу; болмаса products.js ішіндегі сақтық тізім қалады
  (function loadRemote() {
    if (!window.fetch || inlineLoaded) return;
    var done = false;
    var ctl = window.AbortController ? new AbortController() : null;
    var timer = setTimeout(function () { if (ctl) ctl.abort(); }, 4000);
    fetch("products.php?t=" + Date.now(), { cache: "no-store", signal: ctl ? ctl.signal : undefined })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (d) {
        clearTimeout(timer);
        if (done || !d || !Array.isArray(d.products)) { openFromCart(); return; }
        done = true;
        PRODUCTS.length = 0;
        d.products.forEach(function (p) { PRODUCTS.push(p); });
        gridBuilt = false;
        render();
        openFromHash();
        openFromCart();
      })
      .catch(function () { if (!done) openFromCart(); });
  })();
})();
