<?php
if (!defined('WHMCS')) exit;
add_hook('ClientAreaPage',1,static function ($vars) {
    if (defined('ADMINAREA') && ADMINAREA) return;
    $page = basename((string)($vars['filename'] ?? $_SERVER['SCRIPT_NAME'] ?? ''),'.php');
    if (!in_array($page,['clientarea','supporttickets','viewticket','submitticket','knowledgebase','announcements','downloads'],true)) return;
    $store = require __DIR__.'/../ipfly/whmcs.php';
    if ($store->blocked()) $store->reject();
});
