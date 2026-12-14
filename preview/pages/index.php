<?php
// Review surfaces share the new storefront shell, but do not replace published routes.
if ((getenv('DDEV_SITENAME') !== 'interkom' && getenv('DDEV_PROJECT') !== 'interkom')
    || strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? '')[0]) !== 'new.interkom.ddev.site') {
    http_response_code(404); exit;
}
define('IK_STOREFRONT', true);
define('IK_CONTENT', true);
define('IK_CONTENT_REVIEW', true);
require $_SERVER['DOCUMENT_ROOT'].'/local/templates/interkom/start.php';
