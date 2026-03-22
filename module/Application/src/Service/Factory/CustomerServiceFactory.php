<?php

declare(strict_types=1);

namespace Application\Service\Factory;

use Application\Repository\CustomerRepository;
use Application\Service\CustomerService;
use Psr\Container\ContainerInterface;

class CustomerServiceFactory
{
    public function __invoke(ContainerInterface $container): CustomerService
    {
        $repository = $container->get(CustomerRepository::class);
        return new CustomerService($repository);
    }
}
