<?php

declare(strict_types=1);

namespace Auth\Repository\Factory;

use Auth\Repository\UserRepository;
use Laminas\Db\Adapter\AdapterInterface;
use Psr\Container\ContainerInterface;

class UserRepositoryFactory
{
    public function __invoke(ContainerInterface $container): UserRepository
    {
        $adapter = $container->get(AdapterInterface::class);
        return new UserRepository($adapter);
    }
}
