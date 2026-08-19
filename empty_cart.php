<?php

require_once "project/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location:login.php");
    exit;
}

$stmt=$db->prepare("DELETE FROM cart WHERE user_id=?");
$stmt->bindValue(1,$_SESSION['user_id']);
$stmt->execute();

header("Location:cart.php");
exit;

?>