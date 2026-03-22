<?php

declare(strict_types=1);

namespace Application\Service;

use Application\Entity\Gallery;
use Application\Repository\GalleryRepository;

/**
 * Gallery Service
 */
class GalleryService
{
    private GalleryRepository $galleryRepository;

    public function __construct(GalleryRepository $galleryRepository)
    {
        $this->galleryRepository = $galleryRepository;
    }

    public function getAllGalleryItems(): array
    {
        return $this->galleryRepository->findAllActive();
    }

    public function getAllGalleryItemsAdmin(array $filters = []): array
    {
        if (!empty($filters)) {
            return $this->galleryRepository->findFiltered($filters);
        }
        return $this->galleryRepository->findAll();
    }

    public function getGalleryItemById(int $id): ?Gallery
    {
        return $this->galleryRepository->findById($id);
    }

    public function getGalleryByCategory(string $category): array
    {
        return $this->galleryRepository->findByCategory($category);
    }

    public function getCategories(): array
    {
        return $this->galleryRepository->getCategories();
    }

    public function createGalleryItem(array $data): int
    {
        $gallery = new Gallery();
        $gallery->exchangeArray($data);
        return $this->galleryRepository->save($gallery);
    }

    public function updateGalleryItem(int $id, array $data): bool
    {
        $gallery = $this->galleryRepository->findById($id);
        if (!$gallery) {
            return false;
        }

        $gallery->exchangeArray(array_merge($gallery->getArrayCopy(), $data));
        $this->galleryRepository->save($gallery);
        return true;
    }

    public function deleteGalleryItem(int $id): bool
    {
        return $this->galleryRepository->delete($id) > 0;
    }
}
