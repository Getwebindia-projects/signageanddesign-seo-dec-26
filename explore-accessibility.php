<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> Signage & Design | Explore Accessibility </title>
    <!-- favicons Icons -->

    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/resources/logo-1.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/resources/logo-1.png">
    <link rel="manifest" href="assets/images/favicons/site.webmanifest" />
    <meta name="description" content="" />

    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&amp;display=swap"
        rel="stylesheet">


    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/animate.min.css" />
    <link rel="stylesheet" href="assets/css/custom-animate.css" />
    <link rel="stylesheet" href="assets/css/swiper.min.css" />
    <link rel="stylesheet" href="assets/css/font-awesome-all.css" />
    <link rel="stylesheet" href="assets/css/jarallax.css" />
    <link rel="stylesheet" href="assets/css/jquery.magnific-popup.css" />
    <link rel="stylesheet" href="assets/css/flaticon.css">
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css" />
    <link rel="stylesheet" href="assets/css/owl.theme.default.min.css" />
    <link rel="stylesheet" href="assets/css/nice-select.css" />
    <link rel="stylesheet" href="assets/css/jquery-ui.css" />
    <link rel="stylesheet" href="assets/css/aos.css" />
    <link rel="stylesheet" href="assets/css/odometer.min.css" />


    <link rel="stylesheet" href="assets/css/module-css/slider.css" />
    <link rel="stylesheet" href="assets/css/module-css/banner.css" />
    <link rel="stylesheet" href="assets/css/module-css/footer.css" />
    <link rel="stylesheet" href="assets/css/module-css/about.css" />
    <link rel="stylesheet" href="assets/css/module-css/service.css" />
    <link rel="stylesheet" href="assets/css/module-css/counter.css" />
    <link rel="stylesheet" href="assets/css/module-css/why-choose.css" />
    <link rel="stylesheet" href="assets/css/module-css/project.css" />
    <link rel="stylesheet" href="assets/css/module-css/video.css" />
    <link rel="stylesheet" href="assets/css/module-css/team.css" />
    <link rel="stylesheet" href="assets/css/module-css/brand.css" />
    <link rel="stylesheet" href="assets/css/module-css/download-app.css" />
    <link rel="stylesheet" href="assets/css/module-css/testimonial.css" />
    <link rel="stylesheet" href="assets/css/module-css/blog.css" />
    <link rel="stylesheet" href="assets/css/module-css/sliding-text.css" />
    <link rel="stylesheet" href="assets/css/module-css/skill.css" />
    <link rel="stylesheet" href="assets/css/module-css/process.css" />
    <link rel="stylesheet" href="assets/css/module-css/faq.css" />
    <link rel="stylesheet" href="assets/css/module-css/page-header.css" />


    <!-- template styles -->
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="stylesheet" href="assets/css/responsive.css" />

    <style>
        :root {
            --access-blue: #294179;
            --access-yellow: #F7BC26;
            --access-light: #f7f9fc;
            --access-text: #64748b;
            --access-border: #e5e7eb;
        }

        .accessibility-page {
            font-family: 'Poppins', sans-serif;
            color: var(--access-text);
            background: #fff;
        }

        .accessibility-page .container {
            max-width: 1200px;
        }

       

        .accessibility-label {
            display: inline-block;
            padding: 8px 21px;
            border-radius: 30px;
            background: var(--access-yellow);
            color: var(--access-blue);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

       

        /* ========================================= INTRODUCTION ========================================== */
        .accessibility-intro {
            padding: 30px 0;
            background: #fff;
        }

        .access-intro-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 65px;
            align-items: center;
        }

        .access-intro-image {
            position: relative;
        }

        .access-intro-image img {
            width: 100%;
            height: 480px;
            object-fit: cover;
            display: block;
            border-radius: 25px;
            box-shadow: 0 20px 50px rgba(41, 65, 121, .13);
        }

        .access-intro-image:after {
            content: "";
            position: absolute;
            width: 110px;
            height: 110px;
            background: var(--access-yellow);
            border-radius: 20px;
            left: -20px;
            bottom: -20px;
            z-index: -1;
        }

        .section-label {
            display: inline-block;
            color: var(--access-yellow);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .access-intro-content h2 {
            color: var(--access-blue);
            font-size: 42px;
            line-height: 1.25;
            font-weight: 800;
            margin-bottom: 22px;
        }

        .access-intro-content h2 span {
            color: var(--access-yellow);
        }

        .access-intro-content p {
            color: var(--access-text);
            line-height: 1.9;
            margin-bottom: 17px;
        }

        .access-highlights {
            display: grid;
            gap: 12px;
            margin-top: 25px;
        }

        .access-highlight {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--access-blue);
            font-weight: 600;
        }

        .access-highlight i {
            color: var(--access-yellow);
        }

        /* ========================================= SOLUTIONS ========================================== */
        .access-solutions {
            padding: 30px 0;
            background: var(--access-light);
        }

        .section-heading {
            max-width: 820px;
            margin: 0 auto 55px;
            text-align: center;
        }

        .section-heading h2 {
            color: var(--access-blue);
            font-size: 42px;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 18px;
        }

        .section-heading h2 span {
            color: var(--access-yellow);
        }

        .section-heading p {
            color: var(--access-text);
            line-height: 1.9;
            margin: 0;
        }

        .access-solutions-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
        }

        .access-card {
            background: #fff;
            border: 1px solid var(--access-border);
            border-radius: 22px;
            overflow: hidden;
            transition: .35s ease;
        }

        .access-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 45px rgba(41, 65, 121, .12);
        }

        .access-card-image {
            position: relative;
            overflow: hidden;
        }

        .access-card-image img {
            width: 100%;
            /* height: 235px; */
            object-fit: cover;
            display: block;
            transition: .5s ease;
        }

        .access-card:hover .access-card-image img {
            transform: scale(1.06);
        }

        .access-card-number {
            position: absolute;
            left: 16px;
            top: 16px;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--access-yellow);
            color: var(--access-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 800;
        }

        .access-card-content {
            padding: 25px;
        }

        .access-card-content h3 {
            color: var(--access-blue);
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .access-card-content p {
            color: var(--access-text);
            font-size: 14px;
            line-height: 1.75;
            margin: 0;
        }

      

        /* ========================================= ACCESSIBLE INDIA ========================================== */
        .accessible-india {
            padding: 30px 0;
            background: var(--access-light);
        }

        .accessible-india-box {
            display: grid;
            grid-template-columns: .8fr 1.2fr;
            gap: 55px;
            align-items: center;
            background: #fff;
            border-radius: 28px;
            padding: 45px;
            border: 1px solid var(--access-border);
            box-shadow: 0 15px 40px rgba(41, 65, 121, .07);
        }

        .accessible-india-image img {
            width: 100%;
            /* height: 330px; */
            object-fit: cover;
            border-radius: 20px;
        }

        .accessible-india-content h2 {
            color: var(--access-blue);
            font-size: 35px;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .accessible-india-content h2 span {
            color: var(--access-yellow);
        }

        .accessible-india-content p {
            line-height: 1.9;
            margin-bottom: 0;
        }

        /* ========================================= CTA ========================================== */
        .access-cta {
            padding: 30px 0;
            background: #f8fafc;
        }

        .access-cta-box {
            background: var(--access-blue);
            border-radius: 30px;
            padding: 35px 50px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .access-cta-box:before {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: rgba(247, 188, 38, .10);
            left: -90px;
            top: -100px;
        }

        .access-cta-box:after {
            content: "";
            position: absolute;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            background: rgba(247, 188, 38, .08);
            right: -70px;
            bottom: -80px;
        }

        .access-cta-content {
            position: relative;
            z-index: 2;
        }

        .access-cta-box h2 {
            color: #fff;
            font-size: 40px;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .access-cta-box h2 span {
            color: var(--access-yellow);
        }

        .access-cta-box p {
            max-width: 800px;
            margin: 0 auto 28px;
            color: rgba(255, 255, 255, .82);
            line-height: 1.9;
        }

        .access-cta-button {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 15px 30px;
            background: var(--access-yellow);
            color: var(--access-blue);
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            transition: .3s ease;
        }

        .access-cta-button:hover {
            background: #fff;
            color: var(--access-blue);
            transform: translateY(-3px);
        }

        /* ========================================= RESPONSIVE ========================================== */
        @media(max-width: 991px) {
            .accessibility-hero {
                padding: 80px 0;
            }

            .accessibility-hero h1 {
                font-size: 42px;
            }

            .access-intro-grid,
            .inclusive-grid,
            .accessible-india-box {
                grid-template-columns: 1fr;
            }

            .access-intro-image,
            .inclusive-image {
                max-width: 700px;
                margin: auto;
            }

            .access-solutions-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .industry-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .accessible-india-image {
                max-width: 650px;
                margin: auto;
            }
        }

        @media(max-width: 767px) {
            .accessibility-hero {
                padding: 65px 0;
            }

            .accessibility-hero h1 {
                font-size: 34px;
            }

            .accessibility-hero p {
                font-size: 15px;
            }

            .accessibility-intro,
            .access-solutions,
            .inclusive-section,
            .access-industries,
            .accessible-india,
            .access-cta {
                padding: 35px 0;
            }

            .access-intro-content h2,
            .section-heading h2,
            .inclusive-content h2 {
                font-size: 31px;
            }

            .access-intro-image img,
            .inclusive-image img {
                height: 350px;
            }

            .access-solutions-grid {
                grid-template-columns: 1fr;
            }

            .industry-grid {
                grid-template-columns: 1fr 1fr;
            }

            .accessible-india-box {
                padding: 30px 22px;
            }

            .accessible-india-content h2 {
                font-size: 29px;
            }

            .access-cta-box {
                padding: 50px 25px;
            }

            .access-cta-box h2 {
                font-size: 30px;
            }
        }

        @media(max-width: 480px) {
            .accessibility-hero h1 {
                font-size: 29px;
            }

            .industry-grid {
                grid-template-columns: 1fr;
            }

            .access-card-image img {
                height: 220px;
            }

            .access-intro-image img,
            .inclusive-image img {
                height: 280px;
            }
        }
    </style>
</head>

<body class="custom-cursor">



    <div class="custom-cursor__cursor"></div>
    <div class="custom-cursor__cursor-two"></div>

    <div class="header-shape">
        <div class="corner-top"></div>
    </div>

    <!-- Your Header -->

    <div class="bottom-strip">
        <span class="blue"></span>
        <span class="yellow"></span>
        <span class="red"></span>
    </div>

    <!--Start Preloader-->

    <!--End Preloader-->

    <!-- <div class="chat-icon"><button type="button" class="chat-toggler"><i class="fa fa-comment"></i></button></div> -->
    <!--Chat Popup-->





    <!-- Start sidebar widget content -->

    <!-- End sidebar widget content -->





    <div class="page-wrapper">


        <?php include "header.php"; ?>

       
        <!--Page Header Start-->
        <section class="page-header">
            <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/back-banner.png);">
            </div>
            <div class="container">
                <div class="page-header__inner" style="padding: 100px 0 100px;">
                    
                    <h3>Explore Accessibility Solution</h3>
                    <div class="thm-breadcrumb__inner">
                        <ul class="thm-breadcrumb list-unstyled">
                            <li><a href="solution.php">Solution</a></li>
                            <li><span class="fas fa-angle-right"></span></li>
                            <li>Explore Accessibility Solution</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <!--Page Header End-->


        <!-- ========================================= INTRODUCTION ========================================== -->
        <section class="accessibility-intro">
            <div class="container">
                <div class="access-intro-grid">
                    <div class="access-intro-image"> <img src="assets/images/solutions/accessibility-main.jpg" alt="Accessibility Signage Solutions"> </div>
                    <div class="access-intro-content"> <span class="section-label"> INCLUSIVE WAYFINDING </span>
                        <h2> Making Navigation <span>More Inclusive</span> </h2>
                        <p> Accessibility is an important part of a well-planned built environment. Our accessibility signage solutions help people identify spaces, understand directions, and navigate buildings more independently. </p>
                        <p> We provide <strong>tactile and Braille signage solutions</strong> for healthcare, hospitality, corporate, education, government, transportation, and public infrastructure projects. </p>
                        <div class="access-highlights">
                            <div class="access-highlight"> <i class="fas fa-check-circle"></i> Tactile and Braille communication </div>
                            <div class="access-highlight"> <i class="fas fa-check-circle"></i> Clear and inclusive wayfinding </div>
                            <div class="access-highlight"> <i class="fas fa-check-circle"></i> Project-specific accessibility solutions </div>
                            <div class="access-highlight"> <i class="fas fa-check-circle"></i> Suitable for diverse built environments </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> <!-- ========================================= ACCESSIBILITY SOLUTIONS ========================================== -->
        <section class="access-solutions">
            <div class="container">
                <div class="section-heading"> <span class="section-label"> OUR ACCESSIBILITY SOLUTIONS </span>
                    <h2> Accessibility Signage & <span>Wayfinding</span> </h2>
                    <p> Our accessibility range combines tactile communication, Braille, visual identification and wayfinding elements to support more inclusive environments. </p>
                </div>
                <div class="access-solutions-grid"> <!-- 01 -->
                    <div class="access-card">
                        <div class="access-card-image"> <img src="assets/images/solutions/braille-signage.jpg" alt="Braille Signage"> <span class="access-card-number">01</span> </div>
                        <div class="access-card-content">
                            <h3>Braille Signage</h3>
                            <p> Tactile and Braille signage designed to provide accessible information and identification within buildings and facilities. </p>
                        </div>
                    </div> <!-- 02 -->
                    <div class="access-card">
                        <div class="access-card-image"> <img src="assets/images/solutions/braille-maps.jpg" alt="Braille Maps"> <span class="access-card-number">02</span> </div>
                        <div class="access-card-content">
                            <h3>Braille Maps</h3>
                            <p> Accessible map systems that combine tactile information and Braille to help users understand locations and building layouts. </p>
                        </div>
                    </div> <!-- 03 -->
                    <div class="access-card">
                        <div class="access-card-image"> <img src="assets/images/solutions/tactile-maps.jpg" alt="Tactile Maps"> <span class="access-card-number">03</span> </div>
                        <div class="access-card-content">
                            <h3>Tactile Maps</h3>
                            <p> Tactile maps developed to communicate spatial information through raised elements and accessible visual layouts. </p>
                        </div>
                    </div> <!-- 04 -->
                    <div class="access-card">
                        <div class="access-card-image"> <img src="assets/images/solutions/accessibility-main.jpg" alt="PU Tactile Indicators"> <span class="access-card-number">04</span> </div>
                        <div class="access-card-content">
                            <h3>PU Tactile Indicators</h3>
                            <p> PU tactile solutions designed to provide durable and recognizable accessibility information across commercial and public spaces. </p>
                        </div>
                    </div> <!-- 05 -->
                    <div class="access-card">
                        <div class="access-card-image"> <img src="assets/images/solutions/ceramic-tactile-tiles.jpg" alt="Ceramic Tactile Tiles"> <span class="access-card-number">05</span> </div>
                        <div class="access-card-content">
                            <h3>Ceramic Tactile Tiles</h3>
                            <p> Ceramic tactile tile solutions for accessible circulation areas, walkways and built environments. </p>
                        </div>
                    </div> <!-- 06 -->
                    <div class="access-card">
                        <div class="access-card-image"> <img src="assets/images/solutions/tactile-maps.jpg" alt="Stainless Steel Tactile Indicators"> <span class="access-card-number">06</span> </div>
                        <div class="access-card-content">
                            <h3>Stainless Steel Tactile Indicators</h3>
                            <p> Robust stainless steel tactile indicators suitable for high-use environments and long-term applications. </p>
                        </div>
                    </div> <!-- 07 -->
                    <div class="access-card">
                        <div class="access-card-image"> <img src="assets/images/solutions/directory-signage.jpg" alt="Accessibility Wayfinding"> <span class="access-card-number">07</span> </div>
                        <div class="access-card-content">
                            <h3>Accessibility Wayfinding</h3>
                            <p> Inclusive wayfinding systems designed to improve navigation and provide clear directional information. </p>
                        </div>
                    </div> <!-- 08 -->
                    <div class="access-card">
                        <div class="access-card-image"> <img src="assets/images/solutions/braille-signage.jpg" alt="Accessible Toilet Signage"> <span class="access-card-number">08</span> </div>
                        <div class="access-card-content">
                            <h3>Accessible Toilet Signage</h3>
                            <p> Clear accessibility identification signage for accessible toilet facilities and other dedicated spaces. </p>
                        </div>
                    </div> <!-- 09 -->
                    <div class="access-card">
                        <div class="access-card-image"> <img src="assets/images/solutions/tactile-room-identification.jpg" alt="Tactile Room Identification"> <span class="access-card-number">09</span> </div>
                        <div class="access-card-content">
                            <h3>Tactile Room Identification</h3>
                            <p> Tactile room identification signs designed to make offices, rooms and facilities easier to identify and navigate. </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
      
        <section class="accessible-india">
            <div class="container">
                <div class="accessible-india-box">
                    <div class="accessible-india-image"> <img src="assets/images/solutions/accessible-india.jpg" alt="Accessible India Accessibility Planning"> </div>
                    <div class="accessible-india-content"> <span class="section-label"> ACCESSIBILITY PLANNING </span>
                        <h2> Supporting <span>Accessible India</span> Planning </h2>
                        <p> We also support <strong>Accessible India (Sugamya Bharat Abhiyan) planning</strong>, helping project teams integrate accessibility requirements into their signage and wayfinding systems. </p>
                    </div>
                </div>
            </div>
        </section> <!-- ========================================= CTA ========================================== -->
        <section class="access-cta">
            <div class="container">
                <div class="access-cta-box">
                    <div class="access-cta-content"> <span class="accessibility-label"> ACCESSIBILITY SOLUTIONS </span>
                        <h2> Make Your Space <span>More Inclusive</span> </h2>
                        <p> From Braille and tactile signage to accessibility wayfinding systems, we can help you develop signage solutions that support clearer and more independent navigation. </p> <a href="contact.php" class="access-cta-button"> Explore Accessibility Solutions <i class="fas fa-arrow-right"></i> </a>
                    </div>
                </div>
            </div>
        </section>


        <?php include "footer.php"; ?>