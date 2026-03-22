<?php

declare(strict_types=1);

namespace Application\Controller\Factory;

use Application\Controller\ServiceController;
use Application\Service\ServiceService;
use Application\Service\CategoryService;
use Application\Service\SettingsService;
use Psr\Container\ContainerInterface;

class ServiceControllerFactory
{
    public function __invoke(ContainerInterface $container): ServiceController
    {
        return new ServiceController(
            $container->get(ServiceService::class),
            $container->get(CategoryService::class),
            $container->get(SettingsService::class)
        );
    }
}
