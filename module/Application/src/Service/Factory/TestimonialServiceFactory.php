<?php

declare(strict_types=1);

namespace Application\Service\Factory;

use Application\Repository\TestimonialRepository;
use Application\Service\TestimonialService;
use Psr\Container\ContainerInterface;

class TestimonialServiceFactory
{
    public function __invoke(ContainerInterface $container): TestimonialService
    {
        return new TestimonialService(
            $container->get(TestimonialRepository::class)
        );
    }
}
