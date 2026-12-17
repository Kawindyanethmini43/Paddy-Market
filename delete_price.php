<?php
require_once "auth.php";
if($currentUser["role"]==="buyer" && isset($_GET["id"])){
 $st=$pdo->prepare("DELETE FROM buyer_prices WHERE id=? AND buyer_id=?");$st->execute([(int)$_GET["id"],$currentUser["id"]]);
}
header("Location: dashboard.php");exit;
