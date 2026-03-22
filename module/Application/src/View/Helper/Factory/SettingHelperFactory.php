<?php

declare(strict_types=1);

namespace Application\View\Helper\Factory;

use Application\Service\SettingsService;
use Application\View\Helper\SettingHelper;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class SettingHelperFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $container, $requestedName, ?array $options = null): SettingHelper
    {
        $settingsService = $container->get(SettingsService::class);
        return new SettingHelper($settingsService);
    }
}
