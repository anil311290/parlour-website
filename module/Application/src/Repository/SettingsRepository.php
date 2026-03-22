<?php

declare(strict_types=1);

namespace Application\Repository;

use Laminas\Db\Adapter\AdapterInterface;
use Laminas\Db\Sql\Sql;
use Laminas\Db\TableGateway\TableGateway;

/**
 * Settings Repository
 */
class SettingsRepository
{
    private TableGateway $tableGateway;
    private AdapterInterface $adapter;
    private array $cache = [];

    public function __construct(AdapterInterface $adapter)
    {
        $this->adapter = $adapter;
        $this->tableGateway = new TableGateway('settings', $adapter);
    }

    public function findAll(): array
    {
        $results = $this->tableGateway->select();
        return iterator_to_array($results);
    }

    public function findByGroup(string $group): array
    {
        $results = $this->tableGateway->select(['setting_group' => $group]);
        return iterator_to_array($results);
    }

    public function get(string $key, $default = null)
    {
        if (isset($this->cache[$key])) {
            return $this->cache[$key];
        }

        $rowset = $this->tableGateway->select(['setting_key' => $key]);
        $row = $rowset->current();

        if ($row) {
            $value = $row['setting_value'];
            
            // Decode JSON if needed
            if ($row['setting_type'] === 'json') {
                $value = json_decode($value, true);
            } elseif ($row['setting_type'] === 'boolean') {
                $value = (bool)$value;
            }

            $this->cache[$key] = $value;
            return $value;
        }

        return $default;
    }

    public function set(string $key, $value, string $type = 'text', string $group = 'general'): void
    {
        // Encode to JSON if array/object
        if (is_array($value) || is_object($value)) {
            $value = json_encode($value);
            $type = 'json';
        }

        $existing = $this->tableGateway->select(['setting_key' => $key])->current();

        if ($existing) {
            $this->tableGateway->update(
                ['setting_value' => $value],
                ['setting_key' => $key]
            );
        } else {
            $this->tableGateway->insert([
                'setting_key' => $key,
                'setting_value' => $value,
                'setting_type' => $type,
                'setting_group' => $group,
            ]);
        }

        // Update cache
        $this->cache[$key] = $value;
    }

    public function delete(string $key): void
    {
        $this->tableGateway->delete(['setting_key' => $key]);
        unset($this->cache[$key]);
    }

    public function getAllAsArray(): array
    {
        $results = $this->tableGateway->select();
        $settings = [];

        foreach ($results as $row) {
            $value = $row['setting_value'];
            
            if ($row['setting_type'] === 'json') {
                $value = json_decode($value, true);
            } elseif ($row['setting_type'] === 'boolean') {
                $value = (bool)$value;
            }

            $settings[$row['setting_key']] = $value;
        }

        return $settings;
    }
}
