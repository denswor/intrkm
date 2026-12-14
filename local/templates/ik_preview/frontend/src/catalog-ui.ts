import type { Item } from "./store";

export function picture(p: Item, full = false) {
  const url = p.photo;
  return url
    ? `<img decoding="async" ${full ? "" : 'loading="lazy"'} src="${url}" alt="">`
    : '<span class="no-photo">Фото пока нет</span>';
}

export function pagination(
  current: number,
  total: number,
  action: "page" | "cpage",
) {
  if (total <= 1) return "";
  const numbers =
    total <= 6
      ? Array.from({ length: total }, (_, i) => i + 1)
      : [
          ...new Set([
            1,
            Math.max(1, current - 1),
            current,
            Math.min(total, current + 1),
            total,
          ]),
        ];
  return numbers
    .map((n, i) => {
      const gap =
        i > 0 && n > numbers[i - 1] + 1 ? '<i aria-hidden="true">…</i>' : "";
      return (
        gap +
        `<button data-${action}="${n}" aria-label="Страница ${n}" aria-current="${n === current}">${n}</button>`
      );
    })
    .join("");
}

export const pageSizes = [12, 24, 48];
export const sizeLabels = pageSizes.map((n) => `На странице ${n}`);
