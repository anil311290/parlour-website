<?php

declare(strict_types=1);

namespace Application\Repository;

use Application\Entity\ContactMessage;
use Laminas\Db\Adapter\AdapterInterface;
use Laminas\Db\Sql\Sql;
use Laminas\Db\ResultSet\ResultSet;
use Laminas\Db\TableGateway\TableGateway;

/**
 * Contact Repository
 */
class ContactRepository
{
    private TableGateway $tableGateway;
    private AdapterInterface $adapter;

    public function __construct(AdapterInterface $adapter)
    {
        $this->adapter = $adapter;
        $resultSetPrototype = new ResultSet();
        $resultSetPrototype->setArrayObjectPrototype(new ContactMessage());
        $this->tableGateway = new TableGateway('contact_messages', $adapter, null, $resultSetPrototype);
    }

    public function findAll(): array
    {
        $results = $this->tableGateway->select(function ($select) {
            $select->order('created_at DESC');
        });
        return iterator_to_array($results);
    }

    public function findById(int $id): ?ContactMessage
    {
        $rowset = $this->tableGateway->select(['id' => $id]);
        $row = $rowset->current();
        return $row ?: null;
    }

    public function findUnread(): array
    {
        $results = $this->tableGateway->select(function ($select) {
            $select->where(['is_read' => 0]);
            $select->order('created_at DESC');
        });
        return iterator_to_array($results);
    }

    public function save(ContactMessage $message): int
    {
        $data = $message->getArrayCopy();
        unset($data['created_at'], $data['updated_at']);

        $id = $message->getId();
        if ($id === null || $id === 0) {
            unset($data['id']);
            $this->tableGateway->insert($data);
            return (int)$this->tableGateway->getLastInsertValue();
        }

        $this->tableGateway->update($data, ['id' => $id]);
        return $id;
    }

    public function markAsRead(int $id): void
    {
        $this->tableGateway->update(['is_read' => 1], ['id' => $id]);
    }

    public function markAsReplied(int $id): void
    {
        $this->tableGateway->update([
            'is_replied' => 1,
            'replied_at' => date('Y-m-d H:i:s'),
        ], ['id' => $id]);
    }

    public function delete(int $id): int
    {
        return $this->tableGateway->delete(['id' => $id]);
    }

    public function countUnread(): int
    {
        $sql = new Sql($this->adapter);
        $select = $sql->select('contact_messages');
        $select->columns(['count' => new \Laminas\Db\Sql\Expression('COUNT(*)')]);
        $select->where(['is_read' => 0]);

        $statement = $sql->prepareStatementForSqlObject($select);
        $result = $statement->execute()->current();

        return (int)($result['count'] ?? 0);
    }

    public function countAll(): int
    {
        $sql = new Sql($this->adapter);
        $select = $sql->select('contact_messages');
        $select->columns(['count' => new \Laminas\Db\Sql\Expression('COUNT(*)')]);

        $statement = $sql->prepareStatementForSqlObject($select);
        $result = $statement->execute()->current();

        return (int)($result['count'] ?? 0);
    }
}
