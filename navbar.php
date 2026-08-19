<?php

/* =========================================================
   PARADISE TAILORS
   MOBILE-FIRST PREMIUM RESPONSIVE NAVBAR
========================================================= */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


/* =========================================================
   CART COUNT
========================================================= */

$navCartCount = 0;

if (!empty($_SESSION['user_id'])) {

    $dbFile = __DIR__ . "/project/db.php";

    if (is_file($dbFile)) {

        require_once $dbFile;

        try {

            $stmt = $db->prepare("
                SELECT COALESCE(SUM(qty), 0)
                FROM cart
                WHERE user_id = ?
            ");

            if ($stmt) {

                $stmt->bindValue(
                    1,
                    (int) $_SESSION['user_id'],
                    SQLITE3_INTEGER
                );

                $result = $stmt->execute();

                if ($result) {

                    $row = $result->fetchArray(
                        SQLITE3_NUM
                    );

                    if ($row !== false) {
                        $navCartCount = max(
                            0,
                            (int)($row[0] ?? 0)
                        );
                    }
                }
            }

        } catch (Throwable $e) {

            $navCartCount = 0;

        }
    }
}


/* =========================================================
   CURRENT PAGE
========================================================= */

$currentPath = parse_url(
    $_SERVER['REQUEST_URI'] ?? '',
    PHP_URL_PATH
);

$currentPage = basename(
    rtrim($currentPath, '/')
);


/* =========================================================
   CURRENT SERVICE
========================================================= */

$currentService = '';

if ($currentPage === 'service.php') {

    $currentService = strtolower(
        trim(
            (string)(
                $_GET['service'] ?? ''
            )
        )
    );
}


/* =========================================================
   PAGE ACTIVE
========================================================= */

function navPageActive($pages)
{
    global $currentPage;

    if (!is_array($pages)) {
        $pages = [$pages];
    }

    return in_array(
        $currentPage,
        $pages,
        true
    )
        ? 'active'
        : '';
}


/* =========================================================
   SERVICE ACTIVE
========================================================= */

function navServiceActive($service)
{
    global $currentPage;
    global $currentService;

    return (
        $currentPage === 'service.php' &&
        $currentService === strtolower($service)
    )
        ? 'active'
        : '';
}

?>


<!-- =========================================================
     NAVBAR
========================================================= -->

<nav
    class="pt-navbar"
    id="ptNavbar"
    aria-label="Main navigation"
>

    <div class="pt-nav-container">


        <!-- =================================================
             BRAND
        ================================================== -->

        <a
            href="index.php"
            class="pt-brand"
            aria-label="Paradise Tailors Home"
        >

            <img
                src="images/logo.png"
                alt="Paradise Tailors"
                width="190"
                height="62"
                loading="eager"
                decoding="async"
            >

        </a>


        <!-- =================================================
             MOBILE ACTIONS
        ================================================== -->

        <div class="pt-mobile-actions">


            <?php if (!empty($_SESSION['user_id'])): ?>

                <!-- MOBILE CART -->

                <a
                    href="cart.php"
                    class="pt-mobile-cart"
                    aria-label="Shopping Cart"
                >

                    <svg
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                    >

                        <path
                            d="M3 4h2l2.2 11.5a2 2 0 0 0 2 1.5h7.9a2 2 0 0 0 1.9-1.4L21 8H6"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />

                        <circle
                            cx="10"
                            cy="20"
                            r="1.2"
                            fill="currentColor"
                        />

                        <circle
                            cx="18"
                            cy="20"
                            r="1.2"
                            fill="currentColor"
                        />

                    </svg>


                    <?php if ($navCartCount > 0): ?>

                        <span class="pt-mobile-cart-badge">
                            <?= $navCartCount > 99
                                ? '99+'
                                : $navCartCount ?>
                        </span>

                    <?php endif; ?>

                </a>

            <?php endif; ?>


            <!-- HAMBURGER -->

            <button
                type="button"
                class="pt-menu-button"
                id="ptMenuButton"
                aria-label="Open navigation"
                aria-expanded="false"
                aria-controls="ptNavMenu"
            >

                <span></span>
                <span></span>
                <span></span>

            </button>

        </div>


        <!-- =================================================
             NAVIGATION
        ================================================== -->

        <div
            class="pt-nav-menu"
            id="ptNavMenu"
        >


            <!-- MOBILE MENU HEADER -->

            <div class="pt-mobile-menu-header">

                <div>

                    <small>PARADISE TAILORS</small>

                    <strong>
                        Menu
                    </strong>

                </div>


                <button
                    type="button"
                    class="pt-close-button"
                    id="ptCloseButton"
                    aria-label="Close navigation"
                >

                    ×

                </button>

            </div>


            <!-- =================================================
                 MAIN LINKS
            ================================================== -->

            <div class="pt-main-links">


                <!-- HOME -->

                <a
                    href="index.php"
                    class="pt-nav-link <?= navPageActive(['index.php', '']) ?>"
                >

                    <span class="pt-link-icon">

                        <svg
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >

                            <path
                                d="M3 10.5L12 3l9 7.5V21a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-10.5Z"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />

                        </svg>

                    </span>

                    <span class="pt-link-content">

                        <strong>Home</strong>

                        <small>
                            Back to homepage
                        </small>

                    </span>

                    <span class="pt-link-arrow">
                        →
                    </span>

                </a>


                <!-- STITCHING -->

                <a
                    href="service.php?service=stitching"
                    class="pt-nav-link <?= navServiceActive('stitching') ?>"
                >

                    <span class="pt-link-icon">

                        <svg
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >

                            <path
                                d="M20.5 3.5c-2.8 0-5.2 1.1-7 3l-3 3"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                            <path
                                d="M3.5 20.5c2.8 0 5.2-1.1 7-3l3-3"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                            <circle
                                cx="7"
                                cy="17"
                                r="2.2"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                            />

                            <path
                                d="M13.5 10.5l4 4"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                        </svg>

                    </span>

                    <span class="pt-link-content">

                        <strong>Stitching</strong>

                        <small>
                            Custom stitching services
                        </small>

                    </span>

                    <span class="pt-link-arrow">
                        →
                    </span>

                </a>


                <!-- SHOPPING -->

                <a
                    href="service.php?service=shopping"
                    class="pt-nav-link <?= navServiceActive('shopping') ?>"
                >

                    <span class="pt-link-icon">

                        <svg
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >

                            <path
                                d="M5 8h14l1 13H4L5 8Z"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linejoin="round"
                            />

                            <path
                                d="M9 9V6a3 3 0 0 1 6 0v3"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                            />

                        </svg>

                    </span>

                    <span class="pt-link-content">

                        <strong>Shopping</strong>

                        <small>
                            Explore our collection
                        </small>

                    </span>

                    <span class="pt-link-arrow">
                        →
                    </span>

                </a>


                <!-- EMBROIDERY -->

                <a
                    href="service.php?service=embroidery"
                    class="pt-nav-link <?= navServiceActive('embroidery') ?>"
                >

                    <span class="pt-link-icon">

                        <svg
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >

                            <path
                                d="M12 3l1.5 5.5L19 10l-5.5 1.5L12 17l-1.5-5.5L5 10l5.5-1.5L12 3Z"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.6"
                                stroke-linejoin="round"
                            />

                            <path
                                d="M19 15l.8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8L19 15Z"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                            />

                        </svg>

                    </span>

                    <span class="pt-link-content">

                        <strong>Embroidery</strong>

                        <small>
                            Premium embroidery designs
                        </small>

                    </span>

                    <span class="pt-link-arrow">
                        →
                    </span>

                </a>

            </div>


            <!-- =================================================
                 USER SECTION
            ================================================== -->

            <div class="pt-user-section">


                <?php if (!empty($_SESSION['user_id'])): ?>


                    <!-- CART -->

                    <a
                        href="cart.php"
                        class="pt-user-link <?= navPageActive('cart.php') ?>"
                    >

                        <span class="pt-user-icon">

                            🛒

                            <?php if ($navCartCount > 0): ?>

                                <b>
                                    <?= $navCartCount > 99
                                        ? '99+'
                                        : $navCartCount ?>
                                </b>

                            <?php endif; ?>

                        </span>

                        <span>
                            Cart
                        </span>

                    </a>


                    <!-- PROFILE -->

                    <a
                        href="profile.php"
                        class="pt-user-link <?= navPageActive('profile.php') ?>"
                    >

                        <span class="pt-user-icon">
                            👤
                        </span>

                        <span>
                            Profile
                        </span>

                    </a>


                    <!-- LOGOUT -->

                    <a
                        href="logout.php"
                        class="pt-user-link pt-logout"
                    >

                        <span class="pt-user-icon">
                            ↪
                        </span>

                        <span>
                            Logout
                        </span>

                    </a>


                <?php else: ?>


                    <!-- LOGIN -->

                    <a
                        href="login.php"
                        class="pt-user-link <?= navPageActive('login.php') ?>"
                    >

                        <span class="pt-user-icon">
                            ⇥
                        </span>

                        <span>
                            Login
                        </span>

                    </a>


                    <!-- REGISTER -->

                    <a
                        href="register.php"
                        class="pt-register-button <?= navPageActive('register.php') ?>"
                    >

                        Create Account

                    </a>


                <?php endif; ?>

            </div>


            <!-- MOBILE FOOTER -->

            <div class="pt-mobile-footer">

                <span>
                    © <?= date('Y') ?> Paradise Tailors
                </span>

                <span>
                    Crafted with care
                </span>

            </div>

        </div>

    </div>

</nav>


<!-- =========================================================
     MOBILE OVERLAY
========================================================= -->

<div
    class="pt-menu-overlay"
    id="ptMenuOverlay"
    aria-hidden="true"
></div>


<style>

/* =========================================================
   PARADISE TAILORS
   MOBILE-FIRST NAVBAR
========================================================= */

:root {

    --pt-primary: #8b5207;
    --pt-primary-dark: #6f4105;

    --pt-secondary: #fdcd8d;

    --pt-accent: #d57a2c;

    --pt-dark: #222;

    --pt-white: #fff;

    --pt-soft:
        #fff8ef;

    --pt-border:
        rgba(139,82,7,.12);

    --pt-shadow:
        0 12px 35px
        rgba(70,40,10,.14);

}


/* =========================================================
   RESET
========================================================= */

.pt-navbar,
.pt-navbar *,
.pt-navbar *::before,
.pt-navbar *::after {

    box-sizing: border-box;

}


.pt-navbar {

    width: 100%;

    position: sticky;

    top: 0;

    z-index: 99999;

    background:
        rgba(253,205,141,.97);

    border-bottom:
        1px solid
        var(--pt-border);

    box-shadow:
        var(--pt-shadow);

    -webkit-backdrop-filter:
        blur(18px);

    backdrop-filter:
        blur(18px);

}


.pt-nav-container {

    width: 100%;

    max-width: 1500px;

    min-height: 68px;

    margin: 0 auto;

    padding:
        0 14px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 12px;

}


/* =========================================================
   BRAND
========================================================= */

.pt-brand {

    min-width: 0;

    height: 68px;

    display: flex;

    align-items: center;

    text-decoration: none;

}


.pt-brand img {

    width: auto;

    height: 48px;

    max-width: 145px;

    display: block;

    object-fit: contain;

    filter:
        drop-shadow(
            0 4px 10px
            rgba(0,0,0,.14)
        );

}


/* =========================================================
   MOBILE ACTIONS
========================================================= */

.pt-mobile-actions {

    margin-left: auto;

    display: flex;

    align-items: center;

    gap: 8px;

}


/* =========================================================
   MOBILE CART
========================================================= */

.pt-mobile-cart {

    width: 44px;

    height: 44px;

    position: relative;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 13px;

    color:
        var(--pt-primary);

    background:
        rgba(255,255,255,.94);

    text-decoration: none;

    box-shadow:
        0 5px 16px
        rgba(0,0,0,.08);

}


.pt-mobile-cart svg {

    width: 21px;

    height: 21px;

}


.pt-mobile-cart-badge {

    position: absolute;

    top: -4px;

    right: -4px;

    min-width: 18px;

    height: 18px;

    padding:
        0 4px;

    display: flex;

    align-items: center;

    justify-content: center;

    border:
        2px solid
        var(--pt-secondary);

    border-radius: 50px;

    background:
        var(--pt-primary);

    color:
        #fff;

    font-size: 9px;

    font-weight: 800;

    line-height: 1;

}


/* =========================================================
   MENU BUTTON
========================================================= */

.pt-menu-button {

    width: 44px;

    height: 44px;

    flex:
        0 0 44px;

    padding: 0;

    display: flex;

    flex-direction: column;

    align-items: center;

    justify-content: center;

    gap: 5px;

    border:
        1px solid
        rgba(139,82,7,.10);

    border-radius: 13px;

    background:
        #fff;

    color:
        var(--pt-primary);

    cursor: pointer;

    box-shadow:
        0 5px 16px
        rgba(0,0,0,.08);

}


.pt-menu-button span {

    width: 21px;

    height: 2px;

    border-radius: 10px;

    background:
        currentColor;

    transition:
        transform .25s ease,
        opacity .2s ease;

}


.pt-menu-button.open span:nth-child(1) {

    transform:
        translateY(7px)
        rotate(45deg);

}


.pt-menu-button.open span:nth-child(2) {

    opacity: 0;

}


.pt-menu-button.open span:nth-child(3) {

    transform:
        translateY(-7px)
        rotate(-45deg);

}


/* =========================================================
   MOBILE NAV MENU
========================================================= */

.pt-nav-menu {

    position: fixed;

    top: 0;

    right: 0;

    width:
        min(88vw, 390px);

    height: 100dvh;

    padding:
        0 15px;

    display: flex;

    flex-direction: column;

    background:
        #fffaf4;

    box-shadow:
        -15px 0 45px
        rgba(0,0,0,.18);

    overflow-y: auto;

    overscroll-behavior: contain;

    transform:
        translateX(105%);

    visibility: hidden;

    transition:
        transform .35s ease,
        visibility .35s ease;

}


.pt-nav-menu.open {

    transform:
        translateX(0);

    visibility: visible;

}


/* =========================================================
   MOBILE MENU HEADER
========================================================= */

.pt-mobile-menu-header {

    min-height: 88px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

    border-bottom:
        1px solid
        var(--pt-border);

}


.pt-mobile-menu-header small {

    display: block;

    margin-bottom: 3px;

    color:
        var(--pt-accent);

    font-size: 9px;

    font-weight: 800;

    letter-spacing:
        1.5px;

}


.pt-mobile-menu-header strong {

    display: block;

    color:
        var(--pt-dark);

    font-size: 24px;

    font-weight: 800;

}


.pt-close-button {

    width: 42px;

    height: 42px;

    flex:
        0 0 42px;

    border: 0;

    border-radius: 12px;

    background:
        var(--pt-secondary);

    color:
        var(--pt-primary-dark);

    font-size: 29px;

    line-height: 1;

    cursor: pointer;

}


/* =========================================================
   MAIN LINKS
========================================================= */

.pt-main-links {

    padding:
        15px 0;

    display: flex;

    flex-direction: column;

    gap: 8px;

}


/* =========================================================
   NAV LINK
========================================================= */

.pt-nav-link {

    min-height: 68px;

    padding:
        10px 11px;

    display: flex;

    align-items: center;

    gap: 12px;

    position: relative;

    border:
        1px solid
        transparent;

    border-radius: 17px;

    color:
        var(--pt-dark);

    background:
        rgba(255,255,255,.70);

    text-decoration: none;

    transition:
        background .2s ease,
        border-color .2s ease,
        transform .2s ease;

}


/* =========================================================
   LINK ICON
========================================================= */

.pt-link-icon {

    width: 43px;

    height: 43px;

    flex:
        0 0 43px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 13px;

    background:
        var(--pt-secondary);

    color:
        var(--pt-primary);

}


.pt-link-icon svg {

    width: 21px;

    height: 21px;

}


/* =========================================================
   LINK CONTENT
========================================================= */

.pt-link-content {

    min-width: 0;

    flex: 1;

}


.pt-link-content strong {

    display: block;

    margin-bottom: 3px;

    color:
        var(--pt-dark);

    font-size: 15px;

    font-weight: 700;

    line-height: 1.2;

}


.pt-link-content small {

    display: block;

    color:
        #8a7867;

    font-size: 10.5px;

    font-weight: 500;

    line-height: 1.3;

}


/* =========================================================
   ARROW
========================================================= */

.pt-link-arrow {

    flex:
        0 0 auto;

    color:
        #b49576;

    font-size: 19px;

    transition:
        transform .2s ease;

}


/* =========================================================
   ACTIVE
========================================================= */

.pt-nav-link.active {

    border-color:
        rgba(139,82,7,.20);

    background:
        linear-gradient(
            135deg,
            #fff,
            #fff6e9
        );

    box-shadow:
        0 8px 22px
        rgba(139,82,7,.10);

}


.pt-nav-link.active
.pt-link-icon {

    background:
        var(--pt-primary);

    color:
        #fff;

}


.pt-nav-link.active
.pt-link-arrow {

    color:
        var(--pt-primary);

}


/* =========================================================
   USER SECTION
========================================================= */

.pt-user-section {

    margin-top: auto;

    padding:
        12px 0;

    display: grid;

    grid-template-columns:
        repeat(2, minmax(0, 1fr));

    gap: 8px;

    border-top:
        1px solid
        var(--pt-border);

}


/* =========================================================
   USER LINK
========================================================= */

.pt-user-link {

    min-height: 48px;

    position: relative;

    padding:
        8px 10px;

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    border:
        1px solid
        var(--pt-border);

    border-radius: 13px;

    background:
        #fff;

    color:
        var(--pt-dark);

    text-decoration: none;

    font-size: 12px;

    font-weight: 700;

}


.pt-user-link.active {

    border-color:
        rgba(139,82,7,.25);

    color:
        var(--pt-primary);

    background:
        #fff7ea;

}


/* =========================================================
   USER ICON
========================================================= */

.pt-user-icon {

    position: relative;

    font-size: 17px;

    line-height: 1;

}


.pt-user-icon b {

    position: absolute;

    top: -8px;

    right: -10px;

    min-width: 15px;

    height: 15px;

    padding:
        0 3px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 50px;

    background:
        var(--pt-primary);

    color:
        #fff;

    font-size: 7px;

}


/* =========================================================
   LOGOUT
========================================================= */

.pt-user-link.pt-logout {

    color:
        #9a3b2f;

}


/* =========================================================
   REGISTER
========================================================= */

.pt-register-button {

    min-height: 48px;

    grid-column:
        1 / -1;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 13px;

    background:
        linear-gradient(
            135deg,
            var(--pt-primary),
            var(--pt-accent)
        );

    color:
        #fff;

    text-decoration: none;

    font-size: 12px;

    font-weight: 700;

    box-shadow:
        0 8px 20px
        rgba(139,82,7,.20);

}


/* =========================================================
   MOBILE FOOTER
========================================================= */

.pt-mobile-footer {

    padding:
        10px 0 20px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 10px;

    color:
        #9a8978;

    font-size: 9px;

}


/* =========================================================
   OVERLAY
========================================================= */

.pt-menu-overlay {

    position: fixed;

    inset: 0;

    z-index: 99998;

    background:
        rgba(25,15,5,.45);

    opacity: 0;

    visibility: hidden;

    pointer-events: none;

    transition:
        opacity .3s ease,
        visibility .3s ease;

}


.pt-menu-overlay.open {

    opacity: 1;

    visibility: visible;

    pointer-events: auto;

}


/* =========================================================
   DESKTOP
========================================================= */

@media (min-width: 821px) {

    .pt-nav-container {

        min-height: 78px;

        padding:
            0 25px;

    }


    .pt-brand {

        height: 78px;

    }


    .pt-brand img {

        height: 60px;

        max-width: 185px;

    }


    .pt-mobile-actions {

        display: none;

    }


    .pt-nav-menu {

        position: static;

        width: auto;

        height: auto;

        padding: 0;

        display: flex;

        flex-direction: row;

        align-items: center;

        background: transparent;

        box-shadow: none;

        overflow: visible;

        transform: none;

        visibility: visible;

    }


    .pt-mobile-menu-header {

        display: none;

    }


    .pt-main-links {

        padding: 0;

        flex-direction: row;

        align-items: center;

        gap: 4px;

    }


    .pt-nav-link {

        min-height: 45px;

        padding:
            9px 12px;

        border: 0;

        border-radius: 13px;

        background: transparent;

    }


    .pt-link-icon {

        width: 19px;

        height: 19px;

        flex-basis: 19px;

        border-radius: 0;

        background: transparent;

        color:
            currentColor;

    }


    .pt-link-icon svg {

        width: 19px;

        height: 19px;

    }


    .pt-link-content strong {

        margin: 0;

        font-size: 13px;

    }


    .pt-link-content small {

        display: none;

    }


    .pt-link-arrow {

        display: none;

    }


    .pt-nav-link:hover {

        color:
            var(--pt-primary);

        background:
            rgba(255,255,255,.90);

        transform:
            translateY(-2px);

    }


    .pt-nav-link.active {

        color:
            var(--pt-primary);

        background:
            #fff;

    }


    .pt-nav-link.active
    .pt-link-icon {

        background: transparent;

        color:
            var(--pt-primary);

    }


    .pt-user-section {

        margin: 0 0 0 6px;

        padding: 0;

        display: flex;

        align-items: center;

        border: 0;

    }


    .pt-user-link {

        min-height: 45px;

        padding:
            8px 11px;

        border: 0;

        background: transparent;

        border-radius: 13px;

        font-size: 13px;

    }


    .pt-user-link:hover {

        background:
            rgba(255,255,255,.90);

        color:
            var(--pt-primary);

    }


    .pt-register-button {

        min-height: 45px;

        padding:
            0 16px;

        grid-column: auto;

        border-radius: 12px;

    }


    .pt-mobile-footer,
    .pt-menu-overlay {

        display: none;

    }

}


/* =========================================================
   LARGE DESKTOP
========================================================= */

@media (min-width: 1200px) {

    .pt-nav-container {

        padding:
            0 35px;

    }


    .pt-main-links {

        gap: 6px;

    }


    .pt-nav-link {

        padding:
            9px 14px;

    }


    .pt-user-link {

        padding:
            8px 13px;

    }

}


/* =========================================================
   TABLET
========================================================= */

@media (min-width: 821px) and (max-width: 1100px) {

    .pt-nav-container {

        padding:
            0 16px;

        gap: 10px;

    }


    .pt-brand img {

        height: 52px;

        max-width: 155px;

    }


    .pt-nav-link {

        padding:
            8px 8px;

    }


    .pt-link-content strong {

        font-size: 11.5px;

    }


    .pt-user-link {

        padding:
            8px 7px;

        font-size: 11.5px;

    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 480px) {

    .pt-nav-container {

        min-height: 64px;

        padding:
            0 11px;

    }


    .pt-brand {

        height: 64px;

    }


    .pt-brand img {

        height: 45px;

        max-width: 135px;

    }


    .pt-mobile-cart,
    .pt-menu-button {

        width: 42px;

        height: 42px;

        flex-basis: 42px;

    }


    .pt-nav-menu {

        width:
            min(92vw, 380px);

        padding:
            0 13px;

    }


    .pt-mobile-menu-header {

        min-height: 82px;

    }


    .pt-mobile-menu-header strong {

        font-size: 22px;

    }


    .pt-nav-link {

        min-height: 64px;

    }

}


/* =========================================================
   EXTRA SMALL MOBILE
========================================================= */

@media (max-width: 360px) {

    .pt-nav-container {

        padding:
            0 8px;

    }


    .pt-brand img {

        height: 42px;

        max-width: 125px;

    }


    .pt-mobile-actions {

        gap: 5px;

    }


    .pt-mobile-cart,
    .pt-menu-button {

        width: 40px;

        height: 40px;

        flex-basis: 40px;

    }


    .pt-nav-menu {

        width: 94vw;

        padding:
            0 11px;

    }


    .pt-link-content small {

        font-size: 9.5px;

    }

}


/* =========================================================
   REDUCED MOTION
========================================================= */

@media (prefers-reduced-motion: reduce) {

    .pt-navbar *,
    .pt-navbar *::before,
    .pt-navbar *::after,
    .pt-menu-overlay {

        transition: none !important;

        animation: none !important;

    }

}

</style>


<script>

/* =========================================================
   PARADISE TAILORS
   NAVBAR JAVASCRIPT
========================================================= */

(function () {

    "use strict";


    const navbar =
        document.getElementById(
            "ptNavbar"
        );

    const menu =
        document.getElementById(
            "ptNavMenu"
        );

    const menuButton =
        document.getElementById(
            "ptMenuButton"
        );

    const closeButton =
        document.getElementById(
            "ptCloseButton"
        );

    const overlay =
        document.getElementById(
            "ptMenuOverlay"
        );


    if (
        !navbar ||
        !menu ||
        !menuButton ||
        !closeButton ||
        !overlay
    ) {

        return;

    }


    /* =====================================================
       OPEN MENU
    ===================================================== */

    function openMenu() {

        menu.classList.add(
            "open"
        );

        overlay.classList.add(
            "open"
        );

        menuButton.classList.add(
            "open"
        );

        menuButton.setAttribute(
            "aria-expanded",
            "true"
        );

        menuButton.setAttribute(
            "aria-label",
            "Close navigation"
        );

        overlay.setAttribute(
            "aria-hidden",
            "false"
        );

        document.body.style.overflow =
            "hidden";

    }


    /* =====================================================
       CLOSE MENU
    ===================================================== */

    function closeMenu() {

        menu.classList.remove(
            "open"
        );

        overlay.classList.remove(
            "open"
        );

        menuButton.classList.remove(
            "open"
        );

        menuButton.setAttribute(
            "aria-expanded",
            "false"
        );

        menuButton.setAttribute(
            "aria-label",
            "Open navigation"
        );

        overlay.setAttribute(
            "aria-hidden",
            "true"
        );

        document.body.style.overflow =
            "";

    }


    /* =====================================================
       TOGGLE
    ===================================================== */

    menuButton.addEventListener(
        "click",
        function () {

            if (
                menu.classList.contains(
                    "open"
                )
            ) {

                closeMenu();

            } else {

                openMenu();

            }

        }
    );


    /* =====================================================
       CLOSE BUTTON
    ===================================================== */

    closeButton.addEventListener(
        "click",
        closeMenu
    );


    /* =====================================================
       OVERLAY
    ===================================================== */

    overlay.addEventListener(
        "click",
        closeMenu
    );


    /* =====================================================
       NAV LINKS
    ===================================================== */

    menu
        .querySelectorAll("a")
        .forEach(function (link) {

            link.addEventListener(
                "click",
                function () {

                    closeMenu();

                }
            );

        });


    /* =====================================================
       ESCAPE
    ===================================================== */

    document.addEventListener(
        "keydown",
        function (event) {

            if (
                event.key === "Escape" &&
                menu.classList.contains("open")
            ) {

                closeMenu();

            }

        }
    );


    /* =====================================================
       DESKTOP RESIZE
    ===================================================== */

    window.addEventListener(
        "resize",
        function () {

            if (
                window.innerWidth >= 821
            ) {

                closeMenu();

            }

        }
    );


    /* =====================================================
       BACK BUTTON / PAGE RESTORE
    ===================================================== */

    window.addEventListener(
        "pageshow",
        function () {

            if (
                window.innerWidth >= 821
            ) {

                closeMenu();

            }

        }
    );


})();

</script>