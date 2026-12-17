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
        <span>Femmes</span>
        <span>Hommes</span>
        <span>Enfants</span>
        <span>Accessoires</span>
    </div>
</div>

<section class="universes">
    <div class="section-head">
        <h2 class="section-title">Quatre façons<br>de s'habiller.</h2>
        <p class="section-desc">Chaque univers a sa collection, ses coupes et ses nouveautés de la saison.</p>
    </div>
    <div class="universes-grid">
        <a href="#femmes" class="universe-card">
            <img src="/assets/images/women-01.jpg" alt="Femmes">
            <span class="universe-meta">
                <span class="universe-name">Femmes</span>
                <span class="universe-num">01</span>
            </span>
        </a>
        <a href="#hommes" class="universe-card universe-card--offset">
            <img src="/assets/images/men-02.jpg" alt="Hommes">
            <span class="universe-meta">
                <span class="universe-name">Hommes</span>
                <span class="universe-num">02</span>
            </span>
        </a>
        <a href="#enfants" class="universe-card">
            <img src="/assets/images/kid-01.jpg" alt="Enfants">
            <span class="universe-meta">
                <span class="universe-name">Enfants</span>
                <span class="universe-num">03</span>
            </span>
        </a>
        <a href="/products" class="universe-card universe-card--offset">
            <img src="/assets/images/baner-right-image-04.jpg" alt="Accessoires">
            <span class="universe-meta">
                <span class="universe-name">Accessoires</span>
                <span class="universe-num">04</span>
            </span>
        </a>
    </div>
</section>

<section id="nouveautes" class="new-arrivals">
    <h2 class="new-arrivals-title">Les nouveautés</h2>

    <?php
    $sections = [
        [
            'id' => 'femmes',
            'title' => 'Femmes',
            'subtitle' => 'Des détails soignés, du jour au soir.',
            'link' => '/products?category=femmes',
            'items' => $womenProducts ?? [],
            'isLast' => false,
        ],
        [
            'id' => 'hommes',
            'title' => 'Hommes',
            'subtitle' => 'Des basiques solides et quelques audaces.',
            'link' => '/products?category=hommes',
            'items' => $menProducts ?? [],
            'isLast' => false,
        ],
        [
            'id' => 'enfants',
            'title' => 'Enfants',
            'subtitle' => 'Confortable, résistant, prêt pour la récré.',
            'link' => '/products?category=enfants',
            'items' => $kidsProducts ?? [],
            'isLast' => true,
        ],
    ];
    ?>

    <?php foreach ($sections as $section): ?>
        <div id="<?= htmlspecialchars($section['id'], ENT_QUOTES, 'UTF-8') ?>"
            class="category-row <?= $section['isLast'] ? 'category-row--last' : '' ?>">
            <div class="category-intro">
                <h3><?= htmlspecialchars($section['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p><?= htmlspecialchars($section['subtitle'], ENT_QUOTES, 'UTF-8') ?></p>
                <a href="<?= htmlspecialchars($section['link'], ENT_QUOTES, 'UTF-8') ?>"
                    class="link-underline link-underline--sm">Tout voir</a>
            </div>
            <?php foreach ($section['items'] as $product): ?>
                <a href="/product/<?= (int) $product['id'] ?>" class="product-card-sm">
                    <img src="<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>">
                    <span class="product-card-sm-meta">
                        <span class="product-card-sm-name"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="product-card-price">$<?= number_format((float) $product['price'], 2) ?></span>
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
