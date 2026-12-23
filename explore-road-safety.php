<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> Signage & Design | Explore Road Safety </title>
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
            --safety-blue: #294179;
            --safety-yellow: #F7BC26;
            --safety-light: #f7f9fc;
            --safety-text: #64748b;
            --safety-border: #e5e7eb;
        }

        .safety-page {
            font-family: 'Poppins', sans-serif;
            color: var(--safety-text);
            background: #fff;
        }

        .safety-page .container {
            max-width: 1200px;
        }

        /* =========================================
           PAGE INTRO
        ========================================== */

        .safety-intro {
            padding: 30px 0;
            background: #fff;
        }

        .safety-intro-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 65px;
            align-items: center;
        }

        .safety-intro-image {
            position: relative;
        }

        .safety-intro-image img {
            width: 100%;
            /* height: 480px; */
            object-fit: cover;
            display: block;
            border-radius: 25px;
            box-shadow: 0 20px 50px rgba(41, 65, 121, .13);
        }

        .safety-intro-image:after {
            content: "";
            position: absolute;
            width: 110px;
            height: 110px;
            background: var(--safety-yellow);
            border-radius: 20px;
            left: -20px;
            bottom: -20px;
            z-index: -1;
        }

        .safety-label {
            display: inline-block;
            color: var(--safety-yellow);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .safety-intro-content h1 {
            color: var(--safety-blue);
            font-size: 44px;
            line-height: 1.25;
            font-weight: 800;
            margin-bottom: 22px;
        }

        .safety-intro-content h1 span {
            color: var(--safety-yellow);
        }

        .safety-intro-content p {
            color: var(--safety-text);
            line-height: 1.9;
            margin-bottom: 17px;
        }

        .safety-highlight {
            margin-top: 25px;
            padding: 22px 24px;
            background: var(--safety-light);
            border-left: 4px solid var(--safety-yellow);
            border-radius: 6px;
            color: var(--safety-blue);
            font-weight: 600;
            line-height: 1.8;
        }

        /* =========================================
           PRODUCTS
        ========================================== */

        .safety-products {
            padding: 30px 0;
            background: var(--safety-light);
        }

        .section-heading {
            max-width: 800px;
            margin: 0 auto 55px;
            text-align: center;
        }

        .section-heading .safety-label {
            margin-bottom: 12px;
        }

        .section-heading h2 {
            color: var(--safety-blue);
            font-size: 42px;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 18px;
        }

        .section-heading h2 span {
            color: var(--safety-yellow);
        }

        .section-heading p {
            color: var(--safety-text);
            line-height: 1.9;
            margin: 0;
        }

        .safety-product-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
        }

        .safety-product-card {
            background: #fff;
            border: 1px solid var(--safety-border);
            border-radius: 22px;
            overflow: hidden;
            transition: .35s ease;
        }

        .safety-product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 45px rgba(41, 65, 121, .12);
        }

        .safety-product-image {
            position: relative;
            overflow: hidden;
        }

        .safety-product-image img {
            width: 100%;
            /* height: 240px; */
            object-fit: cover;
            display: block;
            transition: .5s ease;
        }

        .safety-product-card:hover .safety-product-image img {
            transform: scale(1.06);
        }

        .product-number {
            position: absolute;
            top: 16px;
            left: 16px;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--safety-yellow);
            color: var(--safety-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 800;
        }

        .safety-product-content {
            padding: 25px;
        }

        .safety-product-content h3 {
            color: var(--safety-blue);
            font-size: 20px;
            line-height: 1.4;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .safety-product-content p {
            color: var(--safety-text);
            font-size: 14px;
            line-height: 1.75;
            margin: 0;
        }

        /* =========================================
           APPLICATION SECTION
        ========================================== */

        .safety-application {
            padding: 30px 0;
            background: #fff;
        }

        .application-box {
            background: var(--safety-blue);
            border-radius: 28px;
            padding: 55px 60px;
            position: relative;
            overflow: hidden;
        }

        .application-box:after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(247, 188, 38, .10);
            right: -70px;
            bottom: -100px;
        }

        .application-content {
            position: relative;
            z-index: 2;
            max-width: 900px;
        }

        .application-content .safety-label {
            color: var(--safety-yellow);
        }

        .application-content h2 {
            color: #fff;
            font-size: 38px;
            line-height: 1.3;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .application-content h2 span {
            color: var(--safety-yellow);
        }

        .application-content p {
            color: rgba(255, 255, 255, .82);
            line-height: 1.9;
            margin-bottom: 0;
        }

        /* =========================================
           RESPONSIVE
        ========================================== */

        @media(max-width: 991px) {

            .safety-intro {
                padding: 80px 0;
            }

            .safety-intro-grid {
                grid-template-columns: 1fr;
            }

            .safety-intro-image {
                max-width: 700px;
                margin: auto;
            }

            .safety-intro-content h1 {
                font-size: 40px;
            }

            .safety-product-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .application-box {
                padding: 45px;
            }
        }

        @media(max-width: 767px) {

            .safety-intro,
            .safety-products,
            .safety-application {
                padding: 35px 0;
            }

            .safety-intro-content h1,
            .section-heading h2 {
                font-size: 31px;
            }

            .safety-intro-image img {
                height: 350px;
            }

            .safety-product-grid {
                grid-template-columns: 1fr;
            }

            .application-box {
                padding: 40px 25px;
            }

            .application-content h2 {
                font-size: 30px;
            }
        }

        @media(max-width: 480px) {

            .safety-intro-image img {
                height: 280px;
            }

            .safety-product-image img {
                height: 220px;
            }
        }
        /* =========================================
   CTA
========================================== */

.safety-cta {
    padding: 30px 0;
    background: #f7f9fc;
}

.safety-cta-box {
    position: relative;
    overflow: hidden;
    padding: 35px 50px;
    border-radius: 30px;
    background: #fff;
    text-align: center;
}

.safety-cta-box::before {
    content: "";
    position: absolute;
    width: 230px;
    height: 230px;
    border-radius: 50%;
    background: rgba(247, 188, 38, .10);
    left: -80px;
    top: -90px;
}

.safety-cta-box::after {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: rgba(247, 188, 38, .08);
    right: -60px;
    bottom: -80px;
}

.safety-cta-content {
    position: relative;
    z-index: 2;
    max-width: 820px;
    margin: auto;
}

.safety-cta-content .safety-label {
    color: #F7BC26;
}

.safety-cta-content h2 {
    /* color: #fff; */
    font-size: 40px;
    line-height: 1.3;
    font-weight: 800;
    margin-bottom: 18px;
}

.safety-cta-content h2 span {
    color: #F7BC26;
}

.safety-cta-content p {
    max-width: 750px;
    margin: 0 auto 28px;
    /* color: rgba(255, 255, 255, .82); */
    line-height: 1.9;
}

.safety-cta-button {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 15px 30px;
    border-radius: 50px;
    background: #F7BC26;
    color: #294179;
    text-decoration: none;
    font-weight: 700;
    transition: .3s ease;
}

.safety-cta-button:hover {
    background: #fff;
    color: #294179;
    transform: translateY(-3px);
}

@media(max-width: 767px) {

    .safety-cta {
        padding: 35px 0;
    }

    .safety-cta-box {
        padding: 25px 25px;
    }

    .safety-cta-content h2 {
        font-size: 30px;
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
                    
                    <h3>Explore Road Safety</h3>
                    <div class="thm-breadcrumb__inner">
                        <ul class="thm-breadcrumb list-unstyled">
                            <li><a href="solution.php">Solution</a></li>
                            <li><span class="fas fa-angle-right"></span></li>
                            <li>Explore Road Safety</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <!--Page Header End-->


        <!-- =========================================
             INTRODUCTION
        ========================================== -->

        <section class="safety-intro">

            <div class="container">

                <div class="safety-intro-grid">

                    <div class="safety-intro-image">

                        <img src="assets/images/solutions/road-safety-main1.jpg"
                            alt="Road Safety Solutions">

                    </div>


                    <div class="safety-intro-content">

                        <span class="safety-label">
                            ROAD SAFETY SOLUTIONS
                        </span>

                        <h1>
                            Clearer Information for
                            <span>Safer Movement</span>
                        </h1>

                        <p>
                            Road and traffic signage plays an important role in guiding vehicles
                            and pedestrians and improving safety in roads, parking areas,
                            campuses, industrial facilities, and public spaces.
                        </p>

                        <p>
                            Our road safety solutions are designed according to the application,
                            site conditions, visibility requirements, and traffic environment.
                        </p>

                        <div class="safety-highlight">

                            Clear and visible road safety solutions developed to support
                            better movement, guidance, identification, and safety across
                            different traffic environments.

                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- =========================================
             ROAD SAFETY PRODUCTS
        ========================================== -->

        <section class="safety-products">

            <div class="container">

                <div class="section-heading">

                    <span class="safety-label">
                        OUR ROAD SAFETY PRODUCTS
                    </span>

                    <h2>
                        Road Safety
                        <span>Products</span>
                    </h2>

                    <p>
                        Our range includes signage and safety products designed for clear
                        communication, traffic guidance, visibility and safer movement.
                    </p>

                </div>


                <div class="safety-product-grid">


                    <!-- 01 -->

                    <div class="safety-product-card">

                        <div class="safety-product-image">

                            <img src="assets/images/solutions/road-safety-main.jpg"
                                alt="Road Safety Sign Boards">

                            <span class="product-number">01</span>

                        </div>

                        <div class="safety-product-content">

                            <h3>Road Safety Sign Boards</h3>

                            <p>
                                Clear road safety sign boards designed to communicate
                                important information and improve awareness for road users.
                            </p>

                        </div>

                    </div>


                    <!-- 02 -->

                    <div class="safety-product-card">

                        <div class="safety-product-image">

                            <img src="assets/images/solutions/reflective-road-signages.jpg"
                                alt="Reflective Road Signages">

                            <span class="product-number">02</span>

                        </div>

                        <div class="safety-product-content">

                            <h3>Reflective Road Signages</h3>

                            <p>
                                Reflective signage solutions designed to improve sign visibility
                                in low-light and night-time traffic conditions.
                            </p>

                        </div>

                    </div>


                    <!-- 03 -->

                    <div class="safety-product-card">

                        <div class="safety-product-image">

                            <img src="assets/images/solutions/road-studs.jpg"
                                alt="Road Studs">

                            <span class="product-number">03</span>

                        </div>

                        <div class="safety-product-content">

                            <h3>Road Studs</h3>

                            <p>
                                Road studs used to provide visual guidance and improve
                                road-edge and lane visibility for moving vehicles.
                            </p>

                        </div>

                    </div>


                    <!-- 04 -->

                    <div class="safety-product-card">

                        <div class="safety-product-image">

                            <img src="assets/images/solutions/speed-breakers.jpg"
                                alt="Speed Breakers">

                            <span class="product-number">04</span>

                        </div>

                        <div class="safety-product-content">

                            <h3>Speed Breakers</h3>

                            <p>
                                Speed control solutions designed for suitable roads,
                                parking areas, campuses, industrial facilities and
                                other controlled traffic environments.
                            </p>

                        </div>

                    </div>


                    <!-- 05 -->

                    <div class="safety-product-card">

                        <div class="safety-product-image">

                            <img src="assets/images/solutions/convex-mirrors.jpg"
                                alt="Convex Mirrors">

                            <span class="product-number">05</span>

                        </div>

                        <div class="safety-product-content">

                            <h3>Convex Mirrors</h3>

                            <p>
                                Convex safety mirrors designed to improve visibility
                                around corners, entrances, parking areas and restricted
                                visibility zones.
                            </p>

                        </div>

                    </div>


                    <!-- 06 -->

                    <div class="safety-product-card">

                        <div class="safety-product-image">

                            <img src="assets/images/solutions/parking-safety-signage.jpg"
                                alt="Parking Safety Signage">

                            <span class="product-number">06</span>

                        </div>

                        <div class="safety-product-content">

                            <h3>Parking Safety Signage</h3>

                            <p>
                                Parking signage designed to communicate directions,
                                restrictions, designated areas and other important
                                parking information.
                            </p>

                        </div>

                    </div>


                    <!-- 07 -->

                    <div class="safety-product-card">

                        <div class="safety-product-image">

                            <img src="assets/images/solutions/traffic-guidance-signage.jpg"
                                alt="Traffic Guidance Signage">

                            <span class="product-number">07</span>

                        </div>

                        <div class="safety-product-content">

                            <h3>Traffic Guidance Signage</h3>

                            <p>
                                Directional and guidance signage developed to support
                                smoother vehicle movement and clearer traffic communication.
                            </p>

                        </div>

                    </div>


                    <!-- 08 -->

                    <div class="safety-product-card">

                        <div class="safety-product-image">

                            <img src="assets/images/solutions/delineators.jpg"
                                alt="Delineators">

                            <span class="product-number">08</span>

                        </div>

                        <div class="safety-product-content">

                            <h3>Delineators</h3>

                            <p>
                                Delineators used to visually define road edges, traffic
                                paths and restricted areas, helping improve guidance
                                and visibility.
                            </p>

                        </div>

                    </div>


                </div>

            </div>

        </section>


        <!-- =========================================
             APPLICATION
        ========================================== -->

        <section class="safety-application">

            <div class="container">

                <div class="application-box">

                    <div class="application-content">

                        <!-- <span class="safety-label">
                            APPLICATIONS
                        </span> -->

                        <h2>
                            Solutions for Different
                            <span>Traffic Environments</span>
                        </h2>

                        <p>
                            Our solutions can be used across
                            <strong>urban roads, parking facilities, industrial areas,
                                residential developments, campuses, and infrastructure projects.</strong>
                            Each solution can be selected according to the application,
                            site conditions, visibility requirements, and traffic environment.

                        </p>

                    </div>

                </div>

            </div>

        </section>

        <!-- =========================================
     CTA
========================================== -->

<section class="safety-cta">

    <div class="container">

        <div class="safety-cta-box">

            <div class="safety-cta-content">

                <span class="safety-label">
                    ROAD SAFETY SOLUTIONS
                </span>

                <h2>
                    Make Every Movement
                    <span>Safer & Clearer</span>
                </h2>

                <p>
                    Looking for reliable road safety signage and traffic guidance
                    solutions? Share your project requirements with us and get
                    customized solutions designed for your site and application.
                </p>

                <a href="contact.php" class="safety-cta-button">
                    Get a Safety Solution
                    <i class="fas fa-arrow-right"></i>
                </a>

            </div>

        </div>

    </div>

</section>



        <?php include "footer.php"; ?>