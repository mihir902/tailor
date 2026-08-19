<?php

require_once "project/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ==========================
        LOGIN CHECK
========================== */

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ==========================
        GET CART PRODUCTS
========================== */

$stmt = $db->prepare("
SELECT
    cart.id AS cart_id,
    cart.qty,
    products.*
FROM cart
LEFT JOIN products
ON products.id = cart.product_id
WHERE cart.user_id = ?
ORDER BY cart.id DESC
");

$stmt->bindValue(1, $user_id);

$result = $stmt->execute();

$total = 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Shopping Cart | Paradise Tailors</title>




<link
href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
rel="stylesheet">

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
<style>
    /*==================================================
        PARADISE TAILORS
        PREMIUM SHOPPING CART
        PART 2A
===================================================*/

/*==========================
        ROOT COLORS
===========================*/

:root{

    --primary:#8b5207;
    --secondary:#fdcd8d;
    --accent:#d57a2c;

    --white:#fff;
    --dark:#222;
    --light:#faf7f2;

    --green:#27ae60;
    --red:#e74c3c;

    --shadow:0 8px 25px rgba(0,0,0,.08);

}


/*==========================
        RESET
===========================*/

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

html{
    scroll-behavior:smooth;
    overflow-x:hidden;
}

body{

    background:#f8f6f2;

    color:var(--dark);

    overflow-x:hidden;

}



/*==========================
      MAIN CONTAINER
===========================*/

.cart-container{

    width:95%;

    max-width:1450px;

    margin:40px auto;

}



/*==========================
        HEADER
===========================*/

.cart-header{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin-bottom:35px;

}



.breadcrumb{

    color:#888;

    font-size:14px;

    margin-bottom:10px;

}



.breadcrumb span{

    margin:0 8px;

    color:var(--accent);

}



.cart-header h1{

    font-size:38px;

    font-weight:700;

    color:var(--dark);

    letter-spacing:1px;

}



.cart-count{

    background:linear-gradient(
    135deg,
    var(--primary),
    var(--accent));

    color:#fff;

    padding:16px 28px;

    border-radius:50px;

    font-weight:600;

    display:flex;

    align-items:center;

    gap:10px;

    box-shadow:var(--shadow);

}



/*==========================
      TWO COLUMN GRID
===========================*/

.cart-wrapper{

    display:grid;

    grid-template-columns:
    2fr
    420px;

    gap:30px;

    align-items:start;

}



/*==========================
      PRODUCT LIST
===========================*/

.cart-products{

    display:flex;

    flex-direction:column;

    gap:22px;

}



/*==========================
        CARD
===========================*/

.cart-card{

    background:var(--white);

    border-radius:24px;

    padding:22px;

    display:flex;

    align-items:center;

    gap:25px;

    position:relative;

    overflow:hidden;

    box-shadow:0 15px 40px rgba(0,0,0,.05);

    transition:.35s;

}



.cart-card:hover{

    transform:translateY(-6px);

    box-shadow:

    0 25px 55px rgba(0,0,0,.10);

}



/* GOLD BAR */

.cart-card::before{

    content:"";

    position:absolute;

    left:0;

    top:0;

    width:6px;

    height:100%;

    background:

    linear-gradient(

    180deg,

    var(--primary),

    var(--secondary)

    );

}



/*==========================
        IMAGE
===========================*/

.product-image{

    width:150px;

    flex-shrink:0;

}



.product-image img{

    width:150px;

    height:150px;

    object-fit:cover;

    border-radius:22px;

    background:#fafafa;

    padding:10px;

    transition:.4s;

}



.cart-card:hover img{

    transform:scale(1.06);

}



/*==========================
      PRODUCT DETAILS
===========================*/

.product-details{

    flex:1;

}



.product-details h2{

    font-size:24px;

    font-weight:700;

    margin-bottom:12px;

    color:var(--dark);

}



.product-meta{

    display:flex;

    gap:12px;

    flex-wrap:wrap;

    margin-bottom:15px;

}



.product-meta span{

    background:#faf7f2;

    padding:8px 15px;

    border-radius:30px;

    font-size:13px;

    color:#666;

}



.product-meta b{

    color:var(--primary);

}



/*==========================
          PRICE
===========================*/

.price{

    font-size:32px;

    color:var(--primary);

    font-weight:700;

    margin-bottom:10px;

}



.subtotal{

    color:#777;

    font-size:15px;

}

/*==================================================
        PART 2B
        BUTTONS + SUMMARY + RESPONSIVE
===================================================*/

/*==========================
      QUANTITY BOX
===========================*/

.qty-box{
    display:flex;
    align-items:center;
    gap:15px;
    margin-top:18px;
}

.qty-box a{
    width:42px;
    height:42px;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    text-decoration:none;
    background:linear-gradient(135deg,var(--primary),var(--accent));
    color:#fff;
    transition:.3s;
    box-shadow:0 6px 18px rgba(139,82,7,.18);
}

.qty-box a:hover{
    transform:scale(1.12) rotate(8deg);
}

.qty-box strong{
    min-width:42px;
    text-align:center;
    font-size:20px;
    font-weight:700;
    color:var(--dark);
}

/*==========================
      DELETE BUTTON
===========================*/

.delete-btn{

    position:absolute;

    top:20px;

    right:20px;

    width:42px;

    height:42px;

    border-radius:50%;

    display:flex;

    justify-content:center;

    align-items:center;

    text-decoration:none;

    background:#fff3f3;

    color:var(--red);

    transition:.35s;

}

.delete-btn:hover{

    background:var(--red);

    color:#fff;

    transform:rotate(90deg);

}

/*==========================
      SUMMARY CARD
===========================*/

.summary-card{

    background:#fff;

    border-radius:25px;

    padding:30px;

    position:sticky;

    top:20px;

    box-shadow:0 18px 45px rgba(0,0,0,.08);

}

.summary-card h2{

    font-size:28px;

    margin-bottom:25px;

    color:var(--dark);

}

/*==========================
      SUMMARY ROW
===========================*/

.summary-row{

    display:flex;

    justify-content:space-between;

    align-items:center;

    margin:18px 0;

    color:#666;

    font-size:16px;

}

.summary-row span:last-child{

    font-weight:600;

    color:var(--dark);

}

.discount{

    color:var(--green);

}

.summary-card hr{

    border:none;

    border-top:1px dashed #ddd;

    margin:25px 0;

}

/*==========================
      GRAND TOTAL
===========================*/

.grand-total{

    display:flex;

    justify-content:space-between;

    align-items:center;

    font-size:24px;

    font-weight:700;

    color:var(--primary);

    margin-bottom:25px;

}

/*==========================
      PROMO BOX
===========================*/

.promo-box{

    display:flex;

    margin-bottom:20px;

}

.promo-box input{

    flex:1;

    height:52px;

    border:1px solid #ddd;

    border-radius:15px 0 0 15px;

    padding:0 15px;

    outline:none;

    font-size:15px;

}

.promo-box button{

    width:120px;

    border:none;

    background:linear-gradient(135deg,var(--primary),var(--accent));

    color:#fff;

    border-radius:0 15px 15px 0;

    cursor:pointer;

    font-weight:600;

    transition:.3s;

}

.promo-box button:hover{

    filter:brightness(1.08);

}

/*==========================
      BUTTONS
===========================*/

.checkout-btn,
.continue-btn,
.empty-btn{

    display:flex;

    justify-content:center;

    align-items:center;

    gap:10px;

    width:100%;

    height:55px;

    border-radius:15px;

    text-decoration:none;

    margin-top:15px;

    font-weight:600;

    transition:.35s;

}

.checkout-btn{

    background:linear-gradient(135deg,var(--green),#3ac76e);

    color:#fff;

}

.continue-btn{

    background:linear-gradient(135deg,var(--primary),var(--accent));

    color:#fff;

}

.empty-btn{

    background:linear-gradient(135deg,var(--red),#ff5d5d);

    color:#fff;

}

.checkout-btn:hover,
.continue-btn:hover,
.empty-btn:hover{

    transform:translateY(-4px);

    box-shadow:0 12px 30px rgba(0,0,0,.15);

}

/*==========================
      EMPTY CART
===========================*/

.empty-cart{

    text-align:center;

    padding:40px 20px;

}

.empty-cart i{

    font-size:70px;

    color:var(--secondary);

    margin-bottom:20px;

}

.empty-cart h3{

    font-size:28px;

    margin-bottom:10px;

}

.empty-cart p{

    color:#777;

    line-height:1.8;

    margin-bottom:20px;

}

/*==========================
      RESPONSIVE
===========================*/

@media(max-width:991px){

.cart-wrapper{

    grid-template-columns:1fr;

}

.summary-card{

    position:relative;

}

}

@media(max-width:768px){

.cart-header{

    flex-direction:column;

    align-items:flex-start;

    gap:20px;

}

.cart-card{

    flex-direction:column;

    text-align:center;

}

.product-image{

    width:100%;

}

.product-image img{

    width:180px;

    height:180px;

}

.product-meta{

    justify-content:center;

}

.qty-box{

    justify-content:center;

}

.delete-btn{

    position:absolute;

    top:15px;

    right:15px;

}

}

@media(max-width:500px){

.cart-header h1{

    font-size:28px;

}

.price{

    font-size:26px;

}

.summary-card{

    padding:20px;

}

.promo-box{

    flex-direction:column;

}

.promo-box input{

    width:100%;

    border-radius:12px;

    margin-bottom:10px;

}

.promo-box button{

    width:100%;

    border-radius:12px;

    height:50px;

}

}


/*==================================================
        PART 3
        LUXURY EFFECT
===================================================*/


/*==============================
        PAGE BACKGROUND
===============================*/

body{

    background:
    radial-gradient(circle at top left,#fff,#faf7f2,#f7f1e7);

    min-height:100vh;

}



/*==============================
      FLOATING LIGHTS
===============================*/

body::before{

    content:"";

    position:fixed;

    width:500px;

    height:500px;

    border-radius:50%;

    background:
    rgba(253,205,141,.18);

    filter:blur(100px);

    top:-180px;

    left:-180px;

    z-index:-1;

}


body::after{

    content:"";

    position:fixed;

    width:400px;

    height:400px;

    border-radius:50%;

    background:
    rgba(213,122,44,.12);

    filter:blur(120px);

    bottom:-180px;

    right:-180px;

    z-index:-1;

}



/*==============================
        GLASS CARD
===============================*/

.cart-card,
.summary-card{

    backdrop-filter:blur(15px);

    -webkit-backdrop-filter:blur(15px);

}



/*==============================
        CARD SHINE
===============================*/

.cart-card{

    overflow:hidden;

}

.cart-card::after{

    content:"";

    position:absolute;

    top:0;

    left:-150%;

    width:80px;

    height:100%;

    background:

    rgba(255,255,255,.35);

    transform:skewX(-25deg);

    transition:1s;

}

.cart-card:hover::after{

    left:130%;

}



/*==============================
      IMAGE ANIMATION
===============================*/

.product-image img{

    animation:imageFloat 5s ease-in-out infinite;

}

@keyframes imageFloat{

0%{

transform:translateY(0);

}

50%{

transform:translateY(-8px);

}

100%{

transform:translateY(0);

}

}



/*==============================
        BUTTON SHINE
===============================*/

.checkout-btn,
.continue-btn,
.empty-btn{

    position:relative;

    overflow:hidden;

}

.checkout-btn::before,
.continue-btn::before,
.empty-btn::before{

    content:"";

    position:absolute;

    top:0;

    left:-120%;

    width:70px;

    height:100%;

    background:

    rgba(255,255,255,.35);

    transform:skewX(-25deg);

    transition:.8s;

}

.checkout-btn:hover::before,
.continue-btn:hover::before,
.empty-btn:hover::before{

    left:140%;

}



/*==============================
      SUMMARY ANIMATION
===============================*/

.summary-card{

    animation:summaryShow .7s ease;

}

@keyframes summaryShow{

from{

opacity:0;

transform:translateX(50px);

}

to{

opacity:1;

transform:translateX(0);

}

}



/*==============================
      CARD ENTRY
===============================*/

.cart-card{

    animation:cardShow .5s ease;

}

@keyframes cardShow{

from{

opacity:0;

transform:translateY(30px);

}

to{

opacity:1;

transform:translateY(0);

}

}



/*==============================
      SCROLLBAR
===============================*/

::-webkit-scrollbar{

width:10px;

}

::-webkit-scrollbar-track{

background:#f3efe8;

}

::-webkit-scrollbar-thumb{

background:

linear-gradient(

180deg,

var(--primary),

var(--accent)

);

border-radius:30px;

}



/*==============================
      PRICE EFFECT
===============================*/

.price{

    background:

    linear-gradient(

    90deg,

    var(--primary),

    var(--accent)

    );

    -webkit-background-clip:text;

    -webkit-text-fill-color:transparent;

}



/*==============================
      HOVER ICON
===============================*/

.delete-btn i{

transition:.35s;

}

.delete-btn:hover i{

transform:scale(1.25);

}



/*==============================
      QTY BUTTON
===============================*/

.qty-box a{

box-shadow:

0 10px 25px rgba(139,82,7,.18);

}

.qty-box a:active{

transform:scale(.92);

}



/*==============================
      PROMO INPUT
===============================*/

.promo-box input:focus{

border-color:var(--primary);

box-shadow:

0 0 0 4px rgba(139,82,7,.08);

}



/*==============================
      GRAND TOTAL
===============================*/

.grand-total{

padding:18px;

background:

linear-gradient(

135deg,

#fff8ef,

#fff

);

border-radius:16px;

}



/*==============================
      MOBILE EFFECT
===============================*/

@media(max-width:768px){

.cart-card{

padding:18px;

}

.summary-card{

margin-top:25px;

}

}
</style>

</head>

<body>

<?php include "navbar.php"; ?>

<div class="cart-container">

    <!-- PAGE TITLE -->

    <div class="cart-header">

        <div>

            <div class="breadcrumb">

                Home
                <span>/</span>
                Cart

            </div>

            <h1>

                YOUR SHOPPING CART

            </h1>

        </div>

        <div class="cart-count">

            <i class="fa-solid fa-cart-shopping"></i>

            My Cart

        </div>

    </div>



    <div class="cart-wrapper">




        <!-- ======================
                LEFT SIDE
        ======================= -->

        <div class="cart-products">

<?php

while($row=$result->fetchArray(SQLITE3_ASSOC)){

$sub=$row['price']*$row['qty'];

$total += $sub;

?>



<div class="cart-card">




<div class="product-image">

<img
src="assets/images/products/<?=htmlspecialchars($row['image'])?>"
alt="<?=htmlspecialchars($row['name'])?>">

</div>





<div class="product-details">

<h2>

<?=htmlspecialchars($row['name'])?>

</h2>



<div class="product-meta">

<?php

if(!empty($row['size'])){

?>

<span>

Size :

<b>

<?=htmlspecialchars($row['size'])?>

</b>

</span>

<?php

}

?>



<?php

if(!empty($row['color'])){

?>

<span>

Color :

<b>

<?=htmlspecialchars($row['color'])?>

</b>

</span>

<?php

}

?>

</div>



<div class="price">

₹<?=number_format($row['price'])?>

</div>



<div class="subtotal">

Subtotal :

₹<?=number_format($sub)?>

</div>





<div class="qty-box">

<a
href="update_cart.php?id=<?=$row['cart_id']?>&action=minus">

<i class="fa-solid fa-minus"></i>

</a>



<strong>

<?=$row['qty']?>

</strong>



<a
href="update_cart.php?id=<?=$row['cart_id']?>&action=plus">

<i class="fa-solid fa-plus"></i>

</a>

</div>

</div>





<a
class="delete-btn"
href="remove_cart.php?id=<?=$row['cart_id']?>">

<i class="fa-solid fa-trash"></i>

</a>

</div>

<?php

}

?>

        </div>
        <!-- END CART PRODUCTS -->


        <!-- =========================
                ORDER SUMMARY
        ========================== -->

        <div class="cart-summary">

            <div class="summary-card">

                <h2>
                    Order Summary
                </h2>

                <div class="summary-row">

                    <span>

                        Total Products

                    </span>

                    <span>

                        <?php
                        $count = $db->querySingle("
                        SELECT COUNT(*)
                        FROM cart
                        WHERE user_id='$user_id'
                        ");

                        echo $count;
                        ?>

                    </span>

                </div>



                <div class="summary-row">

                    <span>

                        Subtotal

                    </span>

                    <span>

                        ₹<?=number_format($total,2)?>

                    </span>

                </div>



                <?php

                $discount = 0;

                ?>



                <div class="summary-row">

                    <span>

                        Discount

                    </span>

                    <span class="discount">

                        - ₹<?=number_format($discount,2)?>

                    </span>

                </div>



                <?php

                if($total>0){

                    $delivery = 50;

                }else{

                    $delivery = 0;

                }

                ?>



                <div class="summary-row">

                    <span>

                        Delivery

                    </span>

                    <span>

                        ₹<?=number_format($delivery,2)?>

                    </span>

                </div>



                <hr>



                <?php

                $grand = $total - $discount + $delivery;

                ?>



                <div class="grand-total">

                    <span>

                        Grand Total

                    </span>

                    <span>

                        ₹<?=number_format($grand,2)?>

                    </span>

                </div>



                <!-- PROMO -->

                <form class="promo-box">

                    <input
                    type="text"
                    placeholder="Promo Code">

                    <button>

                        Apply

                    </button>

                </form>



                <?php

                if($total>0){

                ?>



                <a
                href="checkout.php"
                class="checkout-btn">

                    <i class="fa-solid fa-credit-card"></i>

                    Proceed To Checkout

                </a>



                <a
                href="service.php?service=shopping"
                class="continue-btn">

                    <i class="fa-solid fa-bag-shopping"></i>

                    Continue Shopping

                </a>



                <a
                href="empty_cart.php"
                class="empty-btn">

                    <i class="fa-solid fa-trash"></i>

                    Empty Cart

                </a>

                <?php

                }else{

                ?>



                <div class="empty-cart">

                    <i class="fa-solid fa-cart-shopping"></i>

                    <h3>

                        Your Cart Is Empty

                    </h3>

                    <p>

                        Looks like you haven't added
                        any products yet.

                    </p>



                    <a
                    href="service.php?service=shopping"
                    class="continue-btn">

                        Start Shopping

                    </a>

                </div>

                <?php

                }

                ?>

            </div>

        </div>

    </div>

</div>

<?php include "footer.php"; ?>

</body>

</html>