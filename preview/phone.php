<?php
function ikPhone(string $raw): string {
    $digits = preg_replace('/[\s().–—-]/u','',$raw);
    if (!preg_match('/^(?:\+7|7|8)?([0-9]{10})$/D',$digits,$matches)) return '';
    return '+7'.$matches[1];
}
