<?php

declare(strict_types=1);

namespace Application\Repository\Factory;

use Application\Repository\CustomerRepository;
use Laminas\Db\Adapter\AdapterInterface;
use Psr\Container\ContainerInterface;

class CustomerRepositoryFactory
{
    public function __invoke(ContainerInterface $container): CustomerRepository
    {
        $adapter = $container->get(AdapterInterface::class);
        return new CustomerRepository($adapter);
    }
}
