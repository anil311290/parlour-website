<?php

declare(strict_types=1);

namespace Application\Service\Factory;

use Application\Repository\SettingsRepository;
use Application\Service\SettingsService;
use Psr\Container\ContainerInterface;

class SettingsServiceFactory
{
    public function __invoke(ContainerInterface $container): SettingsService
    {
        return new SettingsService(
            $container->get(SettingsRepository::class)
        );
    }
}
