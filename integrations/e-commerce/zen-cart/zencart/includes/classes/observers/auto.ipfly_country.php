<?php
if (!defined('IS_ADMIN_FLAG') || IS_ADMIN_FLAG) return;
class zcObserverIpflyCountry extends base
{
    public function __construct()
    {
        $page = $_GET['main_page'] ?? 'index';
        if (!in_array($page,['index','product_info','product_music_info','document_product_info','products_all','products_new','specials','search_result','advanced_search_result'],true)) return;
        $store = require __DIR__.'/ipfly_store.php';
        if ($store->blocked()) $store->reject();
    }
}
