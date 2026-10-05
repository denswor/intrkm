<?php

$arResult["CAPTCHA_CODE"] = htmlspecialchars($APPLICATION->CaptchaGetCode());

$this->IncludeComponentTemplate();