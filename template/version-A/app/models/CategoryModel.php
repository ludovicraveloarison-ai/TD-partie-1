<?php
declare(strict_types=1);

namespace app\models;

use PDO;

class CategoryModel
{
    public function __construct(private PDO $db) {}

    /**
     * @return array<int, array<string, mixed>>
     */
    public function findAll(): array
    {
        return $this->db
            ->query('SELECT id, nom, description, image FROM categorie ORDER BY id ASC')
            ->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, nom, description, image FROM categorie WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }
}
