import { phoneMask } from "./phone";
const session = JSON.parse(document.getElementById("sale-state")!.textContent!);
export const profile: {
  first: string;
  last: string;
  buyer: string;
  phone: string;
  email: string;
} | null = session.profile;

export async function request(action: string, data = new FormData()) {
  data.set("action", action);
  data.set("customer", String(session.customer));
  data.set("sessid", session.sessid);
  const response = await fetch("/preview/auth.php", {
    method: "POST",
    body: data,
    redirect: "error",
  });
  if (!response.ok) throw new Error();
  const result = await response.json();
  if (result.sessid) session.sessid = result.sessid;
  return result;
}

export const newPasswordFields = `
<label>Новый пароль<input type="password" name="next" autocomplete="new-password" minlength="8" placeholder="Не менее 8 символов" required></label>
<label>Повторите пароль<input type="password" name="confirm" autocomplete="new-password" minlength="8" required></label>`;

export function openAuth(cross: string) {
  if (profile) {
    location.hash = "account";
    return;
  }
  const box = document.createElement("dialog");
  box.className = "auth";
  box.setAttribute("aria-labelledby", "auth-title");
  document.body.append(box);
  box.onclose = () => box.remove();
  function screen(
    register = false,
    recovery: "" | "forgot" | "reset" = "",
    email = "",
    success = false,
  ) {
    const reset = recovery === "reset";
    const title = reset
      ? "Новый пароль"
      : recovery
        ? "Восстановление пароля"
        : "Вход или регистрация";
    const label = register
      ? "Зарегистрироваться"
      : reset
        ? "Сохранить пароль"
        : recovery
          ? "Получить код"
          : "Войти";
    box.innerHTML = `<div class="auth-head"><h2 id="auth-title">${title}</h2><button type="button" aria-label="Закрыть" data-exit>${cross}</button></div>
      ${recovery ? '<button class="other" type="button">Вернуться ко входу</button>' : `<div class="channels"><button aria-pressed="${!register}">Вход</button><button aria-pressed="${register}">Регистрация</button></div>`}
      ${success ? '<div role="status">Пароль изменён. Войдите с новым паролем.</div>' : ""}
      ${reset ? "<p>Если для этой почты доступно восстановление, код появится в локальном Mailpit.</p>" : ""}
      <form method="post">
      ${register ? '<label>Имя<input name="buyer" maxlength="100" autocomplete="given-name" required></label><label>Телефон<input type="tel" name="phone" required></label>' : ""}
      <label>${register || recovery ? "Электронная почта" : "Почта или логин"}<input name="login" type="${register || recovery ? "email" : "text"}" autocomplete="username" maxlength="150" required></label>
      ${reset ? `<label>Код из письма<input name="code" maxlength="64" autocomplete="one-time-code" required></label>${newPasswordFields}` : recovery ? "" : `<label>Пароль<input name="password" type="password" autocomplete="${register ? "new" : "current"}-password" ${register ? 'minlength="8" placeholder="Не менее 8 символов"' : ""} required></label>`}
      ${!register && !recovery ? '<button type="button" class="other">Забыли пароль?</button>' : ""}
      <div class="auth-code" hidden><input type="hidden" name="captcha_sid"><div><img width="180" height="40" alt="Проверочный код"><button type="button" class="change">Обновить</button></div><label>Код с картинки<input name="captcha_word" autocomplete="off" maxlength="20"></label></div>
      ${register ? '<label class="agree"><input required type="checkbox" name="agree">Соглашаюсь на обработку персональных данных</label>' : ""}
      ${recovery ? `<button type="button" class="again">${reset ? "Запросить новый код" : "У меня уже есть код"}</button>` : ""}
      <div role="alert" hidden></div>
      <button type="submit" class="primary">${label}</button></form>
      <small class="demo">${recovery ? "Восстановление доступно для тестовых аккаунтов. Письма остаются в DDEV." : "Локальный Битрикс. Используйте тестовые данные."}</small>`;
    const form = box.querySelector("form")!;
    const login = form.querySelector<HTMLInputElement>("[name=login]")!;
    login.value = email;
    const other = box.querySelector<HTMLButtonElement>(".other");
    if (other)
      other.onclick = () =>
        screen(false, recovery ? "" : "forgot", login.value);
    const again = form.querySelector<HTMLButtonElement>(".again");
    if (again)
      again.onclick = () =>
        screen(false, reset ? "forgot" : "reset", login.value);
    if (register)
      phoneMask(form.querySelector<HTMLInputElement>('[name="phone"]')!);
    const submit = form.querySelector<HTMLButtonElement>("[type=submit]")!;
    const error = form.querySelector<HTMLElement>("[role=alert]")!;
    const warn = (message: string) => {
      error.textContent = message;
      error.hidden = false;
    };
    box.querySelector<HTMLButtonElement>("[data-exit]")!.onclick = () =>
      box.close();
    box.querySelectorAll<HTMLButtonElement>(".channels button").forEach(
      (el, i) =>
        (el.onclick = () => {
          if (register !== !!i) screen(!!i);
        }),
    );
    function showCode(sid: string) {
      const code = form.querySelector<HTMLElement>(".auth-code")!;
      code.hidden = false;
      form.querySelector<HTMLInputElement>("[name=captcha_sid]")!.value = sid;
      code.querySelector("img")!.src =
        "/bitrix/tools/captcha.php?captcha_sid=" + encodeURIComponent(sid);
      const word = form.querySelector<HTMLInputElement>("[name=captcha_word]")!;
      word.value = "";
      word.required = true;
    }
    async function refresh() {
      submit.disabled = true;
      try {
        const result = await request("captcha");
        if (result.captcha) showCode(result.captcha);
        else warn(result.error);
      } catch {
        warn("Не удалось загрузить код. Обновите страницу.");
      } finally {
        submit.disabled = false;
      }
    }
    {
      form.querySelector<HTMLButtonElement>(".change")!.onclick = refresh;
      if (register || recovery) void refresh();
      (reset
        ? form.querySelector<HTMLInputElement>("[name=code]")!
        : login
      ).focus();
    }
    form.onsubmit = async (e) => {
      e.preventDefault();
      if (submit.disabled) return;
      submit.disabled = true;
      error.hidden = true;
      const data = new FormData(form);
      form.inert = true;
      try {
        const result = await request(
          recovery || (register ? "register" : "login"),
          data,
        );
        if (result.error) {
          warn(result.error);
          if (result.captcha) showCode(result.captcha);
          return;
        }
        if (recovery) {
          screen(false, reset ? "" : "reset", login.value, reset);
          return;
        }
        if (location.hash === "#login")
          history.replaceState(null, "", "#account");
        location.reload();
      } catch {
        warn("Нет ответа от Битрикса. Обновите страницу и попробуйте снова.");
      } finally {
        form.inert = false;
        submit.disabled = false;
      }
    };
  }
  box.showModal();
  screen();
}
