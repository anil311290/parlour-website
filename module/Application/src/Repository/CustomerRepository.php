<?php

declare(strict_types=1);

namespace Application\Repository;

use Application\Entity\Customer;
use Laminas\Db\Adapter\AdapterInterface;
use Laminas\Db\ResultSet\HydratingResultSet;
use Laminas\Db\Sql\Sql;
use Laminas\Db\TableGateway\TableGateway;
use Laminas\Hydrator\ClassMethodsHydrator;

/**
 * Customer Repository
 */
class CustomerRepository
{
    private TableGateway $tableGateway;
    private AdapterInterface $adapter;

    public function __construct(AdapterInterface $adapter)
    {
        $this->adapter = $adapter;
        
        $resultSetPrototype = new HydratingResultSet(
            new ClassMethodsHydrator(),
            new Customer()
        );
        
        $this->tableGateway = new TableGateway(
            'customers',
            $adapter,
            null,
            $resultSetPrototype
        );
    }

    public function findAll(array $options = []): array
    {
        $sql = new Sql($this->adapter);
        $select = $sql->select('customers');
        
        // Apply filters
        if (!empty($options['status'])) {
            $isActive = $options['status'] === 'active' ? 1 : 0;
            $select->where(['is_active' => $isActive]);
        }
        
        if (!empty($options['search'])) {
            $search = '%' . $options['search'] . '%';
            $select->where->nest()
                ->like('first_name', $search)
                ->or->like('last_name', $search)
                ->or->like('email', $search)
                ->or->like('phone', $search)
                ->unnest();
        }
        
        // Sorting
        $sort = $options['sort'] ?? 'newest';
        switch ($sort) {
            case 'oldest':
                $select->order('created_at ASC');
                break;
            case 'name':
                $select->order(['first_name ASC', 'last_name ASC']);
                break;
            default:
                $select->order('created_at DESC');
        }
        
        // Pagination
        if (isset($options['limit'])) {
            $select->limit((int) $options['limit']);
            if (isset($options['offset'])) {
                $select->offset((int) $options['offset']);
            }
        }
        
        $statement = $sql->prepareStatementForSqlObject($select);
        $result = $statement->execute();
        
        $customers = [];
        foreach ($result as $row) {
            $customer = new Customer();
            $customer->exchangeArray($row);
            $customers[] = $customer;
        }
        
        return $customers;
    }

    public function findById(int $id): ?Customer
    {
        $rowset = $this->tableGateway->select(['id' => $id]);
        $row = $rowset->current();
        
        if (!$row) {
            return null;
        }
        
        $customer = new Customer();
        $customer->exchangeArray((array) $row);
        
        return $customer;
    }

    public function findByEmail(string $email): ?Customer
    {
        $rowset = $this->tableGateway->select(['email' => $email]);
        $row = $rowset->current();
        
        if (!$row) {
            return null;
        }
        
        $customer = new Customer();
        $customer->exchangeArray((array) $row);
        
        return $customer;
    }

    public function save(Customer $customer): int
    {
        $data = $customer->getArrayCopy();
        unset($data['id'], $data['created_at'], $data['updated_at']);
        
        $id = $customer->getId();
        
        if ($id) {
            $this->tableGateway->update($data, ['id' => $id]);
            return $id;
        }
        
        $this->tableGateway->insert($data);
        return (int) $this->tableGateway->getLastInsertValue();
    }

    public function delete(int $id): bool
    {
        return $this->tableGateway->delete(['id' => $id]) > 0;
    }

    public function count(array $options = []): int
    {
        $sql = new Sql($this->adapter);
        $select = $sql->select('customers')
            ->columns(['count' => new \Laminas\Db\Sql\Expression('COUNT(*)')]);
        
        if (!empty($options['status'])) {
            $isActive = $options['status'] === 'active' ? 1 : 0;
            $select->where(['is_active' => $isActive]);
        }
        
        $statement = $sql->prepareStatementForSqlObject($select);
        $result = $statement->execute();
        $row = $result->current();
        
        return (int) ($row['count'] ?? 0);
    }

    public function getRecentCustomers(int $limit = 5): array
    {
        return $this->findAll(['limit' => $limit, 'sort' => 'newest']);
    }
}
