<?php

declare(strict_types=1);

namespace Admin\Controller\Factory;

use Admin\Controller\ServiceController;
use Application\Service\ServiceService;
use Application\Service\CategoryService;
use Auth\Service\AuthService;
use Psr\Container\ContainerInterface;
use Laminas\ServiceManager\Factory\FactoryInterface;

class ServiceControllerFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $container, $requestedName, ?array $options = null): ServiceController
    {
        return new ServiceController(
            $container->get(AuthService::class),
            $container->get(ServiceService::class),
            $container->get(CategoryService::class)
        );
    }
}
