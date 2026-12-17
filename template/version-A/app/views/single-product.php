<?php
$unitPrice = (float) $product['prix'];
$categoryLabel = $product['categorie_nom'] ?? '';
?>
<section class="product-detail">
    <div class="breadcrumb breadcrumb--detail">
        <a href="/">Accueil</a> &nbsp;/&nbsp;
        <a href="/products">Produits</a> &nbsp;/&nbsp;
        <span class="breadcrumb-current"><?= htmlspecialchars($product['nom'], ENT_QUOTES, 'UTF-8') ?></span>
    </div>

    <div class="product-layout">
        <div class="product-gallery">
            <img src="<?= htmlspecialchars($product['photo'], ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($product['nom'], ENT_QUOTES, 'UTF-8') ?>"
                class="product-gallery-main">
        </div>

        <div class="product-info">
            <?php if ($categoryLabel !== ''): ?>
                <span class="eyebrow"><?= htmlspecialchars($categoryLabel, ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
            <h1 class="product-title"><?= htmlspecialchars($product['nom'], ENT_QUOTES, 'UTF-8') ?></h1>
            <span class="product-price">$<?= number_format($unitPrice, 2) ?></span>
            <p class="product-desc"><?= htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8') ?></p>

            <div class="product-purchase">
                <div class="qty-row">
                    <span class="qty-label">Quantité</span>
                    <div class="qty-controls">
                        <button type="button" id="dec" aria-label="Diminuer la quantité" class="qty-btn">−</button>
                        <span id="qty" class="qty-value">1</span>
                        <button type="button" id="inc" aria-label="Augmenter la quantité" class="qty-btn">+</button>
                    </div>
                </div>
                <div class="total-row">
                    <span>Total</span>
                    <b class="total-price" id="total" data-unit-price="<?= htmlspecialchars((string) $unitPrice, ENT_QUOTES, 'UTF-8') ?>">
                        $<?= number_format($unitPrice, 2) ?>
                    </b>
                </div>
                <button type="button" class="add-cart-btn">Ajouter au panier</button>
            </div>
        </div>
    </div>
</section>

<section class="related-section">
    <div class="related-head">
        <h2 class="related-title">Vous aimerez <em>aussi.</em></h2>
        <a href="/products" class="link-underline link-underline--sm">Tous les produits</a>
    </div>
    <div class="related-grid">
        <?php foreach ($relatedProducts as $related): ?>
            <a href="/product/<?= (int) $related['id'] ?>" class="product-card">
                <img src="<?= htmlspecialchars($related['photo'], ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($related['nom'], ENT_QUOTES, 'UTF-8') ?>">
                <span class="product-card-meta">
                    <span class="related-card-name"><?= htmlspecialchars($related['nom'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="product-card-price">$<?= number_format((float) $related['prix'], 2) ?></span>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
</section>
