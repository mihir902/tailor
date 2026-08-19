<?php

require_once "project/db.php";
require_once "project/functions.php";

/* =========================================================
   USER ALREADY LOGGED IN
========================================================= */

if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit;
}


/* =========================================================
   MESSAGES
========================================================= */

$error   = "";
$success = "";


/* =========================================================
   REGISTER
========================================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    require_csrf();

    $username = trim($_POST['username'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $mobile = trim($_POST['mobile'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';


    /* -------------------------
       VALIDATION
    ------------------------- */

    if (
        empty($username) ||
        empty($email) ||
        empty($mobile) ||
        empty($password) ||
        empty($confirm_password)
    ) {

        $error = "Please fill all fields.";

    }

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    }

    elseif (!preg_match('/^[0-9+\-\s]{7,15}$/', $mobile)) {

        $error = "Please enter a valid mobile number.";

    }

    elseif (strlen($password) < 6) {

        $error = "Password must contain at least 6 characters.";

    }

    elseif ($password !== $confirm_password) {

        $error = "Password and Confirm Password do not match.";

    }

    else {

        /* -------------------------
           CHECK EXISTING USER
        ------------------------- */

        $check = $db->prepare(
            "SELECT id FROM users WHERE email=? OR mobile=?"
        );

        $check->bindValue(1, $email);
        $check->bindValue(2, $mobile);

        $result = $check->execute();

        if ($result->fetchArray(SQLITE3_ASSOC)) {

            $error =
                "An account with this email or mobile number already exists.";

        }

        else {

            /* -------------------------
               PASSWORD HASH
            ------------------------- */

            $passwordHash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );


            /* -------------------------
               INSERT USER
            ------------------------- */

            $stmt = $db->prepare("
                INSERT INTO users
                (
                    username,
                    email,
                    mobile,
                    password
                )
                VALUES
                (
                    ?,
                    ?,
                    ?,
                    ?
                )
            ");

            $stmt->bindValue(1, $username);
            $stmt->bindValue(2, $email);
            $stmt->bindValue(3, $mobile);
            $stmt->bindValue(4, $passwordHash);


            if ($stmt->execute()) {

                session_regenerate_id(true);

                $_SESSION['user_id'] =
                    $db->lastInsertRowID();

                header("Location: profile.php");
                exit;

            }

            else {

                $error = "Registration failed.";

            }
        }
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0, viewport-fit=cover"
>

<title>Create Account | Paradise Tailors</title>


<!-- =====================================================
     GOOGLE FONT
===================================================== -->

<link rel="preconnect" href="https://fonts.googleapis.com">

<link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap"
    rel="stylesheet"
>


<style>

/* =========================================================
   COLOR SYSTEM
========================================================= */

:root {

    --primary: #8b5207;

    --primary-dark: #6f4105;

    --secondary: #fdcd8d;

    --accent: #d57a2c;

    --dark: #222;

    --white: #fff;

    --cream: #fffaf3;

    --cream-dark: #f7ead8;

    --text-soft: #806f5b;

    --border: #eadcca;

    --danger: #b94132;

    --success: #28734b;

}


/* =========================================================
   RESET
========================================================= */

* {

    margin: 0;

    padding: 0;

    box-sizing: border-box;

}


html,
body {

    width: 100%;

    min-height: 100%;

}


body {

    font-family: "Poppins", sans-serif;

    color: var(--dark);

    background:
        radial-gradient(
            circle at 10% 10%,
            rgba(253,205,141,.32),
            transparent 35%
        ),
        radial-gradient(
            circle at 90% 90%,
            rgba(213,122,44,.10),
            transparent 35%
        ),
        linear-gradient(
            135deg,
            #fffaf3,
            #f9eee0
        );

    overflow-x: hidden;

}


/* =========================================================
   MAIN WRAPPER

   Compact layout:
   Desktop -> card fits viewport
   Mobile  -> natural responsive layout
========================================================= */

.register-wrapper {

    width: 100%;

    min-height: calc(100dvh - 70px);

    display: flex;

    align-items: center;

    justify-content: center;

    padding: 18px;

}


/* =========================================================
   MAIN CARD
========================================================= */

.auth-shell {

    width: min(1080px, 100%);

    height: min(650px, calc(100dvh - 105px));

    min-height: 500px;

    display: grid;

    grid-template-columns: 43% 57%;

    background: var(--white);

    border-radius: 26px;

    overflow: hidden;

    position: relative;

    border: 1px solid rgba(139,82,7,.10);

    box-shadow:
        0 25px 65px rgba(34,34,34,.14);

}


/* =========================================================
   LEFT BRAND PANEL
========================================================= */

.illustration-panel {

    position: relative;

    overflow: hidden;

    background:
        linear-gradient(
            145deg,
            var(--primary),
            var(--primary-dark)
        );

    padding: 38px;

    display: flex;

    flex-direction: column;

    justify-content: space-between;

    color: var(--white);

}


/* Decorative circles */

.illustration-panel::before {

    content: "";

    position: absolute;

    width: 300px;

    height: 300px;

    border-radius: 50%;

    right: -145px;

    top: -135px;

    background: var(--secondary);

    opacity: .16;

}


.illustration-panel::after {

    content: "";

    position: absolute;

    width: 230px;

    height: 230px;

    border-radius: 50%;

    left: -120px;

    bottom: -125px;

    background: var(--accent);

    opacity: .18;

}


/* =========================================================
   BRAND CONTENT
========================================================= */

.brand-content {

    position: relative;

    z-index: 3;

}


.welcome-text {

    font-size: 13px;

    font-weight: 500;

    color: var(--secondary);

    margin-bottom: 4px;

    letter-spacing: .4px;

}


.brand-title {

    font-family: "Playfair Display", serif;

    font-size: clamp(32px, 3.2vw, 44px);

    line-height: 1.05;

    font-weight: 800;

    color: var(--white);

    margin-bottom: 10px;

}


.brand-description {

    max-width: 330px;

    font-size: 11px;

    line-height: 1.65;

    color: rgba(255,255,255,.80);

}


/* =========================================================
   IMAGE
========================================================= */

.illustration-art {

    position: absolute;

    left: 35px;

    right: 35px;

    bottom: 30px;

    top: 175px;

    display: flex;

    align-items: flex-end;

    justify-content: center;

    z-index: 2;

    pointer-events: none;

}


.illustration-art img {

    display: block;

    width: auto;

    height: auto;

    max-width: 100%;

    max-height: 100%;

    object-fit: contain;

    filter:
        drop-shadow(
            0 18px 28px rgba(0,0,0,.22)
        );

}


/* =========================================================
   BRAND FOOTER
========================================================= */

.brand-footer {

    position: relative;

    z-index: 5;

    display: flex;

    align-items: center;

    gap: 8px;

    font-size: 9px;

    color: rgba(255,255,255,.72);

    letter-spacing: .4px;

}


.brand-footer span {

    width: 6px;

    height: 6px;

    border-radius: 50%;

    background: var(--secondary);

    box-shadow:
        0 0 0 4px rgba(253,205,141,.12);

}


/* =========================================================
   RIGHT FORM PANEL
========================================================= */

.form-panel {

    width: 100%;

    height: 100%;

    padding: 32px 50px;

    display: flex;

    align-items: center;

    justify-content: center;

    background:
        radial-gradient(
            circle at top right,
            rgba(253,205,141,.18),
            transparent 38%
        ),
        var(--white);

    overflow: hidden;

}


.box {

    width: 100%;

    max-width: 510px;

}


/* =========================================================
   LOGO
========================================================= */

.brand-mark {

    text-align: center;

    margin-bottom: 15px;

}


.logo-circle {

    width: 62px;

    height: 62px;

    margin: 0 auto 8px;

    border-radius: 50%;

    border: 2px solid var(--secondary);

    background: var(--cream);

    display: flex;

    align-items: center;

    justify-content: center;

    overflow: hidden;

    box-shadow:
        0 7px 18px rgba(139,82,7,.10);

}


.logo-circle img {

    width: 100%;

    height: 100%;

    object-fit: cover;

}


.brand-mark h2 {

    font-family: "Playfair Display", serif;

    font-size: 23px;

    line-height: 1.15;

    font-weight: 800;

    color: var(--dark);

}


.subtitle {

    margin-top: 3px;

    font-size: 9px;

    color: var(--text-soft);

    letter-spacing: .35px;

}


/* =========================================================
   ERROR / SUCCESS
========================================================= */

.error,
.success {

    padding: 9px 12px;

    margin-bottom: 10px;

    border-radius: 9px;

    font-size: 10px;

    font-weight: 600;

    line-height: 1.4;

}


.error {

    color: var(--danger);

    background: rgba(185,65,50,.08);

    border: 1px solid rgba(185,65,50,.15);

    border-left: 4px solid var(--danger);

}


.success {

    color: var(--success);

    background: rgba(40,115,75,.08);

    border: 1px solid rgba(40,115,75,.15);

    border-left: 4px solid var(--success);

}


/* =========================================================
   FORM
========================================================= */

.register-form {

    width: 100%;

}


/* =========================================================
   TWO COLUMN FORM

   Username + Email
   Mobile   + Password
   Confirm password full width
========================================================= */

.form-grid {

    width: 100%;

    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 10px;

}


.full-field {

    grid-column: 1 / -1;

}


/* =========================================================
   INPUT
========================================================= */

.input-group {

    position: relative;

    width: 100%;

}


.field-icon {

    position: absolute;

    left: 14px;

    top: 50%;

    transform: translateY(-50%);

    width: 16px;

    height: 16px;

    color: var(--primary);

    opacity: .78;

    pointer-events: none;

}


.field-icon svg {

    width: 100%;

    height: 100%;

}


.input-group input {

    width: 100%;

    height: 46px;

    padding: 0 42px 0 40px;

    border: 1px solid var(--border);

    border-radius: 11px;

    outline: none;

    background: #fffdf9;

    color: var(--dark);

    font-family: "Poppins", sans-serif;

    font-size: 11px;

    transition:
        border-color .25s ease,
        box-shadow .25s ease,
        background .25s ease;

}


.input-group input::placeholder {

    color: #a49582;

}


.input-group input:hover {

    border-color: #d8c5ac;

}


.input-group input:focus {

    background: var(--white);

    border-color: var(--primary);

    box-shadow:
        0 0 0 3px rgba(139,82,7,.08);

}


/* =========================================================
   PASSWORD TOGGLE
========================================================= */

.password-toggle {

    position: absolute;

    right: 13px;

    top: 50%;

    transform: translateY(-50%);

    color: var(--text-soft);

    cursor: pointer;

    font-size: 14px;

    line-height: 1;

    user-select: none;

}


.password-toggle:hover {

    color: var(--primary);

}


/* =========================================================
   SUBMIT BUTTON
========================================================= */

.submit-button {

    width: 100%;

    height: 47px;

    margin-top: 11px;

    border: none;

    border-radius: 11px;

    background:
        linear-gradient(
            135deg,
            var(--primary),
            var(--accent)
        );

    color: var(--white);

    font-family: "Poppins", sans-serif;

    font-size: 11px;

    font-weight: 700;

    letter-spacing: .2px;

    cursor: pointer;

    box-shadow:
        0 10px 22px rgba(139,82,7,.22);

    transition:
        transform .25s ease,
        box-shadow .25s ease,
        opacity .25s ease;

}


.submit-button:hover {

    transform: translateY(-2px);

    box-shadow:
        0 15px 28px rgba(139,82,7,.28);

}


.submit-button:active {

    transform: scale(.98);

}


.submit-button:disabled {

    opacity: .72;

    cursor: not-allowed;

    transform: none;

}


/* =========================================================
   LOGIN
========================================================= */

.bottom-text {

    text-align: center;

    margin-top: 12px;

    font-size: 9px;

    color: var(--text-soft);

}


.bottom-text a {

    color: var(--primary);

    text-decoration: none;

    font-weight: 700;

    margin-left: 3px;

}


.bottom-text a:hover {

    color: var(--accent);

}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 900px) {

    .register-wrapper {

        min-height: calc(100dvh - 60px);

        padding: 15px;

    }


    .auth-shell {

        width: min(650px, 100%);

        height: auto;

        min-height: auto;

        grid-template-columns: 1fr;

        border-radius: 22px;

    }


    .illustration-panel {

        min-height: 185px;

        padding: 27px 30px;

        justify-content: center;

    }


    .illustration-art {

        display: none;

    }


    .brand-description {

        max-width: 500px;

    }


    .brand-footer {

        display: none;

    }


    .form-panel {

        height: auto;

        padding: 30px 38px 32px;

        overflow: visible;

    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 600px) {

    .register-wrapper {

        min-height: calc(100dvh - 55px);

        padding: 0;

        align-items: stretch;

    }


    .auth-shell {

        width: 100%;

        min-height: calc(100dvh - 55px);

        border-radius: 0;

        border: none;

    }


    .illustration-panel {

        min-height: 145px;

        padding: 23px 21px;

    }


    .welcome-text {

        font-size: 11px;

    }


    .brand-title {

        font-size: 28px;

        margin-bottom: 7px;

    }


    .brand-description {

        font-size: 9px;

        line-height: 1.5;

        max-width: 310px;

    }


    .form-panel {

        padding: 25px 18px 28px;

        align-items: flex-start;

    }


    .box {

        max-width: 100%;

    }


    .logo-circle {

        width: 56px;

        height: 56px;

    }


    .brand-mark {

        margin-bottom: 14px;

    }


    .brand-mark h2 {

        font-size: 21px;

    }


    .subtitle {

        font-size: 8px;

    }


    .form-grid {

        grid-template-columns: 1fr;

        gap: 10px;

    }


    .full-field {

        grid-column: auto;

    }


    .input-group input {

        height: 47px;

        font-size: 11px;

    }


    .submit-button {

        height: 48px;

        font-size: 11px;

    }


    .bottom-text {

        font-size: 9px;

    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media (max-width: 380px) {

    .illustration-panel {

        min-height: 132px;

        padding: 20px 17px;

    }


    .brand-title {

        font-size: 25px;

    }


    .brand-description {

        font-size: 8.5px;

    }


    .form-panel {

        padding: 21px 15px 25px;

    }


    .logo-circle {

        width: 52px;

        height: 52px;

    }


    .brand-mark h2 {

        font-size: 19px;

    }


    .input-group input {

        height: 45px;

    }


    .submit-button {

        height: 46px;

    }

}


/* =========================================================
   SHORT DESKTOP

   Important:
   On small-height laptop screens the whole card becomes
   shorter instead of creating browser scroll.
========================================================= */

@media (min-width: 901px) and (max-height: 700px) {

    .register-wrapper {

        min-height: calc(100dvh - 60px);

        padding: 10px 14px;

    }


    .auth-shell {

        height: calc(100dvh - 80px);

        min-height: 470px;

    }


    .illustration-panel {

        padding: 28px;

    }


    .illustration-art {

        top: 155px;

        bottom: 25px;

    }


    .form-panel {

        padding: 22px 40px;

    }


    .logo-circle {

        width: 52px;

        height: 52px;

        margin-bottom: 6px;

    }


    .brand-mark {

        margin-bottom: 10px;

    }


    .brand-mark h2 {

        font-size: 20px;

    }


    .form-grid {

        gap: 8px;

    }


    .input-group input {

        height: 42px;

    }


    .submit-button {

        height: 43px;

        margin-top: 8px;

    }


    .bottom-text {

        margin-top: 8px;

    }

}


/* =========================================================
   VERY SHORT LAPTOP
========================================================= */

@media (min-width: 901px) and (max-height: 560px) {

    .register-wrapper {

        padding: 5px 10px;

    }


    .auth-shell {

        height: calc(100dvh - 70px);

        min-height: 430px;

        border-radius: 18px;

    }


    .illustration-panel {

        padding: 20px;

    }


    .brand-title {

        font-size: 32px;

    }


    .illustration-art {

        top: 130px;

        bottom: 20px;

    }


    .form-panel {

        padding: 15px 30px;

    }


    .logo-circle {

        width: 44px;

        height: 44px;

        margin-bottom: 4px;

    }


    .brand-mark {

        margin-bottom: 7px;

    }


    .brand-mark h2 {

        font-size: 18px;

    }


    .subtitle {

        font-size: 7px;

    }


    .input-group input {

        height: 36px;

    }


    .submit-button {

        height: 37px;

        margin-top: 6px;

    }


    .bottom-text {

        margin-top: 6px;

        font-size: 8px;

    }

}

</style>

</head>


<body>


<?php include "navbar.php"; ?>


<div class="register-wrapper">

    <div class="auth-shell">


        <!-- =================================================
             LEFT BRAND PANEL
        ================================================== -->

        <section class="illustration-panel">


            <div class="brand-content">

                <div class="welcome-text">
                    Welcome to
                </div>


                <div class="brand-title">
                    Paradise Tailors
                </div>


                <div class="brand-description">

                    Your style, our stitching, perfect always.
                    Create your account and experience
                    premium tailoring with a personal touch.

                </div>

            </div>


            <div class="illustration-art">

                <img
                    src="images/main2.png"
                    alt="Paradise Tailors"
                >

            </div>


            <div class="brand-footer">

                <span></span>

                Premium Tailoring Experience

            </div>


        </section>


        <!-- =================================================
             RIGHT REGISTER FORM
        ================================================== -->

        <section class="form-panel">


            <div class="box">


                <!-- LOGO -->

                <div class="brand-mark">


                    <div class="logo-circle">

                        <img
                            src="images/logo.png"
                            alt="Paradise Tailors Logo"
                        >

                    </div>


                    <h2>
                        Create Your Account
                    </h2>


                    <div class="subtitle">
                        Stitching Style, Creating Confidence
                    </div>


                </div>


                <!-- ERROR -->

                <?php if ($error !== ""): ?>

                    <div class="error">

                        <?= htmlspecialchars($error) ?>

                    </div>

                <?php endif; ?>


                <!-- SUCCESS -->

                <?php if ($success !== ""): ?>

                    <div class="success">

                        <?= htmlspecialchars($success) ?>

                    </div>

                <?php endif; ?>


                <!-- REGISTER FORM -->

                <form
                    method="post"
                    autocomplete="off"
                    class="register-form"
                    id="registerForm"
                >

                    <?= csrf_field() ?>


                    <div class="form-grid">


                        <!-- USERNAME -->

                        <div class="input-group">

                            <span class="field-icon">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                >

                                    <circle
                                        cx="12"
                                        cy="8"
                                        r="4"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    />

                                    <path
                                        d="M4 20c0-4 4-6 8-6s8 2 8 6"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                    />

                                </svg>

                            </span>


                            <input
                                type="text"
                                name="username"
                                placeholder="Username"
                                autocomplete="username"
                                required
                                value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
                            >

                        </div>


                        <!-- EMAIL -->

                        <div class="input-group">

                            <span class="field-icon">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                >

                                    <rect
                                        x="3"
                                        y="5"
                                        width="18"
                                        height="14"
                                        rx="2"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    />

                                    <path
                                        d="M4 7l8 6 8-6"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />

                                </svg>

                            </span>


                            <input
                                type="email"
                                name="email"
                                placeholder="Email Address"
                                autocomplete="email"
                                required
                                value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"
                            >

                        </div>


                        <!-- MOBILE -->

                        <div class="input-group">

                            <span class="field-icon">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                >

                                    <path
                                        d="M6 3h3l2 5-2.5 1.5a11 11 0 0 0 5 5L15 12l5 2v3c0 1-1 2-2 2C10 19 5 14 5 6c0-1 1-2 1-2Z"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linejoin="round"
                                    />

                                </svg>

                            </span>


                            <input
                                type="tel"
                                name="mobile"
                                placeholder="Mobile Number"
                                autocomplete="tel"
                                required
                                value="<?= isset($_POST['mobile']) ? htmlspecialchars($_POST['mobile']) : '' ?>"
                            >

                        </div>


                        <!-- PASSWORD -->

                        <div class="input-group">

                            <span class="field-icon">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                >

                                    <rect
                                        x="5"
                                        y="11"
                                        width="14"
                                        height="9"
                                        rx="2"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    />

                                    <path
                                        d="M8 11V8a4 4 0 0 1 8 0v3"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    />

                                </svg>

                            </span>


                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="Create Password"
                                autocomplete="new-password"
                                minlength="6"
                                required
                            >


                            <span
                                class="password-toggle"
                                onclick="togglePassword('password', this)"
                                role="button"
                                tabindex="0"
                            >
                                👁
                            </span>

                        </div>


                        <!-- CONFIRM PASSWORD -->

                        <div class="input-group full-field">

                            <span class="field-icon">

                                <svg viewBox="0 0 24 24" fill="none">

                                    <rect x="5" y="11" width="14" height="9" 
                                        rx="2"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    />

                                    <path
                                        d="M8 11V8a4 4 0 0 1 8 0v3"
                                        stroke="currentColor"
                                        stroke-width="2"
                                    />

                                </svg>

                            </span>


                            <input
                                type="password"
                                name="confirm_password"
                                id="confirm_password"
                                placeholder="Confirm Password"
                                autocomplete="new-password"
                                minlength="6"
                                required
                            >


                            <span
                                class="password-toggle"
                                onclick="togglePassword('confirm_password', this)"
                                role="button"
                                tabindex="0"
                            >
                                👁
                            </span>

                        </div>


                    </div>


                    <!-- BUTTON -->

                    <button
                        type="submit"
                        class="submit-button"
                        id="submitButton"
                    >

                        Create Account

                    </button>


                </form>


                <!-- LOGIN -->

                <div class="bottom-text">

                    Already have an account?

                    <a href="login.php">
                        Login
                    </a>

                </div>


            </div>

        </section>


    </div>

</div>


<script>

/* =========================================================
   PASSWORD SHOW / HIDE
========================================================= */

function togglePassword(id, icon) {

    const field = document.getElementById(id);

    if (!field) {
        return;
    }


    if (field.type === "password") {

        field.type = "text";

        icon.textContent = "🙈";

    }

    else {

        field.type = "password";

        icon.textContent = "👁";

    }

}


/* =========================================================
   FORM SUBMIT PROTECTION
========================================================= */

const registerForm =
    document.getElementById("registerForm");

const submitButton =
    document.getElementById("submitButton");


if (registerForm && submitButton) {

    registerForm.addEventListener(
        "submit",
        function () {

            submitButton.textContent =
                "Creating Account...";

            submitButton.disabled = true;

        }
    );

}

</script>


</body>

</html>