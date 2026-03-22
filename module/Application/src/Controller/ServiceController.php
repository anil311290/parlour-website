<?php

declare(strict_types=1);

namespace Application\Controller;

use Application\Service\ServiceService;
use Application\Service\CategoryService;
use Application\Service\SettingsService;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;

class ServiceController extends AbstractActionController
{
    private ServiceService $serviceService;
    private CategoryService $categoryService;
    private SettingsService $settingsService;

    public function __construct(
        ServiceService $serviceService,
        CategoryService $categoryService,
        SettingsService $settingsService
    ) {
        $this->serviceService = $serviceService;
        $this->categoryService = $categoryService;
        $this->settingsService = $settingsService;
    }

    public function indexAction()
    {
        return new ViewModel([
            'servicesGrouped' => $this->serviceService->getServicesGroupedByCategory(),
            'categories' => $this->categoryService->getAllCategories(),
            'settings' => $this->settingsService->getAll(),
        ]);
    }

    public function detailAction()
    {
        $slug = $this->params()->fromRoute('slug');
        
        $service = $this->serviceService->getServiceBySlug($slug);
        
        if (!$service) {
            return $this->notFoundAction();
        }

        // Get related services from the same category
        $relatedServices = $this->serviceService->getServicesByCategory($service->getCategoryId());
        $relatedServices = array_filter($relatedServices, fn($s) => $s->getId() !== $service->getId());
        $relatedServices = array_slice($relatedServices, 0, 4);

        return new ViewModel([
            'service' => $service,
            'relatedServices' => $relatedServices,
            'settings' => $this->settingsService->getAll(),
        ]);
    }

    public function categoryAction()
    {
        $slug = $this->params()->fromRoute('slug');
        
        $category = $this->categoryService->getCategoryBySlug($slug);
        
        if (!$category) {
            return $this->notFoundAction();
        }

        $services = $this->serviceService->getServicesByCategory($category->getId());

        return new ViewModel([
            'category' => $category,
            'services' => $services,
            'categories' => $this->categoryService->getAllCategories(),
            'settings' => $this->settingsService->getAll(),
        ]);
    }
}
