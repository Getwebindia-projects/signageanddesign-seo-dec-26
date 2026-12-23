<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> Signage & Design | Explore Signage Consultancy </title>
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
            --consult-blue: #294179;
            --consult-yellow: #F7BC26;
            --consult-light: #f7f9fc;
            --consult-text: #64748b;
            --consult-border: #e5e7eb;
        }

        .consultancy-page {
            font-family: 'Poppins', sans-serif;
            color: var(--consult-text);
            background: #fff;
        }

        .consultancy-page .container {
            max-width: 1200px;
        }


        /* =========================================
           INTRODUCTION
        ========================================== */

        .consultancy-intro {
            padding: 30px 0;
            background: #fff;
        }

        .consultancy-intro-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 65px;
            align-items: center;
        }

        .consultancy-intro-image {
            position: relative;
        }

        .consultancy-intro-image img {
            width: 100%;
            height: 480px;
            object-fit: cover;
            display: block;
            border-radius: 25px;
            box-shadow: 0 20px 50px rgba(41, 65, 121, .13);
        }

        .consultancy-intro-image::after {
            content: "";
            position: absolute;
            width: 110px;
            height: 110px;
            background: var(--consult-yellow);
            border-radius: 20px;
            left: -20px;
            bottom: -20px;
            z-index: -1;
        }

        .consultancy-label {
            display: inline-block;
            color: var(--consult-yellow);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .consultancy-intro-content h1 {
            color: var(--consult-blue);
            font-size: 44px;
            line-height: 1.25;
            font-weight: 800;
            margin-bottom: 22px;
        }

        .consultancy-intro-content h1 span {
            color: var(--consult-yellow);
        }

        .consultancy-intro-content p {
            color: var(--consult-text);
            line-height: 1.9;
            margin-bottom: 17px;
        }

        .consultancy-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 25px;
        }

        .consultancy-list-item {
            padding: 14px 16px;
            background: var(--consult-light);
            border-left: 3px solid var(--consult-yellow);
            border-radius: 5px;
            color: var(--consult-blue);
            font-size: 14px;
            font-weight: 600;
        }


        /* =========================================
           SERVICES
        ========================================== */

        .consultancy-services {
            padding: 30px 0;
            background: var(--consult-light);
        }

        .section-heading {
            max-width: 820px;
            margin: 0 auto 55px;
            text-align: center;
        }

        .section-heading h2 {
            color: var(--consult-blue);
            font-size: 42px;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 18px;
        }

        .section-heading h2 span {
            color: var(--consult-yellow);
        }

        .section-heading p {
            color: var(--consult-text);
            line-height: 1.9;
            margin: 0;
        }


        .consultancy-service-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
        }

        .consultancy-card {
            background: #fff;
            border: 1px solid var(--consult-border);
            border-radius: 22px;
            overflow: hidden;
            transition: .35s ease;
        }

        .consultancy-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 45px rgba(41, 65, 121, .12);
        }

        .consultancy-card-image {
            position: relative;
            overflow: hidden;
        }

        .consultancy-card-image img {
            width: 100%;
            height: 235px;
            object-fit: cover;
            display: block;
            transition: .5s ease;
        }

        .consultancy-card:hover .consultancy-card-image img {
            transform: scale(1.06);
        }

        .consultancy-number {
            position: absolute;
            left: 16px;
            top: 16px;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--consult-yellow);
            color: var(--consult-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 800;
        }

        .consultancy-card-content {
            padding: 25px;
        }

        .consultancy-card-content h3 {
            color: var(--consult-blue);
            font-size: 20px;
            line-height: 1.4;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .consultancy-card-content p {
            color: var(--consult-text);
            font-size: 14px;
            line-height: 1.8;
            margin: 0;
        }


        /* =========================================
           CTA
        ========================================== */

        .consultancy-cta {
            padding: 30px 0;
            background: #fff;
        }

        .consultancy-cta-box {
            position: relative;
            overflow: hidden;
            padding: 35px 50px;
            border-radius: 30px;
            background: var(--consult-blue);
            text-align: center;
        }

        .consultancy-cta-box::before {
            content: "";
            position: absolute;
            width: 230px;
            height: 230px;
            border-radius: 50%;
            background: rgba(247, 188, 38, .10);
            left: -80px;
            top: -90px;
        }

        .consultancy-cta-box::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: rgba(247, 188, 38, .08);
            right: -60px;
            bottom: -80px;
        }

        .consultancy-cta-content {
            position: relative;
            z-index: 2;
            max-width: 820px;
            margin: auto;
        }

        .consultancy-cta-content .consultancy-label {
            color: var(--consult-yellow);
        }

        .consultancy-cta-content h2 {
            color: #fff;
            font-size: 40px;
            line-height: 1.3;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .consultancy-cta-content h2 span {
            color: var(--consult-yellow);
        }

        .consultancy-cta-content p {
            max-width: 760px;
            margin: 0 auto 28px;
            color: rgba(255, 255, 255, .82);
            line-height: 1.9;
        }

        .consultancy-cta-button {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 15px 30px;
            border-radius: 50px;
            background: var(--consult-yellow);
            color: var(--consult-blue);
            text-decoration: none;
            font-weight: 700;
            transition: .3s ease;
        }

        .consultancy-cta-button:hover {
            background: #fff;
            color: var(--consult-blue);
            transform: translateY(-3px);
        }


        /* =========================================
           RESPONSIVE
        ========================================== */

        @media(max-width: 991px) {

            .consultancy-intro {
                padding: 80px 0;
            }

            .consultancy-intro-grid {
                grid-template-columns: 1fr;
            }

            .consultancy-intro-image {
                max-width: 700px;
                margin: auto;
            }

            .consultancy-intro-content h1 {
                font-size: 40px;
            }

            .consultancy-service-grid {
                grid-template-columns: repeat(2, 1fr);
            }

        }


        @media(max-width: 767px) {

            .consultancy-intro,
            .consultancy-services,
            .consultancy-cta {
                padding: 35px 0;
            }

            .consultancy-intro-content h1,
            .section-heading h2 {
                font-size: 31px;
            }

            .consultancy-intro-image img {
                height: 350px;
            }

            .consultancy-list {
                grid-template-columns: 1fr;
            }

            .consultancy-service-grid {
                grid-template-columns: 1fr;
            }

            .consultancy-cta-box {
                padding: 50px 25px;
            }

            .consultancy-cta-content h2 {
                font-size: 30px;
            }

        }


        @media(max-width: 480px) {

            .consultancy-intro-image img {
                height: 280px;
            }

            .consultancy-card-image img {
                height: 220px;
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
                    
                    <h3>Explore Signage Consultancy</h3>
                    <div class="thm-breadcrumb__inner">
                        <ul class="thm-breadcrumb list-unstyled">
                            <li><a href="solution.php">Solution</a></li>
                            <li><span class="fas fa-angle-right"></span></li>
                            <li>Explore Signage Consultancy</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <!--Page Header End-->


        <!-- =========================================
             INTRODUCTION
        ========================================== -->

        <section class="consultancy-intro">

            <div class="container">

                <div class="consultancy-intro-grid">

                    <div class="consultancy-intro-image">

                        <img src="assets/images/solutions/signage-consultancy-main.jpg"
                            alt="Signage Consultancy">

                    </div>


                    <div class="consultancy-intro-content">

                        <span class="consultancy-label">
                            SIGNAGE CONSULTANCY
                        </span>

                        <h1>
                            Signage Planning &
                            <span>Consultancy</span>
                        </h1>

                        <p>
                            Our signage consultancy services help project teams plan,
                            coordinate and document signage requirements from initial
                            planning through technical execution.
                        </p>

                        <p>
                            We provide structured support covering signage planning,
                            wayfinding, site assessment, quantities, engineering and
                            technical documentation.
                        </p>


                        <div class="consultancy-list">

                            <div class="consultancy-list-item">
                                Signage Planning
                            </div>

                            <div class="consultancy-list-item">
                                Wayfinding Strategy
                            </div>

                            <div class="consultancy-list-item">
                                Site Survey
                            </div>

                            <div class="consultancy-list-item">
                                BOQ
                            </div>

                            <div class="consultancy-list-item">
                                Engineering
                            </div>

                            <div class="consultancy-list-item">
                                Technical Documentation
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- =========================================
             CONSULTANCY SERVICES
        ========================================== -->

        <section class="consultancy-services">

            <div class="container">

                <div class="section-heading">

                    <span class="consultancy-label">
                        OUR CONSULTANCY SERVICES
                    </span>

                    <h2>
                        Signage Consultancy
                        <span>Services</span>
                    </h2>

                    <p>
                        From project planning and site surveys to engineering and
                        documentation, our consultancy services support the complete
                        signage planning process.
                    </p>

                </div>


                <div class="consultancy-service-grid">


                    <!-- 01 -->

                    <div class="consultancy-card">

                        <div class="consultancy-card-image">

                            <img src="assets/images/solutions/signage-planning.jpg"
                                alt="Signage Planning">

                            <span class="consultancy-number">01</span>

                        </div>

                        <div class="consultancy-card-content">

                            <h3>Signage Planning</h3>

                            <p>
                                Developing signage requirements, sign schedules,
                                locations, and sign families based on the project
                                layout and user requirements.
                            </p>

                        </div>

                    </div>


                    <!-- 02 -->

                    <div class="consultancy-card">

                        <div class="consultancy-card-image">

                            <img src="assets/images/resources/wayfinding-guides.jpg"
                                alt="Wayfinding Strategy">

                            <span class="consultancy-number">02</span>

                        </div>

                        <div class="consultancy-card-content">

                            <h3>Wayfinding Strategy</h3>

                            <p>
                                Planning clear navigation routes and information
                                points so visitors can move confidently through
                                the space.
                            </p>

                        </div>

                    </div>


                    <!-- 03 -->

                    <div class="consultancy-card">

                        <div class="consultancy-card-image">

                            <img src="assets/images/solutions/site-survey.jpg"
                                alt="Site Survey">

                            <span class="consultancy-number">03</span>

                        </div>

                        <div class="consultancy-card-content">

                            <h3>Site Survey</h3>

                            <p>
                                Reviewing existing site conditions, access points,
                                circulation routes, architectural elements, and
                                signage requirements.
                            </p>

                        </div>

                    </div>


                    <!-- 04 -->

                    <div class="consultancy-card">

                        <div class="consultancy-card-image">

                            <img src="assets/images/solutions/boq-preparation.jpg"
                                alt="BOQ Preparation">

                            <span class="consultancy-number">04</span>

                        </div>

                        <div class="consultancy-card-content">

                            <h3>BOQ Preparation</h3>

                            <p>
                                Preparing detailed quantities and item descriptions
                                to support budgeting, procurement, and project
                                execution.
                            </p>

                        </div>

                    </div>


                    <!-- 05 -->

                    <div class="consultancy-card">

                        <div class="consultancy-card-image">

                            <img src="assets/images/solutions/signage-engineering.jpg"
                                alt="Signage Engineering">

                            <span class="consultancy-number">05</span>

                        </div>

                        <div class="consultancy-card-content">

                            <h3>Signage Engineering</h3>

                            <p>
                                Developing technical details covering dimensions,
                                materials, construction, fixing methods, illumination,
                                and installation requirements.
                            </p>

                        </div>

                    </div>


                    <!-- 06 -->

                    <div class="consultancy-card">

                        <div class="consultancy-card-image">

                            <img src="assets/images/solutions/technical-documentation.jpg"
                                alt="Technical Documentation">

                            <span class="consultancy-number">06</span>

                        </div>

                        <div class="consultancy-card-content">

                            <h3>Technical Documentation</h3>

                            <p>
                                Preparing specifications, sign schedules, shop
                                drawings, material details, and other documentation
                                required for execution.
                            </p>

                        </div>

                    </div>


                </div>

            </div>

        </section>


        <!-- =========================================
             CTA
        ========================================== -->

        <section class="consultancy-cta">

            <div class="container">

                <div class="consultancy-cta-box">

                    <div class="consultancy-cta-content">

                        <span class="consultancy-label">
                            SIGNAGE CONSULTANCY
                        </span>

                        <h2>
                            Have a Signage Project?
                            <span>Let's Discuss It</span>
                        </h2>

                        <p>
                            From signage planning and wayfinding strategy to engineering
                            and technical documentation, discuss your project requirements
                            with our team.
                        </p>

                        <a href="contact.php" class="consultancy-cta-button">
                            Discuss Your Project
                            <i class="fas fa-arrow-right"></i>
                        </a>

                    </div>

                </div>

            </div>

        </section>


        <?php include "footer.php"; ?>