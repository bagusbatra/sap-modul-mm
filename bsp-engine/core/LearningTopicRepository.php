<?php

namespace BspEngine;

use PDO;

class LearningTopicRepository
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    public function findAllByCategory(string $category = ''): array
    {
        $sql = "SELECT * FROM learning_topics WHERE 1=1";
        $params = [];

        if ($category !== '') {
            $sql .= " AND category = :category";
            $params['category'] = $category;
        }

        $sql .= " ORDER BY `order` ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM learning_topics WHERE slug = :slug");
        $stmt->execute(['slug' => $slug]);

        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function listCategories(): array
    {
        $stmt = $this->pdo->query("SELECT DISTINCT category FROM learning_topics ORDER BY category");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
