<?php

declare(strict_types=1);

namespace Application\Controller\Factory;

use Application\Controller\IndexController;
use Application\Service\ServiceService;
use Application\Service\CategoryService;
use Application\Service\TestimonialService;
use Application\Service\GalleryService;
use Application\Service\SettingsService;
use Psr\Container\ContainerInterface;

class IndexControllerFactory
{
    public function __invoke(ContainerInterface $container): IndexController
    {
        return new IndexController(
            $container->get(ServiceService::class),
            $container->get(CategoryService::class),
            $container->get(TestimonialService::class),
            $container->get(GalleryService::class),
            $container->get(SettingsService::class)
        );
    }
}
