<?php

declare(strict_types=1);

namespace Application\Repository;

use Application\Entity\Gallery;
use Laminas\Db\Adapter\AdapterInterface;
use Laminas\Db\Sql\Sql;
use Laminas\Db\ResultSet\ResultSet;
use Laminas\Db\TableGateway\TableGateway;

/**
 * Gallery Repository
 */
class GalleryRepository
{
    private TableGateway $tableGateway;
    private AdapterInterface $adapter;

    public function __construct(AdapterInterface $adapter)
    {
        $this->adapter = $adapter;
        $resultSetPrototype = new ResultSet();
        $resultSetPrototype->setArrayObjectPrototype(new Gallery());
        $this->tableGateway = new TableGateway('gallery', $adapter, null, $resultSetPrototype);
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
                $select->where(['category' => $filters['category']]);
            }
            if (isset($filters['status']) && $filters['status'] !== '') {
                $select->where(['status' => $filters['status'] === 'active' ? 1 : 0]);
            }
            if (!empty($filters['search'])) {
                $select->where->like('title', '%' . $filters['search'] . '%');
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

    public function findById(int $id): ?Gallery
    {
        $rowset = $this->tableGateway->select(['id' => $id]);
        $row = $rowset->current();
        return $row ?: null;
    }

    public function findByCategory(string $category): array
    {
        $results = $this->tableGateway->select(function ($select) use ($category) {
            $select->where(['category' => $category, 'status' => 1]);
            $select->order('sort_order ASC');
        });
        return iterator_to_array($results);
    }

    public function getCategories(): array
    {
        $sql = new Sql($this->adapter);
        $select = $sql->select('gallery');
        $select->columns(['category']);
        $select->where(['status' => 1]);
        $select->group('category');
        $select->order('category ASC');

        $statement = $sql->prepareStatementForSqlObject($select);
        $results = $statement->execute();

        $categories = [];
        foreach ($results as $row) {
            if (!empty($row['category'])) {
                $categories[] = $row['category'];
            }
        }
        return $categories;
    }

    public function save(Gallery $gallery): int
    {
        $data = $gallery->getArrayCopy();
        unset($data['created_at'], $data['updated_at']);

        $id = $gallery->getId();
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
        $select = $sql->select('gallery');
        $select->columns(['count' => new \Laminas\Db\Sql\Expression('COUNT(*)')]);

        $statement = $sql->prepareStatementForSqlObject($select);
        $result = $statement->execute()->current();

        return (int)($result['count'] ?? 0);
    }
}
