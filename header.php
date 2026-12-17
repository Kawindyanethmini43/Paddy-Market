<?php
$pageTitle = $pageTitle ?? "Paddy Market"; $active = $active ?? "";
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= htmlspecialchars($pageTitle) ?> | Paddy Market</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="style.css"></head><body>
<header class="site-header">
<a class="brand" href="index.php"><img class="brand-mark-img" src="images/paddy-logo.svg" alt="Paddy Market logo"><span><b>Paddy<span>Market</span></b><small>Buy · Sell · Grow Together</small></span></a>
<button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false" onclick="const n=document.querySelector('.nav-links');n.classList.toggle('open');this.setAttribute('aria-expanded',n.classList.contains('open'))">☰</button>
<nav class="nav-links">
<a class="<?= $active==='home'?'active':'' ?>" href="index.php"><span>⌂</span> Home</a>
<a href="index.php#farmers"><span>♙</span> Farmers</a><a href="index.php#buyers"><span>▣</span> Buyers</a>
<a class="nav-price <?= $active==='prices'?'active':'' ?>" href="prices.php"><span>▥</span> Paddy Prices <b>COMPARE</b></a>
<a href="index.php#about"><span>ⓘ</span> About</a><a href="index.php#contact"><span>✉</span> Contact</a>
<?php if(!empty($_SESSION['user_id'])): ?><a class="nav-cta" href="dashboard.php">My Account</a><a href="logout.php">Logout</a><?php else: ?><a class="nav-cta" href="login.php">Login / Register</a><?php endif; ?>
</nav></header><main>
