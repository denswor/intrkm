import {demoUrl,normalizeDemoLinks} from './demo-url';
const key='ik-design-demo-cart-v1';
const state=JSON.parse(document.getElementById('sale-state')!.textContent!);
let cart:Record<string,number>={};
try {
  const saved=JSON.parse(sessionStorage.getItem(key)||'{}');
  for(const [id,qty] of Object.entries(saved)) {
    if (/^\d{1,10}$/.test(id) && typeof qty==='number' && Number.isInteger(qty) && qty>0 && qty<=999 && Object.keys(cart).length<48)cart[id]=qty;
  }
  if(Object.keys(cart).length) {
    const response=await fetch(demoUrl('/design-demo/api/products.php?ids='+Object.keys(cart).join(',')),{redirect:'error'});
    if(!response.ok)throw new Error();
    const extra=await response.json();
    const node=document.getElementById('catalog-data')!;
    const products=JSON.parse(node.textContent!);
    const merged=new Map(products.map((p:any)=>[p.id,p]));
    for(const product of extra)merged.set(product.id,product);
    const allowed=new Set(extra.map((p:any)=>String(p.id)));
    cart=Object.fromEntries(Object.entries(cart).filter(([id])=>allowed.has(id)));
    node.textContent=JSON.stringify([...merged.values()]);
  }
} catch {cart={};}
state.cart=cart;
document.getElementById('sale-state')!.textContent=JSON.stringify(state);
normalizeDemoLinks();
new MutationObserver(normalizeDemoLinks).observe(document.body,{childList:true,subtree:true});
await import('./main');
normalizeDemoLinks();
// Keep unsupported navigation inside the demo: the server returns a clear 404.
// tel/mail links are deliberately disabled for a presentation.
document.addEventListener('click',event=>{
  const a=(event.target as Element).closest?.('a');
  if(a) a.setAttribute('href',demoUrl(a.getAttribute('href')||''));
  if(a && /^(tel:|mailto:)/i.test(a.getAttribute('href')||''))event.preventDefault();
},true);
export {};
