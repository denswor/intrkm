// Keep the caret tied to a digit index, independent of decorative punctuation.
const digits = (s: string) => s.replace(/[^0-9]/g, "");
function national(raw: string) {
  const d = digits(raw);
  if (/^\s*\+7/.test(raw) || (/^[78]/.test(d) && d.length === 11))
    return d.slice(1);
  return d;
}
function format(d: string) {
  return (
    "+7" +
    (d ? " (" + d.slice(0, 3) : "") +
    (d.length >= 3 ? ") " : "") +
    d.slice(3, 6) +
    (d.length > 6 ? "-" + d.slice(6, 8) : "") +
    (d.length > 8 ? "-" + d.slice(8) : "")
  );
}
export function phoneMask(el: HTMLInputElement) {
  el.autocomplete = "tel";
  el.inputMode = "tel";
  el.removeAttribute("maxlength");
  const mask = "+7 (___) ___-__-__";
  el.placeholder = mask;
  const wrapper = document.createElement("span");
  wrapper.className = "phone-field";
  const hint = document.createElement("span");
  hint.className = "phone-hint";
  hint.setAttribute("aria-hidden", "true");
  const prefix = document.createElement("span");
  const tail = document.createTextNode("");
  hint.append(prefix, tail);
  el.before(wrapper);
  wrapper.append(el, hint);
  let value = national(el.value);
  if (value.length > 10) value = "";
  function paint(pos: number) {
    el.value = format(value);
    prefix.textContent = el.value;
    tail.data = mask.slice(el.value.length);
    const indexes = Array.from(el.value.matchAll(/\d/g), (m) => m.index!).slice(
      1,
    );
    const caret = indexes[pos] ?? el.value.length;
    el.setSelectionRange(caret, caret);
    el.setCustomValidity(value.length === 10 ? "" : "Введите 10 цифр после +7");
  }
  paint(value.length);
  const index = (pos: number | null) =>
    Math.max(0, digits(el.value.slice(0, pos ?? 0)).length - 1);
  function edit(raw: string, kind: string) {
    let start = index(el.selectionStart),
      end = index(el.selectionEnd);
    let insert = digits(raw);
    if (kind.startsWith("delete")) {
      if (start === end) {
        if (kind.endsWith("Backward")) start = Math.max(0, start - 1);
        else end++;
      }
    } else {
      if (!insert || /[^0-9\s()+.\-–—]/.test(raw)) return;
      if (insert.length >= 10) {
        if (/^\s*\+/.test(raw) && !/^\s*\+7/.test(raw)) return;
        insert = national(raw);
        if (insert.length !== 10) return;
        start = 0;
        end = value.length;
      }
    }
    const next = value.slice(0, start) + insert + value.slice(end);
    if (next.length > 10) return;
    value = next;
    paint(start + insert.length);
    el.dispatchEvent(new Event("input", { bubbles: true }));
  }
  el.addEventListener("paste", (e) => {
    if (!e.clipboardData) return;
    e.preventDefault();
    edit(e.clipboardData.getData("text"), "insertFromPaste");
  });
  el.addEventListener("beforeinput", (e) => {
    if (!e.cancelable) return;
    if (
      e.inputType.startsWith("delete") ||
      (e.inputType.startsWith("insert") && e.data != null)
    ) {
      e.preventDefault();
      edit(e.data ?? "", e.inputType);
    }
  });
  el.addEventListener("input", () => {
    if (el.value === format(value)) return;
    const next = national(el.value);
    value = next.length <= 10 && !/[^0-9\s()+.\-–—]/.test(el.value) ? next : "";
    paint(value.length);
  });
}
