<?php

require_once "project/db.php";
require_once "project/functions.php";

/* =========================
   USER ALREADY LOGIN
========================= */

if(isset($_SESSION['user_id'])){
    header("Location: profile.php");
    exit;
}

/* =========================
   LOGIN
========================= */

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    require_csrf();

    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    $stmt = $db->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bindValue(1, $email);

    $result = $stmt->execute();
    $user = $result->fetchArray(SQLITE3_ASSOC);

    if($user && password_verify($password,$user['password'])){

        // Regenerate the session ID on login to prevent session fixation.
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];

        header("Location: profile.php");
        exit;

    }else{

        // Same message either way - don't let this form be used to
        // enumerate which emails are registered.
        $error = "Incorrect email or password.";

    }

}

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Login | Paradise Tailors</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect"
href="https://fonts.gstatic.com"
crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
rel="stylesheet">

<style>

/*==============================
        ROOT
==============================*/

:root{

--primary:#8b5207;
--secondary:#fdcd8d;
--accent:#d57a2c;

--dark:#222;
--white:#fff;

--shadow:
0 20px 60px rgba(0,0,0,.12);

}

/*==============================*/

*{

margin:0;
padding:0;

box-sizing:border-box;

font-family:'Poppins',sans-serif;

}

/*==============================*/

html{

overflow-x:hidden;

}

body{

background:

linear-gradient(
135deg,
#fff,
#fff6ea,
#f8f8f8);

min-height:100vh;

overflow-x:hidden;

}

/*==============================
    LOGIN WRAPPER
==============================*/

.login-wrapper{

width:100%;

padding:60px 20px;

display:flex;

justify-content:center;

align-items:center;

}

/*==============================
        LOGIN BOX
==============================*/

.box{

width:100%;

max-width:430px;

background:#fff;

border-radius:30px;

padding:45px;

box-shadow:var(--shadow);

position:relative;

overflow:hidden;

animation:popup .8s ease;

}

/* TOP BORDER */

.box::before{

content:"";

position:absolute;

top:0;
left:0;

width:100%;
height:6px;

background:

linear-gradient(
90deg,
#8b5207,
#fdcd8d,
#8b5207);

}

/*==============================
        TITLE
==============================*/

.box h2{

font-size:34px;

text-align:center;

color:#222;

margin-bottom:35px;

font-weight:700;

}

.box h2::after{

content:"";

display:block;

width:70px;

height:4px;

margin:14px auto 0;

border-radius:20px;

background:

linear-gradient(
90deg,
#8b5207,
#fdcd8d);

}

/*==============================*/

@keyframes popup{

from{

opacity:0;

transform:
translateY(40px)
scale(.92);

}

to{

opacity:1;

transform:none;

}

}
/*====================================
        INPUT FIELDS
====================================*/

.input-group{

    position:relative;

    margin-bottom:22px;

}

.input-group input{

    width:100%;

    height:58px;

    border:2px solid #ececec;

    border-radius:50px;

    padding:0 55px 0 20px;

    font-size:16px;

    outline:none;

    background:#fff;

    transition:.35s;

}

.input-group input:focus{

    border-color:var(--primary);

    box-shadow:
    0 0 20px rgba(139,82,7,.15);

}

/*====================================
        SHOW PASSWORD
====================================*/

.password-toggle{

    position:absolute;

    right:20px;

    top:50%;

    transform:translateY(-50%);

    cursor:pointer;

    user-select:none;

    color:#777;

    font-size:18px;

    transition:.3s;

}

.password-toggle:hover{

    color:var(--primary);

}

/*====================================
        BUTTON
====================================*/

button{

    width:100%;

    height:58px;

    border:none;

    border-radius:50px;

    cursor:pointer;

    font-size:18px;

    font-weight:600;

    color:#fff;

    background:
    linear-gradient(
    135deg,
    var(--primary),
    var(--accent));

    box-shadow:
    0 18px 35px rgba(139,82,7,.22);

    transition:.35s;

}

button:hover{

    transform:translateY(-4px);

    box-shadow:
    0 25px 45px rgba(139,82,7,.30);

}

button:active{

    transform:scale(.98);

}

/*====================================
        ERROR
====================================*/

.error{

    background:#ffe5e5;

    color:#d63031;

    border-left:5px solid #d63031;

    border-radius:14px;

    padding:15px;

    margin-bottom:20px;

    font-weight:600;

}

/*====================================
        REGISTER TEXT
====================================*/

.bottom-text{

    margin-top:25px;

    text-align:center;

    color:#666;

    font-size:15px;

}

.bottom-text a{

    color:var(--primary);

    text-decoration:none;

    font-weight:700;

}

.bottom-text a:hover{

    color:var(--accent);

}

/*====================================
        RESPONSIVE
====================================*/

@media(max-width:600px){

.login-wrapper{

    padding:35px 15px;

}

.box{

    padding:30px 22px;

    border-radius:22px;

}

.box h2{

    font-size:28px;

}

.input-group input{

    height:54px;

    font-size:15px;

}

button{

    height:54px;

    font-size:17px;

}

}






















/*=====================================
        PREMIUM BACKGROUND
======================================*/

body::before{

    content:"";

    position:fixed;

    width:420px;
    height:420px;

    top:-180px;
    left:-120px;

    border-radius:50%;

    background:
    radial-gradient(circle,
    rgba(253,205,141,.35),
    transparent 70%);

    animation:move1 12s infinite alternate;

    z-index:-1;

}

body::after{

    content:"";

    position:fixed;

    width:380px;
    height:380px;

    bottom:-150px;
    right:-100px;

    border-radius:50%;

    background:
    radial-gradient(circle,
    rgba(139,82,7,.12),
    transparent 70%);

    animation:move2 10s infinite alternate;

    z-index:-1;

}

/*=====================================
        INPUT PLACEHOLDER
======================================*/

.input-group input::placeholder{

    color:#999;

    transition:.3s;

}

.input-group input:focus::placeholder{

    opacity:.4;

    transform:translateX(6px);

}

/*=====================================
        BUTTON EFFECT
======================================*/

button{

    position:relative;

    overflow:hidden;

}

button::before{

    content:"";

    position:absolute;

    top:0;

    left:-120%;

    width:60%;

    height:100%;

    background:

    rgba(255,255,255,.28);

    transform:skewX(-25deg);

    transition:.7s;

}

button:hover::before{

    left:140%;

}

/*=====================================
        LINK EFFECT
======================================*/

.bottom-text a{

    position:relative;

}

.bottom-text a::after{

    content:"";

    position:absolute;

    left:0;

    bottom:-3px;

    width:0;

    height:2px;

    background:var(--primary);

    transition:.35s;

}

.bottom-text a:hover::after{

    width:100%;

}

/*=====================================
        INPUT HOVER
======================================*/

.input-group:hover input{

    border-color:#d6b27a;

}

/*=====================================
        ANIMATION
======================================*/

@keyframes move1{

0%{

transform:
translate(0,0)
scale(1);

}

100%{

transform:
translate(70px,50px)
scale(1.2);

}

}

@keyframes move2{

0%{

transform:
translate(0,0)
scale(1);

}

100%{

transform:
translate(-60px,-40px)
scale(1.15);

}

}
</style>

</head>

<body>

<?php include "navbar.php"; ?>

<div class="login-wrapper">

    <div class="box">

        <h2>User Login</h2>

        <?php if($error != ""){ ?>

            <div class="error">

                <?= htmlspecialchars($error) ?>

            </div>

        <?php } ?>

        <form method="post" autocomplete="off">

            <?= csrf_field() ?>

            <div class="input-group">

                <input
                    type="email"
                    name="email"
                    placeholder="Enter Email Address"
                    required>

            </div>

            <div class="input-group">

                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Enter Password"
                    required>

                <span
                    class="password-toggle"
                    onclick="togglePassword()">

                    👁

                </span>

            </div>

            <button type="submit">

                Login

            </button>

        </form>

        <div class="bottom-text">

            New User?

            <a href="register.php">

                Create Account

            </a>

        </div>

    </div>

</div>

<script>

function togglePassword(){

    const input = document.getElementById("password");
    const icon = document.querySelector(".password-toggle");

    if(input.type === "password"){

        input.type = "text";
        icon.innerHTML = "🙈";

    }else{

        input.type = "password";
        icon.innerHTML = "👁";

    }

}

document.querySelector("form").addEventListener("submit",function(){

    const btn = document.querySelector("button");

    btn.innerHTML = "Please Wait...";

    btn.disabled = true;

});

</script>

</body>

</html>