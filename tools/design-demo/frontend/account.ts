import type {Item} from './store';
import type icons from './icons.json';
import './account.scss';
export function account(main:HTMLElement,_products:Record<number,Item>,_icon:(key:keyof typeof icons)=>string,_edit:boolean) {
  main.innerHTML='<div class="account"><h1>Личный кабинет</h1><p>История заказов и изменение данных пользователей отключены в демонстрации.</p><a class="primary" href="/design-demo/catalog/">В каталог</a></div>';
}
