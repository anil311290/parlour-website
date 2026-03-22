<?php

declare(strict_types=1);

namespace Application\Repository\Factory;

use Application\Repository\SettingsRepository;
use Laminas\Db\Adapter\AdapterInterface;
use Psr\Container\ContainerInterface;

class SettingsRepositoryFactory
{
    public function __invoke(ContainerInterface $container): SettingsRepository
    {
        return new SettingsRepository($container->get(AdapterInterface::class));
    }
}
