<?php

declare(strict_types=1);

namespace Auth;

use Laminas\Router\Http\Literal;
use Laminas\Router\Http\Segment;

return [
    'router' => [
        'routes' => [
            'login' => [
                'type' => Literal::class,
                'options' => [
                    'route' => '/login',
                    'defaults' => [
                        'controller' => Controller\AuthController::class,
                        'action' => 'login',
                    ],
                ],
            ],
            'logout' => [
                'type' => Literal::class,
                'options' => [
                    'route' => '/logout',
                    'defaults' => [
                        'controller' => Controller\AuthController::class,
                        'action' => 'logout',
                    ],
                ],
            ],
            'register' => [
                'type' => Literal::class,
                'options' => [
                    'route' => '/register',
                    'defaults' => [
                        'controller' => Controller\AuthController::class,
                        'action' => 'register',
                    ],
                ],
            ],
            'forgot-password' => [
                'type' => Literal::class,
                'options' => [
                    'route' => '/forgot-password',
                    'defaults' => [
                        'controller' => Controller\AuthController::class,
                        'action' => 'forgotPassword',
                    ],
                ],
            ],
            'reset-password' => [
                'type' => Segment::class,
                'options' => [
                    'route' => '/reset-password[/:token]',
                    'defaults' => [
                        'controller' => Controller\AuthController::class,
                        'action' => 'resetPassword',
                    ],
                ],
            ],
        ],
    ],
    'controllers' => [
        'factories' => [
            Controller\AuthController::class => Controller\Factory\AuthControllerFactory::class,
        ],
    ],
    'service_manager' => [
        'factories' => [
            Service\AuthService::class => Service\Factory\AuthServiceFactory::class,
            Adapter\AuthAdapter::class => Adapter\Factory\AuthAdapterFactory::class,
            Repository\UserRepository::class => Repository\Factory\UserRepositoryFactory::class,
        ],
    ],
    'view_manager' => [
        'template_path_stack' => [
            __DIR__ . '/../view',
        ],
    ],
];
