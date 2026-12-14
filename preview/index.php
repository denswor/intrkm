<?php
if (getenv('DDEV_SITENAME') !== 'interkom' && getenv('DDEV_PROJECT') !== 'interkom') {
    http_response_code(404);
    exit;
}
define('SITE_TEMPLATE_ID', 'ik_preview');
define('NO_KEEP_STATISTIC', true);
define('NO_AGENT_CHECK', true);
define('DisableEventsCheck', true);
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php';
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php';
