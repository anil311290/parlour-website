<?php

declare(strict_types=1);

namespace Application\Entity;

/**
 * Setting Entity
 */
class Setting
{
    private ?int $id = null;
    private string $key = '';
    private ?string $value = null;
    private string $type = 'text';
    private string $group = 'general';
    private ?string $label = null;
    private ?string $description = null;
    private ?string $createdAt = null;
    private ?string $updatedAt = null;

    public function exchangeArray(array $data): void
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->key = $data['setting_key'] ?? $data['key'] ?? '';
        $this->value = $data['setting_value'] ?? $data['value'] ?? null;
        $this->type = $data['setting_type'] ?? $data['type'] ?? 'text';
        $this->group = $data['setting_group'] ?? $data['group'] ?? 'general';
        $this->label = $data['label'] ?? null;
        $this->description = $data['description'] ?? null;
        $this->createdAt = $data['created_at'] ?? null;
        $this->updatedAt = $data['updated_at'] ?? null;
    }

    public function getArrayCopy(): array
    {
        return [
            'id' => $this->id,
            'setting_key' => $this->key,
            'setting_value' => $this->value,
            'type' => $this->type,
            'setting_group' => $this->group,
            'label' => $this->label,
            'description' => $this->description,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getKey(): string
    {
        return $this->key;
    }

    public function getValue(): ?string
    {
        return $this->value;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getGroup(): string
    {
        return $this->group;
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updatedAt;
    }

    public function setKey(string $key): self
    {
        $this->key = $key;
        return $this;
    }

    public function setValue(?string $value): self
    {
        $this->value = $value;
        return $this;
    }

    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function setGroup(string $group): self
    {
        $this->group = $group;
        return $this;
    }

    public function setLabel(?string $label): self
    {
        $this->label = $label;
        return $this;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;
        return $this;
    }
}
