<?php

declare(strict_types=1);

namespace Application\Repository;

use Application\Entity\Testimonial;
use Laminas\Db\Adapter\AdapterInterface;
use Laminas\Db\Sql\Sql;
use Laminas\Db\ResultSet\ResultSet;
use Laminas\Db\TableGateway\TableGateway;

/**
 * Testimonial Repository
 */
class TestimonialRepository
{
    private TableGateway $tableGateway;
    private AdapterInterface $adapter;

    public function __construct(AdapterInterface $adapter)
    {
        $this->adapter = $adapter;
        $resultSetPrototype = new ResultSet();
        $resultSetPrototype->setArrayObjectPrototype(new Testimonial());
        $this->tableGateway = new TableGateway('testimonials', $adapter, null, $resultSetPrototype);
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
            if (!empty($filters['status'])) {
                $statusMap = ['approved' => 1, 'pending' => 0, 'rejected' => 2];
                if (isset($statusMap[$filters['status']])) {
                    $select->where(['status' => $statusMap[$filters['status']]]);
                }
            }
            if (!empty($filters['rating'])) {
                $select->where(['rating' => (int)$filters['rating']]);
            }
            if (!empty($filters['search'])) {
                $select->where->like('customer_name', '%' . $filters['search'] . '%');
            }
            $select->order('created_at DESC');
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

    public function findById(int $id): ?Testimonial
    {
        $rowset = $this->tableGateway->select(['id' => $id]);
        $row = $rowset->current();
        return $row ?: null;
    }

    public function findFeatured(int $limit = 4): array
    {
        $results = $this->tableGateway->select(function ($select) use ($limit) {
            $select->where(['featured' => 1, 'status' => 1]);
            $select->order('created_at DESC');
            $select->limit($limit);
        });
        return iterator_to_array($results);
    }

    public function save(Testimonial $testimonial): int
    {
        $data = $testimonial->getArrayCopy();
        unset($data['created_at'], $data['updated_at']);

        $id = $testimonial->getId();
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
        $select = $sql->select('testimonials');
        $select->columns(['count' => new \Laminas\Db\Sql\Expression('COUNT(*)')]);

        $statement = $sql->prepareStatementForSqlObject($select);
        $result = $statement->execute()->current();

        return (int)($result['count'] ?? 0);
    }
}
