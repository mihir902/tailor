```php
<?php

require_once "project/db.php";

/* =========================================================
   CATEGORY ID
========================================================= */

$category_id = (int)($_GET['category'] ?? 0);


/* =========================================================
   FETCH CATEGORY
========================================================= */

$stmt = $db->prepare("
    SELECT *
    FROM categories
    WHERE id = ?
");

$stmt->bindValue(1, $category_id);

$category = $stmt->execute()->fetchArray(SQLITE3_ASSOC);


/* =========================================================
   CATEGORY NOT FOUND
========================================================= */

if (!$category) {

    http_response_code(404);

    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Category Not Found | Paradise Tailors</title>

        <style>
            *{
                box-sizing:border-box;
                margin:0;
                padding:0;
            }

            body{
                min-height:100vh;
                display:flex;
                align-items:center;
                justify-content:center;
                padding:20px;
                font-family:"Segoe UI",Arial,sans-serif;
                background:
                    linear-gradient(
                        135deg,
                        #fff8ed,
                        #fff,
                        #f9ead0
                    );
            }

            .not-found{
                width:100%;
                max-width:520px;
                padding:45px 30px;
                text-align:center;
                background:rgba(255,255,255,.88);
                border:1px solid rgba(139,82,7,.10);
                border-radius:28px;
                box-shadow:0 25px 70px rgba(80,45,10,.12);
            }

            .not-found-icon{
                width:75px;
                height:75px;
                margin:0 auto 20px;
                display:flex;
                align-items:center;
                justify-content:center;
                border-radius:50%;
                background:linear-gradient(
                    135deg,
                    #8b5207,
                    #d57a2c
                );
                color:#fff;
                font-size:32px;
            }

            .not-found h1{
                font-size:30px;
                color:#222;
                margin-bottom:10px;
            }

            .not-found p{
                color:#777;
                line-height:1.7;
                margin-bottom:25px;
            }

            .back-home{
                display:inline-flex;
                align-items:center;
                justify-content:center;
                padding:13px 25px;
                border-radius:50px;
                background:linear-gradient(
                    135deg,
                    #8b5207,
                    #d57a2c
                );
                color:#fff;
                text-decoration:none;
                font-weight:700;
            }
        </style>
    </head>

    <body>

        <div class="not-found">

            <div class="not-found-icon">
                !
            </div>

            <h1>
                Category Not Found
            </h1>

            <p>
                Sorry, this category is not available
                or may have been removed.
            </p>

            <a href="index.php" class="back-home">
                ← Back To Home
            </a>

        </div>

    </body>
    </html>
    <?php

    exit;
}


/* =========================================================
   FETCH PRODUCTS
========================================================= */

$stmt = $db->prepare("
    SELECT *
    FROM products
    WHERE category_id = ?
");

$stmt->bindValue(1, $category_id);

$products = $stmt->execute();

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<meta
    name="theme-color"
    content="#8b5207"
>

<title>
    <?= htmlspecialchars($category['name']) ?>
    - Paradise Tailors
</title>


<style>

/* =========================================================
   PARADISE TAILORS
   PREMIUM PRODUCT PAGE
========================================================= */

:root{

    --primary:#8b5207;

    --primary-dark:#6f4004;

    --secondary:#fdcd8d;

    --accent:#d57a2c;

    --gold:#c8943d;

    --dark:#222;

    --text:#555;

    --muted:#888;

    --white:#fff;

    --bg:#fffaf3;

    --border:rgba(139,82,7,.10);

    --shadow:
        0 15px 45px rgba(80,45,10,.10);

    --shadow-hover:
        0 25px 65px rgba(80,45,10,.18);

    --radius:24px;

}


/* =========================================================
   RESET
========================================================= */

*{

    margin:0;

    padding:0;

    box-sizing:border-box;

}


html{

    scroll-behavior:smooth;

}


body{

    min-height:100vh;

    overflow-x:hidden;

    font-family:
        "Poppins",
        "Segoe UI",
        Arial,
        sans-serif;

    color:var(--dark);

    background:

        radial-gradient(
            circle at 10% 10%,
            rgba(253,205,141,.22),
            transparent 30%
        ),

        radial-gradient(
            circle at 90% 35%,
            rgba(213,122,44,.10),
            transparent 28%
        ),

        linear-gradient(
            180deg,
            #fff,
            #fffaf3,
            #f9f5ef
        );

}


/* =========================================================
   PAGE HERO
========================================================= */
/* =========================================================
   PARADISE TAILORS
   PREMIUM HERO SECTION — COMPLETE CSS
========================================================= */


/* =========================================================
   HERO MAIN
========================================================= */

.product-hero{

    width:100%;

    min-height:520px;

    position:relative;

    display:grid;

    grid-template-columns:
        43% 57%;

    align-items:center;

    overflow:hidden;

    padding:
        35px 4vw;

    background:

        radial-gradient(
            circle at 82% 45%,
            rgba(214,177,111,.20),
            transparent 30%
        ),

        radial-gradient(
            circle at 8% 20%,
            rgba(255,255,255,.06),
            transparent 25%
        ),

        linear-gradient(
            115deg,
            #21150d 0%,
            #342216 45%,
            #51351f 100%
        );

    border-bottom:
        1px solid
        rgba(220,184,119,.18);

    isolation:isolate;

}


/* =========================================================
   BACKGROUND DECORATION
========================================================= */

.product-hero::before{

    content:"";

    position:absolute;

    width:600px;
    height:600px;

    right:-260px;
    top:-280px;

    border-radius:50%;

    border:
        1px solid
        rgba(220,184,119,.17);

    box-shadow:

        0 0 0 35px
        rgba(220,184,119,.035),

        0 0 0 70px
        rgba(220,184,119,.025),

        0 0 0 105px
        rgba(220,184,119,.015);

    pointer-events:none;

    z-index:-1;

}


.product-hero::after{

    content:"";

    position:absolute;

    width:330px;
    height:330px;

    left:-210px;
    bottom:-210px;

    border-radius:50%;

    background:

        radial-gradient(
            circle,
            rgba(205,157,82,.18),
            transparent 68%
        );

    pointer-events:none;

    z-index:-1;

}


/* =========================================================
   HERO CONTENT
========================================================= */

.product-hero-content{

    position:relative;

    z-index:10;

    width:100%;

    max-width:620px;

    padding:
        15px 25px 15px 10px;

    animation:
        heroTextIn .8s ease both;

}


/* =========================================================
   PREMIUM LABEL
========================================================= */

.hero-subtitle{

    display:inline-flex;

    align-items:center;

    gap:9px;

    padding:
        8px 15px;

    margin-bottom:18px;

    border-radius:50px;

    color:#e2c083;

    background:
        rgba(255,255,255,.07);

    border:
        1px solid
        rgba(226,192,131,.24);

    font-size:10px;

    font-weight:800;

    letter-spacing:1.5px;

    text-transform:uppercase;

    backdrop-filter:
        blur(10px);

    box-shadow:
        0 10px 30px
        rgba(0,0,0,.12);

}


.hero-subtitle::before{

    content:"✦";

    width:22px;

    height:22px;

    display:flex;

    align-items:center;

    justify-content:center;

    border-radius:50%;

    color:#342216;

    background:

        linear-gradient(
            135deg,
            #a87637,
            #e0bf7e
        );

    font-size:10px;

}


/* =========================================================
   HERO TITLE
========================================================= */

.product-hero h1{

    margin:0;

    color:#fff8ec;

    font-family:
        "Playfair Display",
        Georgia,
        serif;

    font-size:
        clamp(
            43px,
            5vw,
            70px
        );

    line-height:1.04;

    font-weight:700;

    letter-spacing:-1.8px;

}


.product-hero h1 span{

    display:inline-block;

    position:relative;

    color:#d9b472;

}


.product-hero h1 span::after{

    content:"";

    position:absolute;

    left:2px;

    bottom:-6px;

    width:80%;

    height:3px;

    border-radius:50px;

    background:

        linear-gradient(
            90deg,
            #a87637,
            #e1c080,
            transparent
        );

}


/* =========================================================
   HERO DESCRIPTION
========================================================= */

.product-description{

    max-width:530px;

    margin-top:20px;

    color:
        rgba(255,248,236,.68);

    font-size:13px;

    line-height:1.8;

}


/* =========================================================
   HERO BUTTON
========================================================= */

.hero-btn{

    display:inline-flex;

    align-items:center;

    justify-content:center;

    gap:10px;

    min-height:46px;

    margin-top:24px;

    padding:
        0 22px;

    border-radius:50px;

    color:#2b1b0f;

    background:

        linear-gradient(
            135deg,
            #a87535,
            #d5af6d,
            #e5c991
        );

    font-size:11px;

    font-weight:900;

    box-shadow:
        0 15px 35px
        rgba(0,0,0,.27);

    transition:
        transform .3s ease,
        box-shadow .3s ease;

}


.hero-btn span{

    font-size:16px;

    transition:
        transform .3s ease;

}


.hero-btn:hover{

    transform:
        translateY(-3px);

    box-shadow:
        0 20px 45px
        rgba(0,0,0,.34);

}


.hero-btn:hover span{

    transform:
        translateY(4px);

}


/* =========================================================
   HERO IMAGE CONTAINER
========================================================= */

.product-hero-image{

    position:relative;

    width:100%;

    height:440px;

    display:flex;

    align-items:center;

    justify-content:center;

    padding:
        20px;

    animation:
        heroImageIn .8s ease both;

}


/* =========================================================
   OUTER GOLD FRAME
========================================================= */

.product-hero-image::before{

    content:"";

    position:absolute;

    width:88%;

    height:82%;

    max-width:760px;

    border-radius:30px;

    background:

        linear-gradient(
            135deg,
            #b88645 0%,
            #ead5ad 28%,
            #f3e5cd 55%,
            #c19351 100%
        );

    box-shadow:

        0 30px 70px
        rgba(0,0,0,.32),

        inset 0 1px 0
        rgba(255,255,255,.55);

    transform:
        rotate(-1deg);

    z-index:1;

}


/* =========================================================
   INNER FRAME
========================================================= */

.product-hero-image::after{

    content:"";

    position:absolute;

    width:84%;

    height:77%;

    max-width:725px;

    border-radius:24px;

    background:
        #d9c09b;

    border:
        1px solid
        rgba(255,255,255,.55);

    box-shadow:

        inset 0 0 0 1px
        rgba(75,45,18,.08),

        0 10px 30px
        rgba(0,0,0,.08);

    z-index:2;

}


/* =========================================================
   ACTUAL CATEGORY IMAGE
========================================================= */

.product-hero-image img{

    position:relative;

    z-index:5;

    display:block;

    width:82%;

    max-width:700px;

    height:350px;

    object-fit:contain;

    object-position:center center;

    border-radius:18px;

    filter:

        drop-shadow(
            0 22px 28px
            rgba(25,14,5,.30)
        );

    transition:
        transform .45s ease,
        filter .45s ease;

}


/* =========================================================
   IMAGE HOVER
========================================================= */

.product-hero-image:hover img{

    transform:
        scale(1.025);

    filter:

        drop-shadow(
            0 28px 34px
            rgba(20,10,3,.36)
        );

}


/* =========================================================
   DESKTOP LARGE SCREEN
========================================================= */

@media(min-width:1200px){

    .product-hero{

        min-height:
            570px;

        padding:
            35px 5vw;

    }


    .product-hero-content{

        padding-left:
            20px;

    }


    .product-hero-image{

        height:480px;

    }


    .product-hero-image img{

        width:82%;

        height:390px;

    }

}


/* =========================================================
   TABLET
========================================================= */

@media(max-width:950px){

    .product-hero{

        grid-template-columns:
            1fr;

        min-height:auto;

        padding:
            30px 25px 45px;

        text-align:center;

    }


    .product-hero-content{

        max-width:700px;

        margin:
            0 auto;

        padding:
            15px 0 20px;

    }


    .product-description{

        margin-left:auto;

        margin-right:auto;

    }


    .product-hero-image{

        order:-1;

        height:370px;

        min-height:370px;

    }


    .product-hero-image::before{

        width:82%;

        height:78%;

    }


    .product-hero-image::after{

        width:78%;

        height:72%;

    }


    .product-hero-image img{

        width:76%;

        height:290px;

    }

}


/* =========================================================
   MOBILE
========================================================= */

@media(max-width:600px){

    .product-hero{

        width:100%;

        min-height:
            calc(100svh - 55px);

        display:flex;

        flex-direction:column;

        justify-content:center;

        gap:4px;

        padding:
            15px 10px 25px;

    }


    /* IMAGE AREA */

    .product-hero-image{

        width:100%;

        height:42svh;

        min-height:255px;

        max-height:350px;

        padding:10px;

    }


    /* OUTER FRAME */

    .product-hero-image::before{

        width:94%;

        height:78%;

        border-radius:23px;

    }


    /* INNER FRAME */

    .product-hero-image::after{

        width:89%;

        height:72%;

        border-radius:18px;

    }


    /* IMAGE */

    .product-hero-image img{

        width:88%;

        height:230px;

        max-width:none;

        max-height:38svh;

        border-radius:13px;

    }


    /* CONTENT */

    .product-hero-content{

        width:100%;

        padding:
            0 8px;

        display:flex;

        flex-direction:column;

        align-items:center;

        text-align:center;

    }


    /* LABEL */

    .hero-subtitle{

        padding:
            6px 11px;

        margin-bottom:10px;

        font-size:8px;

        letter-spacing:1px;

    }


    .hero-subtitle::before{

        width:18px;

        height:18px;

        font-size:8px;

    }


    /* TITLE */

    .product-hero h1{

        font-size:
            clamp(
                30px,
                9vw,
                40px
            );

        line-height:1.05;

        letter-spacing:-.7px;

    }


    .product-hero h1 span::after{

        height:2px;

        bottom:-4px;

    }


    /* DESCRIPTION */

    .product-description{

        max-width:370px;

        margin-top:9px;

        font-size:10px;

        line-height:1.55;

    }


    /* BUTTON */

    .hero-btn{

        min-height:40px;

        margin-top:13px;

        padding:
            0 18px;

        font-size:9px;

    }


    .hero-btn span{

        font-size:14px;

    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media(max-width:380px){

    .product-hero{

        padding:
            10px 8px 20px;

    }


    .product-hero-image{

        height:38svh;

        min-height:230px;

    }


    .product-hero-image img{

        width:88%;

        height:205px;

    }


    .product-hero h1{

        font-size:28px;

    }


    .product-description{

        font-size:9px;

        line-height:1.5;

    }


    .hero-btn{

        min-height:38px;

        margin-top:11px;

    }

}


/* =========================================================
   VERY SMALL MOBILE
========================================================= */

@media(max-width:330px){

    .product-hero-image{

        height:215px;

        min-height:215px;

    }


    .product-hero-image img{

        height:185px;

    }


    .product-hero h1{

        font-size:26px;

    }

}


/* =========================================================
   REDUCED MOTION
========================================================= */

@media(prefers-reduced-motion:reduce){

    .product-hero-content,
    .product-hero-image{

        animation:none;

    }


    .product-hero-image img,
    .hero-btn{

        transition:none;

    }

}


/* =========================================================
   ANIMATIONS
========================================================= */

@keyframes heroTextIn{

    from{

        opacity:0;

        transform:
            translateX(-35px);

    }

    to{

        opacity:1;

        transform:
            translateX(0);

    }

}


@keyframes heroImageIn{

    from{

        opacity:0;

        transform:
            translateX(35px);

    }

    to{

        opacity:1;

        transform:
            translateX(0);

    }

}
/* =========================================================
   SECTION HEADING
========================================================= */

.product-heading{

    width:min(1100px,92%);

    margin:
        0 auto;

    padding:
        48px 0 25px;

    text-align:center;

}


.product-heading .mini-title{

    display:inline-block;

    padding:
        6px
        13px;

    border-radius:50px;

    background:#fff2df;

    color:var(--primary);

    font-size:12px;

    font-weight:800;

    text-transform:uppercase;

    letter-spacing:1px;

}


.product-heading h2{

    margin-top:10px;

    font-size:
        clamp(28px,4vw,40px);

    color:#242424;

}


.product-heading h2 span{

    color:var(--primary);

}


.product-heading p{

    margin:
        10px auto 0;

    max-width:600px;

    color:var(--muted);

    font-size:14px;

    line-height:1.7;

}


/* =========================================================
   PRODUCT GRID
========================================================= */

.products-wrapper{

    width:min(1250px,92%);

    margin:
        0 auto 70px;

}


.products-grid{

    display:grid;

    grid-template-columns:
        repeat(
            auto-fit,
            minmax(235px,1fr)
        );

    gap:20px;

    align-items:stretch;

}


/* =========================================================
   PRODUCT CARD
========================================================= */

.product-card{

    min-width:0;

    position:relative;

    display:flex;

    flex-direction:column;

    overflow:hidden;

    text-decoration:none;

    color:var(--dark);

    background:
        rgba(255,255,255,.94);

    border:
        1px solid
        var(--border);

    border-radius:
        var(--radius);

    box-shadow:
        var(--shadow);

    transition:
        transform .35s ease,
        box-shadow .35s ease,
        border-color .35s ease;

    isolation:isolate;

}


.product-card:hover{

    transform:
        translateY(-8px);

    box-shadow:
        var(--shadow-hover);

    border-color:
        rgba(139,82,7,.20);

}


/* =========================================================
   PRODUCT IMAGE
========================================================= */

.product-image{

    height:235px;

    position:relative;

    overflow:hidden;

    background:
        linear-gradient(
            145deg,
            #fff7eb,
            #f7ead5
        );

}


.product-image img{

    width:100%;

    height:100%;

    display:block;

    object-fit:cover;

    transition:
        transform .55s ease;

}


.product-card:hover
.product-image img{

    transform:
        scale(1.07);

}


/* image shade */

.product-image::after{

    content:"";

    position:absolute;

    left:0;

    right:0;

    bottom:0;

    height:80px;

    background:
        linear-gradient(
            transparent,
            rgba(0,0,0,.20)
        );

    pointer-events:none;

}


/* =========================================================
   NEW BADGE
========================================================= */

.new-badge{

    position:absolute;

    left:12px;

    top:12px;

    z-index:5;

    padding:
        6px
        11px;

    border-radius:50px;

    color:#fff;

    background:
        linear-gradient(
            135deg,
            #239957,
            #42b978
        );

    font-size:10px;

    font-weight:900;

    letter-spacing:.5px;

    box-shadow:
        0 6px 15px rgba(35,153,87,.22);

}


/* =========================================================
   PRICE BADGE
========================================================= */

.price-badge{

    position:absolute;

    right:12px;

    top:12px;

    z-index:5;

    padding:
        7px
        11px;

    border-radius:50px;

    color:#fff;

    background:
        linear-gradient(
            135deg,
            var(--primary),
            var(--accent)
        );

    font-size:12px;

    font-weight:900;

    box-shadow:
        0 7px 18px
        rgba(139,82,7,.24);

}


/* =========================================================
   WISHLIST
========================================================= */

.wishlist{

    position:absolute;

    right:12px;

    bottom:12px;

    z-index:8;

    width:38px;

    height:38px;

    display:flex;

    align-items:center;

    justify-content:center;

    border-radius:50%;

    background:
        rgba(255,255,255,.95);

    color:#df4b55;

    font-size:17px;

    box-shadow:
        0 8px 20px
        rgba(0,0,0,.14);

    transition:
        transform .3s ease,
        background .3s ease;

}


.product-card:hover
.wishlist{

    transform:
        scale(1.12);

    background:#fff4f5;

}


/* =========================================================
   PRODUCT INFO
========================================================= */

.product-info{

    padding:
        17px 17px 18px;

    display:flex;

    flex-direction:column;

    flex:1;

}


.product-info h3{

    font-size:18px;

    line-height:1.35;

    margin-bottom:6px;

    color:#242424;

}


.product-description-small{

    color:#777;

    font-size:12px;

    line-height:1.6;

    margin-bottom:8px;

}


/* =========================================================
   RATING
========================================================= */

.rating{

    display:flex;

    align-items:center;

    gap:5px;

    margin:
        5px 0 8px;

    color:#f4a900;

    font-size:14px;

}


.rating span{

    color:#888;

    font-size:11px;

}


/* =========================================================
   PRICE
========================================================= */

.product-price{

    color:var(--primary);

    font-size:20px;

    font-weight:900;

    margin:
        3px 0 12px;

}


/* =========================================================
   ACTION BUTTONS
========================================================= */

.product-actions{

    display:grid;

    grid-template-columns:
        1fr 1fr;

    gap:8px;

    margin-top:auto;

}


.cart-btn,
.detail-btn{

    min-width:0;

    display:flex;

    align-items:center;

    justify-content:center;

    padding:
        10px 8px;

    border-radius:12px;

    font-size:12px;

    font-weight:800;

    text-align:center;

    transition:
        transform .25s ease,
        background .25s ease,
        color .25s ease;

}


/* Cart */

.cart-btn{

    background:
        linear-gradient(
            135deg,
            var(--primary),
            var(--accent)
        );

    color:#fff;

    box-shadow:
        0 8px 18px
        rgba(139,82,7,.18);

}


.cart-btn:hover{

    transform:
        translateY(-2px);

}


/* Details */

.detail-btn{

    border:
        1px solid
        var(--primary);

    color:var(--primary);

    background:#fff;

}


.detail-btn:hover{

    background:var(--primary);

    color:#fff;

}


/* =========================================================
   EMPTY STATE
========================================================= */

.empty-products{

    grid-column:
        1 / -1;

    padding:
        60px 25px;

    text-align:center;

    border-radius:
        25px;

    background:
        rgba(255,255,255,.92);

    border:
        1px solid
        var(--border);

    box-shadow:
        var(--shadow);

}


.empty-icon{

    width:65px;

    height:65px;

    margin:
        0 auto 15px;

    display:flex;

    align-items:center;

    justify-content:center;

    border-radius:50%;

    background:
        #fff2df;

    color:var(--primary);

    font-size:26px;

}


.empty-products h2{

    font-size:25px;

    margin-bottom:8px;

}


.empty-products p{

    color:#777;

    font-size:14px;

}


/* =========================================================
   ANIMATIONS
========================================================= */

@keyframes floating{

    0%,
    100%{

        transform:
            translateY(0);

    }

    50%{

        transform:
            translateY(-10px);

    }

}


@keyframes heroLeft{

    from{

        opacity:0;

        transform:
            translateX(-40px);

    }

    to{

        opacity:1;

        transform:
            translateX(0);

    }

}


@keyframes heroRight{

    from{

        opacity:0;

        transform:
            translateX(40px);

    }

    to{

        opacity:1;

        transform:
            translateX(0);

    }

}


/* =========================================================
   TABLET
========================================================= */

@media(max-width:900px){

    .product-hero{

        min-height:auto;

        padding:
            50px 25px;

        grid-template-columns:
            1fr;

        text-align:center;

    }


    .product-hero-content{

        max-width:
            700px;

        margin:auto;

    }


    .product-description{

        margin:auto;

    }


    .product-hero-image{

        order:-1;

        min-height:230px;

    }


    .product-hero-image img{

        max-width:300px;

        max-height:240px;

    }


    .products-grid{

        grid-template-columns:
            repeat(
                2,
                minmax(0,1fr)
            );

    }

}


/* =========================================================
   MOBILE
========================================================= */

@media(max-width:600px){

    .product-hero{

        padding:
            35px 17px 42px;

        gap:15px;

    }


    .product-hero-image{

        min-height:190px;

    }


    .product-hero-image::before{

        width:190px;

        height:190px;

    }


    .product-hero-image img{

        max-width:235px;

        max-height:190px;

    }


    .hero-subtitle{

        font-size:11px;

        padding:
            7px 12px;

    }


    .product-hero h1{

        font-size:34px;

        letter-spacing:-.8px;

    }


    .product-description{

        font-size:13px;

        line-height:1.7;

    }


    .hero-btn{

        width:auto;

        padding:
            11px 19px;

        font-size:12px;

    }


    .product-heading{

        padding:
            35px 0 20px;

    }


    .product-heading h2{

        font-size:28px;

    }


    .product-heading p{

        font-size:12px;

    }


    .products-wrapper{

        width:94%;

        margin-bottom:45px;

    }


    .products-grid{

        grid-template-columns:
            repeat(
                2,
                minmax(0,1fr)
            );

        gap:11px;

    }


    .product-card{

        border-radius:18px;

    }


    .product-image{

        height:180px;

    }


    .product-info{

        padding:
            12px;

    }


    .product-info h3{

        font-size:14px;

    }


    .product-description-small{

        font-size:10px;

        line-height:1.5;

    }


    .rating{

        font-size:11px;

        margin:3px 0 6px;

    }


    .rating span{

        font-size:9px;

    }


    .product-price{

        font-size:16px;

        margin-bottom:9px;

    }


    .new-badge{

        left:8px;

        top:8px;

        padding:
            5px 8px;

        font-size:8px;

    }


    .price-badge{

        right:8px;

        top:8px;

        padding:
            5px 8px;

        font-size:9px;

    }


    .wishlist{

        width:31px;

        height:31px;

        right:8px;

        bottom:8px;

        font-size:13px;

    }


    .product-actions{

        gap:5px;

    }


    .cart-btn,
    .detail-btn{

        padding:
            8px 4px;

        border-radius:9px;

        font-size:9px;

    }


    .empty-products{

        padding:
            45px 18px;

    }


    .empty-products h2{

        font-size:21px;

    }

}


/* =========================================================
   EXTRA SMALL MOBILE
========================================================= */

@media(max-width:360px){

    .products-grid{

        gap:8px;

    }


    .product-image{

        height:160px;

    }


    .product-info{

        padding:10px;

    }


    .product-info h3{

        font-size:13px;

    }


    .product-price{

        font-size:15px;

    }


    .cart-btn,
    .detail-btn{

        font-size:8px;

    }

}


/* =========================================================
   REDUCED MOTION
========================================================= */

@media(prefers-reduced-motion:reduce){

    *,
    *::before,
    *::after{

        animation-duration:.01ms !important;

        animation-iteration-count:1 !important;

        transition-duration:.01ms !important;

        scroll-behavior:auto !important;

    }

}

</style>

</head>


<body>


<?php include "navbar.php"; ?>


<!-- =======================================================
     HERO
======================================================= -->

<section class="product-hero">


    <div class="product-hero-content">

        <span class="hero-subtitle">
            Premium Collection
        </span>


        <h1>

            <?= htmlspecialchars($category['name']) ?>

            <br>

            <span>
                Collection
            </span>

        </h1>


        <p class="product-description">

            Explore our latest premium designs with
            perfect quality, modern style and elegant
            tailoring.

        </p>


        <a
            href="#products"
            class="hero-btn"
        >

            Browse Products
            <span>↓</span>

        </a>

    </div>


    <div class="product-hero-image">

        <img
            src="assets/images/categories/<?= htmlspecialchars($category['image']) ?>"
            alt="<?= htmlspecialchars($category['name']) ?>"
        >

    </div>


</section>


<!-- =======================================================
     SECTION HEADING
======================================================= -->

<section
    class="product-heading"
    id="products"
>

    <span class="mini-title">
        Our Collection
    </span>


    <h2>

        Explore
        <span>Products</span>

    </h2>


    <p>

        Choose your favourite design from our
        premium collection.

    </p>

</section>


<!-- =======================================================
     PRODUCTS
======================================================= -->

<div class="products-wrapper">

    <div class="products-grid">


        <?php

        $hasProducts = false;


        while(
            $prod =
            $products->fetchArray(
                SQLITE3_ASSOC
            )
        ){

            $hasProducts = true;

        ?>


        <!-- PRODUCT CARD -->

        <a
            class="product-card"
            href="product.php?id=<?= (int)$prod['id'] ?>"
        >


            <div class="product-image">


                <span class="new-badge">
                    NEW
                </span>


                <span class="price-badge">

                    ₹ <?= number_format(
                        (float)$prod['price'],
                        2
                    ) ?>

                </span>


                <img

                    src="assets/images/products/<?= htmlspecialchars(
                        $prod['image']
                    ) ?>"

                    alt="<?= htmlspecialchars(
                        $prod['name']
                    ) ?>"

                    loading="lazy"

                >


                <div class="wishlist">
                    ♥
                </div>


            </div>


            <div class="product-info">


                <h3>

                    <?= htmlspecialchars(
                        $prod['name']
                    ) ?>

                </h3>


                <div class="rating">

                    ★★★★★

                    <span>
                        5.0
                    </span>

                </div>


                <p class="product-description-small">

                    Premium stitching, elegant finishing
                    and perfect fitting for every occasion.

                </p>


                <div class="product-price">

                    ₹ <?= number_format(
                        (float)$prod['price'],
                        2
                    ) ?>

                </div>


                <div class="product-actions">


                    <span class="cart-btn">

                        🛒
                        Add Cart

                    </span>


                    <span class="detail-btn">

                        View Details

                    </span>


                </div>


            </div>


        </a>


        <?php

        }


        if(!$hasProducts){

        ?>


        <!-- EMPTY -->

        <div class="empty-products">


            <div class="empty-icon">
                ✦
            </div>


            <h2>
                No Products Found
            </h2>


            <p>
                Products will be available very soon.
            </p>


        </div>


        <?php

        }

        ?>


    </div>

</div>


<?php

/*
    Footer intentionally kept outside
    because the original uploaded file
    did not contain footer.php.
*/

?>


</body>

</html>
```
