<style>

/* =========================================================
   PARADISE TAILORS
   PREMIUM RESPONSIVE HERO SYSTEM
========================================================= */


/* =========================================================
   ROOT
========================================================= */

:root {

    --pt-primary: #8b5207;
    --pt-primary-dark: #6d3f04;

    --pt-secondary: #fdcd8d;

    --pt-accent: #d57a2c;

    --pt-dark: #222222;
    --pt-text: #4b4b4b;
    --pt-muted: #777777;

    --pt-white: #ffffff;
    --pt-light: #fffaf4;
    --pt-cream: #fff6e9;

    --pt-border:
        rgba(139,82,7,.12);

    --pt-shadow:
        0 20px 60px
        rgba(80,45,10,.10);

    --pt-shadow-hover:
        0 28px 70px
        rgba(80,45,10,.17);

    --pt-radius: 24px;

}


/* =========================================================
   GLOBAL
========================================================= */

.pt-hero,
.pt-services,
.pt-about,
.pt-outfits,
.pt-reviews,
.pt-quick-review {

    width: 100%;

    position: relative;

    overflow: hidden;

}


.pt-hero *,
.pt-services *,
.pt-about *,
.pt-outfits *,
.pt-reviews *,
.pt-quick-review * {

    box-sizing: border-box;

}


.pt-container {

    width: min(
        100% - 40px,
        1240px
    );

    margin-inline: auto;

}


/* =========================================================
   HERO 1
========================================================= */

.pt-hero {

    min-height:
        clamp(
            620px,
            88vh,
            820px
        );

    display: flex;

    align-items: center;

    background:

        radial-gradient(
            circle at 80% 20%,
            rgba(253,205,141,.38),
            transparent 30%
        ),

        linear-gradient(
            135deg,
            #fffdf9,
            #fff7eb
        );

}


/* =========================================================
   HERO BACKGROUND SHAPES
========================================================= */

.pt-hero-bg-shape {

    position: absolute;

    border-radius: 50%;

    pointer-events: none;

    filter:
        blur(2px);

}


.pt-shape-one {

    width:
        clamp(280px,35vw,600px);

    height:
        clamp(280px,35vw,600px);

    right:
        -180px;

    top:
        -180px;

    background:
        rgba(253,205,141,.32);

}


.pt-shape-two {

    width:
        clamp(180px,20vw,340px);

    height:
        clamp(180px,20vw,340px);

    left:
        -130px;

    bottom:
        -130px;

    background:
        rgba(213,122,44,.08);

}


/* =========================================================
   HERO GRID
========================================================= */

.pt-hero-container {

    min-height:
        clamp(
            620px,
            88vh,
            820px
        );

    display: grid;

    grid-template-columns:
        minmax(0,1fr)
        minmax(420px, .85fr);

    align-items: center;

    gap:
        clamp(
            40px,
            7vw,
            100px
        );

    padding-block:
        60px;

}


/* =========================================================
   HERO CONTENT
========================================================= */

.pt-hero-content {

    position: relative;

    z-index: 2;

}


.pt-eyebrow {

    display: inline-flex;

    align-items: center;

    gap: 9px;

    padding:
        9px 15px;

    border-radius: 999px;

    background:
        rgba(253,205,141,.32);

    color:
        var(--pt-primary);

    font-size:
        clamp(11px,1vw,13px);

    font-weight: 700;

    letter-spacing:
        .12em;

    text-transform:
        uppercase;

}


.pt-eyebrow-dot {

    width: 8px;

    height: 8px;

    border-radius: 50%;

    background:
        var(--pt-accent);

    box-shadow:
        0 0 0 5px
        rgba(213,122,44,.12);

}


/* =========================================================
   HERO TITLE
========================================================= */

.pt-hero-title {

    max-width:
        750px;

    margin:
        22px 0 20px;

    color:
        var(--pt-dark);

    font-size:
        clamp(
            42px,
            5.4vw,
            76px
        );

    line-height:
        1.02;

    letter-spacing:
        -.035em;

    font-weight:
        700;

}


.pt-hero-title span {

    display: block;

    color:
        var(--pt-primary);

}


/* =========================================================
   DESCRIPTION
========================================================= */

.pt-hero-description {

    max-width:
        620px;

    margin-bottom:
        30px;

    color:
        var(--pt-text);

    font-size:
        clamp(
            15px,
            1.3vw,
            18px
        );

    line-height:
        1.8;

}


/* =========================================================
   BUTTONS
========================================================= */

.pt-hero-actions {

    display: flex;

    flex-wrap: wrap;

    gap: 13px;

}


.pt-btn {

    min-height:
        54px;

    padding:
        0 22px;

    border-radius:
        999px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 9px;

    border: none;

    text-decoration: none;

    cursor: pointer;

    font-family:
        inherit;

    font-size:
        15px;

    font-weight:
        700;

    transition:
        transform .3s ease,
        box-shadow .3s ease,
        background .3s ease,
        color .3s ease;

}


.pt-btn svg {

    width: 19px;

    height: 19px;

    flex: 0 0 19px;

}


.pt-btn-primary {

    color:
        #fff;

    background:
        linear-gradient(
            135deg,
            var(--pt-primary),
            var(--pt-accent)
        );

    box-shadow:
        0 14px 32px
        rgba(139,82,7,.24);

}


.pt-btn-primary:hover {

    transform:
        translateY(-3px);

    box-shadow:
        0 20px 40px
        rgba(139,82,7,.30);

}


.pt-btn-secondary {

    color:
        var(--pt-primary);

    background:
        #fff;

    border:
        1px solid
        var(--pt-border);

    box-shadow:
        0 10px 25px
        rgba(0,0,0,.06);

}


.pt-btn-secondary:hover {

    transform:
        translateY(-3px);

    color:
        #fff;

    background:
        var(--pt-primary);

}


/* =========================================================
   TRUST
========================================================= */

.pt-hero-trust {

    display: flex;

    flex-wrap: wrap;

    gap:
        18px 28px;

    margin-top:
        28px;

}


.pt-trust-item {

    display: inline-flex;

    align-items: center;

    gap: 9px;

    color:
        var(--pt-text);

    font-size:
        13px;

    font-weight:
        600;

}


.pt-trust-icon {

    width: 28px;

    height: 28px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    border-radius: 50%;

    color:
        var(--pt-primary);

    background:
        rgba(253,205,141,.38);

}


.pt-trust-icon svg {

    width: 16px;

    height: 16px;

}


/* =========================================================
   HERO IMAGE
========================================================= */

.pt-hero-visual {

    min-width: 0;

    position: relative;

    min-height:
        520px;

    display: flex;

    align-items: center;

    justify-content: center;

}


.pt-hero-image-glow {

    position: absolute;

    width:
        85%;

    aspect-ratio:
        1 / 1;

    border-radius: 50%;

    background:
        rgba(253,205,141,.42);

    filter:
        blur(25px);

}


.pt-hero-image-frame {

    width:
        min(
            100%,
            520px
        );

    aspect-ratio:
        4 / 5;

    position: relative;

    z-index: 1;

    overflow: hidden;

    border-radius:
        46% 46% 24% 24%;

    border:
        9px solid
        rgba(255,255,255,.9);

    box-shadow:
        0 30px 80px
        rgba(70,40,10,.18);

    background:
        #fff;

}


.pt-hero-image-frame::after {

    content: "";

    position: absolute;

    inset: 0;

    background:
        linear-gradient(
            135deg,
            transparent 60%,
            rgba(139,82,7,.12)
        );

    pointer-events: none;

}


.pt-hero-image-frame img {

    width: 100%;

    height: 100%;

    display: block;

    object-fit: cover;

}


/* =========================================================
   FLOATING CARDS
========================================================= */

.pt-floating-card {

    position: absolute;

    z-index: 3;

    display: flex;

    align-items: center;

    gap: 10px;

    padding:
        12px 15px;

    border-radius:
        16px;

    background:
        rgba(255,255,255,.92);

    border:
        1px solid
        rgba(255,255,255,.8);

    box-shadow:
        0 18px 40px
        rgba(0,0,0,.12);

    backdrop-filter:
        blur(12px);

    -webkit-backdrop-filter:
        blur(12px);

    animation:
        ptFloat 4s ease-in-out infinite;

}


.pt-floating-card-one {

    left:
        -15px;

    bottom:
        15%;

}


.pt-floating-card-two {

    right:
        -10px;

    top:
        17%;

    animation-delay:
        -1.5s;

}


.pt-floating-icon {

    width: 38px;

    height: 38px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 12px;

    color:
        var(--pt-primary);

    background:
        var(--pt-cream);

}


.pt-floating-icon svg {

    width: 20px;

    height: 20px;

}


.pt-floating-card strong {

    display: block;

    color:
        var(--pt-dark);

    font-size:
        13px;

}


.pt-floating-card small {

    display: block;

    margin-top:
        2px;

    color:
        var(--pt-muted);

    font-size:
        10px;

}


.pt-rating-star {

    width: 36px;

    height: 36px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 50%;

    color:
        var(--pt-primary);

    background:
        var(--pt-secondary);

}


@keyframes ptFloat {

    0%,
    100% {

        transform:
            translateY(0);

    }

    50% {

        transform:
            translateY(-9px);

    }

}


/* =========================================================
   SECTION COMMON
========================================================= */

.pt-services,
.pt-about,
.pt-outfits,
.pt-reviews,
.pt-quick-review {

    padding:
        clamp(
            70px,
            8vw,
            110px
        ) 0;

}


.pt-section-heading {

    max-width:
        760px;

    margin:
        0 auto 50px;

    text-align:
        center;

}


.pt-section-kicker {

    display: inline-block;

    color:
        var(--pt-primary);

    font-size:
        12px;

    font-weight:
        800;

    letter-spacing:
        .16em;

}


.pt-section-heading h2,
.pt-about-content h2,
.pt-review-box h2 {

    margin:
        10px 0 15px;

    color:
        var(--pt-dark);

    font-size:
        clamp(
            32px,
            4vw,
            52px
        );

    line-height:
        1.1;

    letter-spacing:
        -.025em;

}


.pt-section-heading h2 span,
.pt-about-content h2 span,
.pt-review-box h2 span {

    color:
        var(--pt-primary);

}


.pt-section-heading p {

    max-width:
        650px;

    margin:
        0 auto;

    color:
        var(--pt-muted);

    line-height:
        1.8;

    font-size:
        15px;

}


.pt-heading-line {

    width:
        65px;

    height:
        4px;

    margin:
        18px auto 18px;

    border-radius:
        999px;

    background:
        linear-gradient(
            90deg,
            var(--pt-primary),
            var(--pt-secondary),
            var(--pt-accent)
        );

}


/* =========================================================
   SERVICES
========================================================= */

.pt-services {

    background:
        #fff;

}


.pt-service-grid {

    display: grid;

    grid-template-columns:
        repeat(3,minmax(0,1fr));

    gap:
        24px;

}


.pt-service-card {

    min-width: 0;

    overflow: hidden;

    position: relative;

    color:
        inherit;

    text-decoration: none;

    border-radius:
        var(--pt-radius);

    background:
        #fff;

    border:
        1px solid
        var(--pt-border);

    box-shadow:
        var(--pt-shadow);

    transition:
        transform .35s ease,
        box-shadow .35s ease;

}


.pt-service-card:hover {

    transform:
        translateY(-9px);

    box-shadow:
        var(--pt-shadow-hover);

}


.pt-service-image {

    height:
        280px;

    position: relative;

    overflow: hidden;

    background:
        var(--pt-cream);

}


.pt-service-image img {

    width: 100%;

    height: 100%;

    display: block;

    object-fit: cover;

    transition:
        transform .5s ease;

}


.pt-service-card:hover
.pt-service-image img {

    transform:
        scale(1.06);

}


.pt-service-number {

    position: absolute;

    top: 15px;

    right: 15px;

    min-width: 42px;

    height: 42px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 50%;

    color:
        var(--pt-primary);

    background:
        rgba(255,255,255,.92);

    font-size:
        12px;

    font-weight:
        800;

}


.pt-service-body {

    padding:
        26px;

}


.pt-service-label {

    color:
        var(--pt-accent);

    font-size:
        10px;

    font-weight:
        800;

    letter-spacing:
        .13em;

}


.pt-service-body h3 {

    margin:
        8px 0 10px;

    color:
        var(--pt-dark);

    font-size:
        25px;

}


.pt-card-line {

    width:
        45px;

    height:
        3px;

    display: block;

    margin-bottom:
        13px;

    border-radius:
        10px;

    background:
        var(--pt-secondary);

}


.pt-service-body p {

    margin:
        0 0 20px;

    color:
        var(--pt-muted);

    font-size:
        14px;

    line-height:
        1.75;

}


.pt-service-link {

    display:
        inline-flex;

    align-items:
        center;

    gap:
        7px;

    color:
        var(--pt-primary);

    font-size:
        13px;

    font-weight:
        800;

}


.pt-service-link svg {

    width:
        17px;

    height:
        17px;

    transition:
        transform .3s ease;

}


.pt-service-card:hover
.pt-service-link svg {

    transform:
        translateX(5px);

}


/* =========================================================
   ABOUT
========================================================= */

.pt-about {

    background:
        linear-gradient(
            135deg,
            #fffaf4,
            #fff
        );

}


.pt-about-grid {

    display: grid;

    grid-template-columns:
        minmax(0,.85fr)
        minmax(0,1fr);

    align-items: center;

    gap:
        clamp(
            45px,
            7vw,
            90px
        );

}


.pt-about-visual {

    position: relative;

    min-width: 0;

}


.pt-about-image {

    width:
        100%;

    max-width:
        520px;

    margin-inline:
        auto;

    aspect-ratio:
        4 / 5;

    overflow: hidden;

    border-radius:
        30px;

    box-shadow:
        0 25px 65px
        rgba(80,45,10,.16);

}


.pt-about-image img {

    width: 100%;

    height: 100%;

    display: block;

    object-fit: cover;

}


.pt-about-badge {

    position: absolute;

    right:
        -20px;

    bottom:
        30px;

    max-width:
        180px;

    padding:
        17px;

    border-radius:
        18px;

    background:
        #fff;

    box-shadow:
        0 18px 45px
        rgba(0,0,0,.12);

}


.pt-about-badge strong {

    display: block;

    color:
        var(--pt-primary);

    font-size:
        17px;

}


.pt-about-badge span {

    display: block;

    margin-top:
        4px;

    color:
        var(--pt-muted);

    font-size:
        11px;

    line-height:
        1.4;

}


.pt-about-content h2 {

    margin-top:
        10px;

}


.pt-about-description {

    max-width:
        700px;

    margin:
        0 0 28px;

    color:
        var(--pt-muted);

    font-size:
        15px;

    line-height:
        1.85;

}


.pt-about-services {

    display: grid;

    grid-template-columns:
        repeat(3,minmax(0,1fr));

    gap:
        15px;

}


.pt-about-service {

    min-width: 0;

    padding:
        14px;

    border:
        1px solid
        var(--pt-border);

    border-radius:
        18px;

    background:
        rgba(255,255,255,.75);

    transition:
        transform .3s ease,
        box-shadow .3s ease;

}


.pt-about-service:hover {

    transform:
        translateY(-5px);

    box-shadow:
        0 15px 30px
        rgba(0,0,0,.08);

}


.pt-about-service-image {

    width: 100%;

    aspect-ratio:
        1 / 1;

    overflow: hidden;

    border-radius:
        13px;

    margin-bottom:
        10px;

}


.pt-about-service-image img {

    width: 100%;

    height: 100%;

    display: block;

    object-fit: cover;

}


.pt-about-service h3 {

    color:
        var(--pt-dark);

    font-size:
        12px;

    line-height:
        1.4;

}


/* =========================================================
   OUTFITS
========================================================= */

.pt-outfits {

    background:
        #fff;

}


.pt-outfit-grid {

    display: grid;

    grid-template-columns:
        repeat(4,minmax(0,1fr));

    gap:
        20px;

}


.pt-outfit-card {

    min-width: 0;

    aspect-ratio:
        4 / 5;

    position: relative;

    overflow: hidden;

    border-radius:
        22px;

    text-decoration: none;

    background:
        #eee;

    box-shadow:
        var(--pt-shadow);

}


.pt-outfit-image,
.pt-outfit-image img {

    width: 100%;

    height: 100%;

}


.pt-outfit-image img {

    display: block;

    object-fit: cover;

    transition:
        transform .55s ease;

}


.pt-outfit-card:hover
.pt-outfit-image img {

    transform:
        scale(1.08);

}


.pt-outfit-overlay {

    position: absolute;

    inset:
        auto 0 0 0;

    padding:
        55px 20px 20px;

    color:
        #fff;

    background:
        linear-gradient(
            transparent,
            rgba(0,0,0,.80)
        );

}


.pt-outfit-overlay span {

    font-size:
        10px;

    font-weight:
        700;

    letter-spacing:
        .12em;

    text-transform:
        uppercase;

}


.pt-outfit-overlay h3 {

    margin:
        5px 0 10px;

    font-size:
        18px;

    line-height:
        1.3;

}


.pt-outfit-overlay svg {

    width:
        20px;

    height:
        20px;

    transition:
        transform .3s ease;

}


.pt-outfit-card:hover
.pt-outfit-overlay svg {

    transform:
        translateX(6px);

}


/* =========================================================
   REVIEWS
========================================================= */

.pt-reviews {

    background:
        linear-gradient(
            135deg,
            #fffaf4,
            #fff
        );

}


.pt-reviews-grid {

    display: grid;

    grid-template-columns:
        repeat(4,minmax(0,1fr));

    gap:
        18px;

}


.pt-review-card {

    min-width: 0;

    padding:
        25px;

    border:
        1px solid
        var(--pt-border);

    border-radius:
        22px;

    background:
        rgba(255,255,255,.90);

    box-shadow:
        var(--pt-shadow);

    transition:
        transform .3s ease,
        box-shadow .3s ease;

}


.pt-review-card:hover {

    transform:
        translateY(-7px);

    box-shadow:
        var(--pt-shadow-hover);

}


.pt-review-top {

    display: flex;

    align-items: center;

    justify-content: space-between;

}


.pt-stars {

    color:
        #e3a127;

    font-size:
        15px;

    letter-spacing:
        2px;

}


.pt-quote {

    color:
        var(--pt-secondary);

    font-family:
        Georgia,
        serif;

    font-size:
        48px;

    line-height:
        .6;

}


.pt-review-text {

    min-height:
        170px;

    margin:
        18px 0 22px;

    color:
        var(--pt-muted);

    font-size:
        13px;

    line-height:
        1.8;

}


.pt-reviewer {

    display: flex;

    align-items: center;

    gap:
        11px;

    padding-top:
        15px;

    border-top:
        1px solid
        var(--pt-border);

}


.pt-reviewer-avatar {

    width:
        40px;

    height:
        40px;

    flex:
        0 0 40px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius:
        50%;

    color:
        var(--pt-primary);

    background:
        var(--pt-secondary);

    font-size:
        14px;

    font-weight:
        800;

}


.pt-reviewer h3 {

    color:
        var(--pt-dark);

    font-size:
        13px;

}


.pt-reviewer span {

    display: block;

    margin-top:
        3px;

    color:
        var(--pt-muted);

    font-size:
        10px;

}


/* =========================================================
   QUICK REVIEW
========================================================= */

.pt-quick-review {

    background:
        #fff;

}


.pt-review-box {

    display: grid;

    grid-template-columns:
        .8fr
        1.2fr;

    align-items:
        center;

    gap:
        50px;

    padding:
        clamp(
            30px,
            5vw,
            60px
        );

    border-radius:
        30px;

    background:
        linear-gradient(
            135deg,
            #fff6e8,
            #fff
        );

    border:
        1px solid
        var(--pt-border);

    box-shadow:
        var(--pt-shadow);

}


.pt-review-box h2 {

    margin-bottom:
        12px;

}


.pt-review-box-content p {

    margin: 0;

    color:
        var(--pt-muted);

    line-height:
        1.7;

}


.pt-review-form {

    display: grid;

    grid-template-columns:
        repeat(2,minmax(0,1fr));

    gap:
        16px;

}


.pt-form-field {

    min-width: 0;

}


.pt-form-field:nth-child(2) {

    grid-column:
        1 / -1;

}


.pt-form-field label {

    display: block;

    margin-bottom:
        7px;

    color:
        var(--pt-dark);

    font-size:
        12px;

    font-weight:
        700;

}


.pt-form-field input,
.pt-form-field textarea {

    width: 100%;

    border:
        1px solid
        rgba(139,82,7,.15);

    border-radius:
        14px;

    outline: none;

    background:
        #fff;

    color:
        var(--pt-dark);

    font-family:
        inherit;

    font-size:
        14px;

    transition:
        border .25s ease,
        box-shadow .25s ease;

}


.pt-form-field input {

    height:
        50px;

    padding:
        0 15px;

}


.pt-form-field textarea {

    min-height:
        110px;

    padding:
        13px 15px;

    resize:
        vertical;

}


.pt-form-field input:focus,
.pt-form-field textarea:focus {

    border-color:
        var(--pt-primary);

    box-shadow:
        0 0 0 4px
        rgba(139,82,7,.08);

}


.pt-review-submit {

    justify-self:
        start;

}


/* =========================================================
   LARGE DESKTOP
========================================================= */

@media (min-width: 1600px) {

    .pt-container {

        width:
            min(
                100% - 80px,
                1400px
            );

    }

    .pt-hero-title {

        font-size:
            78px;

    }

    .pt-service-image {

        height:
            320px;

    }

}


/* =========================================================
   LAPTOP
========================================================= */

@media (max-width: 1100px) {

    .pt-hero-container {

        grid-template-columns:
            minmax(0,1fr)
            minmax(330px,.85fr);

        gap:
            35px;

    }

    .pt-hero-title {

        font-size:
            clamp(
                40px,
                5.2vw,
                62px
            );

    }

    .pt-service-grid {

        gap:
            18px;

    }

    .pt-service-image {

        height:
            230px;

    }

    .pt-reviews-grid {

        grid-template-columns:
            repeat(2,minmax(0,1fr));

    }

    .pt-review-text {

        min-height:
            140px;

    }

}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 900px) {

    .pt-container {

        width:
            min(
                100% - 30px,
                760px
            );

    }

    .pt-hero {

        min-height:
            auto;

    }

    .pt-hero-container {

        min-height:
            auto;

        grid-template-columns:
            1fr;

        text-align:
            center;

        padding-block:
            65px;

    }

    .pt-hero-content {

        display:
            flex;

        flex-direction:
            column;

        align-items:
            center;

    }

    .pt-hero-title {

        max-width:
            700px;

    }

    .pt-hero-description {

        max-width:
            650px;

    }

    .pt-hero-trust {

        justify-content:
            center;

    }

    .pt-hero-visual {

        min-height:
            500px;

    }

    .pt-hero-image-frame {

        max-width:
            430px;

    }

    .pt-service-grid {

        grid-template-columns:
            repeat(2,minmax(0,1fr));

    }

    .pt-about-grid {

        grid-template-columns:
            1fr;

    }

    .pt-about-visual {

        max-width:
            580px;

        width:
            100%;

        margin-inline:
            auto;

    }

    .pt-about-content {

        text-align:
            center;

    }

    .pt-about-description {

        margin-inline:
            auto;

    }

    .pt-about-services {

        text-align:
            left;

    }

    .pt-outfit-grid {

        grid-template-columns:
            repeat(2,minmax(0,1fr));

    }

    .pt-review-box {

        grid-template-columns:
            1fr;

    }

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 600px) {

    .pt-container {

        width:
            min(
                100% - 24px,
                520px
            );

    }

    .pt-services,
    .pt-about,
    .pt-outfits,
    .pt-reviews,
    .pt-quick-review {

        padding:
            65px 0;

    }

    .pt-hero-container {

        padding:
            50px 0 65px;

    }

    .pt-eyebrow {

        font-size:
            10px;

        letter-spacing:
            .08em;

    }

    .pt-hero-title {

        margin-top:
            18px;

        font-size:
            clamp(
                36px,
                11vw,
                50px
            );

        line-height:
            1.06;

    }

    .pt-hero-description {

        font-size:
            14px;

        line-height:
            1.7;

    }

    .pt-hero-actions {

        width:
            100%;

        flex-direction:
            column;

    }

    .pt-btn {

        width:
            100%;

        min-height:
            52px;

    }

    .pt-hero-trust {

        width:
            100%;

        flex-direction:
            column;

        align-items:
            center;

        gap:
            11px;

    }

    .pt-hero-visual {

        min-height:
            420px;

    }

    .pt-hero-image-frame {

        width:
            min(
                100%,
                350px
            );

        border-width:
            6px;

    }

    .pt-floating-card {

        padding:
            9px 11px;

        border-radius:
            13px;

    }

    .pt-floating-card-one {

        left:
            -2px;

        bottom:
            10%;

    }

    .pt-floating-card-two {

        right:
            -2px;

        top:
            12%;

    }

    .pt-floating-card strong {

        font-size:
            11px;

    }

    .pt-floating-card small {

        font-size:
            9px;

    }

    .pt-floating-icon {

        width:
            32px;

        height:
            32px;

    }

    .pt-floating-icon svg {

        width:
            17px;

        height:
            17px;

    }

    .pt-section-heading {

        margin-bottom:
            35px;

    }

    .pt-section-heading h2,
    .pt-about-content h2,
    .pt-review-box h2 {

        font-size:
            clamp(
                30px,
                8vw,
                40px
            );

    }

    .pt-service-grid {

        grid-template-columns:
            1fr;

    }

    .pt-service-image {

        height:
            260px;

    }

    .pt-service-body {

        padding:
            22px;

    }

    .pt-about-services {

        grid-template-columns:
            repeat(2,minmax(0,1fr));

    }

    .pt-about-badge {

        right:
            8px;

        bottom:
            18px;

    }

    .pt-outfit-grid {

        grid-template-columns:
            repeat(2,minmax(0,1fr));

        gap:
            12px;

    }

    .pt-outfit-card {

        border-radius:
            16px;

    }

    .pt-outfit-overlay {

        padding:
            40px 13px 14px;

    }

    .pt-outfit-overlay h3 {

        font-size:
            13px;

    }

    .pt-reviews-grid {

        grid-template-columns:
            1fr;

    }

    .pt-review-card {

        padding:
            21px;

    }

    .pt-review-text {

        min-height:
            auto;

    }

    .pt-review-box {

        padding:
            28px 20px;

        border-radius:
            22px;

    }

    .pt-review-form {

        grid-template-columns:
            1fr;

    }

    .pt-form-field:nth-child(2) {

        grid-column:
            auto;

    }

    .pt-review-submit {

        width:
            100%;

    }

}


/* =========================================================
   VERY SMALL PHONE
========================================================= */

@media (max-width: 380px) {

    .pt-container {

        width:
            calc(100% - 20px);

    }

    .pt-hero-title {

        font-size:
            33px;

    }

    .pt-hero-visual {

        min-height:
            350px;

    }

    .pt-hero-image-frame {

        max-width:
            290px;

    }

    .pt-floating-card {

        transform:
            scale(.88);

    }

    .pt-about-services {

        gap:
            9px;

    }

    .pt-about-service {

        padding:
            9px;

    }

    .pt-about-service h3 {

        font-size:
            10px;

    }

}


/* =========================================================
   ACCESSIBILITY
========================================================= */

.pt-btn:focus-visible,
.pt-service-card:focus-visible,
.pt-outfit-card:focus-visible {

    outline:
        3px solid
        rgba(139,82,7,.35);

    outline-offset:
        4px;

}


/* =========================================================
   REDUCED MOTION
========================================================= */

@media (prefers-reduced-motion: reduce) {

    .pt-hero *,
    .pt-services *,
    .pt-about *,
    .pt-outfits *,
    .pt-reviews *,
    .pt-quick-review * {

        animation:
            none !important;

        transition:
            none !important;

        scroll-behavior:
            auto !important;

    }

}
</style>

<?php

/* =========================================================
   PARADISE TAILORS
   PREMIUM HERO COMPONENTS
========================================================= */


/* =========================================================
   SAFE ESCAPE
========================================================= */

if (!function_exists('heroEsc')) {

    function heroEsc($value)
    {
        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES,
            'UTF-8'
        );
    }

}


/* =========================================================
   HERO 1
   PREMIUM MAIN HERO
========================================================= */

function hero1()
{
    $title = "Paradise Tailor";

    $subtitle =
        "Ladies Tailoring Specialist";

    $heading1 =
        "Perfect Stitching";

    $heading2 =
        "For Every Occasion";

    $description =
        "Designer Blouse, Chaniya Choli, Cotton Chaniya, Custom Stitching & Alteration Services.";

    $image =
        "images/main.png";
?>

<section
    id="hero1"
    class="pt-hero"
    aria-labelledby="hero-main-title">

    <div class="pt-hero-bg-shape pt-shape-one"></div>

    <div class="pt-hero-bg-shape pt-shape-two"></div>

    <div class="pt-container pt-hero-container">


        <!-- =================================================
             CONTENT
        ================================================== -->

        <div class="pt-hero-content">

            <span class="pt-eyebrow">

                <span class="pt-eyebrow-dot"></span>

                <?= heroEsc($subtitle) ?>

            </span>


            <h1
                id="hero-main-title"
                class="pt-hero-title">

                <?= heroEsc($heading1) ?>

                <span>
                    <?= heroEsc($heading2) ?>
                </span>

            </h1>


            <p class="pt-hero-description">

                <?= heroEsc($description) ?>

            </p>


            <div class="pt-hero-actions">

                <a
                    href="#hero2"
                    class="pt-btn pt-btn-primary">

                    <span>
                        View Collection
                    </span>

                    <svg
                        viewBox="0 0 24 24"
                        aria-hidden="true">

                        <path
                            d="M5 12h13M13 6l6 6-6 6"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"/>

                    </svg>

                </a>


                <a
                    href="contact.php"
                    class="pt-btn pt-btn-secondary">

                    <span>
                        Contact Us
                    </span>

                </a>

            </div>


            <!-- TRUST ITEMS -->

            <div class="pt-hero-trust">

                <div class="pt-trust-item">

                    <span class="pt-trust-icon">

                        <svg
                            viewBox="0 0 24 24"
                            aria-hidden="true">

                            <path
                                d="M12 3l2.1 5.2L20 10l-5.9 1.8L12 17l-2.1-5.2L4 10l5.9-1.8L12 3Z"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.6"
                                stroke-linejoin="round"/>

                        </svg>

                    </span>

                    <span>
                        Premium Quality
                    </span>

                </div>


                <div class="pt-trust-item">

                    <span class="pt-trust-icon">

                        <svg
                            viewBox="0 0 24 24"
                            aria-hidden="true">

                            <path
                                d="M12 3l7 3v5c0 4.7-2.9 8.3-7 10-4.1-1.7-7-5.3-7-10V6l7-3Z"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linejoin="round"/>

                            <path
                                d="M8.5 12l2.2 2.2 4.8-5"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"/>

                        </svg>

                    </span>

                    <span>
                        Perfect Fitting
                    </span>

                </div>

            </div>

        </div>


        <!-- =================================================
             IMAGE
        ================================================== -->

        <div class="pt-hero-visual">

            <div class="pt-hero-image-glow"></div>

            <div class="pt-hero-image-frame">

                <img
                    src="<?= heroEsc($image) ?>"
                    alt="<?= heroEsc($title) ?>"
                    loading="eager">

            </div>


            <div class="pt-floating-card pt-floating-card-one">

                <span class="pt-floating-icon">

                    <svg
                        viewBox="0 0 24 24"
                        aria-hidden="true">

                        <path
                            d="M4 18l8-12 8 12"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"/>

                        <path
                            d="M7 14h10"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"/>

                    </svg>

                </span>

                <span>

                    <strong>
                        Expert
                    </strong>

                    <small>
                        Craftsmanship
                    </small>

                </span>

            </div>


            <div class="pt-floating-card pt-floating-card-two">

                <span class="pt-rating-star">
                    ★
                </span>

                <span>

                    <strong>
                        Premium
                    </strong>

                    <small>
                        Stitching
                    </small>

                </span>

            </div>

        </div>

    </div>

</section>

<?php
}


/* =========================================================
   HERO 2
   LATEST SERVICES
========================================================= */

function hero2()
{
    $services = [

        [
            "service" => "stitching",
            "image" => "images/let1.png",
            "title" => "Stitching",
            "description" =>
                "Expert stitching services with perfect measurements, fine finishing and stylish designs for every occasion."
        ],

        [
            "service" => "shopping",
            "image" => "images/let2.png",
            "title" => "Shopping",
            "description" =>
                "Get the best fabric and fashion selections with professional guidance for your dream outfit."
        ],

        [
            "service" => "embroidery",
            "image" => "images/let3.png",
            "title" => "Embroidery",
            "description" =>
                "Beautiful embroidery work crafted with creativity, precision and elegant detailing for a premium look."
        ]

    ];
?>

<section
id="hero2"
    class="pt-services"
    aria-labelledby="services-title">

    <div class="pt-container">


        <div class="pt-section-heading">

            <span class="pt-section-kicker">
                WHAT WE OFFER
            </span>

            <h2 id="services-title">

                Latest

                <span>
                    Services
                </span>

            </h2>

            <div class="pt-heading-line"></div>

            <p>
                Premium tailoring services with perfect fitting and modern craftsmanship.
            </p>

        </div>


        <div class="pt-service-grid">

            <?php foreach ($services as $service): ?>

                <a
                    href="service.php?service=<?= heroEsc($service['service']) ?>"
                    class="pt-service-card">


                    <div class="pt-service-image">

                        <img
                            src="<?= heroEsc($service['image']) ?>"
                            alt="<?= heroEsc($service['title']) ?>"
                            loading="lazy">


                        <span class="pt-service-number">

                            0<?= array_search(
                                $service,
                                $services,
                                true
                            ) + 1 ?>

                        </span>

                    </div>


                    <div class="pt-service-body">

                        <span class="pt-service-label">
                            PARADISE TAILORS
                        </span>

                        <h3>
                            <?= heroEsc($service['title']) ?>
                        </h3>

                        <span class="pt-card-line"></span>

                        <p>
                            <?= heroEsc($service['description']) ?>
                        </p>


                        <span class="pt-service-link">

                            Explore Service

                            <svg
                                viewBox="0 0 24 24"
                                aria-hidden="true">

                                <path
                                    d="M5 12h13M13 6l6 6-6 6"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"/>

                            </svg>

                        </span>

                    </div>

                </a>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<?php
}


/* =========================================================
   HERO 3
   ABOUT PARADISE
========================================================= */

function hero3()
{

    $title =
        "Paradise Tailors";

    $heading =
        "At Paradise, We Focus On Design, Fashion, Fit & Finesse";

    $description =
        "Do you prefer home visits? Our fashion specialists know how to bring the style to you. Want a virtual fitting? You can reach our digital designers with only one click. We help you put together the perfect outfit, no matter where your location is.";

    $heroImage =
        "images/hero2-2.png";


    $services = [

        [
            "image" => "images/abo1.png",
            "title" => "Doorstep Designer"
        ],

        [
            "image" => "images/abo2.png",
            "title" => "Online Designer"
        ],

        [
            "image" => "images/abo3.png",
            "title" => "Doorstep Service"
        ],

        [
            "image" => "images/abo4.png",
            "title" => "Expert Craftsmanship"
        ],

        [
            "image" => "images/abo5.png",
            "title" => "Perfect Fit"
        ],

        [
            "image" => "images/abo6.png",
            "title" => "Quick Delivery"
        ]

    ];
?>

<section
    id="hero3"  
    class="pt-about"
    aria-labelledby="about-title">

    <div class="pt-container pt-about-grid">


        <!-- IMAGE -->

        <div class="pt-about-visual">

            <div class="pt-about-image">

                <img
                    src="<?= heroEsc($heroImage) ?>"
                    alt="<?= heroEsc($title) ?>"
                    loading="lazy">

            </div>

            <div class="pt-about-badge">

                <strong>
                    Paradise
                </strong>

                <span>
                    Since Quality Matters
                </span>

            </div>

        </div>


        <!-- CONTENT -->

        <div class="pt-about-content">

            <span class="pt-section-kicker">
                ABOUT PARADISE
            </span>

            <h2 id="about-title">

                At

                <span>
                    Paradise
                </span>

                We Focus On Design,

                <br class="pt-desktop-only">

                Fashion, Fit & Finesse

            </h2>

            <p class="pt-about-description">

                <?= heroEsc($description) ?>

            </p>


            <div class="pt-about-services">

                <?php foreach ($services as $item): ?>

                    <div class="pt-about-service">

                        <div class="pt-about-service-image">

                            <img
                                src="<?= heroEsc($item['image']) ?>"
                                alt="<?= heroEsc($item['title']) ?>"
                                loading="lazy">

                        </div>

                        <h3>
                            <?= heroEsc($item['title']) ?>
                        </h3>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    </div>

</section>

<?php
}


/* =========================================================
   HERO 4
   OUTFIT DESIGNER
========================================================= */

function hero4()
{

    $outfits = [

        [
            "link" => "outfit/wedding.php",
            "image" => "images/ge1.png",
            "title" => "Wedding Dress Outfit"
        ],

        [
            "link" => "outfit/haldi.php",
            "image" => "images/ge2.png",
            "title" => "Haldi / Mehendi Outfit"
        ],

        [
            "link" => "outfit/vacation.php",
            "image" => "images/ge3.png",
            "title" => "Vacation Outfit"
        ],

        [
            "link" => "outfit/party.php",
            "image" => "images/ge4.png",
            "title" => "Partywear Outfit"
        ]

    ];
?>

<section
    class="pt-outfits"
    aria-labelledby="outfit-title">

    <div class="pt-container">


        <div class="pt-section-heading">

            <span class="pt-section-kicker">
                STYLE FOR EVERY MOMENT
            </span>

            <h2 id="outfit-title">

                Customized

                <span>
                    Outfit Designer
                </span>

                For Women

            </h2>

            <div class="pt-heading-line"></div>

        </div>


        <div class="pt-outfit-grid">

            <?php foreach ($outfits as $outfit): ?>

                <a
                    href="<?= heroEsc($outfit['link']) ?>"
                    class="pt-outfit-card">


                    <div class="pt-outfit-image">

                        <img
                            src="<?= heroEsc($outfit['image']) ?>"
                            alt="<?= heroEsc($outfit['title']) ?>"
                            loading="lazy">

                    </div>


                    <div class="pt-outfit-overlay">

                        <span>
                            Discover
                        </span>

                        <h3>
                            <?= heroEsc($outfit['title']) ?>
                        </h3>

                        <svg
                            viewBox="0 0 24 24"
                            aria-hidden="true">

                            <path
                                d="M5 12h13M13 6l6 6-6 6"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"/>

                        </svg>

                    </div>

                </a>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<?php
}


/* =========================================================
   HERO 5
   REVIEWS
========================================================= */

function hero5()
{

    $reviews = [

        [
            "name" => "Simran Goyal",
            "location" => "Lajpat Nagar, Delhi",
            "review" =>
                "We scheduled an appointment, and the designer arrived on time, gave wonderful suggestions, and created six perfectly fitted, lovely Blouses for my wedding."
        ],

        [
            "name" => "Ramesh Tiwari",
            "location" => "Noida, Sector 62",
            "review" =>
                "I needed a Lehenga urgently for my wife. Your team delivered a stunning design, perfect fit, and beautiful detailing. She loved it!"
        ],

        [
            "name" => "Kajal Gupta",
            "location" => "Punjabi Bagh, Delhi",
            "review" =>
                "I wanted a gorgeous Gown for my birthday and they delivered it exactly as I imagined. The design, fit, and detailing were truly wonderful."
        ],

        [
            "name" => "Fatima",
            "location" => "USA",
            "review" =>
                "I discovered Paradise while searching online for Delhi tailors and felt extremely lucky. Excellent stitching quality and reliable delivery."
        ]

    ];
?>

<section
    class="pt-reviews"
    aria-labelledby="reviews-title">

    <div class="pt-container">


        <div class="pt-section-heading">

            <span class="pt-section-kicker">
                HAPPY CLIENTS
            </span>

            <h2 id="reviews-title">

                Customer

                <span>
                    Reviews
                </span>

            </h2>

            <div class="pt-heading-line"></div>

            <p>
                Hear from our satisfied clients about their custom outfits.
            </p>

        </div>


        <div class="pt-reviews-grid">

            <?php foreach ($reviews as $review): ?>

                <article class="pt-review-card">


                    <div class="pt-review-top">

                        <div class="pt-stars"
                             aria-label="5 star review">

                            ★★★★★

                        </div>

                        <span class="pt-quote">
                            “
                        </span>

                    </div>


                    <p class="pt-review-text">

                        <?= heroEsc($review['review']) ?>

                    </p>


                    <div class="pt-reviewer">

                        <div class="pt-reviewer-avatar">

                            <?= heroEsc(
                                strtoupper(
                                    substr(
                                        $review['name'],
                                        0,
                                        1
                                    )
                                )
                            ) ?>

                        </div>

                        <div>

                            <h3>
                                <?= heroEsc($review['name']) ?>
                            </h3>

                            <span>
                                <?= heroEsc($review['location']) ?>
                            </span>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<?php
}


/* =========================================================
   HERO 6
   QUICK REVIEW
========================================================= */

function hero6()
{
?>

<section
    class="pt-quick-review"
    aria-labelledby="quick-review-title">

    <div class="pt-container">

        <div class="pt-review-box">


            <div class="pt-review-box-content">

                <span class="pt-section-kicker">
                    YOUR EXPERIENCE MATTERS
                </span>

                <h2 id="quick-review-title">

                    Share Your

                    <span>
                        Review
                    </span>

                </h2>

                <p>
                    Tell us about your experience with Paradise Tailors.
                </p>

            </div>


            <form
                class="pt-review-form"
                method="post"
                action="">


                <div class="pt-form-field">

                    <label for="review-name">
                        Your Name
                    </label>

                    <input
                        type="text"
                        id="review-name"
                        name="review_name"
                        placeholder="Enter your name"
                        autocomplete="name"
                        required>

                </div>


                <div class="pt-form-field">

                    <label for="review-message">
                        Your Review
                    </label>

                    <textarea
                        id="review-message"
                        name="review_message"
                        placeholder="Write your review..."
                        rows="4"
                        required></textarea>

                </div>


                <button
                    type="submit"
                    class="pt-btn pt-btn-primary pt-review-submit">

                    <span>
                        Submit Review
                    </span>

                    <svg
                        viewBox="0 0 24 24"
                        aria-hidden="true">

                        <path
                            d="M5 12h13M13 6l6 6-6 6"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"/>

                    </svg>

                </button>

            </form>

        </div>

    </div>

</section>

<?php
}

?>