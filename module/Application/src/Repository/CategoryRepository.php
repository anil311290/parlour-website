<?php

declare(strict_types=1);

namespace Application\Repository;

use Application\Entity\Category;
use Laminas\Db\Adapter\AdapterInterface;
use Laminas\Db\Sql\Sql;
use Laminas\Db\ResultSet\ResultSet;
use Laminas\Db\TableGateway\TableGateway;

/**
 * Category Repository
 */
class CategoryRepository
{
    private TableGateway $tableGateway;
    private AdapterInterface $adapter;

    public function __construct(AdapterInterface $adapter)
    {
        $this->adapter = $adapter;
        $resultSetPrototype = new ResultSet();
        $resultSetPrototype->setArrayObjectPrototype(new Category());
        $this->tableGateway = new TableGateway('categories', $adapter, null, $resultSetPrototype);
    }

    public function findAll(): array
    {
        $results = $this->tableGateway->select(function ($select) {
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

    public function findById(int $id): ?Category
    {
        $rowset = $this->tableGateway->select(['id' => $id]);
        $row = $rowset->current();
        return $row ?: null;
    }

    public function findBySlug(string $slug): ?Category
    {
        $rowset = $this->tableGateway->select(['slug' => $slug, 'status' => 1]);
        $row = $rowset->current();
        return $row ?: null;
    }

    public function save(Category $category): int
    {
        $data = $category->getArrayCopy();
        unset($data['created_at'], $data['updated_at']);

        $id = $category->getId();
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
        $select = $sql->select('categories');
        $select->columns(['count' => new \Laminas\Db\Sql\Expression('COUNT(*)')]);
        $select->where(['status' => 1]);

        $statement = $sql->prepareStatementForSqlObject($select);
        $result = $statement->execute()->current();

        return (int)($result['count'] ?? 0);
    }
}
