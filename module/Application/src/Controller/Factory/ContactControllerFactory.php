<?php

declare(strict_types=1);

namespace Application\Controller\Factory;

use Application\Controller\ContactController;
use Application\Service\ContactService;
use Application\Service\SettingsService;
use Psr\Container\ContainerInterface;

class ContactControllerFactory
{
    public function __invoke(ContainerInterface $container): ContactController
    {
        return new ContactController(
            $container->get(ContactService::class),
            $container->get(SettingsService::class)
        );
    }
}
