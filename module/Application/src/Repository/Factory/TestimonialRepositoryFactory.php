<?php

declare(strict_types=1);

namespace Application\Repository\Factory;

use Application\Repository\TestimonialRepository;
use Laminas\Db\Adapter\AdapterInterface;
use Psr\Container\ContainerInterface;

class TestimonialRepositoryFactory
{
    public function __invoke(ContainerInterface $container): TestimonialRepository
    {
        return new TestimonialRepository($container->get(AdapterInterface::class));
    }
}
