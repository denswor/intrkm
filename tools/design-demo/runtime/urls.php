<?php
if (!defined('IK_DEMO_ENTRY')) { http_response_code(404); exit; }
function ikDemoUrl(string $url, string $current = '/'): string {
    if (str_starts_with($url, '/design-demo/index.php')) return $url;
    $assetPrefix='/design-demo/local/templates/ik_preview/dist/';
    if(str_starts_with($url,$assetPrefix))return '/design-demo/index.php?asset='.rawurlencode(substr(parse_url($url, PHP_URL_PATH),strlen($assetPrefix)));
    if (str_starts_with($url, '?')) $url = '/design-demo'.$current.$url;
    if (!str_starts_with($url, '/design-demo/')) return $url;
    $parts = parse_url($url);
    $route = substr($parts['path'], strlen('/design-demo'));
    return '/design-demo/index.php?route='.rawurlencode($route)
        .(!empty($parts['query']) ? '&'.$parts['query'] : '')
        .(isset($parts['fragment']) ? '#'.$parts['fragment'] : '');
}
function ikDemoData($data, string $current) {
    if (is_string($data)) return ikDemoUrl($data, $current);
    if (is_array($data)) foreach ($data as &$value) $value = ikDemoData($value, $current);
    return $data;
}
function ikDemoHtml(string $html, string $route): string {
    $html = preg_replace_callback('~(<script\b[^>]*type="application/json"[^>]*>)(.*?)(</script>)~s', static function ($m) use ($route) {
        return $m[1].json_encode(ikDemoData(json_decode($m[2], true), $route), JSON_HEX_TAG|JSON_HEX_AMP|JSON_INVALID_UTF8_SUBSTITUTE).$m[3];
    }, $html);
    $html = preg_replace_callback('~\b(href|action|src)="([^"]*)"~', static function ($m) use ($route) {
        $url = html_entity_decode($m[2], ENT_QUOTES, 'UTF-8');
        return $m[1].'="'.htmlspecialchars(ikDemoUrl($url, $route), ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8').'"';
    }, $html);
    return preg_replace_callback('~<form\b[^>]*>~', static function ($m) use ($route) {
        if (preg_match('~method="(?:post|dialog)"~i', $m[0])) return $m[0];
        $target = $route;
        if (preg_match('~action="([^"]*)"~', $m[0], $action)) {
            parse_str(parse_url(html_entity_decode($action[1], ENT_QUOTES, 'UTF-8'), PHP_URL_QUERY) ?? '', $args);
            $target = $args['route'] ?? $route;
        }
        return $m[0].'<input type="hidden" name="route" value="'.htmlspecialchars($target, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8').'">';
    }, $html);
}
