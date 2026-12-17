<section class="hero">
    <div class="hero-content">
        <span class="eyebrow">Boutique en ligne · Mode femme, homme, enfant</span>
        <h1 class="hero-title">
            Les détails font <em>toute la différence.</em>
        </h1>
        <p class="hero-lead">
            Des pièces choisies une à une, des coupes simples et des matières qui durent. Bienvenue chez Hexashop.
        </p>
        <div class="hero-actions">
            <a href="/products" class="btn-primary">Découvrir la collection</a>
            <a href="#nouveautes" class="link-underline">Voir les nouveautés</a>
        </div>
    </div>
    <div class="hero-gallery">
        <img src="/assets/images/left-banner-image.jpg"
            alt="Femme en robe bordeaux avec des sacs de shopping"
            class="hero-img-main">
        <img src="/assets/images/baner-right-image-01.jpg"
            alt="Femme avec lunettes et sac"
            class="hero-img-circle">
        <img src="/assets/images/explore-image-01.jpg"
            alt="Sac matelassé et accessoires"
            class="hero-img-card">
        <div class="hero-badge">Nouvelle collection</div>
    </div>
</section>

<div class="category-strip">
    <div class="category-strip-inner">
        <?php foreach ($categories as $category): ?>
            <span><?= htmlspecialchars($category['nom'], ENT_QUOTES, 'UTF-8') ?></span>
        <?php endforeach; ?>
    </div>
</div>

<section class="universes">
    <div class="section-head">
        <h2 class="section-title">Quatre façons<br>de s'habiller.</h2>
        <p class="section-desc">Chaque univers a sa collection, ses coupes et ses nouveautés de la saison.</p>
    </div>
    <div class="universes-grid">
        <?php foreach ($categories as $index => $category): ?>
            <?php
            $isOffset = ($index % 2) === 1;
            $catId = (int) $category['id'];
            $hasProducts = !empty($productsByCategory[$catId]);
            $href = $hasProducts ? '#' . strtolower($category['nom']) : '/products';
            ?>
            <a href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>"
                class="universe-card <?= $isOffset ? 'universe-card--offset' : '' ?>">
                <img src="<?= htmlspecialchars($category['image'], ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($category['nom'], ENT_QUOTES, 'UTF-8') ?>">
                <span class="universe-meta">
                    <span class="universe-name"><?= htmlspecialchars($category['nom'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="universe-num"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section id="nouveautes" class="new-arrivals">
    <h2 class="new-arrivals-title">Les nouveautés</h2>

    <?php $totalFeatured = count($featuredCategories); ?>
    <?php foreach ($featuredCategories as $idx => $category): ?>
        <?php
        $catId = (int) $category['id'];
        $items = $productsByCategory[$catId] ?? [];
        $isLast = ($idx === $totalFeatured - 1);
        ?>
        <div id="<?= htmlspecialchars(strtolower($category['nom']), ENT_QUOTES, 'UTF-8') ?>"
            class="category-row <?= $isLast ? 'category-row--last' : '' ?>">
            <div class="category-intro">
                <h3><?= htmlspecialchars($category['nom'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p><?= htmlspecialchars($category['description'], ENT_QUOTES, 'UTF-8') ?></p>
                <a href="/products?category=<?= $catId ?>"
                    class="link-underline link-underline--sm">Tout voir</a>
            </div>
            <?php foreach ($items as $product): ?>
                <a href="/product/<?= (int) $product['id'] ?>" class="product-card-sm">
                    <img src="<?= htmlspecialchars($product['photo'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($product['nom'], ENT_QUOTES, 'UTF-8') ?>">
                    <span class="product-card-sm-meta">
                        <span class="product-card-sm-name"><?= htmlspecialchars($product['nom'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="product-card-price">$<?= number_format((float) $product['prix'], 2) ?></span>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</section>

<section id="apropos" class="promo-banner">
    <div class="promo-card">
        <div class="promo-copy">
            <span class="promo-tag">Maroquinerie</span>
            <h2>Sacs en cuir, <em>nouvelle collection.</em></h2>
            <p>Plus de 304 produits, des modèles différents pour chaque occasion, du quotidien à la soirée.</p>
            <a href="/products" class="btn-light">Découvrir</a>
        </div>
        <div class="promo-images">
            <img src="/assets/images/explore-image-01.jpg" alt="Sac matelassé noir et accessoires">
            <img src="/assets/images/explore-image-02.jpg" alt="Femme en combinaison bleue avec un sac" class="promo-img-offset">
        </div>
    </div>
</section>

<section class="newsletter">
    <h2>Abonnez-vous et recevez <em>30 % de réduction.</em></h2>
    <p>Une lettre de temps en temps : nouveautés, ventes privées et coulisses de la boutique.</p>
    <form class="newsletter-form">
        <label for="mail-a" class="sr-only">Adresse e-mail</label>
        <input id="mail-a" type="email" placeholder="votre@email.com" class="newsletter-input">
        <button type="button" class="newsletter-btn">Je m'abonne</button>
    </form>
</section>
