<?php

require_once "project/db.php";

if(!isset($_SESSION['user_id'])){

header("Location: login.php");

exit;

}

$id=(int)($_GET['id'] ?? 0);

// Scope the delete to the logged-in user's own cart row - without the
// user_id check here, any logged-in user could delete another user's
// cart item just by guessing/incrementing the id (IDOR).
$stmt=$db->prepare("

DELETE FROM cart

WHERE id=? AND user_id=?

");

$stmt->bindValue(1,$id);
$stmt->bindValue(2,$_SESSION['user_id']);

$stmt->execute();

header("Location: cart.php");

exit;

?>