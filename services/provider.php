<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  Schemaorg.Videoobject
 *
 * @copyright   Copyright (C) 2026 AlterJoomla. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use AlterJoomla\Plugin\Schemaorg\Videoobject\Extension\Videoobject;
use Joomla\CMS\Extension\PluginInterface;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\DI\Container;
use Joomla\DI\ServiceProviderInterface;
use Joomla\Event\DispatcherInterface;

return new class () implements ServiceProviderInterface {
    public function register(Container $container): void
    {
        $container->set(
            PluginInterface::class,
            function (Container $container) {
                $plugin = new Videoobject(
                    $container->get(DispatcherInterface::class),
                    (array) PluginHelper::getPlugin('schemaorg', 'videoobject')
                );
                $plugin->setApplication(Factory::getApplication());

                return $plugin;
            }
        );
    }
};
