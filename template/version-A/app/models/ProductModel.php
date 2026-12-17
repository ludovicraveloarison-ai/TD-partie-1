<?php
declare(strict_types=1);

namespace app\models;

class ProductModel
{
    /**
     * Catalogue initial issu du template statique.
     * À remplacer par des requêtes PDO lorsque la base de données sera connectée.
     *
     * @return array<int, array<string, mixed>>
     */
    public function findAll(?string $category = null): array
    {
        $products = $this->catalog();

        if ($category === null || $category === '' || $category === 'all') {
            return $products;
        }

        return array_values(array_filter(
            $products,
            static fn(array $item): bool => $item['category'] === $category
        ));
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        foreach ($this->catalog() as $product) {
            if ($product['id'] === $id) {
                return $product;
            }
        }

        return null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function findRelated(int $excludeId, int $limit = 3): array
    {
        $related = array_filter(
            $this->catalog(),
            static fn(array $item): bool => $item['id'] !== $excludeId
        );

        return array_slice(array_values($related), 0, $limit);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function catalog(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Classic Spring',
                'category' => 'hommes',
                'category_label' => 'Hommes',
                'price' => 120.00,
                'image' => '/assets/images/men-01.jpg',
                'gallery' => ['/assets/images/men-01.jpg', '/assets/images/men-02.jpg', '/assets/images/men-03.jpg'],
                'description' => 'Une coupe classique de mi-saison, pensée pour durer et se porter au quotidien.',
            ],
            [
                'id' => 2,
                'name' => 'Air Force 1 X',
                'category' => 'hommes',
                'category_label' => 'Hommes',
                'price' => 90.00,
                'image' => '/assets/images/men-02.jpg',
                'gallery' => ['/assets/images/single-product-01.jpg', '/assets/images/single-product-02.jpg', '/assets/images/men-02.jpg'],
                'description' => 'Une basket basse blanche, un contrepoint noir au talon et à la semelle. Simple à porter, facile à associer.',
            ],
            [
                'id' => 3,
                'name' => 'Love Nana ‘20',
                'category' => 'hommes',
                'category_label' => 'Hommes',
                'price' => 150.00,
                'image' => '/assets/images/men-03.jpg',
                'gallery' => ['/assets/images/men-03.jpg', '/assets/images/men-01.jpg', '/assets/images/men-02.jpg'],
                'description' => 'Une pièce forte aux finitions soignées pour affirmer une silhouette nette.',
            ],
            [
                'id' => 4,
                'name' => 'New Green Jacket',
                'category' => 'femmes',
                'category_label' => 'Femmes',
                'price' => 75.00,
                'image' => '/assets/images/women-01.jpg',
                'gallery' => ['/assets/images/women-01.jpg', '/assets/images/women-02.jpg', '/assets/images/women-03.jpg'],
                'description' => 'Veste structurée de printemps, légère et facile à superposer.',
            ],
            [
                'id' => 5,
                'name' => 'Classic Dress',
                'category' => 'femmes',
                'category_label' => 'Femmes',
                'price' => 45.00,
                'image' => '/assets/images/women-02.jpg',
                'gallery' => ['/assets/images/women-02.jpg', '/assets/images/women-01.jpg', '/assets/images/women-03.jpg'],
                'description' => 'Robe droite intemporelle, pensée du jour au soir.',
            ],
            [
                'id' => 6,
                'name' => 'Spring Collection',
                'category' => 'femmes',
                'category_label' => 'Femmes',
                'price' => 130.00,
                'image' => '/assets/images/women-03.jpg',
                'gallery' => ['/assets/images/women-03.jpg', '/assets/images/women-01.jpg', '/assets/images/women-02.jpg'],
                'description' => 'Ensemble de saison aux matières naturelles et coupes fluides.',
            ],
            [
                'id' => 7,
                'name' => 'School Collection',
                'category' => 'enfants',
                'category_label' => 'Enfants',
                'price' => 80.00,
                'image' => '/assets/images/kid-01.jpg',
                'gallery' => ['/assets/images/kid-01.jpg', '/assets/images/kid-02.jpg', '/assets/images/kid-03.jpg'],
                'description' => 'Tenue confortable et résistante pour accompagner toutes les journées.',
            ],
            [
                'id' => 8,
                'name' => 'Summer Cap',
                'category' => 'enfants',
                'category_label' => 'Enfants',
                'price' => 12.00,
                'image' => '/assets/images/kid-02.jpg',
                'gallery' => ['/assets/images/kid-02.jpg', '/assets/images/kid-01.jpg', '/assets/images/kid-03.jpg'],
                'description' => 'Casquette légère en coton pour les journées ensoleillées.',
            ],
            [
                'id' => 9,
                'name' => 'Classic Kid',
                'category' => 'enfants',
                'category_label' => 'Enfants',
                'price' => 30.00,
                'image' => '/assets/images/kid-03.jpg',
                'gallery' => ['/assets/images/kid-03.jpg', '/assets/images/kid-01.jpg', '/assets/images/kid-02.jpg'],
                'description' => 'Basique doux et durable, prêt pour la récré.',
            ],
        ];
    }
}
