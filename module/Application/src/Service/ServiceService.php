<?php

declare(strict_types=1);

namespace Application\Service;

use Application\Entity\Service;
use Application\Repository\ServiceRepository;
use Application\Repository\CategoryRepository;

/**
 * Service Service - Business logic for services
 */
class ServiceService
{
    private ServiceRepository $serviceRepository;
    private CategoryRepository $categoryRepository;

    public function __construct(
        ServiceRepository $serviceRepository,
        CategoryRepository $categoryRepository
    ) {
        $this->serviceRepository = $serviceRepository;
        $this->categoryRepository = $categoryRepository;
    }

    public function getAllServices(): array
    {
        return $this->serviceRepository->findAllActive();
    }

    public function getAllServicesAdmin(array $filters = []): array
    {
        $services = !empty($filters)
            ? $this->serviceRepository->findFiltered($filters)
            : $this->serviceRepository->findAll();

        foreach ($services as $service) {
            if ($service->getCategoryId()) {
                $category = $this->categoryRepository->findById($service->getCategoryId());
                $service->setCategory($category);
            }
        }
        return $services;
    }

    public function getServiceById(int $id): ?Service
    {
        return $this->serviceRepository->findById($id);
    }

    public function getServiceBySlug(string $slug): ?Service
    {
        $service = $this->serviceRepository->findBySlug($slug);

        if ($service) {
            // Load category
            $category = $this->categoryRepository->findById($service->getCategoryId());
            $service->setCategory($category);
        }

        return $service;
    }

    public function getServicesByCategory(int $categoryId): array
    {
        return $this->serviceRepository->findByCategory($categoryId);
    }

    public function getFeaturedServices(int $limit = 6): array
    {
        $services = $this->serviceRepository->findFeatured($limit);

        // Load categories for each service
        foreach ($services as $service) {
            $category = $this->categoryRepository->findById($service->getCategoryId());
            $service->setCategory($category);
        }

        return $services;
    }

    public function getServicesGroupedByCategory(): array
    {
        $categories = $this->categoryRepository->findAllActive();
        $grouped = [];

        foreach ($categories as $category) {
            $services = $this->serviceRepository->findByCategory($category->getId());
            if (!empty($services)) {
                $grouped[] = [
                    'category' => $category,
                    'services' => $services,
                ];
            }
        }

        return $grouped;
    }

    public function createService(array $data): int
    {
        $service = new Service();
        $service->exchangeArray($data);

        // Generate slug if not provided
        if (empty($service->getSlug())) {
            $service->setSlug($this->generateSlug($data['name']));
        }

        return $this->serviceRepository->save($service);
    }

    public function updateService(int $id, array $data): bool
    {
        $service = $this->serviceRepository->findById($id);
        if (!$service) {
            return false;
        }

        $service->exchangeArray(array_merge($service->getArrayCopy(), $data));

        // Update slug if name changed
        if (isset($data['name']) && empty($data['slug'])) {
            $service->setSlug($this->generateSlug($data['name']));
        }

        $this->serviceRepository->save($service);
        return true;
    }

    public function deleteService(int $id): bool
    {
        return $this->serviceRepository->delete($id) > 0;
    }

    public function countServices(): int
    {
        return $this->serviceRepository->count();
    }

    private function generateSlug(string $name): string
    {
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        return trim($slug, '-');
    }
}
