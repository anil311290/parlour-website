<?php

declare(strict_types=1);

namespace Admin\Controller\Factory;

use Admin\Controller\SettingsController;
use Application\Service\SettingsService;
use Auth\Service\AuthService;
use Psr\Container\ContainerInterface;
use Laminas\ServiceManager\Factory\FactoryInterface;

class SettingsControllerFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $container, $requestedName, ?array $options = null): SettingsController
    {
        return new SettingsController(
            $container->get(AuthService::class),
            $container->get(SettingsService::class)
        );
    }
}
