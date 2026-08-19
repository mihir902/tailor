<?php

/* =========================================================
   PARADISE TAILORS
   LOGIN / REGISTER RESPONSIVE POPUP
========================================================= */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
 * Already logged in
 */
if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
    return;
}

/*
 * CSRF helper
 */
$functionsFile = __DIR__ . "/project/functions.php";

if (file_exists($functionsFile)) {
    require_once $functionsFile;
}

?>

<style>

/* =========================================================
   POPUP ROOT
========================================================= */

#loginPopup,
#loginPopup * {
    box-sizing: border-box;
}

#loginPopup {
    --popup-primary: #8b5207;
    --popup-secondary: #fdcd8d;
    --popup-accent: #d57a2c;
    --popup-dark: #222;
    --popup-text: #444;
    --popup-muted: #777;
    --popup-border: #ece7e1;
    --popup-white: #fff;

    position: fixed;
    inset: 0;

    width: 100%;
    height: 100%;
    height: 100dvh;

    display: none;
    align-items: center;
    justify-content: center;

    padding:
        max(14px, env(safe-area-inset-top))
        max(14px, env(safe-area-inset-right))
        max(14px, env(safe-area-inset-bottom))
        max(14px, env(safe-area-inset-left));

    z-index: 999999;

    font-family:
        "Poppins",
        Arial,
        sans-serif;

    background:
        rgba(0, 0, 0, .72);

    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);

    opacity: 0;

    transition:
        opacity .3s ease;

    overscroll-behavior: contain;
}

#loginPopup.show {
    opacity: 1;
}


/* =========================================================
   POPUP CONTAINER
========================================================= */

#loginPopup .popup-container {

    position: relative;

    width: min(1080px, 100%);

    height: min(680px, 94dvh);

    min-height: 500px;

    display: grid;

    grid-template-columns:
        minmax(330px, .92fr)
        minmax(420px, 1.08fr);

    overflow: hidden;

    background: #fff;

    border-radius: 28px;

    box-shadow:
        0 30px 90px rgba(0,0,0,.35);

    transform:
        translateY(30px)
        scale(.96);

    animation:
        popupOpen .45s
        cubic-bezier(.22,1,.36,1)
        forwards;

    isolation: isolate;
}

@keyframes popupOpen {

    from {
        opacity: 0;

        transform:
            translateY(30px)
            scale(.96);
    }

    to {
        opacity: 1;

        transform:
            translateY(0)
            scale(1);
    }
}


/* =========================================================
   CLOSE BUTTON
========================================================= */

#loginPopup .popup-close {

    position: absolute;

    top: 16px;
    right: 16px;

    z-index: 100;

    width: 44px;
    height: 44px;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 0;

    border: 0;

    border-radius: 50%;

    background:
        rgba(255,255,255,.96);

    color: #333;

    font-size: 20px;
    line-height: 1;

    cursor: pointer;

    box-shadow:
        0 8px 25px rgba(0,0,0,.18);

    transition:
        transform .25s ease,
        background .25s ease,
        color .25s ease;
}

#loginPopup .popup-close:hover {

    background:
        var(--popup-primary);

    color: #fff;

    transform:
        rotate(90deg)
        scale(1.05);
}

#loginPopup .popup-close:focus-visible {

    outline:
        3px solid
        rgba(139,82,7,.35);

    outline-offset: 3px;
}


/* =========================================================
   LEFT PANEL
========================================================= */

#loginPopup .popup-left {

    position: relative;

    min-width: 0;
    min-height: 0;

    overflow: hidden;

    background:
        url("images/popup-banner.jpg")
        center / cover
        no-repeat;
}

#loginPopup .popup-overlay-dark {

    position: absolute;
    inset: 0;

    display: flex;

    flex-direction: column;

    align-items: center;
    justify-content: center;

    padding: 45px 35px;

    text-align: center;

    color: #fff;

    background:
        linear-gradient(
            145deg,
            rgba(0,0,0,.38),
            rgba(139,82,7,.88)
        );
}


/* =========================================================
   LOGO
========================================================= */

#loginPopup .popup-logo {

    display: block;

    width: 115px;
    height: auto;

    max-width: 38%;

    margin-bottom: 20px;

    object-fit: contain;

    filter:
        drop-shadow(
            0 10px 20px
            rgba(0,0,0,.28)
        );

    animation:
        popupLogoFloat
        4s ease-in-out infinite;
}

@keyframes popupLogoFloat {

    0%,
    100% {
        transform:
            translateY(0);
    }

    50% {
        transform:
            translateY(-7px);
    }
}


/* =========================================================
   LEFT TITLE
========================================================= */

#loginPopup .popup-overlay-dark h1 {

    margin:
        0 0 10px;

    font-size:
        clamp(28px, 3vw, 40px);

    line-height:
        1.15;

    font-weight:
        800;

    letter-spacing:
        -.5px;

    text-shadow:
        0 5px 20px
        rgba(0,0,0,.25);
}

#loginPopup .popup-overlay-dark > p {

    width: 100%;
    max-width: 390px;

    margin: 0;

    font-size: 15px;

    line-height: 1.65;

    color:
        rgba(255,255,255,.94);
}


/* =========================================================
   FEATURES
========================================================= */

#loginPopup .popup-features {

    width: 100%;
    max-width: 380px;

    margin-top: 28px;

    display: grid;

    grid-template-columns:
        repeat(2, minmax(0, 1fr));

    gap: 10px;
}

#loginPopup .popup-feature {

    min-height: 50px;

    display: flex;

    align-items: center;
    justify-content: center;

    padding: 9px;

    text-align: center;

    border:
        1px solid
        rgba(255,255,255,.22);

    border-radius: 14px;

    background:
        rgba(255,255,255,.13);

    backdrop-filter:
        blur(10px);

    -webkit-backdrop-filter:
        blur(10px);

    font-size: 12px;

    font-weight: 600;

    transition:
        transform .25s ease,
        background .25s ease;
}

#loginPopup .popup-feature:hover {

    transform:
        translateY(-3px);

    background:
        rgba(255,255,255,.22);
}


/* =========================================================
   RIGHT PANEL
========================================================= */

#loginPopup .popup-right {

    min-width: 0;
    min-height: 0;

    display: flex;

    flex-direction: column;

    justify-content: center;

    overflow-y: auto;

    overflow-x: hidden;

    padding:
        55px clamp(30px, 5vw, 65px);

    background:
        radial-gradient(
            circle at top right,
            rgba(253,205,141,.22),
            transparent 35%
        ),
        #fff;

    scrollbar-width:
        thin;

    scrollbar-color:
        #d8c5ac
        transparent;
}


/* =========================================================
   TABS
========================================================= */

#loginPopup .popup-tabs {

    width: 100%;

    display: flex;

    gap: 4px;

    padding: 5px;

    margin-bottom: 28px;

    border-radius: 60px;

    background:
        #f5f3f0;
}

#loginPopup .popup-tab {

    flex: 1;

    min-width: 0;

    height: 50px;

    padding: 0 15px;

    border: 0;

    border-radius: 50px;

    background:
        transparent;

    color:
        #777;

    font-family:
        inherit;

    font-size:
        15px;

    font-weight:
        700;

    cursor:
        pointer;

    transition:
        color .25s ease,
        background .25s ease,
        box-shadow .25s ease;
}

#loginPopup .popup-tab:hover {

    color:
        var(--popup-primary);
}

#loginPopup .popup-tab.active {

    color: #fff;

    background:
        linear-gradient(
            135deg,
            var(--popup-primary),
            var(--popup-accent)
        );

    box-shadow:
        0 9px 24px
        rgba(139,82,7,.25);
}


/* =========================================================
   FORM
========================================================= */

#loginPopup .popup-form {

    width: 100%;

    animation:
        popupFormFade
        .25s ease;
}

@keyframes popupFormFade {

    from {
        opacity: 0;

        transform:
            translateY(7px);
    }

    to {
        opacity: 1;

        transform:
            translateY(0);
    }
}

#loginPopup .popup-form h2 {

    margin:
        0 0 7px;

    color:
        var(--popup-dark);

    font-size:
        clamp(24px, 3vw, 32px);

    line-height:
        1.2;

    font-weight:
        800;

    letter-spacing:
        -.4px;
}

#loginPopup .popup-form-description {

    margin:
        0 0 24px;

    color:
        var(--popup-muted);

    font-size:
        13px;

    line-height:
        1.6;
}


/* =========================================================
   FORM ELEMENTS
========================================================= */

#loginPopup .popup-form form {

    width: 100%;

    display:
        flex;

    flex-direction:
        column;

    gap:
        12px;
}

#loginPopup .popup-form input {

    width: 100%;

    min-width: 0;

    height: 54px;

    padding:
        0 18px;

    border:
        2px solid
        var(--popup-border);

    border-radius:
        14px;

    outline:
        none;

    background:
        #fff;

    color:
        #222;

    font-family:
        inherit;

    font-size:
        14px;

    transition:
        border-color .25s ease,
        box-shadow .25s ease,
        background .25s ease;
}

#loginPopup .popup-form input::placeholder {

    color:
        #aaa;
}

#loginPopup .popup-form input:hover {

    border-color:
        #d8c5ac;
}

#loginPopup .popup-form input:focus {

    border-color:
        var(--popup-primary);

    background:
        #fff;

    box-shadow:
        0 0 0 4px
        rgba(139,82,7,.08);
}


/* =========================================================
   MAIN BUTTON
========================================================= */

#loginPopup .popup-main-btn {

    width: 100%;

    min-height: 55px;

    margin-top: 5px;

    padding:
        0 20px;

    border: 0;

    border-radius:
        14px;

    background:
        linear-gradient(
            135deg,
            var(--popup-primary),
            var(--popup-accent)
        );

    color:
        #fff;

    font-family:
        inherit;

    font-size:
        15px;

    font-weight:
        700;

    cursor:
        pointer;

    box-shadow:
        0 12px 28px
        rgba(139,82,7,.25);

    transition:
        transform .25s ease,
        box-shadow .25s ease,
        opacity .25s ease;
}

#loginPopup .popup-main-btn:hover {

    transform:
        translateY(-2px);

    box-shadow:
        0 17px 35px
        rgba(139,82,7,.32);
}

#loginPopup .popup-main-btn:active {

    transform:
        translateY(0);
}

#loginPopup .popup-main-btn:disabled {

    opacity:
        .7;

    cursor:
        not-allowed;

    transform:
        none;
}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 900px) {

    #loginPopup {

        padding:
            12px;
    }

    #loginPopup .popup-container {

        width:
            min(560px, 100%);

        height:
            min(94dvh, 760px);

        min-height:
            0;

        display:
            flex;

        flex-direction:
            column;

        overflow:
            hidden;

        border-radius:
            24px;
    }

    #loginPopup .popup-left {

        flex:
            0 0 230px;

        width:
            100%;

        min-height:
            230px;
    }

    #loginPopup .popup-overlay-dark {

        padding:
            25px 20px;
    }

    #loginPopup .popup-logo {

        width:
            75px;

        margin-bottom:
            10px;
    }

    #loginPopup .popup-overlay-dark h1 {

        font-size:
            27px;
    }

    #loginPopup .popup-overlay-dark > p {

        font-size:
            12px;
    }

    #loginPopup .popup-features {

        max-width:
            420px;

        margin-top:
            15px;
    }

    #loginPopup .popup-feature {

        min-height:
            42px;

        font-size:
            11px;
    }

    #loginPopup .popup-right {

        flex:
            1;

        width:
            100%;

        justify-content:
            flex-start;

        padding:
            28px 30px 32px;

        overflow-y:
            auto;
    }

    #loginPopup .popup-tabs {

        margin-bottom:
            22px;
    }
}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 600px) {

    #loginPopup {

        align-items:
            center;

        padding:
            8px;
    }

    #loginPopup .popup-container {

        width:
            100%;

        height:
            min(96dvh, 760px);

        border-radius:
            20px;
    }

    #loginPopup .popup-close {

        top:
            9px;

        right:
            9px;

        width:
            37px;

        height:
            37px;

        font-size:
            17px;
    }

    #loginPopup .popup-left {

        flex:
            0 0 185px;

        min-height:
            185px;
    }

    #loginPopup .popup-overlay-dark {

        padding:
            22px 16px;
    }

    #loginPopup .popup-logo {

        width:
            58px;

        max-width:
            25%;

        margin-bottom:
            7px;
    }

    #loginPopup .popup-overlay-dark h1 {

        margin-bottom:
            5px;

        font-size:
            22px;
    }

    #loginPopup .popup-overlay-dark > p {

        max-width:
            300px;

        font-size:
            10px;

        line-height:
            1.45;
    }

    #loginPopup .popup-features {

        width:
            min(100%, 330px);

        margin-top:
            10px;

        gap:
            5px;
    }

    #loginPopup .popup-feature {

        min-height:
            32px;

        padding:
            5px 4px;

        border-radius:
            9px;

        font-size:
            8px;
    }

    #loginPopup .popup-right {

        padding:
            20px 16px 25px;
    }

    #loginPopup .popup-tabs {

        padding:
            4px;

        margin-bottom:
            20px;

        border-radius:
            50px;
    }

    #loginPopup .popup-tab {

        height:
            43px;

        padding:
            0 10px;

        font-size:
            13px;
    }

    #loginPopup .popup-form h2 {

        font-size:
            23px;
    }

    #loginPopup .popup-form-description {

        margin-bottom:
            18px;

        font-size:
            11px;
    }

    #loginPopup .popup-form form {

        gap:
            10px;
    }

    #loginPopup .popup-form input {

        height:
            50px;

        padding:
            0 15px;

        border-radius:
            12px;

        font-size:
            13px;
    }

    #loginPopup .popup-main-btn {

        min-height:
            50px;

        border-radius:
            12px;

        font-size:
            13px;
    }
}


/* =========================================================
   VERY SMALL MOBILE
========================================================= */

@media (max-width: 380px) {

    #loginPopup {

        padding:
            5px;
    }

    #loginPopup .popup-container {

        height:
            98dvh;

        border-radius:
            17px;
    }

    #loginPopup .popup-left {

        flex-basis:
            160px;

        min-height:
            160px;
    }

    #loginPopup .popup-overlay-dark {

        padding:
            17px 12px;
    }

    #loginPopup .popup-logo {

        width:
            48px;

        margin-bottom:
            5px;
    }

    #loginPopup .popup-overlay-dark h1 {

        font-size:
            19px;
    }

    #loginPopup .popup-overlay-dark > p {

        font-size:
            9px;
    }

    #loginPopup .popup-features {

        margin-top:
            7px;
    }

    #loginPopup .popup-feature {

        min-height:
            27px;

        font-size:
            7px;
    }

    #loginPopup .popup-right {

        padding:
            16px 13px 20px;
    }

    #loginPopup .popup-tabs {

        margin-bottom:
            16px;
    }

    #loginPopup .popup-tab {

        height:
            39px;

        font-size:
            12px;
    }

    #loginPopup .popup-form h2 {

        font-size:
            21px;
    }

    #loginPopup .popup-form-description {

        margin-bottom:
            14px;

        font-size:
            10px;
    }

    #loginPopup .popup-form input {

        height:
            46px;

        font-size:
            12px;
    }

    #loginPopup .popup-main-btn {

        min-height:
            46px;

        font-size:
            12px;
    }
}


/* =========================================================
   LANDSCAPE MOBILE
========================================================= */

@media (max-height: 650px) and (max-width: 900px) {

    #loginPopup .popup-container {

        height:
            96dvh;
    }

    #loginPopup .popup-left {

        flex-basis:
            145px;

        min-height:
            145px;
    }

    #loginPopup .popup-overlay-dark {

        padding:
            14px;
    }

    #loginPopup .popup-logo {

        width:
            45px;

        margin-bottom:
            4px;
    }

    #loginPopup .popup-overlay-dark h1 {

        font-size:
            19px;
    }

    #loginPopup .popup-overlay-dark > p {

        display:
            none;
    }

    #loginPopup .popup-features {

        margin-top:
            7px;
    }

    #loginPopup .popup-feature {

        min-height:
            27px;

        font-size:
            8px;
    }

    #loginPopup .popup-right {

        padding:
            16px 25px 20px;
    }
}


/* =========================================================
   REDUCED MOTION
========================================================= */

@media (prefers-reduced-motion: reduce) {

    #loginPopup,
    #loginPopup *,
    #loginPopup .popup-container,
    #loginPopup .popup-logo,
    #loginPopup .popup-form {

        animation:
            none !important;

        transition:
            none !important;
    }
}

</style>


<!-- =========================================================
     POPUP
========================================================= -->

<div
    id="loginPopup"
    aria-hidden="true">

    <div
        class="popup-container"
        role="dialog"
        aria-modal="true"
        aria-label="Paradise Tailors Account">

        <!-- CLOSE -->

        <button
            type="button"
            class="popup-close"
            id="popupClose"
            aria-label="Close popup">

            ✕

        </button>


        <!-- =================================================
             LEFT PANEL
        ================================================== -->

        <div class="popup-left">

            <div class="popup-overlay-dark">

                <img
                    src="images/logo.png"
                    class="popup-logo"
                    alt="Paradise Tailors"
                    width="115"
                    height="115"
                    decoding="async">

                <h1>
                    Paradise Tailors
                </h1>

                <p>
                    Premium Stitching, Shopping &
                    Embroidery Services
                </p>


                <div class="popup-features">

                    <div class="popup-feature">
                        🧵 Perfect Stitching
                    </div>

                    <div class="popup-feature">
                        🚚 Fast Delivery
                    </div>

                    <div class="popup-feature">
                        ⭐ Premium Quality
                    </div>

                    <div class="popup-feature">
                        💯 Perfect Fitting
                    </div>

                </div>

            </div>

        </div>


        <!-- =================================================
             RIGHT PANEL
        ================================================== -->

        <div class="popup-right">


            <!-- TABS -->

            <div
                class="popup-tabs"
                role="tablist"
                aria-label="Account">

                <button
                    type="button"
                    class="popup-tab active"
                    id="loginTab"
                    role="tab"
                    aria-selected="true">

                    Login

                </button>

                <button
                    type="button"
                    class="popup-tab"
                    id="registerTab"
                    role="tab"
                    aria-selected="false">

                    Register

                </button>

            </div>


            <!-- =================================================
                 LOGIN FORM
            ================================================== -->

            <div
                id="loginForm"
                class="popup-form">

                <h2>
                    Welcome Back 👋
                </h2>

                <p class="popup-form-description">
                    Login to your Paradise Tailors account.
                </p>


                <form
                    action="login.php"
                    method="POST"
                    autocomplete="on">

                    <?php

                    if (function_exists('csrf_field')) {
                        echo csrf_field();
                    }

                    ?>

                    <input
                        type="email"
                        name="email"
                        placeholder="Email Address"
                        autocomplete="email"
                        inputmode="email"
                        required>

                    <input
                        type="password"
                        name="password"
                        placeholder="Password"
                        autocomplete="current-password"
                        required>

                    <button
                        type="submit"
                        class="popup-main-btn">

                        Login

                    </button>

                </form>

            </div>


            <!-- =================================================
                 REGISTER FORM
            ================================================== -->

            <div
                id="registerForm"
                class="popup-form"
                style="display:none;">

                <h2>
                    Create Account ✨
                </h2>

                <p class="popup-form-description">
                    Join Paradise Tailors and enjoy our services.
                </p>


                <form
                    action="register.php"
                    method="POST"
                    autocomplete="on">

                    <?php

                    if (function_exists('csrf_field')) {
                        echo csrf_field();
                    }

                    ?>

                    <input
                        type="text"
                        name="username"
                        placeholder="Username"
                        autocomplete="username"
                        required>

                    <input
                        type="email"
                        name="email"
                        placeholder="Email Address"
                        autocomplete="email"
                        inputmode="email"
                        required>

                    <input
                        type="tel"
                        name="mobile"
                        placeholder="Mobile Number"
                        autocomplete="tel"
                        inputmode="tel"
                        required>

                    <input
                        type="password"
                        name="password"
                        placeholder="Create Password"
                        autocomplete="new-password"
                        minlength="6"
                        required>

                    <input
                        type="password"
                        name="confirm_password"
                        placeholder="Confirm Password"
                        autocomplete="new-password"
                        minlength="6"
                        required>

                    <button
                        type="submit"
                        class="popup-main-btn">

                        Create Account

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>


<script>

(function () {

    "use strict";


    /* =====================================================
       ELEMENTS
    ===================================================== */

    const popup =
        document.getElementById("loginPopup");

    const closeButton =
        document.getElementById("popupClose");

    const loginTab =
        document.getElementById("loginTab");

    const registerTab =
        document.getElementById("registerTab");

    const loginForm =
        document.getElementById("loginForm");

    const registerForm =
        document.getElementById("registerForm");


    /* =====================================================
       SAFETY CHECK
    ===================================================== */

    if (
        !popup ||
        !closeButton ||
        !loginTab ||
        !registerTab ||
        !loginForm ||
        !registerForm
    ) {
        return;
    }


    /* =====================================================
       BODY SCROLL LOCK
    ===================================================== */

    let previousBodyOverflow = "";


    function lockBodyScroll() {

        previousBodyOverflow =
            document.body.style.overflow;

        document.body.style.overflow =
            "hidden";
    }


    function unlockBodyScroll() {

        document.body.style.overflow =
            previousBodyOverflow || "";
    }


    /* =====================================================
       SHOW POPUP
    ===================================================== */

    function showPopup() {

        popup.style.display =
            "flex";

        lockBodyScroll();

        requestAnimationFrame(function () {

            popup.classList.add("show");

            popup.setAttribute(
                "aria-hidden",
                "false"
            );

        });
    }


    /* =====================================================
       CLOSE POPUP
    ===================================================== */

    function closePopup() {

        popup.classList.remove("show");

        popup.setAttribute(
            "aria-hidden",
            "true"
        );

        unlockBodyScroll();

        setTimeout(function () {

            if (
                !popup.classList.contains("show")
            ) {

                popup.style.display =
                    "none";

            }

        }, 300);
    }


    /* =====================================================
       LOGIN TAB
    ===================================================== */

    loginTab.addEventListener(
        "click",
        function () {

            loginTab.classList.add("active");

            registerTab.classList.remove("active");

            loginTab.setAttribute(
                "aria-selected",
                "true"
            );

            registerTab.setAttribute(
                "aria-selected",
                "false"
            );

            loginForm.style.display =
                "block";

            registerForm.style.display =
                "none";

        }
    );


    /* =====================================================
       REGISTER TAB
    ===================================================== */

    registerTab.addEventListener(
        "click",
        function () {

            registerTab.classList.add("active");

            loginTab.classList.remove("active");

            registerTab.setAttribute(
                "aria-selected",
                "true"
            );

            loginTab.setAttribute(
                "aria-selected",
                "false"
            );

            registerForm.style.display =
                "block";

            loginForm.style.display =
                "none";

        }
    );


    /* =====================================================
       CLOSE BUTTON
    ===================================================== */

    closeButton.addEventListener(
        "click",
        closePopup
    );


    /* =====================================================
       CLICK OUTSIDE
    ===================================================== */

    popup.addEventListener(
        "click",
        function (event) {

            if (
                event.target === popup
            ) {

                closePopup();

            }

        }
    );


    /* =====================================================
       ESC KEY
    ===================================================== */

    document.addEventListener(
        "keydown",
        function (event) {

            if (
                event.key === "Escape" &&
                popup.classList.contains("show")
            ) {

                closePopup();

            }

        }
    );


    /* =====================================================
       FORM SUBMIT
    ===================================================== */

    const forms =
        popup.querySelectorAll("form");


    forms.forEach(function (form) {

        form.addEventListener(
            "submit",
            function () {

                const button =
                    form.querySelector(
                        "button[type='submit']"
                    );

                if (!button) {
                    return;
                }

                button.disabled =
                    true;

                if (
                    form.action.includes(
                        "register.php"
                    )
                ) {

                    button.textContent =
                        "Creating Account...";

                } else {

                    button.textContent =
                        "Logging in...";

                }

            }
        );

    });


    /* =====================================================
       AUTO OPEN
       3 SECONDS
    ===================================================== */

    window.setTimeout(
        showPopup,
        3000
    );


})();

</script>