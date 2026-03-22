<?php

declare(strict_types=1);

namespace Application\Service\Factory;

use Application\Repository\CategoryRepository;
use Application\Service\CategoryService;
use Psr\Container\ContainerInterface;

class CategoryServiceFactory
{
    public function __invoke(ContainerInterface $container): CategoryService
    {
        return new CategoryService(
            $container->get(CategoryRepository::class)
        );
    }
}
