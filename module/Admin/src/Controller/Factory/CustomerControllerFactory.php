<?php

declare(strict_types=1);

namespace Admin\Controller\Factory;

use Admin\Controller\CustomerController;
use Admin\Service\CustomerService;
use Auth\Service\AuthService;
use Psr\Container\ContainerInterface;
use Laminas\ServiceManager\Factory\FactoryInterface;

class CustomerControllerFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $container, $requestedName, ?array $options = null): CustomerController
    {
        return new CustomerController(
            $container->get(AuthService::class),
            $container->get(CustomerService::class)
        );
    }
}
