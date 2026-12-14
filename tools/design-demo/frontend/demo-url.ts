export function demoUrl(value:string):string {
  const current=new URL(location.href);
  if(value==='#home')value='/design-demo/';
  if(value==='#catalog/all')value='/design-demo/catalog/';
  if(value==='#catalog')value='/design-demo/catalog/maslo_i_tekhnicheskie_zhidkosti/maslo_motornoe_1/';
  if(value.startsWith('#'))return value;
  if(value.startsWith('?'))value='/design-demo'+(current.searchParams.get('route')||'/')+value;
  const url=new URL(value,location.origin);
  if(url.origin!==location.origin || !url.pathname.startsWith('/design-demo/') || url.pathname==='/design-demo/index.php')return value;
  const target=new URL('/design-demo/index.php',location.origin);
  target.searchParams.set('route',url.pathname.slice('/design-demo'.length));
  url.searchParams.forEach((v,k)=>target.searchParams.append(k,v));
  target.hash=url.hash;
  return target.pathname+target.search+target.hash;
}
export function normalizeDemoLinks() {
  document.querySelectorAll<HTMLAnchorElement>('a[href]').forEach(a=>{
    const old=a.getAttribute('href')!;const next=demoUrl(old);
    if(next!==old)a.setAttribute('href',next);
  });
  document.querySelectorAll<HTMLFormElement>('form').forEach(form=>{
    if(['post','dialog'].includes(form.method.toLowerCase()))return;
    const action=demoUrl(form.getAttribute('action')||location.href);
    const url=new URL(action,location.origin);
    if(url.pathname!=='/design-demo/index.php')return;
    form.action='/design-demo/index.php';
    let input=form.querySelector<HTMLInputElement>('input[name=route]');
    if(!input){input=document.createElement('input');input.type='hidden';input.name='route';form.append(input);}
    input.value=url.searchParams.get('route')||'/';
  });
}
