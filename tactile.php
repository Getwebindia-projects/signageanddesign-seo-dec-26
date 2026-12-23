<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TGSI Tactile</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


<style>

/* ================= RESET ================= */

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


/* ================= HEADER ================= */

/* .header{
    width:100%;
    height:63px;
    background:#031a30;
    display:flex;
    align-items:center;
    padding:0 27px;
    color:#fff;
} */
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
/* .brand{
    display:flex;
    align-items:center;
    gap:10px;
    width:285px;
    min-width:285px;
    flex-shrink:0;
}

.brand-icon{
    width:35px;
    height:35px;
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
    width:17px;
    height:17px;
    border:2px solid #031a30;
    transform:rotate(45deg);
    top:8px;
    left:8px;
}

.brand-name{
    font-size:20px;
    line-height:20px;
    font-weight:800;
}

.brand-sub{
    font-size:9px;
    line-height:11px;
    margin-top:2px;
} */


/* ================= NAV ================= */

/* .nav{
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:25px;
    flex:1;
    min-width:0;
}

.nav a{
    color:#fff;
    font-size:13px;
    font-weight:500;
    white-space:nowrap;
    height:63px;
    display:flex;
    align-items:center;
    position:relative;
}

.nav a.active:after{
    content:"";
    position:absolute;
    bottom:14px;
    left:0;
    width:31px;
    height:2px;
    background:#ffbf00;
}

.nav .quote{
    height:auto;
    padding:10px 15px;
    border-radius:6px;
    background:#ffbf00;
    color:#07182d;
    font-weight:700;
} */


/* ================= HERO ================= */

.hero{
    width:100%;
    /* height:389px; */
    position:relative;
    overflow:hidden;
    /* border-bottom:3px solid #ffbf00; */
    background:#041b30;
}

.hero-bg{
    position:absolute;
    inset:0;

    background-image:
    linear-gradient(
        90deg,
        /* #041b30 0%, */
        rgba(4,27,48,.99) 30%,
        rgba(4,27,48,.82) 45%,
        rgba(4,27,48,.25) 72%,
        rgba(4,27,48,0) 100%
    ),
    url("assets/images/tactile/bg111.png");

    background-size:cover;
    background-position:center;
}

.hero-content{
    position:relative;
    z-index:2;

    width:100%;
    max-width:1200px;
    height:100%;

    margin:auto;

    padding:31px 10px;
}

.hero-title{
    color:#fff;
    font-size:44px;
    line-height:1.08;
    font-weight:800;
    letter-spacing:-.7px;
}

.hero-title .yellow{
    color:#ffbf00;
}

.hero-text{
    color:#fff;
    font-size:12px;
    line-height:1.7;
    width:510px;
    max-width:100%;
    margin-top:17px;
}

.hero-features{
    display:flex;
    margin-top:27px;
    width:520px;
    max-width:100%;
}

.hero-feature{
    width:130px;
    min-width:0;
    text-align:center;
    position:relative;
    color:#fff;
}

.hero-feature:not(:last-child):after{
    content:"";
    position:absolute;
    top:0;
    right:0;
    height:64px;
    width:1px;
    background:rgba(255,255,255,.08);
}

.hero-feature i{
    display:block;
    color:#ffbf00;
    font-size:29px;
    height:39px;
}

.hero-feature span{
    display:block;
    font-size:12px;
    line-height:1.45;
    margin-top:7px;
}


/* ================= INTRO ================= */

.intro{
    width:100%;
    max-width:1200px;
    margin:auto;
    padding:35px 0px 27px;
}

.intro-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:30px;
}

.intro-content{
    flex:1;
    min-width:0;
}

.intro h2{
    font-size:25px;
    line-height:1.3;
    font-weight:800;
    margin-bottom:13px;
}

.intro p{
    font-size:13px;
    line-height:1.7;
    max-width:670px;
}

.product-studs{
    width:330px;
    min-width:330px;
    height:100px;

    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
}

.stud{
    width:87px;
    height:54px;
    border-radius:50%;

    background:
    radial-gradient(
        ellipse at 45% 28%,
        #fafafa 0%,
        #e1e1e1 18%,
        #a9a9a9 48%,
        #747474 64%,
        #d9d9d9 70%,
        #929292 100%
    );

    box-shadow:0 9px 11px rgba(0,0,0,.18);

    transform:perspective(130px) rotateX(18deg);
}

.stud:nth-child(3){
    transform:rotate(42deg) scale(.9);
}


/* ================= INFORMATION ================= */

.info{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    margin-top:24px;
}

.info-box{
    min-width:0;
    padding:0 24px;
    border-right:1px solid #ddd;
}

.info-box:first-child{
    padding-left:0;
}

.info-box:last-child{
    border-right:0;
}

.info-box h3{
    font-size:19px;
    font-weight:800;
    margin-bottom:17px;
    position:relative;
    padding-bottom:8px;
}

.info-box h3:after{
    content:"";
    position:absolute;
    left:0;
    bottom:0;
    width:26px;
    height:2px;
    background:#ffbf00;
}

.info-box ul{
    list-style:none;
}

.info-box li{
    display:flex;
    align-items:center;
    font-size:13px;
    margin-bottom:9px;
    line-height:1.4;
}

.info-box li:before{
    content:"✓";

    width:14px;
    height:14px;

    background:#ffbf00;
    color:#fff;

    border-radius:50%;

    font-size:8px;
    font-weight:800;

    display:flex;
    justify-content:center;
    align-items:center;

    margin-right:9px;

    flex-shrink:0;
}


/* ================= WHY ================= */

.why{
    width:100%;
    background:#031b31;
    color:#fff;
    padding:26px 40px 28px;
}

.why-inner{
    max-width:1200px;
    margin:auto;
}

.why h2{
    text-align:center;
    font-size:27px;
    font-weight:800;

    padding-bottom:9px;
    margin-bottom:26px;

    position:relative;
}

.why h2:after{
    content:"";

    position:absolute;

    width:48px;
    height:2px;

    background:#ffbf00;

    left:50%;
    bottom:0;

    transform:translateX(-50%);
}

.why-grid{
    display:grid;
    grid-template-columns:repeat(5,minmax(0,1fr));
}

.why-item{
    min-width:0;
    text-align:center;
    padding:0 15px;
}

.why-item i{
    color:#ffbf00;
    font-size:30px;
    margin-bottom:12px;
}

.why-item p{
    font-size:13px;
    line-height:1.45;
}


/* ================= CONTACT ================= */

.cta{
    width:100%;
    display:grid;
    grid-template-columns:minmax(0,40%) minmax(0,60%);
    height:266px;
}

.cta-left{
    min-width:0;
    padding:33px 40px;
    background:#fff;
}

.cta-left h2{
    font-size:29px;
    line-height:1.1;
    font-weight:800;
    margin-bottom:14px;
}

.cta-left p{
    font-size:14px;
    line-height:1.65;
    max-width:350px;
    margin-bottom:20px;
}

.contact-row{
    display:flex;
    gap:24px;
    margin-bottom:20px;
    flex-wrap:wrap;
}

.contact-item{
    display:flex;
    align-items:center;
    gap:8px;
    font-size:13px;
    font-weight:700;
    white-space:nowrap;
}

.contact-item i{
    font-size:14px;
}

.cta-btn{
    display:inline-flex;
    align-items:center;
    gap:25px;

    background:#ffbf00;
    color:#07182d;

    padding:10px 13px;

    border-radius:5px;

    font-size:13px;
    font-weight:800;
}

.cta-right{
    min-width:0;

    background-image:
    /* url("assets/images/tactile/23.jpg"); */
    url("assets/images/tactile/bg3.png");

    background-size:cover;
    background-position:center;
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

    padding:28px 40px 0px;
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


/* =====================================================
   TABLET / SMALL DESKTOP
   IMPORTANT FIX
===================================================== */

@media(max-width:1200px){

    .header{
        height:auto;
        min-height:63px;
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

        margin-top:8px;
        padding-bottom:5px;

        scrollbar-width:none;
    }

    .nav::-webkit-scrollbar{
        display:none;
    }

    .nav a{
        height:35px;
        flex-shrink:0;
    }

    .nav a.active:after{
        bottom:0;
    }


    .hero{
        height:auto;
        min-height:500px;
    }

    .hero-content{
        padding:35px 30px;
    }

    .hero-title{
        font-size:40px;
    }


    .intro{
        padding:30px;
    }

    .intro-top{
        gap:20px;
    }

    .product-studs{
        width:280px;
        min-width:280px;
    }


    .info{
        grid-template-columns:repeat(3,minmax(0,1fr));
    }

    .info-box{
        padding:0 18px;
    }


    .why{
        padding:28px 30px;
    }


    .cta-left{
        padding:32px 30px;
    }

    .cta-left h2{
        font-size:26px;
    }

    .contact-row{
        gap:14px;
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


/* ================= MOBILE ================= */

@media(max-width:900px){

    .hero-content{
        padding:35px 25px;
    }

    .hero-title{
        font-size:37px;
    }

    .hero-text{
        width:100%;
        max-width:500px;
        font-size:14px;
    }

    .hero-features{
        width:100%;
        max-width:500px;
        flex-wrap:wrap;
        gap:18px 0;
    }

    .hero-feature{
        width:25%;
        min-width:90px;
    }


    .intro{
        padding:30px 25px;
    }

    .intro-top{
        flex-direction:column;
        align-items:flex-start;
    }

    .intro-content{
        width:100%;
    }

    .product-studs{
        width:100%;
        min-width:0;
        margin-top:15px;
    }


    .info{
        grid-template-columns:1fr;
        gap:25px;
    }

    .info-box{
        border-right:0;
        border-bottom:1px solid #ddd;
        padding:0 0 20px;
    }

    .info-box:last-child{
        border-bottom:0;
    }


    .why{
        padding:28px 25px;
    }

    .why-grid{
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:25px;
    }


    .cta{
        grid-template-columns:1fr;
        height:auto;
    }

    .cta-left{
        padding:32px 25px;
    }

    .cta-right{
        height:260px;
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


/* ================= SMALL MOBILE ================= */

@media(max-width:550px){

    .header{
        padding:10px 15px;
    }

    .brand-name{
        font-size:18px;
    }

    .brand-sub{
        font-size:8px;
    }

    .nav{
        gap:18px;
    }

    .nav a{
        font-size:12px;
    }


    .hero{
        min-height:475px;
    }

    .hero-content{
        padding:30px 20px;
    }

    .hero-title{
        font-size:32px;
    }

    .hero-text{
        font-size:13px;
    }

    .hero-feature{
        width:50%;
    }

    .hero-feature span{
        font-size:11px;
    }


    .intro{
        padding:28px 20px;
    }

    .intro h2{
        font-size:22px;
    }

    .intro p{
        font-size:13px;
    }


    .why{
        padding:28px 20px;
    }

    .why-grid{
        grid-template-columns:1fr 1fr;
        gap:25px 10px;
    }

    .why-item{
        padding:0 5px;
    }


    .cta-left{
        padding:30px 20px;
    }

    .cta-left h2{
        font-size:25px;
    }

    .cta-left p{
        font-size:13px;
    }

    .contact-row{
        flex-direction:column;
        gap:12px;
    }

    .cta-right{
        height:230px;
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

/* @media (min-width:1200px) {
    .hero-bg{
        left:300px;
    }
} */

</style>

</head>


<body>


<!-- ================= HEADER ================= -->

<!-- <header class="header">

    <div class="brand">

        <div class="brand-icon"></div>

        <div>

            <div class="brand-name">
                TGSI TACTILE
            </div>

            <div class="brand-sub">
                Complete Accessibility.<br>
                Signage &amp; Tactile Indicator Solutions
            </div>

        </div>

    </div>


    <nav class="nav">

        <a href="index.php" >
            Home
        </a>
        

        <a href="tactile-studies.php">
            Tactile Studies
        </a>
        <a href="tactile.php" class="active">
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

        <a href="contact.php" class="quote">
            Get a Quote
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

        

        <a href="tactile-studies.php" >
            Tactile Studies
        </a>

        <a href="tactile.php" class="active">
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



<!-- ================= HERO ================= -->

<section class="hero">

    <div class="hero-bg"></div>

    <div class="hero-content">

        <h1 class="hero-title">

            Stainless Steel<br>

            <span class="yellow">
                Tactile Studs
            </span><br>

            Manufacturer in India

        </h1>


        <p class="hero-text">

            TGSI Tactile is a leading stainless steel tactile studs manufacturer
            and supplier in India providing high-performance tactile indicator
            solutions for accessibility compliance in public and private
            infrastructure projects.

        </p>


        <div class="hero-features">


            <div class="hero-feature">

                <i class="fa-solid fa-shield-halved"></i>

                <span>
                    High Durability<br>
                    &amp; Strength
                </span>

            </div>


            <div class="hero-feature">

                <i class="fa-solid fa-braille"></i>

                <span>
                    High Corrosion<br>
                    Resistance
                </span>

            </div>


            <div class="hero-feature">

                <i class="fa-solid fa-gear"></i>

                <span>
                    Precision<br>
                    Engineered
                </span>

            </div>


            <div class="hero-feature">

                <i class="fa-solid fa-shield"></i>

                <span>
                    Compliant with<br>
                    Standards
                </span>

            </div>


        </div>

    </div>

</section>



<!-- ================= INTRO ================= -->

<section class="intro">


    <div class="intro-top">


        <div class="intro-content">

            <h2>
                What Are Stainless Steel Tactile Studs?
            </h2>


            <p>

                Stainless steel tactile studs are raised surface indicators
                installed on walking surfaces to assist visually impaired
                individuals in detecting hazards, directional changes and safe
                pathways. These studs are widely used in railway platforms,
                metro stations, airports, hospitals, schools and commercial
                buildings.

            </p>

        </div>


        <!-- <div class="product-studs">

            <div class="stud"></div>
            <div class="stud"></div>
            <div class="stud"></div>

        </div> -->


    </div>



    <div class="info">


        <div class="info-box">

            <h3>
                Material Specifications
            </h3>

            <ul>

                <li>
                    Grade: SS304 &amp; SS316
                </li>

                <li>
                    Anti-slip textured surface finish
                </li>

                <li>
                    High corrosion resistance
                </li>

                <li>
                    Heavy load bearing capacity
                </li>

                <li>
                    Suitable for indoor &amp; outdoor applications
                </li>

            </ul>

        </div>



        <div class="info-box">

            <h3>
                Applications of Tactile Studs
            </h3>

            <ul>

                <li>
                    Railway &amp; Metro Platforms
                </li>

                <li>
                    Hospitals &amp; Healthcare Facilities
                </li>

                <li>
                    Schools &amp; Universities
                </li>

                <li>
                    Airports &amp; Transport Terminals
                </li>

                <li>
                    IT Parks &amp; Corporate Offices
                </li>

                <li>
                    Government &amp; Smart City Projects
                </li>

            </ul>

        </div>



        <div class="info-box">

            <h3>
                Installation Process
            </h3>

            <ul>

                <li>
                    Accurate surface marking
                </li>

                <li>
                    Precision drilling
                </li>

                <li>
                    Dust cleaning &amp; surface preparation
                </li>

                <li>
                    High-strength epoxy chemical anchoring
                </li>

                <li>
                    Alignment verification &amp; final inspection
                </li>

            </ul>

        </div>


    </div>

</section>
<!-- Production Images Section -->
<section class="production-gallery-section">
    <div class="production-gallery-container">

        <div class="production-gallery-heading">
            <h2>Production Image</h2>
            <!-- <p>Our production and manufacturing work</p> -->
        </div>

        <div class="production-gallery-grid">

            <!-- Image 1 -->
            <div class="production-gallery-item">
                <img src="assets/images/tactile/production-1.jpg" alt="Production Image 1">
            </div>

            <!-- Image 2 -->
            <div class="production-gallery-item">
                <img src="assets/images/tactile/production-2.jpg" alt="Production Image 2">
            </div>

            <!-- Image 3 -->
            <div class="production-gallery-item">
                <img src="assets/images/tactile/production-3.jpg" alt="Production Image 3">
            </div>

            <!-- Image 4 -->
            <div class="production-gallery-item">
                <img src="assets/images/tactile/production-4.jpg" alt="Production Image 4">
            </div>

            <!-- Image 5 -->
            <div class="production-gallery-item">
                <img src="assets/images/tactile/production-5.jpg" alt="Production Image 5">
            </div>

            <!-- Image 6 -->
            <div class="production-gallery-item">
                <img src="assets/images/tactile/production-6.jpg" alt="Production Image 6">
            </div>

        </div>

    </div>
</section>


<style>
/* Production Gallery */
.production-gallery-section {
    width: 100%;
    padding: 25px 20px;
    /* background: #ffffff; */
    background: #f8f9fb;
    box-sizing: border-box;
}

.production-gallery-container {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
}

.production-gallery-heading {
    text-align: center;
    margin-bottom: 30px;
}

.production-gallery-heading h2 {
    margin: 0 0 10px;
    font-size: 32px;
    font-weight: 700;
    color: #222222;
}

.production-gallery-heading p {
    margin: 0;
    font-size: 16px;
    color: #666666;
}

/* Gallery Grid */
.production-gallery-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 50px;
}

/* Image Box */
.production-gallery-item {
    width: 100%;
    /* height: 280px; */
    overflow: hidden;
    background: #f5f5f5;
    border-radius: 6px;
}

/* Images */
.production-gallery-item img {
    width: 100%;
    height: 100%;
    display: block;
    /* object-fit: cover; */
    transition: transform 0.4s ease;
}

/* Hover Effect */
.production-gallery-item:hover img {
    transform: scale(1.04);
}


/* Tablet */
@media (max-width: 991px) {
    .production-gallery-section {
        padding: 30px 15px;
    }

    .production-gallery-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }

    .production-gallery-item {
        height: 260px;
    }

    .production-gallery-heading h2 {
        font-size: 28px;
    }
}


/* Mobile */
@media (max-width: 575px) {
    .production-gallery-section {
        padding: 30px 12px;
    }

    .production-gallery-heading {
        margin-bottom: 20px;
    }

    .production-gallery-heading h2 {
        font-size: 24px;
    }

    .production-gallery-heading p {
        font-size: 14px;
    }

    .production-gallery-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .production-gallery-item {
        height: auto;
        aspect-ratio: 4 / 3;
    }
}
</style>


<!-- ================= WHY CHOOSE ================= -->

<section class="why">

    <div class="why-inner">


        <h2>
            Why Choose TGSI Tactile?
        </h2>


        <div class="why-grid">


            <div class="why-item">

                <i class="fa-solid fa-person-running"></i>

                <p>
                    PAN India execution team
                </p>

            </div>


            <div class="why-item">

                <i class="fa-solid fa-shield-halved"></i>

                <p>
                    Long-lasting &amp;<br>
                    durable installations
                </p>

            </div>


            <div class="why-item">

                <i class="fa-regular fa-file-lines"></i>

                <p>
                    Compliance-focused<br>
                    accessibility solutions
                </p>

            </div>


            <div class="why-item">

                <i class="fa-solid fa-cube"></i>

                <p>
                    Division of<br>
                    Signage And Design
                </p>

            </div>


            <div class="why-item">

                <i class="fa-solid fa-users"></i>

                <p>
                    Trusted by government &amp;<br>
                    private sector clients
                </p>

            </div>


        </div>

    </div>

</section>



<!-- ================= CONTACT ================= -->

<section class="cta">


    <div class="cta-left">


        <h2>

            Get Bulk Supply &amp;<br>
            Installation Support

        </h2>


        <p>

            Contact TGSI Tactile today for stainless steel tactile studs
            supply and professional installation services across India.

        </p>


        <div class="contact-row">


            <div class="contact-item">

                <i class="fa-solid fa-phone"></i>

                +91 8750501996

            </div>


            <div class="contact-item">

                <i class="fa-regular fa-envelope"></i>

                contact@signageanddesign.com

            </div>


        </div>


        <a href="contact.php" class="cta-btn">

            Get a Quote

            <i class="fa-solid fa-arrow-right"></i>

        </a>


    </div>



    <div class="cta-right"></div>


</section>



<!-- ================= FOOTER ================= -->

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