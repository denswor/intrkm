import {tree,serverPage,oils} from "./server";
import { account } from "./account";
import { profile } from "./auth";
import { createCheckout, type Confirmation } from "./checkout";
import { picture, pagination, pageSizes, sizeLabels } from "./catalog-ui";
import { directory } from "./directory";
import { createFacets } from "./facets";
import type icons from "./icons.json";
import "./store.scss";
import "./cart.scss";
export type Item = {
  id: number;
  url?: string;
  name: string;
  price: number;
  photo: string;
  brand: string;
  volume: string;
  viscosity: string;
  stores: number[];
  emptyStores: number[];
  article: string;
  clearance?: boolean;
  defect?: string;
};
type Context = {
  route: () => void;
  products: Item[];
  photos: Record<string, string>;
  icon: (key: keyof typeof icons) => string;
  money: (n: number) => string;
  select: (name: string, options: string[], index: number) => string;
  location: () => {
    city: number;
    store: number;
    cityName: string;
    addresses: string[][];
  };
  branchState: (p: Item, index: number) => "available" | "empty" | "unknown";
  stock: (id: number) => string[][];
  openStores: () => void;
  articles: { name: string; url: string }[];
};
export function storefront(ctx: Context) {
  const { products, photos, icon, money, stock } = ctx;
  const origin = location.origin;
  const main = document.querySelector("main")!;
  const pic = (i: number) => photos["./assets/home" + i + ".png"];
  const items = products;
  const byId: Record<number, Item> = Object.fromEntries(
    items.map((p) => [p.id, p]),
  );
  const specs = (p: Item) => {
    const name = p.name;
    const type = /полусинт|п\/синт/i.test(name)
      ? "Полусинтетическое"
      : /синт/i.test(name)
        ? "Синтетическое"
        : /минерал/i.test(name)
          ? "Минеральное"
          : "";
    const api = name.match(/\b(?:SN plus|S[JLMNP](?:\/[CС]F)?)\b/i)?.[0];
    return [
      ["Производитель", p.brand],
      [
        "Вязкость SAE",
        p.viscosity || name.match(/\d+W-?\d+/i)?.[0]?.toUpperCase() || "",
      ],
      [
        "Объём",
        (
          p.volume ||
          name.match(/\d+(?:[.,]\d+)?\s*[лL](?![а-яa-z])/i)?.[0] ||
          ""
        ).replace(/\s*[лL]$/i, " л"),
      ],
      ["Тип масла", type],
      ["Класс API", api || ""],
    ].filter((v) => v[1]);
  };
  const title = (p: Item) => tree ? p.name.replaceAll("&","&amp;").replaceAll("<","&lt;").replaceAll(">","&gt;").replaceAll('"',"&quot;") : p.name.replace(/\s+ЧZ$/i, "");
  const article = (p: Item) => p.article;
  const url = (p: Item) => p.url || "#product/" + p.id;
  const crumb = (title: string) =>
    `<div class="crumb"><a href="#home">Главная</a>${icon("chevron-right")}<a href="${tree ? "/catalog/" : "#catalog/all"}">Каталог</a>${icon("chevron-right")}${title}</div>`;
  const sale = JSON.parse(document.getElementById("sale-state")!.textContent!);
  let basket: Record<number, number> = sale.cart;
  let queue = Promise.resolve();
  let failed = false;
  let ordering = false;
  async function send(action: string, rows: string, body = new FormData()) {
    body.set("action", action);
    body.set("customer", String(sale.customer));
    body.set("rows", rows);
    body.set("sessid", sale.sessid);
    body.set("version", String(sale.version));
    const response = await fetch("/preview/sale.php", {
      method: "POST",
      body,
      keepalive: true,
    });
    const result = await response.json();
    if (!response.ok || result.version !== sale.version + 1) throw new Error();
    sale.version = result.version;
    return result;
  }
  const total = () =>
    items.reduce((sum, p) => sum + (basket[p.id] || 0) * p.price, 0);
  function badge() {
    const cart = document.querySelector<HTMLElement>(".core .basket")!;
    const count = Object.values(basket).reduce((a, b) => a + b, 0);
    cart.innerHTML =
      icon("shopping-cart") +
      (count ? "<b>" + count + "</b>" : "") +
      "<span>Корзина<small>" +
      money(total()) +
      "</small></span>";
    cart.setAttribute("aria-label", "Корзина, товаров " + count);
  }
  const add = (p: Item) =>
    basket[p.id]
      ? `<a class="primary added" href="#cart">${icon("check")} В корзине</a>`
      : `<button class="primary" data-add="${p.id}">${icon("shopping-cart")} В корзину</button>`;
  const head = (name: string, action: string, href: string) =>
    `<div class="section-title"><h2>${name}</h2><a href="${href}">${action} ${icon("arrow-right")}</a></div>`;
  const help = `<button class="secondary" data-help>Помощь с подбором</button>`;
  const availability = (p: Item) =>
    stock(p.id).length
      ? `<button class="location" data-stores="${p.id}">${icon("map-pin")} В ${stock(p.id).length} магазин${stock(p.id).length === 1 ? "е" : "ах"} ${icon("chevron-down")}</button>`
      : `<span class="warehouse">${icon("package")} Наличие не подтверждено</span>`;
  const compact = (p: Item) =>
    `<div class="compact"><a href="${url(p)}" aria-label="${title(p)}">${picture(p)}</a><div><a href="${url(p)}"><strong>${title(p)}</strong></a><b>${money(p.price)}</b>${availability(p)}${add(p)}</div></div>`;
  const categories = [
    "Моторные масла",
    "Автопринадлежности",
    "Фильтры",
    "Детские кресла",
    "Автосвет",
    "Автохимия",
    "Аккумуляторы",
    "Инструменты",
  ];
  const catLinks = [
    "",
    "avtoprinadlezhnosti",
    "raskhodnye_materialy/filtry",
    "avtoaksessuary_1/detskie_kresla",
    "avtosvet",
    "avtokhimiya_i_avtokosmetika_1",
    "akkumulyatornye_batarei_1",
    "instrumenty_1",
  ];
  function home() {
    const { city, cityName, store, addresses } = ctx.location();
    const cityLabel = ["в Челябинске", "в Копейске", "в Троицке", "в Перми"][
      city
    ];
    return `<div class="front">
 <section class="hero"><div><h1>Автотовары для <br class="hero-break">вашего автомобиля</h1><p>Масла, запчасти и расходные материалы</p><div class="actions"><a class="primary" href="${tree ? "/catalog/" : "#catalog/all"}">В каталог</a>${help}</div></div><img src="${pic(0)}" alt="Моторное масло, фильтр, тормозной диск и свеча"></section>
 <section><h2>Популярные разделы</h2><div class="categories">${categories.map((s, i) => `<a href="${i ? origin + "/catalog/" + catLinks[i] + "/" : tree ? oils : "#catalog"}"><img src="${pic(i + 2)}" alt=""><span>${s}</span></a>`).join("")}</div>
 <div class="service"><button data-help>${icon("help-circle")}<strong>Помощь с подбором</strong><small>Проверим детали по VIN</small></button>
 <button data-city>${icon("shopping-bag")}<strong>Самовывоз</strong><small>Из магазинов · ${cityName}</small></button>
 <a href="${origin}/info/usloviya-dostavki.php">${icon("credit-card")}<strong>Оплата</strong><small>Онлайн или при получении</small></a></div></section>
 <section>${head("Акции", "Все акции", origin + "/info/actions/")}<div class="deals">${["Масла и технические<br>жидкости", "Уход за кузовом<br>и салоном"].map((s, i) => `<a href="${i ? origin + "/catalog/" + catLinks[5] + "/" : "#catalog"}"><strong>${s}</strong><span>К товарам ${icon("arrow-right")}</span><img src="${pic(i ? 7 : 2)}" alt=""></a>`).join("")}</div></section>
 <section>${head("Популярные товары", "В каталог", tree ? "/catalog/" : "#catalog/all")}<div class="triplet">${items.slice(0, 3).map(compact).join("")}</div></section>
 <section>${head("Советы и обзоры", "Все статьи", origin + "/info/articles/")}<div class="triplet">${ctx.articles
   .slice(0, 3)
   .map(
     (a) =>
       `<a class="advice" href="${origin + a.url}">${a.name}${icon("chevron-right")}</a>`,
   )
   .join("")}</div></section>
 <section>${head("Магазины " + cityLabel, "Все магазины", origin + "/shops/")}<div class="stores ${city ? "other" : ""}">${city ? "" : `<div class="citymap"><div class="map-layer"><img src="${pic(1)}" alt="Карта магазинов Челябинска">${addresses.map(([s], i) => `<button data-branch="${i}" aria-label="${s}" aria-pressed="${store === i}">${i + 1}</button>`).join("")}</div><a href="https://www.openstreetmap.org/copyright">© OpenStreetMap contributors</a></div>`}
 <div class="branches">${addresses
   .map(
     ([s, hours], i) =>
       `<button data-branch="${i}" aria-pressed="${store === i}"><b>${i + 1}</b><strong>${s}</strong><small>${hours
         .split(" · ")
         .map((part) => `<span>${part}</span>`)
         .join("")}</small></button>`,
   )
   .join(
     "",
   )}</div></div><button class="text-btn" data-city>${icon("map-pin")} ${addresses[store][0]} · Сменить магазин</button></section>
 </div>`;
  }
  let view = "list",
    sort = 0,
    per = pageSizes[0],
    page = 1,
    ready = false,
    qty = 1,
    detailTab = 0;
  const facets = createFacets(products, specs, stock, icon);
  document.addEventListener("input", (e) => {
    const panel = (e.target as HTMLElement).closest<HTMLElement>(".facets");
    if (!panel) return;
    if (!(e.target as HTMLElement).matches("[data-brand-search]"))
      facets.sync(panel, ready);
    facets.updateBrands(panel);
  });
  function fitFacets() {
    const panel = main.querySelector<HTMLElement>(".filter-wrap .facets");
    if (!panel || !panel.offsetWidth) return;
    const top = Math.max(16, panel.getBoundingClientRect().top);
    panel.style.maxHeight = Math.max(232, window.innerHeight - top - 16) + "px";
  }
  window.addEventListener("scroll", fitFacets, { passive: true });
  window.addEventListener("resize", fitFacets);
  function card(p: Item) {
    return `<div class="oil"><a class="oil-photo" aria-label="${title(p)}" href="${url(p)}">${picture(p)}</a><div class="oil-info"><a href="${url(p)}"><h3>${title(p)}</h3></a><div class="oil-meta">${[["Артикул", article(p) || "—"], ...specs(p).slice(0, 4)].map(([key, v]) => `<span><em>${key.replace("Производитель", "Бренд").replace(" SAE", "").replace(" масла", "")}:</em> ${v}</span>`).join("")}</div></div><div class="status">${availability(p)}</div><div class="purchase"><b>${money(p.price)}</b>${add(p)}</div></div>`;
  }
  function listing() {
    const list = facets.list(ready);
    if (sort) list.sort((a, b) => (a.price - b.price) * (sort === 1 ? 1 : -1));
    const last = Math.ceil(list.length / per);
    page = Math.min(page, last || 1);
    return `${crumb("Моторные масла")}<h1>Моторные масла <small>${list.length}</small></h1>
 <div class="catalogue"><div class="filter-wrap">${facets.panel(ready)}</div><div class="results">
 <div class="tools"><button data-filters>${icon("sliders")} Фильтры</button>${ctx.select("Сортировка", ["По умолчанию", "Сначала дешевле", "Сначала дороже"], sort)}
 <label class="switch"><input type="checkbox" data-ready ${ready ? "checked" : ""}>В наличии</label>
 ${ctx.select("На странице", sizeLabels, pageSizes.indexOf(per))}
 <div class="views">${["grid", "list"].map((s, i) => `<button aria-label="${i ? "Список" : "Плитка"}" aria-pressed="${s === view}" data-view="${s}">${icon(i ? "list" : "grid")}</button>`).join("")}</div></div>
 <div class="tags">${facets
   .tags()
   .map(
     (s) =>
       `<button data-remove="${s}">${s.split("|")[1]}${icon("x")}</button>`,
   )
   .join("")}</div>
 <div class="oils ${view}">${list
   .slice((page - 1) * per, page * per)
   .map(card)
   .join("")}</div>
 ${list.length ? `<div class="pages"><span>${(page - 1) * per + 1}–${Math.min(page * per, list.length)} из ${list.length}</span>${pagination(page, last, "cpage")}</div>` : '<div class="empty"><h2>Нет товаров с такими параметрами</h2><button class="secondary" data-reset>Сбросить фильтры</button></div>'}
 </div></div><div class="help-strip">${icon("help-circle")}<h3>Не нашли нужное масло?</h3><span>Поможем сверить вязкость и допуски с требованиями производителя автомобиля.</span>${help}</div>`;
  }
  function counter(n: number, id: number) {
    return `<div class="counter"><button data-step="-1" data-id="${id}" aria-label="Уменьшить" ${n === 1 ? "disabled" : ""}>${icon("minus")}</button><output>${n}</output><button data-step="1" data-id="${id}" aria-label="Увеличить" ${n >= 99 ? "disabled" : ""}>${icon("plus")}</button></div>`;
  }
  const statusLabels = {
    available: "В наличии",
    empty: "Нет в наличии",
    unknown: "Наличие не подтверждено",
  };
  function inventory(p: Item) {
    const { store, addresses } = ctx.location();
    const rows = addresses.map(([address, hours], i) => ({
      address,
      hours,
      i,
      state: ctx.branchState(p, i),
    }));
    rows.sort(
      (a, b) =>
        Number(b.state === "available") - Number(a.state === "available"),
    );
    return `<div class="inventory">${rows
      .map(
        ({
          address,
          hours,
          i,
          state,
        }) => `<button data-branch="${i}" aria-pressed="${store === i}">
    ${icon("map-pin")}<strong>${address}</strong>
    <small>${hours
      .replace(/Ежедневно с (.+) до (.+)/, "Ежедневно $1–$2")
      .split(" · ")
      .map((slot) => `<span>${slot}</span>`)
      .join("")}</small>
    <span class="stock-state state-${state}">${statusLabels[state]}</span></button>`,
      )
      .join("")}</div>`;
  }
  function detail(p: Item) {
    const { store, addresses, cityName } = ctx.location();
    const selected = {
      available: "Есть в выбранном магазине",
      empty: "В выбранном магазине нет товара",
      unknown: "Нет данных по выбранному магазину",
    }[ctx.branchState(p, store)];
    const table = `<dl>${specs(p)
      .map(([k, v]) => `<div><dt>${k}</dt><dd>${v}</dd></div>`)
      .join("")}</dl>`;
    const price = money(p.price);
    const others = products
      .filter((x) => x !== p)
      .sort(
        (a, b) =>
          Number(
            b.name.includes(
              specs(p).find(([key]) => key === "Вязкость SAE")?.[1] || "",
            ),
          ) -
          Number(
            a.name.includes(
              specs(p).find(([key]) => key === "Вязкость SAE")?.[1] || "",
            ),
          ),
      )
      .slice(0, 3);
    return `${crumb('<a href="#catalog">Моторные масла</a>')}
 <h1>Масло ${title(p)}</h1>${article(p) ? `<small class="sku">Артикул ${article(p)}</small>` : ""}
 <div class="detail">
 <div class="gallery">${p.photo ? `<button data-zoom="${p.id}" aria-label="Увеличить фото">${picture(p, true)}${icon("zoom-in")}</button>` : picture(p)}</div>
 <div class="spec"><h3>Ключевые характеристики</h3>${table}<p>${icon("info")}${"Сверьте допуски с руководством автомобиля."}</p></div>
 <div class="buy"><div><b>${price}</b> / шт.</div>
 <div class="status">${availability(p)}<small>${selected}</small></div>
 <div class="buyline">${counter(qty, -1)}${add(p)}</div>
 <button class="pickup" data-city>${icon("map-pin")}<span>${cityName}, ${addresses[store][0]}</span><em>Изменить</em></button>
 <h3>Варианты получения</h3><span>${icon("shopping-bag")}Самовывоз бесплатно</span><a href="${origin}/info/usloviya-dostavki.php">${icon("truck")}Условия доставки</a><button data-help>${icon("help-circle")} Задать вопрос</button>
 </div></div>
 <div class="tabs detail-tabs">${["Описание", "Характеристики", "Наличие и получение", "Отзывы"].map((s, i) => `<button data-info="${i}" aria-pressed="${detailTab === i}">${s}</button>`).join("")}</div>
 <div class="description">${[`Моторное масло ${title(p)}. При выборе масла учитывайте требования производителя двигателя к вязкости и классу качества.`, table, "Выберите удобный магазин для самовывоза.", "Для этого товара пока нет отзывов."][detailTab]}</div>
 ${detailTab === 0 || detailTab === 2 ? `<h2>Наличие в магазинах</h2>${inventory(p)}` : ""}
 <section class="related"><h2>Похожие товары</h2><div class="triplet">${others.map(compact).join("")}</div></section>
 <div class="sticky"><b>${price}</b>${add(p)}</div>`;
  }
  let checkout = createCheckout();
  async function complete(receipt: Confirmation, data: FormData) {
    if (ordering) throw new Error();
    ordering = true;
    try {
      await queue;
      if (failed) throw new Error();
      const result = await send("order", JSON.stringify(basket), data);
      receipt.id = Number(result.id);
      receipt.total = Number(result.total);
    } finally {
      ordering = false;
    }
    history.replaceState({ receipt }, "", "#success");
    basket = {};
    checkout = createCheckout();
    ctx.route();
  }

  function confirmation(receipt: Confirmation) {
    const { courier, destination, total } = receipt;
    main.innerHTML = `<div class="checkout">
      <a class="co-back" href="${tree ? "/catalog/" : "#catalog/all"}">${icon("chevron-left")}В каталог</a>
      <h1>Заказ принят · № ${Number(receipt.id)}</h1>
      <section class="co-receipt">
        <strong class="co-success">Оплата при получении · ${money(total)}</strong>
        <p>${courier ? "Доставка курьером" : "Самовывоз"} · <span></span></p>
        <p>${courier ? "Пример доставки — завтра, 10:00–14:00." : "Самовывоз из выбранного магазина."}
        <small>Заказ сохранён в локальном Битриксе. Оплата и уведомления отключены.</small></p>
        ${profile ? '<a class="primary" href="#account">Мои заказы</a>' : '<a class="primary" href="${tree ? "/catalog/" : "#catalog/all"}">В каталог</a>'}
      </section>
    </div>`;
    main.querySelector(".co-receipt span")!.textContent = destination;
  }
  function cart() {
    const rows = items.filter((p) => basket[p.id]);
    const back = tree ? "/catalog/" : "#catalog/all";
    if (!rows.length) return `<div class="cart-page"><h1>Корзина</h1><div class="empty"><h2>В корзине пока пусто</h2><a class="primary" href="${back}">В каталог</a></div></div>`;
    const count = rows.reduce((sum,p)=>sum+basket[p.id],0);
    const storeOnly = rows.some(p=>p.clearance);
    if(storeOnly) checkout.setShipping(false);
    const courier = checkout.isCourier();
    const {cityName,store,addresses}=ctx.location();
    return `<div class="cart-page"><h1>Корзина</h1><div class="cart-layout"><section class="cart-content" aria-label="Товары в корзине">
      <h2 class="cart-count">${count} ${count%10===1&&count%100!==11?'товар':count%10>=2&&count%10<=4&&(count%100<12||count%100>14)?'товара':'товаров'}</h2>
      <div class="cart-columns" aria-hidden="true"><span>Товар</span><span>Цена за шт.</span><span>Количество</span><span>Сумма</span><span></span></div>
      <div class="cart-lines">${rows.map(p=>`<article class="cart-line"><a class="cart-product" href="${url(p)}"><span class="cart-picture">${picture(p)}</span><span class="cart-product-copy"><b>${title(p)}</b><small>Артикул ${title({...p,name:p.article||'—'})}</small>${p.clearance?`<span class="cart-clearance">Уценка · Только в магазине</span><small>${title({...p,name:p.defect||'Причина не указана'})}</small>`:`<small>${ctx.branchState(p,store)==='available'?'В выбранном магазине':'Наличие в выбранном магазине уточним'}</small>`}</span></a><span class="cart-unit"><small>Цена за шт.</small>${money(p.price)}</span>${counter(basket[p.id],p.id)}<strong class="cart-line-total"><small>Сумма</small>${money(p.price*basket[p.id])}</strong><button class="cart-remove" data-delete="${p.id}" aria-label="Удалить ${title(p)}">${icon('trash-2')}</button></article>`).join('')}</div>
      <details class="cart-promo"><summary>${icon('percent')}<span>Есть промокод?</span>${icon('chevron-down')}</summary><form data-cart-promo><label>Промокод<input name="promo" placeholder="Введите промокод" autocomplete="off"></label><button class="secondary">Применить</button><p role="status">Промокоды пока не подключены. Скидка в расчёте не применяется.</p></form></details>
      <section class="cart-receiving"><h2>Способ получения</h2><div class="cart-methods"><label><input type="radio" name="cart-shipping" value="pickup" ${!courier?'checked':''}><span>Самовывоз<small>Бесплатно из магазина</small></span></label><label><input type="radio" name="cart-shipping" value="courier" ${courier?'checked':''} ${storeOnly?'disabled':''}><span>Курьер<small>${storeOnly?'Недоступен для уценённых товаров':'Стоимость зависит от адреса'}</small></span></label></div>
      <div class="cart-location">${icon(courier?'truck':'map-pin')}<div><b>${courier?'Доставка по адресу':cityName+', '+addresses[store][0]}</b>${courier?'<p>Адрес и стоимость доставки уточняются при оформлении.</p>':`<button data-city>Изменить магазин</button><p>${storeOnly?'Выбранный магазин — пожелание. Фактическое место получения уценки требует подтверждения.':'Срок получения и наличие подтвердим при обработке заказа.'}</p>`}</div></div></section>
      <section class="cart-payment"><h2>Способ оплаты</h2><div>${icon('credit-card')}<p><b>${storeOnly?'В магазине после осмотра':'При получении'}</b><span>${storeOnly?'Получение и оплата всего заказа — только в магазине.':'Онлайн-оплата пока недоступна. Способ оплаты уточняется при оформлении.'}</span></p></div></section>
      <a class="text-btn cart-back" href="${back}">${icon('chevron-left')}Продолжить покупки</a></section>
      <aside class="cart-aside"><section class="cart-summary"><h2>Ваш заказ</h2><dl><div><dt>Товары (${count})</dt><dd>${money(total())}</dd></div><div><dt>${courier?'Доставка':'Самовывоз'}</dt><dd>${courier?'После расчёта':money(0)}</dd></div></dl><div class="cart-grand"><b>${courier?'Товары на сумму':'Итого'}</b><strong>${money(total())}</strong></div><a class="primary" href="#checkout">Перейти к оформлению</a><p>${courier?'Стоимость доставки рассчитаем при оформлении.':'Срок получения подтвердим до оплаты.'}</p></section><section class="cart-help"><h2>Нужна помощь?</h2><a href="tel:+73512201888">${icon('phone')}+7 (351) 220-18-88</a><a href="mailto:ishop@interkom-l.com">${icon('mail')}ishop@interkom-l.com</a></section></aside>
    </div></div>`;
  }
  document.addEventListener('change',event=>{
    const input=event.target as HTMLInputElement;
    if(input.name==='cart-shipping') {checkout.setShipping(input.value==='courier');main.innerHTML=cart();main.querySelector<HTMLInputElement>(`[name="cart-shipping"][value="${input.value}"]`)?.focus({preventScroll:true});}
  });
  document.addEventListener('submit',event=>{
    const form=event.target as HTMLFormElement;
    if(!form.matches('[data-cart-promo]'))return;
    event.preventDefault();form.querySelector('[role="status"]')!.textContent='Применение промокодов пока недоступно. Стоимость заказа не изменилась.';
  });
  function catalogSnapshot() {
    return {
      view,
      sort,
      per,
      page,
      ready,
      filters: facets.snapshot(),
      y: window.scrollY,
      filterY: main.querySelector(".facet-scroll")?.scrollTop || 0,
      expanded:
        main
          .querySelector("[data-brands-more]")
          ?.getAttribute("aria-expanded") === "true",
      brand:
        main.querySelector<HTMLInputElement>("[data-brand-search]")?.value ||
        "",
    };
  }
  type CatalogSnapshot = ReturnType<typeof catalogSnapshot>;
  function restoreCatalog(saved: CatalogSnapshot) {
    ({ view, sort, per, page, ready } = saved);
    facets.restore(saved.filters);
    draw();
    main.querySelector<HTMLInputElement>("[data-brand-search]")!.value =
      saved.brand;
    main
      .querySelector("[data-brands-more]")!
      .setAttribute("aria-expanded", String(saved.expanded));
    facets.updateBrands(main);
    window.scrollTo(0, saved.y);
    fitFacets();
    filterScroll?.update(true);
    main.querySelector(".facet-scroll")!.scrollTop = saved.filterY;
  }
  let stickyObserver: IntersectionObserver | undefined;
  let filterScroll: ReturnType<typeof facets.mountScroll>;
  function draw() {
    const scroll = main.querySelector(".facet-scroll")?.scrollTop || 0;
    filterScroll?.destroy();
    stickyObserver?.disconnect();
    badge();
    const hash = location.hash;
    main.className = "wrap store";
    if (serverPage(basket)) {
      const root=main.querySelector<HTMLElement>("[data-detail-id]");
      const product=root && byId[Number(root.dataset.detailId)];
      if (root && product) {
        const {store,cityName,addresses}=ctx.location();
        root.querySelectorAll<HTMLElement>("[data-detail-picked]").forEach(el=>el.textContent=cityName+", "+addresses[store][0]);
        const state=ctx.branchState(product,store);
        const status=root.querySelector<HTMLElement>("[data-detail-current]")!;
        status.className="stock-state state-"+state;
        status.textContent={
          available:"В наличии в выбранном магазине",
          empty:"Нет в наличии в выбранном магазине",
          unknown:"Наличие в выбранном магазине не подтверждено",
        }[state];
        root.querySelector<HTMLElement>("[data-detail-inventory]")!.innerHTML=inventory(product);
        const sticky=root.querySelector<HTMLElement>(".sticky")!;
        stickyObserver=new IntersectionObserver(([entry])=>sticky.hidden=entry.isIntersecting || entry.boundingClientRect.top>0);
        stickyObserver.observe(root.querySelector(".buyline")!);
      }
      return true;
    }
    if (hash === "#search") {
      main.className = "wrap";
      document.title = "Поиск — Интерком-Л";
      return false;
    }
    const p = byId[Number(hash.split("/")[1])];
    if (hash === "#account" || hash === "#contacts") {
      account(main, byId, icon, hash === "#contacts");
      document.title = "Личный кабинет";
    } else if (hash === "#catalog/all") {
      main.innerHTML = directory(icon);
      document.title = "Каталог товаров";
    } else if (hash === "#catalog") {
      main.innerHTML = listing();
      facets.updateBrands(main);
      fitFacets();
      filterScroll = facets.mountScroll(main);
      main.querySelector(".facet-scroll")!.scrollTop = scroll;
      document.title = "Моторные масла";
    } else if (hash.startsWith("#product/") && p) {
      qty = basket[p.id] || qty;
      main.innerHTML = detail(p);
      document.title = title(p);
      const sticky = main.querySelector<HTMLElement>(".sticky")!;
      stickyObserver = new IntersectionObserver(([entry]) => {
        sticky.hidden = entry.isIntersecting;
      });
      stickyObserver.observe(main.querySelector(".buyline")!);
    } else if (hash === "#success" && history.state?.receipt) {
      confirmation(history.state.receipt);
      document.title = "Заказ принят";
    } else if (hash === "#checkout") {
      const rows = items.filter((p) => basket[p.id]);
      if (rows.length) {
        const { cityName, store, addresses } = ctx.location();
        checkout.mount(main, {
          complete,
          rows,
          basket,
          money,
          title,
          icon,
          address: addresses[store][0],
          city: cityName,
          stocked: rows.every((p) => ctx.branchState(p, store) === "available"),
        });
        document.title = "Оформление заказа";
      } else {
        main.innerHTML = cart();
        document.title = "Корзина";
      }
    } else if (hash === "#cart" || hash === "#success") {
      main.innerHTML = cart();
      document.title = "Корзина";
    } else {
      main.innerHTML = home();
      document.title = "Автотовары · " + ctx.location().cityName;
    }
    document.title += " — Интерком-Л";
    return true;
  }
  function reset() {
    facets.reset();
    ready = false;
    page = 1;
  }
  function popup(html: string) {
    const box = document.createElement("dialog");
    box.className = "shop-dialog";
    box.innerHTML =
      `<button data-dismiss aria-label="Закрыть">${icon("x")}</button>` + html;
    document.body.append(box);
    facets.updateBrands(box);
    box.showModal();
    const modalScroll = facets.mountScroll(box);
    box.onclose = () => {
      modalScroll?.destroy();
      if (box.querySelector(".facets")) facets.cancel();
      box.remove();
    };
  }
  function save() {
    const rows = JSON.stringify(basket);
    queue = queue
      .then(async () => {
        if (failed) return;
        await send("cart", rows);
      })
      .catch(() => {
        failed = true;
        const note = document.querySelector(".preview-note")!;
        note.setAttribute("role", "alert");
        note.innerHTML =
          'Корзина не синхронизирована. <button type="button">Обновить страницу</button>';
        note.querySelector("button")!.onclick = () => location.reload();
        note.scrollIntoView();
      });
    return queue;
  }
  document.addEventListener("click", async (event) => {
    const target = event.target as HTMLElement;
    const btn = target.closest("button");
    if (!btn) return;
    const d = btn.dataset;
    if (ordering && (d.add || d.searchAdd || d.step || d.detailStep || d.delete)) return;
    if (d.searchAdd !== undefined) {
      if (btn.disabled || failed) return;
      const id=Number(d.searchAdd);
      if (!byId[id]) return;
      const previous=basket[id];
      const restoreFocus=document.activeElement===btn;
      basket[id]=previous || 1;
      btn.disabled=true;
      btn.setAttribute("aria-busy","true");
      btn.textContent="Добавляем…";
      await save();
      if (failed) {
        if(previous) basket[id]=previous; else delete basket[id];
        btn.removeAttribute("aria-busy");
        btn.textContent="Не добавлено";
        return;
      }
      btn.removeAttribute("aria-busy");
      draw();
      if(restoreFocus && document.activeElement===document.body)
        main.querySelector<HTMLAnchorElement>('[data-search-product="'+id+'"] .added')?.focus({preventScroll:true});
      return;
    }
    if (d.dismiss !== undefined) btn.closest("dialog")?.close();
    if (d.help !== undefined) {
      popup(
        '<h2>Помощь с подбором</h2><p>Подготовьте VIN или марку, модель и год выпуска автомобиля. Специалист поможет проверить совместимость.</p><a class="primary" href="tel:+73512201888">+7 (351) 220-18-88</a>',
      );
      return;
    }
    if (d.detailZoom !== undefined) {
      const img=main.querySelector<HTMLImageElement>("[data-gallery-image]");
      if (img) {
        const full=document.createElement("img");
        full.className="zoomed";
        full.src=img.src;
        full.alt=img.alt;
        popup(full.outerHTML);
      }
      return;
    }
    if (d.zoom) {
      popup(
        `<img class="zoomed" src="${byId[+d.zoom].photo}" alt="${title(byId[+d.zoom])}">`,
      );
      return;
    }
    if (d.stores) {
      popup(
        `<h2>${ctx.location().cityName}</h2><p class="stock-product">${title(byId[+d.stores])}</p>` +
          inventory(byId[+d.stores]),
      );
      return;
    }
    if (d.branch) {
      btn.closest("dialog")?.close();
      ctx.openStores();
      document
        .querySelector<HTMLButtonElement>(
          '[data-shop="' + ctx.location().city + "-" + d.branch + '"]',
        )
        ?.click();
      return;
    }
    if (d.filters !== undefined) {
      popup(facets.panel(ready));
      return;
    }
    if (d.hide !== undefined) {
      btn.closest("dialog")?.close();
      return;
    }
    if (d.apply !== undefined) {
      facets.apply();
      page = 1;
      btn.closest("dialog")?.close();
    } else if (d.reset !== undefined) {
      reset();
      btn.closest("dialog")?.close();
    } else if (d.remove) {
      facets.remove(d.remove);
      page = 1;
    } else if (d.view) view = d.view;
    else if (d.cpage) page = +d.cpage;
    else if (d.info) detailTab = +d.info;
    else if (d.detailStep) {
      const root=btn.closest<HTMLElement>("[data-detail-id]")!;
      const id=Number(root.dataset.detailId);
      if (basket[id]) {
        basket[id]=Number(root.querySelector("[data-detail-counter] output")!.textContent);
        save();
      }
    } else if (d.add) {
      const serverQty=main.querySelector<HTMLElement>('[data-detail-id="'+d.add+'"] [data-detail-counter] output');
      basket[+d.add] = serverQty ? Number(serverQty.textContent) :
        location.hash.startsWith("#product/") &&
        location.hash === "#product/" + d.add
          ? qty
          : 1;
      save();
    } else if (d.step) {
      const id = Number(d.id);
      if (id < 0) {
        qty += +d.step;
        if (basket[Number(location.hash.split("/")[1])]) {
          basket[Number(location.hash.split("/")[1])] = qty;
          save();
        }
      } else {
        basket[id] += +d.step;
        save();
      }
    } else if (d.delete) {
      delete basket[+d.delete];
      save();
    } else return;
    draw();
    if (d.apply !== undefined || d.reset !== undefined) {
      main.querySelector(".facet-scroll")!.scrollTop = 0;
    }
    if (d.apply !== undefined || d.cpage || d.reset !== undefined)
      main.scrollIntoView();
  });
  return {
    draw,
    catalogSnapshot,
    restoreCatalog,
    resetDetail() {
      qty = 1;
      detailTab = 0;
    },
    option(key: string, index: number) {
      if (key === "sort") sort = index;
      else per = pageSizes[index];
      page = 1;
      draw();
    },
    toggle(v: boolean) {
      ready = v;
      page = 1;
      draw();
    },
  };
}
