<?php

namespace BspEngine;

use PDO;

class TcodeRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    public function findAll(string $module = '', string $search = ''): array
    {
        $sql = "SELECT * FROM t_codes WHERE 1=1";
        $params = [];

        if ($module !== '') {
            $sql .= " AND module = :module";
            $params['module'] = $module;
        }
        if ($search !== '') {
            $sql .= " AND (code LIKE :search OR name LIKE :search2 OR purpose LIKE :search3)";
            $params['search'] = "%$search%";
            $params['search2'] = "%$search%";
            $params['search3'] = "%$search%";
        }

        $sql .= " ORDER BY code ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function findByCode(string $code): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM t_codes WHERE code = :code");
        $stmt->execute(['code' => strtoupper($code)]);

        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function listModules(): array
    {
        $stmt = $this->pdo->query("SELECT DISTINCT module FROM t_codes ORDER BY module");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
