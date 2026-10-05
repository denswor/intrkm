<? if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
?>
<div class="registratsiya">
    <h1>Регистрация</h1>

    <?if(count($arResult['ERROR']) > 0):?>
    <div class="alert alert-danger"><?=implode('<br>', $arResult['ERROR'])?></div>
    <?endif?>

    <?if(!$USER->IsAuthorized()):?>

        <p>Вы уже зарегистрированы на сайте.</p>
        <p>Изменить личные данные Вы можете в <a href="/personal/profile/">личном кабинете</a>.</p>

    <?else:?>
        <p>Выберите тип регистрации:</p>

        <form method="post">
            <input type="hidden" name="action" value="do">
            <div class="registratsiya__types">
                <div class="registratsiya__types_item">
                    <label>
                        <span class="registratsiya__types_item_title">
                            <input type="radio" name="type" value="ur" required> Юридическое лицо
                        </span>
                        <span class="registratsiya__types_item_description">
                            - если Вы являетесь представителем юридического лица (ООО, ЗАО, ИП и т.д).
                            Оплата счетов будет совершаться только со счета организации.
                            Отношения между Вами и магазином буду регламентироваться договором.
                            Формироватние заказа и доставку товара будут осуществлять сотрудники интернет-магазина.
                        </span>
                    </label>
                </div>

                <div class="registratsiya__types_item">
                    <label>
                        <span class="registratsiya__types_item_title">
                            <input type="radio" name="type" value="fiz" required> Физическое лицо
                        </span>
                        <span class="registratsiya__types_item_description">
                            - если Вы планируете оплачивать заказы как физ.лицо - при получении товара.
                            Для совершения покупок достаточно пройти регистрацию на сайте.
                            Отношения между Вами и магазином будут регламентироваться законом "О защите прав потребителей".
                        </span>
                    </label>
                </div>
            </div>

            <div class="registratsiya__button">
                <input type="submit" class="btn" value="Продолжить">
            </div>
        </form>

    <?endif?>

</div>