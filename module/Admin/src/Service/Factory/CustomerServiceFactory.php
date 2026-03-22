<?php

declare(strict_types=1);

namespace Admin\Service\Factory;

use Admin\Repository\CustomerRepository;
use Admin\Service\CustomerService;
use Psr\Container\ContainerInterface;

class CustomerServiceFactory
{
    public function __invoke(ContainerInterface $container): CustomerService
    {
        return new CustomerService(
            $container->get(CustomerRepository::class)
        );
    }
}
