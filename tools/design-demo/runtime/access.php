<?php
if (!defined('IK_DEMO_ENTRY')) { http_response_code(404); exit; }
/** No login, registration or permission changes: use an existing Bitrix session. */
function ikDemoAllowed($user, array $allowedUsers): bool {
    return is_object($user) && $user->IsAuthorized()
        && ($user->IsAdmin() || in_array((int)$user->GetID(), $allowedUsers, true));
}
