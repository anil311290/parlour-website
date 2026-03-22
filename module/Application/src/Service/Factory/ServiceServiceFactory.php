<?php

declare(strict_types=1);

namespace Application\Service\Factory;

use Application\Repository\ServiceRepository;
use Application\Repository\CategoryRepository;
use Application\Service\ServiceService;
use Psr\Container\ContainerInterface;

class ServiceServiceFactory
{
    public function __invoke(ContainerInterface $container): ServiceService
    {
        return new ServiceService(
            $container->get(ServiceRepository::class),
            $container->get(CategoryRepository::class)
        );
    }
}
