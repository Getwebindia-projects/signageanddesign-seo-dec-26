<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>PU Tactile Tiles | TGSI Tactile</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


<style>

/* =========================================================
RESET
========================================================= */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

html,
body{
    width:100%;
    overflow-x:hidden;
}

body{
    font-family:'Inter',Arial,sans-serif;
    color:#071a31;
    background:#fff;
}

a{
    text-decoration:none;
    color:inherit;
}

img{
    display:block;
    max-width:100%;
}


/* =========================================================
HEADER
========================================================= */
  .header{
    width:100%;
    height:64px;

    background:#031b31;

    display:flex;
    align-items:center;

    padding:0 5.2%;

    color:#fff;

    position:relative;
    z-index:20;
}
.brand{
    display:flex;
    align-items:center;
    gap:10px;

    width:300px;
    min-width:300px;

    flex-shrink:0;
}

.brand-icon{
    width:36px;
    height:40px;

    background:#ffbf00;

    clip-path:polygon(
        50% 0,
        91% 23%,
        91% 77%,
        50% 100%,
        9% 77%,
        9% 23%
    );

    position:relative;

    flex-shrink:0;
}

.brand-icon:before{
    content:"";

    position:absolute;

    width:18px;
    height:18px;

    border:2px solid #031b31;

    transform:rotate(45deg);

    top:9px;
    left:9px;
}

.brand-text strong{
    display:block;

    font-size:20px;
    line-height:20px;

    font-weight:800;
    letter-spacing:-.5px;
}

.brand-text span{
    display:block;

    font-size:7.5px;
    line-height:10px;

    margin-top:2px;

    white-space:nowrap;
}


.nav{
    display:flex;
    align-items:center;

    justify-content:flex-end;

    gap:32px;

    flex:1;

    min-width:0;
}

.nav a{
    color:#fff;

    font-size:12px;
    font-weight:500;

    white-space:nowrap;

    height:64px;

    display:flex;
    align-items:center;

    position:relative;
}

.nav a.active:after{
    content:"";

    position:absolute;

    bottom:12px;
    left:0;

    width:30px;
    height:2px;

    background:#ffbf00;
}

.nav .contact-btn{
    height:auto;

    padding:10px 23px;

    border-radius:25px;

    background:#ffbf00;

    color:#07182d;

    font-size:11px;
    font-weight:700;

    gap:13px;
}

.nav .contact-btn i{
    font-size:12px;
}
/* .header{
    width:100%;
    height:69px;

    background:#031a30;

    display:flex;
    align-items:center;

    padding:0 3.1%;

    position:relative;
    z-index:10;

    color:#fff;
}

.brand{
    display:flex;
    align-items:center;
    gap:10px;

    width:270px;
    min-width:270px;

    flex-shrink:0;
}

.brand-icon{
    width:36px;
    height:40px;

    background:#ffbf00;

    clip-path:polygon(
        50% 0,
        91% 23%,
        91% 77%,
        50% 100%,
        9% 77%,
        9% 23%
    );

    position:relative;

    flex-shrink:0;
}

.brand-icon:before{
    content:"";

    position:absolute;

    width:18px;
    height:18px;

    border:2px solid #031a30;

    transform:rotate(45deg);

    top:9px;
    left:9px;
}

.brand-text strong{
    display:block;

    color:#fff;

    font-size:20px;
    line-height:20px;

    font-weight:800;
}

.brand-text span{
    display:block;

    color:#fff;

    font-size:7px;
    line-height:10px;

    white-space:nowrap;
}


.nav{
    display:flex;
    align-items:center;
    justify-content:flex-end;

    gap:25px;

    flex:1;
    min-width:0;
}

.nav a{
    color:#fff;

    height:69px;

    display:flex;
    align-items:center;

    position:relative;

    font-size:11px;
    font-weight:600;

    white-space:nowrap;
}

.nav a.active:after{
    content:"";

    position:absolute;

    left:0;
    bottom:10px;

    width:78px;
    height:2px;

    background:#ffbf00;
}

.quote-btn{
    height:auto !important;

    padding:10px 16px;

    background:#ffbf00;

    color:#071a31 !important;

    border-radius:22px;

    font-size:10px !important;
    font-weight:800 !important;

    gap:12px;
}

.quote-btn i{
    font-size:10px;
} */


/* =========================================================
HERO
========================================================= */

.hero{
    width:100%;
    height:368px;

    position:relative;

    overflow:hidden;

    background:#031a30;
}

.hero-bg{
    position:absolute;
    inset:0;

    background-image:
    linear-gradient(
        90deg,
        rgba(3,26,48,1) 0%,
        rgba(3,26,48,.98) 29%,
        rgba(3,26,48,.88) 45%,
        rgba(3,26,48,.42) 68%,
        rgba(3,26,48,.08) 100%
    ),
    /* url("assets/images/tactile/24.jpg"); */
    url("assets/images/tactile/pu-bg3.png");

    background-size:cover;
    background-position:center;
}

.hero-inner{
    position:relative;

    width:100%;
    max-width:1180px;

    height:100%;

    margin:auto;

    padding:39px 0;
}

.hero-content{
    width:500px;
    max-width:50%;
}

.hero-title{
    color:#fff;

    font-size:45px;
    line-height:1.08;

    font-weight:800;

    letter-spacing:-1px;

    margin-bottom:15px;
}

.hero-title .yellow{
    color:#ffbf00;
}

.hero-description{
    color:#fff;

    font-size:12px;
    line-height:1.58;

    max-width:480px;
}


/* HERO FEATURES */

.hero-features{
    display:grid;

    grid-template-columns:repeat(4,1fr);

    width:500px;

    margin-top:29px;
}

.hero-feature{
    text-align:center;

    color:#fff;

    position:relative;

    padding:0 15px;
}

.hero-feature:not(:last-child){
    border-right:1px solid rgba(255,255,255,.28);
}

.hero-feature i{
    color:#ffbf00;

    display:block;

    font-size:31px;

    height:43px;

    margin-bottom:9px;
}

.hero-feature span{
    display:block;

    font-size:12px;
    line-height:1.35;

    font-weight:500;
}


/* =========================================================
KEY FEATURES
========================================================= */

.features{
    width:100%;

    background:#fff;

    padding:20px 0 26px;
}

.container{
    width:100%;
    max-width:1180px;

    margin:auto;
}

.section-heading{
    text-align:center;

    font-size:24px;
    line-height:1.2;

    font-weight:800;

    color:#071d39;

    padding-bottom:11px;

    margin-bottom:20px;

    position:relative;
}

.section-heading:after{
    content:"";

    position:absolute;

    left:50%;
    bottom:0;

    transform:translateX(-50%);

    width:43px;
    height:3px;

    background:#ffbf00;
}

.feature-grid{
    display:grid;

    grid-template-columns:repeat(4,minmax(0,1fr));

    gap:13px;
}

.feature-card{
    min-height:194px;

    border:1px solid #e4e6e9;

    border-radius:6px;

    background:#fff;

    box-shadow:0 2px 7px rgba(0,0,0,.07);

    text-align:center;

    padding:13px 16px 17px;
}

.feature-icon{
    width:78px;
    height:78px;

    border-radius:50%;

    background:#f5f5f5;

    margin:0 auto 13px;

    display:flex;

    align-items:center;
    justify-content:center;
}

.feature-icon i{
    color:#ffbf00;

    font-size:38px;
}

.feature-card h3{
    color:#07182d;

    font-size:14px;
    line-height:1.3;

    font-weight:800;

    margin-bottom:9px;
}

.feature-card p{
    color:#263449;

    font-size:11px;
    line-height:1.5;

    max-width:215px;

    margin:auto;
}


/* =========================================================
WHERE USED / ADVANTAGES
========================================================= */

.dark-info{
    width:100%;

    background:#031b31;

    color:#fff;

    padding:20px 0 25px;
}

.dark-grid{
    display:grid;

    grid-template-columns:
        1fr
        1fr
        .95fr;

    gap:0;

    min-height:205px;
}

.dark-column{
    padding:0 30px;

    border-right:1px solid rgba(255,255,255,.13);

    min-width:0;
}

.dark-column:first-child{
    padding-left:0;
}

.dark-column:nth-child(2){
    padding-left:30px;
}

.dark-column:last-child{
    border-right:0;

    padding-right:0;
}

.dark-title{
    color:#fff;

    font-size:20px;
    line-height:1.15;

    font-weight:800;

    margin-bottom:10px;

    padding-bottom:10px;

    position:relative;

    max-width:230px;
}

.dark-title:after{
    content:"";

    position:absolute;

    left:0;
    bottom:0;

    width:34px;
    height:3px;

    background:#ffbf00;
}

.dark-list{
    list-style:none;

    margin-top:13px;
}

.dark-list li{
    display:flex;

    align-items:center;

    gap:9px;

    color:#fff;

    font-size:12px;

    margin-bottom:9px;

    line-height:1.35;
}

.dark-list li i{
    color:#071a31;

    background:#ffbf00;

    width:17px;
    height:17px;

    border-radius:50%;

    display:flex;

    align-items:center;
    justify-content:center;

    font-size:9px;

    flex-shrink:0;
}


/* Decorative icons */

.decorative{
    position:absolute;

    opacity:.08;

    font-size:90px;

    bottom:5px;

    right:20px;

    color:#fff;
}

.dark-column{
    position:relative;
}


/* image */

.dark-image{
    width:100%;
    height:205px;

    border-radius:5px;

    overflow:hidden;
}

.dark-image img{
    width:100%;
    height:100%;

    object-fit:cover;
}


/* =========================================================
BULK SUPPORT
========================================================= */

.support{
    width:100%;

    background:#fff;

    padding:22px 0 22px;
}

.support-grid{
    display:grid;

    grid-template-columns:360px 1fr;

    align-items:center;

    gap:55px;
}

.support-image{
    height:168px;

    display:flex;

    align-items:center;
    justify-content:center;

    overflow:hidden;
}

.support-image img{
    width:100%;
    height:100%;

    object-fit:contain;
}

.support-content{
    min-width:0;
}

.support-title{
    color:#071d39;

    font-size:25px;

    line-height:1.2;

    font-weight:800;

    padding-bottom:9px;

    margin-bottom:10px;

    position:relative;
}

.support-title:after{
    content:"";

    position:absolute;

    left:0;
    bottom:0;

    width:39px;
    height:3px;

    background:#ffbf00;
}

.support-content p{
    color:#263449;

    font-size:11px;
    line-height:1.55;

    max-width:600px;

    margin-bottom:17px;
}

.support-contact{
    display:flex;

    align-items:center;

    gap:26px;

    flex-wrap:wrap;
}

.support-item{
    display:flex;

    align-items:center;

    gap:9px;
}

.support-icon{
    width:34px;
    height:34px;

    border-radius:50%;

    background:#fff6d8;

    color:#ffbf00;

    display:flex;

    align-items:center;
    justify-content:center;

    flex-shrink:0;
}

.support-icon i{
    font-size:14px;
}

.support-item span{
    display:block;

    color:#263449;

    font-size:10px;
    line-height:1.4;
}

.support-item strong{
    display:block;

    color:#07182d;

    font-size:10px;
}

.support-button{
    display:flex;

    align-items:center;

    gap:13px;

    background:#071f3c;

    color:#fff;

    border-radius:20px;

    padding:10px 17px;

    font-size:10px;

    font-weight:700;

    margin-left:auto;
}

.support-button i{
    color:#ffbf00;
}


/* =========================================================
FOOTER
========================================================= */


/* ================= FOOTER ================= */

.footer{
    width:100%;
    background:#031b31;
    color:#fff;
}

.footer-content{
    width:100%;
    max-width:1200px;

    margin:auto;

    display:grid;

    grid-template-columns:
        minmax(0,1.3fr)
        minmax(0,1fr)
        minmax(0,1.1fr)
        minmax(0,1fr);

    padding:0px 40px 0px;
}

.footer-col{
    min-width:0;

    padding:40px 25px 10px;

    border-right:1px solid rgba(255,255,255,.12);
}

.footer-col:first-child{
    padding-left:0;
}

.footer-col:last-child{
    border-right:0;
}

.footer-brand{
    display:flex;
    align-items:center;
    gap:9px;
    margin-bottom:18px;
}

.footer-brand .brand-icon{
    width:34px;
    height:34px;
}

.footer-brand strong{
    display:block;
    font-size:19px;
    line-height:20px;
}

.footer-brand span{
    display:block;
    font-size:10px;
    line-height:12px;
}

.footer-description{
    font-size:12px;
    line-height:1.6;
    max-width:220px;
    margin-bottom:16px;
    margin-top: 10px;
}

.social{
    display:flex;
    gap:11px;
}

.social a{
    width:26px;
    height:26px;

    border:1px solid #fff;
    border-radius:50%;

    display:flex;
    align-items:center;
    justify-content:center;

    font-size:11px;
}

.footer h4{
    font-size:15px;
    margin-bottom:17px;
}

.footer ul{
    list-style:none;
}

.footer li{
    font-size:12px;
    margin-bottom:8px;
}

.footer-contact{
    display:flex;
    flex-direction:column;
    gap:15px;
}

.footer-contact div{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:12px;
}

.footer-contact i{
    color:#ffbf00;
    width:15px;
    font-size:13px;
    flex-shrink:0;
}

.copyright{
    width:100%;
    height:35px;

    background:#ffbf00;
    color:#07182d;

    display:flex;
    justify-content:center;
    align-items:center;

    font-size:11px;
}


/* =========================================================
RESPONSIVE
========================================================= */

@media(max-width:1200px){

    .header{
        padding:0 25px;
    }

    .brand{
        width:245px;
        min-width:245px;
    }

    .nav{
        gap:17px;
    }

    .nav a{
        font-size:10px;
    }

    .container,
    .hero-inner,
    .footer-main{
        width:calc(100% - 50px);
    }

    .dark-info .container,
    .support .container{
        width:calc(100% - 50px);
    }

    .footer-content{
        padding:30px;
        grid-template-columns:
            minmax(0,1.3fr)
            minmax(0,1fr)
            minmax(0,1.1fr)
            minmax(0,1fr);
    }

    .footer-col{
        padding:0 18px;
    }
}


@media(max-width:950px){

    .header{
        height:auto;

        min-height:69px;

        flex-wrap:wrap;

        padding:10px 20px;
    }

    .brand{
        width:auto;
        min-width:0;
    }

    .nav{
        flex:1 1 100%;

        width:100%;

        overflow-x:auto;

        justify-content:flex-start;

        gap:20px;

        margin-top:7px;

        padding-bottom:4px;

        scrollbar-width:none;
    }

    .nav::-webkit-scrollbar{
        display:none;
    }

    .nav a{
        height:32px;

        flex-shrink:0;
    }

    .nav a.active:after{
        bottom:0;
    }


    .hero{
        height:500px;
    }

    .hero-inner{
        padding-top:32px;
    }

    .hero-content{
        width:100%;
        max-width:100%;
    }

    .hero-title{
        font-size:39px;
    }

    .hero-description{
        max-width:520px;
    }

    .hero-features{
        width:520px;
        max-width:100%;
    }


    .feature-grid{
        grid-template-columns:repeat(2,minmax(0,1fr));
    }


    .dark-grid{
        grid-template-columns:1fr 1fr;
        gap:25px;
    }

    .dark-column{
        border-right:0;
        padding:0;
    }

    .dark-column:nth-child(2){
        padding-left:25px;

        border-left:1px solid rgba(255,255,255,.13);
    }

    .dark-column:last-child{
        grid-column:1 / -1;

        padding:20px 0 0;

        border-top:1px solid rgba(255,255,255,.13);
    }


    .support-grid{
        grid-template-columns:280px 1fr;

        gap:30px;
    }


    .footer-content{
        grid-template-columns:1fr 1fr;
        gap:30px 0;
        padding:30px 25px;
    }

    .footer-col{
        padding:0 20px;
    }

    .footer-col:first-child{
        padding-left:0;
    }

}


@media(max-width:600px){

    .container,
    .hero-inner,
    .footer-main,
    .dark-info .container,
    .support .container{
        width:calc(100% - 30px);
    }


    .hero{
        height:auto;

        /* min-height:570px; */
    }

    .hero-inner{
        padding-top:28px;
    }

    .hero-title{
        font-size:32px;
    }

    .hero-description{
        font-size:12px;
    }

    .hero-features{
        grid-template-columns:1fr 1fr;

        width:100%;

        gap:20px 0;
    }

    .hero-feature:nth-child(2){
        border-right:0;
    }

    .hero-feature i{
        font-size:27px;
    }

    .hero-feature span{
        font-size:11px;
    }


    .feature-grid{
        grid-template-columns:1fr;
    }

    .feature-card{
        min-height:190px;
    }


    .dark-grid{
        grid-template-columns:1fr;

        gap:25px;
    }

    .dark-column:nth-child(2){
        padding-left:0;

        border-left:0;

        border-top:1px solid rgba(255,255,255,.13);

        padding-top:22px;
    }

    .dark-column:last-child{
        grid-column:auto;
    }


    .support-grid{
        grid-template-columns:1fr;

        gap:15px;
    }

    .support-image{
        height:190px;
    }

    .support-title{
        font-size:22px;
    }

    .support-contact{
        flex-direction:column;

        align-items:flex-start;

        gap:12px;
    }

    .support-button{
        margin-left:0;
    }


    .footer-content{
        grid-template-columns:1fr;
        padding:30px 20px;
    }

    .footer-col{
        padding:0 0 22px;
        border-right:0;
        border-bottom:1px solid rgba(255,255,255,.12);
    }

    .footer-col:last-child{
        border-bottom:0;
    }

}

</style>

</head>


<body>


<!-- =========================================================
HEADER
========================================================= -->

<!-- <header class="header">

    <div class="brand">

        <div class="brand-icon"></div>

        <div class="brand-text">

            <strong>
                TGSI TACTILE
            </strong>

            <span>
                Complete Accessibility, Signage &amp;<br>
                Tactile Indicator Solutions
            </span>

        </div>

    </div>


    <nav class="nav">

        <a href="index.php">
            Home
        </a>

        <a href="tactile-studies.php">
            Tactile Studies
        </a>

        <a href="tactile.php">
            SS Tactile
        </a>

        <a href="pu-tactile-tiles.php" class="active">
            PU Tactile Tiles
        </a>

        <a href="installation-services.php">
            Installation Services
        </a>

        <a href="braille-signage.php">
            Braille Signage
        </a>

        <a href="about.php">
            About Us
        </a>

        <a href="contact.php">
            Contact Us
        </a>

        <a href="contact.php" class="quote-btn">

            Get a Quote

            <i class="fa-solid fa-arrow-right"></i>

        </a>

    </nav>

</header> -->
<header class="header">

    <div class="brand">

        <!-- <div class="brand-icon"></div> -->
         <div><img src="assets/images/tactile/tgsi-logo.jpg"/></div>

        <div class="brand-text">

            <span style="font-weight:600;">
               A Company By
            </span>

            <strong>
                Signage & Design
            </strong>

            

        </div>

    </div>


    <nav class="nav">

        <a href="index.php">
            Home
        </a>

        

        <a href="tactile-studies.php">
            Tactile Studies
        </a>

        <a href="tactile.php">
            SS Tactile
        </a>

        <a href="pu-tactile-tiles.php" class="active">
            PU Tactile Tiles
        </a>

        <a href="installation-services.php">
            Installation Services
        </a>

        <a href="braille-signage.php">
            Braille Signage
        </a>

        <a href="about.php">
            About Us
        </a>

        <a href="contact.php">
            Contact Us
        </a>

        <a href="contact.php" class="contact-btn">

            Get in Touch

            <i class="fa-solid fa-arrow-right"></i>

        </a>

    </nav>

</header>


<!-- =========================================================
HERO
========================================================= -->

<section class="hero">

    <div class="hero-bg"></div>


    <div class="hero-inner">


        <div class="hero-content">


            <h1 class="hero-title">

                PU Tactile Tiles<br>

                <span class="yellow">
                    Supplier in India
                </span>

            </h1>


            <p class="hero-description">

                TGSI Tactile supplies high-quality polyurethane (PU) tactile tiles
                designed for indoor and outdoor accessibility pathways. Our PU
                tactile tiles are lightweight, slip-resistant and cost-effective
                solutions for accessibility compliance.

            </p>


            <div class="hero-features">


                <div class="hero-feature">

                    <i class="fa-solid fa-feather"></i>

                    <span>
                        Lightweight<br>
                        Polyurethane
                    </span>

                </div>


                <div class="hero-feature">

                    <i class="fa-solid fa-shield-halved"></i>

                    <span>
                        Slip-resistant<br>
                        Surface
                    </span>

                </div>


                <div class="hero-feature">

                    <i class="fa-solid fa-gear"></i>

                    <span>
                        Easy<br>
                        Installation
                    </span>

                </div>


                <div class="hero-feature">

                    <i class="fa-solid fa-cloud-sun"></i>

                    <span>
                        Weather<br>
                        Resistant
                    </span>

                </div>


            </div>

        </div>

    </div>

</section>



<!-- =========================================================
KEY FEATURES
========================================================= -->

<section class="features">

    <div class="container">


        <h2 class="section-heading">
            Key Features
        </h2>


        <div class="feature-grid">


            <div class="feature-card">

                <div class="feature-icon">

                    <i class="fa-solid fa-feather"></i>

                </div>

                <h3>
                    Lightweight &amp; Durable
                </h3>

                <p>
                    Made from premium PU material that is strong yet lightweight
                    for long-lasting performance.
                </p>

            </div>



            <div class="feature-card">

                <div class="feature-icon">

                    <i class="fa-solid fa-shield-halved"></i>

                </div>

                <h3>
                    Slip-resistant Surface
                </h3>

                <p>
                    Textured surface ensures excellent grip and safety
                    in all conditions.
                </p>

            </div>



            <div class="feature-card">

                <div class="feature-icon">

                    <i class="fa-solid fa-screwdriver-wrench"></i>

                </div>

                <h3>
                    Easy Installation
                </h3>

                <p>
                    Simple and fast installation on a variety of surfaces
                    with minimal effort.
                </p>

            </div>



            <div class="feature-card">

                <div class="feature-icon">

                    <i class="fa-solid fa-cloud-sun"></i>

                </div>

                <h3>
                    Weather Resistant
                </h3>

                <p>
                    Designed to withstand harsh weather and heavy footfall
                    without losing quality.
                </p>

            </div>


        </div>

    </div>

</section>



<!-- =========================================================
WHERE PU TACTILE TILES ARE USED
========================================================= -->

<section class="dark-info">

    <div class="container">

        <div class="dark-grid">


            <!-- COLUMN 1 -->

            <div class="dark-column">


                <h2 class="dark-title">

                    Where PU Tactile Tiles<br>
                    Are Used

                </h2>


                <ul class="dark-list">

                    <li>

                        <i class="fa-solid fa-check"></i>

                        Hospitals

                    </li>

                    <li>

                        <i class="fa-solid fa-check"></i>

                        Schools &amp; Colleges

                    </li>

                    <li>

                        <i class="fa-solid fa-check"></i>

                        Government Buildings

                    </li>

                    <li>

                        <i class="fa-solid fa-check"></i>

                        IT Parks

                    </li>

                    <li>

                        <i class="fa-solid fa-check"></i>

                        Malls and Public Walkways

                    </li>

                </ul>


                <i class="fa-solid fa-school decorative"></i>

            </div>



            <!-- COLUMN 2 -->

            <div class="dark-column">


                <h2 class="dark-title">

                    Advantages of PU<br>
                    Over Metal

                </h2>


                <ul class="dark-list">

                    <li>

                        <i class="fa-solid fa-check"></i>

                        Budget-friendly

                    </li>

                    <li>

                        <i class="fa-solid fa-check"></i>

                        Lightweight

                    </li>

                    <li>

                        <i class="fa-solid fa-check"></i>

                        Shock absorbent

                    </li>

                    <li>

                        <i class="fa-solid fa-check"></i>

                        Low maintenance

                    </li>

                </ul>


                <i class="fa-solid fa-shield-halved decorative"></i>

            </div>



            <!-- COLUMN 3 -->

            <div class="dark-column">


                <div class="dark-image">

                    <img
                    src="assets/images/tactile/55.jpg"
                    alt="PU Tactile Tile Walkway">

                </div>

            </div>


        </div>

    </div>

</section>



<!-- =========================================================
BULK SUPPLY
========================================================= -->

<section class="support">

    <div class="container">


        <div class="support-grid">


            <div class="support-image">

                <img
                src="assets/images/tactile/55-1.jpg"
                alt="PU Tactile Tiles">

            </div>



            <div class="support-content">


                <h2 class="support-title">

                    Bulk Supply &amp; Installation Support

                </h2>


                <p>

                    TGSI Tactile offers PU tactile tiles in bulk quantity
                    with timely delivery and professional installation
                    support across India.

                </p>


                <div class="support-contact">


                    <div class="support-item">

                        <div class="support-icon">

                            <i class="fa-solid fa-phone"></i>

                        </div>

                        <span>

                            Call Us

                            <strong>
                                +91 8750501996
                            </strong>

                        </span>

                    </div>



                    <div class="support-item">

                        <div class="support-icon">

                            <i class="fa-regular fa-envelope"></i>

                        </div>

                        <span>

                            Email Us

                            <strong>
                                 contact@signageanddesign.com
                            </strong>

                        </span>

                    </div>



                    <a href="contact.php" class="support-button">

                        Get a Quote

                        <i class="fa-solid fa-arrow-right"></i>

                    </a>


                </div>

            </div>


        </div>

    </div>

</section>



<!-- =========================================================
FOOTER
========================================================= -->

<footer class="footer">


    <div class="footer-content">


        <!-- FOOTER BRAND -->

        <div class="footer-col">


            <!-- <div class="footer-brand">

                <div class="brand-icon"></div>

                <div>

                    <strong>
                        TGSI TACTILE
                    </strong>

                    <span>
                        A Division of<br>
                        Signage And Design
                    </span>

                </div>

            </div> -->
            <div class="brand">

                    <!-- <div class="brand-icon"></div> -->
                    <div><img src="assets/images/tactile/tgsi-logo.jpg" /></div>

                    <div class="brand-text">

                        <span style="font-weight:600;">
                            A Company By
                        </span>

                        <strong>
                            Signage & Design
                        </strong>



                    </div>

                </div>


            <p class="footer-description">

                We provide complete accessibility, signage and tactile
                indicator solutions for a safer and inclusive environment.

            </p>


            <div class="social">


                <a href="#">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>


                <a href="#">
                    <i class="fa-brands fa-linkedin-in"></i>
                </a>


                <a href="#">
                    <i class="fa-brands fa-instagram"></i>
                </a>


            </div>


        </div>



        <!-- QUICK LINKS -->

        <div class="footer-col">

            <h4>
                Quick Links
            </h4>


            <ul>

                <li>
                    <a href="index.php">
                        Home
                    </a>
                </li>

                <li>
                    <a href="tactile-studies.php">
                        Tactile Studies
                    </a>
                </li>

                <li>
                    <a href="tactile.php">
                        SS Tactile
                    </a>
                </li>

                <li>
                    <a href="pu-tactile-tiles.php">
                        PU Tactile Tiles
                    </a>
                </li>

                <li>
                    <a href="installation-services.php">
                        Installation Services
                    </a>
                </li>

                <li>
                    <a href="braille-signage.php">
                        Braille Signage
                    </a>
                </li>

                <li>
                    <a href="about.php">
                        About Us
                    </a>
                </li>

                <li>
                    <a href="contact.php">
                        Contact Us
                    </a>
                </li>

            </ul>

        </div>



        <!-- OUR SOLUTIONS -->

        <div class="footer-col">

            <h4>
                Our Solutions
            </h4>


            <ul>

                <li>
                    Stainless Steel Tactile Studs
                </li>

                <li>
                    PU Tactile Tiles
                </li>

                <li>
                    Directional Tactile Indicators
                </li>

                <li>
                    Braille &amp; Accessible Signage
                </li>

                <li>
                    Installation Services
                </li>

            </ul>

        </div>



        <!-- CONTACT -->

        <div class="footer-col">

            <h4>
                Contact Us
            </h4>


            <div class="footer-contact">


                <div>

                    <i class="fa-solid fa-phone"></i>

                    <span>
                        +91 8750501996
                    </span>

                </div>


                <div>

                    <i class="fa-regular fa-envelope"></i>

                    <span>
                        contact@signageanddesign.com
                    </span>
                    <!-- <span>
                        contact@tgsispace.com
                    </span> -->

                </div>


                <div>

                    <i class="fa-solid fa-location-dot"></i>

                    <span>
                        Delhi | Lucknow | Pune | Rajkot
                    </span>

                </div>


            </div>

        </div>


    </div>



    <div class="copyright">

        © 2026 TGSI Tactile. All Rights Reserved.

    </div>


</footer>


</body>
</html>