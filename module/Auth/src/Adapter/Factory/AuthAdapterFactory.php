<?php

declare(strict_types=1);

namespace Auth\Adapter\Factory;

use Auth\Adapter\AuthAdapter;
use Auth\Repository\UserRepository;
use Psr\Container\ContainerInterface;

class AuthAdapterFactory
{
    public function __invoke(ContainerInterface $container): AuthAdapter
    {
        $userRepository = $container->get(UserRepository::class);
        return new AuthAdapter($userRepository);
    }
}
