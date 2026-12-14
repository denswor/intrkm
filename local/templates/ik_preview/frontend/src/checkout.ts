import { phoneMask } from "./phone";
import { profile } from "./auth";
import { picture } from "./catalog-ui";
import type { Item } from "./store";
import type icons from "./icons.json";
import "./checkout.scss";

export type Confirmation = {
  id?: number;
  total: number;
  courier: boolean;
  destination: string;
};

type Checkout = {
  complete: (receipt: Confirmation, data: FormData) => Promise<void>;
  rows: Item[];
  basket: Record<number, number>;
  money: (amount: number) => string;
  title: (p: Item) => string;
  icon: (key: keyof typeof icons) => string;
  address: string;
  city: string;
  stocked: boolean;
};
const deliveryExample = 350;

export function createCheckout() {
  // Edits override profile defaults only for this order.
  const draft = new Map<string, string>(
    profile
      ? [
          ["buyer", profile.buyer],
          ["phone", profile.phone],
          ["email", profile.email],
        ]
      : [],
  );
  let courier = false,
    quoted = false,
    accepted = false,
    expanded = false;
  let previousCity = "";
  function mount(
    main: HTMLElement,
    {
      rows,
      basket,
      money,
      title,
      icon,
      address,
      city,
      stocked,
      complete,
    }: Checkout,
  ) {
    if (previousCity !== city) {
      quoted = false;
      draft.delete("address");
      previousCity = city;
    }
    const storeOnly=rows.some(p=>p.clearance);
    if(storeOnly) courier=false;
    const esc=(text:string)=>text.replaceAll("&","&amp;").replaceAll("<","&lt;").replaceAll(">","&gt;").replaceAll('"',"&quot;");
    const amount = rows.reduce((s, p) => s + basket[p.id] * p.price, 0);
    const count = rows.reduce((s, p) => s + basket[p.id], 0);
    const field = (
      key: string,
      label: string,
      hint: string,
      type = "text",
    ) => `<label class="co-field">${label}
      <input name="${key}" type="${type}" placeholder="${hint}" aria-describedby="error-${key}" required>
      <small id="error-${key}" hidden></small></label>`;
    const choice = (
      name: string,
      value: string,
      label: string,
      sub: string,
      checked: boolean,
    ) => `<label class="co-choice">
      <input type="radio" name="${name}" value="${value}" ${checked ? "checked" : ""}>
      <span>${label}<small>${sub}</small></span></label>`;
    main.innerHTML = `<div class="checkout">
      <a class="co-back" href="#cart">${icon("chevron-left")}Вернуться в корзину</a>
      <h1>Оформление заказа</h1>
      <div class="co-steps">${["Контакты", "Получение", "Оплата"].map((s, i) => `<button type="button" data-step-link="${i}" ${i === 0 ? 'aria-current="step"' : ""}><span>${i + 1}</span>${s}</button>`).join("")}</div>
      <form class="co-layout" autocomplete="off" novalidate>
        <div class="co-fields">
          <section><h2>1. Контактные данные</h2>
            ${profile ? "<small>Данные из профиля. Изменения сохранятся только в заказе.</small>" : '<button type="button" class="co-login" data-auth>Войти и заполнить контакты</button>'}
            <div class="co-pair">${field("buyer", "Имя *", "Как к вам обращаться?")}${field("phone", "Телефон *", "+7 (___) ___-__-__", "tel")}</div>
            ${field("email", "Email *", "Email для чека", "email")}
          </section>
          <section><h2>2. Способ получения</h2>
            <div class="co-pair">${choice("shipping", "pickup", "Самовывоз", "Бесплатно из магазина", !courier)}${storeOnly ? `<label class="co-choice co-unavailable"><input type="radio" name="shipping" value="courier" disabled><span>Курьер<small>Недоступен для уценённых товаров</small></span></label>` : choice("shipping", "courier", "Курьер", "Стоимость зависит от адреса", courier)}</div>
            ${storeOnly?`<p class="co-clearance-note">В заказе есть уценённые товары. Получение и оплата — только в магазине после осмотра. Место нахождения товара пока не подтверждено. Выбранный магазин — пожелание: дождитесь подтверждения адреса получения.</p>`:""}<div class="co-location" data-pickup>
              ${icon("map-pin")}<div class="co-location-copy"><strong>${city}, ${address}</strong>
              <button type="button" data-city>Изменить магазин</button>
              <small class="${stocked ? "co-success" : ""}">${stocked ? "Все товары есть в магазине. Дождитесь подтверждения сборки." : "Наличие всех товаров в этом магазине не подтверждено."}</small></div>
            </div>
            <div class="co-location" data-courier hidden>
              ${field("address", city + " *", "Улица, дом, квартира")}
              <small data-estimate></small>
            </div>
          </section>
          <section><h2>3. Способ оплаты</h2>
            ${choice("payment", "cash", storeOnly?"В магазине":"При получении", storeOnly?"После осмотра товара. Без онлайн-оплаты":"Тестовый заказ без списания денег", true)}
            <details ${expanded ? "open" : ""}><summary>Комментарий к заказу ${icon("chevron-down")}</summary><textarea name="comment" rows="3" maxlength="500" aria-label="Комментарий к заказу"></textarea></details>
          </section>
        </div>
        <aside class="co-sidebar"><section class="co-order">
          <div class="co-line"><h2>Ваш заказ</h2><a href="#cart">Изменить</a></div>
          ${rows.map((p) => `<div class="co-product"><div class="item-picture">${picture(p)}</div><div><strong>${title(p)}</strong><small>Артикул ${p.article || "—"}</small><div class="co-line"><small>${basket[p.id]} шт. по ${money(p.price)}</small><strong>${money(basket[p.id] * p.price)}</strong></div></div></div>`).join("")}
          <div class="co-line"><small>Товары (${count})</small><strong>${money(amount)}</strong></div>
          <div class="co-line"><small data-method></small><strong data-cost></strong></div>
          <div class="co-line co-total" aria-live="polite"><b></b><strong></strong></div>
          ${storeOnly?`<div class="co-clearance-conditions">${rows.filter(p=>p.clearance).map(p=>`<p><strong>${title(p)}</strong><br>Причина уценки: ${esc(p.defect || "Причина не указана — осмотрите товар в магазине")}</p>`).join("")}<p>Перед покупкой осмотрите товар. Указанная особенность учтена в цене. Права в отношении других, не оговорённых недостатков сохраняются.</p><label class="co-consent"><input type="checkbox" name="clearanceAck" required aria-describedby="error-clearanceAck"><span>Ознакомлен с указанными особенностями уценённых товаров и условиями покупки в магазине</span></label><small class="co-error" id="error-clearanceAck" hidden></small></div>`:""}
          <label class="co-consent"><input type="checkbox" name="consent" aria-describedby="consent-error" required ${accepted ? "checked" : ""}><span>Принимаю условия продажи и политику обработки данных *</span></label>
          <small class="co-error" id="consent-error" data-consent-error hidden>Подтвердите согласие с условиями</small>
          <button type="submit" class="primary"></button>
          <small data-result role="status">Заказ и контакты сохранятся в локальном Битриксе. Используйте тестовые данные.</small>
        </section><section class="co-help"><h2>Нужна помощь?</h2><a href="tel:+73512201888">${icon("phone")}+7 (351) 220-18-88</a><a href="mailto:ishop@interkom-l.com">${icon("mail")}ishop@interkom-l.com</a></section></aside>
      </form></div>`;
    const form = main.querySelector("form")!;
    const get = (s: string) => form.querySelector<HTMLElement>(s)!;
    const input = (key: string) =>
      form.elements.namedItem(key) as HTMLInputElement;
    draft.forEach((value, k) => (input(k).value = value));
    phoneMask(input("phone"));
    const steps = main.querySelectorAll<HTMLButtonElement>("[data-step-link]");
    const sections = form.querySelectorAll<HTMLElement>(".co-fields section");
    function active(i: number) {
      steps.forEach((btn, n) =>
        n === i
          ? btn.setAttribute("aria-current", "step")
          : btn.removeAttribute("aria-current"),
      );
    }
    steps.forEach(
      (button, i) =>
        (button.onclick = () => {
          active(i);
          sections[i].scrollIntoView({ block: "start" });
          sections[i]
            .querySelector<HTMLInputElement>(
              "input:checked,input:not([type=radio])",
            )
            ?.focus({ preventScroll: true });
        }),
    );
    sections.forEach((section, i) =>
      section.addEventListener("focusin", () => active(i)),
    );
    form.querySelector("details")!.ontoggle = (e) =>
      (expanded = (e.target as HTMLDetailsElement).open);
    const total = get(".co-total strong"),
      submit = form.querySelector<HTMLButtonElement>("[type=submit]")!;
    function update() {
      const pending = courier && !quoted;
      get("[data-pickup]").hidden = courier;
      get("[data-courier]").hidden = !courier;
      input("address").disabled = !courier;
      get("[data-method]").textContent = courier ? "Курьер" : "Самовывоз";
      get("[data-cost]").textContent = pending
        ? "После расчёта"
        : money(courier ? deliveryExample : 0);
      get("[data-estimate]").textContent = quoted
        ? "Пример доставки — завтра, 10:00–14:00, " + money(deliveryExample)
        : "Введите адрес для тестового расчёта доставки.";
      get(".co-total b").textContent = pending ? "Товары" : "К оплате";
      total.textContent = money(
        amount + (courier && quoted ? deliveryExample : 0),
      );
      submit.textContent = pending
        ? "Рассчитать доставку"
        : "Оформить тестовый заказ";
      submit.classList.toggle("co-dark", pending);
    }
    function validate(k: string) {
      const el = input(k),
        value = el.value.trim();
      const digits = value.replace(/[\s()+-]/g, "");
      const message =
        k === "clearanceAck" ? (!el.checked?"Подтвердите ознакомление с особенностями товаров":"") : k === "consent"
          ? !el.checked
            ? "Подтвердите согласие с условиями"
            : ""
          : k === "phone" && !/^7\d{10}$/.test(digits)
            ? "Укажите телефон"
            : k === "email" && (!value || el.validity.typeMismatch)
              ? "Укажите email для чека"
              : k === "buyer" && !value
                ? "Укажите имя"
                : k === "address" && courier && !value
                  ? "Укажите адрес доставки"
                  : "";
      const error = get(
        k === "consent" ? "[data-consent-error]" : "#error-" + k,
      );
      error.textContent = message;
      error.hidden = !message;
      el.setAttribute("aria-invalid", String(!!message));
      return !!message;
    }
    form.oninput = (e) => {
      const el = e.target as HTMLInputElement;
      if (el.name === "shipping") courier = !storeOnly && el.value === "courier";
      else if (el.name === "consent") accepted = el.checked;
      else if (el.name) {
        draft.set(el.name, el.value);
        if (el.name === "address") quoted = false;
      }
      if (el.getAttribute("aria-invalid") === "true") validate(el.name);
      update();
    };
    form.onsubmit = async (e) => {
      e.preventDefault();
      const pending = courier && !quoted;
      const invalid = (
        pending
          ? ["address"]
          : [
              "buyer",
              "phone",
              "email",
              ...(courier ? ["address"] : []),
              "consent",
              ...(storeOnly?["clearanceAck"]:[]),
            ]
      ).filter(validate);
      if (invalid.length) {
        submit.classList.add("co-dark");
        if (!pending) submit.textContent = "Проверить данные";
        const el = input(invalid[0]);
        el.focus({ preventScroll: true });
        el.scrollIntoView({ block: "center" });
        return;
      }
      if (pending) {
        quoted = true;
        update();
        return;
      }
      if (submit.disabled) return;
      submit.disabled = true;
      const data = new FormData(form);
      data.set("city", city);
      data.set("shop", address);
      data.set("total", String(amount + (courier ? deliveryExample : 0)));
      form.inert = true;
      submit.textContent = "Сохраняем…";
      try {
        await complete(
          {
            total: amount + (courier ? deliveryExample : 0),
            courier,
            destination: courier ? city : address,
          },
          data,
        );
      } catch {
        form.inert = false;
        submit.disabled = false;
        update();
        get("[data-result]").textContent =
          "Нет подтверждения от Битрикса. Проверьте данные и обновите корзину перед повторной попыткой.";
        get("[data-result]").classList.add("co-error");
      }
    };
    update();
  }
  return { mount, isCourier:()=>courier, setShipping:(value:boolean)=>{courier=value;quoted=false;} };
}
