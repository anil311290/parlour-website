<?php

declare(strict_types=1);

namespace Application\Controller;

use Application\Service\ServiceService;
use Application\Service\CategoryService;
use Application\Service\TestimonialService;
use Application\Service\GalleryService;
use Application\Service\SettingsService;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;

class IndexController extends AbstractActionController
{
    private ServiceService $serviceService;
    private CategoryService $categoryService;
    private TestimonialService $testimonialService;
    private GalleryService $galleryService;
    private SettingsService $settingsService;

    public function __construct(
        ServiceService $serviceService,
        CategoryService $categoryService,
        TestimonialService $testimonialService,
        GalleryService $galleryService,
        SettingsService $settingsService
    ) {
        $this->serviceService = $serviceService;
        $this->categoryService = $categoryService;
        $this->testimonialService = $testimonialService;
        $this->galleryService = $galleryService;
        $this->settingsService = $settingsService;
    }

    public function indexAction()
    {
        return new ViewModel([
            'featuredServices' => $this->serviceService->getFeaturedServices(6),
            'categories' => $this->categoryService->getAllCategories(),
            'testimonials' => $this->testimonialService->getFeaturedTestimonials(4),
            'settings' => $this->settingsService->getAll(),
        ]);
    }

    public function aboutAction()
    {
        return new ViewModel([
            'settings' => $this->settingsService->getAll(),
        ]);
    }

    public function pricingAction()
    {
        return new ViewModel([
            'servicesGrouped' => $this->serviceService->getServicesGroupedByCategory(),
            'settings' => $this->settingsService->getAll(),
        ]);
    }

    public function galleryAction()
    {
        $category = $this->params()->fromQuery('category', null);
        
        return new ViewModel([
            'galleryItems' => $category 
                ? $this->galleryService->getGalleryByCategory($category)
                : $this->galleryService->getAllGalleryItems(),
            'categories' => $this->galleryService->getCategories(),
            'currentCategory' => $category,
            'settings' => $this->settingsService->getAll(),
        ]);
    }

    public function testimonialsAction()
    {
        return new ViewModel([
            'testimonials' => $this->testimonialService->getAllTestimonials(),
            'settings' => $this->settingsService->getAll(),
        ]);
    }
}
