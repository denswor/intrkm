<?php
// The only public PHP entry point. No writable preview handlers are included.
header('Cache-Control: private, no-store, max-age=0');
header('X-Robots-Tag: noindex, nofollow, noarchive');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self' data:; connect-src 'self'; form-action 'self'; frame-ancestors 'self'; base-uri 'none'");
if (!in_array($_SERVER['REQUEST_METHOD'] ?? '', ['GET','HEAD'], true)) {
    header('Allow: GET, HEAD'); http_response_code(405); exit;
}
define('IK_DEMO_ENTRY', true);
$config = require __DIR__.'/config.php';
$host = strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? '')[0]);
if (!in_array($host, $config['hosts'], true)) { http_response_code(404); exit; }
$path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
if (!in_array($path, ['/design-demo/', '/design-demo/index.php'], true)) { http_response_code(404); exit; }
$route = $_GET['route'] ?? '/';
$asset = $_GET['asset'] ?? null;
if (!is_string($route) || !preg_match('~^/(?!/)[^?#\\\\\x00]*$~D', $route)
    || preg_match('~(?:^|/)\.{1,2}(?:/|$)~', rawurldecode($route))
    || ($asset !== null && (!is_string($asset) || !preg_match('/^[a-zA-Z0-9_.-]+$/D', $asset)))
    || ($asset !== null && isset($_GET['route']))) {
    http_response_code(400); exit;
}
unset($_GET['route'], $_GET['asset']);
// Only the copied projection sees virtual URLs. The browser always uses index.php.
$_SERVER['REQUEST_URI'] = '/design-demo'.$route.($_GET ? '?'.http_build_query($_GET) : '');
require __DIR__.'/urls.php';
define('SITE_ID', 'lm');
define('NO_KEEP_STATISTIC', true);
define('NO_AGENT_CHECK', true);
define('DisableEventsCheck', true);
define('PUBLIC_AJAX_MODE', true);
require $_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/prolog_before.php';
$APPLICATION->RestartBuffer();
require __DIR__.'/access.php';
if (!ikDemoAllowed($USER, $config['users'])) {
    http_response_code(404); echo 'Страница недоступна'; exit;
}
define('IK_DEMO_AUTHORIZED', true);
// Assets are private too; never serve arbitrary files, PHP or archive contents.
if ($asset !== null) {
    $types = ['js'=>'text/javascript; charset=utf-8','css'=>'text/css; charset=utf-8',
        'svg'=>'image/svg+xml','png'=>'image/png','jpg'=>'image/jpeg','jpeg'=>'image/jpeg',
        'webp'=>'image/webp','woff'=>'font/woff','woff2'=>'font/woff2'];
    $extension = strtolower(pathinfo($asset, PATHINFO_EXTENSION));
    $file = __DIR__.'/assets/'.$asset.'.php';
    if (!isset($types[$extension]) || !is_file($file)) { http_response_code(404); exit; }
    header('Content-Type: '.$types[$extension]);
    if ($_SERVER['REQUEST_METHOD'] !== 'HEAD') echo require $file;
    exit;
}
$json = in_array($route, ['/api/products.php', '/api/suggest.php'], true);
if ($json) header('Content-Type: application/json; charset=utf-8');
else header('Content-Type: text/html; charset=utf-8');
$db = \Bitrix\Main\Application::getConnection();
$level = ob_get_level();
ob_start();
try {
    // Business reads run in a read-only transaction. Session housekeeping is Bitrix-owned.
    $db->queryExecute('SET TRANSACTION READ ONLY');
    $db->startTransaction();
    require_once __DIR__.'/local/templates/interkom/catalog.php';
    if ($route === '/api/products.php') {
        $ids = $_GET['ids'] ?? '';
        if (!is_string($ids) || !preg_match('/^\d{1,10}(?:,\d{1,10}){0,47}$/D', $ids)) {
            http_response_code(400); echo '{"error":"ids"}';
        } else {
            $ikIds = array_values(array_unique(array_filter(array_map('intval', explode(',', $ids)))));
            $ikIds = \Interkom\allowedCart($ikIds);
            $products = require __DIR__.'/local/templates/ik_preview/products.php';
            $tree = \Interkom\tree();
            $links = \Interkom\productLinks($ikIds, $tree);
            foreach ($products as &$product) $product['url'] = $links[$product['id']] ?? '/design-demo/catalog/';
            unset($product);
            echo json_encode($products, JSON_HEX_TAG|JSON_INVALID_UTF8_SUBSTITUTE);
        }
    } elseif ($route === '/api/suggest.php') {
        require __DIR__.'/suggest-body.php';
    } else {
        define('IK_STOREFRONT', true);
        $contentRoutes = ['/shops/'=>'shops','/info/usloviya-dostavki.php'=>'delivery',
            '/info/sposoby-oplaty.php'=>'delivery','/info/oplata-na-saite.php'=>'delivery',
            '/catalog/rasprodazha/'=>'sale','/catalog/utsenennye-tovary/'=>'clearance',
            '/info/news/'=>'news','/info/actions/'=>'actions'];
        $content = $contentRoutes[$route] ?? null;
        foreach (['news','actions'] as $page) {
            if (str_starts_with($route, '/info/'.$page.'/')) $content = $page;
        }
        if ($content) { define('IK_CONTENT', true); define('IK_CONTENT_PAGE', $content); }
        elseif ($route === '/search/') define('IK_SEARCH', true);
        elseif (str_starts_with($route, '/catalog/')) define('IK_CATALOG', true);
        elseif (!in_array($route, ['/', '/index.php'], true)) {
            http_response_code(404);
            echo '<!doctype html><meta charset="utf-8"><h1>Страница не входит в демонстрацию</h1><a href="/design-demo/">На главную</a>';
        }
        if (http_response_code() !== 404) {
            require __DIR__.'/local/templates/interkom/header.php';
            require __DIR__.'/local/templates/ik_preview/footer.php';
        }
    }
    $db->rollbackTransaction();
    $body = ob_get_clean();
    if ($_SERVER['REQUEST_METHOD'] !== 'HEAD') {
        echo $json ? json_encode(ikDemoData(json_decode($body, true), $route), JSON_HEX_TAG|JSON_INVALID_UTF8_SUBSTITUTE) : ikDemoHtml($body, $route);
    }
} catch (\Throwable $error) {
    try { $db->rollbackTransaction(); } catch (\Throwable $ignored) {}
    while (ob_get_level() > $level) ob_end_clean();
    http_response_code(503);
    echo $json ? '{"error":"unavailable"}' : '<!doctype html><meta charset="utf-8"><h1>Демонстрация временно недоступна</h1><p>Проверьте совместимость окружения. Данные не отправлены.</p>';
}
exit;
