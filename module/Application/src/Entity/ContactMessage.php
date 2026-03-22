<?php

declare(strict_types=1);

namespace Application\Entity;

/**
 * ContactMessage Entity
 */
class ContactMessage
{
    private ?int $id = null;
    private string $name = '';
    private string $email = '';
    private ?string $phone = null;
    private ?string $subject = null;
    private string $message = '';
    private int $isRead = 0;
    private int $isReplied = 0;
    private ?\DateTime $repliedAt = null;
    private ?string $ipAddress = null;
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

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): self
    {
        $this->phone = $phone;
        return $this;
    }

    public function getSubject(): ?string
    {
        return $this->subject;
    }

    public function setSubject(?string $subject): self
    {
        $this->subject = $subject;
        return $this;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function setMessage(string $message): self
    {
        $this->message = $message;
        return $this;
    }

    public function isRead(): bool
    {
        return $this->isRead === 1;
    }

    public function setIsRead(int $isRead): self
    {
        $this->isRead = $isRead;
        return $this;
    }

    public function isReplied(): bool
    {
        return $this->isReplied === 1;
    }

    public function setIsReplied(int $isReplied): self
    {
        $this->isReplied = $isReplied;
        return $this;
    }

    /**
     * Get computed status string - used in admin views
     */
    public function getStatus(): string
    {
        if ($this->isReplied === 1) {
            return 'replied';
        }
        if ($this->isRead === 1) {
            return 'read';
        }
        return 'new';
    }

    /**
     * Get the is_read raw value
     */
    public function getIsRead(): int
    {
        return $this->isRead;
    }

    /**
     * Get the is_replied raw value
     */
    public function getIsReplied(): int
    {
        return $this->isReplied;
    }

    /**
     * Get created date as formatted string
     */
    public function getCreatedAtFormatted(string $format = 'Y-m-d H:i:s'): string
    {
        return $this->createdAt ? $this->createdAt->format($format) : '';
    }

    public function getRepliedAt(): ?\DateTime
    {
        return $this->repliedAt;
    }

    public function setRepliedAt(?\DateTime $repliedAt): self
    {
        $this->repliedAt = $repliedAt;
        return $this;
    }

    public function getIpAddress(): ?string
    {
        return $this->ipAddress;
    }

    public function setIpAddress(?string $ipAddress): self
    {
        $this->ipAddress = $ipAddress;
        return $this;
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
        $this->name = $data['name'] ?? '';
        $this->email = $data['email'] ?? '';
        $this->phone = $data['phone'] ?? null;
        $this->subject = $data['subject'] ?? null;
        $this->message = $data['message'] ?? '';
        $this->isRead = (int)($data['is_read'] ?? 0);
        $this->isReplied = (int)($data['is_replied'] ?? 0);
        $this->ipAddress = $data['ip_address'] ?? null;

        if (!empty($data['replied_at'])) {
            $this->repliedAt = new \DateTime($data['replied_at']);
        }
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
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'subject' => $this->subject,
            'message' => $this->message,
            'is_read' => $this->isRead,
            'is_replied' => $this->isReplied,
            'ip_address' => $this->ipAddress,
            'replied_at' => $this->repliedAt ? $this->repliedAt->format('Y-m-d H:i:s') : null,
            'created_at' => $this->createdAt ? $this->createdAt->format('Y-m-d H:i:s') : null,
            'updated_at' => $this->updatedAt ? $this->updatedAt->format('Y-m-d H:i:s') : null,
        ];
    }
}
