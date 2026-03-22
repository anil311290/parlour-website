<?php

declare(strict_types=1);

namespace Admin\Controller\Factory;

use Admin\Controller\GalleryController;
use Application\Service\GalleryService;
use Auth\Service\AuthService;
use Psr\Container\ContainerInterface;
use Laminas\ServiceManager\Factory\FactoryInterface;

class GalleryControllerFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $container, $requestedName, ?array $options = null): GalleryController
    {
        return new GalleryController(
            $container->get(AuthService::class),
            $container->get(GalleryService::class)
        );
    }
}
