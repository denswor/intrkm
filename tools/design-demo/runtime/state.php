<?php
if (!defined('IK_DEMO_AUTHORIZED') || IK_DEMO_AUTHORIZED !== true) { http_response_code(404); exit; }
// Never read the current customer's profile, Bitrix basket or order history.
$state = ['version'=>0];
$profile = null;
$cart = [];
