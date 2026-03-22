<?php

declare(strict_types=1);

namespace Admin\Controller\Factory;

use Admin\Controller\TestimonialController;
use Application\Service\TestimonialService;
use Auth\Service\AuthService;
use Psr\Container\ContainerInterface;
use Laminas\ServiceManager\Factory\FactoryInterface;

class TestimonialControllerFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $container, $requestedName, ?array $options = null): TestimonialController
    {
        return new TestimonialController(
            $container->get(AuthService::class),
            $container->get(TestimonialService::class)
        );
    }
}
