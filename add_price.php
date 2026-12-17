<?php
require_once "auth.php";
if($currentUser["role"]!=="buyer"){ header("Location: dashboard.php"); exit; }
$varieties=["Nadu","Samba","Keeri Samba","Red Nadu","Suwandel"];
$id=(int)($_GET["id"]??0); $edit=null;
if($id){$st=$pdo->prepare("SELECT * FROM buyer_prices WHERE id=? AND buyer_id=?");$st->execute([$id,$currentUser["id"]]);$edit=$st->fetch();if(!$edit){header("Location: dashboard.php");exit;}}
$error="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
 $variety=trim($_POST["paddy_variety"]??"");$price=(float)($_POST["price_per_kg"]??0);
 if(!in_array($variety,$varieties,true)||$price<=0||$price>100000){$error="Choose a paddy variety and enter a valid price.";}
 else{
  $st=$pdo->prepare("INSERT INTO buyer_prices(buyer_id,paddy_variety,price_per_kg) VALUES(?,?,?) ON DUPLICATE KEY UPDATE price_per_kg=VALUES(price_per_kg)");
  $st->execute([$currentUser["id"],$variety,$price]);header("Location: dashboard.php");exit;
 }
}
$pageTitle=$edit?"Edit Paddy Price":"Add Paddy Price";require "header.php";
?>
<section class="form-page"><div class="form-panel narrow"><div class="form-heading"><span class="round-logo">🌾</span><span class="eyebrow dark">BUYER PRICE LISTING</span><h1><?= $edit?"Update your offer":"Add a paddy price" ?></h1><p>Enter the price you are willing to pay for one kilogram.</p></div>
<?php if($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" class="app-form"><label>Paddy variety<select name="paddy_variety" required><option value="">Select paddy variety</option><?php foreach($varieties as $v): ?><option value="<?= htmlspecialchars($v) ?>" <?= (($edit["paddy_variety"]??($_POST["paddy_variety"]??""))===$v) ? "selected" : "" ?>><?= htmlspecialchars($v) ?></option><?php endforeach; ?></select></label><label>Price per 1kg (LKR)<div class="input-prefix"><span>Rs.</span><input type="number" name="price_per_kg" min="1" max="100000" step="0.01" required placeholder="e.g. 230.00" value="<?= htmlspecialchars($edit["price_per_kg"]??($_POST["price_per_kg"]??"")) ?>"></div></label><button class="btn btn-primary full" type="submit">Save Paddy Price →</button><a class="btn btn-outline full" href="dashboard.php">Cancel</a></form></div><aside class="form-aside"><h2>Your offer helps<br><em>farmers compare.</em></h2><p>Keep your prices accurate and update them whenever your buying price changes.</p></aside></section>
<?php require "footer.php"; ?>
