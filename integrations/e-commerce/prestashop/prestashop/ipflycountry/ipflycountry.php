<?php
if (!defined('_PS_VERSION_')) exit;
class Ipflycountry extends Module
{
    public function __construct()
    {
        $this->name = 'ipflycountry';
        $this->tab = 'front_office_features';
        $this->version = '1.0.0';
        $this->author = 'IPFly';
        $this->need_instance = 0;
        parent::__construct();
        $this->displayName = 'IPFly Country Blocker';
        $this->description = 'Apply country rules to storefront catalog pages.';
    }

    public function install()
    {
        return parent::install() && $this->registerHook('actionFrontControllerInitAfter');
    }

    public function hookActionFrontControllerInitAfter($params)
    {
        $controller = $params['controller'] ?? $this->context->controller;
        if (!in_array($controller->php_self ?? '', ['index','product','category','manufacturer','supplier','search','prices-drop','new-products','best-sales'],true)) return;
        $store = require __DIR__.'/store.php';
        if ($store->blocked()) $store->reject();
    }
}
