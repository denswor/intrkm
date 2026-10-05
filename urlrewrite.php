<?php
$arUrlRewrite=array (
  0 => 
  array (
    'CONDITION' => '#^/tecdoc-part-detail/([^\\/]+?)/([^\\/]+?)/#',
    'RULE' => 'ARTICLE_ID=$1&ARTICLE_LINK_ID=$2',
    'ID' => '',
    'PATH' => '/tecdoc/detail/index.php',
    'SORT' => 100,
  ),
  1 => 
  array (
    'CONDITION' => '#^/online/([\\.\\-0-9a-zA-Z]+)(/?)([^/]*)#',
    'RULE' => 'alias=$1',
    'ID' => '',
    'PATH' => '/desktop_app/router.php',
    'SORT' => 100,
  ),
  39 => 
  array (
    'CONDITION' => '#^/video/([\\.\\-0-9a-zA-Z]+)(/?)([^/]*)#',
    'RULE' => 'alias=$1&videoconf',
    'ID' => 'bitrix:im.router',
    'PATH' => '/desktop_app/router.php',
    'SORT' => 100,
  ),
  61 => 
  array (
    'CONDITION' => '#^/catalog/utsenennye-tovary/#',
    'RULE' => '',
    'ID' => 'bitrix:catalog',
    'PATH' => '/catalog/utsenennye-tovary/index.php',
    'SORT' => 100,
  ),
  42 => 
  array (
    'CONDITION' => '#^/dakar/catalog/furniture/#',
    'RULE' => '',
    'ID' => 'bitrix:catalog',
    'PATH' => '/dakar/catalog/furniture/index.php',
    'SORT' => 100,
  ),
  44 => 
  array (
    'CONDITION' => '#^/dakar/catalog/products/#',
    'RULE' => NULL,
    'ID' => 'bitrix:catalog',
    'PATH' => '/dakar/catalog/products/index.php',
    'SORT' => 100,
  ),
  2 => 
  array (
    'CONDITION' => '#^/service_center/services#',
    'RULE' => '',
    'ID' => 'bitrix:news',
    'PATH' => '/service_center/services/index.php',
    'SORT' => 100,
  ),
  3 => 
  array (
    'CONDITION' => '#^/service_center/centers/#',
    'RULE' => '',
    'ID' => 'bitrix:news',
    'PATH' => '/service_center/centers/index.php',
    'SORT' => 100,
  ),
  43 => 
  array (
    'CONDITION' => '#^/dakar/personal/order/#',
    'RULE' => '',
    'ID' => 'bitrix:sale.personal.order',
    'PATH' => '/dakar/personal/order/index.php',
    'SORT' => 100,
  ),
  38 => 
  array (
    'CONDITION' => '#^/catalog/rasprodazha/#',
    'RULE' => '',
    'ID' => 'bitrix:catalog',
    'PATH' => '/catalog/rasprodazha/index.php',
    'SORT' => 100,
  ),
  4 => 
  array (
    'CONDITION' => '#^/info/obzory-tovarov/#',
    'RULE' => '',
    'ID' => 'bitrix:news',
    'PATH' => '/info/obzory-tovarov/index.php',
    'SORT' => 100,
  ),
  7 => 
  array (
    'CONDITION' => '#^/wholesale/offices/#',
    'RULE' => '',
    'ID' => 'bitrix:news',
    'PATH' => '/wholesale/offices/index.php',
    'SORT' => 100,
  ),
  6 => 
  array (
    'CONDITION' => '#^/online/(/?)([^/]*)#',
    'RULE' => '',
    'ID' => '',
    'PATH' => '/desktop_app/router.php',
    'SORT' => 100,
  ),
  8 => 
  array (
    'CONDITION' => '#^/catalog/furniture/#',
    'RULE' => '',
    'ID' => 'bitrix:catalog',
    'PATH' => '/catalog/furniture/index.php',
    'SORT' => 100,
  ),
  10 => 
  array (
    'CONDITION' => '#^/info/actions_opt/#',
    'RULE' => '',
    'ID' => 'bitrix:news',
    'PATH' => '/info/actions_opt/index.php',
    'SORT' => 100,
  ),
  11 => 
  array (
    'CONDITION' => '#^/stssync/calendar/#',
    'RULE' => '',
    'ID' => 'bitrix:stssync.server',
    'PATH' => '/bitrix/services/stssync/calendar/index.php',
    'SORT' => 100,
  ),
  49 => 
  array (
    'CONDITION' => '#^/personal/order/#',
    'RULE' => '',
    'ID' => 'bitrix:sale.personal.order',
    'PATH' => '/personal/order/index.php',
    'SORT' => 100,
  ),
  54 => 
  array (
    'CONDITION' => '#^/info/questions/#',
    'RULE' => '',
    'ID' => 'bitrix:news',
    'PATH' => '/info/questions/index.php',
    'SORT' => 100,
  ),
  62 => 
  array (
    'CONDITION' => '#^/info/vacancies/#',
    'RULE' => '',
    'ID' => 'bitrix:news',
    'PATH' => '/info/vacancies/index.php',
    'SORT' => 100,
  ),
  16 => 
  array (
    'CONDITION' => '#^/info/news_opt/#',
    'RULE' => '',
    'ID' => 'bitrix:news',
    'PATH' => '/info/news_opt/index.php?city=all',
    'SORT' => 100,
  ),
  59 => 
  array (
    'CONDITION' => '#^/info/articles/#',
    'RULE' => '',
    'ID' => 'bitrix:news',
    'PATH' => '/info/articles/index.php',
    'SORT' => 100,
  ),
  51 => 
  array (
    'CONDITION' => '#^/info/actions/#',
    'RULE' => '',
    'ID' => 'bitrix:news',
    'PATH' => '/info/actions/index.php',
    'SORT' => 100,
  ),
  52 => 
  array (
    'CONDITION' => '#^/info/videos/#',
    'RULE' => '',
    'ID' => 'bitrix:news',
    'PATH' => '/info/videos/index.php',
    'SORT' => 100,
  ),
  41 => 
  array (
    'CONDITION' => '#^/dakar/news/#',
    'RULE' => '',
    'ID' => 'bitrix:news',
    'PATH' => '/dakar/news/index.php',
    'SORT' => 100,
  ),
  56 => 
  array (
    'CONDITION' => '#^/info/brand/#',
    'RULE' => '',
    'ID' => 'bitrix:news',
    'PATH' => '/info/brand/index.php',
    'SORT' => 100,
  ),
  57 => 
  array (
    'CONDITION' => '#^/info/news/#',
    'RULE' => '',
    'ID' => 'bitrix:news',
    'PATH' => '/info/news/index.php',
    'SORT' => 100,
  ),
  63 => 
  array (
    'CONDITION' => '#^/catalog/#',
    'RULE' => '',
    'ID' => 'bitrix:catalog',
    'PATH' => '/catalog/index.php',
    'SORT' => 100,
  ),
  24 => 
  array (
    'CONDITION' => '#^/tecdoc/#',
    'RULE' => '',
    'ID' => 'linemedia.autotecdoc:tecdoc.catalog2',
    'PATH' => '/tecdoc/index.php',
    'SORT' => 100,
  ),
  53 => 
  array (
    'CONDITION' => '#^/shops/#',
    'RULE' => '',
    'ID' => 'bitrix:news',
    'PATH' => '/shops/index.php',
    'SORT' => 100,
  ),
  60 => 
  array (
    'CONDITION' => '#^/promo/#',
    'RULE' => '',
    'ID' => 'bitrix:news',
    'PATH' => '/promo/index.php',
    'SORT' => 100,
  ),
  26 => 
  array (
    'CONDITION' => '#^/rest/#',
    'RULE' => '',
    'ID' => '',
    'PATH' => '/bitrix/services/rest/index.php',
    'SORT' => 100,
  ),
  27 => 
  array (
    'CONDITION' => '#^/ajax/#',
    'RULE' => '',
    'ID' => 'linemedia.autotecdoc:tecdoc.catalog2',
    'PATH' => '/ajax/getparts2.php',
    'SORT' => 100,
  ),
  28 => 
  array (
    'CONDITION' => '#^/rozn/#',
    'RULE' => '',
    'ID' => '',
    'PATH' => '/index.php',
    'SORT' => 100,
  ),
  29 => 
  array (
    'CONDITION' => '#^/news/#',
    'RULE' => '',
    'ID' => 'bitrix:news',
    'PATH' => '/news/index.php',
    'SORT' => 100,
  ),
);
