import icons from './icons.json';
// Interactions for review pages; separate from checkout and catalogue state.
export function mountContent() {
  document.querySelectorAll<HTMLSelectElement>('.ik-content select:not(.ik-choice select)').forEach(select=>{
    if(select.hidden) return;
    const menu=document.createElement('details');menu.className='content-select';
    const trigger=document.createElement('summary');trigger.setAttribute('role','button');
    const label=select.getAttribute('aria-label') || select.labels?.[0]?.firstChild?.textContent?.trim() || 'Выбор';
    const text=document.createElement('span');text.textContent=select.selectedOptions[0]?.textContent || '';
    trigger.append(text);trigger.insertAdjacentHTML('beforeend',icons['chevron-down']);
    trigger.setAttribute('aria-label',label+': '+text.textContent);menu.append(trigger);
    const options=document.createElement('div');options.className='content-select-options';
    for(const option of Array.from(select.options)) {
      const b=document.createElement('button');b.type='button';b.textContent=option.textContent;
      b.setAttribute('aria-pressed',String(option.selected));
      b.onclick=()=>{
        select.value=option.value;text.textContent=option.textContent;
        trigger.setAttribute('aria-label',label+': '+option.textContent);
        options.querySelectorAll('button').forEach(item=>item.setAttribute('aria-pressed',String(item===b)));
        menu.open=false;trigger.focus({preventScroll:true});
      };options.append(b);
    }
    menu.append(options);menu.onkeydown=e=>{if(e.key==='Escape'){menu.open=false;trigger.focus({preventScroll:true})}};
    select.hidden=true;select.after(menu);
  });
}
document.addEventListener('click',event=>{
  document.querySelectorAll<HTMLDetailsElement>('.sale-category-select[open]').forEach(menu=>{
    if(!menu.contains(event.target as Node)) menu.open=false;
  });
  document.querySelectorAll<HTMLDetailsElement>('.content-select[open]').forEach(menu=>{
    if(!menu.contains(event.target as Node)) menu.open=false;
  });
});
document.addEventListener('change',event=>{
  const input=(event.target as HTMLElement).closest<HTMLInputElement>('.sale-category-options input');
  if(!input) return;
  const menu=input.closest('.sale-category-select')!;
  const count=menu.querySelectorAll('input:checked').length;
  menu.querySelector('[data-sale-category-count]')!.textContent=count?String(count):'Все';
});
document.addEventListener('keydown',event=>{
  if(event.key!=='Escape') return;
  const menu=(event.target as HTMLElement).closest<HTMLDetailsElement>('.sale-category-select');
  if(menu){menu.open=false;menu.querySelector('summary')!.focus({preventScroll:true})}
});
document.addEventListener('click',event=>{
  const button=(event.target as HTMLElement).closest<HTMLButtonElement>('button');
  if(!button) return;
  if(button.hasAttribute('data-clearance-location')) {
    const dialog=document.querySelector<HTMLDialogElement>('dialog')!;
    dialog.innerHTML=`<div class="clearance-location-dialog"><button type="button" data-dismiss aria-label="Закрыть">${icons.x}</button><h2 id="clearance-location-title">Получение в магазине</h2><p>Магазин получения пока не подтверждён. Не приезжайте до подтверждения адреса.</p><a href="tel:+73512201888">${icons.phone}+7 (351) 220-18-88</a><p class="muted">Оплата в магазине после осмотра товара.</p></div>`;
    const previousLabel=dialog.getAttribute('aria-labelledby');
    dialog.addEventListener('close',()=>{if(previousLabel===null)dialog.removeAttribute('aria-labelledby');else dialog.setAttribute('aria-labelledby',previousLabel)},{once:true});
    dialog.setAttribute('aria-labelledby','clearance-location-title');
    dialog.showModal();
  }
  if(button.dataset.condition) {
    const root=button.closest('.ik-content')!;
    root.querySelectorAll<HTMLButtonElement>('[data-condition]').forEach(b=>b.setAttribute('aria-pressed',String(b===button)));
    root.querySelectorAll<HTMLElement>('[data-demo-condition]').forEach(card=>card.hidden=button.dataset.condition!=='all'&&card.dataset.demoCondition!==button.dataset.condition);
  }
  if(button.hasAttribute('data-clearance-example')) {
    const root=button.closest('.ik-content')!;
    const card=button.closest('[data-demo-condition]')!;
    const detail=root.querySelector('.clearance-description')!;
    const reason=card.querySelector('.clearance-reason')!.textContent || '';
    detail.querySelector('h2')!.textContent=card.querySelector('h3')!.textContent;
    detail.querySelector('.content-badge')!.textContent=reason;
    detail.querySelector('dd')!.textContent=reason;
    const descriptions: Record<string,string>={
      pack:'Пример: на коробке есть вмятина. Перед публикацией нужно подтвердить состояние самого товара и комплектность.',
      surface:'Пример: на корпусе есть царапина. Нужны фотографии конкретного экземпляра и подтверждение, влияет ли дефект на работу.',
      kit:'Пример: отсутствует часть комплекта. Нужно перечислить недостающие детали и объяснить, можно ли пользоваться товаром без них.',
    };
    detail.querySelector('p')!.textContent=descriptions[button.dataset.clearanceExample || 'pack'];
    root.querySelector('.clearance-detail-heading')!.scrollIntoView({block:'start',behavior:'auto'});
  }
  if(button.dataset.contentShop) {
    const root=button.closest('.ik-content')!;
    const id=button.dataset.contentShop;
    root.querySelectorAll<HTMLButtonElement>('[data-content-shop]').forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.contentShop===id)));
    root.querySelectorAll<HTMLElement>('[data-content-shop-detail]').forEach(panel=>panel.hidden=panel.dataset.contentShopDetail!==id);
  }
  if(button.dataset.shopView) {
    const root=button.closest('.ik-content')!;
    root.querySelector<HTMLElement>('[data-shop-layout]')!.dataset.view=button.dataset.shopView;
    root.querySelectorAll<HTMLButtonElement>('[data-shop-view]').forEach(b=>b.setAttribute('aria-pressed',String(b===button)));
  }
  if(button.dataset.deliveryTab) {
    const root=button.closest('.ik-content')!;
    root.querySelectorAll<HTMLButtonElement>('[data-delivery-tab]').forEach(b=>{
      b.setAttribute('aria-selected',String(b===button));b.tabIndex=b===button?0:-1;
    });
    root.querySelectorAll<HTMLElement>('[data-delivery-panel]').forEach(panel=>panel.hidden=panel.dataset.deliveryPanel!==button.dataset.deliveryTab);
  }
});
document.addEventListener('keydown',event=>{
  const current=(event.target as HTMLElement).closest('[data-delivery-tab]');
  if(!current||!['ArrowLeft','ArrowRight','Home','End'].includes(event.key)) return;
  const buttons=Array.from(current.closest('[role=tablist]')!.querySelectorAll<HTMLButtonElement>('button'));
  const index=event.key==='Home'?0:event.key==='End'?buttons.length-1:(buttons.indexOf(current as HTMLButtonElement)+(event.key==='ArrowRight'?1:-1)+buttons.length)%buttons.length;
  event.preventDefault();buttons[index].click();buttons[index].focus({preventScroll:true});
});
