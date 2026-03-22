<?php

declare(strict_types=1);

namespace Admin\Repository;

use Admin\Entity\Customer;
use Laminas\Db\Adapter\AdapterInterface;
use Laminas\Db\Sql\Sql;
use Laminas\Db\ResultSet\ResultSet;
use Laminas\Db\TableGateway\TableGateway;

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
        $resultSetPrototype = new ResultSet();
        $resultSetPrototype->setArrayObjectPrototype(new Customer());
        $this->tableGateway = new TableGateway('customers', $adapter, null, $resultSetPrototype);
    }

    public function findAll(): array
    {
        $results = $this->tableGateway->select(function ($select) {
            $select->order('created_at DESC');
        });
        return iterator_to_array($results);
    }

    public function findFiltered(array $filters = []): array
    {
        $results = $this->tableGateway->select(function ($select) use ($filters) {
            if (isset($filters['status']) && $filters['status'] !== '') {
                $select->where(['status' => (int)($filters['status'] === 'active' ? 1 : 0)]);
            }
            if (!empty($filters['search'])) {
                $search = '%' . $filters['search'] . '%';
                $select->where->nest()
                    ->like('first_name', $search)
                    ->or->like('last_name', $search)
                    ->or->like('email', $search)
                    ->or->like('phone', $search)
                    ->unnest();
            }
            $sort = $filters['sort'] ?? 'newest';
            if ($sort === 'oldest') {
                $select->order('created_at ASC');
            } elseif ($sort === 'name') {
                $select->order('first_name ASC');
            } else {
                $select->order('created_at DESC');
            }
        });
        return iterator_to_array($results);
    }

    public function findAllActive(): array
    {
        $results = $this->tableGateway->select(function ($select) {
            $select->where(['status' => 1]);
            $select->order('created_at DESC');
        });
        return iterator_to_array($results);
    }

    public function findById(int $id): ?Customer
    {
        $rowset = $this->tableGateway->select(['id' => $id]);
        $row = $rowset->current();
        return $row ?: null;
    }

    public function findByEmail(string $email): ?Customer
    {
        $rowset = $this->tableGateway->select(['email' => $email]);
        $row = $rowset->current();
        return $row ?: null;
    }

    public function save(Customer $customer): int
    {
        $data = $customer->getArrayCopy();
        unset($data['created_at'], $data['updated_at']);

        $id = $customer->getId();
        if ($id === null || $id === 0) {
            unset($data['id']);
            $this->tableGateway->insert($data);
            return (int)$this->tableGateway->getLastInsertValue();
        }

        $this->tableGateway->update($data, ['id' => $id]);
        return $id;
    }

    public function delete(int $id): int
    {
        return $this->tableGateway->delete(['id' => $id]);
    }

    public function count(): int
    {
        $sql = new Sql($this->adapter);
        $select = $sql->select('customers');
        $select->columns(['count' => new \Laminas\Db\Sql\Expression('COUNT(*)')]);

        $statement = $sql->prepareStatementForSqlObject($select);
        $result = $statement->execute()->current();

        return (int)($result['count'] ?? 0);
    }

    public function getTotalRevenue(): float
    {
        $sql = new Sql($this->adapter);
        $select = $sql->select('customers');
        $select->columns(['total' => new \Laminas\Db\Sql\Expression('SUM(total_spent)')]);

        $statement = $sql->prepareStatementForSqlObject($select);
        $result = $statement->execute()->current();

        return (float)($result['total'] ?? 0);
    }
}
