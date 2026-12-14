<?php
define('IK_DEMO_ENTRY', true);
require __DIR__.'/../runtime/access.php';
final class DemoUser {
    public function __construct(private bool $authorized, private bool $admin, private int $id) {}
    public function IsAuthorized(): bool { return $this->authorized; }
    public function IsAdmin(): bool { return $this->admin; }
    public function GetID(): int { return $this->id; }
}
$cases = [
    ['anonymous',new DemoUser(false,false,0),[],false],
    ['forged admin flag without session',new DemoUser(false,true,1),[],false],
    ['ordinary customer',new DemoUser(true,false,7),[],false],
    ['administrator',new DemoUser(true,true,1),[],true],
    ['explicit reviewer',new DemoUser(true,false,7),[7],true],
    ['another customer',new DemoUser(true,false,8),[7],false],
    ['misconfigured string ID fails closed',new DemoUser(true,false,7),['7'],false],
];
foreach ($cases as [$name,$user,$ids,$expected]) {
    if (ikDemoAllowed($user,$ids) !== $expected) throw new RuntimeException($name);
}
echo "Access boundary: 7 cases passed\n";
