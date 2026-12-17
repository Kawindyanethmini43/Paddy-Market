<?php
require_once "config.php"; $error="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
 $email=strtolower(trim($_POST["email"]??"")); $password=$_POST["password"]??"";
 $st=$pdo->prepare("SELECT * FROM users WHERE email=?"); $st->execute([$email]); $u=$st->fetch();
 if($u && password_verify($password,$u["password_hash"])){
  $_SESSION["user_id"]=(int)$u["id"]; $_SESSION["user_name"]=$u["full_name"]; $_SESSION["role"]=$u["role"];
  header("Location: dashboard.php"); exit;
 } else $error="Incorrect email or password.";
}
$pageTitle="Login"; require "header.php";
?>
<section class="form-page login-page"><div class="form-panel"><div class="form-heading"><span class="round-logo">🌾</span><span class="eyebrow dark">WELCOME BACK</span><h1>Login to Paddy Market</h1><p>Access paddy prices and buyer offers.</p></div>
<?php if($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post" class="app-form"><label>Email address<input type="email" name="email" required placeholder="you@example.com"></label><label>Password<input type="password" name="password" required placeholder="Your password"></label><button class="btn btn-primary full" type="submit">Login →</button></form><p class="form-bottom">New here? <a href="register.php">Create an account</a></p></div><aside class="form-aside"><h2>Find the best price<br><em>for your harvest.</em></h2><p>Compare offers from registered paddy buyers in one place.</p></aside></section>
<?php require "footer.php"; ?>
