<?php
$currentCategory = $currentCategory ?? 'all';
$tabs = [
    'all' => 'Tout',
    'femmes' => 'Femmes',
    'hommes' => 'Hommes',
    'enfants' => 'Enfants',
];
?>
<section class="page-header">
    <div class="breadcrumb">
        <a href="/">Accueil</a> &nbsp;/&nbsp; <span class="breadcrumb-current">Produits</span>
    </div>
    <div class="page-header-row">
        <h1 class="products-title">Tous nos <em>produits.</em></h1>
        <p class="products-subtitle">Découvrez l'ensemble de nos pièces pour femmes, hommes et enfants.</p>
    </div>
    <div class="filter-tabs">
        <?php foreach ($tabs as $key => $label): ?>
            <?php $href = $key === 'all' ? '/products' : '/products?category=' . $key; ?>
            <a href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>"
                class="<?= $currentCategory === $key ? 'is-active' : '' ?>">
                <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="products-section">
    <div class="products-grid">
        <?php foreach ($products as $index => $product): ?>
            <?php $isOffset = ($index % 3) === 1; ?>
            <a href="/product/<?= (int) $product['id'] ?>"
                class="product-card <?= $isOffset ? 'product-card--offset' : '' ?>">
                <img src="<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>">
                <span class="product-card-meta">
                    <span class="product-card-name"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="product-card-price">$<?= number_format((float) $product['price'], 2) ?></span>
                </span>
            </a>
        <?php endforeach; ?>
    </div>

    <nav aria-label="Pagination" class="pagination">
        <a href="/products" class="is-active">1</a>
        <a href="/products">2</a>
        <a href="/products">3</a>
        <a href="/products">4</a>
        <a href="/products" aria-label="Page suivante">→</a>
    </nav>
</section>
