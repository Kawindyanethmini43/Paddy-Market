<?php
require_once "config.php";
if(empty($_SESSION["user_id"])){ header("Location: login.php"); exit; }
$st=$pdo->prepare("SELECT id,full_name,email,role,phone,location,business_name,business_description,profile_image,is_demo FROM users WHERE id=?");
$st->execute([$_SESSION["user_id"]]); $currentUser=$st->fetch();
if(!$currentUser){ session_destroy(); header("Location: login.php"); exit; }
