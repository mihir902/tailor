<?php

require_once "project/db.php";
require_once "project/functions.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id=$_SESSION['user_id'];
$error = "";

/* User information */
$stmt=$db->prepare("SELECT * FROM users WHERE id=?");
$stmt->bindValue(1,$user_id);
$user=$stmt->execute()->fetchArray(SQLITE3_ASSOC);

/* Cart */
$stmt=$db->prepare("
SELECT
cart.product_id,
cart.qty,
products.service,
products.name,
products.price
FROM cart
LEFT JOIN products
ON products.id=cart.product_id
WHERE cart.user_id=?
");

$stmt->bindValue(1,$user_id);
$cart=$stmt->execute();

if($_SERVER['REQUEST_METHOD']=="POST"){

    require_csrf();

    $fullname=trim($_POST['fullname'] ?? '');
    $email=trim($_POST['email'] ?? '');
    $mobile=trim($_POST['mobile'] ?? '');
    $city=trim($_POST['city'] ?? '');
    $requirement=trim($_POST['requirement'] ?? '');

    $checkoutError = "";
    if(empty($fullname) || empty($mobile) || empty($city)){
        $checkoutError = "Please fill in your name, mobile number, and city.";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $checkoutError = "Please enter a valid email address.";
    } elseif(!preg_match('/^[0-9+\-\s]{7,15}$/', $mobile)){
        $checkoutError = "Please enter a valid mobile number.";
    }

    if($checkoutError !== ""){
        $error = $checkoutError;
    } else {

    /* Re-fetch Cart Items */
    $stmt=$db->prepare("
    SELECT
    cart.product_id,
    cart.qty,
    products.service,
    products.name,
    products.price
    FROM cart
    LEFT JOIN products
    ON products.id=cart.product_id
    WHERE cart.user_id=?
    ");

    $stmt->bindValue(1,$user_id);
    $items=$stmt->execute();

    while($row=$items->fetchArray(SQLITE3_ASSOC)){

        $orderNo="ORD".date("YmdHis").rand(100,999);

        /* Order Save */
        $insert=$db->prepare("
        INSERT INTO orders
        (
            order_no,
            user_id,
            product_id,
            service,
            price,
            fullname,
            email,
            mobile,
            city,
            requirement,
            status
        )
        VALUES
        (?,?,?,?,?,?,?,?,?,?,?)
        ");

        $insert->bindValue(1,$orderNo);
        $insert->bindValue(2,$user_id);
        $insert->bindValue(3,$row['product_id']);
        $insert->bindValue(4,$row['service']);
        $insert->bindValue(5,$row['price']);
        $insert->bindValue(6,$fullname);
        $insert->bindValue(7,$email);
        $insert->bindValue(8,$mobile);
        $insert->bindValue(9,$city);
        $insert->bindValue(10,$requirement);
        $insert->bindValue(11,1); // step 1 (Booked)

        $insert->execute();

        $order_id=$db->lastInsertRowID();

        /* Tracking */
        $track=$db->prepare("
        INSERT INTO order_tracking
        (
            order_id,
            service,
            step
        )
        VALUES
        (?,?,1)
        ");

        $track->bindValue(1,$order_id);
        $track->bindValue(2,$row['service']);
        $track->execute();

    }

    /* Cart Empty */
    $delete=$db->prepare("
    DELETE FROM cart
    WHERE user_id=?
    ");

    $delete->bindValue(1,$user_id);
    $delete->execute();

    header("Location: profile.php");
    exit;

    } // end input-validation else

}

?>


<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Checkout</title>

<style>
/*====================================
        PARADISE CHECKOUT
            PART 1
====================================*/

:root{

    --primary:#8b5207;
    --secondary:#fdcd8d;
    --accent:#d57a2c;

    --white:#ffffff;
    --light:#faf7f2;
    --dark:#222;

    --green:#27ae60;
    --red:#e74c3c;

    --shadow:0 10px 30px rgba(0,0,0,.08);

}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{

    background:#f8f5ef;

    color:var(--dark);

}

/*==========================
        MAIN BOX
==========================*/

.box{

    width:92%;

    max-width:620px;

    margin:35px auto;

    background:var(--white);

    border-radius:18px;

    padding:28px;

    box-shadow:var(--shadow);

    border:1px solid #f1e4cf;

}

/*==========================
        TITLE
==========================*/

.box h2{

    font-size:26px;

    font-weight:700;

    color:var(--primary);

    margin-bottom:22px;

    position:relative;

}

.box h2::after{

    content:"";

    width:55px;

    height:3px;

    border-radius:20px;

    background:var(--secondary);

    display:block;

    margin-top:8px;

}

/*==========================
        FORM
==========================*/

form{

    display:flex;

    flex-direction:column;

    gap:16px;

}/*====================================
        PARADISE CHECKOUT
            PART 2
====================================*/

/* INPUT & TEXTAREA */

input,
textarea{

    width:100%;

    height:48px;

    padding:0 16px;

    border:1.5px solid #e8dcc8;

    border-radius:12px;

    background:#fffdf9;

    color:var(--dark);

    font-size:15px;

    outline:none;

    transition:.30s;

}

/* TEXTAREA */

textarea{

    min-height:110px;

    padding:15px 16px;

    resize:vertical;

    line-height:1.6;

}

/* PLACEHOLDER */

input::placeholder,
textarea::placeholder{

    color:#9c9388;

}

/* HOVER */

input:hover,
textarea:hover{

    border-color:var(--secondary);

    background:#fff;

}

/* FOCUS */

input:focus,
textarea:focus{

    border-color:var(--primary);

    background:#fff;

    box-shadow:

    0 0 0 4px rgba(139,82,7,.08);

}

/* REQUIRED */

input:required{

    border-left:3px solid var(--secondary);

}

/* LABEL (Future Use) */

label{

    display:block;

    font-size:14px;

    font-weight:600;

    color:#555;

    margin-bottom:6px;

}

/* INPUT ANIMATION */

input,
textarea{

    transition:

    border .3s,

    box-shadow .3s,

    background .3s,

    transform .25s;

}

input:focus,
textarea:focus{

    transform:translateY(-2px);

}

/* AUTOFILL FIX */

input:-webkit-autofill{

    -webkit-box-shadow:0 0 0 1000px #fff inset;

    -webkit-text-fill-color:#222;

}

/* SCROLLBAR */

textarea::-webkit-scrollbar{

    width:6px;

}

textarea::-webkit-scrollbar-thumb{

    background:var(--accent);

    border-radius:20px;

}

textarea::-webkit-scrollbar-track{

    background:#f3f3f3;

}/*====================================
        PARADISE CHECKOUT
            PART 3
====================================*/

/* BUTTON */

button{

    width:100%;

    height:50px;

    border:none;

    border-radius:12px;

    background:linear-gradient(
    135deg,
    var(--primary),
    var(--accent));

    color:#fff;

    font-size:16px;

    font-weight:600;

    cursor:pointer;

    transition:.35s;

    box-shadow:
    0 8px 20px rgba(139,82,7,.18);

}

/* BUTTON HOVER */

button:hover{

    transform:translateY(-2px);

    background:linear-gradient(
    135deg,
    #6f4105,
    var(--primary));

    box-shadow:
    0 15px 30px rgba(139,82,7,.28);

}

/* BUTTON CLICK */

button:active{

    transform:scale(.98);

}

/* FORM ANIMATION */

.box{

    animation:fadeUp .5s ease;

}

@keyframes fadeUp{

    from{

        opacity:0;
        transform:translateY(25px);

    }

    to{

        opacity:1;
        transform:translateY(0);

    }

}

/* INPUT ANIMATION */

input,
textarea{

    animation:fadeInput .5s ease;

}

@keyframes fadeInput{

    from{

        opacity:0;
        transform:translateY(10px);

    }

    to{

        opacity:1;
        transform:translateY(0);

    }

}

/* TITLE EFFECT */

.box h2{

    letter-spacing:.5px;

}

/* BOX HOVER */

.box:hover{

    box-shadow:

    0 18px 40px rgba(0,0,0,.10);

}

/* SCROLLBAR */

::-webkit-scrollbar{

    width:8px;

}

::-webkit-scrollbar-thumb{

    background:linear-gradient(
    var(--primary),
    var(--accent));

    border-radius:20px;

}

::-webkit-scrollbar-track{

    background:#f5f5f5;

}

/* MOBILE */

@media(max-width:768px){

.box{

    width:95%;

    padding:22px;

    margin:20px auto;

}

.box h2{

    font-size:22px;

}

input,
textarea{

    font-size:14px;

}

button{

    height:48px;

    font-size:15px;

}

}

@media(max-width:480px){

.box{

    border-radius:15px;

    padding:18px;

}

input,
textarea{

    border-radius:10px;

}

button{

    border-radius:10px;

}

}
</style>

</head>

<body>
<?php include "navbar.php"; ?>

<div class="box">

<h2>Checkout</h2>

<?php if($error != ""): ?>
    <div style="background:#ffe5e5;color:#d63031;border-left:5px solid #d63031;border-radius:10px;padding:12px 15px;margin-bottom:16px;font-weight:600;">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<form method="post">

<?= csrf_field() ?>

<input
type="text"
name="fullname"
placeholder="Full Name"
value="<?=htmlspecialchars($user['username'] ?? '')?>"
required>

<input
type="email"
name="email"
placeholder="Email"
value="<?=htmlspecialchars($user['email'] ?? '')?>"
required>

<input
type="text"
name="mobile"
placeholder="Mobile"
value="<?=htmlspecialchars($user['mobile'] ?? '')?>"
required>

<input
type="text"
name="city"
placeholder="City"
value="<?=htmlspecialchars($user['city'] ?? '')?>">

<textarea
name="requirement"
placeholder="Requirement (e.g., specific measurements, design instructions)"></textarea>

<button>

Place Order

</button>

</form>

</div>

</body>

</html>