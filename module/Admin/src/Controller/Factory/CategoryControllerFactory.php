<?php

declare(strict_types=1);

namespace Admin\Controller\Factory;

use Admin\Controller\CategoryController;
use Application\Service\CategoryService;
use Auth\Service\AuthService;
use Psr\Container\ContainerInterface;
use Laminas\ServiceManager\Factory\FactoryInterface;

class CategoryControllerFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $container, $requestedName, ?array $options = null): CategoryController
    {
        return new CategoryController(
            $container->get(AuthService::class),
            $container->get(CategoryService::class)
        );
    }
}
