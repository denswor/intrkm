import { phoneMask } from "./phone";
import { newPasswordFields, profile, request } from "./auth";
import { picture } from "./catalog-ui";
import type { Item } from "./store";
import type icons from "./icons.json";
import "./account.scss";

type Order = {
  id: number;
  number: string;
  date: string;
  status: string;
  statusId: string;
  canceled: boolean;
  deliveryId: number;
  paid: boolean;
  method: string;
  delivery: number;
  total: number;
  currency: string;
  lines: { product: number; name: string; qty: number; price: number }[];
};
type Icon = (key: keyof typeof icons) => string;
function text(value: string) {
  const node = document.createElement("span");
  node.textContent = value;
  return node.innerHTML;
}
// A progress indicator derived from the current status, not a log of transitions.
function progress(order: Order, icon: Icon) {
  const { statusId: code, deliveryId } = order;
  if (order.canceled) return { tone: "cancelled", html: "" };
  const pickup = deliveryId === 5;
  if (!pickup && deliveryId !== 8) return { tone: "neutral", html: "" };
  const labels = [
    "Принят",
    "В работе",
    "Собран",
    pickup ? "Можно забирать" : "В пути",
    pickup ? "Получен" : "Доставлен",
  ];
  let active = -1;
  let tone = "processing";
  if (code === "N") {
    active = 0;
    tone = "accepted";
  } else if (["B", "U", "OM", "D", "R", "S", "OS", "P"].includes(code))
    active = 1;
  else if (code === "TA") active = 2;
  else if (pickup && code === "TB") {
    active = 3;
    tone = "ready";
  } else if (pickup && code === "PU") {
    active = 4;
    tone = "complete";
  } else if (!pickup && ["TC", "OD", "F"].includes(code)) {
    active = 3;
    tone = "transit";
    if (code === "TC") labels[3] = "У курьера";
  } else if (!pickup && code === "A") {
    active = 4;
    tone = "complete";
  } else if (pickup && ["OD", "F", "A"].includes(code)) {
    // Historical pickup orders also have transport statuses. They do not prove handover.
    labels[2] = code === "A" ? "Доставлен" : "В пути";
    active = 2;
    tone = "transit";
  }
  if (active < 0) return { tone: "neutral", html: "" };
  return {
    tone,
    html: `<ol class="order-progress" aria-label="Этапы заказа · ${text(order.method)}">${labels
      .map((label, i) => {
        const done = i < active || tone === "complete";
        return `<li class="${done ? "done" : i === active ? "current" : "pending"}" ${i === active ? 'aria-current="step"' : ""}><span aria-hidden="true">${done ? icon("check") : ""}</span>${label}</li>`;
      })
      .join("")}</ol>`,
  };
}

function orderRow(order: Order, products: Record<number, Item>, icon: Icon) {
  const money = (n: number) =>
    n.toLocaleString("ru-RU", { maximumFractionDigits: 2 }) +
    " " +
    (order.currency === "RUB" ? "₽" : text(order.currency));
  const stage = progress(order, icon);
  return `<details class="account-order" data-stage="${stage.tone}">
    <summary>
      <span><b>Заказ № ${text(order.number)}</b><small>от ${text(order.date)}</small></span>
      <span class="purchase-status">${text(order.status)}</span>
      <span class="purchase-price"><b>${money(order.total)}</b><small>${order.paid ? "Оплачен" : "Не оплачен"}</small></span>
      ${icon("chevron-down")}
    </summary>
    <div class="purchase-body">
    ${stage.html}
    ${order.lines
      .map((line) => {
        const product = products[line.product];
        const name = text(line.name);
        return `<div class="purchase-line">
        <span class="item-picture">${product?.photo ? picture(product) : icon("package")}</span>
        <div>${product ? `<a href="${text(product.url || '#product/' + product.id).replaceAll('"', '&quot;')}">${name}</a>` : name}
        <small>${line.qty.toLocaleString("ru-RU")} шт. × ${money(line.price)}</small></div>
        <strong>${money(line.price * line.qty)}</strong>
      </div>`;
      })
      .join("")}
    <div class="purchase-total"><span>${text(order.method)}</span><span>${order.delivery ? money(order.delivery) : "Бесплатно"}</span></div>
    <div class="purchase-total"><strong>Итого</strong><strong>${money(order.total)}</strong></div>
    </div></details>`;
}

function orders(
  section: HTMLElement,
  products: Record<number, Item>,
  icon: Icon,
) {
  section.innerHTML =
    '<div class="purchases"></div><button class="more-orders secondary">Показать ещё</button>';
  const list = section.querySelector(".purchases")!;
  const button = section.querySelector("button")!;
  let before = 0;
  async function load() {
    button.disabled = true;
    button.textContent = "Загружаем заказы…";
    try {
      const data = new FormData();
      data.set("before", String(before));
      const result = await request("orders", data);
      if (result.error) throw new Error();
      const rows: Order[] = result.orders;
      if (!before && !rows.length) {
        section.innerHTML = `<div class="empty"><h2>Заказов пока нет</h2><a class="primary" href="#catalog/all">В каталог</a></div>`;
        return;
      }
      list.insertAdjacentHTML(
        "beforeend",
        rows.map((row) => orderRow(row, products, icon)).join(""),
      );
      before = rows.at(-1)?.id ?? before;
      button.hidden = !result.more;
      button.textContent = "Показать ещё";
    } catch {
      button.textContent = "Загрузить заказы повторно";
    } finally {
      button.disabled = false;
    }
  }
  button.onclick = load;
  void load();
}

function contacts(section: HTMLElement) {
  if (!profile) return;
  section.innerHTML = `<form class="contacts" method="post">
    <label>Имя<input name="first" autocomplete="given-name" maxlength="50" required></label>
    <label>Фамилия<input name="last" autocomplete="family-name" maxlength="50"></label>
    <label>Телефон<input type="tel" name="phone" autocomplete="tel" maxlength="30" required></label>
    <label>Электронная почта<input type="email" name="email" autocomplete="email" maxlength="150" required></label>
    <label hidden>Текущий пароль для смены почты<input type="password" name="current" autocomplete="current-password" disabled></label>
    <small>Эти данные появятся при оформлении следующего заказа. В прошлых заказах контакты останутся прежними.</small>
    <div role="status" hidden></div>
    <button class="primary">Сохранить изменения</button></form>
    <details class="password-panel"><summary>Изменить пароль</summary>
      <form class="contacts" method="post">
        <label>Текущий пароль<input name="current" type="password" autocomplete="current-password" required></label>
        ${newPasswordFields}
        <small>После смены пароля потребуется войти заново.</small>
        <div class="account-error" role="alert" hidden></div>
        <button class="primary">Изменить пароль</button>
      </form>
    </details>`;
  const security = section.querySelector<HTMLFormElement>(
    ".password-panel form",
  )!;
  security.onsubmit = async (e) => {
    e.preventDefault();
    const button = security.querySelector("button")!;
    const error = security.querySelector<HTMLElement>("[role=alert]")!;
    if (button.disabled) return;
    button.disabled = true;
    error.hidden = true;
    try {
      const result = await request("password", new FormData(security));
      if (!result.error) {
        security.reset();
        history.replaceState(null, "", "#login");
        location.reload();
        return;
      }
      error.textContent = result.error;
    } catch {
      error.textContent = "Не удалось изменить пароль. Обновите страницу.";
    }
    error.hidden = false;
    button.disabled = false;
  };
  const form = section.querySelector("form")!;
  const message = form.querySelector<HTMLElement>("[role=status]")!;
  const input = (key: string) =>
    form.elements.namedItem(key) as HTMLInputElement;
  for (const key of ["first", "last", "phone", "email"] as const)
    input(key).value = profile[key];
  phoneMask(input("phone"));
  const password = input("current");
  const button = form.querySelector("button")!;
  if (sessionStorage.getItem("ik-contact-saved")) {
    sessionStorage.removeItem("ik-contact-saved");
    message.hidden = false;
    message.textContent = "Изменения сохранены";
  }
  form.oninput = () => {
    message.hidden = true;
    password.required = input("email").value.trim() !== profile?.email;
    password.parentElement!.hidden = password.disabled = !password.required;
  };
  form.onsubmit = async (e) => {
    e.preventDefault();
    if (button.disabled) return;
    const data = new FormData(form);
    button.disabled = true;
    try {
      const response = await request("profile", data);
      if (!response.error) {
        sessionStorage.setItem("ik-contact-saved", "1");
        location.reload();
        return;
      }
      message.textContent = response.error;
    } catch {
      message.textContent = "Не удалось сохранить данные. Обновите страницу.";
    }
    message.hidden = false;
    message.className = "account-error";
    button.disabled = false;
  };
}
export function account(
  main: HTMLElement,
  products: Record<number, Item>,
  icon: Icon,
  edit: boolean,
) {
  main.innerHTML = `<div class="account">
    <a class="text-btn" href="#catalog/all">${icon("chevron-left")}В каталог</a>
    <h1>Личный кабинет</h1>
    ${
      profile
        ? `<nav aria-label="Личный кабинет">
      <a href="#account" ${edit ? "" : 'aria-current="page"'}>Мои заказы</a>
      <a href="#contacts" ${edit ? 'aria-current="page"' : ""}>Контактные данные</a>
      <button type="button" class="sign-out">Выйти</button>
    </nav><section></section>`
        : '<div class="empty"><h2>Войдите, чтобы увидеть свои заказы</h2><button class="primary" data-auth>Войти</button></div>'
    }
  </div>`;
  if (!profile) return;
  const exit = main.querySelector<HTMLButtonElement>(".sign-out")!;
  exit.onclick = async () => {
    exit.disabled = true;
    try {
      const result = await request("logout");
      if (result.error) throw new Error();
      history.replaceState(null, "", "#home");
      location.reload();
    } catch {
      exit.disabled = false;
      exit.textContent = "Повторить выход";
    }
  };
  const section = main.querySelector("section")!;
  if (edit) contacts(section);
  else orders(section, products, icon);
}
