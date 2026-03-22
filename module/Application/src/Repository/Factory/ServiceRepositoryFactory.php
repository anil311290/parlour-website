<?php

declare(strict_types=1);

namespace Application\Repository\Factory;

use Application\Repository\ServiceRepository;
use Laminas\Db\Adapter\AdapterInterface;
use Psr\Container\ContainerInterface;

class ServiceRepositoryFactory
{
    public function __invoke(ContainerInterface $container): ServiceRepository
    {
        return new ServiceRepository($container->get(AdapterInterface::class));
    }
}
