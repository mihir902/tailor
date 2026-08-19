<?php

require_once __DIR__ . "/project/db.php";

$id = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bindValue(1, $id, SQLITE3_INTEGER);

$result  = $stmt->execute();
$product = $result ? $result->fetchArray(SQLITE3_ASSOC) : false;

if (!$product) {
    die("Product Not Found");
}

/* ==============================
   RELATED PRODUCTS
============================== */

$stmt = $db->prepare("
    SELECT *
    FROM products
    WHERE category_id = ?
    AND id != ?
    ORDER BY id DESC
");

$stmt->bindValue(1, $product['category_id'], SQLITE3_INTEGER);
$stmt->bindValue(2, $product['id'], SQLITE3_INTEGER);

$related = $stmt->execute();

$imageName = basename($product['image']);
$productImage = "assets/images/products/" . $imageName;

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<meta name="theme-color"
      content="#a45d12">

<title>
<?= htmlspecialchars($product['name']) ?> | Paradise Tailors
</title>

<style>

/* =====================================================
   PARADISE TAILORS
   PRODUCT DETAILS
   COMPACT • COLORFUL • RESPONSIVE
===================================================== */

:root{

    --gold:#a45d12;
    --gold-light:#f6c978;
    --orange:#e88935;
    --cream:#fff8ed;

    --dark:#24201c;
    --text:#5c554e;
    --white:#fff;

    --border:#f0dfc6;

    --shadow:
        0 12px 35px rgba(74,43,12,.10);

    --shadow-hover:
        0 20px 45px rgba(74,43,12,.17);

}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

html{
    scroll-behavior:smooth;
}

body{

    font-family:
        "Segoe UI",
        Arial,
        sans-serif;

    background:
        linear-gradient(
            180deg,
            #fff,
            #fffaf2 45%,
            #fff 100%
        );

    color:var(--dark);

    overflow-x:hidden;

}


/* =====================================================
   CONTAINER
===================================================== */

.container{

    width:min(94%,1200px);

    margin:30px auto 60px;

}


/* =====================================================
   PRODUCT
===================================================== */

.product{

    display:grid;

    grid-template-columns:
        minmax(280px, .9fr)
        minmax(280px, 1fr);

    gap:35px;

    align-items:center;

    padding:28px;

    background:
        rgba(255,255,255,.96);

    border:
        1px solid rgba(164,93,18,.12);

    border-radius:24px;

    box-shadow:var(--shadow);

    position:relative;

    overflow:hidden;

}


/* TOP GOLD LINE */

.product::before{

    content:"";

    position:absolute;

    top:0;
    left:0;

    width:100%;
    height:4px;

    background:
        linear-gradient(
            90deg,
            var(--gold),
            var(--gold-light),
            var(--orange),
            var(--gold)
        );

}


/* =====================================================
   IMAGE SIDE
===================================================== */

.left{

    min-width:0;

    display:flex;

    align-items:center;

    justify-content:center;

    position:relative;

    padding:8px;

}


/* SOFT GLOW */

.left::before{

    content:"";

    position:absolute;

    width:260px;
    height:260px;

    border-radius:50%;

    background:
        radial-gradient(
            circle,
            rgba(246,201,120,.35),
            transparent 68%
        );

    pointer-events:none;

}


/* PRODUCT IMAGE */

.left img{

    width:100%;

    max-width:410px;

    max-height:520px;

    object-fit:cover;

    border-radius:20px;

    position:relative;

    z-index:1;

    box-shadow:
        0 15px 35px
        rgba(0,0,0,.14);

    transition:
        transform .4s ease,
        box-shadow .4s ease;

}


/* IMAGE HOVER */

.left img:hover{

    transform:
        translateY(-5px)
        scale(1.015);

    box-shadow:
        0 22px 45px
        rgba(0,0,0,.18);

}


/* =====================================================
   CONTENT SIDE
===================================================== */

.right{

    min-width:0;

}


/* SMALL LABEL */

.right::before{

    content:"PARADISE TAILORS";

    display:inline-flex;

    align-items:center;

    padding:6px 12px;

    margin-bottom:10px;

    border-radius:30px;

    background:
        #fff4df;

    border:
        1px solid #f1d29e;

    color:var(--gold);

    font-size:10px;

    font-weight:800;

    letter-spacing:1.3px;

}


/* TITLE */

.right h1{

    font-size:
        clamp(28px,4vw,42px);

    line-height:1.12;

    font-weight:800;

    color:var(--dark);

    margin-bottom:10px;

}


/* TITLE LINE */

.right h1::after{

    content:"";

    display:block;

    width:55px;

    height:4px;

    margin-top:10px;

    border-radius:20px;

    background:
        linear-gradient(
            90deg,
            var(--gold),
            var(--gold-light)
        );

}


/* =====================================================
   PRICE
===================================================== */

.price{

    display:inline-flex;

    align-items:center;

    margin:
        12px 0 16px;

    padding:
        8px 16px;

    border-radius:30px;

    background:
        linear-gradient(
            135deg,
            var(--gold),
            var(--orange)
        );

    color:#fff;

    font-size:22px;

    font-weight:800;

    line-height:1;

    box-shadow:
        0 8px 20px
        rgba(164,93,18,.20);

}


/* =====================================================
   DESCRIPTION
===================================================== */

.desc{

    max-width:620px;

    color:var(--text);

    font-size:15px;

    line-height:1.75;

    margin-bottom:20px;

}


/* =====================================================
   FEATURES
===================================================== */

.product-features{

    display:flex;

    flex-wrap:wrap;

    gap:7px;

    margin-bottom:20px;

}

.feature{

    padding:
        7px 11px;

    border-radius:20px;

    background:#fff8eb;

    border:
        1px solid #f0d7ac;

    color:var(--gold);

    font-size:11px;

    font-weight:700;

}


/* =====================================================
   BUY BUTTON
===================================================== */

.buy{

    display:inline-flex;

    align-items:center;

    justify-content:center;

    gap:8px;

    min-width:190px;

    min-height:48px;

    padding:
        0 22px;

    text-decoration:none;

    border-radius:14px;

    color:#fff;

    font-size:15px;

    font-weight:750;

    background:
        linear-gradient(
            135deg,
            var(--gold),
            var(--orange)
        );

    box-shadow:
        0 10px 25px
        rgba(164,93,18,.25);

    transition:
        transform .25s ease,
        box-shadow .25s ease;

    position:relative;

    overflow:hidden;

}


/* BUTTON SHINE */

.buy::before{

    content:"";

    position:absolute;

    top:0;
    left:-100%;

    width:70%;
    height:100%;

    background:
        linear-gradient(
            90deg,
            transparent,
            rgba(255,255,255,.35),
            transparent
        );

    transform:
        skewX(-20deg);

    transition:.55s;

}

.buy:hover::before{
    left:130%;
}

.buy:hover{

    transform:
        translateY(-3px);

    box-shadow:
        0 15px 32px
        rgba(164,93,18,.32);

}

.buy:active{
    transform:scale(.97);
}


/* =====================================================
   RELATED TITLE
===================================================== */

h2{

    text-align:center;

    font-size:
        clamp(26px,4vw,36px);

    font-weight:800;

    color:var(--dark);

    margin:
        55px 0 25px;

}

h2 span{

    color:var(--gold);

}

h2::after{

    content:"";

    display:block;

    width:65px;

    height:4px;

    margin:9px auto 0;

    border-radius:20px;

    background:
        linear-gradient(
            90deg,
            var(--gold),
            var(--gold-light)
        );

}


/* =====================================================
   RELATED GRID
===================================================== */

.grid{

    display:grid;

    grid-template-columns:
        repeat(
            auto-fit,
            minmax(210px,1fr)
        );

    gap:18px;

}


/* =====================================================
   PRODUCT CARD
===================================================== */

.card{

    display:block;

    background:#fff;

    color:var(--dark);

    text-decoration:none;

    border-radius:18px;

    overflow:hidden;

    border:
        1px solid #f0e5d7;

    box-shadow:
        0 8px 25px
        rgba(0,0,0,.07);

    position:relative;

    transition:
        transform .3s ease,
        box-shadow .3s ease;

}

.card:hover{

    transform:
        translateY(-7px);

    box-shadow:
        var(--shadow-hover);

}


/* =====================================================
   CARD IMAGE
===================================================== */

.card-image{

    position:relative;

    overflow:hidden;

    background:#faf5ed;

}

.card img{

    display:block;

    width:100%;

    height:250px;

    object-fit:cover;

    transition:
        transform .5s ease;

}

.card:hover img{

    transform:
        scale(1.06);

}


/* CARD BADGE */

.card-badge{

    position:absolute;

    top:10px;
    left:10px;

    padding:
        5px 9px;

    border-radius:20px;

    background:
        rgba(255,255,255,.94);

    color:var(--gold);

    font-size:9px;

    font-weight:800;

    letter-spacing:.5px;

    z-index:2;

}


/* =====================================================
   CARD INFO
===================================================== */

.info{

    padding:15px;

}


/* CARD TITLE */

.info h3{

    font-size:18px;

    font-weight:750;

    margin-bottom:8px;

    white-space:nowrap;

    overflow:hidden;

    text-overflow:ellipsis;

    transition:.25s;

}

.card:hover .info h3{
    color:var(--gold);
}


/* =====================================================
   RATING
===================================================== */

.rating{

    display:flex;

    align-items:center;

    gap:6px;

    margin-bottom:10px;

    color:#f3a900;

    font-size:13px;

}

.rating span{

    color:#8b8177;

    font-size:11px;

}


/* =====================================================
   CARD PRICE
===================================================== */

.info .price{

    margin:0;

    padding:
        7px 12px;

    font-size:16px;

    border-radius:20px;

    box-shadow:none;

}


/* =====================================================
   VIEW ARROW
===================================================== */

.card-view{

    display:flex;

    align-items:center;

    justify-content:space-between;

    margin-top:12px;

    padding-top:10px;

    border-top:
        1px solid #f1e8dc;

    color:var(--gold);

    font-size:11px;

    font-weight:750;

}

.card-view span:last-child{

    width:25px;
    height:25px;

    display:grid;

    place-items:center;

    border-radius:50%;

    background:#fff4df;

    transition:.25s;

}

.card:hover .card-view span:last-child{

    background:var(--gold);

    color:#fff;

    transform:
        translateX(3px);

}


/* =====================================================
   EMPTY RELATED
===================================================== */

.empty{

    grid-column:1/-1;

    text-align:center;

    padding:30px;

    border-radius:16px;

    background:#fff;

    color:#777;

    border:
        1px solid var(--border);

}


/* =====================================================
   TABLET
===================================================== */

@media(max-width:900px){

    .container{

        width:min(94%,700px);

        margin-top:22px;

    }

    .product{

        grid-template-columns:1fr;

        gap:24px;

        padding:22px;

    }

    .left img{

        max-width:360px;

        max-height:470px;

    }

    .right{

        text-align:center;

    }

    .right h1::after{

        margin-left:auto;
        margin-right:auto;

    }

    .desc{

        margin-left:auto;
        margin-right:auto;

        text-align:center;

    }

    .buy{

        width:100%;

    }

    .product-features{

        justify-content:center;

    }

}


/* =====================================================
   MOBILE
===================================================== */

@media(max-width:600px){

    .container{

        width:94%;

        margin:
            15px auto 35px;

    }

    .product{

        padding:15px;

        gap:18px;

        border-radius:18px;

    }

    .left{

        padding:3px;

    }

    .left::before{

        width:210px;
        height:210px;

    }

    .left img{

        width:100%;

        max-width:330px;

        max-height:420px;

        border-radius:15px;

    }

    .right h1{

        font-size:28px;

    }

    .price{

        font-size:19px;

        padding:
            8px 14px;

    }

    .desc{

        font-size:14px;

        line-height:1.65;

        text-align:center;

        margin-bottom:16px;

    }

    .feature{

        font-size:10px;

        padding:
            6px 9px;

    }

    .buy{

        min-height:46px;

        font-size:14px;

        border-radius:12px;

    }

    h2{

        margin:
            38px 0 18px;

        font-size:27px;

    }

    .grid{

        grid-template-columns:
            repeat(2,1fr);

        gap:10px;

    }

    .card{

        border-radius:13px;

    }

    .card img{

        height:190px;

    }

    .info{

        padding:10px;

    }

    .info h3{

        font-size:14px;

        margin-bottom:6px;

    }

    .rating{

        font-size:10px;

        gap:3px;

        margin-bottom:7px;

    }

    .rating span{

        font-size:9px;

    }

    .info .price{

        font-size:13px;

        padding:
            6px 9px;

    }

    .card-view{

        margin-top:8px;

        padding-top:7px;

        font-size:9px;

    }

    .card-view span:last-child{

        width:22px;
        height:22px;

    }

}


/* =====================================================
   VERY SMALL MOBILE
===================================================== */

@media(max-width:360px){

    .grid{

        grid-template-columns:
            repeat(2,1fr);

        gap:8px;

    }

    .card img{

        height:165px;

    }

    .info{

        padding:8px;

    }

    .info h3{

        font-size:13px;

    }

    .info .price{

        font-size:12px;

    }

    .card-view{

        font-size:8px;

    }

}


/* =====================================================
   REDUCED MOTION
===================================================== */

@media(prefers-reduced-motion:reduce){

    *,
    *::before,
    *::after{

        animation:none !important;

        transition:none !important;

        scroll-behavior:auto !important;

    }

}

</style>

</head>


<body>


<?php include "navbar.php"; ?>


<main class="container">


    <!-- ==========================================
         MAIN PRODUCT
    =========================================== -->

    <section class="product">


        <!-- IMAGE -->

        <div class="left">

            <img
                src="<?= htmlspecialchars($productImage, ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                loading="eager">

        </div>


        <!-- CONTENT -->

        <div class="right">


            <h1>
                <?= htmlspecialchars(
                    $product['name'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </h1>


            <div class="price">

                ₹ <?= number_format(
                    (float)$product['price'],
                    2
                ) ?>

            </div>


            <div class="desc">

                <?= nl2br(
                    htmlspecialchars(
                        $product['description'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    )
                ) ?>

            </div>


            <!-- FEATURES -->

            <div class="product-features">

                <span class="feature">
                    ✓ Premium Quality
                </span>

                <span class="feature">
                    ✓ Perfect Fitting
                </span>

                <span class="feature">
                    ✓ Expert Craftsmanship
                </span>

            </div>


            <!-- BUTTON -->

            <a
                class="buy"
                href="add_to_cart.php?id=<?= (int)$product['id'] ?>">

                <?= (
                    ($product['service'] ?? '') === 'shopping'
                )
                    ? '🛒 Add To Cart'
                    : '✦ Book Now'
                ?>

            </a>

        </div>

    </section>


    <!-- ==========================================
         RELATED PRODUCTS
    =========================================== -->

    <h2>
        Related <span>Products</span>
    </h2>


    <div class="grid">


        <?php

        $hasRelated = false;

        while (
            $row = $related->fetchArray(SQLITE3_ASSOC)
        ):

            $hasRelated = true;

            $rowImage =
                "assets/images/products/" .
                basename($row['image']);

        ?>

            <a
                class="card"
                href="product.php?id=<?= (int)$row['id'] ?>">


                <div class="card-image">


                    <span class="card-badge">
                        PARADISE
                    </span>


                    <img
                        src="<?= htmlspecialchars(
                            $rowImage,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        alt="<?= htmlspecialchars(
                            $row['name'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        loading="lazy">


                </div>


                <div class="info">


                    <h3>
                        <?= htmlspecialchars(
                            $row['name'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </h3>


                    <div class="rating">

                        <span>
                            ★★★★★
                        </span>

                        <span>
                            5.0
                        </span>

                    </div>


                    <div class="price">

                        ₹ <?= number_format(
                            (float)$row['price'],
                            2
                        ) ?>

                    </div>


                    <div class="card-view">

                        <span>
                            View Product
                        </span>

                        <span>
                            →
                        </span>

                    </div>


                </div>


            </a>


        <?php endwhile; ?>


        <?php if (!$hasRelated): ?>

            <div class="empty">

                No related products available.

            </div>

        <?php endif; ?>


    </div>


</main>


</body>

</html>