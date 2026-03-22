<?php

declare(strict_types=1);

namespace Application\Service\Factory;

use Application\Repository\GalleryRepository;
use Application\Service\GalleryService;
use Psr\Container\ContainerInterface;

class GalleryServiceFactory
{
    public function __invoke(ContainerInterface $container): GalleryService
    {
        return new GalleryService(
            $container->get(GalleryRepository::class)
        );
    }
}
