<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Installation Services | TGSI Tactile</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">


    <style>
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
            overflow-x: hidden;
        }

        body {
            font-family: 'Inter', Arial, sans-serif;
            color: #07182d;
            background: #fff;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        img {
            display: block;
            max-width: 100%;
        }


        /* =========================================================
HEADER
========================================================= */
        .header {
            width: 100%;
            height: 64px;

            background: #031b31;

            display: flex;
            align-items: center;

            padding: 0 5.2%;

            color: #fff;

            position: relative;
            z-index: 20;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;

            width: 300px;
            min-width: 300px;

            flex-shrink: 0;
        }

        .brand-icon {
            width: 36px;
            height: 40px;

            background: #ffbf00;

            clip-path: polygon(50% 0,
                    91% 23%,
                    91% 77%,
                    50% 100%,
                    9% 77%,
                    9% 23%);

            position: relative;

            flex-shrink: 0;
        }

        .brand-icon:before {
            content: "";

            position: absolute;

            width: 18px;
            height: 18px;

            border: 2px solid #031b31;

            transform: rotate(45deg);

            top: 9px;
            left: 9px;
        }

        .brand-text strong {
            display: block;

            font-size: 20px;
            line-height: 20px;

            font-weight: 800;
            letter-spacing: -.5px;
        }

        .brand-text span {
            display: block;

            font-size: 7.5px;
            line-height: 10px;

            margin-top: 2px;

            white-space: nowrap;
        }


        .nav {
            display: flex;
            align-items: center;

            justify-content: flex-end;

            gap: 32px;

            flex: 1;

            min-width: 0;
        }

        .nav a {
            color: #fff;

            font-size: 12px;
            font-weight: 500;

            white-space: nowrap;

            height: 64px;

            display: flex;
            align-items: center;

            position: relative;
        }

        .nav a.active:after {
            content: "";

            position: absolute;

            bottom: 12px;
            left: 0;

            width: 30px;
            height: 2px;

            background: #ffbf00;
        }

        .nav .contact-btn {
            height: auto;

            padding: 10px 23px;

            border-radius: 25px;

            background: #ffbf00;

            color: #07182d;

            font-size: 11px;
            font-weight: 700;

            gap: 13px;
        }

        .nav .contact-btn i {
            font-size: 12px;
        }

        /* .header{
    width:100%;
    height:64px;

    background:#031a30;

    display:flex;
    align-items:center;

    padding:0 3.1%;

    color:#fff;

    position:relative;
    z-index:20;
}

.brand{
    display:flex;
    align-items:center;
    gap:9px;

    width:250px;
    min-width:250px;

    flex-shrink:0;
}

.brand-icon{
    width:38px;
    height:42px;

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

    left:9px;
    top:10px;
}

.brand-text strong{
    display:block;

    color:#fff;

    font-size:19px;
    line-height:20px;

    font-weight:800;

    white-space:nowrap;
}

.brand-text span{
    display:block;

    color:#fff;

    font-size:7px;
    line-height:9px;

    white-space:nowrap;
} */


        /* =========================================================
NAVIGATION
========================================================= */

        /* .nav{
    flex:1;

    display:flex;
    align-items:center;
    justify-content:flex-end;

    gap:24px;

    min-width:0;
}

.nav a{
    height:64px;

    display:flex;
    align-items:center;

    color:#fff;

    font-size:10px;
    font-weight:600;

    white-space:nowrap;

    position:relative;
}

.nav a.active:after{
    content:"";

    position:absolute;

    left:0;
    right:0;

    bottom:10px;

    height:2px;

    background:#ffbf00;
} */


        /* QUOTE BUTTON */

        /* .quote-btn{
    height:auto !important;

    padding:9px 15px;

    background:#ffbf00;

    color:#07182d !important;

    border-radius:22px;

    font-size:9px !important;
    font-weight:800 !important;

    gap:9px;
}

.quote-btn i{
    font-size:9px;
} */


        /* =========================================================
HERO
========================================================= */

        .hero {
            width: 100%;
            height: 400px;

            position: relative;

            overflow: hidden;

            background: #031a30;
        }

        .hero-bg {
            position: absolute;
            inset: 0;

            background-image:
                linear-gradient(90deg,
                    rgba(3, 26, 48, 1) 0%,
                    rgba(3, 26, 48, .98) 25%,
                    rgba(3, 26, 48, .83) 43%,
                    rgba(3, 26, 48, .42) 65%,
                    rgba(3, 26, 48, .12) 100%),
                url("assets/images/tactile/23.jpg");

            background-size: cover;

            background-position: center;
        }

        .hero-inner {
            position: relative;

            width: 100%;
            max-width: 1180px;

            height: 100%;

            margin: auto;

            padding-top: 25px;
        }

        .hero-content {
            width: 500px;

            max-width: 48%;
        }

        .hero-small-title {
            color: #ffbf00;

            font-size: 14px;
            line-height: 1.2;

            font-weight: 800;

            margin-bottom: 11px;
        }

        .hero-title {
            color: #fff;

            font-size: 45px;
            line-height: 1.08;

            font-weight: 800;

            letter-spacing: -.8px;

            margin-bottom: 13px;
        }

        .hero-title .yellow {
            color: #ffbf00;
        }

        .hero-description {
            color: #fff;

            font-size: 12px;

            line-height: 1.65;

            max-width: 470px;

            margin-bottom: 15px;
        }


        /* HERO BUTTON */

        .hero-button {
            display: inline-flex;

            align-items: center;

            gap: 11px;

            background: #ffbf00;

            color: #07182d;

            padding: 9px 16px;

            border-radius: 22px;

            font-size: 10px;

            font-weight: 800;
        }

        .hero-button i {
            font-size: 10px;
        }


        /* HERO FEATURES */

        .hero-features {
            position: absolute;

            left: 0;
            bottom: 28px;

            width: 430px;

            display: grid;

            grid-template-columns: repeat(4, 1fr);
        }

        .hero-feature {
            color: #fff;

            text-align: center;

            padding: 0 10px;

            position: relative;
        }

        .hero-feature:not(:last-child) {
            border-right: 1px solid rgba(255, 255, 255, .25);
        }

        .hero-feature i {
            color: #ffbf00;

            font-size: 29px;

            display: block;

            height: 39px;

            margin-bottom: 7px;
        }

        .hero-feature span {
            display: block;

            color: #fff;

            font-size: 9px;

            line-height: 1.4;

            font-weight: 500;
        }


        /* =========================================================
INSTALLATION PROCESS
========================================================= */

        .process {
            width: 100%;

            background: #fff;

            padding: 17px 0 18px;
        }

        .container {
            width: 100%;
            max-width: 1180px;

            margin: auto;
        }

        .section-title {
            text-align: center;

            color: #071d39;

            font-size: 23px;

            line-height: 1.2;

            font-weight: 800;

            padding-bottom: 10px;

            margin-bottom: 15px;

            position: relative;
        }

        .section-title:after {
            content: "";

            position: absolute;

            width: 39px;
            height: 3px;

            background: #ffbf00;

            left: 50%;
            bottom: 0;

            transform: translateX(-50%);
        }


        /* PROCESS GRID */

        .process-grid {
            display: grid;

            grid-template-columns: repeat(6, 1fr);

            gap: 0;
        }

        .process-item {
            text-align: center;

            position: relative;

            padding: 0 17px;
        }


        /* ARROWS BETWEEN STEPS */

        .process-item:not(:last-child):after {
            content: "";

            position: absolute;

            top: 62px;
            right: -8px;

            width: 45px;

            border-top: 2px dotted #07182d;
        }

        .process-item:not(:last-child):before {
            content: "➜";

            position: absolute;

            top: 53px;
            right: -12px;

            font-size: 17px;

            color: #07182d;

            z-index: 2;
        }


        /* NUMBER */

        .process-number {
            width: 32px;
            height: 32px;

            background: #ffbf00;

            border-radius: 50%;

            margin: 0 auto -1px;

            display: flex;

            align-items: center;
            justify-content: center;

            color: #07182d;

            font-size: 11px;

            font-weight: 800;

            position: relative;

            z-index: 3;
        }


        /* PROCESS ICON */

        .process-icon {
            width: 69px;
            height: 69px;

            margin: auto;

            border-radius: 50%;

            background: #071d39;

            color: #fff;

            display: flex;

            align-items: center;
            justify-content: center;

            border: 2px solid #fff;

            box-shadow: 0 0 0 1px #dce0e5;
        }

        .process-icon i {
            color: #fff;

            font-size: 26px;

            line-height: 1;
        }

        .process-item h3 {
            color: #07182d;

            font-size: 11px;

            line-height: 1.25;

            font-weight: 800;

            margin-top: 9px;

            min-height: 28px;
        }

        .process-item p {
            color: #27354a;

            font-size: 9px;

            line-height: 1.55;

            margin-top: 5px;
        }


        /* =========================================================
WHAT WE INSTALL
========================================================= */

        .install {
            width: 100%;

            background: #fff;

            padding: 0 0 18px;
        }

        .install .section-title {
            margin-bottom: 13px;
        }

        .install-grid {
            display: grid;

            grid-template-columns: repeat(5, 1fr);

            gap: 9px;
        }

        .install-card {
            background: #fff;

            border: 1px solid #dfe3e7;

            border-radius: 6px;

            overflow: hidden;

            box-shadow: 0 1px 4px rgba(0, 0, 0, .08);

            text-align: center;
        }

        .install-image {
            width: 100%;
            height: 226px;

            position: relative;

            overflow: hidden;
        }

        .install-image img {
            width: 100%;
            height: 100%;

            object-fit: cover;
        }

        .install-icon {
            position: absolute;

            width: 43px;
            height: 43px;

            border-radius: 50%;

            background: #071d39;

            border: 2px solid #fff;

            left: 50%;
            bottom: -20px;

            transform: translateX(-50%);

            display: flex;

            align-items: center;
            justify-content: center;

            color: #fff;
        }

        .install-icon i {
            color: #fff;

            font-size: 18px;

            line-height: 1;
        }

        .install-content {
            padding: 27px 10px 13px;
        }

        .install-content h3 {
            color: #07182d;

            font-size: 13px;

            line-height: 1.25;

            font-weight: 800;

            min-height: 32px;

            margin-bottom: 8px;
        }

        .install-content p {
            color: #263449;

            font-size: 9px;

            line-height: 1.5;

            min-height: 42px;
        }


        /* =========================================================
PROJECT TYPES / WHY
========================================================= */

        .project-section {
            width: 100%;

            padding: 0 0 18px;

            background: #fff;
        }

        .project-layout {
            display: grid;

            grid-template-columns: 1fr 1.12fr;

            gap: 10px;
        }


        /* PROJECT BOX */

        .project-box {
            background: #031b31;

            border-radius: 7px;

            color: #fff;

            padding: 14px 20px;

            min-height: 145px;
        }

        .project-title {
            color: #fff;

            font-size: 17px;

            line-height: 1.2;

            font-weight: 800;

            margin-bottom: 13px;
        }

        .project-grid {
            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 10px 20px;
        }

        .project-item {
            display: flex;

            align-items: center;

            gap: 9px;

            color: #fff;

            font-size: 9px;

            line-height: 1.3;

            padding-bottom: 8px;

            border-bottom: 1px solid rgba(255, 255, 255, .2);
        }

        .project-item i {
            color: #ffbf00;

            font-size: 15px;

            width: 18px;

            flex-shrink: 0;
        }


        /* WHY BOX */

        .why-box {
            border: 1px solid #d8dde2;

            border-radius: 7px;

            padding: 14px 18px;

            min-height: 145px;

            background: #fff;
        }

        .why-title {
            color: #07182d;

            font-size: 17px;

            line-height: 1.2;

            font-weight: 800;

            margin-bottom: 13px;
        }

        .why-grid {
            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 11px 25px;
        }

        .why-item {
            display: flex;

            align-items: flex-start;

            gap: 8px;

            color: #172335;

            font-size: 9px;

            line-height: 1.35;
        }

        .check {
            width: 16px;
            height: 16px;

            background: #ffbf00;

            border-radius: 50%;

            display: flex;

            align-items: center;
            justify-content: center;

            color: #07182d;

            flex-shrink: 0;
        }

        .check i {
            color: #07182d;

            font-size: 8px;

            line-height: 1;
        }


        /* =========================================================
CTA
========================================================= */

        .cta {
            width: 100%;

            background: #031b31;

            color: #fff;

            min-height: 105px;

            border-bottom: 1px solid rgba(255, 255, 255, .12);
        }

        .cta-inner {
            width: 100%;
            max-width: 1180px;

            margin: auto;

            min-height: 105px;

            display: grid;

            grid-template-columns: 1.25fr 1.05fr .7fr;

            align-items: center;

            gap: 20px;
        }


        /* CTA LEFT */

        .cta-left {
            display: flex;

            align-items: center;

            gap: 14px;
        }

        .cta-icon {
            width: 56px;
            height: 56px;

            border-radius: 50%;

            background: #ffbf00;

            color: #07182d;

            display: flex;

            align-items: center;
            justify-content: center;

            flex-shrink: 0;
        }

        .cta-icon i {
            color: #07182d;

            font-size: 27px;

            line-height: 1;
        }

        .cta-left h2 {
            color: #fff;

            font-size: 18px;

            line-height: 1.2;

            font-weight: 800;

            max-width: 220px;
        }

        .cta-left p {
            color: #fff;

            font-size: 9px;

            line-height: 1.4;

            margin-top: 6px;

            max-width: 280px;
        }


        /* CTA CONTACT */

        .cta-contact {
            border-left: 1px solid rgba(255, 255, 255, .2);

            padding-left: 27px;

            display: flex;

            flex-direction: column;

            gap: 10px;
        }

        .cta-contact div {
            display: flex;

            align-items: center;

            gap: 11px;

            color: #fff;

            font-size: 10px;

            font-weight: 500;
        }

        .cta-contact i {
            color: #ffbf00;

            font-size: 14px;

            width: 14px;

            line-height: 1;
        }


        /* CTA BUTTON */

        .cta-button {
            justify-self: end;

            display: flex;

            align-items: center;

            gap: 11px;

            background: #ffbf00;

            color: #07182d;

            padding: 10px 22px;

            border-radius: 8px;

            font-size: 11px;

            font-weight: 800;
        }

        .cta-button i {
            color: #07182d;

            font-size: 10px;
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

    padding:40px 30px 10px;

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

        @media(max-width:1200px) {

            .header {
                padding: 0 25px;
            }

            .brand {
                width: 225px;
                min-width: 225px;
            }

            .nav {
                gap: 15px;
            }

            .nav a {
                font-size: 9px;
            }

            .container,
            .hero-inner,
            .cta-inner,
            .footer-main {
                width: calc(100% - 50px);
            }

            .hero-content {
                max-width: 50%;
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


        @media(max-width:950px) {

            .header {
                height: auto;

                min-height: 64px;

                flex-wrap: wrap;

                padding: 10px 20px;
            }

            .brand {
                width: auto;
                min-width: 0;
            }

            .nav {
                flex: 1 1 100%;

                width: 100%;

                overflow-x: auto;

                justify-content: flex-start;

                gap: 20px;

                margin-top: 6px;

                scrollbar-width: none;
            }

            .nav::-webkit-scrollbar {
                display: none;
            }

            .nav a {
                height: 32px;

                flex-shrink: 0;

                font-size: 11px;
            }

            .nav a.active:after {
                bottom: 0;
            }


            .hero {
                height: 520px;
            }

            .hero-inner {
                padding-top: 30px;
            }

            .hero-content {
                width: 100%;
                max-width: 100%;
            }

            .hero-title {
                font-size: 38px;
            }

            .hero-features {
                width: 500px;
                max-width: 100%;
            }


            .process-grid {
                grid-template-columns: repeat(3, 1fr);

                row-gap: 25px;
            }

            .process-item:nth-child(3):after,
            .process-item:nth-child(3):before {
                display: none;
            }


            .install-grid {
                grid-template-columns: repeat(2, 1fr);
            }


            .project-layout {
                grid-template-columns: 1fr;
            }


            .cta-inner {
                grid-template-columns: 1fr 1fr;

                padding: 18px 0;
            }

            .cta-button {
                justify-self: start;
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


        @media(max-width:600px) {

            .container,
            .hero-inner,
            .cta-inner,
            .footer-main {
                width: calc(100% - 30px);
            }


            .hero {
                height: 475px;
            }

            .hero-small-title {
                font-size: 12px;
            }

            .hero-title {
                font-size: 31px;
            }

            .hero-description {
                font-size: 11px;
            }

            .hero-features {
                grid-template-columns: 1fr 1fr;

                gap: 18px 0;

                bottom: 25px;
            }

            .hero-feature:nth-child(2) {
                border-right: 0;
            }


            .process-grid {
                grid-template-columns: 1fr 1fr;

                gap: 25px 0;
            }

            .process-item:after,
            .process-item:before {
                display: none !important;
            }


            .install-grid {
                grid-template-columns: 1fr;
            }


            .project-grid {
                grid-template-columns: 1fr;
            }

            .why-grid {
                grid-template-columns: 1fr;
            }


            .cta-inner {
                grid-template-columns: 1fr;

                gap: 20px;
            }

            .cta-contact {
                border-left: 0;

                border-top: 1px solid rgba(255, 255, 255, .2);

                padding: 15px 0 0;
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

    <header class="header">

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

            <a href="pu-tactile-tiles.php">
                PU Tactile Tiles
            </a>

            <a href="installation-services.php" class="active">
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


                <!-- <div class="hero-small-title">
                PROFESSIONAL &amp; RELIABLE
            </div> -->


                <h1 class="hero-title">

                    Tactile Indicator<br>

                    <span class="yellow">
                        Installation Services
                    </span>

                </h1>


                <p class="hero-description">

                    TGSI Tactile provides end-to-end installation services for tactile
                    indicators, braille signage and accessibility solutions.
                    Our expert team ensures precision installation, long-lasting
                    performance and compliance with accessibility standards.

                </p>


                <a href="contact.php" class="hero-button">

                    Get a Quote

                    <i class="fa-solid fa-arrow-right"></i>

                </a>


            </div>



            <div class="hero-features">


                <div class="hero-feature">

                    <i class="fa-solid fa-users"></i>

                    <span>
                        Trained &amp; Experienced<br>
                        Installation Team
                    </span>

                </div>


                <div class="hero-feature">

                    <i class="fa-solid fa-crosshairs"></i>

                    <span>
                        Precision &amp; Quality<br>
                        Assured
                    </span>

                </div>


                <div class="hero-feature">

                    <i class="fa-solid fa-shield-halved"></i>

                    <span>
                        Compliant with<br>
                        Standards
                    </span>

                </div>


                <div class="hero-feature">

                    <i class="fa-regular fa-clock"></i>

                    <span>
                        On-time Project<br>
                        Delivery
                    </span>

                </div>


            </div>

        </div>

    </section>



    <!-- =========================================================
INSTALLATION PROCESS
========================================================= -->

    <section class="process">

        <div class="container">


            <h2 class="section-title">
                Our Installation Process
            </h2>


            <div class="process-grid">


                <div class="process-item">

                    <div class="process-number">
                        01
                    </div>

                    <div class="process-icon">
                        <i class="fa-regular fa-clipboard"></i>
                    </div>

                    <h3>
                        Site Assessment
                    </h3>

                    <p>
                        We assess the site conditions and project requirements.
                    </p>

                </div>



                <div class="process-item">

                    <div class="process-number">
                        02
                    </div>

                    <div class="process-icon">
                        <i class="fa-solid fa-pen-ruler"></i>
                    </div>

                    <h3>
                        Surface Marking
                    </h3>

                    <p>
                        Accurate surface marking for precise alignment.
                    </p>

                </div>



                <div class="process-item">

                    <div class="process-number">
                        03
                    </div>

                    <div class="process-icon">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                    </div>

                    <h3>
                        Precision Drilling
                    </h3>

                    <p>
                        Precision drilling for secure and perfect fit.
                    </p>

                </div>



                <div class="process-item">

                    <div class="process-number">
                        04
                    </div>

                    <div class="process-icon">
                        <i class="fa-solid fa-broom"></i>
                    </div>

                    <h3>
                        Surface Preparation
                    </h3>

                    <p>
                        Thorough cleaning and preparation for strong adhesion.
                    </p>

                </div>



                <div class="process-item">

                    <div class="process-number">
                        05
                    </div>

                    <div class="process-icon">
                        <i class="fa-solid fa-hand-sparkles"></i>
                    </div>

                    <h3>
                        Fixing &amp; Installation
                    </h3>

                    <p>
                        Expert installation using high-quality materials.
                    </p>

                </div>



                <div class="process-item">

                    <div class="process-number">
                        06
                    </div>

                    <div class="process-icon">
                        <i class="fa-regular fa-clipboard"></i>
                    </div>

                    <h3>
                        Inspection &amp; Handover
                    </h3>

                    <p>
                        Final quality check and handover after inspection.
                    </p>

                </div>


            </div>

        </div>

    </section>



    <!-- =========================================================
WHAT WE INSTALL
========================================================= -->

    <section class="install">

        <div class="container">


            <h2 class="section-title">
                What We Install
            </h2>


            <div class="install-grid">


                <!-- STAINLESS STEEL -->

                <div class="install-card">

                    <div class="install-image">

                        <img
                            src="assets/images/tactile/ss-strip.png"
                            alt="SS Directional & Warning Studs">

                        <!-- <div class="install-icon">
                        <i class="fa-solid fa-hard-hat"></i>
                    </div> -->

                    </div>


                    <div class="install-content">

                        <h3>
                            SS Directional Strips &<br>
                            Warning Studs
                        </h3>

                        <p>
                            High strength SS studs for
                            long-lasting performance
                            in all environments.
                        </p>

                    </div>

                </div>


                <!-- PU -->

                <div class="install-card">

                    <div class="install-image">

                        <img
                            src="assets/images/tactile/pu-tact2.png"
                            alt="PU Tactile Tiles">

                        <!-- <div class="install-icon">
                        <i class="fa-solid fa-border-all"></i>
                    </div> -->

                    </div>


                    <div class="install-content">

                        <h3>
                            PU Tactile Tiles<br>
                            (Indoor &amp; Outdoor)
                        </h3>

                        <p>
                            Durable, slip-resistant PU tiles
                            for safe and easy navigation.
                        </p>

                    </div>

                </div>



                



                <!-- DIRECTIONAL -->

                <div class="install-card">

                    <div class="install-image">

                        <img
                            src="assets/images/tactile/direction.png"
                            alt="Directional Tactile Indicators">

                        <!-- <div class="install-icon">
                        <i class="fa-solid fa-grip-lines-vertical"></i>
                    </div> -->

                    </div>


                    <div class="install-content">

                        <h3>
                            PU Tactile<br>
                            Indicators
                        </h3>

                        <p>
                            Guide paths and directional
                            indicators for consistent
                            wayfinding.
                        </p>

                    </div>

                </div>



                <!-- BRAILLE -->

                <div class="install-card">

                    <div class="install-image">

                        <img
                            src="assets/images/tactile/barille.png"
                            alt="Braille Signage">

                        <!-- <div class="install-icon">
                        <i class="fa-solid fa-braille"></i>
                    </div> -->

                    </div>


                    <div class="install-content">

                        <h3>
                            Braille Signage
                        </h3>

                        <p>
                            Accessible braille signs for
                            information and safety
                            infrastructure.
                        </p>

                    </div>

                </div>



                <!-- WAYFINDING -->

                <div class="install-card">

                    <div class="install-image">

                        <img
                            src="assets/images/tactile/airport.png"
                            alt="Accessible Wayfinding">

                        <!-- <div class="install-icon">
                        <i class="fa-solid fa-signs-post"></i>
                    </div> -->

                    </div>


                    <div class="install-content">

                        <h3>
                            Accessible Wayfinding<br>
                            &amp; Safety Signage
                        </h3>

                        <p>
                            Complete signage solutions
                            for accessibility, safety and
                            smooth navigation.
                        </p>

                    </div>

                </div>


            </div>

        </div>

    </section>



    <!-- =========================================================
PROJECT TYPES / WHY
========================================================= -->

    <section class="project-section">

        <div class="container">


            <div class="project-layout">


                <!-- PROJECT TYPES -->

                <div class="project-box">


                    <h2 class="project-title">
                        Project Types
                    </h2>


                    <div class="project-grid">


                        <div class="project-item">

                            <i class="fa-solid fa-train-subway"></i>

                            <span>
                                Railway Stations &amp; Metro
                            </span>

                        </div>


                        <div class="project-item">

                            <i class="fa-solid fa-graduation-cap"></i>

                            <span>
                                Schools, Colleges &amp; Universities
                            </span>

                        </div>


                        <div class="project-item">

                            <i class="fa-solid fa-hospital"></i>

                            <span>
                                Hospitals &amp; Healthcare Facilities
                            </span>

                        </div>


                        <div class="project-item">

                            <i class="fa-solid fa-building-columns"></i>

                            <span>
                                Government &amp; Commercial Buildings
                            </span>

                        </div>


                        <div class="project-item">

                            <i class="fa-solid fa-plane"></i>

                            <span>
                                Airports &amp; Transport Terminals
                            </span>

                        </div>


                        <div class="project-item">

                            <i class="fa-solid fa-city"></i>

                            <span>
                                Malls, IT Parks &amp; Public Spaces
                            </span>

                        </div>


                    </div>

                </div>



                <!-- WHY CHOOSE -->

                <div class="why-box">


                    <h2 class="why-title">
                        Why Choose TGSI Tactile?
                    </h2>


                    <div class="why-grid">


                        <div class="why-item">

                            <span class="check">
                                <i class="fa-solid fa-check"></i>
                            </span>

                            <span>
                                PAN India professional installation services
                            </span>

                        </div>


                        <div class="why-item">

                            <span class="check">
                                <i class="fa-solid fa-check"></i>
                            </span>

                            <span>
                                Strict quality control and safety practices
                            </span>

                        </div>


                        <div class="why-item">

                            <span class="check">
                                <i class="fa-solid fa-check"></i>
                            </span>

                            <span>
                                Skilled and trained installation professionals
                            </span>

                        </div>


                        <div class="why-item">

                            <span class="check">
                                <i class="fa-solid fa-check"></i>
                            </span>

                            <span>
                                Compliance with national &amp; international standards
                            </span>

                        </div>


                        <div class="why-item">

                            <span class="check">
                                <i class="fa-solid fa-check"></i>
                            </span>

                            <span>
                                Use of advanced tools and premium materials
                            </span>

                        </div>


                        <div class="why-item">

                            <span class="check">
                                <i class="fa-solid fa-check"></i>
                            </span>

                            <span>
                                Timely delivery with minimal project disruption
                            </span>

                        </div>


                    </div>

                </div>


            </div>

        </div>

    </section>



    <!-- =========================================================
CTA
========================================================= -->

    <!-- <section class="cta">

        <div class="cta-inner">


            <div class="cta-left">


                <div class="cta-icon">

                    <i class="fa-solid fa-headset"></i>

                </div>


                <div>

                    <h2>
                        Need Professional<br>
                        Installation Services?
                    </h2>

                    <p>
                        Get in touch with our team for a free consultation
                        and site assessment.
                    </p>

                </div>


            </div>



            <div class="cta-contact">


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

                </div>


                <div>

                    <i class="fa-solid fa-location-dot"></i>

                    <span>
                        Pan India Service
                    </span>

                </div>


            </div>



            <a href="contact.php" class="cta-button">

                Get a Quote

                <i class="fa-solid fa-arrow-right"></i>

            </a>


        </div>

    </section> -->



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