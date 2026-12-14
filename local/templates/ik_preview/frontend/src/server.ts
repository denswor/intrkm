import { OverlayScrollbars } from "overlayscrollbars";
import icons from "./icons.json";
import { mountContent } from './content';

type Branch = { name: string; url: string; children: number[] };
const data = document.querySelector("#ik-tree");
export const tree: Record<number, Branch> | null = data && JSON.parse(data.textContent!);
export const oils = "/catalog/maslo_i_tekhnicheskie_zhidkosti/maslo_motornoe_1/";
const main = document.querySelector<HTMLElement>("main[data-server]");
const saved = main?.innerHTML;
const title = document.title;

export function departments(group: number, esc: (s: string) => string) {
  const nodes = tree!;
  const order = [2848,2835,3028,2866,...nodes[0].children.filter(id=>![2848,2835,3028,2866].includes(id))];
  const node = nodes[order[group]] || nodes[order[0]];
  const symbols: Record<number,keyof typeof icons> = {
    2848:"droplet",2835:"refresh-cw",3028:"sliders",2866:"disc",3081:"shield",
    2907:"settings",3003:"repeat",3050:"compass",2845:"layers",2864:"battery",
    2812:"sun",2889:"zap",2880:"wind",2886:"tool",2989:"briefcase",
    2899:"truck",2819:"speaker",2842:"activity",
  };
  const link = (id: number) => `<a href="${nodes[id].url}">${esc(nodes[id].name)}</a>`;
  const branch = (id: number, root = false): string => {
    const item=nodes[id];
    if (!item.children.length) return link(id);
    return `<details class="ik-mobile-branch"><summary>${root ? icons[symbols[id] || "package"] : ""}<span>${esc(item.name)}</span>${icons["chevron-down"]}</summary>
      <div>${item.children.map(child=>branch(child)).join("")}<a class="ik-category-all" href="${item.url}">${icons["chevron-right"]}Все товары раздела</a></div></details>`;
  };
  return `<div class="ik-mobile-menu"><a href="/catalog/">${icons.grid}Весь каталог</a>${order.map(id=>branch(id,true)).join("")}
    <div class="menu-store"><button data-city>${icons["map-pin"]}<span aria-live="polite"></span>${icons["chevron-down"]}</button></div></div><div class="wrap ik-mega"><aside><div class="ik-menu-scroll"><a href="/catalog/">${icons.grid}<span>Весь каталог</span></a>${order.map((id,i)=>!nodes[id].children.length ? `<a href="${nodes[id].url}">${icons[symbols[id] || "package"]}<span>${esc(nodes[id].name)}</span></a>` : `<button data-group="${i}" aria-pressed="${nodes[id]===node}">${icons[symbols[id] || "package"]}<span>${esc(nodes[id].name)}</span>${icons["chevron-right"]}</button>`).join("")}
  </div><div class="menu-store"><button data-city>${icons["map-pin"]}<span aria-live="polite"></span>${icons["chevron-down"]}</button></div></aside>
  <section><button data-dismiss aria-label="Закрыть">${icons.x}</button><h2><a href="${node.url}">${esc(node.name)}</a></h2>
  <a class="ik-menu-all" href="${node.url}">Все товары раздела ${icons["arrow-right"]}</a><div class="ik-menu-groups">${node.children.filter(id=>nodes[id].children.length).map(id=>`<div class="ik-menu-group"><h3>${link(id)}</h3>${nodes[id].children.map(link).join("")}</div>`).join("")}</div><div class="ik-menu-leaves">${node.children.filter(id=>!nodes[id].children.length).map(id=>`<a href="${nodes[id].url}"><span>${esc(nodes[id].name)}</span>${icons["chevron-right"]}</a>`).join("")}</div></section></div>`;
}

// Account for the filter's actual starting point, including heading/category rows.
let filterFrame = 0;
function filterRoom() {
  cancelAnimationFrame(filterFrame);
  filterFrame=requestAnimationFrame(()=>{
    const filter=document.querySelector<HTMLElement>('#ik-filter, .sale-sidebar-filter');
    if (!filter) return;
    const mobile=window.innerWidth<=880;
    const toggle=mobile ? filter.querySelector<HTMLElement>('.ik-toggle')?.getBoundingClientRect().height || 0 : 0;
    const top=Math.max(mobile?152:88,filter.getBoundingClientRect().top+toggle);
    filter.style.setProperty('--ik-filter-room',Math.max(160,window.innerHeight-top-16)+'px');
  });
}
window.addEventListener('scroll',filterRoom,{passive:true});
window.addEventListener('resize',filterRoom);

function mount() {
  mountContent();
  filterRoom();
  main?.querySelectorAll<HTMLElement>('.ik-links').forEach(row=>{
    const active=row.querySelector<HTMLElement>('.is-selected');
    if (active && row.scrollWidth>row.clientWidth) row.scrollLeft=Math.max(0,active.offsetLeft-16);
  });
  const form = document.querySelector<HTMLFormElement>("#ik-filter, #ik-search-controls, #ik-sale-filter");
  if (!form) return;
  const toggle = form.querySelector<HTMLButtonElement>(".ik-toggle");
  if(toggle) toggle.onclick = () => {toggle.setAttribute("aria-expanded", String(form.classList.toggle("expanded")));filterRoom()};
  main!.querySelectorAll<HTMLSelectElement>(".ik-choice select").forEach(select=>{
    const menu=document.createElement("details");
    menu.className="ik-options";
    const trigger=document.createElement("summary");
    trigger.innerHTML=(select.name==="sort" ? icons["arrow-down"] : icons.list)
      + "<span>"+select.selectedOptions[0].textContent+"</span>" + icons["chevron-down"];
    trigger.setAttribute("aria-label", select.getAttribute("aria-label")+" "+select.selectedOptions[0].textContent);
    menu.append(trigger);
    const list=document.createElement("div");
    for (const option of Array.from(select.options)) {
      const button=document.createElement("button");
      button.type="button";
      button.textContent=option.textContent;
      button.setAttribute("aria-pressed",String(option.selected));
      button.onclick=()=>{
        select.value=option.value;
        menu.open=false;
        form.requestSubmit();
      };
      list.append(button);
    }
    menu.append(list);
    menu.onkeydown=e=>{if(e.key==="Escape"){menu.open=false;trigger.focus()}};
    menu.addEventListener("focusout",e=>{if(e.relatedTarget && !menu.contains(e.relatedTarget as Node)) menu.open=false});
    select.hidden=true;
    select.after(menu);
  });
  form.querySelector<HTMLInputElement>('[name="stock"]')?.addEventListener("change",()=>form.requestSubmit());
  if(form.id!=="ik-filter") return;
  form.querySelectorAll("details").forEach(group=>{
    const input=group.querySelector<HTMLInputElement>('input[type=search]');
    if (!input) return;
    const more=group.querySelector<HTMLButtonElement>(".ik-more")!;
    let all=false;
    const update=()=>{
      const q=input.value.toLowerCase().trim();
      group.querySelectorAll("label").forEach((label,i)=>{
        const checked=label.querySelector("input")!.checked;
        label.hidden=!checked && (q ? !label.querySelector("span")!.textContent!.toLowerCase().includes(q) : !all && i>=7);
      });
      more.hidden=!!q;
      more.textContent=all?"Свернуть":"Показать все";
    };
    input.oninput=update;
    more.onclick=()=>{all=!all;update()};
    update();
  });
}

export function serverPage(cart: Record<number,number>) {
  if (!main || location.hash) return false;
  if (!main.dataset.ready) {
    if (!main.querySelector(".ik") && saved) main.innerHTML=saved;
    mount();
    main.dataset.ready="1";
    document.title=title;
  }
  main.querySelectorAll<HTMLButtonElement>("[data-add], [data-search-add]").forEach(b=>{
    if (cart[Number(b.dataset.add || b.dataset.searchAdd)] && b.getAttribute("aria-busy")!=="true") {
      const focused=document.activeElement===b;
      const link=document.createElement("a");
      link.href="#cart";
      link.className="primary added";
      link.textContent="В корзине";
      b.replaceWith(link);
      if(focused) link.focus({preventScroll:true});
    }
  });
  return true;
}
if (main) {
  window.addEventListener("hashchange",()=>{if(location.hash) delete main.dataset.ready});
  document.addEventListener("click",e=>{
    main.querySelectorAll<HTMLDetailsElement>(".ik-options[open]").forEach(el=>{
      if (!el.contains(e.target as Node)) el.open=false;
    });
  });
}

let menuScroll: ReturnType<typeof OverlayScrollbars> | undefined;
export function mountMenu(mega: HTMLElement, previous: number) {
  menuScroll?.destroy();
  const target=mega.querySelector<HTMLElement>(".ik-menu-scroll");
  if (!target) return;
  menuScroll=OverlayScrollbars(target,{
    overflow:{x:"hidden",y:"scroll"},
    scrollbars:{theme:"os-theme-ik",autoHide:"never",dragScroll:true}
  });
  menuScroll.elements().viewport.scrollTop=previous;
}
export function menuPosition() {return menuScroll?.elements().viewport.scrollTop || 0}

function productTab(root: HTMLElement, value: string, focus=false) {
  root.querySelectorAll<HTMLButtonElement>("[data-detail-tab]").forEach(button=>{
    const active=button.dataset.detailTab===value;
    button.setAttribute("aria-selected",String(active));
    button.setAttribute("aria-pressed",String(active));
    button.tabIndex=active?0:-1;
    if (active && focus) button.focus();
  });
  root.querySelectorAll<HTMLElement>("[data-detail-panel]").forEach(panel=>panel.hidden=panel.dataset.detailPanel!==value);
  root.querySelector<HTMLElement>(".ik-product-stock")!.hidden=!["0","2"].includes(value);
}
document.addEventListener("click",event=>{
  const button=(event.target as HTMLElement).closest<HTMLButtonElement>("button");
  const root=button?.closest<HTMLElement>(".ik-product");
  if (!button || !root) return;
  if (button.dataset.detailStep) {
    const counter=root.querySelector<HTMLElement>("[data-detail-counter]")!;
    const out=counter.querySelector("output")!;
    const count=Math.max(1,Math.min(99,Number(out.textContent)+Number(button.dataset.detailStep)));
    out.textContent=String(count);
    counter.querySelector<HTMLButtonElement>('[data-detail-step="-1"]')!.disabled=count<=1;
    counter.querySelector<HTMLButtonElement>('[data-detail-step="1"]')!.disabled=count>=99;
  }
  if (button.dataset.detailTab!==undefined) productTab(root,button.dataset.detailTab);
  if (button.dataset.detailJump!==undefined) {
    productTab(root,button.dataset.detailJump,true);
    root.querySelector(".detail-tabs")!.scrollIntoView({block:"start"});
  }
  if (button.dataset.galleryPhoto) {
    const img=root.querySelector<HTMLImageElement>("[data-gallery-image]")!;
    img.src=button.dataset.galleryPhoto;
    root.querySelectorAll("[data-gallery-photo]").forEach(el=>el.setAttribute("aria-pressed",String(el===button)));
  }
});
document.addEventListener("keydown",event=>{
  const target=event.target as HTMLElement;
  const root=target.closest<HTMLElement>(".ik-product");
  if (!root || !target.matches("[data-detail-tab]")) return;
  const index=Number(target.dataset.detailTab);
  const next=event.key==="ArrowRight"?(index+1)%4:event.key==="ArrowLeft"?(index+3)%4:event.key==="Home"?0:event.key==="End"?3:null;
  if (next!==null) {
    event.preventDefault();
    productTab(root,String(next),true);
  }
});
