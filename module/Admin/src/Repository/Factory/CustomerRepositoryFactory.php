<?php

declare(strict_types=1);

namespace Admin\Repository\Factory;

use Admin\Repository\CustomerRepository;
use Laminas\Db\Adapter\AdapterInterface;
use Psr\Container\ContainerInterface;

class CustomerRepositoryFactory
{
    public function __invoke(ContainerInterface $container): CustomerRepository
    {
        return new CustomerRepository($container->get(AdapterInterface::class));
    }
}
