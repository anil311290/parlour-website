<?php

declare(strict_types=1);

namespace Application\Entity;

/**
 * Testimonial Entity
 */
class Testimonial
{
    private ?int $id = null;
    private string $customerName = '';
    private ?string $customerTitle = null;
    private ?string $customerImage = null;
    private string $content = '';
    private int $rating = 5;
    private int $featured = 0;
    private int $status = 1;
    private ?\DateTime $createdAt = null;
    private ?\DateTime $updatedAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getCustomerName(): string
    {
        return $this->customerName;
    }

    public function setCustomerName(string $customerName): self
    {
        $this->customerName = $customerName;
        return $this;
    }

    public function getCustomerTitle(): ?string
    {
        return $this->customerTitle;
    }

    public function setCustomerTitle(?string $customerTitle): self
    {
        $this->customerTitle = $customerTitle;
        return $this;
    }

    public function getCustomerImage(): ?string
    {
        return $this->customerImage;
    }

    public function setCustomerImage(?string $customerImage): self
    {
        $this->customerImage = $customerImage;
        return $this;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent(string $content): self
    {
        $this->content = $content;
        return $this;
    }

    public function getRating(): int
    {
        return $this->rating;
    }

    public function setRating(int $rating): self
    {
        $this->rating = $rating;
        return $this;
    }

    public function isFeatured(): bool
    {
        return $this->featured === 1;
    }

    public function setFeatured(int $featured): self
    {
        $this->featured = $featured;
        return $this;
    }

    public function getStatus(): string
    {
        if ($this->status === 1) {
            return 'approved';
        }
        if ($this->status === 0) {
            return 'pending';
        }
        if ($this->status === -1 || $this->status === 2) {
            return 'rejected';
        }
        return 'pending';
    }

    /**
     * Get raw status int value
     */
    public function getStatusRaw(): int
    {
        return $this->status;
    }

    public function setStatus(int $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function isActive(): bool
    {
        return $this->status === 1;
    }

    /**
     * Alias for getCustomerName() - used in views
     */
    public function getClientName(): string
    {
        return $this->customerName;
    }

    /**
     * Alias for getCustomerTitle() - used in views
     */
    public function getDesignation(): ?string
    {
        return $this->customerTitle;
    }

    /**
     * Alias for getCustomerTitle() - used in frontend views
     */
    public function getClientRole(): ?string
    {
        return $this->customerTitle;
    }

    /**
     * Alias for getCustomerImage() - used in views
     */
    public function getImage(): ?string
    {
        return $this->customerImage;
    }

    /**
     * Get status as string - used in admin views
     */
    public function getStatusLabel(): string
    {
        return $this->status === 1 ? 'approved' : 'pending';
    }

    /**
     * Get created date as formatted string
     */
    public function getCreatedAtFormatted(string $format = 'Y-m-d H:i:s'): string
    {
        return $this->createdAt ? $this->createdAt->format($format) : '';
    }

    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?\DateTime $createdAt): self
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTime $updatedAt): self
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }

    public function exchangeArray(array $data): void
    {
        $this->id = $data['id'] ?? null;
        $this->customerName = $data['customer_name'] ?? '';
        $this->customerTitle = $data['customer_title'] ?? null;
        $this->customerImage = $data['customer_image'] ?? null;
        $this->content = $data['content'] ?? '';
        $this->rating = (int)($data['rating'] ?? 5);
        $this->featured = (int)($data['featured'] ?? 0);
        $this->status = (int)($data['status'] ?? 1);

        if (!empty($data['created_at'])) {
            $this->createdAt = new \DateTime($data['created_at']);
        }
        if (!empty($data['updated_at'])) {
            $this->updatedAt = new \DateTime($data['updated_at']);
        }
    }

    public function getArrayCopy(): array
    {
        return [
            'id' => $this->id,
            'customer_name' => $this->customerName,
            'customer_title' => $this->customerTitle,
            'customer_image' => $this->customerImage,
            'content' => $this->content,
            'rating' => $this->rating,
            'featured' => $this->featured,
            'status' => $this->status,
            'created_at' => $this->createdAt ? $this->createdAt->format('Y-m-d H:i:s') : null,
            'updated_at' => $this->updatedAt ? $this->updatedAt->format('Y-m-d H:i:s') : null,
        ];
    }
}
