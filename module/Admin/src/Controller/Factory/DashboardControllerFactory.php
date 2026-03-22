<?php

declare(strict_types=1);

namespace Admin\Controller\Factory;

use Admin\Controller\DashboardController;
use Application\Service\ServiceService;
use Application\Service\SettingsService;
use Admin\Service\CustomerService;
use Application\Service\ContactService;
use Auth\Service\AuthService;
use Psr\Container\ContainerInterface;
use Laminas\ServiceManager\Factory\FactoryInterface;

class DashboardControllerFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $container, $requestedName, ?array $options = null): DashboardController
    {
        return new DashboardController(
            $container->get(AuthService::class),
            $container->get(ServiceService::class),
            $container->get(CustomerService::class),
            $container->get(ContactService::class),
            $container->get(SettingsService::class)
        );
    }
}
