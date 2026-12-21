(function () {
  "use strict";

  // ---------- Тілдер / Языки ----------
  var I18N = {
    ru: {
      title: "NURBOMOBILE (nurbo.store) — купить iPhone и Samsung | телефоны",
      desc: "NURBOMOBILE (nurbo store): телефоны iPhone и Samsung с фото, ценой и состоянием. Закажите в корзине и оформите заказ через WhatsApp.",
      h1: "NURBOMOBILE — телефоны iPhone и Samsung",
      search: "iPhone 15, AirPods...", searchAria: "Поиск",
      all: "Все", cart: "Корзина", cartTitle: "Корзина", openCart: "Открыть корзину",
      nothing: "Ничего не найдено", cartEmpty: "Корзина пуста",
      total: "Итого", yourName: "Ваше имя", namePh: "Айгерим",
      send: "Отправить заказ в WhatsApp",
      add: "В корзину", goCart: "Перейти в корзину", ask: "Цену уточняйте", askShort: "цену уточнить",
      close: "Закрыть", langAria: "Язык: русский / казахский", themeAria: "Сменить тему: день / ночь", prev: "Назад", next: "Вперёд",
      greet: "Здравствуйте! Заказ с сайта NURBOMOBILE.", nameLbl: "Имя"
    },
    kz: {
      title: "NURBOMOBILE (nurbo.store) — iPhone, Samsung телефондарын сатып алу",
      desc: "NURBOMOBILE (nurbo store): iPhone және Samsung телефондары — фото, баға, күйі. Себетке салып, тапсырысты WhatsApp арқылы беріңіз.",
      h1: "NURBOMOBILE — iPhone және Samsung телефондары",
      search: "iPhone 15, AirPods...", searchAria: "Іздеу",
      all: "Барлығы", cart: "Себет", cartTitle: "Себет", openCart: "Себетті ашу",
      nothing: "Ештеңе табылмады", cartEmpty: "Себет бос",
      total: "Барлығы", yourName: "Атыңыз", namePh: "Айгерім",
      send: "WhatsApp-қа тапсырыс жіберу",
      add: "Себетке салу", goCart: "Себетке өту", ask: "Бағасын сұраңыз", askShort: "баға сұралады",
      close: "Жабу", langAria: "Тіл: орысша / қазақша", themeAria: "Тақырыпты ауыстыру: күн / түн", prev: "Алдыңғы", next: "Келесі",
      greet: "Сәлеметсіз бе! NURBOMOBILE сайтынан тапсырыс.", nameLbl: "Аты"
    }
  };
  var lang = "ru"; // клиенттер кіргенде әдепкі тіл — орысша
  try { var saved = localStorage.getItem("nurbo_lang"); if (saved === "ru" || saved === "kz") lang = saved; } catch (e) {}
  function T(key) { return I18N[lang][key]; }
  // { kz: ..., ru: ... } болса — таңдалған тілді қайтарады
  function L(v) {
    return (v && typeof v === "object" && !Array.isArray(v)) ? (v[lang] || v.ru || v.kz) : v;
  }

  var $ = function (id) { return document.getElementById(id); };
  var grid = $("grid"), chipsEl = $("chips"), searchEl = $("search"), emptyEl = $("empty");
  var ALL = "__all";
  var state = { category: ALL, query: "", cart: load() };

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
  function bigSrc(src) { return src.indexOf("images/") === 0 ? "images/lg/" + src.slice(7) : src; }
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
    PRODUCTS.forEach(function (p) { if (cats.indexOf(p.category) < 0) cats.push(p.category); });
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
  searchEl.addEventListener("input", function () {
    state.query = searchEl.value.trim().toLowerCase();
    renderGrid();
  });

  // ---------- Карточкалар ----------
  // Карточкалар БІР РЕТ салынады, кейін тек жасырылады/көрсетіледі немесе мәтіні жаңартылады —
  // сонда суреттер қайта жүктелмейді, жыпылықтау болмайды
  var gridBuilt = false;
  function renderGrid() {
    if (!gridBuilt) { grid.innerHTML = PRODUCTS.map(cardHtml).join(""); gridBuilt = true; }
    var shown = 0;
    PRODUCTS.forEach(function (p) {
      var card = grid.querySelector('.card[data-id="' + p.id + '"]');
      if (!card) return;
      var okCat = state.category === ALL || p.category === state.category;
      var hay = (p.name + " " + p.subtitle.kz + " " + p.subtitle.ru + " " + p.category).toLowerCase();
      var ok = okCat && (!state.query || hay.indexOf(state.query) >= 0);
      card.hidden = !ok;
      if (ok) shown++;
    });
    emptyEl.hidden = shown > 0;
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
    }
  }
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
      "<h3>" + esc(p.name) + "</h3>" +
      '<p class="sub">' + esc(L(p.subtitle)) + "</p>" +
      '<ul class="specs">' + (L(p.specs) || []).map(function (s) { return "<li>" + esc(s) + "</li>"; }).join("") + "</ul>" +
      (p.note ? '<p class="note">' + esc(L(p.note)) + "</p>" : "") +
      '<div class="price' + (p.price ? "" : " ask") + '">' + (p.price ? money(p.price) : esc(T("ask"))) + "</div>" +
      '<button type="button" class="add' + (qty ? " in" : "") + '" data-add="' + esc(p.id) + '">' +
      esc(addLabel(qty)) + "</button></article>";
  }

  grid.addEventListener("click", function (e) {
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
    lbImg.src = lbList[lbIdx];
    lbCounter.textContent = (lbIdx + 1) + " / " + lbList.length;
  }
  function stepLb(d) { lbIdx = (lbIdx + d + lbList.length) % lbList.length; showLb(); }
  function closeLb() { lb.hidden = true; if ($("sheet").hidden) document.body.classList.remove("lock"); }
  $("lbPrev").onclick = function () { stepLb(-1); };
  $("lbNext").onclick = function () { stepLb(1); };
  $("lbClose").onclick = closeLb;
  // Саусақпен жоғары/төмен итергенде сурет жабылады, оңға/солға сырғытқанда ауысады
  var lbStage = lb.querySelector(".lb-stage");
  var lbBars = lb.querySelectorAll(".lb-top, .lb-nav");
  var tx = null, ty = null, drag = null;
  function lbReset(animate) {
    lbStage.style.transition = animate ? "transform .2s ease" : "none";
    lbStage.style.transform = "";
    lb.style.background = "";
    for (var i = 0; i < lbBars.length; i++) lbBars[i].style.opacity = "";
  }
  lb.addEventListener("touchstart", function (e) {
    if (e.touches.length !== 1) { tx = null; return; }
    tx = e.touches[0].clientX; ty = e.touches[0].clientY; drag = null;
    lbStage.style.transition = "none";
  }, { passive: true });
  lb.addEventListener("touchmove", function (e) {
    if (tx === null) return;
    var dx = e.touches[0].clientX - tx, dy = e.touches[0].clientY - ty;
    if (!drag) {
      if (Math.abs(dx) < 8 && Math.abs(dy) < 8) return;
      drag = Math.abs(dy) > Math.abs(dx) ? "v" : "h";
    }
    if (drag === "v") {
      e.preventDefault();
      var k = Math.min(Math.abs(dy) / 400, 1);
      lbStage.style.transform = "translateY(" + dy + "px) scale(" + (1 - k * 0.15) + ")";
      lb.style.background = "rgba(15,16,48," + (1 - k * 0.75) + ")";
      for (var i = 0; i < lbBars.length; i++) lbBars[i].style.opacity = 1 - k;
    }
  }, { passive: false });
  lb.addEventListener("touchend", function (e) {
    if (tx === null) return;
    var dx = e.changedTouches[0].clientX - tx, dy = e.changedTouches[0].clientY - ty;
    var mode = drag; tx = null; drag = null;
    if (mode === "v") {
      if (Math.abs(dy) > 90) {
        lbStage.style.transition = "transform .18s ease-in";
        lbStage.style.transform = "translateY(" + (dy < 0 ? "-" : "") + "100vh)";
        setTimeout(function () { closeLb(); lbReset(false); }, 170);
      } else {
        lbReset(true);
      }
    } else if (mode === "h" && Math.abs(dx) > 50) {
      stepLb(dx < 0 ? 1 : -1);
    }
  });
  lb.addEventListener("touchcancel", function () { tx = null; drag = null; lbReset(true); });

  // ---------- Себет ----------
  var sheet = $("sheet");
  function changeQty(id, d) {
    var q = (state.cart[id] || 0) + d;
    if (q <= 0) delete state.cart[id]; else state.cart[id] = q;
    save(); updateUi();
  }
  function cartEntries() {
    return Object.keys(state.cart).map(function (id) { return { p: byId(id), q: state.cart[id] }; })
      .filter(function (x) { return x.p; });
  }
  function updateUi() {
    var entries = cartEntries();
    var count = entries.reduce(function (s, x) { return s + x.q; }, 0);
    $("cartCount").textContent = count;
    // карточкалардағы батырмалар
    var btns = grid.querySelectorAll("[data-add]");
    for (var i = 0; i < btns.length; i++) {
      var q = state.cart[btns[i].dataset.add] || 0;
      btns[i].textContent = addLabel(q);
      btns[i].classList.toggle("in", !!q);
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
  $("cartClose").onclick = function () {
    sheet.hidden = true; document.body.classList.remove("lock");
    sheet.style.height = sheet.style.top = sheet.style.bottom = "";
  };
  document.addEventListener("keydown", function (e) {
    if (e.key !== "Escape") return;
    if (!lb.hidden) closeLb(); else if (!sheet.hidden) $("cartClose").onclick();
  });

  // ---------- WhatsApp ----------
  var nameEl = $("custName");
  nameEl.value = localStorage.getItem("nurbo_name") || "";
  $("waSend").onclick = function () {
    var name = nameEl.value.trim();
    if (!name) { nameEl.parentNode.classList.add("err"); nameEl.focus(); return; }
    nameEl.parentNode.classList.remove("err");
    try { localStorage.setItem("nurbo_name", name); } catch (e) {}
    var entries = cartEntries(), total = 0;
    var lines = entries.map(function (x, i) {
      total += (x.p.price || 0) * x.q;
      return (i + 1) + ". " + x.p.name + " (" + L(x.p.subtitle) + ") × " + x.q + " — " + (x.p.price ? money(x.p.price * x.q) : T("askShort"));
    });
    var msg = T("greet") + "\n" + T("nameLbl") + ": " + name + "\n\n" + lines.join("\n") +
      "\n\n" + T("total") + ": " + money(total);
    window.open("https://wa.me/" + WA_NUMBER + "?text=" + encodeURIComponent(msg), "_blank", "noopener");
  };
  nameEl.addEventListener("input", function () { nameEl.parentNode.classList.remove("err"); });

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

  render();
})();
