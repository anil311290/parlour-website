<?php

declare(strict_types=1);

namespace Auth\Controller\Factory;

use Auth\Controller\AuthController;
use Auth\Service\AuthService;
use Psr\Container\ContainerInterface;

class AuthControllerFactory
{
    public function __invoke(ContainerInterface $container): AuthController
    {
        $authService = $container->get(AuthService::class);
        return new AuthController($authService);
    }
}
