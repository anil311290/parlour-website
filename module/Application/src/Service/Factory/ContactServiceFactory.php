<?php

declare(strict_types=1);

namespace Application\Service\Factory;

use Application\Repository\ContactRepository;
use Application\Service\ContactService;
use Psr\Container\ContainerInterface;

class ContactServiceFactory
{
    public function __invoke(ContainerInterface $container): ContactService
    {
        return new ContactService(
            $container->get(ContactRepository::class)
        );
    }
}
