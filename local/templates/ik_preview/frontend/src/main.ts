import {createPredictive} from "./predictive";
import {tree,departments,oils,mountMenu,menuPosition} from "./server";
import { picture, pagination, pageSizes, sizeLabels } from "./catalog-ui";
import { storefront } from "./store";
import { openAuth, profile } from "./auth";
import "@fontsource-variable/golos-text";
import "./style.scss";
import "./content.scss";
import "./content";
import logo from "./assets/logo.svg";
import icons from "./icons.json";
import data from "./data.json";
import nav from "./nav.json";
const photos = import.meta.glob<string>("./assets/home*.png", {
  eager: true,
  import: "default",
});
const site = location.origin;
const icon = (key: keyof typeof icons) => icons[key] ?? icons.package;
const esc = (x: string) =>
  x
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;");
const $ = <T extends HTMLElement = HTMLElement>(s: string) =>
  document.querySelector<T>(s)!;
const link = (text: string, path: string) =>
  `<a href="${site}${esc(path)}">${esc(text)}</a>`;
const money = (n: number) => n.toLocaleString("ru-RU") + " ₽";
const cities = ["Челябинск", "Копейск", "Троицк", "Пермь"],
  shops = [
    [
      ["Блюхера, 101", "Ежедневно с 8:00 до 20:00"],
      ["Бажова, 91, корп. 1", "Ежедневно с 9:00 до 21:00"],
      ["Победы, 390а · ТРК «Викинг»", "Ежедневно с 9:00 до 21:00"],
      ["Северная, 52/2", "Ежедневно с 9:00 до 21:00"],
      [
        "Каслинская, 25 / Победы, 172",
        "Пн–пт 9:30–19:30 · Сб 10:00–18:00 · Вс выходной",
      ],
    ],
    [
      ["Кирова, 25", "Ежедневно с 9:00 до 20:00"],
      ["Победы, 31", "Ежедневно с 9:00 до 21:00"],
    ],
    [["Ленина, 109", "Пн–пт 9:00–19:00 · Сб–вс 9:00–17:00"]],
    [["Писарева, 34", "Ежедневно с 9:00 до 21:00"]],
  ];
const labels = ["Товары", "Новости", "Статьи и видео", "Ответы на вопросы"];
const brand = `<a class="brand" href="${tree ? "/" : "#home"}"><img src="${logo}" alt="Интерком — автокомпоненты"></a>`;
const down = icon("chevron-down");
let query = "масло",
  tab = 0,
  page = 1,
  size = pageSizes[0],
  available = false,
  sort = 0,
  city = 0,
  store = 0;
try {
  const saved = sessionStorage.getItem("ik-preview-branch");
  if (saved && /^\d+-\d+$/.test(saved)) {
    const [town, branch] = saved.split("-").map(Number);
    if (shops[town]?.[branch]) [city, store] = [town, branch];
  }
} catch {}
$("header").innerHTML = `
<div class="wrap top">
<button data-city>${icon("map-pin")}<span class="city">${cities[city]}</span>${down}</button>
<div>${link("Магазины", "/shops/")}${link("Доставка и оплата", "/info/usloviya-dostavki.php")}${link("Новости", "/info/news/")}</div>
<div><a href="mailto:ishop@interkom-l.com">ishop@interkom-l.com</a><a href="tel:+73512201888">+7 (351) 220-18-88</a><span class="social"><svg role="img" aria-label="MAX" viewBox="0 0 24 24"><defs><linearGradient id="a" x1="0%" y1="0%" x2="95%" y2="100%"><stop stop-color="#00BFFF"/><stop offset=".48" stop-color="#485BFF"/><stop offset="1" stop-color="#A020FF"/></linearGradient></defs><rect width="24" height="24" rx="8" fill="url(#a)"/><path fill-rule="evenodd" fill="white" d="M4 19C5 16 3 14 3.8 10A8.4 8.4 0 1 1 9 20Q7 19 6 19.8Q3.5 21 4 19ZM7 12Q7 15 8.5 17L10 16.5A5.1 5.1 0 1 0 7 12Z"/></svg><svg role="img" aria-label="Telegram" viewBox="0 0 24 24"><circle cx="12" cy="12" r="12" fill="#229ED9"/><path fill="white" d="M5 11.6 18 6.5Q19.3 6 19 7.5L17 17.4Q16.8 18.6 15.6 18L11 14.6Q10.4 14.1 11.2 13.4L16 9Q16.6 8.3 15.6 8.9L9 13.1Q8.4 13.5 7.5 13.2L5 12.5Q4 12.1 5 11.6Z"/></svg></span></div>
<button data-auth>${icon("user")} <span>${profile ? esc(profile.buyer || "Мой профиль") : "Вход / Регистрация"}</span></button></div>
<div class="wrap core"><button class="mobile" data-menu aria-label="Каталог">${icon("menu")}${icon("x")}<span>Каталог</span></button>${brand}
<form role="search"><label>${icon("search")}<input type="search" autocomplete="off" placeholder="Название или артикул" aria-label="Название или артикул" value="масло"><button type="button" aria-label="Очистить" data-clear>${icon("x")}</button></label><button class="primary">Найти</button><div class="suggest panel" hidden></div></form>
<button class="mobile" data-auth aria-label="${profile ? "Мой профиль" : "Войти"}">${icon("user")}</button><a class="basket" aria-label="Корзина" href="#cart">${icon("shopping-cart")}<span>Корзина<small>0 ₽</small></span></a></div>
<nav><div class="wrap"><button data-menu>${icon("menu")} Каталог</button>
${[0, 1, 2, 3].map((n) => `<button data-menu="${n}">${["Масла", "Расходные материалы", "Ходовая часть", "Шины и диски"][n]}</button>`).join("")}
${link("% Распродажа", "/catalog/rasprodazha/")}${link("Уценка", "/catalog/utsenennye-tovary/")}${link("Акции", "/info/actions/")}</div></nav>
<section id="catalog-menu" class="mega panel" hidden></section>`;
$("footer").innerHTML = `<div class="wrap foot">${brand}
${[
  [
    "О компании",
    "О компании",
    "Новости",
    "Статьи",
    "Вакансии",
    "Отзывы",
    "Реквизиты",
  ],
  [
    "Покупателям",
    "Магазины",
    "Доставка и оплата",
    "Акции",
    "Вопрос-ответ",
    "Видео",
    "Правила продажи",
    "Возврат",
  ],
  ["Партнёрам", "Поставщики", "Условия для оптовиков", "Стать партнёром"],
]
  .map(
    ([title, ...list], i) =>
      `<section><b>${title}</b>${list
        .map((s, j) =>
          link(
            s,
            [
              [
                "/info/o-kompanii/",
                "/info/news/",
                "/info/articles/",
                "/info/vacancies/",
                "/otzyvy/",
                "/info/o-kompanii/rekvizity/",
              ],
              [
                "/shops/",
                "/info/usloviya-dostavki.php",
                "/info/actions/",
                "/info/questions/",
                "/info/videos/",
                "/upload/pravila.pdf",
                "/upload/pravila.pdf",
              ],
              ["/info/brand/", "/wholesale/", "/franchise_application/"],
            ][i][j],
          ),
        )
        .join("")}</section>`,
  )
  .join("")}</div>
<div class="wrap copy">© Интерком-Л, 2026 <span>Предпросмотр · Локальная база Битрикса</span></div>`;
import type { Item as Product } from "./store";
type Article = { name: string; kind: string; url: string };
const products = (JSON.parse($("#catalog-data").textContent!) as Product[]).map(
  (p) => ({
    ...p,
    name: tree ? p.name : p.name
      .replace(/^Масло /i, "")
      .replace(/(\d+W)(\d+)/i, "$1-$2")
      .replace(/(\d)л\b/i, "$1 л")
      .replace(/(\d)л(?= |$)/i, "$1 л"),
  }),
);
const normalize = (s: string) => s.toLowerCase().replace(/[^а-яёa-z0-9]/gi, "");
function matches(s: string, q: string) {
  return q
    .trim()
    .split(/\s+/)
    .every((word) => normalize(s).includes(normalize(word)));
}
function lookup(q: string) {
  const oils = products.filter((p) =>
    matches("масло моторное " + p.name + " " + p.brand + " " + p.article, q),
  );
  const articles = (data.slice(1) as Article[][]).map((arr) =>
    arr.filter((a) => matches(a.name + " масло", q)),
  );
  return { oils, articles };
}
const branchState = (product: Product, index: number) => {
  const warehouse = city === 0 ? [19, 20, 10, 13][index] : undefined;
  if (warehouse === undefined) return "unknown";
  if (product.stores.includes(warehouse)) return "available";
  return product.emptyStores.includes(warehouse) ? "empty" : "unknown";
};
const stock = (id: number) => {
  const product = products.find((p) => p.id === id);
  return product
    ? shops[city].filter(
        (_, index) => branchState(product, index) === "available",
      )
    : [];
};
function image(p: Product) {
  return picture(p);
}
function product(p: Product) {
  const list = stock(p.id);
  const count = list.length;
  return `<article class="product">${image(p)}<div>
 <strong><a href="#product/${p.id}">${esc(p.name)}</a></strong>
 <small>${p.article ? "Артикул " + esc(p.article) : "Моторное масло"}</small>
 ${
   count
     ? `<details><summary>В ${count} магазин${count === 1 ? "е" : "ах"} ${down}</summary>
 <div class="panel stock"><b>${cities[city]}</b><button data-close aria-label="Закрыть">${icon("x")}</button>
 ${list
   .map(
     ([address, hours], i) =>
       `<div><span>${address}${address === shops[city][store][0] ? " · ваш магазин" : ""}</span><small>${hours
         .replace("Ежедневно с ", "")
         .replace(" до ", "–")
         .replace(/(^|\s|–)(\d):/g, "$10$2:")}</small></div>`,
   )
   .join("")}</div></details>`
     : "<small>Наличие не подтверждено</small>"
 }
 </div><b class="price">${money(p.price)}</b></article>`;
}
let refinement = "",
  previousPage = 1;
const refinements = [
  "масло 5W-40",
  "масло 10W-40",
  "масло TAKAYAMA",
  "TAKAYAMA",
  "KIXX",
];
function refineButton(s: string) {
  const active = refinement === s;
  return `<button data-refine="${s}" aria-pressed="${active}" aria-label="${active ? "Снять уточнение" : "Уточнить"}: ${s}">${s.startsWith("масло") ? icon("search") : ""}${s}${icon("x")}</button>`;
}
function select(name: string, values: string[], selected: number) {
  const key = name === "Сортировка" ? "sort" : "size";
  return `<div class="select"><button data-select="${key}" aria-label="${name}: ${values[selected]}" aria-haspopup="menu" aria-controls="${key}-options" aria-expanded="false">${values[selected]}${down}</button>
 <div class="panel options" role="menu" id="${key}-options" aria-label="${name}" hidden>${values.map((v, i) => `<button role="menuitemradio" tabindex="-1" data-option="${i}" aria-checked="${selected === i}">${v}${selected === i ? icon("check") : ""}</button>`).join("")}</div></div>`;
}
function closeOptions() {
  document
    .querySelectorAll<HTMLElement>(".options:not([hidden])")
    .forEach((menu) => {
      menu.hidden = true;
      menu.previousElementSibling?.setAttribute("aria-expanded", "false");
    });
}
function showOptions(btn: HTMLElement) {
  closeOptions();
  const menu = btn.nextElementSibling as HTMLElement;
  menu.hidden = false;
  btn.setAttribute("aria-expanded", "true");
  menu.style.left = "";
  menu.style.right = "0";
  if (menu.getBoundingClientRect().left < 12) {
    menu.style.left = "0";
    menu.style.right = "auto";
  }
  menu
    .querySelector<HTMLElement>("[aria-checked=true]")
    ?.focus({ preventScroll: true });
}
document.addEventListener("focusin", (e) => {
  if (!(e.target as HTMLElement).closest(".select")) closeOptions();
});
function resultTitle(filter: string) {
  const extra = filter
    .split(" ")
    .filter((word) => word && !matches(query, word));
  return "Результаты поиска «" + esc([query, ...extra].join(" ")) + "»";
}
function render() {
  if (shop.draw()) return;
  let { oils, articles } = lookup(query);
  if (available) oils = oils.filter((p) => stock(p.id).length);
  const choices = refinements.filter(
    (s) =>
      s === refinement ||
      (oils.some((p) => matches("масло " + p.name, s)) && !matches(query, s)),
  );
  if (refinement)
    oils = oils.filter((p) => matches("масло " + p.name, refinement));
  if (sort) oils.sort((a, b) => (a.price - b.price) * (sort === 1 ? 1 : -1));
  const sets = [oils, ...articles],
    total = sets.reduce((n, a) => a.length + n, 0),
    items = sets[tab];
  page = Math.min(page, Math.max(1, Math.ceil(items.length / size)));
  const start = (page - 1) * size,
    end = Math.min(start + size, items.length),
    pages = Math.ceil(items.length / size);
  $("main").innerHTML =
    `<div class="result-title"><h1 aria-live="polite">${resultTitle(tab ? "" : refinement)}</h1>
 ${tab ? "" : choices.map((s) => `<span aria-hidden="true">${resultTitle(s)}</span>`).join("")}</div>
 <p class="count" aria-live="polite">Всего найдено ${total}</p>
 <div class="toolbar"><div class="tabs">${labels.map((s, i) => `<button aria-pressed="${tab === i}" data-tab="${i}">${s} <span>${sets[i].length}</span></button>`).join("")}</div>
 <div class="controls">${
   !tab
     ? `<label class="switch"><input type="checkbox" role="switch" ${available ? "checked" : ""}>В наличии</label>
 <div class="sort">${icon("arrow-up")}${icon("arrow-down")}${select("Сортировка", ["По релевантности", "Сначала дешевле", "Сначала дороже"], sort)}</div>`
     : ""
 }
 ${select("На странице", sizeLabels, pageSizes.indexOf(size))}</div></div>
 ${!tab && choices.length ? `<div class="quick">${choices.map(refineButton).join("")}</div>` : ""}
 <div class="layout ${tab ? "full" : ""}">${
   tab
     ? ""
     : `<aside>${choices.some((s) => s.startsWith("масло")) ? "<h3>Уточнить запрос</h3>" : ""}${choices
         .filter((s) => s.startsWith("масло"))
         .map(refineButton)
         .join("")}
  <h3>В каталоге</h3>${link("Моторные масла", "/catalog/maslo_i_tekhnicheskie_zhidkosti/maslo_motornoe_1/")}${link("Масла для трансмиссии", "/catalog/maslo_i_tekhnicheskie_zhidkosti/maslo_dlya_transmissii/")}
 ${choices.some((s) => !s.startsWith("масло")) ? "<h3>Бренды</h3>" : ""}${choices
   .filter((s) => !s.startsWith("масло"))
   .map(refineButton)
   .join("")}</aside>`
 }
 <section>${
   items
     .slice(start, end)
     .map((p) =>
       "price" in p
         ? product(p)
         : `<article><small>${p.kind}</small><strong>${link(p.name, p.url)}</strong></article>`,
     )
     .join("") ||
   `<h2>Ничего не нашли</h2><p>Попробуйте другое название или проверьте артикул.</p><button class="primary" data-q="масло">Показать масла</button>`
 }
 ${items.length ? `<div class="pages"><span>${start + 1}–${end} из ${items.length}</span>${pagination(page, pages, "page")}</div>` : ""}</section></div>`;
}
const input = $<HTMLInputElement>("header input[type=search]"),
  suggest = $(".suggest"),
  mega = $(".mega"),
  dialog = $<HTMLDialogElement>("dialog");
let remotePredict: ReturnType<typeof createPredictive> | undefined;
function closePanels() {
  remotePredict?.cancel();
  suggest.hidden = true;
  hideMenu();
  document
    .querySelectorAll(".product details[open]")
    .forEach((x) => x.removeAttribute("open"));
}
function run(q: string) {
  if (tree) {location.assign("/search/?q="+encodeURIComponent(q));return;}
  refinement = "";
  if (location.hash !== "#search") history.pushState(null, "", "#search");
  window.scrollTo(0, 0);
  query = q.trim() || "масло";
  input.value = query;
  available = false;
  page = 1;
  sort = 0;
  const { oils, articles } = lookup(query);
  tab = Math.max(
    0,
    [oils, ...articles].findIndex((x) => x.length),
  );
  closePanels();
  render();
}
function predict() {
  const q = input.value.trim();
  hideMenu();
  if (!q) {
    suggest.hidden = true;
    return;
  }
  const { oils, articles } = lookup(q);
  const options = [
    "масло 5W-40",
    "масло 10W-40",
    "масло TAKAYAMA",
    "масло KIXX",
  ].filter((s) => matches(s, q));
  suggest.innerHTML = `<section><h3>Подсказки</h3>${(options.length ? options : [q]).map((s) => `<button data-q="${esc(s)}">${icon("search")}${esc(s)}</button>`).join("")}</section>
 <section><h3>Товары</h3>${
   oils
     .slice(0, 3)
     .map(
       (p) =>
         `<a href="#product/${p.id}">${image(p)}<span>${esc(p.name)}</span><b>${money(p.price)}</b></a>`,
     )
     .join("") ||
   (articles.some((x) => x.length)
     ? "Есть совпадения в публикациях"
     : "Нет совпадений")
 }
 <button class="primary">Все результаты поиска</button></section>`;
  suggest.hidden = false;
}
if (tree) remotePredict=createPredictive(input,suggest,hideMenu);
else { input.oninput = predict; input.onfocus = predict; }
$<HTMLFormElement>("header form").onsubmit = (e) => {
  e.preventDefault();
  if (tree) { location.assign("/search/?q="+encodeURIComponent(input.value.trim())); return; }
  run(input.value);
  input.blur();
};
const triggers = [
  ...document.querySelectorAll<HTMLButtonElement>("[data-menu]"),
];
for (const trigger of triggers) {
  trigger.setAttribute("aria-controls", "catalog-menu");
  trigger.setAttribute("aria-expanded", "false");
}
let menuTrigger: HTMLButtonElement | null = null;
function hideMenu() {
  mega.hidden = true;
  menuTrigger?.setAttribute("aria-expanded", "false");
  menuTrigger = null;
}
const header = $("header");
function pinHeader() {
  const compact = header.getBoundingClientRect().bottom <= 64.5;
  if (compact === header.classList.contains("compact-header")) return;
  header.classList.toggle("compact-header", compact);
  if (menuTrigger && !menuTrigger.offsetWidth) {
    menuTrigger.setAttribute("aria-expanded", "false");
    menuTrigger = triggers.find(button => !!button.offsetWidth) ?? null;
    menuTrigger?.setAttribute("aria-expanded", String(!mega.hidden));
  }
}
window.addEventListener("scroll", pinHeader, { passive: true });
window.addEventListener("resize", pinHeader);
pinHeader();
function shopCaption() {
  return `<span><small>${cities[city]} · Мой магазин</small><strong>${shops[city][store][0]}</strong></span>`;
}
function catalog(n: number, trigger: HTMLButtonElement | null = menuTrigger) {
  menuTrigger?.setAttribute("aria-expanded", "false");
  menuTrigger = trigger;
  menuTrigger?.setAttribute("aria-expanded", "true");
  suggest.hidden = true;
  remotePredict?.cancel();
  if (tree) {
    const previous=mega.hidden ? 0 : menuPosition();
    mega.innerHTML=departments(n,esc);
    mega.querySelectorAll(".menu-store [aria-live]").forEach(caption=>caption.innerHTML=shopCaption());
    mega.hidden=false;
    mountMenu(mega,previous);
    return;
  }
  const [title, , ...sections] = nav[n] as [string, string, ...string[][]];
  const direct = trigger?.dataset.menu === "2";
  const groups = direct
    ? sections.filter(([label]) => label === "Ходовая часть")
    : sections;
  mega.innerHTML = `<div class="wrap"><aside>
 ${nav.map(([s, k], i) => `<button data-group="${i}" aria-pressed="${n === i}">${icon(k as keyof typeof icons)}${s}${icon("chevron-right")}</button>`).join("")}
 ${link("Весь каталог", "/catalog/")}
 <div class="menu-store"><button data-city aria-haspopup="dialog">${icon("map-pin")}<span aria-live="polite">${shopCaption()}</span>${down}</button></div></aside><section><button data-dismiss aria-label="Закрыть">${icon("x")}</button><h2>${direct ? "Ходовая часть" : title}</h2><div class="groups">${groups.map(([s, ...list]) => `<div>${direct ? "" : `<h3>${s}</h3>`}${list.map((v) => link(v, "/search/?q=" + encodeURIComponent(v))).join("")}</div>`).join("")}</div></section></div>`;
  mega.hidden = false;
}
function stores(n: number) {
  dialog.innerHTML = `<button data-dismiss aria-label="Закрыть">${icon("x")}</button><h2>Выберите магазин</h2>
 <div class="towns">${cities.map((c, i) => `<button data-town="${i}" aria-pressed="${i === n}">${c}</button>`).join("")}</div>
 ${shops[n].map(([s, h], i) => `<button data-shop="${n}-${i}" aria-pressed="${city === n && store === i}">${city === n && store === i ? icon("check") : ""}${s}<small>${h}</small></button>`).join("")}`;
  if (!dialog.open) dialog.showModal();
}
document.addEventListener("keydown", (e) => {
  const focused = (e.target as HTMLElement).closest<HTMLElement>(".select");
  if (focused) {
    const btn = focused.querySelector("button")!;
    const entries = Array.from(
      focused.querySelectorAll<HTMLButtonElement>("[role=menuitemradio]"),
    );
    if (e.key === "Escape") {
      closeOptions();
      btn.focus();
      return;
    }
    if (e.key === "Tab") {
      closeOptions();
      btn.focus();
      return;
    }
    if (["ArrowDown", "ArrowUp", "Home", "End"].includes(e.key)) {
      e.preventDefault();
      if (btn === e.target) {
        showOptions(btn);
        return;
      }
      const i = entries.indexOf(e.target as HTMLButtonElement);
      entries[
        e.key === "Home"
          ? 0
          : e.key === "End"
            ? entries.length - 1
            : (i + entries.length + (e.key === "ArrowDown" ? 1 : -1)) %
              entries.length
      ].focus();
      return;
    }
  }
  if (e.key === "Escape") {
    if (dialog.open) return;
    menuTrigger?.focus({ preventScroll: true });
    closePanels();
    input.blur();
  }
  if (!suggest.hidden && ["ArrowDown", "ArrowUp"].includes(e.key)) {
    const all = [input, ...suggest.querySelectorAll<HTMLElement>("button,a")];
    const idx = all.indexOf(document.activeElement as HTMLElement);
    if (idx >= 0) {
      e.preventDefault();
      all[
        (idx + (e.key === "ArrowDown" ? 1 : -1) + all.length) % all.length
      ].focus();
    }
  }
});
document.addEventListener("click", (e) => {
  const target = e.target as HTMLElement;
  document.querySelectorAll(".product details[open]").forEach((x) => {
    if (!x.contains(target)) x.removeAttribute("open");
  });
  if (!target.closest("header form")) { suggest.hidden = true; remotePredict?.cancel(); }
  if (!target.closest(".mega,[data-menu],dialog")) hideMenu();
  if (!target.closest(".select")) closeOptions();
  const btn = target.closest("button");
  if (!btn) return;
  const d = btn.dataset;
  if (d.select) {
    if (btn.getAttribute("aria-expanded") === "true") closeOptions();
    else showOptions(btn);
    return;
  }
  if (d.option !== undefined) {
    const key = btn.closest(".select")!.querySelector("button")!.dataset.select;
    if (location.hash === "#catalog") {
      shop.option(key!, +d.option);
      return;
    }
    if (key === "sort") sort = +d.option;
    else size = pageSizes[+d.option];
    page = 1;
    render();
    $(`[data-select="${key}"]`).focus({ preventScroll: true });
    return;
  }
  if (d.refine) {
    if (!refinement) previousPage = page;
    refinement = refinement === d.refine ? "" : d.refine;
    page = refinement ? 1 : previousPage;
    render();
    const active = document.querySelector<HTMLElement>(
      `${matchMedia("(max-width:959px)").matches ? ".quick" : "aside"} [data-refine="${d.refine}"]`,
    );
    active?.focus({ preventScroll: true });
    return;
  }
  if (d.auth !== undefined) {
    closePanels();
    openAuth(icons.x);
    return;
  }
  if (d.close !== undefined) closePanels();
  if (d.dismiss !== undefined) {
    if (dialog.open && dialog.contains(btn)) dialog.close();
    else closePanels();
  }
  if (d.city !== undefined) {
    if (!mega.contains(btn)) closePanels();
    stores(city);
  }
  if (d.town) stores(+d.town);
  if (d.shop) {
    [city, store] = d.shop.split("-").map(Number);
    $(".city").textContent = cities[city];
    try {
      sessionStorage.setItem("ik-preview-branch", d.shop);
    } catch {}
    mega.querySelectorAll(".menu-store [aria-live]").forEach(caption=>caption.innerHTML=shopCaption());
    dialog.close();
    page = 1;
    render();
  }
  if (d.menu !== undefined) {
    if (menuTrigger === btn) hideMenu();
    else {
      catalog(Number(d.menu), btn);
      mega.scrollTop = 0;
    }
  }
  if (d.group !== undefined) {
    catalog(
      +d.group,
      $("nav [data-menu]").offsetWidth
        ? $<HTMLButtonElement>("nav [data-menu]")
        : $<HTMLButtonElement>(".mobile[data-menu]"),
    );
    if (!tree) mega.querySelector("section")?.scrollIntoView({ block: "nearest" });
  }
  if (d.clear !== undefined) {
    input.value = "";
    input.focus({ preventScroll: true });
    if (remotePredict) remotePredict.update(); else predict();
  }
  if (d.q !== undefined) {
    e.preventDefault();
    run(d.q);
  }
  if (d.tab) {
    tab = +d.tab;
    page = 1;
    render();
    $(`[data-tab="${tab}"]`).focus({ preventScroll: true });
  }
  if (d.page) {
    page = +d.page;
    render();
    $(".toolbar").scrollIntoView();
  }
});
$("main").onchange = (e) => {
  const x = e.target as HTMLInputElement;
  if (location.hash === "#catalog") {
    if (x.hasAttribute("data-ready")) shop.toggle(x.checked);
    return;
  }
  if (location.hash !== "#search" || !x.matches(".switch input")) return;
  available = x.checked;
  page = 1;
  render();
  $(".switch input").focus({ preventScroll: true });
};
const shop = storefront({
  products: products.map((p) => ({
    ...p,
    name: esc(p.name),
    article: esc(p.article),
    brand: esc(p.brand),
    volume: esc(p.volume),
    viscosity: esc(p.viscosity),
  })),
  photos,
  icon,
  money,
  select,
  stock,
  branchState,
  articles: data[2] as Article[],
  location: () => ({
    city,
    store,
    cityName: cities[city],
    addresses: shops[city],
  }),
  route,
  openStores: () => stores(city),
});
// Keep a separate listing snapshot for each history entry and for the product breadcrumb.
if (!tree) history.scrollRestoration = "manual";
let fromCatalog: ReturnType<typeof shop.catalogSnapshot> | undefined;
function route() {
  closePanels();
  closeOptions();
  shop.resetDetail();
  if (tree && ["#catalog","#catalog/all","#home"].includes(location.hash)) {
    location.replace(location.hash==="#home"?"/":location.hash==="#catalog"?oils:"/catalog/");
    return;
  }
  input.value = tree ? new URLSearchParams(location.search).get("q") || "" : location.hash === "#search" ? query : "";
  const saved = history.state?.ikCatalog ?? fromCatalog;
  fromCatalog = undefined;
  if (saved && location.hash === "#catalog") {
    history.replaceState({ ...history.state, ikCatalog: saved }, "");
    shop.restoreCatalog(saved);
    pinHeader();
    return;
  }
  if (saved && location.hash.startsWith("#product/")) {
    history.replaceState({ ...history.state, ikCatalog: saved }, "");
  }
  render();
  if (!tree || location.hash) window.scrollTo(0, 0);
  pinHeader();
}
document.addEventListener("click", (e) => {
  const a = (e.target as HTMLElement).closest("a");
  if (!a) return;
  if (tree) {
    const href=a.getAttribute("href");
    if (href==="#home") a.href="/";
    if (href==="#catalog/all") a.href="/catalog/";
    if (href==="#catalog") a.href=oils;
    if (href?.startsWith("#")) closePanels();
    return;
  }
  if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) return;
  if (location.hash === "#catalog" && a.hash.startsWith("#product/")) {
    fromCatalog = shop.catalogSnapshot();
    history.replaceState({ ...history.state, ikCatalog: fromCatalog }, "");
  } else if (
    location.hash.startsWith("#product/") &&
    (a.hash === "#catalog" || a.hash.startsWith("#product/"))
  ) {
    fromCatalog = history.state?.ikCatalog;
  }
  if (
    a.href === site + "/catalog/" ||
    a.href ===
      site + "/catalog/maslo_i_tekhnicheskie_zhidkosti/maslo_motornoe_1/" ||
    a.textContent === "Моторные масла"
  ) {
    e.preventDefault();
    closePanels();
    location.hash = a.href === site + "/catalog/" ? "catalog/all" : "catalog";
  }
  if (
    a.getAttribute("href") === location.hash ||
    a.getAttribute("href")?.startsWith("#")
  )
    closePanels();
});
window.addEventListener("hashchange", route);
route();
if (location.hash === "#login") openAuth(icons.x);
import "./server.scss";
