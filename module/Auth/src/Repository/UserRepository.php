<?php

declare(strict_types=1);

namespace Auth\Repository;

use Auth\Entity\User;
use Laminas\Db\Adapter\AdapterInterface;
use Laminas\Db\Sql\Sql;
use Laminas\Db\ResultSet\ResultSet;
use Laminas\Db\TableGateway\TableGateway;

/**
 * User Repository
 */
class UserRepository
{
    private TableGateway $tableGateway;
    private AdapterInterface $adapter;

    public function __construct(AdapterInterface $adapter)
    {
        $this->adapter = $adapter;
        $resultSetPrototype = new ResultSet();
        $resultSetPrototype->setArrayObjectPrototype(new User());
        $this->tableGateway = new TableGateway('users', $adapter, null, $resultSetPrototype);
    }

    public function findAll(): array
    {
        $results = $this->tableGateway->select();
        return iterator_to_array($results);
    }

    public function findById(int $id): ?User
    {
        $rowset = $this->tableGateway->select(['id' => $id]);
        $row = $rowset->current();
        return $row ?: null;
    }

    public function findByUsername(string $username): ?User
    {
        $rowset = $this->tableGateway->select(['username' => $username]);
        $row = $rowset->current();
        return $row ?: null;
    }

    public function findByEmail(string $email): ?User
    {
        $rowset = $this->tableGateway->select(['email' => $email]);
        $row = $rowset->current();
        return $row ?: null;
    }

    public function findByUsernameOrEmail(string $identity): ?User
    {
        $sql = new Sql($this->adapter);
        $select = $sql->select('users');
        $select->where
            ->equalTo('username', $identity)
            ->or
            ->equalTo('email', $identity);

        $statement = $sql->prepareStatementForSqlObject($select);
        $results = $statement->execute();

        if ($results->count() > 0) {
            $user = new User();
            $user->exchangeArray((array)$results->current());
            return $user;
        }

        return null;
    }

    public function save(User $user): int
    {
        $data = $user->getArrayCopy();
        unset($data['created_at'], $data['updated_at']);

        $id = $user->getId();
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

    public function updateLastLogin(int $id): void
    {
        $this->tableGateway->update(
            ['last_login' => date('Y-m-d H:i:s')],
            ['id' => $id]
        );
    }

    public function countByRole(string $role): int
    {
        $sql = new Sql($this->adapter);
        $select = $sql->select('users');
        $select->columns(['count' => new \Laminas\Db\Sql\Expression('COUNT(*)')]);
        $select->where(['role' => $role]);

        $statement = $sql->prepareStatementForSqlObject($select);
        $result = $statement->execute()->current();

        return (int)($result['count'] ?? 0);
    }
}
