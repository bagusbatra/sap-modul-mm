<?php

namespace BspEngine;

use PDO;

class SapTableRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    public function findAll(string $search = ''): array
    {
        $sql = "SELECT * FROM sap_tables WHERE 1=1";
        $params = [];

        if ($search !== '') {
            $sql .= " AND (table_name LIKE :search OR description LIKE :search2 OR business_purpose LIKE :search3)";
            $params['search'] = "%$search%";
            $params['search2'] = "%$search%";
            $params['search3'] = "%$search%";
        }

        $sql .= " ORDER BY table_name ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function findByTableName(string $tableName): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM sap_tables WHERE table_name = :name");
        $stmt->execute(['name' => strtoupper($tableName)]);

        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }
}
