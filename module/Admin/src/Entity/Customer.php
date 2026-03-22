<?php

declare(strict_types=1);

namespace Admin\Entity;

/**
 * Customer Entity
 */
class Customer
{
    private ?int $id = null;
    private string $firstName = '';
    private string $lastName = '';
    private string $email = '';
    private ?string $phone = null;
    private ?string $address = null;
    private ?string $city = null;
    private ?string $notes = null;
    private int $totalVisits = 0;
    private float $totalSpent = 0.00;
    private int $status = 1;
    private ?string $gender = null;
    private ?string $dateOfBirth = null;
    private ?string $state = null;
    private ?string $pincode = null;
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

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): self
    {
        $this->firstName = $firstName;
        return $this;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): self
    {
        $this->lastName = $lastName;
        return $this;
    }

    public function getFullName(): string
    {
        return trim($this->firstName . ' ' . $this->lastName);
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

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): self
    {
        $this->address = $address;
        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): self
    {
        $this->city = $city;
        return $this;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): self
    {
        $this->notes = $notes;
        return $this;
    }

    public function getTotalVisits(): int
    {
        return $this->totalVisits;
    }

    public function setTotalVisits(int $totalVisits): self
    {
        $this->totalVisits = $totalVisits;
        return $this;
    }

    public function getTotalSpent(): float
    {
        return $this->totalSpent;
    }

    public function setTotalSpent(float $totalSpent): self
    {
        $this->totalSpent = $totalSpent;
        return $this;
    }

    public function getStatus(): int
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
     * Alias for isActive() - used in admin views
     */
    public function getIsActive(): bool
    {
        return $this->isActive();
    }

    /**
     * Get appointment count (alias for totalVisits)
     */
    public function getAppointmentCount(): int
    {
        return $this->totalVisits;
    }

    public function getGender(): ?string
    {
        return $this->gender;
    }

    public function setGender(?string $gender): self
    {
        $this->gender = $gender;
        return $this;
    }

    public function getDateOfBirth(): ?string
    {
        return $this->dateOfBirth;
    }

    public function setDateOfBirth(?string $dateOfBirth): self
    {
        $this->dateOfBirth = $dateOfBirth;
        return $this;
    }

    public function getState(): ?string
    {
        return $this->state;
    }

    public function setState(?string $state): self
    {
        $this->state = $state;
        return $this;
    }

    public function getPincode(): ?string
    {
        return $this->pincode;
    }

    public function setPincode(?string $pincode): self
    {
        $this->pincode = $pincode;
        return $this;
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
        $this->firstName = $data['first_name'] ?? '';
        $this->lastName = $data['last_name'] ?? '';
        $this->email = $data['email'] ?? '';
        $this->phone = $data['phone'] ?? null;
        $this->address = $data['address'] ?? null;
        $this->city = $data['city'] ?? null;
        $this->notes = $data['notes'] ?? null;
        $this->totalVisits = (int)($data['total_visits'] ?? 0);
        $this->totalSpent = (float)($data['total_spent'] ?? 0);
        $this->status = (int)($data['status'] ?? 1);
        $this->gender = $data['gender'] ?? null;
        $this->dateOfBirth = $data['date_of_birth'] ?? null;
        $this->state = $data['state'] ?? null;
        $this->pincode = $data['pincode'] ?? null;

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
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'city' => $this->city,
            'notes' => $this->notes,
            'total_visits' => $this->totalVisits,
            'total_spent' => $this->totalSpent,
            'status' => $this->status,
            'gender' => $this->gender,
            'date_of_birth' => $this->dateOfBirth,
            'state' => $this->state,
            'pincode' => $this->pincode,
            'created_at' => $this->createdAt ? $this->createdAt->format('Y-m-d H:i:s') : null,
            'updated_at' => $this->updatedAt ? $this->updatedAt->format('Y-m-d H:i:s') : null,
        ];
    }
}
