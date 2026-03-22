<?php

declare(strict_types=1);

namespace Application\Repository\Factory;

use Application\Repository\GalleryRepository;
use Laminas\Db\Adapter\AdapterInterface;
use Psr\Container\ContainerInterface;

class GalleryRepositoryFactory
{
    public function __invoke(ContainerInterface $container): GalleryRepository
    {
        return new GalleryRepository($container->get(AdapterInterface::class));
    }
}
