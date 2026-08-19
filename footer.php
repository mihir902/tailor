<style>
/* =========================================================
   PARADISE TAILORS — PREMIUM CLEAN FOOTER
   Colorful • Professional • Modern • Responsive
========================================================= */

:root{
    --footer-brown:#7a4505;
    --footer-brown-dark:#4d2a05;
    --footer-gold:#c98224;
    --footer-orange:#e39a3b;

    --footer-cream:#fff8ed;
    --footer-light:#fffdf9;
    --footer-text:#51483e;
    --footer-muted:#81776c;

    --footer-border:rgba(122,69,5,.14);
}


/* =========================================================
   FOOTER
========================================================= */

.footer{
    position:relative;
    width:100%;
    margin-top:70px;
    overflow:hidden;

    color:var(--footer-text);

    background:
        linear-gradient(
            135deg,
            #fff7e9 0%,
            #fffdf9 48%,
            #fff1d8 100%
        );
}


/* =========================================================
   TOP COLOR LINE
========================================================= */

.footer-top-line{
    width:100%;
    height:5px;

    background:
        linear-gradient(
            90deg,
            var(--footer-brown-dark),
            var(--footer-brown),
            var(--footer-gold),
            var(--footer-orange),
            var(--footer-brown)
        );
}


/* =========================================================
   SMALL DECORATIVE SHAPE
========================================================= */

.footer::after{
    content:"";
    position:absolute;

    width:260px;
    height:260px;

    right:-150px;
    top:-120px;

    border-radius:50%;

    background:
        rgba(227,154,59,.10);

    pointer-events:none;
}


/* =========================================================
   MAIN FOOTER CONTAINER
========================================================= */

.footer-container{
    position:relative;
    z-index:2;

    width:min(1200px, calc(100% - 40px));

    margin:auto;

    padding:55px 0 42px;

    display:grid;

    grid-template-columns:
        1.4fr
        1fr
        1.2fr;

    gap:55px;
}


/* =========================================================
   BRAND SECTION
========================================================= */

.footer-brand{
    padding-right:20px;
}


.footer-logo{
    display:inline-block;
}


.footer-logo img{
    width:165px;
    height:auto;

    display:block;

    margin-bottom:18px;
}


.footer-brand-text{
    max-width:410px;

    margin:0;

    color:var(--footer-text);

    font-size:14px;

    line-height:1.8;
}


/* =========================================================
   BRAND HIGHLIGHT
========================================================= */

.footer-highlight{
    display:flex;

    align-items:center;

    gap:10px;

    margin-top:20px;

    color:var(--footer-brown);

    font-size:13px;

    font-weight:700;
}


.footer-highlight-line{
    width:32px;
    height:2px;

    border-radius:20px;

    background:
        linear-gradient(
            90deg,
            var(--footer-brown),
            var(--footer-orange)
        );
}


/* =========================================================
   FOOTER COLUMN
========================================================= */

.footer-column h3{
    position:relative;

    margin:0 0 20px;

    padding-bottom:10px;

    color:var(--footer-brown-dark);

    font-size:18px;

    font-weight:800;
}


.footer-column h3::after{
    content:"";

    position:absolute;

    left:0;
    bottom:0;

    width:38px;
    height:3px;

    border-radius:20px;

    background:
        linear-gradient(
            90deg,
            var(--footer-brown),
            var(--footer-orange)
        );
}


/* =========================================================
   QUICK LINKS
========================================================= */

.footer-links{
    display:flex;

    flex-direction:column;

    gap:11px;
}


.footer-links a{
    display:inline-flex;

    align-items:center;

    width:max-content;

    color:var(--footer-text);

    text-decoration:none;

    font-size:14px;

    transition:.25s ease;
}


.footer-links a::before{
    content:"›";

    margin-right:7px;

    color:var(--footer-gold);

    font-size:17px;

    transition:.25s ease;
}


.footer-links a:hover{
    color:var(--footer-brown);
    transform:translateX(4px);
}


.footer-links a:hover::before{
    color:var(--footer-orange);
    transform:translateX(2px);
}


/* =========================================================
   CONTACT
========================================================= */

.footer-contact{
    display:flex;

    flex-direction:column;

    gap:14px;
}


.footer-contact-item{
    display:flex;

    align-items:flex-start;

    gap:12px;

    color:var(--footer-text);

    font-size:13px;

    line-height:1.6;
}


/* =========================================================
   CONTACT ICON
========================================================= */

.footer-contact-icon{
    flex-shrink:0;

    width:38px;
    height:38px;

    display:flex;

    align-items:center;
    justify-content:center;

    border-radius:11px;

    background:
        linear-gradient(
            135deg,
            #fff0d2,
            #ffd99d
        );

    border:1px solid rgba(122,69,5,.12);

    color:var(--footer-brown);

    transition:.25s ease;
}


.footer-contact-icon svg{
    width:18px;
    height:18px;

    fill:none;

    stroke:currentColor;

    stroke-width:1.8;

    stroke-linecap:round;

    stroke-linejoin:round;
}


.footer-contact-item:hover
.footer-contact-icon{
    color:white;

    background:
        linear-gradient(
            135deg,
            var(--footer-brown),
            var(--footer-orange)
        );

    transform:translateY(-2px);
}


.footer-contact-item strong{
    color:var(--footer-brown-dark);

    font-weight:700;
}


/* =========================================================
   SERVICE AREA
========================================================= */

.footer-services{
    position:relative;

    z-index:2;

    border-top:
        1px solid var(--footer-border);

    border-bottom:
        1px solid var(--footer-border);

    background:
        rgba(255,255,255,.55);

    padding:28px 20px;
}


.footer-services-inner{
    width:min(1200px, calc(100% - 20px));

    margin:auto;

    display:flex;

    align-items:center;

    justify-content:space-between;

    gap:25px;
}


.footer-services-title{
    flex-shrink:0;
}


.footer-services-title h3{
    margin:0;

    color:var(--footer-brown-dark);

    font-size:16px;

    font-weight:800;
}


.footer-services-title p{
    margin:5px 0 0;

    color:var(--footer-muted);

    font-size:12px;
}


/* =========================================================
   SERVICE TAGS
========================================================= */

.footer-service-list{
    display:flex;

    flex-wrap:wrap;

    justify-content:flex-end;

    gap:8px;
}


.footer-service-list span{
    padding:7px 12px;

    border-radius:30px;

    background:#fff;

    border:1px solid var(--footer-border);

    color:var(--footer-brown);

    font-size:11px;

    font-weight:600;

    transition:.25s ease;
}


.footer-service-list span:hover{
    color:#fff;

    background:
        linear-gradient(
            135deg,
            var(--footer-brown),
            var(--footer-orange)
        );

    border-color:transparent;

    transform:translateY(-2px);
}


/* =========================================================
   BOTTOM
========================================================= */

.footer-bottom{
    position:relative;

    z-index:2;

    width:min(1200px, calc(100% - 40px));

    margin:auto;

    min-height:65px;

    display:flex;

    align-items:center;

    justify-content:space-between;

    gap:20px;

    color:var(--footer-muted);

    font-size:12px;
}


.footer-bottom strong{
    color:var(--footer-brown);
}


/* =========================================================
   BOTTOM RIGHT
========================================================= */

.footer-made{
    display:flex;

    align-items:center;

    gap:5px;

    white-space:nowrap;
}


.footer-made span{
    color:var(--footer-orange);

    font-size:15px;
}


/* =========================================================
   TABLET
========================================================= */

@media(max-width:950px){

    .footer-container{
        grid-template-columns:
            1fr 1fr;

        gap:35px;
    }


    .footer-brand{
        grid-column:1 / -1;

        padding-right:0;
    }


    .footer-brand-text{
        max-width:650px;
    }


    .footer-services-inner{
        flex-direction:column;

        align-items:flex-start;
    }


    .footer-service-list{
        justify-content:flex-start;
    }

}


/* =========================================================
   MOBILE
========================================================= */

@media(max-width:650px){

    .footer{
        margin-top:50px;
    }


    .footer-container{

        width:calc(100% - 30px);

        padding:42px 0 30px;

        grid-template-columns:1fr;

        gap:30px;
    }


    .footer-brand{
        text-align:center;
    }


    .footer-logo img{
        width:145px;

        margin:
            0 auto 16px;
    }


    .footer-brand-text{
        max-width:100%;

        font-size:13px;

        line-height:1.75;
    }


    .footer-highlight{
        justify-content:center;

        margin-top:16px;
    }


    .footer-column{
        text-align:center;
    }


    .footer-column h3{
        font-size:17px;
    }


    .footer-column h3::after{
        left:50%;

        transform:
            translateX(-50%);
    }


    .footer-links{
        align-items:center;

        gap:10px;
    }


    .footer-links a{
        justify-content:center;
    }


    .footer-contact{
        align-items:center;
    }


    .footer-contact-item{
        width:100%;

        max-width:280px;

        text-align:left;
    }


    .footer-services{
        padding:25px 15px;
    }


    .footer-services-inner{
        width:100%;

        align-items:center;

        text-align:center;
    }


    .footer-services-title{
        width:100%;
    }


    .footer-service-list{
        justify-content:center;
    }


    .footer-bottom{
        width:calc(100% - 30px);

        min-height:auto;

        padding:20px 0;

        flex-direction:column;

        justify-content:center;

        text-align:center;

        gap:7px;

        line-height:1.6;
    }

}


/* =========================================================
   SMALL MOBILE
========================================================= */

@media(max-width:380px){

    .footer-container{
        width:calc(100% - 22px);

        gap:27px;
    }


    .footer-brand-text{
        font-size:12px;
    }


    .footer-service-list{
        gap:6px;
    }


    .footer-service-list span{
        padding:6px 9px;

        font-size:10px;
    }


    .footer-contact-item{
        max-width:260px;

        font-size:12px;
    }


    .footer-contact-icon{
        width:35px;
        height:35px;
    }


    .footer-contact-icon svg{
        width:17px;
        height:17px;
    }

}


/* =========================================================
   REDUCED MOTION
========================================================= */

@media(prefers-reduced-motion:reduce){

    *,
    *::before,
    *::after{

        animation:none !important;

        transition:none !important;
    }

}
</style>


<footer class="footer">

    <!-- TOP COLOR LINE -->
    <div class="footer-top-line"></div>


    <!-- =====================================================
         MAIN FOOTER
    ====================================================== -->

    <div class="footer-container">


        <!-- =================================================
             BRAND
        ================================================== -->

        <div class="footer-brand">

            <a
                href="/projek/index.php"
                class="footer-logo">

                <img
                    src="images/logo.png"
                    alt="Paradise Tailors"
                    loading="lazy">

            </a>


            <p class="footer-brand-text">

                Tailored outfits delivered to your doorstep
                with style, comfort and perfection.
                We create beautiful designs with
                premium finishing and perfect fitting.

            </p>


            <div class="footer-highlight">

                <span class="footer-highlight-line"></span>

                <span>
                    Crafted With Care
                </span>

                <span class="footer-highlight-line"></span>

            </div>

        </div>



        <!-- =================================================
             QUICK LINKS
        ================================================== -->

        <div class="footer-column">

            <h3>
                Quick Links
            </h3>


            <div class="footer-links">

                <a href="/projek/index.php">
                    Home
                </a>

                <a href="#">
                    About Us
                </a>

                <a href="#">
                    Services
                </a>

                <a href="#">
                    Blogs
                </a>

                <a href="#">
                    Privacy Policy
                </a>

            </div>

        </div>



        <!-- =================================================
             CONTACT
        ================================================== -->

        <div class="footer-column">

            <h3>
                Contact Us
            </h3>


            <div class="footer-contact">


                <!-- PHONE -->

                <div class="footer-contact-item">

                    <div class="footer-contact-icon">

                        <svg
                            viewBox="0 0 24 24"
                            aria-hidden="true">

                            <path
                                d="M22 16.92v3a2 2 0 0 1-2.18 2
                                19.79 19.79 0 0 1-8.63-3.07
                                19.5 19.5 0 0 1-6-6
                                A19.79 19.79 0 0 1 2.12 4.18
                                2 2 0 0 1 4.11 2h3
                                a2 2 0 0 1 2 1.72
                                12.84 12.84 0 0 0 .7 2.81
                                2 2 0 0 1-.45 2.11
                                L8.09 9.91
                                a16 16 0 0 0 6 6
                                l1.27-1.27
                                a2 2 0 0 1 2.11-.45
                                12.84 12.84 0 0 0 2.81.7
                                A2 2 0 0 1 22 16.92z">
                            </path>

                        </svg>

                    </div>


                    <div>

                        <strong>
                            Phone
                        </strong>

                        <br>

                        +91 9876543210

                    </div>

                </div>



                <!-- LOCATION -->

                <div class="footer-contact-item">

                    <div class="footer-contact-icon">

                        <svg
                            viewBox="0 0 24 24"
                            aria-hidden="true">

                            <path
                                d="M21 10c0 7-9 12-9 12S3 17 3 10
                                a9 9 0 1 1 18 0z">
                            </path>

                            <circle
                                cx="12"
                                cy="10"
                                r="3">
                            </circle>

                        </svg>

                    </div>


                    <div>

                        <strong>
                            Location
                        </strong>

                        <br>

                        Gondal, Rajkot,

                        <br>

                        Gujarat - 360311

                    </div>

                </div>



                <!-- EMAIL -->

                <div class="footer-contact-item">

                    <div class="footer-contact-icon">

                        <svg
                            viewBox="0 0 24 24"
                            aria-hidden="true">

                            <path
                                d="M4 4h16
                                c1.1 0 2 .9 2 2v12
                                c0 1.1-.9 2-2 2H4
                                c-1.1 0-2-.9-2-2V6
                                c0-1.1.9-2 2-2z">
                            </path>

                            <polyline
                                points="22,6 12,13 2,6">
                            </polyline>

                        </svg>

                    </div>


                    <div>

                        <strong>
                            Email
                        </strong>

                        <br>

                        info@paradisetailors.com

                    </div>

                </div>

            </div>

        </div>

    </div>



    <!-- =====================================================
         SERVICE AREAS
    ====================================================== -->

    <div class="footer-services">

        <div class="footer-services-inner">


            <div class="footer-services-title">

                <h3>
                    Our Service Areas
                </h3>

                <p>
                    Serving customers across Gujarat
                </p>

            </div>


            <div class="footer-service-list">

                <span>Gondal</span>
                <span>Rajkot</span>
                <span>Ahmedabad</span>
                <span>Surat</span>
                <span>Vadodara</span>
                <span>Junagadh</span>
                <span>Jamnagar</span>
                <span>Bhavnagar</span>
                <span>Morbi</span>
                <span>Gujarat</span>

            </div>

        </div>

    </div>



    <!-- =====================================================
         COPYRIGHT
    ====================================================== -->

    <div class="footer-bottom">

        <div>

            © <?= date('Y') ?>

            <strong>
                Paradise Tailors
            </strong>

            · All Rights Reserved

        </div>


        <div class="footer-made">

            Made with

            <span>♥</span>

            for beautiful designs

        </div>

    </div>

</footer>