<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tactile Solutions | TGSI Tactile</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

   <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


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
    max-width:100%;
    overflow-x:hidden;
}

body{
    font-family:Inter,Arial,sans-serif;
    color:#07182d;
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


/* =========================================================
   HERO
========================================================= */

.hero{
    width:100%;
    /* height:294px; */

    position:relative;

    overflow:hidden;

    background:#061c32;
}

.hero-bg{
    position:absolute;
    inset:0;

    background-image:
    linear-gradient(
        90deg,
        rgba(3,27,49,.97) 0%,
        rgba(3,27,49,.92) 28%,
        rgba(3,27,49,.72) 48%,
        rgba(3,27,49,.35) 72%,
        rgba(3,27,49,.22) 100%
    ),
    url("assets/images/tactile/bg111.png");
    /* url("assets/images/tactile/bg11.jpg"); */

    background-size:cover;

    background-position:center;
}

.hero-inner{
    position:relative;

    width:100%;
    max-width:1180px;

    height:100%;

    margin:auto;

    padding:35px 0;
}


/* breadcrumb */

.breadcrumb{
    display:flex;
    align-items:center;

    gap:9px;

    color:#fff;

    font-size:11px;

    margin-bottom:20px;
}

.breadcrumb .yellow{
    color:#ffbf00;
}

.breadcrumb i{
    font-size:8px;
    opacity:.8;
}


/* hero text */

.hero-left{
    width:510px;
    max-width:45%;
}

.hero-title{
    color:#fff;

    font-size:45px;

    line-height:1.03;

    font-weight:800;

    letter-spacing:-1.2px;

    margin-bottom:12px;
}

.hero-title .yellow{
    color:#ffbf00;
}

.hero-description{
    color:#fff;

    font-size:12px;

    line-height:1.7;

    max-width:500px;
}


/* hero feature side */

.hero-features{
    /* position:absolute;

    right:0;
    top:128px; */

    padding-top: 30px;
    width:480px;

    display:grid;

    grid-template-columns:repeat(4,1fr);
}

.hero-feature{
    color:#fff;

    text-align:center;

    padding:0 12px;

    position:relative;
}

.hero-feature:not(:last-child){
    border-right:1px solid rgba(255,255,255,.35);
}

.hero-feature i{
    display:block;

    color:#ffbf00;

    font-size:34px;

    margin-bottom:10px;
}

.hero-feature strong{
    display:block;

    font-size:13px;

    line-height:1.25;

    min-height:34px;
}

.hero-feature:after{
    content:"";

    display:block;

    width:30px;
    height:2px;

    background:#ffbf00;

    margin:11px auto 0;
}


/* =========================================================
   FEATURED SOLUTIONS
========================================================= */

.solutions{
    width:100%;

    background:#fff;

    padding:24px 0 31px;
}

.section-inner{
    width:100%;
    max-width:1400px;

    margin:auto;
}

.section-title{
    text-align:center;

    color:#071d39;

    font-size:24px;

    line-height:1.2;

    font-weight:800;

    margin-bottom:25px;

    position:relative;

    padding-bottom:11px;
}

.section-title:after{
    content:"";

    position:absolute;

    width:37px;
    height:3px;

    background:#ffbf00;

    bottom:0;
    left:50%;

    transform:translateX(-50%);
}


/* cards */

.solution-grid{
    display:grid;

    grid-template-columns:repeat(4,minmax(0,1fr));

    gap:13px;
}

.solution-card{
    background:#fff;

    border:1px solid #e2e5e9;

    border-radius:9px;

    overflow:hidden;

    box-shadow:0 2px 8px rgba(0,0,0,.08);

    min-width:0;
}

.solution-image{
    width:100%;
    height:250px;

    overflow:hidden;
}

.solution-image img{
    width:100%;
    height:100%;

    object-fit:cover;

    transition:transform .3s ease;
}

.solution-card:hover .solution-image img{
    transform:scale(1.04);
}

.solution-content{
    padding:12px 14px 13px;
}

.solution-heading{
    display:flex;

    align-items:center;
    justify-content:space-between;

    gap:8px;

    margin-bottom:8px;
}

.solution-heading h3{
    font-size:12px;

    line-height:1.25;

    font-weight:800;

    color:#07182d;
}

.arrow-circle{
    width:25px;
    height:25px;

    border-radius:50%;

    background:#062445;

    color:#fff;

    display:flex;

    align-items:center;
    justify-content:center;

    flex-shrink:0;
}

.arrow-circle i{
    font-size:10px;
}

.solution-content p{
    font-size:11px;

    line-height:1.45;

    color:#243348;
}


/* =========================================================
   INDUSTRIES + WHY
========================================================= */

.info-section{
    width:100%;

    background:#f8f9fa;

    padding:17px 0 23px;
}

.info-layout{
    width:100%;
    max-width:1400px;

    margin:auto;

    display:grid;

    grid-template-columns:1.05fr .95fr;

    gap:30px;
}

.info-title{
    font-size:24px;

    font-weight:800;

    color:#071d39;

    margin-bottom:17px;

    position:relative;

    padding-bottom:9px;
}

.info-title:after{
    content:"";

    position:absolute;

    bottom:0;
    left:0;

    width:34px;
    height:3px;

    background:#ffbf00;
}


/* industries */

.industry-grid{
    display:grid;

    grid-template-columns:repeat(4,minmax(0,1fr));

    column-gap:18px;
    row-gap:15px;
}

.industry{
    display:flex;

    align-items:center;

    gap:9px;

    min-width:0;
}

.industry i{
    color:#071d39;

    width:20px;

    text-align:center;

    font-size:15px;

    flex-shrink:0;
}

.industry span{
    font-size:13px;

    line-height:1.3;

    font-weight:600;

    color:#17263a;
}

.industry-button{
    display:inline-flex;

    align-items:center;

    gap:14px;

    margin-top:17px;

    padding:7px 14px;

    border-radius:20px;

    background:#062445;

    color:#fff;

    font-size:9px;

    font-weight:600;
}

.industry-button i{
    font-size:9px;
}


/* why */

.why-box{
    border-left:1px solid #d6d9dd;

    padding-left:30px;
}

.why-grid{
    display:grid;

    grid-template-columns:1fr 1fr;

    column-gap:35px;

    row-gap:14px;
}

.why-item{
    display:flex;

    align-items:flex-start;

    gap:9px;
}

.check{
    width:19px;
    height:19px;

    background:#ffbf00;

    color:#07182d;

    border-radius:50%;

    display:flex;

    align-items:center;
    justify-content:center;

    flex-shrink:0;
}

.check i{
    font-size:10px;
    font-weight:800;
}

.why-item span{
    font-size:13px;

    line-height:1.35;

    color:#17202e;
}


/* =========================================================
   CTA STRIP
========================================================= */

.cta-strip{
    width:100%;

    height:91px;

    background:
    linear-gradient(
        90deg,
        #06264a 0%,
        #06264a 70%,
        #092e55 100%
    );

    position:relative;

    overflow:hidden;
}

.cta-strip:after{
    content:"";

    position:absolute;

    right:0;
    top:0;

    width:260px;
    height:100%;

    background-image:
    radial-gradient(
        rgba(255,255,255,.12) 1px,
        transparent 1px
    );

    background-size:9px 9px;

    opacity:.5;
}

.cta-inner{
    width:100%;
    max-width:1180px;

    height:100%;

    margin:auto;

    display:flex;

    align-items:center;

    justify-content:space-between;

    position:relative;
    z-index:2;
}

.cta-left{
    display:flex;

    align-items:center;

    gap:16px;
}

.phone-circle{
    width:47px;
    height:47px;

    border-radius:50%;

    background:#ffbf00;

    color:#07182d;

    display:flex;

    align-items:center;
    justify-content:center;

    flex-shrink:0;
}

.phone-circle i{
    font-size:19px;
}

.cta-text h2{
    color:#fff;

    font-size:18px;

    line-height:1.2;

    font-weight:800;

    margin-bottom:5px;
}

.cta-text p{
    color:#fff;

    font-size:10px;

    opacity:.95;
}

.cta-button{
    display:flex;

    align-items:center;

    gap:13px;

    background:#ffbf00;

    color:#07182d;

    padding:10px 19px;

    border-radius:22px;

    font-size:10px;

    font-weight:700;

    margin-right:80px;
}

.cta-button i{
    font-size:10px;
}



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
        width:260px;
        min-width:260px;
    }

    .nav{
        gap:20px;
    }

    .nav a{
        font-size:11px;
    }

    .hero-inner,
    .section-inner,
    .info-layout,
    .cta-inner,
    .footer-main{
        width:calc(100% - 50px);
    }

    .hero-features{
        width:450px;
    }

    .hero-title{
        font-size:40px;
    }

    .cta-button{
        margin-right:20px;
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

        min-height:64px;

        flex-wrap:wrap;

        padding:10px 20px;
    }

    .brand{
        width:auto;
        min-width:0;
    }

    .nav{
        width:100%;

        flex:1 1 100%;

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

        font-size:12px;
    }

    .nav a.active:after{
        bottom:0;
    }


    .hero{
        height:auto;

        min-height:430px;
    }

    .hero-inner{
        width:calc(100% - 40px);

        padding:30px 0;
    }

    .hero-left{
        width:100%;
        max-width:100%;
    }

    .hero-title{
        font-size:38px;
    }

    .hero-description{
        max-width:550px;
    }

    .hero-features{
        position:relative;

        top:auto;
        right:auto;

        /* margin-top:30px; */

        width:100%;
        max-width:500px;
    }


    .solution-grid{
        grid-template-columns:repeat(2,minmax(0,1fr));

        gap:15px;
    }


    .info-layout{
        grid-template-columns:1fr;

        gap:30px;
    }

    .why-box{
        border-left:0;

        border-top:1px solid #d6d9dd;

        padding-left:0;
        padding-top:25px;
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

    .hero-inner,
    .section-inner,
    .info-layout,
    .cta-inner,
    .footer-main{
        width:calc(100% - 30px);
    }

    .hero{
        min-height:475px;
    }

    .hero-title{
        font-size:32px;
    }

    .hero-description{
        font-size:12px;
    }

    .hero-features{
        grid-template-columns:1fr 1fr;

        row-gap:20px;
    }

    .hero-feature{
        padding:0 8px;
    }

    .hero-feature:nth-child(2){
        border-right:0;
    }

    .hero-feature i{
        font-size:29px;
    }

    .hero-feature strong{
        font-size:11px;
    }


    .solutions{
        padding:25px 0;
    }

    .section-title{
        font-size:22px;
    }

    .solution-grid{
        grid-template-columns:1fr;
    }

    .solution-image{
        height:150px;
    }


    .industry-grid{
        grid-template-columns:1fr 1fr;

        gap:15px 10px;
    }

    .why-grid{
        grid-template-columns:1fr;

        gap:13px;
    }


    .cta-strip{
        height:auto;

        padding:22px 0;
    }

    .cta-inner{
        flex-direction:column;

        align-items:flex-start;

        gap:18px;
    }

    .cta-button{
        margin-right:0;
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

  /* Unique logo slider styles */
        .brand-logo-section {
            padding: 30px 0;
            background: #ffffff;
            overflow: hidden;
        }

        .brand-logo-heading {
            text-align: center;
            margin-bottom: 30px;
            font-size: 30px;
            font-weight: 700;
            color: #031B31;
        }

        .brand-logo-slider {
            position: relative;
            width: 100%;
            overflow: hidden;
        }

        .brand-logo-track {
            display: flex;
            width: max-content;
            animation: brandLogoScroll 28s linear infinite;
        }

        .brand-logo-slider:hover .brand-logo-track {
            animation-play-state: paused;
        }

        .brand-logo-item {
            flex: 0 0 200px;
            /* height: 120px; */
            padding: 10px 25px;
            display: flex;
            justify-content: center;
            align-items: center;
            box-sizing: border-box;
        }

        .brand-logo-item img {
            display: block;
            max-width: 100%;
            /* max-height: 85px; */
            width: auto;
            height: auto;
            object-fit: contain;
            /* filter: grayscale(100%); */
            /* opacity: 0.8;  */
            transition: all 0.3s ease;
        }

        .brand-logo-item img:hover {
            filter: grayscale(0%);
            opacity: 1;
            transform: scale(1.08);
        }

        @keyframes brandLogoScroll {
            from {
                transform: translateX(0);
            }
            to {
                transform: translateX(-50%);
            }
        }

        /* Tablet */
        @media (max-width: 991px) {
            .brand-logo-item {
                flex-basis: 180px;
            }
        }

        /* Mobile */
        @media (max-width: 576px) {
            .brand-logo-section {
                padding: 30px 0;
            }

            .brand-logo-heading {
                font-size: 23px;
                margin-bottom: 20px;
            }

            .brand-logo-item {
                flex-basis: 145px;
                height: 95px;
                padding: 12px 18px;
            }

            .brand-logo-item img {
                max-height: 65px;
            }
        }

        /* Respect reduced-motion settings */
        @media (prefers-reduced-motion: reduce) {
            .brand-logo-track {
                animation: none;
            }
        }
</style>

</head>


<body>


<!-- =========================================================
     HEADER
========================================================= -->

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

        

        <a href="tactile-studies.php" class="active">
            Tactile Studies
        </a>

        <a href="tactile.php">
            SS Tactile
        </a>

        <a href="pu-tactile-tiles.php">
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


        <!-- <div class="breadcrumb">

            <span class="yellow">
                Home
            </span>

            <i class="fa-solid fa-chevron-right"></i>

            <span>
                Tactile Solutions
            </span>

        </div> -->


        <div class="hero-left">


            <h1 class="hero-title">

                Tactile Solutions<br>

                <span class="yellow">
                    for All Sectors
                </span>

            </h1>


            <p class="hero-description">

                TGSI Tactile is a leading accessibility solutions provider in India offering
                design, supply and installation of tactile indicators including stainless steel
                tactile studs, directional strips, PU tactile tiles and braille signage systems.
                We serve railways, hospitals, schools, airports, corporate offices, malls and
                government projects.

            </p>

        </div>


        <div class="hero-features">


            <div class="hero-feature">

                <i class="fa-solid fa-wheelchair"></i>

                <strong>
                    Accessibility<br>
                    First
                </strong>

            </div>


            <div class="hero-feature">

                <i class="fa-regular fa-award"></i>

                <strong>
                    Standards<br>
                    Compliant
                </strong>

            </div>


            <div class="hero-feature">

                <i class="fa-solid fa-shield-halved"></i>

                <strong>
                    Durable &amp;<br>
                    Reliable
                </strong>

            </div>


            <div class="hero-feature">

                <i class="fa-solid fa-users"></i>

                <strong>
                    Trusted by<br>
                    Clients
                </strong>

            </div>


        </div>

    </div>

</section>

<section class="brand-logo-section">
    <div class="container-fluid px-0">

        <div class="ti-product-heading" style="text-align:center; display:block;">
            

            <div class="text-center">
                <h2 class="section-title"> Brands & Projects We've Supported</h2>
                <h3 class="mt-3">Trusted across diverse projects through industry partnerships</h3>
                <!-- <p>
                    Trusted across diverse projects through industry partnerships
                </p> -->
            </div>
        </div>
        <!-- <h2 class="section-title">
           Brands & Projects We've Supported
        </h2>
        <p class="text-center">Trusted across diverse projects through industry partnerships</p> -->

        <div class="brand-logo-slider">

            <div class="brand-logo-track">

                <!-- Original logo set -->
                <div class="brand-logo-item">
                    <img src="assets/images/brand/unicef.png"
                         alt="Company One Logo">
                </div>

                <div class="brand-logo-item">
                    <img src="assets/images/brand/vipul1.png"
                         alt="Company Two Logo">
                </div>

                <div class="brand-logo-item">
                    <img src="assets/images/brand/dtidc.png"
                         alt="Company Three Logo">
                </div>

                <div class="brand-logo-item">
                    <img src="assets/images/brand/emaar.png"
                         alt="Company Four Logo">
                </div>

                <div class="brand-logo-item">
                    <img src="assets/images/brand/dlf.png"
                         alt="Company Five Logo">
                </div>

                <div class="brand-logo-item">
                    <img src="assets/images/brand/cipla.png"
                         alt="Company Six Logo">
                </div>

                <!-- Duplicate the same logos for seamless looping -->
                <div class="brand-logo-item" aria-hidden="true">
                    <img src="assets/images/brand/astra.png" alt="">
                </div>

                <div class="brand-logo-item" aria-hidden="true">
                    <img src="assets/images/brand/nazareth.png" alt="">
                </div>

                <div class="brand-logo-item" aria-hidden="true">
                    <img src="assets/images/brand/aloft1.png" alt="">
                </div>

                <div class="brand-logo-item" aria-hidden="true">
                    <img src="assets/images/brand/naresh.png" alt="">
                </div>

                <!-- <div class="brand-logo-item" aria-hidden="true">
                    <img src="assets/images/brand/logo5.png" alt="">
                </div>

                <div class="brand-logo-item" aria-hidden="true">
                    <img src="assets/images/brand/logo6.png" alt="">
                </div> -->
                <!-- Original logo set -->
                <div class="brand-logo-item">
                    <img src="assets/images/brand/unicef.png"
                         alt="Company One Logo">
                </div>

                <div class="brand-logo-item">
                    <img src="assets/images/brand/vipul1.png"
                         alt="Company Two Logo">
                </div>

                <div class="brand-logo-item">
                    <img src="assets/images/brand/dtidc.png"
                         alt="Company Three Logo">
                </div>

                <div class="brand-logo-item">
                    <img src="assets/images/brand/emaar.png"
                         alt="Company Four Logo">
                </div>

                <div class="brand-logo-item">
                    <img src="assets/images/brand/dlf.png"
                         alt="Company Five Logo">
                </div>

                <div class="brand-logo-item">
                    <img src="assets/images/brand/cipla.png"
                         alt="Company Six Logo">
                </div>

                <!-- Duplicate the same logos for seamless looping -->
                <div class="brand-logo-item" aria-hidden="true">
                    <img src="assets/images/brand/astra.png" alt="">
                </div>

                <div class="brand-logo-item" aria-hidden="true">
                    <img src="assets/images/brand/nazareth.png" alt="">
                </div>

                <div class="brand-logo-item" aria-hidden="true">
                    <img src="assets/images/brand/aloft.png" alt="">
                </div>

                <div class="brand-logo-item" aria-hidden="true">
                    <img src="assets/images/brand/naresh.png" alt="">
                </div>

            </div>
        </div>

    </div>
</section>


<!-- =========================================================
     FEATURED SOLUTIONS
========================================================= -->

<section class="solutions bg-light">

    <div class="section-inner">


        <h2 class="section-title">
            Featured Solutions
        </h2>


        <div class="solution-grid">


            <!-- CARD 1 -->

            <a href="index.php" class="solution-card">

                <div class="solution-image">

                    <img
                    src="assets/images/tactile/23.jpg"
                    alt="Stainless Steel Tactile Studs">

                </div>


                <div class="solution-content">

                    <div class="solution-heading">

                        <h3>
                            Stainless Steel Tactile Studs
                        </h3>

                        <span class="arrow-circle">
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>

                    </div>


                    <p>
                        High durability tactile studs for
                        safe and long-lasting installations.
                    </p>

                </div>

            </a>



            <!-- CARD 2 -->

            <a href="pu-tactile-tiles.php" class="solution-card">

                <div class="solution-image">

                    <img
                    src="assets/images/tactile/pu-tact.png"
                    alt="PU Tactile Tiles">

                </div>


                <div class="solution-content">

                    <div class="solution-heading">

                        <h3>
                            PU Tactile Tiles
                        </h3>

                        <span class="arrow-circle">
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>

                    </div>


                    <p>
                        Premium quality PU tactile tiles
                        for indoor and outdoor use.
                    </p>

                </div>

            </a>



            <!-- CARD 3 -->

            <a href="installation-services.php" class="solution-card">

                <div class="solution-image">

                    <img
                    src="assets/images/tactile/installation.png"
                    alt="Installation Contractor Services">

                </div>


                <div class="solution-content">

                    <div class="solution-heading">

                        <h3>
                            Installation Contractor Services
                        </h3>

                        <span class="arrow-circle">
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>

                    </div>


                    <p>
                        End-to-end installation services
                        by experienced professionals.
                    </p>

                </div>

            </a>



            <!-- CARD 4 -->

            <a href="braille-signage.php" class="solution-card">

                <div class="solution-image">

                    <img
                    src="assets/images/tactile/barille-reception.png"
                    alt="Braille Accessible Signage">

                </div>


                <div class="solution-content">

                    <div class="solution-heading">

                        <h3>
                            Braille &amp; Accessible Signage
                        </h3>

                        <span class="arrow-circle">
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>

                    </div>


                    <p>
                        Custom braille signage solutions
                        for clear and inclusive communication.
                    </p>

                </div>

            </a>


        </div>

    </div>

</section>


<!-- =========================
     TACTILE PRODUCTS SECTION
========================= -->

<section class="ti-tactile-products">

    <!-- =========================
         PRODUCT 01
    ========================== -->
    <div class="ti-product-block">

        <div class="ti-product-heading">
            <div class="ti-product-number">01</div>

            <div>
                <h2>WARNING TACTILE STUDS</h2>
                <h3>Concentric Ring &amp; Diamond Pattern</h3>
                <p>
                    Warning tactile studs provide detectable underfoot and cane feedback to help visually impaired pedestrians identify hazard zones, changes in walking conditions and areas requiring caution.
Manufactured in SS304, SS316 and brass, our tactile studs combine durable metal construction with a refined finish for demanding public and commercial environments. Multiple profiles, surface patterns and fixing options are available to suit different flooring types and project specifications.
                </p>
                <h4>Key Benefits : </h4>
                <p>Durable Metal Construction , Distinctive Tactile Profiles , Multiple Material and Finish Options , Flexible Installation Solutions</p>
            </div>
        </div>

        <div class="ti-product-layout">

            <!-- LEFT CONTENT -->
            <div class="ti-product-left">

                <div class="ti-product-images">

                    <div class="ti-image-card">
                        <img src="assets/images/tactile/concentric-ring-tactile-stud.jpg"
                             alt="Concentric Ring Tactile Stud">
                        <span>Concentric Ring Pattern</span>
                    </div>

                    <div class="ti-image-card">
                        <img src="assets/images/tactile/diamond-tactile-stud.jpg"
                             alt="Diamond Tactile Stud">
                        <span>Diamond Pattern</span>
                    </div>

                </div>

            </div>

            <!-- RIGHT CONTENT -->
            <div class="ti-product-right">

                <div class="ti-feature-row">

                    <div class="ti-feature-box">
                        <div class="ti-feature-icon">◉</div>
                        <strong>Durable</strong>
                        <span>&amp; Long Lasting</span>
                    </div>

                    <div class="ti-feature-box">
                        <div class="ti-feature-icon">◌</div>
                        <strong>Multiple</strong>
                        <span>Pattern Options</span>
                    </div>

                    <div class="ti-feature-box">
                        <div class="ti-feature-icon">◇</div>
                        <strong>Premium</strong>
                        <span>Material Options</span>
                    </div>

                    <div class="ti-feature-box">
                        <div class="ti-feature-icon">⚒</div>
                        <strong>Customisation</strong>
                        <span>Available</span>
                    </div>

                </div>

                <div class="ti-info-grid">

                    <!-- TECHNICAL -->
                    <div class="ti-info-card">

                        <div class="ti-info-title">
                            TECHNICAL SPECIFICATIONS
                        </div>

                        <div class="ti-spec-list">

                            <div>
                                <span>Product Type</span>
                                <strong>Warning Tactile Stud</strong>
                            </div>

                            <div>
                                <span>Diameter</span>
                                <strong>Ø35 mm</strong>
                            </div>

                            <div>
                                <span>Top Contact Area</span>
                                <strong>Approx. 25 mm</strong>
                            </div>

                            <div>
                                <span>Profile / Thickness</span>
                                <strong>4 mm/ 4.5 mm / 5 mm options</strong>
                            </div>

                            <div>
                                <span>Patterns</span>
                                <strong>Concentric Ring / Diamond</strong>
                            </div>

                            <div>
                                <span>Material Options</span>
                                <strong>SS304 / SS316 / Brass</strong>
                            </div>

                            <div>
                                <span>Manufacturing</span>
                                <strong>Precision Machining / Casting</strong>
                            </div>

                            <div>
                                <span>Installation</span>
                                <strong>Stem / 3M VHB / VHB</strong>
                            </div>

                            <div>
                                <span>Customisation</span>
                                <strong>Available (MOQ applicable)</strong>
                            </div>

                        </div>

                    </div>

                    <!-- INSTALLATION -->
                    <div class="ti-info-card">

                        <div class="ti-info-title">
                            INSTALLATION OPTIONS
                        </div>

                        <div class="ti-install-list">

                            <div class="ti-install-item">
                                <!-- <img src="assets/images/tactile/stem-fixing.jpg"
                                     alt="Stem Fixing"> -->
                                <div>
                                    <strong>Stem Fixing</strong>
                                    <span>(Mechanical)</span>
                                </div>
                            </div>

                            <div class="ti-install-item">
                                <!-- <img src="assets/images/tactile/3m-vhb.jpg"
                                     alt="3M VHB Adhesive"> -->
                                <div>
                                    <strong>3M VHB Tape</strong>
                                    <span>(Drill-free)</span>
                                </div>
                            </div>

                            <div class="ti-install-item">
                                <!-- <img src="assets/images/tactile/standard-vhb.jpg"
                                     alt="Standard VHB Adhesive"> -->
                                <div>
                                    <strong>Standard VHB Tape</strong>
                                    <span>(Alternative)</span>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- =========================
         PRODUCT 02
    ========================== -->
    <div class="ti-product-block">

        <div class="ti-product-heading">
            <div class="ti-product-number">02</div>

            <div>
                <h2>DIRECTIONAL TACTILE STRIPS</h2>
                <h3>Concentric / Linear &amp; Diamond Patterns</h3>
                <p>
                    Directional tactile strips help guide pedestrians along designated accessible routes, supporting orientation and wayfinding in complex public spaces. Their raised profiles provide tactile cues that assist people with visual impairments in following a defined path.
Available in stainless steel SS304, SS316 and brass, our range offers selected patterns, finishes and colour options to complement different architectural environments and flooring materials. Suitable fixing configurations help accommodate a variety of site conditions and installation requirements.
                </p>
                <h4>Key Benefits : </h4>
                <p>Consistent Directional Guidance , Robust and Wear-Resistant Materials , Architectural Finish Options , Adaptable Fixing Methods</p>
            </div>
        </div>

        <div class="ti-product-layout">

            <div class="ti-product-left">

                <div class="ti-product-images ti-strip-images">

                    <div class="ti-image-card1">
                        <img src="assets/images/tactile/liner-pattern.jpg"
                             alt="Linear Tactile Strip">
                        <span>Linear Pattern</span>
                    </div>

                    <div class="ti-image-card1">
                        <img src="assets/images/tactile/diamond-pattern.jpg"
                             alt="Diamond Tactile Strip">
                        <span>Diamond Pattern</span>
                    </div>

                    <div class="ti-image-card1">
                        <img src="assets/images/tactile/black-carborundum.jpg"
                             alt="Black Carborundum">
                        <span>Black Carborundum</span>
                    </div>

                    <div class="ti-image-card1">
                        <img src="assets/images/tactile/yellow-carborundum.jpg"
                             alt="Yellow Carborundum">
                        <span>Yellow Carborundum</span>
                    </div>

                    <div class="ti-image-card1">
                        <img src="assets/images/tactile/black-pvdf.jpg"
                             alt="Black PVC Coated">
                        <span>Black PVC Coated</span>
                    </div>

                    <div class="ti-image-card1">
                        <img src="assets/images/tactile/brass-pvdf.jpg"
                             alt="Brass PVD Coated">
                        <span>Brass PVD Coated</span>
                    </div>

                </div>

            </div>

            <div class="ti-product-right">

                <div class="ti-feature-row">

                    <div class="ti-feature-box">
                        <div class="ti-feature-icon">◇</div>
                        <strong>Clear</strong>
                        <span>Tactile Guidance</span>
                    </div>

                    <div class="ti-feature-box">
                        <div class="ti-feature-icon">◌</div>
                        <strong>Multiple</strong>
                        <span>Pattern Options</span>
                    </div>

                    <div class="ti-feature-box">
                        <div class="ti-feature-icon">◉</div>
                        <strong>Durable</strong>
                        <span>&amp; Corrosion Resistant</span>
                    </div>

                    <div class="ti-feature-box">
                        <div class="ti-feature-icon">⚒</div>
                        <strong>Customisation</strong>
                        <span>Available</span>
                    </div>

                </div>

                <div class="ti-info-grid">

                    <div class="ti-info-card">

                        <div class="ti-info-title">
                            TECHNICAL SPECIFICATIONS
                        </div>

                        <div class="ti-spec-list">

                            <div>
                                <span>Product Type</span>
                                <strong>Directional Tactile Strip</strong>
                            </div>

                            <div>
                                <span>Overall Size</span>
                                <strong>280 × 35 mm</strong>
                            </div>

                            <div>
                                <span>Top Contact Width</span>
                                <strong>Approx. 25 mm</strong>
                            </div>

                            <div>
                                <span>Profile / Thickness</span>
                                <strong>4 mm/ 4.5 mm / 5 mm options</strong>
                            </div>

                            <div>
                                <span>Patterns</span>
                                <strong>Concentric / Linear / Diamond</strong>
                            </div>

                            <div>
                                <span>Material Options</span>
                                <strong>SS304 / SS316 / Brass</strong>
                            </div>

                            <div>
                                <span>Manufacturing</span>
                                <strong>Precision Machining / Casting</strong>
                            </div>

                            <div>
                                <span>Installation</span>
                                <strong>Stem / 3M VHB / VHB</strong>
                            </div>

                            <div>
                                <span>Customisation</span>
                                <strong>Available (MOQ applicable)</strong>
                            </div>

                        </div>

                    </div>

                    <div class="ti-info-card">

                        <div class="ti-info-title">
                            INSTALLATION OPTIONS
                        </div>

                        <div class="ti-install-list">

                            <div class="ti-install-item">
                                <!-- <img src="images/stem-fixing.jpg"
                                     alt="Stem Fixing"> -->
                                <div>
                                    <strong>Stem Fixing</strong>
                                    <span>(Mechanical)</span>
                                </div>
                            </div>

                            <div class="ti-install-item">
                                <!-- <img src="images/3m-vhb.jpg"
                                     alt="3M VHB Adhesive"> -->
                                <div>
                                    <strong>3M VHB Tape</strong>
                                    <span>(Drill-free)</span>
                                </div>
                            </div>

                            <div class="ti-install-item">
                                <!-- <img src="images/standard-vhb.jpg"
                                     alt="Standard VHB Adhesive"> -->
                                <div>
                                    <strong>Standard VHB Tape</strong>
                                    <span>(Alternative)</span>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- =========================
         PRODUCT 03
    ========================== -->
    <div class="ti-product-block">

        <div class="ti-product-heading">

            <div class="ti-product-number">03</div>

            <div>
                <h2>TACTILE PLATES</h2>
                <h3>Warning &amp; Directional Applications</h3>

                <!-- <h4>Integrated Stainless Steel Tactile Plate Solutions</h4> -->

                <p>
                   Our integrated stainless steel tactile plates offer a coordinated solution for warning and directional guidance, combining tactile elements with a defined metal base plate for a clean, uniform installation.
Designed in a 300 × 300 mm format, these plates can incorporate warning studs or directional strips to create clearly defined tactile zones. Available in SS304 and SS316, they can be configured with different base thicknesses, raised profiles, patterns and fixing options to meet project-specific requirements.
The integrated plate format supports consistent tactile alignment and can simplify installation compared with individually positioned tactile components.
                </p>
                <h4>Key Benefits : </h4>
                <p>Integrated Plate Configuration , Consistent Tactile Layout , Strong Stainless Steel Construction , Multiple Thickness and Profile Options , Mechanical or Suitable Adhesive Fixing</p>

            </div>

        </div>


        <div class="ti-product-layout">

            <!-- <div class="ti-product-left">

                <div class="ti-product-images ti-plate-images">

                    <div class="ti-image-card ti-large-image">
                        <img src="assets/images/tactile/solid-ss-tactile-plate1.jpg"
                             alt="Tactile Plate Top View">
                        <span>Top View (300 × 300 mm)</span>
                    </div>

                    <div class="ti-image-card" >
                        <img src="assets/images/tactile/tactile-plate-stem.jpg"
                             alt="Tactile Plate Screw Fixing" style="max-height:140px">
                        <span>Warning Studs Tactile Plate (Front View / Back View)</span>
                    </div>

                    <div class="ti-image-card">
                        <img src="assets/images/tactile/tactile-plate-vhb.jpg"
                             alt="Tactile Plate VHB Adhesive" style="max-height:139px">
                        <span>Direction Strips Tactile Plate (Front View / Back View)</span>
                    </div>

                </div>

            </div> -->
            
<div class="ti-product-left ti-tactile-gallery">

    <div class="ti-tactile-gallery-layout">

        <!-- Left Section: Tactile Plate Images -->
        <div class="ti-tactile-gallery-products">

            <!-- Warning Tactile Plate -->
            <div class="ti-tactile-gallery-card">
                <h4>Warning Tactile Plate</h4>

                <div class="ti-tactile-gallery-image">
                    <img src="assets/images/tactile/solid-ss-tactile-plate1.jpg"
                         alt="Warning Tactile Plate Top View">
                </div>

                <span class="ti-tactile-gallery-caption">Front View</span>

                <div class="ti-tactile-gallery-image ti-tactile-gallery-back">
                    <img src="assets/images/tactile/tactile-plate-back.jpg"
                         alt="Warning Tactile Plate Back View">
                </div>

                <span class="ti-tactile-gallery-caption">Back View</span>
            </div>

            <!-- Directional Tactile Plate -->
            <div class="ti-tactile-gallery-card">
                <h4>Directional Tactile Plate</h4>

                <div class="ti-tactile-gallery-image">
                    <img src="assets/images/tactile/tactile-plate-vhb1.jpg"
                         alt="Directional Tactile Plate Front View">
                </div>

                <span class="ti-tactile-gallery-caption">Front View</span>

                <div class="ti-tactile-gallery-image ti-tactile-gallery-back">
                    <img src="assets/images/tactile/tactile-plate-back1.jpg"
                         alt="Directional Tactile Plate Back View">
                </div>

                <span class="ti-tactile-gallery-caption">Back View</span>
            </div>

        </div>

        <!-- Right Section: Installation Image -->
        <div class="ti-tactile-gallery-installation">
            <img src="assets/images/tactile/tactile-plate-installation-right1.jpg"
                 alt="Tactile Plates Installed on a Public Walkway">
        </div>

    </div>

</div>



            <div class="ti-product-right">

                <div class="ti-feature-row">

                    <div class="ti-feature-box">
                        <div class="ti-feature-icon">◉</div>
                        <strong>Durable</strong>
                        <span>&amp; Long Lasting</span>
                    </div>

                    <div class="ti-feature-box">
                        <div class="ti-feature-icon">◌</div>
                        <strong>Multiple</strong>
                        <span>Pattern Options</span>
                    </div>

                    <div class="ti-feature-box">
                        <div class="ti-feature-icon">◇</div>
                        <strong>Premium</strong>
                        <span>Finish</span>
                    </div>

                    <div class="ti-feature-box">
                        <div class="ti-feature-icon">⚒</div>
                        <strong>Customisation</strong>
                        <span>Available</span>
                    </div>

                </div>


                <div class="ti-info-grid">

                    <div class="ti-info-card">

                        <div class="ti-info-title">
                            TECHNICAL SPECIFICATIONS
                        </div>

                        <div class="ti-spec-list">

                            <div>
                                <span>Product Type</span>
                                <strong>Warning &amp; Directional Tactile Plate</strong>
                            </div>

                            <div>
                                <span>Standard Size</span>
                                <strong>300 × 300 mm</strong>
                            </div>

                            <div>
                                <span>Base Plate Thickness</span>
                                <strong>.8mm / 1mm / 1.5mm / 2mm</strong>
                            </div>

                            <div>
                                <span>Raised Profile</span>
                                <strong>4 mm/ 4.5 mm / 5 mm</strong>
                            </div>

                            <div>
                                <span>Pattern</span>
                                <strong>Lining Pattern</strong>
                            </div>

                            <div>
                                <span>Custom Patterns</span>
                                <strong>Linear / Diamond</strong>
                            </div>

                            <div>
                                <span>Material Options</span>
                                <strong>SS304 / SS316</strong>
                            </div>

                            <div>
                                <span>Manufacturing</span>
                                <strong>Precision Welding &amp; Assembly</strong>
                            </div>

                            <div>
                                <span>Finishing</span>
                                <strong>Screw / 3M VHB / VHB</strong>
                            </div>

                        </div>

                    </div>


                    <div class="ti-info-card">

                        <div class="ti-info-title">
                            INSTALLATION OPTIONS
                        </div>

                        <div class="ti-install-list">

                            <div class="ti-install-item">
                                <!-- <img src="images/stem-fixing.jpg"
                                     alt="Stem Fixing"> -->
                                <div>
                                    <strong>Screw Fixing</strong>
                                    <span>(Mechanical)</span>
                                </div>
                            </div>

                            <div class="ti-install-item">
                                <!-- <img src="images/3m-vhb.jpg"
                                     alt="3M VHB Adhesive"> -->
                                <div>
                                    <strong>3M VHB Tape</strong>
                                    <span>(Drill-free)</span>
                                </div>
                            </div>

                            <div class="ti-install-item">
                                <!-- <img src="images/standard-vhb.jpg"
                                     alt="Standard VHB Adhesive"> -->
                                <div>
                                    <strong>Standard VHB Tape</strong>
                                    <span>(Alternative)</span>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<style>
    
/* Tactile Plate Gallery - Main Layout */
.ti-tactile-gallery {
    width: 100%;
    max-width: 100%;
    margin: 0 auto;
}

.ti-tactile-gallery .ti-tactile-gallery-layout {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    gap: 14px;
    width: 100%;
    align-items: stretch;
}

/* Left Side - Two Product Columns */
.ti-tactile-gallery .ti-tactile-gallery-products {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    min-width: 0;
}

/* Individual Product Card */
.ti-tactile-gallery .ti-tactile-gallery-card {
    display: flex;
    flex-direction: column;
    min-width: 0;
    overflow: hidden;
}

/* Product Headings */
.ti-tactile-gallery .ti-tactile-gallery-card h4 {
    margin: 0 0 6px;
    padding: 0;
    font-size: 14px;
    line-height: 1.4;
    font-weight: 600;
    color: #333;
}

/* Product Images */
.ti-tactile-gallery .ti-tactile-gallery-image {
    width: 100%;
    height: 205px;
    overflow: hidden;
    background: #f3f3f3;
    border: 1px solid #dedede;
    box-sizing: border-box;
}

.ti-tactile-gallery .ti-tactile-gallery-image img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
}

/* Back View Images */
.ti-tactile-gallery .ti-tactile-gallery-back {
    height: 205px;
    margin-top: 8px;
}

/* Front / Back Captions */
.ti-tactile-gallery .ti-tactile-gallery-caption {
   min-height: 30px;
    display: flex;
    align-items: center;
    padding: 6px 9px;
    color: #031B31;
    background: #ffffff;
    font-size: 11px;
    font-weight: 700;
    border: 1px solid #d7e0e7;
    border-top: none;
}

/* Right Side - Installation Photograph */
.ti-tactile-gallery .ti-tactile-gallery-installation {
    width: 100%;
    min-width: 0;
    height: 100%;
    min-height: 430px;
    overflow: hidden;
    background: #f3f3f3;
    border: 1px solid #dedede;
    box-sizing: border-box;
}

.ti-tactile-gallery .ti-tactile-gallery-installation img {
    display: block;
    width: 100%;
    height: 100%;
    min-height: 430px;
    object-fit: cover;
    object-position: center;
}

/* Tablet Responsive */
@media (max-width: 991px) {
    .ti-tactile-gallery .ti-tactile-gallery-layout {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .ti-tactile-gallery .ti-tactile-gallery-installation {
        height: 400px;
        min-height: 0;
    }

    .ti-tactile-gallery .ti-tactile-gallery-installation img {
        height: 100%;
        min-height: 0;
    }
}

/* Mobile Responsive */
@media (max-width: 575px) {
    .ti-tactile-gallery .ti-tactile-gallery-products {
        gap: 8px;
    }

    .ti-tactile-gallery .ti-tactile-gallery-card h4 {
        font-size: 12px;
    }

    .ti-tactile-gallery .ti-tactile-gallery-image,
    .ti-tactile-gallery .ti-tactile-gallery-back {
        height: 145px;
    }

    .ti-tactile-gallery .ti-tactile-gallery-caption {
        font-size: 11px;
    }

    .ti-tactile-gallery .ti-tactile-gallery-installation {
        height: 300px;
    }
}


/* ==========================================
   TACTILE PRODUCTS - MAIN WRAPPER
========================================== */

.ti-tactile-products {
    width: 100%;
    max-width: 1450px;
    margin: 0 auto;
    padding: 30px 25px;
    background: #ffffff;
    font-family: Arial, Helvetica, sans-serif;
    color: #031B31;
    box-sizing: border-box;
}

.ti-tactile-products *,
.ti-tactile-products *::before,
.ti-tactile-products *::after {
    box-sizing: border-box;
}


/* ==========================================
   PRODUCT BLOCK
========================================== */

.ti-product-block {
    width: 100%;
    padding: 0 0 32px;
    margin-bottom: 32px;
    border-bottom: 2px solid #031B31;
}

.ti-product-block:last-child {
    margin-bottom: 0;
}


/* ==========================================
   PRODUCT HEADING
========================================== */

.ti-product-heading {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    margin-bottom: 22px;
}

.ti-product-number {
    position: relative;
    flex: 0 0 80px;
    width: 58px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #FFBF00;
    color: #031B31;
    font-size: 30px;
    font-weight: 900;
    line-height: 1;
    clip-path: polygon(
        0 0,
        100% 0,
        84% 100%,
        0 100%
    );
}

.ti-product-heading h2 {
    margin: 0;
    color: #031B31;
    font-size: clamp(22px, 2vw, 31px);
    font-weight: 900;
    line-height: 1.1;
    letter-spacing: .3px;
}

.ti-product-heading h3 {
    margin: 4px 0 7px;
    color: #FFBF00;
    font-size: clamp(14px, 1.3vw, 18px);
    font-weight: 800;
}

.ti-product-heading h4 {
    margin: 8px 0 5px;
    color: #031B31;
    font-size: 17px;
    font-weight: 800;
}

.ti-product-heading p {
    /* max-width: 850px; */
    margin: 0;
    color: #405365;
    font-size: 13px;
    line-height: 1.55;
}


/* ==========================================
   MAIN PRODUCT LAYOUT
========================================== */

.ti-product-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.25fr) minmax(480px, 1fr);
    gap: 22px;
    align-items: stretch;
}


/* ==========================================
   PRODUCT IMAGES
========================================== */

.ti-product-images {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}

.ti-strip-images {
    grid-template-columns: repeat(3, minmax(0, 1fr));
}

.ti-plate-images {
    grid-template-columns: 1.45fr 1fr;
}

.ti-plate-images .ti-large-image {
    grid-row: span 2;
}

.ti-image-card {
    min-width: 0;
    overflow: hidden;
    border: 1px solid #d7e0e7;
    background: #f7f9fa;
    height: fit-content;
}
.ti-image-card1 {
    min-width: 0;
    overflow: hidden;
    border: 1px solid #d7e0e7;
    background: #f7f9fa;
}

.ti-image-card img {
    width: 100%;
    /* height: 135px; */
    height:321px;
    display: block;
    /* object-fit: cover; */
    background: #eef2f4;
}

.ti-image-card1 img {
    width: 100%;
    height: 235px;
    display: block;
    /* object-fit: cover; */
    background: #eef2f4;
}

.ti-image-card1 span {
    min-height: 30px;
    display: flex;
    align-items: center;
    padding: 6px 9px;
    color: #031B31;
    background: #ffffff;
    font-size: 11px;
    font-weight: 700;
}

.ti-image-card span {
    min-height: 30px;
    display: flex;
    align-items: center;
    padding: 6px 9px;
    color: #031B31;
    background: #ffffff;
    font-size: 11px;
    font-weight: 700;
}


/* ==========================================
   FEATURE BOXES
========================================== */

.ti-feature-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 7px;
    margin-bottom: 10px;
}

.ti-feature-box {
    min-height: 76px;
    padding: 8px 5px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    background: #f1f6f9;
    border: 1px solid #d9e4eb;
}

.ti-feature-icon {
    width: 35px;
    height: 35px;
    margin-bottom: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1.5px solid #031B31;
    border-radius: 50%;
    color: #031B31;
    font-size: 27px;
}

.ti-feature-box strong {
    display: block;
    color: #031B31;
    font-size: 10px;
    line-height: 1.2;
}

.ti-feature-box span {
    display: block;
    margin-top: 2px;
    color: #5b6d7b;
    font-size: 8px;
    line-height: 1.2;
}


/* ==========================================
   INFORMATION GRID
========================================== */

.ti-info-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.5fr) minmax(190px, .8fr);
    gap: 10px;
}

.ti-info-card {
    overflow: hidden;
    border: 1px solid #d3dfe7;
    background: #ffffff;
    /* height:fit-content; */
}

.ti-info-title {
    padding: 7px 10px;
    background: #031B31;
    color: #ffffff;
    font-size: 11px;
    font-weight: 900;
    letter-spacing: .3px;
}


/* ==========================================
   TECHNICAL SPECIFICATIONS
========================================== */

.ti-spec-list {
    padding: 5px 9px;
}

.ti-spec-list > div {
    display: grid;
    grid-template-columns: 43% 57%;
    gap: 5px;
    padding: 4px 0;
    border-bottom: 1px solid #edf1f3;
    font-size: 12px;
    line-height: 1.3;
}

.ti-spec-list > div:last-child {
    border-bottom: 0;
}

.ti-spec-list span {
    color: #63727e;
}

.ti-spec-list strong {
    color: #031B31;
    font-weight: 700;
}


/* ==========================================
   INSTALLATION OPTIONS
========================================== */

.ti-install-list {
    padding: 6px;
}

.ti-install-item {
    display: flex;
    align-items: center;
    gap: 8px;
    min-height: 69px;
    padding: 5px;
    margin-bottom: 5px;
    background: #f7f9fa;
    border: 1px solid #e0e7eb;
}

.ti-install-item:last-child {
    margin-bottom: 0;
}

.ti-install-item img {
    width: 54px;
    height: 42px;
    flex: 0 0 54px;
    object-fit: cover;
    border-radius: 3px;
    background: #e9eef1;
}

.ti-install-item strong {
    display: block;
    color: #031B31;
    font-size: 15px;
    line-height: 1.25;
}

.ti-install-item span {
    display: block;
    margin-top: 2px;
    color: #6a7882;
    font-size: 13px;
}


/* ==========================================
   HOVER EFFECT
========================================== */

.ti-image-card,
.ti-install-item {
    transition: transform .25s ease,
                box-shadow .25s ease,
                border-color .25s ease;
}

.ti-image-card:hover {
    transform: translateY(-3px);
    border-color: #FFBF00;
    box-shadow: 0 7px 18px rgba(3, 27, 49, .10);
}

.ti-install-item:hover {
    border-color: #FFBF00;
}


/* ==========================================
   TABLET
========================================== */

@media (max-width: 1100px) {

    .ti-product-layout {
        grid-template-columns: 1fr;
    }

    .ti-product-right {
        width: 100%;
    }

    .ti-product-images {
        grid-template-columns: repeat(2, 1fr);
    }

    .ti-strip-images {
        grid-template-columns: repeat(3, 1fr);
    }

}


/* ==========================================
   TABLET / SMALL LAPTOP
========================================== */

@media (max-width: 768px) {

    .ti-tactile-products {
        padding: 30px 16px;
    }

    .ti-product-block {
        padding-bottom: 25px;
        margin-bottom: 25px;
    }

    .ti-product-heading {
        gap: 12px;
    }

    .ti-product-number {
        flex: 0 0 50px;
        width: 50px;
        height: 37px;
        font-size: 18px;
    }

    .ti-product-heading h2 {
        font-size: 23px;
    }

    .ti-product-heading h3 {
        font-size: 14px;
    }

    .ti-feature-row {
        grid-template-columns: repeat(2, 1fr);
    }

    .ti-feature-box {
        min-height: 70px;
    }

    .ti-info-grid {
        grid-template-columns: 1fr;
    }

    /* .ti-image-card img {
        height: 150px;
    } */

        .ti-image-card1 img{
        height: 300px
    }
}


/* ==========================================
   MOBILE
========================================== */

@media (max-width: 550px) {

    .ti-tactile-products {
        padding: 25px 12px;
    }

    .ti-product-heading {
        align-items: flex-start;
    }

    .ti-product-number {
        flex: 0 0 44px;
        width: 44px;
        height: 33px;
        font-size: 16px;
    }

    .ti-product-heading h2 {
        font-size: 20px;
    }

    .ti-product-heading h3 {
        font-size: 12px;
    }

    .ti-product-heading p {
        font-size: 11px;
    }

    .ti-product-heading h4 {
        font-size: 14px;
    }

    .ti-product-images,
    .ti-strip-images,
    .ti-plate-images {
        grid-template-columns: 1fr;
    }

    .ti-plate-images .ti-large-image {
        grid-row: auto;
    }

    /* .ti-image-card img {
        height: 190px;
    } */

    .ti-feature-row {
        grid-template-columns: repeat(2, 1fr);
    }

    .ti-info-grid {
        grid-template-columns: 1fr;
    }

    .ti-spec-list > div {
        grid-template-columns: 40% 60%;
        font-size: 8.5px;
    }

}


/* ==========================================
   VERY SMALL MOBILE
========================================== */

@media (max-width: 380px) {

    .ti-product-heading {
        gap: 8px;
    }

    .ti-product-number {
        flex: 0 0 38px;
        width: 38px;
        height: 30px;
        font-size: 14px;
    }

    .ti-product-heading h2 {
        font-size: 17px;
    }

    .ti-feature-box {
        min-height: 65px;
    }

    .ti-feature-icon {
        width: 22px;
        height: 22px;
    }

}

</style>


<!-- =========================================================
     INDUSTRIES / WHY TGSI
========================================================= -->

<section class="info-section">

    <div class="info-layout">


        <!-- INDUSTRIES -->

        <div class="industries-box">


            <h2 class="info-title">
                Industries We Serve
            </h2>


            <div class="industry-grid">


                <div class="industry">

                    <i class="fa-solid fa-train-subway"></i>

                    <span>
                        Railway Stations
                    </span>

                </div>


                <div class="industry">

                    <i class="fa-solid fa-hospital"></i>

                    <span>
                        Hospitals
                    </span>

                </div>


                <div class="industry">

                    <i class="fa-solid fa-school"></i>

                    <span>
                        Schools &amp; Colleges
                    </span>

                </div>


                <div class="industry">

                    <i class="fa-solid fa-plane"></i>

                    <span>
                        Airports
                    </span>

                </div>


                <div class="industry">

                    <i class="fa-solid fa-building"></i>

                    <span>
                        IT Parks
                    </span>

                </div>


                <div class="industry">

                    <i class="fa-solid fa-landmark"></i>

                    <span>
                        Government &amp;<br>
                        Public Projects
                    </span>

                </div>


                <div class="industry">

                    <i class="fa-solid fa-city"></i>

                    <span>
                        Smart Cities
                    </span>

                </div>


                <div class="industry">

                    <i class="fa-solid fa-building-columns"></i>

                    <span>
                        Commercial Spaces
                    </span>

                </div>


            </div>


            <a href="#" class="industry-button">

                View All Industries

                <i class="fa-solid fa-arrow-right"></i>

            </a>


        </div>



        <!-- WHY TGSI -->

        <div class="why-box">


            <h2 class="info-title">
                Why TGSI Tactile?
            </h2>


            <div class="why-grid">


                <div class="why-item">

                    <span class="check">
                        <i class="fa-solid fa-check"></i>
                    </span>

                    <span>
                        PAN India Supply &amp; Execution
                    </span>

                </div>


                <div class="why-item">

                    <span class="check">
                        <i class="fa-solid fa-check"></i>
                    </span>

                    <span>
                        Compliance with Accessibility Standards
                    </span>

                </div>


                <div class="why-item">

                    <span class="check">
                        <i class="fa-solid fa-check"></i>
                    </span>

                    <span>
                        Durable Materials (SS &amp; PU)
                    </span>

                </div>


                <div class="why-item">

                    <span class="check">
                        <i class="fa-solid fa-check"></i>
                    </span>

                    <span>
                        Trusted by Government &amp;
                        Private Clients
                    </span>

                </div>


                <div class="why-item">

                    <span class="check">
                        <i class="fa-solid fa-check"></i>
                    </span>

                    <span>
                        Professional Drill &amp; Fix Installation
                    </span>

                </div>


            </div>

        </div>


    </div>

</section>



<!-- =========================================================
     CTA
========================================================= -->

<section class="cta-strip">

    <div class="cta-inner">


        <div class="cta-left">


            <div class="phone-circle">

                <i class="fa-solid fa-phone"></i>

            </div>


            <div class="cta-text">

                <h2>
                    Let's Build an Accessible World Together
                </h2>

                <p>
                    Get in touch with us for product details, consultations and project support.
                </p>

            </div>


        </div>


        <a href="contact.php" class="cta-button">

            Get in Touch

            <i class="fa-solid fa-arrow-right"></i>

        </a>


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


<!-- Website Popup -->
<div id="websitePopupOverlay" class="custom-popup-overlay">
    <div class="custom-popup-box">

        <button type="button" class="custom-popup-close"
                id="closeWebsitePopup" aria-label="Close popup">
            &times;
        </button>

        <form id="customWebsitePopupForm" action="popup-mail.php"
              method="post"
              enctype="multipart/form-data">

            <div class="custom-popup-field">
                <label for="popupFullName">Full Name <span>*</span></label>
                <input type="text" id="popupFullName"
                       name="full_name"
                       placeholder="Enter Your Full Name" required>
            </div>

            <div class="custom-popup-field">
                <label for="popupEmail">Email Address <span>*</span></label>
                <input type="email" id="popupEmail"
                       name="email"
                       placeholder="Enter Your Email Address" required>
            </div>

            <div class="custom-popup-field">
                <label for="popupPhone">Phone / WhatsApp No. <span>*</span></label>
                <input type="tel" id="popupPhone"
                       name="phone"
                       placeholder="e.g +91 1234567890"
                       pattern="[+]?[0-9\s()-]{7,20}"
                       required>
            </div>

            <!-- Add your actual Google reCAPTCHA widget here -->
            <!-- <div class="custom-popup-captcha">
                <div class="g-recaptcha"
                     data-sitekey="YOUR_RECAPTCHA_SITE_KEY"></div>
            </div> -->

            <button type="submit" class="custom-popup-submit">
                VISIT WEBSITE
            </button>

        </form>
    </div>
</div>
<style>
    
/* Website Popup Overlay */
.custom-popup-overlay {
    position: fixed;
    inset: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.78);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 15px;
    z-index: 999999;
    box-sizing: border-box;
}

.custom-popup-overlay.custom-popup-active {
    display: flex;
}

/* Popup Box */
.custom-popup-box {
    width: 100%;
    max-width: 500px;
    background: #fff;
    padding: 22px 10px 8px;
    border: 3px solid #0878ff;
    border-radius: 13px;
    /* box-shadow: 0 0 12px #0878ff,
                0 0 30px rgba(0, 105, 255, 0.8); */
    position: relative;
    box-sizing: border-box;
    animation: customPopupAppear 0.35s ease-out;
}

@keyframes customPopupAppear {
    from {
        opacity: 0;
        transform: scale(0.92);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

/* Close Button */
.custom-popup-close {
    position: absolute;
    top: 7px;
    right: 10px;
    background: transparent;
    border: none;
    color: #333;
    font-size: 25px;
    line-height: 25px;
    cursor: pointer;
    z-index: 2;
}

/* Form Fields */
.custom-popup-field {
    margin-bottom: 7px;
}

.custom-popup-field label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: #263238;
    margin-bottom: 5px;
}

.custom-popup-field label span {
    color: #e53935;
}

.custom-popup-field input {
    width: 100%;
    height: 34px;
    padding: 7px 11px;
    border: 1px solid #d7dfe7;
    border-radius: 9px;
    box-sizing: border-box;
    font-size: 12px;
    outline: none;
    background: #fff;
}

.custom-popup-field input:focus {
    border-color: #0878ff;
    box-shadow: 0 0 3px rgba(8, 120, 255, 0.3);
}

.custom-popup-field input::placeholder {
    color: #91a0b0;
}

/* CAPTCHA Area */
.custom-popup-captcha {
    margin: 8px 0 10px;
    min-height: 70px;
    overflow-x: auto;
}

/* Submit Button */
.custom-popup-submit {
    width: 100%;
    min-height: 35px;
    border: none;
    border-radius: 30px;
    background: #f7bc26;
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.3s ease;
}

.custom-popup-submit:hover {
    background: #063f89;
}

/* Mobile Responsive */
@media (max-width: 480px) {
    .custom-popup-box {
        max-width: 100%;
        padding: 23px 9px 9px;
    }

    .custom-popup-field input {
        height: 38px;
        font-size: 13px;
    }

    .custom-popup-field label {
        font-size: 12px;
    }

    .custom-popup-captcha {
        max-width: 100%;
    }
}

</style>
<script>
    
document.addEventListener("DOMContentLoaded", function () {
    const popupOverlay = document.getElementById("websitePopupOverlay");
    const closePopup = document.getElementById("closeWebsitePopup");
    const popupForm = document.getElementById("customWebsitePopupForm");

    // Show popup 5 seconds after the page loads
    const popupTimer = setTimeout(function () {
        popupOverlay.classList.add("custom-popup-active");
        document.body.style.overflow = "hidden";
    }, 5000);

    // Close popup
    function hideWebsitePopup() {
        popupOverlay.classList.remove("custom-popup-active");
        document.body.style.overflow = "";
    }

    closePopup.addEventListener("click", function () {
        clearTimeout(popupTimer);
        hideWebsitePopup();
    });

    // Close when clicking outside the popup
    popupOverlay.addEventListener("click", function (event) {
        if (event.target === popupOverlay) {
            hideWebsitePopup();
        }
    });

    // Example form submission
    if (popupForm) {
        popupForm.action = "popup-mail.php";
        popupForm.method = "POST";
    }
});

</script>

<!-- <script src="https://www.google.com/recaptcha/api.js" async defer></script> -->

</body>
</html>