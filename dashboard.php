<?php
require_once "auth.php"; $pageTitle="Dashboard"; require "header.php";
if($currentUser["role"]==="buyer"){
 $st=$pdo->prepare("SELECT * FROM buyer_prices WHERE buyer_id=? ORDER BY paddy_variety"); $st->execute([$currentUser["id"]]); $myPrices=$st->fetchAll();
} else {
 $buyerSt=$pdo->query("SELECT id,full_name,location,business_name,business_description,profile_image,is_demo FROM users WHERE role='buyer' ORDER BY business_name LIMIT 10");
 $buyerProfiles=$buyerSt->fetchAll();
}
?>
<section class="dashboard-wrap">
<div class="dashboard-head"><div><span class="eyebrow dark">YOUR ACCOUNT</span><h1>Hello, <?= htmlspecialchars($currentUser["full_name"]) ?> 👋</h1><p><?= $currentUser["role"]==="farmer" ? "Explore paddy prices and find the highest buyer offers." : "Manage the paddy varieties and prices you offer." ?></p></div><span class="role-pill"><?= ucfirst($currentUser["role"]) ?> Account</span></div>
<?php if($currentUser["role"]==="farmer"): ?>
<div class="dashboard-grid"><article class="dash-card"><span class="dash-icon">📊</span><h3>Compare Paddy Prices</h3><p>View all buyer offers, sorted from highest to lowest for each variety.</p><a class="text-link" href="prices.php">Explore prices →</a></article><article class="dash-card"><span class="dash-icon">☎</span><h3>Contact Buyers</h3><p>Find buyer contact numbers and locations alongside their offers.</p><a class="text-link" href="prices.php">Find a buyer →</a></article><article class="dash-card"><span class="dash-icon">👤</span><h3>Your Profile</h3><p><?= htmlspecialchars($currentUser["phone"]) ?><br><?= htmlspecialchars($currentUser["location"]) ?></p></article></div>
<div class="buyer-tools"><div><h2>Registered buyer profiles</h2><p>Browse buyer businesses and their current offers.</p></div><a class="btn btn-primary" href="prices.php">View all offers →</a></div>
<div class="buyer-grid profile-directory"><?php foreach($buyerProfiles as $buyer): ?><article class="buyer-card"><div class="buyer-card-top"><img class="buyer-profile-img" src="<?= htmlspecialchars($buyer["profile_image"] ?: ('images/buyer-'.(((int)$buyer['id']-1)%10+1).'.svg')) ?>" alt="Buyer profile"><div><h4><?= htmlspecialchars($buyer["business_name"] ?: $buyer["full_name"]) ?></h4><small><?= htmlspecialchars($buyer["location"]) ?></small></div></div><p class="buyer-description"><?= htmlspecialchars($buyer["business_description"] ?: "Registered paddy buyer") ?></p><?php if($buyer["is_demo"]): ?><span class="demo-note">Sample profile</span><?php endif; ?><a class="text-link" href="prices.php">View prices →</a></article><?php endforeach; ?></div>
<?php else: ?>
<div class="buyer-tools"><div><h2>Your paddy offers</h2><p>Add or update the price you offer per kilogram.</p></div><a class="btn btn-primary" href="add_price.php">＋ Add Paddy Price</a></div>
<?php if(!$myPrices): ?><div class="empty-state"><div>🌾</div><h3>No prices added yet</h3><p>Add your first paddy variety and price to appear in the farmer price comparison.</p><a class="btn btn-primary" href="add_price.php">Add your first price</a></div>
<?php else: ?><div class="table-wrap"><table><thead><tr><th>Paddy Variety</th><th>Price / 1kg</th><th>Last Updated</th><th>Action</th></tr></thead><tbody><?php foreach($myPrices as $p): ?><tr><td><b><?= htmlspecialchars($p["paddy_variety"]) ?></b></td><td class="price-text">Rs. <?= number_format((float)$p["price_per_kg"],2) ?></td><td><?= date("d M Y",strtotime($p["updated_at"])) ?></td><td><a class="text-link" href="add_price.php?id=<?= (int)$p["id"] ?>">Edit</a> · <a class="text-link danger" onclick="return confirm('Delete this price?')" href="delete_price.php?id=<?= (int)$p["id"] ?>">Delete</a></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
<?php endif; ?>
</section>
<?php require "footer.php"; ?>
