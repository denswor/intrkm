import type icons from "./icons.json";
type Section = { id: number; name: string; slug: string };
type Department = Section & { icon: keyof typeof icons; children: Section[] };

export function directory(icon: (key: keyof typeof icons) => string) {
  const sections: Department[] = JSON.parse(
    document.getElementById("departments")!.textContent!,
  );
  const escape = (text: string) =>
    text
      .replaceAll("&", "&amp;")
      .replaceAll("<", "&lt;")
      .replaceAll(">", "&gt;");
  const cards = sections.map((section) => {
    const url = "/catalog/" + section.slug + "/";
    const links = section.children.map(
      (child) =>
        `<a href="${child.id === 2859 ? "#catalog" : url + child.slug + "/"}">${child.id === 2859 ? "Моторные масла" : escape(child.name)}</a>`,
    );
    return `<section class="department">
      <h2><a href="${url}">${escape(section.name)}${icon(section.icon)}</a></h2>
      <div class="department-links">${links.join("")}</div>
    </section>`;
  });
  return `<div class="crumb"><a href="#home">Главная</a>${icon("chevron-right")}Каталог</div><h1>Каталог товаров</h1><div class="directory">${cards.join("")}</div>`;
}
