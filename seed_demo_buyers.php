<?php
// Run once on localhost: http://localhost/Paddy_Market/seed_demo_buyers.php
// Creates clearly labelled fictional demo buyer profiles and illustrative prices.
require_once "config.php";
$buyers = [
    ["Lanka Harvest Traders","Kurunegala","Bulk paddy purchasing and collection service.","images/buyer-1.svg"],
    ["Golden Grain Buyers","Anuradhapura","Buying quality Nadu and Samba paddy.","images/buyer-2.svg"],
    ["Rajarata Paddy Centre","Anuradhapura","Regional paddy collection and wholesale buyer.","images/buyer-3.svg"],
    ["Green Field Agro","Polonnaruwa","Supporting farmers with transparent buying offers.","images/buyer-4.svg"],
    ["Suwanda Agro Traders","Ampara","Paddy purchasing for local mills and distributors.","images/buyer-5.svg"],
    ["Sathosa Grain Hub","Hambantota","Paddy collection and seasonal purchasing.","images/buyer-6.svg"],
    ["New Harvest Mills","Mannar","Paddy buyer serving farmers across the district.","images/buyer-7.svg"],
    ["Lakderana Agro","Batticaloa","Buying traditional and white paddy varieties.","images/buyer-8.svg"],
    ["Neluwa Rice & Grain","Galle","Small and bulk paddy purchasing.","images/buyer-9.svg"],
    ["Mahaweli Grain Traders","Trincomalee","Paddy collection with clear per-kilogram offers.","images/buyer-10.svg"],
 ];
$varieties = ["Samba","Nadu","Keeri Samba","Red Nadu","White Nadu","Suwandel","Pachchaperumal"];
// Illustrative demonstration prices only; replace with verified live offers before public launch.
$basePrices = [238,222,265,215,228,310,340];
$created = 0;
foreach ($buyers as $i => $b) {
    $email = sprintf("demo.buyer%02d@example.test", $i + 1);
    $check = $pdo->prepare("SELECT id FROM users WHERE email=?");
    $check->execute([$email]);
    $id = $check->fetchColumn();
    if (!$id) {
        $ins = $pdo->prepare("INSERT INTO users(full_name,email,password_hash,role,phone,location,business_name,business_description,profile_image,is_demo) VALUES(?,?,?,?,?,?,?,?,?,1)");
        $ins->execute([$b[0],$email,password_hash("Demo@123",PASSWORD_DEFAULT),"buyer","+94 00 000 0000",$b[1],$b[0],$b[2],$b[3]]);
        $id = (int)$pdo->lastInsertId();
        $created++;
    } else {
        $up = $pdo->prepare("UPDATE users SET business_name=?,business_description=?,profile_image=?,is_demo=1 WHERE id=?");
        $up->execute([$b[0],$b[2],$b[3],$id]);
    }
    foreach ($varieties as $v => $variety) {
        $price = $basePrices[$v] + (($i * 7 + $v * 3) % 19) - 9;
        $upPrice = $pdo->prepare("INSERT INTO buyer_prices(buyer_id,paddy_variety,price_per_kg) VALUES(?,?,?) ON DUPLICATE KEY UPDATE price_per_kg=VALUES(price_per_kg)");
        $upPrice->execute([$id,$variety,$price]);
    }
}
$pageTitle="Demo buyers ready";
require "header.php";
?>
<section class="form-page"><div class="form-panel"><div class="form-heading"><span class="round-logo">🌾</span><span class="eyebrow dark">DEMO DATA INSTALLED</span><h1>10 sample buyer profiles added</h1><p>These are fictional demo businesses and illustrative prices, not verified real-world offers.</p></div>
<p><b>Demo login password:</b> Demo@123</p>
<p><b>Demo emails:</b> demo.buyer01@example.test through demo.buyer10@example.test</p>
<p>For safety, delete <code>seed_demo_buyers.php</code> from your project folder after running it once.</p>
<a class="btn btn-primary full" href="prices.php">View buyer offers →</a></div></section>
<?php require "footer.php"; ?>
