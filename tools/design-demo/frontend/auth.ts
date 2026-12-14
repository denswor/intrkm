// No customer identity, authentication endpoint, CAPTCHA or profile writes in this build.
export const profile: {first:string;last:string;buyer:string;phone:string;email:string} | null = null;
export const newPasswordFields = "";
export async function request(_action:string, _data?:FormData):Promise<any> {
  return {error:"Личный кабинет и изменение данных отключены в демонстрации.",orders:[]};
}
export function openAuth(_cross:string) {
  const box=document.createElement('dialog');
  box.className='auth';
  box.innerHTML='<h2>Демонстрация оформления</h2><p>Вход, регистрация и изменение профиля здесь отключены.</p><form method="dialog"><button class="primary">Закрыть</button></form>';
  document.body.append(box);box.onclose=()=>box.remove();box.showModal();
}
