import { OverlayScrollbars } from "overlayscrollbars";
import "overlayscrollbars/overlayscrollbars.css";
import type { Item } from "./store";
import type icons from "./icons.json";

export function createFacets(
  products: Item[],
  specs: (p: Item) => string[][],
  stock: (id: number) => string[][],
  icon: (k: keyof typeof icons) => string,
) {
  const keys = ["Производитель", "Тип масла", "Объём", "Вязкость SAE"];
  const rows = products.map((product) => ({
    product,
    values: Object.fromEntries(specs(product)),
  }));
  const groups = keys.map((key) => ({
    key,
    options: [
      ...new Set(rows.map((r) => r.values[key]).filter(Boolean)),
    ].sort(),
  }));
  const collapsed = new Set<string>();
  const empty = () => ({ selected: new Set<string>(), min: "", max: "" });
  let applied = empty(),
    draft = empty();
  const token = (key: string, value: string) => key + "|" + value;
  function count(state: typeof applied, ready: boolean) {
    const choices = groups.map(({ key, options }) =>
      options.filter((v) => state.selected.has(token(key, v))),
    );
    const counts = new Map<string, number>();
    const list: Item[] = [];
    for (const { product, values } of rows) {
      if (
        product.price < Number(state.min) ||
        (state.max && product.price > Number(state.max)) ||
        (ready && !stock(product.id).length)
      )
        continue;
      // A facet's count includes every active constraint except its own group.
      const missed = keys.filter(
        (k, i) => choices[i].length && !choices[i].includes(values[k]),
      );
      if (!missed.length) list.push(product);
      for (const key of keys) {
        if (missed.length && (missed.length > 1 || missed[0] !== key)) continue;
        const name = token(key, values[key]);
        counts.set(name, (counts.get(name) ?? 0) + 1);
      }
    }
    return { counts, list };
  }
  const opening = (key: string) =>
    `<details data-group-key="${key}" ${collapsed.has(key) ? "" : "open"}><summary>${key}${icon("chevron-down")}</summary>`;
  function mountScroll(root: ParentNode) {
    const target = root.querySelector<HTMLElement>(".facet-host");
    const viewport = root.querySelector<HTMLElement>(".facet-scroll");
    if (!target || !viewport) return;
    return OverlayScrollbars(
      { target, elements: { viewport } },
      {
        overflow: { x: "hidden", y: "scroll" },
        scrollbars: {
          theme: "os-theme-ik",
          autoHide: "never",
          dragScroll: true,
        },
      },
    );
  }
  function panel(ready: boolean) {
    const { counts, list } = count(draft, ready);
    return `<div class="facets">
   <div class="filter-top"><h2>Фильтры</h2><button data-hide aria-label="Закрыть">${icon("x")}</button></div>
   <div class="facet-host"><div class="facet-scroll" tabindex="0" role="region" aria-label="Параметры фильтра"><div class="facet-body">
   ${groups
     .map(({ key, options }, index) => {
       const brand = index === 0;
       const values = options
         .map((value) => {
           const id = token(key, value);
           return `<label><input type="checkbox" value="${value}" data-facet="${id}" ${draft.selected.has(id) ? "checked" : ""}>${value}<span>${counts.get(id) ?? 0}</span></label>`;
         })
         .join("");
       return (
         opening(key) +
         (brand
           ? `<div class="brand-picker">
      <div class="brand-search">${icon("search")}<input type="search" data-brand-search aria-label="Поиск по бренду" placeholder="Поиск по бренду" autocomplete="off"></div>
      <div class="brand-list">${values}</div>
      <small hidden role="status">Бренд не найден</small>
      <button type="button" data-brands-more aria-expanded="false"></button>
    </div>`
           : values) +
         "</details>"
       );
     })
     .join("")}
   ${opening("Цена, ₽")}<div class="range"><input type="number" min="0" placeholder="От" aria-label="Цена от" value="${draft.min}" data-min><input type="number" min="0" placeholder="До" aria-label="Цена до" value="${draft.max}" data-max></div></details>
   </div></div></div><div class="facet-actions"><button class="primary" data-apply>Показать товары <span aria-live="polite">${list.length}</span></button><button class="text-btn" data-reset>Сбросить фильтры</button></div></div>`;
  }
  function updateBrands(root: ParentNode) {
    const picker = root.querySelector<HTMLElement>(".brand-picker");
    if (!picker) return;
    const normalize = (text: string) =>
      text.toLowerCase().replace(/[\s-]+/g, "");
    const q = normalize(
      picker.querySelector<HTMLInputElement>("[data-brand-search]")!.value,
    );
    const more = picker.querySelector<HTMLButtonElement>("[data-brands-more]")!;
    const expanded = more.getAttribute("aria-expanded") === "true";
    const rows = [...picker.querySelectorAll<HTMLInputElement>("[data-facet]")];
    const selected = rows.filter((x) => x.checked).length;
    let left = Math.max(0, 7 - selected),
      matches = 0;
    for (const input of rows) {
      const match = normalize(input.value).includes(q);
      if (match) matches++;
      const visible = input.checked || (q ? match : expanded || left > 0);
      if (visible && !input.checked) left--;
      input.parentElement!.hidden = !visible;
    }
    picker.querySelector("small")!.hidden = matches > 0;
    more.hidden = !!q || rows.length <= Math.max(7, selected);
    more.innerHTML =
      (expanded ? "Свернуть" : "Показать все") + icon("chevron-down");
  }
  document.addEventListener("click", (event) => {
    const button = (event.target as HTMLElement).closest<HTMLButtonElement>(
      "[data-brands-more]",
    );
    if (!button) return;
    const expanded = button.getAttribute("aria-expanded") === "true";
    button.setAttribute("aria-expanded", String(!expanded));
    const root = button.closest<HTMLElement>(".facets")!;
    updateBrands(root);
    if (expanded) root.querySelector(".facet-scroll")!.scrollTop = 0;
  });
  function sync(el: HTMLElement, ready: boolean) {
    const inputs = [...el.querySelectorAll<HTMLInputElement>("[data-facet]")];
    draft = {
      selected: new Set(
        inputs.filter((x) => x.checked).map((x) => x.dataset.facet!),
      ),
      min: el.querySelector<HTMLInputElement>("[data-min]")!.value,
      max: el.querySelector<HTMLInputElement>("[data-max]")!.value,
    };
    const { counts, list } = count(draft, ready);
    for (const input of inputs)
      input.parentElement!.querySelector("span")!.textContent = String(
        counts.get(input.dataset.facet!) ?? 0,
      );
    el.querySelector("[data-apply] span")!.textContent = String(list.length);
  }
  document.addEventListener(
    "toggle",
    (e) => {
      const group = e.target;
      if (
        group instanceof HTMLDetailsElement &&
        group.dataset.groupKey &&
        group.isConnected
      ) {
        if (group.open) collapsed.delete(group.dataset.groupKey);
        else collapsed.add(group.dataset.groupKey);
      }
    },
    true,
  );
  return {
    panel,
    mountScroll,
    updateBrands,
    sync,
    list: (ready: boolean) => count(applied, ready).list,
    tags: () => [...applied.selected],
    snapshot: () => ({
      selected: [...applied.selected],
      min: applied.min,
      max: applied.max,
      collapsed: [...collapsed],
    }),
    restore(saved: {
      selected: string[];
      min: string;
      max: string;
      collapsed: string[];
    }) {
      const allowed = groups.flatMap(({ key, options }) =>
        options.map((v) => token(key, v)),
      );
      applied = draft = {
        selected: new Set(
          allowed.filter((token) => saved.selected.includes(token)),
        ),
        min: saved.min === "" ? "" : String(Number(saved.min)),
        max: saved.max === "" ? "" : String(Number(saved.max)),
      };
      collapsed.clear();
      saved.collapsed.forEach((key) => collapsed.add(key));
    },
    apply() {
      applied = draft;
    },
    cancel() {
      draft = applied;
    },
    reset() {
      draft = applied = empty();
    },
    remove(id: string) {
      applied.selected.delete(id);
      draft.selected.delete(id);
    },
  };
}
