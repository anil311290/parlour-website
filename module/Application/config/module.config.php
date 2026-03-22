<?php

declare(strict_types=1);

namespace Application;

use Laminas\Router\Http\Literal;
use Laminas\Router\Http\Segment;

return [
    'router' => [
        'routes' => [
            'home' => [
                'type' => Literal::class,
                'options' => [
                    'route' => '/',
                    'defaults' => [
                        'controller' => Controller\IndexController::class,
                        'action' => 'index',
                    ],
                ],
            ],
            'about' => [
                'type' => Literal::class,
                'options' => [
                    'route' => '/about',
                    'defaults' => [
                        'controller' => Controller\IndexController::class,
                        'action' => 'about',
                    ],
                ],
            ],
            'services' => [
                'type' => Literal::class,
                'options' => [
                    'route' => '/services',
                    'defaults' => [
                        'controller' => Controller\ServiceController::class,
                        'action' => 'index',
                    ],
                ],
                'may_terminate' => true,
                'child_routes' => [
                    'detail' => [
                        'type' => Segment::class,
                        'options' => [
                            'route' => '/:slug',
                            'constraints' => [
                                'slug' => '[a-zA-Z0-9_-]+',
                            ],
                            'defaults' => [
                                'action' => 'detail',
                            ],
                        ],
                    ],
                    'category' => [
                        'type' => Segment::class,
                        'options' => [
                            'route' => '/category/:slug',
                            'constraints' => [
                                'slug' => '[a-zA-Z0-9_-]+',
                            ],
                            'defaults' => [
                                'action' => 'category',
                            ],
                        ],
                    ],
                ],
            ],
            'pricing' => [
                'type' => Literal::class,
                'options' => [
                    'route' => '/pricing',
                    'defaults' => [
                        'controller' => Controller\IndexController::class,
                        'action' => 'pricing',
                    ],
                ],
            ],
            'gallery' => [
                'type' => Literal::class,
                'options' => [
                    'route' => '/gallery',
                    'defaults' => [
                        'controller' => Controller\IndexController::class,
                        'action' => 'gallery',
                    ],
                ],
            ],
            'contact' => [
                'type' => Literal::class,
                'options' => [
                    'route' => '/contact',
                    'defaults' => [
                        'controller' => Controller\ContactController::class,
                        'action' => 'index',
                    ],
                ],
            ],
            'testimonials' => [
                'type' => Literal::class,
                'options' => [
                    'route' => '/testimonials',
                    'defaults' => [
                        'controller' => Controller\IndexController::class,
                        'action' => 'testimonials',
                    ],
                ],
            ],
        ],
    ],
    'controllers' => [
        'factories' => [
            Controller\IndexController::class => Controller\Factory\IndexControllerFactory::class,
            Controller\ServiceController::class => Controller\Factory\ServiceControllerFactory::class,
            Controller\ContactController::class => Controller\Factory\ContactControllerFactory::class,
        ],
    ],
    'service_manager' => [
        'factories' => [
            Service\ServiceService::class => Service\Factory\ServiceServiceFactory::class,
            Service\CategoryService::class => Service\Factory\CategoryServiceFactory::class,
            Service\TestimonialService::class => Service\Factory\TestimonialServiceFactory::class,
            Service\GalleryService::class => Service\Factory\GalleryServiceFactory::class,
            Service\ContactService::class => Service\Factory\ContactServiceFactory::class,
            Service\SettingsService::class => Service\Factory\SettingsServiceFactory::class,
            Service\CustomerService::class => Service\Factory\CustomerServiceFactory::class,
            Repository\ServiceRepository::class => Repository\Factory\ServiceRepositoryFactory::class,
            Repository\CategoryRepository::class => Repository\Factory\CategoryRepositoryFactory::class,
            Repository\TestimonialRepository::class => Repository\Factory\TestimonialRepositoryFactory::class,
            Repository\GalleryRepository::class => Repository\Factory\GalleryRepositoryFactory::class,
            Repository\ContactRepository::class => Repository\Factory\ContactRepositoryFactory::class,
            Repository\SettingsRepository::class => Repository\Factory\SettingsRepositoryFactory::class,
            Repository\CustomerRepository::class => Repository\Factory\CustomerRepositoryFactory::class,
        ],
    ],
    'view_helpers' => [
        'aliases' => [
            'setting' => View\Helper\SettingHelper::class,
        ],
        'factories' => [
            View\Helper\SettingHelper::class => View\Helper\Factory\SettingHelperFactory::class,
        ],
    ],
    'view_manager' => [
        'display_not_found_reason' => true,
        'display_exceptions' => true,
        'doctype' => 'HTML5',
        'not_found_template' => 'error/404',
        'exception_template' => 'error/index',
        'template_map' => [
            'layout/layout' => __DIR__ . '/../view/layout/layout.phtml',
            'error/404' => __DIR__ . '/../view/error/404.phtml',
            'error/index' => __DIR__ . '/../view/error/index.phtml',
        ],
        'template_path_stack' => [
            __DIR__ . '/../view',
        ],
    ],
];
