<?php

declare(strict_types=1);

namespace Application\Service;

use Application\Entity\Category;
use Application\Repository\CategoryRepository;

/**
 * Category Service - Business logic for categories
 */
class CategoryService
{
    private CategoryRepository $categoryRepository;

    public function __construct(CategoryRepository $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    public function getAllCategories(): array
    {
        return $this->categoryRepository->findAllActive();
    }

    public function getAllCategoriesAdmin(): array
    {
        return $this->categoryRepository->findAll();
    }

    public function getCategoryById(int $id): ?Category
    {
        return $this->categoryRepository->findById($id);
    }

    public function getCategoryBySlug(string $slug): ?Category
    {
        return $this->categoryRepository->findBySlug($slug);
    }

    public function createCategory(array $data): int
    {
        $category = new Category();
        $category->exchangeArray($data);

        if (empty($category->getSlug())) {
            $category->setSlug($this->generateSlug($data['name']));
        }

        return $this->categoryRepository->save($category);
    }

    public function updateCategory(int $id, array $data): bool
    {
        $category = $this->categoryRepository->findById($id);
        if (!$category) {
            return false;
        }

        $category->exchangeArray(array_merge($category->getArrayCopy(), $data));

        if (isset($data['name']) && empty($data['slug'])) {
            $category->setSlug($this->generateSlug($data['name']));
        }

        $this->categoryRepository->save($category);
        return true;
    }

    public function deleteCategory(int $id): bool
    {
        return $this->categoryRepository->delete($id) > 0;
    }

    public function countCategories(): int
    {
        return $this->categoryRepository->count();
    }

    private function generateSlug(string $name): string
    {
        $slug = strtolower(trim($name));
        $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        return trim($slug, '-');
    }
}
