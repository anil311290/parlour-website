<?php

declare(strict_types=1);

namespace Application\Entity;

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
    private ?string $dateOfBirth = null;
    private ?string $gender = null;
    private ?string $address = null;
    private ?string $city = null;
    private ?string $state = null;
    private ?string $pincode = null;
    private ?string $notes = null;
    private bool $isActive = true;
    private ?string $createdAt = null;
    private ?string $updatedAt = null;
    
    // Additional computed properties
    private int $appointmentCount = 0;
    private float $totalSpent = 0.0;
    private ?string $lastVisit = null;

    public function exchangeArray(array $data): void
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->firstName = $data['first_name'] ?? '';
        $this->lastName = $data['last_name'] ?? '';
        $this->email = $data['email'] ?? '';
        $this->phone = $data['phone'] ?? null;
        $this->dateOfBirth = $data['date_of_birth'] ?? null;
        $this->gender = $data['gender'] ?? null;
        $this->address = $data['address'] ?? null;
        $this->city = $data['city'] ?? null;
        $this->state = $data['state'] ?? null;
        $this->pincode = $data['pincode'] ?? null;
        $this->notes = $data['notes'] ?? null;
        $this->isActive = isset($data['is_active']) ? (bool) $data['is_active'] : true;
        $this->createdAt = $data['created_at'] ?? null;
        $this->updatedAt = $data['updated_at'] ?? null;
        
        // Computed properties from joins
        $this->appointmentCount = isset($data['appointment_count']) ? (int) $data['appointment_count'] : 0;
        $this->totalSpent = isset($data['total_spent']) ? (float) $data['total_spent'] : 0.0;
        $this->lastVisit = $data['last_visit'] ?? null;
    }

    public function getArrayCopy(): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'email' => $this->email,
            'phone' => $this->phone,
            'date_of_birth' => $this->dateOfBirth,
            'gender' => $this->gender,
            'address' => $this->address,
            'city' => $this->city,
            'state' => $this->state,
            'pincode' => $this->pincode,
            'notes' => $this->notes,
            'is_active' => $this->isActive,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }

    // Getters
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getFullName(): string
    {
        return trim($this->firstName . ' ' . $this->lastName);
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function getDateOfBirth(): ?string
    {
        return $this->dateOfBirth;
    }

    public function getGender(): ?string
    {
        return $this->gender;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function getState(): ?string
    {
        return $this->state;
    }

    public function getPincode(): ?string
    {
        return $this->pincode;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function getIsActive(): bool
    {
        return $this->isActive;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updatedAt;
    }

    public function getAppointmentCount(): int
    {
        return $this->appointmentCount;
    }

    public function getTotalSpent(): float
    {
        return $this->totalSpent;
    }

    public function getLastVisit(): ?string
    {
        return $this->lastVisit;
    }

    // Setters
    public function setFirstName(string $firstName): self
    {
        $this->firstName = $firstName;
        return $this;
    }

    public function setLastName(string $lastName): self
    {
        $this->lastName = $lastName;
        return $this;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function setPhone(?string $phone): self
    {
        $this->phone = $phone;
        return $this;
    }

    public function setDateOfBirth(?string $dateOfBirth): self
    {
        $this->dateOfBirth = $dateOfBirth;
        return $this;
    }

    public function setGender(?string $gender): self
    {
        $this->gender = $gender;
        return $this;
    }

    public function setAddress(?string $address): self
    {
        $this->address = $address;
        return $this;
    }

    public function setCity(?string $city): self
    {
        $this->city = $city;
        return $this;
    }

    public function setState(?string $state): self
    {
        $this->state = $state;
        return $this;
    }

    public function setPincode(?string $pincode): self
    {
        $this->pincode = $pincode;
        return $this;
    }

    public function setNotes(?string $notes): self
    {
        $this->notes = $notes;
        return $this;
    }

    public function setIsActive(bool $isActive): self
    {
        $this->isActive = $isActive;
        return $this;
    }
}
