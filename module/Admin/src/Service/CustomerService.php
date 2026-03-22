<?php

declare(strict_types=1);

namespace Admin\Service;

use Admin\Entity\Customer;
use Admin\Repository\CustomerRepository;

/**
 * Customer Service
 */
class CustomerService
{
    private CustomerRepository $customerRepository;

    public function __construct(CustomerRepository $customerRepository)
    {
        $this->customerRepository = $customerRepository;
    }

    public function getAllCustomers(array $filters = []): array
    {
        if (!empty($filters)) {
            return $this->customerRepository->findFiltered($filters);
        }
        return $this->customerRepository->findAll();
    }

    public function getCustomerById(int $id): ?Customer
    {
        return $this->customerRepository->findById($id);
    }

    public function createCustomer(array $data): int
    {
        $customer = new Customer();
        $customer->exchangeArray($data);
        return $this->customerRepository->save($customer);
    }

    public function updateCustomer(int $id, array $data): bool
    {
        $customer = $this->customerRepository->findById($id);
        if (!$customer) {
            return false;
        }

        $customer->exchangeArray(array_merge($customer->getArrayCopy(), $data));
        $this->customerRepository->save($customer);
        return true;
    }

    public function deleteCustomer(int $id): bool
    {
        return $this->customerRepository->delete($id) > 0;
    }

    public function countCustomers(): int
    {
        return $this->customerRepository->count();
    }

    public function getTotalRevenue(): float
    {
        return $this->customerRepository->getTotalRevenue();
    }
}
