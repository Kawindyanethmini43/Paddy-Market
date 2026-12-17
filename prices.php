<?php
require_once 'config.php';
$pageTitle = 'Paddy Prices';
$active = 'prices';
$allVarieties = [
    'Nadu' => ['image' => 'nadu-premium.webp', 'si' => 'නාඩු වී', 'ta' => 'நாடு நெல்', 'desc' => 'Nadu paddy buying offers'],
    'Samba' => ['image' => 'samba-premium.webp', 'si' => 'සම්බා වී', 'ta' => 'சம்பா நெல்', 'desc' => 'Samba paddy buying offers'],
    'Keeri Samba' => ['image' => 'keeri-samba-premium.webp', 'si' => 'කීරි සම්බා වී', 'ta' => 'கீரி சம்பா நெல்', 'desc' => 'Keeri Samba paddy buying offers'],
    'Red Nadu' => ['image' => 'red-nadu-premium.webp', 'si' => 'රතු නාඩු වී', 'ta' => 'சிவப்பு நாடு நெல்', 'desc' => 'Red Nadu paddy buying offers'],
    'Suwandel' => ['image' => 'suwandel-premium.webp', 'si' => 'සුවඳැල් වී', 'ta' => 'சுவண்டல் நெல்', 'desc' => 'Suwandel paddy buying offers'],
];
$variety = trim($_GET['variety'] ?? '');
if ($variety !== '' && !array_key_exists($variety, $allVarieties)) {
    $variety = '';
}
$offers = [];
if ($variety !== '') {
    $sql = "SELECT bp.*, u.full_name, u.phone, u.location, u.business_name, u.business_description, u.profile_image, u.is_demo
            FROM buyer_prices bp JOIN users u ON u.id = bp.buyer_id
            WHERE u.role = 'buyer' AND bp.paddy_variety = ?
            ORDER BY bp.price_per_kg DESC";
    $st = $pdo->prepare($sql);
    $st->execute([$variety]);
    $offers = $st->fetchAll(PDO::FETCH_ASSOC);
}
require 'header.php';
?>
<link rel="stylesheet" href="prices-page.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Sinhala:wght@400;500;600;700&family=Noto+Sans+Tamil:wght@400;500;600;700&display=swap" rel="stylesheet">
<div class="prices-page-refresh">
<section class="prices-hero">
    <span class="eyebrow">PADDY MARKET PRICE COMPARISON</span>
    <h1><?= $variety ? htmlspecialchars($variety) . ' <em>Buyer Prices</em>' : 'Compare <em>Paddy Prices</em>' ?></h1>
    <p><?= $variety ? 'Compare all buyer offers for ' . htmlspecialchars($variety) . ' paddy.' : 'Select one of these five paddy varieties to view and compare buyers’ prices.' ?></p>
</section>
<section class="prices-content">
<div class="price-path-banner"><div class="path-icon">🌾</div><div><strong>Find the best buyer price for your harvest</strong><small>Choose a paddy variety below, then compare registered buyers and contact them directly.</small></div><span class="path-step">01 <i>SELECT VARIETY</i></span></div>
<?php if ($variety === ''): ?>
    <div class="variety-page-heading">
        <div><span class="eyebrow dark">CHOOSE A VARIETY</span><h2>Available Paddy Varieties</h2><p>Tap a paddy variety to see the prices offered by each buyer.</p></div>
        <span class="variety-count">05 Varieties</span>
    </div>
    <div class="price-variety-grid">
        <?php foreach ($allVarieties as $name => $info): ?>
            <a class="price-variety-card" href="prices.php?variety=<?= urlencode($name) ?>">
                <div class="price-variety-image"><img src="images/<?= htmlspecialchars($info['image']) ?>" alt="<?= htmlspecialchars($info['si']) ?>" width="326" height="901" loading="eager" decoding="async"></div>
                <div class="price-variety-info"><div class="variety-names"><span class="name-si"><?= htmlspecialchars($info['si']) ?></span><span class="name-ta" lang="ta"><?= htmlspecialchars($info['ta']) ?></span></div><h3><?= htmlspecialchars($name) ?></h3><p>Compare registered buyer offers and prices per kg.</p><span class="price-view-link">View Buyer Prices <i>↗</i></span></div>
            </a>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="selected-variety-label"><span class="selected-dot"></span> YOU ARE VIEWING BUYER PRICES FOR <strong><?= htmlspecialchars(strtoupper($variety)) ?></strong><span class="selected-language"><?= htmlspecialchars($allVarieties[$variety]['si']) ?> · <?= htmlspecialchars($allVarieties[$variety]['ta']) ?></span></div>
    <div class="variety-detail-top">
        <a class="btn btn-outline" href="prices.php">← All 5 varieties</a>
        <div><span class="eyebrow dark">PRICE COMPARISON</span><h2><?= htmlspecialchars($variety) ?> – Buyer Offers</h2><div class="detail-language"><?= htmlspecialchars($allVarieties[$variety]['si']) ?> <span>•</span> <?= htmlspecialchars($allVarieties[$variety]['ta']) ?></div><p>All registered offers for <?= htmlspecialchars($variety) ?> are shown below, highest price first. Compare prices, locations and contact details.</p></div>
    </div>
    <?php if (!$offers): ?>
        <div class="empty-state"><div>🌾</div><h3>No buyer prices available yet</h3><p>No buyer has published a <?= htmlspecialchars($variety) ?> offer yet. Please check again later.</p><a class="btn btn-primary" href="prices.php">Back to paddy varieties</a></div>
    <?php else: ?>
        <?php $highest = (float)$offers[0]['price_per_kg']; $lowest = (float)$offers[count($offers)-1]['price_per_kg']; ?>
        <div class="price-summary-row">
            <div><small>Highest offer / kg</small><strong class="highest-price">Rs. <?= number_format($highest, 2) ?></strong></div>
            <div><small>Lowest offer / kg</small><strong>Rs. <?= number_format($lowest, 2) ?></strong></div>
            <div><small>Buyers listed</small><strong><?= count($offers) ?></strong></div>
        </div>
        <div class="price-buyer-grid">
        <?php foreach ($offers as $i => $o): ?>
            <article class="price-buyer-card">
                <div class="price-card-heading"><img src="images/<?= htmlspecialchars($allVarieties[$variety]['image']) ?>" alt="<?= htmlspecialchars($variety) ?> paddy"><div><b><?= htmlspecialchars($variety) ?> paddy</b><small><?= $i === 0 ? 'Best available offer' : 'Buyer offer' ?></small></div><?php if ($i === 0): ?><span class="best-badge">BEST PRICE</span><?php endif; ?></div>
                <div class="price-card-body"><img class="price-buyer-logo" src="<?= htmlspecialchars($o['profile_image'] ?: 'images/paddy-logo.svg') ?>" alt="Buyer logo"><div><b><?= htmlspecialchars($o['business_name'] ?: $o['full_name']) ?></b><small>📍 <?= htmlspecialchars($o['location'] ?: 'Location not provided') ?></small></div></div>
                <div class="price-number"><small>Buyer offer / 1kg</small><strong>Rs. <?= number_format((float)$o['price_per_kg'], 2) ?></strong></div>
                <?php if (!empty($o['business_description'])): ?><p><?= htmlspecialchars($o['business_description']) ?></p><?php endif; ?>
                <div class="buyer-meta"><span>☎ <?= htmlspecialchars($o['phone'] ?: 'Not provided') ?></span><?php if (!empty($o['is_demo'])): ?><span class="demo-note">Demo offer</span><?php endif; ?></div>
                <?php if (!empty($o['phone'])): ?><a class="btn btn-primary full" href="tel:<?= htmlspecialchars(preg_replace('/[^0-9+]/', '', $o['phone'])) ?>">Contact Buyer →</a><?php else: ?><span class="btn btn-outline full">Contact details unavailable</span><?php endif; ?>
            </article>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>
</section>
</div>
<?php require 'footer.php'; ?>
