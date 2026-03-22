<?php

declare(strict_types=1);

namespace Auth\Service\Factory;

use Auth\Adapter\AuthAdapter;
use Auth\Repository\UserRepository;
use Auth\Service\AuthService;
use Laminas\Authentication\AuthenticationService;
use Psr\Container\ContainerInterface;

class AuthServiceFactory
{
    public function __invoke(ContainerInterface $container): AuthService
    {
        $authenticationService = new AuthenticationService();
        $authAdapter = $container->get(AuthAdapter::class);
        $userRepository = $container->get(UserRepository::class);

        return new AuthService(
            $authenticationService,
            $authAdapter,
            $userRepository
        );
    }
}
