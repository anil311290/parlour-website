<?php

declare(strict_types=1);

namespace Application\Repository;

use Application\Entity\Service;
use Laminas\Db\Adapter\AdapterInterface;
use Laminas\Db\Sql\Sql;
use Laminas\Db\ResultSet\ResultSet;
use Laminas\Db\TableGateway\TableGateway;

/**
 * Service Repository
 */
class ServiceRepository
{
    private TableGateway $tableGateway;
    private AdapterInterface $adapter;

    public function __construct(AdapterInterface $adapter)
    {
        $this->adapter = $adapter;
        $resultSetPrototype = new ResultSet();
        $resultSetPrototype->setArrayObjectPrototype(new Service());
        $this->tableGateway = new TableGateway('services', $adapter, null, $resultSetPrototype);
    }

    public function findAll(): array
    {
        $results = $this->tableGateway->select(function ($select) {
            $select->order('sort_order ASC');
        });
        return iterator_to_array($results);
    }

    public function findFiltered(array $filters = []): array
    {
        $results = $this->tableGateway->select(function ($select) use ($filters) {
            if (!empty($filters['category'])) {
                $select->where(['category_id' => (int)$filters['category']]);
            }
            $select->order('sort_order ASC');
        });
        return iterator_to_array($results);
    }

    public function findAllActive(): array
    {
        $results = $this->tableGateway->select(function ($select) {
            $select->where(['status' => 1]);
            $select->order('sort_order ASC');
        });
        return iterator_to_array($results);
    }

    public function findById(int $id): ?Service
    {
        $rowset = $this->tableGateway->select(['id' => $id]);
        $row = $rowset->current();
        return $row ?: null;
    }

    public function findBySlug(string $slug): ?Service
    {
        $rowset = $this->tableGateway->select(['slug' => $slug, 'status' => 1]);
        $row = $rowset->current();
        return $row ?: null;
    }

    public function findByCategory(int $categoryId): array
    {
        $results = $this->tableGateway->select(function ($select) use ($categoryId) {
            $select->where(['category_id' => $categoryId, 'status' => 1]);
            $select->order('sort_order ASC');
        });
        return iterator_to_array($results);
    }

    public function findFeatured(int $limit = 6): array
    {
        $results = $this->tableGateway->select(function ($select) use ($limit) {
            $select->where(['featured' => 1, 'status' => 1]);
            $select->order('sort_order ASC');
            $select->limit($limit);
        });
        return iterator_to_array($results);
    }

    public function save(Service $service): int
    {
        $data = $service->getArrayCopy();
        unset($data['created_at'], $data['updated_at']);

        $id = $service->getId();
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
        $select = $sql->select('services');
        $select->columns(['count' => new \Laminas\Db\Sql\Expression('COUNT(*)')]);
        $select->where(['status' => 1]);

        $statement = $sql->prepareStatementForSqlObject($select);
        $result = $statement->execute()->current();

        return (int)($result['count'] ?? 0);
    }

    public function countAll(): int
    {
        $sql = new Sql($this->adapter);
        $select = $sql->select('services');
        $select->columns(['count' => new \Laminas\Db\Sql\Expression('COUNT(*)')]);

        $statement = $sql->prepareStatementForSqlObject($select);
        $result = $statement->execute()->current();

        return (int)($result['count'] ?? 0);
    }
}
