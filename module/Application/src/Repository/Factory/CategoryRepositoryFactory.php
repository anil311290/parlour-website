<?php

declare(strict_types=1);

namespace Application\Repository\Factory;

use Application\Repository\CategoryRepository;
use Laminas\Db\Adapter\AdapterInterface;
use Psr\Container\ContainerInterface;

class CategoryRepositoryFactory
{
    public function __invoke(ContainerInterface $container): CategoryRepository
    {
        return new CategoryRepository($container->get(AdapterInterface::class));
    }
}
