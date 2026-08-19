<?php

require_once "project/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = (int)($_GET['id'] ?? 0);

if($product_id <= 0){
    die("Invalid Product");
}

$existsStmt = $db->prepare("SELECT COUNT(*) FROM products WHERE id=?");
$existsStmt->bindValue(1, $product_id);
$productExists = $existsStmt->execute()->fetchArray(SQLITE3_NUM)[0];
if(!$productExists){
    die("Invalid Product");
}

/* Product પહેલેથી Cart માં છે કે નહીં */

$stmt = $db->prepare("
SELECT id,qty
FROM cart
WHERE user_id=?
AND product_id=?
");

$stmt->bindValue(1,$user_id);
$stmt->bindValue(2,$product_id);

$cart = $stmt->execute()->fetchArray(SQLITE3_ASSOC);

if($cart){

    $stmt = $db->prepare("
    UPDATE cart
    SET qty=qty+1
    WHERE id=?
    ");

    $stmt->bindValue(1,$cart['id']);
    $stmt->execute();

}else{

    $stmt = $db->prepare("
    INSERT INTO cart(user_id,product_id,qty)
    VALUES(?,?,1)
    ");

    $stmt->bindValue(1,$user_id);
    $stmt->bindValue(2,$product_id);

    $stmt->execute();

}

header("Location: cart.php");
exit;

?>