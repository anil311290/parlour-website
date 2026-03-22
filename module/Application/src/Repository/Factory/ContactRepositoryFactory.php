<?php

declare(strict_types=1);

namespace Application\Repository\Factory;

use Application\Repository\ContactRepository;
use Laminas\Db\Adapter\AdapterInterface;
use Psr\Container\ContainerInterface;

class ContactRepositoryFactory
{
    public function __invoke(ContainerInterface $container): ContactRepository
    {
        return new ContactRepository($container->get(AdapterInterface::class));
    }
}
