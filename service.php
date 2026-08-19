<?php

require_once "project/db.php";

/* =========================================================
   SERVICE
========================================================= */

$allowedServices = [
    "stitching",
    "shopping",
    "embroidery"
];

$service = $_GET['service'] ?? "stitching";

if (!in_array($service, $allowedServices, true)) {
    $service = "stitching";
}


/* =========================================================
   CATEGORIES
========================================================= */

$stmt = $db->prepare("
    SELECT *
    FROM categories
    WHERE service = ?
    ORDER BY name ASC
");

$stmt->bindValue(1, $service, SQLITE3_TEXT);

$categories = $stmt->execute();


/* =========================================================
   SERVICE DATA
========================================================= */

switch ($service) {

    case "shopping":

        $pageTitle = "Fashion Shopping";
        $pageSubtitle = "Latest Collection";

        $pageDescription =
            "Discover beautiful ready-made dresses, trendy fashion wear and premium quality clothing at affordable prices.";

        $heroImage = "images/let2.png";

        $serviceIcon = "🛍️";

        break;


    case "embroidery":

        $pageTitle = "Designer Embroidery";
        $pageSubtitle = "Creative Handwork";

        $pageDescription =
            "Beautiful embroidery designs with modern patterns, bridal work and premium machine embroidery.";

        $heroImage = "images/let3.png";

        $serviceIcon = "🧵";

        break;


    case "stitching":
    default:

        $pageTitle = "Premium Stitching";
        $pageSubtitle = "Professional Tailoring";

        $pageDescription =
            "Custom stitching for Ladies, Gents and Kids with perfect fitting, premium finishing and elegant craftsmanship.";

        $heroImage = "images/let1.png";

        $serviceIcon = "✂️";

        break;
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0, viewport-fit=cover">

<meta
    name="theme-color"
    content="#24170d">

<title>
    <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>
    | Paradise Tailors
</title>


<!-- =====================================================
     GOOGLE FONT
====================================================== -->

<link rel="preconnect" href="https://fonts.googleapis.com">

<link
    rel="preconnect"
    href="https://fonts.gstatic.com"
    crossorigin>

<link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700;800;900&display=swap"
    rel="stylesheet">


<style>

/* =========================================================
   ROOT
========================================================= */

:root {

    --dark:
        #24170d;

    --dark-2:
        #342014;

    --brown:
        #56351d;

    --gold:
        #b27a32;

    --gold-light:
        #e2bd7d;

    --cream:
        #f3e4ca;

    --cream-light:
        #f8f0e2;

    --text:
        #665443;

    --muted:
        #8b7966;

    --white:
        #ffffff;

    --border:
        rgba(89,55,28,.14);

    --shadow:
        0 22px 60px rgba(42,24,10,.18);

    --shadow-soft:
        0 12px 35px rgba(42,24,10,.10);
}


/* =========================================================
   RESET
========================================================= */

* {

    margin: 0;

    padding: 0;

    box-sizing: border-box;
}


html {

    scroll-behavior: smooth;
}


body {

    margin: 0;

    min-height: 100vh;

    overflow-x: hidden;

    font-family:
        "DM Sans",
        sans-serif;

    color:
        var(--dark);

    background:

        linear-gradient(
            180deg,
            #ead8ba 0%,
            #f0dfc2 50%,
            #e8d2ad 100%
        );

    -webkit-font-smoothing:
        antialiased;
}


img {

    display: block;

    max-width: 100%;
}


a {

    color: inherit;

    text-decoration: none;
}


/* =========================================================
   PAGE
========================================================= */

.service-page {

    width: 100%;

    overflow: hidden;
}


/* =========================================================
   HERO
========================================================= */

.service-hero {

    position: relative;

    width: 100%;

    min-height:
        calc(100svh - 65px);

    display: grid;

    grid-template-columns:
        43% 57%;

    align-items: center;

    overflow: hidden;

    background:

        linear-gradient(
            110deg,
            #2a1a10 0%,
            #392315 42%,
            #60401f 72%,
            #8e652e 100%
        );

    isolation: isolate;
}


/* =========================================================
   HERO BACKGROUND
========================================================= */

.service-hero::before {

    content: "";

    position: absolute;

    width: 800px;

    height: 800px;

    right: -350px;

    top: -260px;

    border-radius: 50%;

    background:

        radial-gradient(
            circle,
            rgba(226,189,125,.30),
            transparent 67%
        );

    z-index: -1;
}


.service-hero::after {

    content: "";

    position: absolute;

    width: 550px;

    height: 550px;

    left: -300px;

    bottom: -320px;

    border-radius: 50%;

    border:
        1px solid
        rgba(226,189,125,.18);

    box-shadow:

        0 0 0 35px
        rgba(226,189,125,.04),

        0 0 0 70px
        rgba(226,189,125,.025);

    z-index: -1;
}


/* =========================================================
   LEFT CONTENT
========================================================= */

.service-hero-content {

    position: relative;

    z-index: 5;

    width: 100%;

    max-width: 670px;

    padding:

        45px
        clamp(30px, 5vw, 90px);

    color:
        var(--white);
}


/* =========================================================
   LABEL
========================================================= */

.service-label {

    display: inline-flex;

    align-items: center;

    gap: 9px;

    padding:
        8px 15px;

    border-radius: 50px;

    border:
        1px solid
        rgba(226,189,125,.30);

    background:
        rgba(255,255,255,.07);

    color:
        #e8c98f;

    font-size:
        11px;

    font-weight:
        800;

    letter-spacing:
        1.5px;

    text-transform:
        uppercase;

    backdrop-filter:
        blur(10px);
}


.service-label-icon {

    width: 29px;

    height: 29px;

    display: grid;

    place-items: center;

    border-radius: 50%;

    background:

        linear-gradient(
            135deg,
            #9f6b29,
            #dfb66d
        );

    color:
        white;

    font-size:
        13px;
}


/* =========================================================
   TITLE
========================================================= */

.service-hero h1 {

    margin-top:
        20px;

    font-family:
        "Playfair Display",
        serif;

    font-size:
        clamp(
            45px,
            5.7vw,
            78px
        );

    line-height:
        1.02;

    letter-spacing:
        -2px;

    font-weight:
        800;

    color:
        #fff9ef;
}


/* ONLY GOLD PART */

.service-hero h1 .gold {

    color:
        #e4bd77;
}


/* =========================================================
   DESCRIPTION
========================================================= */

.service-description {

    max-width:
        540px;

    margin-top:
        20px;

    color:
        rgba(255,246,231,.72);

    font-size:
        14px;

    line-height:
        1.8;
}


/* =========================================================
   HERO BUTTON
========================================================= */

.hero-btn {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 12px;

    margin-top:
        27px;

    min-height:
        50px;

    padding:
        0 24px;

    border-radius:
        50px;

    background:

        linear-gradient(
            135deg,
            #c18a3c,
            #e0ba72
        );

    color:
        #28180c;

    font-size:
        12px;

    font-weight:
        800;

    box-shadow:
        0 14px 30px
        rgba(0,0,0,.23);

    transition:
        .3s ease;
}


.hero-btn span {

    font-size:
        17px;

    transition:
        .3s ease;
}


.hero-btn:hover {

    transform:
        translateY(-3px);

    box-shadow:
        0 20px 40px
        rgba(0,0,0,.30);
}


.hero-btn:hover span {

    transform:
        translateX(5px);
}


/* =========================================================
   IMAGE AREA
========================================================= */

.service-hero-image {

    position:
        relative;

    width:
        100%;

    height:
        100%;

    min-height:
        560px;

    display:
        flex;

    align-items:
        center;

    justify-content:
        center;

    padding:
        30px 55px 30px 10px;

    z-index:
        2;
}


/* =========================================================
   IMAGE BACKGROUND PANEL
========================================================= */

.image-panel {

    position:
        absolute;

    width:
        82%;

    height:
        76%;

    max-width:
        760px;

    border-radius:
        38px;

    background:

        linear-gradient(
            135deg,
            #f7ecd9,
            #e5c58e
        );

    border:
        1px solid
        rgba(255,255,255,.55);

    box-shadow:
        var(--shadow);

    transform:
        rotate(-2deg);

    z-index:
        1;
}


.image-panel::before {

    content: "";

    position:
        absolute;

    inset:
        16px;

    border-radius:
        27px;

    border:
        1px solid
        rgba(116,75,32,.16);
}


/* =========================================================
   IMAGE
========================================================= */

.service-hero-image img {

    position:
        relative;

    z-index:
        5;

    width:
        90%;

    max-width:
        720px;

    max-height:
        72svh;

    height:
        auto;

    object-fit:
        contain;

    object-position:
        center;

    filter:
        drop-shadow(
            0 30px 28px
            rgba(35,18,5,.32)
        );

    border-radius:
        20px;

    transition:
        transform .45s ease;
}


.service-hero-image:hover img {

    transform:
        scale(1.025);
}


/* =========================================================
   SMALL DECORATION
========================================================= */

.image-decoration {

    position:
        absolute;

    z-index:
        6;

    width:
        70px;

    height:
        70px;

    border-radius:
        50%;

    right:
        7%;

    top:
        15%;

    background:
        #2e1d11;

    border:
        5px solid
        rgba(255,255,255,.28);

    box-shadow:
        0 15px 30px
        rgba(0,0,0,.20);
}


.image-decoration::after {

    content:
        "✦";

    position:
        absolute;

    inset:
        0;

    display:
        grid;

    place-items:
        center;

    color:
        #e3bd79;

    font-size:
        25px;
}


/* =========================================================
   CATEGORY AREA
========================================================= */

.category-area {

    position:
        relative;

    padding:
        42px 0 55px;

    background:

        linear-gradient(
            180deg,
            #ead7b6 0%,
            #f2e2c7 100%
        );
}


/* =========================================================
   CATEGORY HEADER
========================================================= */

.category-heading {

    width:
        min(
            1100px,
            calc(100% - 30px)
        );

    margin:
        0 auto 24px;

    text-align:
        center;
}


.mini-title {

    display:
        inline-flex;

    align-items:
        center;

    gap:
        8px;

    color:
        var(--gold);

    font-size:
        10px;

    font-weight:
        800;

    letter-spacing:
        1.6px;

    text-transform:
        uppercase;
}


.mini-title::before,
.mini-title::after {

    content: "";

    width:
        30px;

    height:
        1px;

    background:
        var(--gold);
}


.category-heading h2 {

    margin-top:
        8px;

    font-family:
        "Playfair Display",
        serif;

    font-size:
        clamp(
            30px,
            4vw,
            43px
        );

    color:
        var(--dark);

    line-height:
        1.1;
}


.category-heading h2 span {

    color:
        var(--gold);
}


.category-heading p {

    max-width:
        570px;

    margin:
        8px auto 0;

    color:
        var(--text);

    font-size:
        12px;

    line-height:
        1.6;
}


/* =========================================================
   CATEGORY GRID
========================================================= */

.category-section {

    width:
        min(
            1180px,
            calc(100% - 30px)
        );

    margin:
        0 auto;
}


.category-grid {

    display:
        grid;

    grid-template-columns:
        repeat(
            3,
            minmax(0, 1fr)
        );

    gap:
        18px;
}


/* =========================================================
   CATEGORY CARD
========================================================= */

.category-card {

    position:
        relative;

    overflow:
        hidden;

    display:
        flex;

    flex-direction:
        column;

    border-radius:
        21px;

    background:
        #f9efdf;

    border:
        1px solid
        var(--border);

    box-shadow:
        var(--shadow-soft);

    transition:
        .35s ease;
}


.category-card:hover {

    transform:
        translateY(-6px);

    box-shadow:
        var(--shadow);
}


/* =========================================================
   CATEGORY IMAGE
========================================================= */

.category-image {

    position:
        relative;

    height:
        195px;

    overflow:
        hidden;

    background:
        #d8bd91;
}


.category-image img {

    width:
        100%;

    height:
        100%;

    object-fit:
        cover;

    transition:
        transform .5s ease;
}


.category-card:hover
.category-image img {

    transform:
        scale(1.07);
}


.category-image::after {

    content: "";

    position:
        absolute;

    inset:
        0;

    background:
        linear-gradient(
            180deg,
            transparent 55%,
            rgba(35,20,8,.32)
        );
}


/* =========================================================
   BADGE
========================================================= */

.category-badge {

    position:
        absolute;

    top:
        11px;

    left:
        11px;

    z-index:
        3;

    padding:
        6px 10px;

    border-radius:
        50px;

    background:
        rgba(38,24,13,.88);

    color:
        #e7c27e;

    font-size:
        8px;

    font-weight:
        800;

    letter-spacing:
        .7px;

    text-transform:
        uppercase;
}


/* =========================================================
   CARD CONTENT
========================================================= */

.category-content {

    padding:
        16px;

    display:
        flex;

    flex-direction:
        column;

    flex:
        1;
}


.category-content h3 {

    font-family:
        "Playfair Display",
        serif;

    font-size:
        20px;

    color:
        var(--dark);
}


.card-line {

    width:
        32px;

    height:
        3px;

    margin:
        7px 0;

    border-radius:
        50px;

    background:
        linear-gradient(
            90deg,
            var(--gold),
            var(--gold-light)
        );
}


.category-content p {

    color:
        var(--muted);

    font-size:
        11px;

    line-height:
        1.55;

    margin-bottom:
        12px;
}


.category-btn {

    display:
        inline-flex;

    align-items:
        center;

    justify-content:
        center;

    align-self:
        flex-start;

    margin-top:
        auto;

    min-height:
        34px;

    padding:
        0 13px;

    border-radius:
        50px;

    background:
        rgba(178,122,50,.12);

    color:
        var(--gold);

    font-size:
        10px;

    font-weight:
        800;

    transition:
        .3s ease;
}


.category-card:hover
.category-btn {

    background:
        var(--gold);

    color:
        white;
}


/* =========================================================
   EMPTY
========================================================= */

.empty-box {

    grid-column:
        1 / -1;

    padding:
        50px 20px;

    text-align:
        center;

    border-radius:
        22px;

    background:
        #f9efdf;

    box-shadow:
        var(--shadow-soft);
}


.empty-icon {

    width:
        60px;

    height:
        60px;

    margin:
        0 auto 12px;

    display:
        grid;

    place-items:
        center;

    border-radius:
        50%;

    background:
        #ead4ad;

    font-size:
        24px;
}


.empty-box h2 {

    font-family:
        "Playfair Display",
        serif;

    color:
        var(--gold);

    font-size:
        25px;
}


.empty-box p {

    margin-top:
        6px;

    color:
        var(--muted);

    font-size:
        12px;
}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 950px) {

    .service-hero {

        grid-template-columns:
            1fr;

        min-height:
            calc(100svh - 60px);
    }


    .service-hero-image {

        order:
            -1;

        min-height:
            420px;

        height:
            420px;

        padding:
            25px 30px 5px;
    }


    .service-hero-content {

        padding:
            15px 35px 40px;

        text-align:
            center;

        margin:
            auto;
    }


    .service-description {

        margin-left:
            auto;

        margin-right:
            auto;
    }


    .hero-btn {

        margin-left:
            auto;

        margin-right:
            auto;
    }


    .image-panel {

        width:
            80%;

        height:
            82%;
    }


    .service-hero-image img {

        width:
            88%;

        max-width:
            650px;

        max-height:
            390px;
    }


    .category-grid {

        grid-template-columns:
            repeat(
                2,
                1fr
            );
    }
}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 600px) {

    .service-hero {

        min-height:
            calc(100svh - 55px);

        display:
            flex;

        flex-direction:
            column;

        justify-content:
            space-between;
    }


    .service-hero-image {

        width:
            100%;

        height:
            48svh;

        min-height:
            300px;

        padding:
            20px 10px 0;
    }


    .image-panel {

        width:
            91%;

        height:
            82%;

        border-radius:
            25px;

        transform:
            rotate(-1.5deg);
    }


    .image-panel::before {

        inset:
            10px;

        border-radius:
            18px;
    }


    .service-hero-image img {

        width:
            94%;

        max-width:
            500px;

        max-height:
            43svh;

        border-radius:
            13px;
    }


    .image-decoration {

        width:
            50px;

        height:
            50px;

        top:
            11%;

        right:
            4%;

        border-width:
            3px;
    }


    .image-decoration::after {

        font-size:
            18px;
    }


    .service-hero-content {

        width:
            100%;

        padding:
            5px 20px 24px;

        display:
            flex;

        flex-direction:
            column;

        align-items:
            center;

        text-align:
            center;
    }


    .service-label {

        font-size:
            8px;

        padding:
            6px 10px;
    }


    .service-label-icon {

        width:
            24px;

        height:
            24px;

        font-size:
            11px;
    }


    .service-hero h1 {

        margin-top:
            11px;

        font-size:
            clamp(
                31px,
                9.5vw,
                42px
            );

        line-height:
            1.02;

        letter-spacing:
            -.7px;
    }


    .service-description {

        max-width:
            390px;

        margin-top:
            10px;

        font-size:
            10.5px;

        line-height:
            1.5;
    }


    .hero-btn {

        min-height:
            41px;

        margin-top:
            13px;

        padding:
            0 18px;

        font-size:
            10px;
    }


    .category-area {

        padding:
            35px 0 45px;
    }


    .category-heading {

        width:
            calc(100% - 20px);

        margin-bottom:
            20px;
    }


    .category-heading h2 {

        font-size:
            29px;
    }


    .category-heading p {

        font-size:
            10.5px;
    }


    .category-section {

        width:
            calc(100% - 16px);
    }


    .category-grid {

        grid-template-columns:
            repeat(
                2,
                minmax(0, 1fr)
            );

        gap:
            9px;
    }


    .category-card {

        border-radius:
            15px;
    }


    .category-image {

        height:
            140px;
    }


    .category-badge {

        top:
            6px;

        left:
            6px;

        padding:
            4px 7px;

        font-size:
            7px;
    }


    .category-content {

        padding:
            10px;
    }


    .category-content h3 {

        font-size:
            16px;
    }


    .card-line {

        width:
            25px;

        height:
            2px;

        margin:
            5px 0;
    }


    .category-content p {

        font-size:
            8.5px;

        line-height:
            1.45;

        margin-bottom:
            8px;
    }


    .category-btn {

        width:
            100%;

        min-height:
            29px;

        padding:
            0 3px;

        font-size:
            8px;
    }
}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 380px) {

    .service-hero-image {

        height:
            45svh;

        min-height:
            275px;
    }


    .service-hero-image img {

        max-height:
            40svh;
    }


    .service-hero h1 {

        font-size:
            29px;
    }


    .service-description {

        font-size:
            9.5px;
    }


    .category-image {

        height:
            125px;
    }


    .category-content h3 {

        font-size:
            15px;
    }
}


/* =========================================================
   REDUCE MOTION
========================================================= */

@media (prefers-reduced-motion: reduce) {

    *,
    *::before,
    *::after {

        animation:
            none !important;

        transition:
            none !important;
    }
}

</style>

</head>


<body>


<?php include "navbar.php"; ?>


<main class="service-page">


<!-- =====================================================
     HERO
====================================================== -->

<section class="service-hero">


    <!-- =================================================
         HERO CONTENT
    ================================================== -->

    <div class="service-hero-content">


        <div class="service-label">


            <?= htmlspecialchars(
                $pageSubtitle,
                ENT_QUOTES,
                'UTF-8'
            ) ?>

        </div>


        <!-- =================================================
             IMPORTANT:
             ONLY ONE TITLE
        ================================================== -->

        <h1>

            <?php

            if ($service === "stitching") {

                echo 'Premium <span class="gold">Stitching</span>';

            } elseif ($service === "shopping") {

                echo 'Fashion <span class="gold">Shopping</span>';

            } else {

                echo 'Designer <span class="gold">Embroidery</span>';

            }

            ?>

        </h1>


        <p class="service-description">

            <?= htmlspecialchars(
                $pageDescription,
                ENT_QUOTES,
                'UTF-8'
            ) ?>

        </p>


        <a
            href="#categories"
            class="hero-btn">

            Explore Collection

            <span>→</span>

        </a>


    </div>


    <!-- =================================================
         HERO IMAGE
    ================================================== -->

    <div class="service-hero-image">


        <div class="image-panel"></div>


        <div class="image-decoration"></div>


        <img
            src="<?= htmlspecialchars(
                $heroImage,
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
            alt="<?= htmlspecialchars(
                $pageTitle,
                ENT_QUOTES,
                'UTF-8'
            ) ?>">


    </div>


</section>



<!-- =====================================================
     CATEGORY
====================================================== -->

<section
    class="category-area"
    id="categories">


    <div class="category-heading">


        <div class="mini-title">

            Paradise Collection

        </div>


        <h2>

            Browse
            <span>Categories</span>

        </h2>


        <p>

            Choose your favourite category and
            explore beautiful designs crafted with care.

        </p>


    </div>



    <section class="category-section">


        <div class="category-grid">


            <?php

            $hasCategory = false;


            while (
                $cat =
                $categories->fetchArray(
                    SQLITE3_ASSOC
                )
            ) {

                $hasCategory = true;


                $categoryId =
                    (int)(
                        $cat['id'] ?? 0
                    );


                $categoryName =
                    htmlspecialchars(
                        $cat['name'] ?? 'Category',
                        ENT_QUOTES,
                        'UTF-8'
                    );


                $categoryImage =
                    htmlspecialchars(
                        $cat['image'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    );

            ?>


            <a
                class="category-card"
                href="products.php?category=<?= $categoryId ?>">


                <div class="category-image">


                    <span class="category-badge">

                        <?= htmlspecialchars(
                            ucfirst($service),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </span>


                    <img
                    decoding="async"
                        src="assets/images/categories/<?= $categoryImage ?>"
                        alt="<?= $categoryName ?>"
                        loading="lazy">


                </div>


                <div class="category-content">


                    <h3>

                        <?= $categoryName ?>

                    </h3>


                    <div class="card-line"></div>


                    <p>

                        Explore premium quality designs
                        and beautiful collections in this category.

                    </p>


                    <span class="category-btn">

                        View Collection
                        <span>→</span>

                    </span>


                </div>


            </a>


            <?php

            }


            if (!$hasCategory) {

            ?>


            <div class="empty-box">


                <div class="empty-icon">

                    ✦

                </div>


                <h2>

                    No Categories Available

                </h2>


                <p>

                    New categories will be added soon.

                </p>


            </div>


            <?php

            }

            ?>


        </div>


    </section>


</section>


</main>


<?php include "footer.php"; ?>


</body>

</html>