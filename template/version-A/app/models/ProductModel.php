<?php
declare(strict_types=1);

namespace app\models;

use PDO;

class ProductModel
{
    public function __construct(private PDO $db) {}

    /**
     * @return array<int, array<string, mixed>>
     */
    public function findAll(?int $categoryId = null): array
    {
        $sql = 'SELECT p.id, p.nom, p.prix, p.description, p.photo, p.categorie_id, c.nom AS categorie_nom
                FROM produit p
                LEFT JOIN categorie c ON c.id = p.categorie_id';

        if ($categoryId !== null) {
            $stmt = $this->db->prepare($sql . ' WHERE p.categorie_id = :categorie_id ORDER BY p.id ASC');
            $stmt->execute([':categorie_id' => $categoryId]);
            return $stmt->fetchAll();
        }

        return $this->db->query($sql . ' ORDER BY p.id ASC')->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.id, p.nom, p.prix, p.description, p.photo, p.categorie_id, c.nom AS categorie_nom
             FROM produit p
             LEFT JOIN categorie c ON c.id = p.categorie_id
             WHERE p.id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function findRelated(int $excludeId, int $limit = 3): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.id, p.nom, p.prix, p.description, p.photo, p.categorie_id, c.nom AS categorie_nom
             FROM produit p
             LEFT JOIN categorie c ON c.id = p.categorie_id
             WHERE p.id != :id
             ORDER BY p.id ASC
             LIMIT :limit'
        );
        $stmt->bindValue(':id', $excludeId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
