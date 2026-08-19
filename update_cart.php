<?php

require_once "project/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$cart_id = (int)($_GET['id'] ?? 0);
$action = $_GET['action'] ?? '';
$user_id = $_SESSION['user_id'];

if ($cart_id > 0) {
    // Verify this cart item belongs to the logged-in user
    $stmt = $db->prepare("SELECT * FROM cart WHERE id=? AND user_id=?");
    $stmt->bindValue(1, $cart_id);
    $stmt->bindValue(2, $user_id);
    $cart_item = $stmt->execute()->fetchArray(SQLITE3_ASSOC);

    if ($cart_item) {
        if ($action === 'plus') {
            $stmt = $db->prepare("UPDATE cart SET qty = qty + 1 WHERE id=?");
            $stmt->bindValue(1, $cart_id);
            $stmt->execute();
        } elseif ($action === 'minus') {
            if ($cart_item['qty'] <= 1) {
                $stmt = $db->prepare("DELETE FROM cart WHERE id=?");
                $stmt->bindValue(1, $cart_id);
                $stmt->execute();
            } else {
                $stmt = $db->prepare("UPDATE cart SET qty = qty - 1 WHERE id=?");
                $stmt->bindValue(1, $cart_id);
                $stmt->execute();
            }
        }
    }
}

header("Location: cart.php");
exit;