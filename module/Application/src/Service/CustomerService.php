<?php

declare(strict_types=1);

namespace Application\Service;

use Application\Entity\Customer;
use Application\Repository\CustomerRepository;

/**
 * Customer Service
 */
class CustomerService
{
    private CustomerRepository $repository;

    public function __construct(CustomerRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAllCustomers(array $options = []): array
    {
        return $this->repository->findAll($options);
    }

    public function getCustomerById(int $id): ?Customer
    {
        return $this->repository->findById($id);
    }

    public function getCustomerByEmail(string $email): ?Customer
    {
        return $this->repository->findByEmail($email);
    }

    public function createCustomer(array $data): Customer
    {
        $customer = new Customer();
        $customer->exchangeArray($data);
        
        $id = $this->repository->save($customer);
        
        return $this->repository->findById($id);
    }

    public function updateCustomer(int $id, array $data): ?Customer
    {
        $customer = $this->repository->findById($id);
        
        if (!$customer) {
            return null;
        }
        
        // Update fields
        if (isset($data['first_name'])) {
            $customer->setFirstName($data['first_name']);
        }
        if (isset($data['last_name'])) {
            $customer->setLastName($data['last_name']);
        }
        if (isset($data['email'])) {
            $customer->setEmail($data['email']);
        }
        if (array_key_exists('phone', $data)) {
            $customer->setPhone($data['phone']);
        }
        if (array_key_exists('date_of_birth', $data)) {
            $customer->setDateOfBirth($data['date_of_birth']);
        }
        if (array_key_exists('gender', $data)) {
            $customer->setGender($data['gender']);
        }
        if (array_key_exists('address', $data)) {
            $customer->setAddress($data['address']);
        }
        if (array_key_exists('city', $data)) {
            $customer->setCity($data['city']);
        }
        if (array_key_exists('state', $data)) {
            $customer->setState($data['state']);
        }
        if (array_key_exists('pincode', $data)) {
            $customer->setPincode($data['pincode']);
        }
        if (array_key_exists('notes', $data)) {
            $customer->setNotes($data['notes']);
        }
        if (isset($data['is_active'])) {
            $customer->setIsActive((bool) $data['is_active']);
        }
        
        $this->repository->save($customer);
        
        return $this->repository->findById($id);
    }

    public function deleteCustomer(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getCustomerCount(array $options = []): int
    {
        return $this->repository->count($options);
    }

    public function getRecentCustomers(int $limit = 5): array
    {
        return $this->repository->getRecentCustomers($limit);
    }

    public function searchCustomers(string $query): array
    {
        return $this->repository->findAll(['search' => $query]);
    }
}
