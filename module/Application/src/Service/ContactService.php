<?php

declare(strict_types=1);

namespace Application\Service;

use Application\Entity\ContactMessage;
use Application\Repository\ContactRepository;

/**
 * Contact Service
 */
class ContactService
{
    private ContactRepository $contactRepository;

    public function __construct(ContactRepository $contactRepository)
    {
        $this->contactRepository = $contactRepository;
    }

    public function getAllMessages(): array
    {
        return $this->contactRepository->findAll();
    }

    public function getMessageById(int $id): ?ContactMessage
    {
        return $this->contactRepository->findById($id);
    }

    public function getUnreadMessages(): array
    {
        return $this->contactRepository->findUnread();
    }

    public function createMessage(array $data): int
    {
        $message = new ContactMessage();
        $message->exchangeArray($data);
        return $this->contactRepository->save($message);
    }

    public function markAsRead(int $id): void
    {
        $this->contactRepository->markAsRead($id);
    }

    public function markAsReplied(int $id): void
    {
        $this->contactRepository->markAsReplied($id);
    }

    public function deleteMessage(int $id): bool
    {
        return $this->contactRepository->delete($id) > 0;
    }

    public function countUnread(): int
    {
        return $this->contactRepository->countUnread();
    }

    public function countAll(): int
    {
        return $this->contactRepository->countAll();
    }
}
