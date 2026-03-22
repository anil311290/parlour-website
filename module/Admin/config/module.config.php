<?php

declare(strict_types=1);

namespace Admin;

use Laminas\Router\Http\Literal;
use Laminas\Router\Http\Segment;

return [
    'router' => [
        'routes' => [
            'admin' => [
                'type' => Literal::class,
                'options' => [
                    'route' => '/admin',
                    'defaults' => [
                        'controller' => Controller\DashboardController::class,
                        'action' => 'index',
                    ],
                ],
                'may_terminate' => true,
                'child_routes' => [
                    // Services Routes
                    'services' => [
                        'type' => Segment::class,
                        'options' => [
                            'route' => '/services[/:action[/:id]]',
                            'constraints' => [
                                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
                                'id' => '[0-9]+',
                            ],
                            'defaults' => [
                                'controller' => Controller\ServiceController::class,
                                'action' => 'index',
                            ],
                        ],
                    ],
                    // Categories Routes
                    'categories' => [
                        'type' => Segment::class,
                        'options' => [
                            'route' => '/categories[/:action[/:id]]',
                            'constraints' => [
                                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
                                'id' => '[0-9]+',
                            ],
                            'defaults' => [
                                'controller' => Controller\CategoryController::class,
                                'action' => 'index',
                            ],
                        ],
                    ],
                    // Customers Routes
                    'customers' => [
                        'type' => Segment::class,
                        'options' => [
                            'route' => '/customers[/:action[/:id]]',
                            'constraints' => [
                                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
                                'id' => '[0-9]+',
                            ],
                            'defaults' => [
                                'controller' => Controller\CustomerController::class,
                                'action' => 'index',
                            ],
                        ],
                    ],
                    // Gallery Routes
                    'gallery' => [
                        'type' => Segment::class,
                        'options' => [
                            'route' => '/gallery[/:action[/:id]]',
                            'constraints' => [
                                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
                                'id' => '[0-9]+',
                            ],
                            'defaults' => [
                                'controller' => Controller\GalleryController::class,
                                'action' => 'index',
                            ],
                        ],
                    ],
                    // Testimonials Routes
                    'testimonials' => [
                        'type' => Segment::class,
                        'options' => [
                            'route' => '/testimonials[/:action[/:id]]',
                            'constraints' => [
                                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
                                'id' => '[0-9]+',
                            ],
                            'defaults' => [
                                'controller' => Controller\TestimonialController::class,
                                'action' => 'index',
                            ],
                        ],
                    ],
                    // Messages Routes
                    'messages' => [
                        'type' => Segment::class,
                        'options' => [
                            'route' => '/messages[/:action[/:id]]',
                            'constraints' => [
                                'action' => '[a-zA-Z][a-zA-Z0-9_-]*',
                                'id' => '[0-9]+',
                            ],
                            'defaults' => [
                                'controller' => Controller\MessageController::class,
                                'action' => 'index',
                            ],
                        ],
                    ],
                    // Settings Routes
                    'settings' => [
                        'type' => Segment::class,
                        'options' => [
                            'route' => '/settings[/:action]',
                            'defaults' => [
                                'controller' => Controller\SettingsController::class,
                                'action' => 'index',
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    'controllers' => [
        'factories' => [
            Controller\DashboardController::class => Controller\Factory\DashboardControllerFactory::class,
            Controller\ServiceController::class => Controller\Factory\ServiceControllerFactory::class,
            Controller\CategoryController::class => Controller\Factory\CategoryControllerFactory::class,
            Controller\CustomerController::class => Controller\Factory\CustomerControllerFactory::class,
            Controller\GalleryController::class => Controller\Factory\GalleryControllerFactory::class,
            Controller\TestimonialController::class => Controller\Factory\TestimonialControllerFactory::class,
            Controller\MessageController::class => Controller\Factory\MessageControllerFactory::class,
            Controller\SettingsController::class => Controller\Factory\SettingsControllerFactory::class,
        ],
    ],
    'service_manager' => [
        'factories' => [
            Service\CustomerService::class => Service\Factory\CustomerServiceFactory::class,
            Repository\CustomerRepository::class => Repository\Factory\CustomerRepositoryFactory::class,
        ],
    ],
    'view_manager' => [
        'template_path_stack' => [
            __DIR__ . '/../view',
        ],
    ],
];
