<?php

declare(strict_types=1);

namespace Admin\Controller\Factory;

use Admin\Controller\MessageController;
use Application\Service\ContactService;
use Auth\Service\AuthService;
use Psr\Container\ContainerInterface;
use Laminas\ServiceManager\Factory\FactoryInterface;

class MessageControllerFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $container, $requestedName, ?array $options = null): MessageController
    {
        return new MessageController(
            $container->get(AuthService::class),
            $container->get(ContactService::class)
        );
    }
}
