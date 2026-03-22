<?php

declare(strict_types=1);

namespace Application\Service;

use Application\Entity\Testimonial;
use Application\Repository\TestimonialRepository;

/**
 * Testimonial Service
 */
class TestimonialService
{
    private TestimonialRepository $testimonialRepository;

    public function __construct(TestimonialRepository $testimonialRepository)
    {
        $this->testimonialRepository = $testimonialRepository;
    }

    public function getAllTestimonials(): array
    {
        return $this->testimonialRepository->findAllActive();
    }

    public function getAllTestimonialsAdmin(array $filters = []): array
    {
        if (!empty($filters)) {
            return $this->testimonialRepository->findFiltered($filters);
        }
        return $this->testimonialRepository->findAll();
    }

    public function getTestimonialById(int $id): ?Testimonial
    {
        return $this->testimonialRepository->findById($id);
    }

    public function getFeaturedTestimonials(int $limit = 4): array
    {
        return $this->testimonialRepository->findFeatured($limit);
    }

    public function createTestimonial(array $data): int
    {
        $testimonial = new Testimonial();
        $testimonial->exchangeArray($data);
        return $this->testimonialRepository->save($testimonial);
    }

    public function updateTestimonial(int $id, array $data): bool
    {
        $testimonial = $this->testimonialRepository->findById($id);
        if (!$testimonial) {
            return false;
        }

        $testimonial->exchangeArray(array_merge($testimonial->getArrayCopy(), $data));
        $this->testimonialRepository->save($testimonial);
        return true;
    }

    public function deleteTestimonial(int $id): bool
    {
        return $this->testimonialRepository->delete($id) > 0;
    }

    /**
     * Approve a testimonial (set status to active/approved)
     */
    public function approveTestimonial(int $id): bool
    {
        $testimonial = $this->testimonialRepository->findById($id);
        if (!$testimonial) {
            return false;
        }

        $data = $testimonial->getArrayCopy();
        $data['status'] = 1;
        $data['featured'] = 1;
        $testimonial->exchangeArray($data);
        $this->testimonialRepository->save($testimonial);
        return true;
    }
}
