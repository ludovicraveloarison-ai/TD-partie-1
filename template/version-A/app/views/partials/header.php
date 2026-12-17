<?php
$activePage = $activePage ?? '';
?>
<div class="promo-bar">
    Livraison offerte dès 100 $ · Nouvelle collection de printemps
</div>

<header class="site-header">
    <a href="/" class="brand-logo">Hexashop</a>
    <nav class="main-nav">
        <a href="/" class="<?= $activePage === 'home' ? 'is-active' : '' ?>">Accueil</a>
        <a href="/#femmes">Femmes</a>
        <a href="/#hommes">Hommes</a>
        <a href="/#enfants">Enfants</a>
        <a href="/products" class="<?= $activePage === 'products' ? 'is-active' : '' ?>">Produits</a>
        <a href="/#apropos">À propos</a>
        <a href="#contact">Contact</a>
    </nav>
    <a href="#" class="cart-btn">Panier (0)</a>
</header>
