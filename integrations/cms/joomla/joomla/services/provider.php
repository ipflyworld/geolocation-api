<?php
// SPDX-License-Identifier: GPL-2.0-or-later
defined('_JEXEC') or die;

use IPFly\Plugin\System\Ipfly\Extension\CountryRules;
use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;

return new class implements ServiceProviderInterface {
    public function register(Container $container): void {
        $container->set(PluginInterface::class, static function (Container $container) {
            $plugin = new CountryRules(
                $container->get(DispatcherInterface::class),
                (array) PluginHelper::getPlugin('system', 'ipfly')
            );
            $plugin->setApplication(Factory::getApplication());
            return $plugin;
        });
    }
};
