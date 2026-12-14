<?php
if (!defined('IK_DEMO_ENTRY')) { http_response_code(404); exit; }
// Administrators only by default. Add existing user IDs here deliberately, before packaging.
return [
    'hosts' => ['interkom.luxardev.ru', 'interkom.ddev.site', 'new.interkom.ddev.site'],
    'users' => [],
];
