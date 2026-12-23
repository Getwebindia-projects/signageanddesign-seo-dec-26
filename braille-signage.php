<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Braille Signage | TGSI Tactile</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

html,body{
    width:100%;
    overflow-x:hidden;
}

body{
    font-family:'Inter',Arial,sans-serif;
    color:#071a32;
    background:#fff;
}

a{
    text-decoration:none;
    color:inherit;
}

img{
    max-width:100%;
    display:block;
}


/* ================= HEADER ================= */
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
    height:70px;
    background:#031b31;
    display:flex;
    align-items:center;
    padding:0 3%;
    position:relative;
    z-index:20;
}

.brand{
    width:250px;
    min-width:250px;
    display:flex;
    align-items:center;
    gap:10px;
}

.brand-logo{
    width:43px;
    height:47px;
    position:relative;
    flex-shrink:0;
}

.brand-logo:before{
    content:"";
    position:absolute;
    width:31px;
    height:31px;
    left:5px;
    top:7px;
    border:4px solid #ffbf00;
    transform:rotate(30deg);
}

.brand-logo:after{
    content:"";
    position:absolute;
    width:18px;
    height:18px;
    left:11px;
    top:13px;
    border:3px solid #ffbf00;
    transform:rotate(30deg);
}

.brand-text strong{
    display:block;
    color:#fff;
    font-size:19px;
    line-height:20px;
    font-weight:800;
}

.brand-text span{
    display:block;
    color:#fff;
    font-size:7px;
    line-height:9px;
}

.nav{
    flex:1;
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:21px;
}

.nav a{
    height:70px;
    display:flex;
    align-items:center;
    position:relative;
    color:#fff;
    font-size:10px;
    font-weight:600;
    white-space:nowrap;
}

.nav a.active:after{
    content:"";
    position:absolute;
    bottom:10px;
    left:0;
    right:0;
    height:3px;
    background:#ffbf00;
}

.quote-btn{
    height:auto !important;
    padding:10px 16px;
    border-radius:25px;
    background:#ffbf00;
    color:#07182d !important;
    font-size:9px !important;
    font-weight:800 !important;
    gap:8px;
}

.quote-btn i{
    font-size:9px;
} */


/* ================= HERO ================= */

.hero{
    width:100%;
    height:350px;
    position:relative;
    overflow:hidden;
    background:#031b31;
}

.hero-bg{
    position:absolute;
    inset:0;

    background-image:
    linear-gradient(
        90deg,
        rgba(3,27,49,1) 0%,
        rgba(3,27,49,.99) 25%,
        rgba(3,27,49,.88) 43%,
        rgba(3,27,49,.40) 65%,
        rgba(3,27,49,.05) 100%
    ),
    url("assets/images/tactile/25.jpg");

    background-size:cover;
    background-position:center;
}

.hero-inner{
    width:100%;
    max-width:1180px;
    height:100%;
    margin:auto;
    position:relative;
}

.hero-content{
    width:430px;
    padding-top:38px;
}

.hero-title{
    color:#fff;
    font-size:39px;
    line-height:1.16;
    font-weight:800;
    margin-bottom:14px;
}

.hero-title .yellow{
    color:#ffbf00;
}

.hero-description{
    color:#fff;
    font-size:12px;
    line-height:1.6;
    max-width:370px;
    margin-bottom:17px;
}

.hero-button{
    display:inline-flex;
    align-items:center;
    gap:10px;
    background:#ffbf00;
    color:#07182d;
    padding:10px 20px;
    border-radius:25px;
    font-size:10px;
    font-weight:800;
}

.hero-button i{
    font-size:10px;
}


/* ================= SECTION TITLE ================= */

.container{
    width:100%;
    max-width:1180px;
    margin:auto;
}

.section-title{
    text-align:center;
    color:#071d39;
    font-size:23px;
    line-height:1.2;
    font-weight:800;
    margin-bottom:20px;
    padding-bottom:10px;
    position:relative;
}

.section-title:after{
    content:"";
    position:absolute;
    width:40px;
    height:3px;
    background:#ffbf00;
    bottom:0;
    left:50%;
    transform:translateX(-50%);
}


/* ================= SOLUTIONS ================= */

.solutions{
    background:#fff;
    padding:16px 0 20px;
}

.solution-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
}

.solution-item{
    min-height:145px;
    text-align:center;
    padding:0 30px;
    border-right:1px solid #d9dce0;
}

.solution-item:last-child{
    border-right:0;
}

.solution-icon{
    width:58px;
    height:58px;
    margin:0 auto 12px;
    border:2px solid #ffbf00;
    border-radius:6px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#ffbf00;
}

.solution-icon i{
    font-size:27px;
}

.solution-item h3{
    color:#07182d;
    font-size:12px;
    font-weight:800;
    margin-bottom:10px;
}

.solution-item p{
    color:#1f2c3e;
    font-size:9px;
    line-height:1.55;
}


/* ================= MATERIAL ================= */

.material{
    background:#031b31;
    color:#fff;
    padding:18px 0 20px;
}

.material-layout{
    display:grid;
    grid-template-columns:290px 1fr;
    gap:25px;
    align-items:center;
}

.material-title{
    color:#fff;
    font-size:22px;
    font-weight:800;
    line-height:1.2;
    padding-bottom:9px;
    margin-bottom:13px;
    position:relative;
}

.material-title:after{
    content:"";
    position:absolute;
    left:0;
    bottom:0;
    width:37px;
    height:3px;
    background:#ffbf00;
}

.material-list{
    list-style:none;
}

.material-list li{
    display:flex;
    align-items:flex-start;
    gap:10px;
    padding:8px 0;
    border-bottom:1px solid rgba(255,255,255,.35);
}

.material-list li:last-child{
    border-bottom:0;
}

.material-list i{
    color:#07182d;
    background:#ffbf00;
    width:17px;
    height:17px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:8px;
    flex-shrink:0;
    margin-top:2px;
}

.material-list strong{
    display:block;
    color:#fff;
    font-size:11px;
    margin-bottom:3px;
}

.material-list span{
    display:block;
    color:#fff;
    font-size:8.5px;
    line-height:1.45;
}

.material-images{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:15px;
}

.material-card{
    text-align:center;
}

.material-card img{
    width:100%;
    height:198px;
    object-fit:cover;
    border-radius:6px;
    margin-bottom:8px;
}

.material-card span{
    color:#fff;
    font-size:9px;
    font-weight:600;
}


/* ================= APPLICATIONS ================= */

.applications{
    background:#fff;
    padding:17px 0 20px;
}

.application-grid{
    display:grid;
    grid-template-columns:repeat(6,1fr);
}

.application{
    text-align:center;
    border-right:1px solid #d9dce0;
    padding:0 12px;
}

.application:last-child{
    border-right:0;
}

.application i{
    display:block;
    color:#07182d;
    font-size:34px;
    height:48px;
    margin-bottom:8px;
}

.application h4{
    color:#07182d;
    font-size:10px;
    font-weight:800;
}

.application-note{
    margin:18px auto 0;
    border:1px solid #d9dce0;
    border-radius:7px;
    min-height:53px;
    display:flex;
    align-items:center;
    padding:8px 25px;
    gap:18px;
}

.application-note > i{
    color:#ffbf00;
    font-size:28px;
}

.application-note p{
    flex:1;
    color:#1e2c3e;
    font-size:9px;
    line-height:1.45;
}

.note-button{
    background:#071d39;
    color:#fff;
    padding:10px 27px;
    border-radius:9px;
    font-size:10px;
    font-weight:800;
    display:flex;
    align-items:center;
    gap:9px;
}

.note-button i{
    color:#ffbf00;
    font-size:9px;
}


/* ================= CTA ================= */

.cta{
    background:#031b31;
    color:#fff;
    min-height:110px;
}

.cta-inner{
    max-width:1180px;
    width:100%;
    min-height:110px;
    margin:auto;
    display:grid;
    grid-template-columns:1.25fr 1fr .7fr;
    align-items:center;
    gap:20px;
}

.cta-left{
    display:flex;
    align-items:center;
    gap:15px;
}

.cta-icon{
    width:60px;
    height:60px;
    border-radius:50%;
    background:#ffbf00;
    color:#07182d;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
}

.cta-icon i{
    font-size:28px;
}

.cta-left h2{
    color:#fff;
    font-size:18px;
    line-height:1.2;
    font-weight:800;
    margin-bottom:7px;
}

.cta-left p{
    color:#fff;
    font-size:9px;
    line-height:1.45;
    max-width:310px;
}

.cta-contact{
    border-left:1px solid rgba(255,255,255,.2);
    padding-left:25px;
    display:flex;
    flex-direction:column;
    gap:10px;
}

.cta-contact div{
    display:flex;
    align-items:center;
    gap:10px;
    color:#fff;
    font-size:10px;
}

.cta-contact i{
    color:#ffbf00;
    width:15px;
}

.cta-button{
    justify-self:end;
    background:#ffbf00;
    color:#07182d;
    border-radius:9px;
    padding:11px 23px;
    display:flex;
    align-items:center;
    gap:10px;
    font-size:10px;
    font-weight:800;
}

.cta-button i{
    font-size:10px;
}


/* ================= FOOTER ================= */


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


/* ================= RESPONSIVE ================= */

@media(max-width:1200px){

    .container,
    .hero-inner,
    .cta-inner,
    .footer-main{
        width:calc(100% - 50px);
    }

    .brand{
        width:220px;
        min-width:220px;
    }

    .nav{
        gap:15px;
    }

    .nav a{
        font-size:9px;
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
        min-height:70px;
        flex-wrap:wrap;
        padding:10px 20px;
    }

    .brand{
        width:auto;
        min-width:0;
    }

    .nav{
        flex:1 1 100%;
        overflow-x:auto;
        justify-content:flex-start;
        gap:20px;
        margin-top:7px;
        scrollbar-width:none;
    }

    .nav::-webkit-scrollbar{
        display:none;
    }

    .nav a{
        height:32px;
        flex-shrink:0;
        font-size:10px;
    }

    .nav a.active:after{
        bottom:0;
    }

    /* .hero{
        height:500px;
    } */

    .hero-content{
        width:100%;
    }

    .solution-grid{
        grid-template-columns:repeat(2,1fr);
        row-gap:20px;
    }

    .solution-item:nth-child(2){
        border-right:0;
    }

    .material-layout{
        grid-template-columns:1fr;
    }

    .application-grid{
        grid-template-columns:repeat(3,1fr);
        gap:20px 0;
    }

    .application:nth-child(3){
        border-right:0;
    }

    .cta-inner{
        grid-template-columns:1fr 1fr;
        padding:18px 0;
    }

    .cta-button{
        justify-self:start;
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
    .cta-inner,
    .footer-main{
        width:calc(100% - 30px);
    }

    /* .hero{
        height:570px;
    } */

    .hero-title{
        font-size:32px;
    }

    .hero-description{
        font-size:11px;
    }

    .solution-grid{
        grid-template-columns:1fr;
    }

    .solution-item{
        border-right:0;
        border-bottom:1px solid #ddd;
        padding-bottom:18px;
    }

    .solution-item:last-child{
        border-bottom:0;
    }

    .material-images{
        grid-template-columns:1fr;
    }

    .application-grid{
        grid-template-columns:1fr 1fr;
    }

    .application{
        border-right:0;
        border-bottom:1px solid #ddd;
        padding-bottom:15px;
    }

    .application-note{
        flex-wrap:wrap;
    }

    .application-note p{
        flex-basis:80%;
    }

    .cta-inner{
        grid-template-columns:1fr;
    }

    .cta-contact{
        border-left:0;
        border-top:1px solid rgba(255,255,255,.2);
        padding:15px 0 0;
    }

    .cta-button{
        justify-self:start;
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


<!-- ================= HEADER ================= -->

<!-- <header class="header">

    <div class="brand">

        <div class="brand-logo"></div>

        <div class="brand-text">

            <strong>TGSI TACTILE</strong>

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

        <a href="pu-tactile-tiles.php">
            PU Tactile Tiles
        </a>

        <a href="installation-services.php">
            Installation Services
        </a>

        <a href="braille-signage.php" class="active">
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

        <a href="pu-tactile-tiles.php">
            PU Tactile Tiles
        </a>

        <a href="installation-services.php">
            Installation Services
        </a>

        <a href="braille-signage.php" class="active">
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

    <div class="hero-inner">

        <div class="hero-content">

            <h1 class="hero-title">

                Braille Signage<br>

                <span class="yellow">
                    Manufacturer<br>
                    in India
                </span>

            </h1>


            <p class="hero-description">

                TGSI Tactile manufactures and supplies
                high-quality braille signs designed for
                accessibility compliance in public and
                private infrastructure.

            </p>


            <a href="contact-us.php" class="hero-button">

                Get a Quote

                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>

    </div>

</section>



<!-- ================= SOLUTIONS ================= -->

<section class="solutions">

    <div class="container">

        <h2 class="section-title">
            Our Braille Signage Solutions
        </h2>


        <div class="solution-grid">


            <div class="solution-item">

                <div class="solution-icon">
                    <i class="fa-regular fa-door-open"></i>
                </div>

                <h3>
                    Room Identification Signs
                </h3>

                <p>
                    Clear and durable braille signs
                    for doors, rooms and facilities.
                </p>

            </div>



            <div class="solution-item">

                <div class="solution-icon">
                    <i class="fa-solid fa-arrow-right"></i>
                </div>

                <h3>
                    Directional Tactile Signboards
                </h3>

                <p>
                    Tactile directional signs to
                    help navigation in public spaces.
                </p>

            </div>



            <div class="solution-item">

                <div class="solution-icon">
                    <i class="fa-solid fa-wheelchair"></i>
                </div>

                <h3>
                    Accessible Restroom Signage
                </h3>

                <p>
                    Braille and tactile restroom
                    signs for a barrier-free environment.
                </p>

            </div>



            <div class="solution-item">

                <div class="solution-icon">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>

                <h3>
                    Warning Systems
                </h3>

                <p>
                    Tactile warning signs to alert
                    and guide in critical areas.
                </p>

            </div>


        </div>

    </div>

</section>

<!-- Production Images Section -->
<section class="production-gallery-section">
    <div class="production-gallery-container">

        <!-- <div class="production-gallery-heading">
            <h2>Production Image</h2>
            <p>Our production and manufacturing work</p>
        </div> -->

        <div class="production-gallery-grid">

            <!-- Image 1 -->
            <div class="production-gallery-item">
                <img src="assets/images/tactile/production-11.jpg" alt="Production Image 1">
            </div>

            <!-- Image 2 -->
            <div class="production-gallery-item">
                <img src="assets/images/tactile/production-22.jpg" alt="Production Image 2">
            </div>

            <!-- Image 3 -->
            <div class="production-gallery-item">
                <img src="assets/images/tactile/production-33.jpg" alt="Production Image 3">
            </div>

            <!-- Image 4 -->
            <div class="production-gallery-item">
                <img src="assets/images/tactile/production-44.jpg" alt="Production Image 4">
            </div>

            <!-- Image 5 -->
            <div class="production-gallery-item">
                <img src="assets/images/tactile/production-55.jpg" alt="Production Image 5">
            </div>

            <!-- Image 6 -->
            <div class="production-gallery-item">
                <img src="assets/images/tactile/production-66.jpg" alt="Production Image 6">
            </div>

        </div>

    </div>
</section>


<style>
/* Production Gallery */
.production-gallery-section {
    width: 100%;
    padding: 25px 20px;
    background: #ffffff;
    /* background: #f8f9fb; */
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

<!-- ================= MATERIAL OPTIONS ================= -->

<section class="material">

    <div class="container">

        <div class="material-layout">


            <div>

                <h2 class="material-title">
                    Material Options
                </h2>


                <ul class="material-list">


                    <li>

                        <i class="fa-solid fa-check"></i>

                        <div>

                            <strong>
                                Acrylic with raised braille dots
                            </strong>

                            <span>
                                Lightweight, cost-effective and
                                available in multiple color options.
                            </span>

                        </div>

                    </li>


                    <li>

                        <i class="fa-solid fa-check"></i>

                        <div>

                            <strong>
                                Stainless Steel Braille Plates
                            </strong>

                            <span>
                                High durability, corrosion resistant
                                and suitable for indoor &amp; outdoor use.
                            </span>

                        </div>

                    </li>


                    <li>

                        <i class="fa-solid fa-check"></i>

                        <div>

                            <strong>
                                ACP &amp; Metal Signboards
                            </strong>

                            <span>
                                Strong and long-lasting solutions for
                                large signage and wayfinding systems.
                            </span>

                        </div>

                    </li>


                </ul>

            </div>



            <div class="material-images">


                <div class="material-card">

                    <img
                    src="assets/images/tactile/ac-6.jpg"
                    alt="Acrylic with Braille Dots">

                    <span>
                        Acrylic with Braille Dots
                    </span>

                </div>


                <div class="material-card">

                    <img
                    src="assets/images/tactile/ss-6.jpg"
                    alt="Stainless Steel Braille Plate">

                    <span>
                        Stainless Steel Braille Plate
                    </span>

                </div>


                <div class="material-card">

                    <img
                    src="assets/images/tactile/acp-6.jpg"
                    alt="ACP Signboard">

                    <span>
                        ACP Signboard
                    </span>

                </div>


            </div>

        </div>

    </div>

</section>



<!-- ================= APPLICATIONS ================= -->

<section class="applications">

    <div class="container">

        <h2 class="section-title">
            Applications
        </h2>


        <div class="application-grid">


            <div class="application">

                <i class="fa-solid fa-hospital"></i>

                <h4>
                    Hospitals
                </h4>

            </div>


            <div class="application">

                <i class="fa-solid fa-school"></i>

                <h4>
                    Schools &amp; Colleges
                </h4>

            </div>


            <div class="application">

                <i class="fa-solid fa-train-subway"></i>

                <h4>
                    Railway Stations
                </h4>

            </div>


            <div class="application">

                <i class="fa-solid fa-plane"></i>

                <h4>
                    Airports
                </h4>

            </div>


            <div class="application">

                <i class="fa-solid fa-building-columns"></i>

                <h4>
                    Government Buildings
                </h4>

            </div>


            <div class="application">

                <i class="fa-solid fa-city"></i>

                <h4>
                    Commercial Complexes
                </h4>

            </div>


        </div>



        <div class="application-note">

            <i class="fa-solid fa-wheelchair"></i>

            <p>
                We provide customized braille signage solutions
                to ensure accessibility and compliance with
                national &amp; international standards.
            </p>

            <a href="contact.php" class="note-button">

                Get a Quote

                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>


    </div>

</section>



<!-- ================= CTA ================= -->

<section class="cta">

    <div class="cta-inner">


        <div class="cta-left">

            <div class="cta-icon">
                <i class="fa-solid fa-phone"></i>
            </div>


            <div>

                <h2>
                    Looking for Customized<br>
                    Braille Signage?
                </h2>

                <p>
                    Contact TGSI Tactile for reliable
                    braille signage supply, customization
                    and installation services across India.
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


            <!-- <div>

                <i class="fa-solid fa-location-dot"></i>

                <span>
                    India
                </span>

            </div> -->

        </div>



        <a href="contact.php" class="cta-button">

            Get a Quote

            <i class="fa-solid fa-arrow-right"></i>

        </a>


    </div>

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