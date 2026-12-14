import icons from "./icons.json";
type MatchPart={text:string;match:boolean};
type Match={id:number;name:string;article:string;photo:string;price:number;url:string;nameParts?:MatchPart[];articleParts?:MatchPart[];brand?:string;brandParts?:MatchPart[]};
type Result={query:string;products:Match[];counts:Record<string,number>;categories:{name:string;url:string;count:number;nameParts?:MatchPart[]}[]};
export function createPredictive(input: HTMLInputElement, panel: HTMLElement, hideMenu: ()=>void) {
  let timer: ReturnType<typeof setTimeout>;
  let request: AbortController | undefined;
  let generation=0;
  panel.id="predictive-search";
  panel.setAttribute("aria-label","Подсказки поиска");
  input.setAttribute("aria-controls",panel.id);
  input.setAttribute("aria-expanded","false");
  const esc=(text:string)=>text.replaceAll("&","&amp;").replaceAll("<","&lt;").replaceAll(">","&gt;").replaceAll('"',"&quot;");
  const highlight=(parts:MatchPart[]|undefined,fallback:string)=>
    parts ? parts.map(part=>part.match ? `<mark class="search-match">${esc(part.text)}</mark>` : esc(part.text)).join("") : esc(fallback);
  const link=(q:string,tab?:string)=>"/search/?q="+encodeURIComponent(q)+(tab?"&tab="+tab:"");
  function cancel() {
    clearTimeout(timer);
    request?.abort();
    generation++;
    panel.removeAttribute("aria-busy");
    input.setAttribute("aria-expanded","false");
  }
  function show() {panel.hidden=false;input.setAttribute("aria-expanded","true")}
  function update() {
    cancel();
    const q=input.value.trim().slice(0,100);
    if(q.length<2) {panel.hidden=true;return}
    hideMenu();
    const current=generation;
    timer=setTimeout(async()=>{
      request=new AbortController();
      panel.setAttribute("aria-busy","true");
      panel.innerHTML='<p class="predictive-status" role="status">Ищем товары и публикации…</p>';
      show();
      try {
        const response=await fetch("/local/templates/interkom/suggest.php?q="+encodeURIComponent(q),{signal:request.signal,credentials:"same-origin",headers:{Accept:"application/json"}});
        if(!response.ok) throw new Error();
        const result=await response.json() as Result;
        if(current!==generation || q!==input.value.trim().slice(0,100)) return;
        const total=Object.values(result.counts).reduce((sum,n)=>sum+n,0);
        const counts=Object.entries({products:"Товары",news:"Новости",articles:"Статьи и видео",questions:"Ответы на вопросы"});
        panel.innerHTML=`<section class="predictive-categories"><h3>В каталоге</h3>
          ${result.categories.map(c=>`<a href="${esc(c.url)}"><span>${highlight(c.nameParts,c.name)}</span><small>${c.count}</small></a>`).join("") || '<p>Нет подходящих разделов</p>'}
          <h3>Результаты поиска</h3>${counts.filter(([key])=>result.counts[key]>0).map(([key,label])=>`<a href="${link(q,key)}"><span>${label}</span><small>${result.counts[key]}</small></a>`).join("") || '<p>Совпадений пока нет</p>'}
          </section><section class="predictive-products"><h3>Товары <small>${result.counts.products || 0}</small></h3>
          ${result.products.map(p=>`<a class="predictive-product" href="${esc(p.url)}"><span class="predictive-photo">${p.photo?`<img src="${esc(p.photo)}" alt="">`:icons.package}</span><span>${highlight(p.nameParts,p.name)}${p.article?`<small>Артикул ${highlight(p.articleParts,p.article)}</small>`:""}${p.brandParts?.some(part=>part.match)?`<small>Бренд ${highlight(p.brandParts,p.brand || "")}</small>`:""}</span><b>${p.price.toLocaleString("ru-RU")} ₽</b></a>`).join("") || '<p>Товары не найдены. Проверьте название или артикул.</p>'}
          <a class="primary" href="${link(q)}">Все результаты поиска${total?" · "+total:""} ${icons["arrow-right"]}</a></section>`;
      } catch(error) {
        if(current!==generation || (error as Error).name==="AbortError") return;
        panel.innerHTML=`<p class="predictive-status" role="status">Не удалось загрузить подсказки. <a href="${link(q)}">Открыть результаты поиска</a></p>`;
      } finally {
        if(current===generation) panel.removeAttribute("aria-busy");
      }
    },220);
  }
  input.addEventListener("input",event=>{if(!(event as InputEvent).isComposing) update()});
  input.addEventListener("compositionend",update);
  input.addEventListener("focus",update);
  return {cancel,update};
}
