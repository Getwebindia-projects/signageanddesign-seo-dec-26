<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> Signage & Design | PU Tactile Indicators</title>
    <!-- favicons Icons -->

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


    <!-- template styles -->
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="stylesheet" href="assets/css/responsive.css" />

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f8fafc;
            color: #263E79;
        }

        section {
            padding: 30px 0;
        }

        /*======================
    HERO
======================*/

        .hero {
            background: linear-gradient(135deg, #81292B, #F6BE27);
            color: #fff;
            padding: 30px 0;
            position: relative;
            overflow: hidden;
        }

        /* .hero::before {
            content: "";
            position: absolute;
            width: 450px;
            height: 450px;
            background: rgba(255, 255, 255, .08);
            border-radius: 50%;
            top: -170px;
            right: -120px;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 320px;
            height: 320px;
            background: rgba(255, 255, 255, .05);
            border-radius: 50%;
            bottom: -130px;
            left: -120px;
        } */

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
    url("assets/images/services/consultancy.png");

    background-size:cover;
    background-position:center;
}

        .hero h1 {
            font-size: 2.7rem;
            font-weight: 800;
        }

        .hero p {
            font-size: 1rem;
            opacity: .92;
        }

          .hero-btn {
            background: #F6BE27;
            border: none;
            color: #263E79;
            font-weight: 700;
            padding: 15px 35px;
            border-radius: 50px;
        }

        .hero-btn:hover {
            background: #fff;
        }
        /*======================
    BREADCRUMB
======================*/

        .breadcrumb-section {
            background: #fff;
            box-shadow: 0 8px 25px rgba(38, 62, 121, .08);
        }

        .breadcrumb {
            margin: 0;
        }

        .breadcrumb-item a {
            color: #81292B;
            text-decoration: none;
            font-weight: 600;
        }

        .breadcrumb-item.active {
            color: #6b7280;
        }

        /*======================*/

        .section-title1 {
            font-size: 2.3rem;
            font-weight: 800;
            color: #263E79;
        }

        .section-title1 span {
            color: #F6BE27;
        }

        .section-text {
            color: #64748b;
            line-height: 1.9;
        }

        /*======================*/

        .service-card {
            background: #fff;
            border-radius: 20px;
            padding: 35px;
            transition: .4s;
            height: 100%;
            border: 1px solid rgba(38, 62, 121, .12);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 45px rgba(38, 62, 121, .12);
            border-color: #F6BE27;
        }

        .icon-box {
            width: 70px;
            height: 70px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(246, 190, 39, .18);
            color: #81292B;
            font-size: 30px;
            margin-bottom: 20px;
        }

        /*======================*/

        .process-box {
            background: #fff;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            position: relative;
            height: 100%;
            box-shadow: 0 12px 30px rgba(38, 62, 121, .08);
        }

        .step {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: #263E79;
            color: #F6BE27;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin: auto;
            margin-bottom: 20px;
        }

        /*======================*/

        .why {
            /* background: #81292B; */
            color: #fff;
        }

        .why-card {
            padding: 30px;
            border-radius: 18px;
            background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(246, 190, 39, .15);
            height: 100%;
        }

        .why-card p{
            color:#263E79;
        }

        .why-card i {
            color: #F6BE27;
            font-size: 32px;
            margin-bottom: 15px;
        }

        /*======================*/

        .industry {
            background: #fff;
            padding: 18px 22px;
            border-radius: 50px;
            box-shadow: 0 8px 20px rgba(38, 62, 121, .08);
            text-align: center;
            font-weight: 600;
            color: #263E79;
            transition: .3s;
        }

        .industry:hover {
            background: #81292B;
            color: #FFF;
            transform: translateY(-5px);
        }

        /*======================*/

        .cta {
            background: linear-gradient(135deg, #F6BE27, #81292B);
            color: white;
            border-radius: 30px;
            padding: 30px;
        }

        .btn-main {
            background: #F6BE27;
            color: #263E79;
            font-weight: 700;
            padding: 14px 34px;
            border-radius: 50px;
            border: none;
            transition: .3s;
        }

        .btn-main:hover {
            background: #81292B;
            color: #fff;
        }

        /*======================*/

        @media (max-width: 991px) {
            .hero {
                text-align: center;
                padding: 30px 0;
            }

            .hero h1 {
                font-size: 2.3rem;
            }

            .cta {
                padding: 35px 30px;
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


        <!-- ===========================
HERO SECTION
=========================== -->

        <section class="hero">

        <div class="hero-bg"></div>
            <div class="container" style="position: relative; z-index: 2;">

                <div class="row align-items-center">

                    <div class="col-lg-7">

                        <h1 style="color: #fff;">PU Tactile <span style="color: #F6BE27;">Indicators</span></h1>

                        <p class="mt-4">
                            Enhance accessibility and ensure safe navigation with premium
                            PU Tactile Indicators from <strong>Signage And Design</strong>.
                            Designed for visually impaired individuals, our tactile
                            indicators provide reliable directional guidance and hazard
                            warnings while offering exceptional durability, slip resistance,
                            and long-lasting performance for indoor and outdoor spaces.
                        </p>

                        <div class="d-flex flex-wrap gap-3 mt-3">

                            <a href="contact.php" class="btn btn-warning hero-btn">
                                Get Consultation
                            </a>

                            <!-- <a href="about.php" class="btn btn-outline-light hero-btn2">
                                Learn More
                            </a> -->

                        </div>

                    </div>

                    <!-- Optional Image -->

                    <!--
            <div class="col-lg-5 text-center">
                <img src="images/pu-tactile-indicators.png"
                    class="img-fluid"
                    alt="PU Tactile Indicators">
            </div>
            -->

                </div>

            </div>

        </section>

        <!-- ===========================
BREADCRUMB
=========================== -->

        <!-- <div class="breadcrumb-section py-3">

            <div class="container">

                <nav>

                    <ol class="breadcrumb" style="align-items:center;">

                        <li class="breadcrumb">
                            <a href="index.php">Home</a>
                        </li>

                        <i class="fa fa-angle-double-right"
                            style="padding:0 10px;"
                            aria-hidden="true"></i>

                        <li class="breadcrumb active">
                            PU Tactile Indicators
                        </li>

                    </ol>

                </nav>

            </div>

        </div> -->

        <!-- ===========================
ABOUT
=========================== -->

        <section>

            <div class="container">

                <div class="row align-items-center g-5">

                    <div class="col-lg-12">

                        <h2 class="section-title1">
                            Premium <span>PU Tactile Indicators</span>
                        </h2>

                        <p class="section-text mt-4">
                            PU (Polyurethane) Tactile Indicators are specially designed
                            accessibility products that help visually impaired individuals
                            navigate public and private spaces safely. Installed on
                            walkways, entrances, staircases, ramps, railway stations,
                            airports, shopping malls, hospitals, and commercial buildings,
                            these indicators provide tactile feedback underfoot,
                            improving confidence and independent movement.
                        </p>

                        <p class="section-text">
                            At <strong>Signage And Design</strong>, we manufacture and
                            supply high-quality PU tactile indicators that combine
                            durability, flexibility, slip resistance, and excellent
                            wear resistance. Our products are engineered to withstand
                            heavy pedestrian traffic while maintaining superior
                            performance in both indoor and outdoor environments.
                        </p>

                        <p class="section-text">
                            Manufactured using premium polyurethane materials and
                            precision molding techniques, our tactile indicators
                            offer outstanding adhesion, weather resistance, UV
                            stability, and long service life, making them ideal
                            for modern accessibility infrastructure projects.
                        </p>

                    </div>

                </div>

            </div>

        </section>
        <!-- ===========================
FEATURES
=========================== -->

        <section class="bg-white">

            <div class="container">

                <div class="text-center mb-4">

                    <h2 class="section-title1">
                        Why Choose <span>PU Tactile Indicators?</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-person-walking"></i>
                            </div>

                            <h4>Safe Navigation</h4>

                            <p>
                                Provides clear tactile guidance and warning
                                surfaces for visually impaired individuals,
                                ensuring safe and independent movement.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-shield-check"></i>
                            </div>

                            <h4>Slip Resistant</h4>

                            <p>
                                Engineered with anti-slip surfaces that
                                improve pedestrian safety in both dry
                                and wet conditions.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-sun"></i>
                            </div>

                            <h4>Weather Resistant</h4>

                            <p>
                                Resistant to UV rays, moisture,
                                temperature variations, and heavy
                                pedestrian traffic for long-lasting use.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-award"></i>
                            </div>

                            <h4>Long Service Life</h4>

                            <p>
                                Premium polyurethane construction
                                delivers excellent durability,
                                flexibility, and wear resistance.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- ===========================
INSTALLATION PROCESS
=========================== -->

        <section>

            <div class="container">

                <div class="text-center mb-4">

                    <h2 class="section-title1">
                        Installation <span>Process</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">1</div>

                            <h5>Site Inspection</h5>

                            <p>
                                Assess flooring conditions,
                                pedestrian movement,
                                accessibility requirements,
                                and installation layout.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">2</div>

                            <h5>Surface Preparation</h5>

                            <p>
                                Clean and prepare the floor
                                to ensure maximum bonding
                                strength and long-term
                                adhesion performance.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">3</div>

                            <h5>Precision Installation</h5>

                            <p>
                                Install tactile indicators
                                with accurate spacing,
                                alignment, and adhesive
                                application as per standards.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">4</div>

                            <h5>Quality Inspection</h5>

                            <p>
                                Verify alignment,
                                adhesion strength,
                                finish quality,
                                and safe usability
                                before project completion.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- ===========================
WHY
=========================== -->

        <section class="why bg-white">

            <div class="container">

                <div class="text-center mb-4">

                    <h2 class="section-title1 ">
                        Material Features & <span>Performance</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-layers-fill"></i>

                            <h5>Premium Polyurethane</h5>

                            <p>
                                Manufactured from high-grade PU material
                                offering superior flexibility, strength,
                                impact resistance, and long-term durability.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-moisture"></i>

                            <h5>Weather & Water Resistant</h5>

                            <p>
                                Resistant to rain, sunlight,
                                moisture, chemicals, UV exposure,
                                and changing weather conditions.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-person-walking"></i>

                            <h5>Anti-Slip Surface</h5>

                            <p>
                                Textured surface improves grip,
                                reduces slipping risks,
                                and ensures safe pedestrian movement
                                in busy public areas.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-shield-check"></i>

                            <h5>Low Maintenance</h5>

                            <p>
                                Easy to clean,
                                highly wear-resistant,
                                and designed for years of
                                maintenance-free performance.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- ===========================
APPLICATIONS
=========================== -->

        <section>

            <div class="container">

                <div class="text-center mb-4">

                    <h2 class="section-title1">
                        Applications of <span>PU Tactile Indicators</span>
                    </h2>

                    <p class="section-text">
                        Our tactile indicators are suitable for all public,
                        commercial, healthcare, educational, and transportation
                        environments where accessible navigation is essential.
                    </p>

                </div>

                <div class="row g-4">

                    <div class="col-lg-4">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-building"></i>
                            </div>

                            <h4>Commercial Buildings</h4>

                            <p>
                                Office complexes,
                                shopping malls,
                                hotels,
                                and commercial facilities
                                requiring accessible pathways.
                            </p>

                        </div>

                    </div>

                    <div class="col-lg-4">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-hospital"></i>
                            </div>

                            <h4>Healthcare & Education</h4>

                            <p>
                                Hospitals,
                                clinics,
                                schools,
                                colleges,
                                and universities
                                for safe pedestrian guidance.
                            </p>

                        </div>

                    </div>

                    <div class="col-lg-4">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-train-front"></i>
                            </div>

                            <h4>Transport Infrastructure</h4>

                            <p>
                                Airports,
                                railway stations,
                                metro stations,
                                bus terminals,
                                and public infrastructure.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- ===========================
PRODUCT TYPES
=========================== -->

        <section class="bg-white">

            <div class="container">

                <div class="text-center mb-4">

                    <h2 class="section-title1">
                        Types of <span>PU Tactile Indicators</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-4">
                        <div class="industry">
                            PU Tactile Studs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            PU Tactile Strips
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Directional Tactile Indicators
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Warning Tactile Indicators
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Indoor PU Tactile Indicators
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Outdoor PU Tactile Indicators
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Self-Adhesive PU Indicators
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Screw Fixed PU Indicators
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            PU Guidance Strips
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Platform Edge Indicators
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Staircase Warning Indicators
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Custom PU Tactile Solutions
                        </div>
                    </div>

                </div>

            </div>

        </section>

        <!-- ===========================
INDUSTRIES
=========================== -->

        <section>

            <div class="container">

                <div class="text-center mb-4">

                    <h2 class="section-title1">
                        Industries We <span>Serve</span>
                    </h2>

                    <p class="section-text">
                        Our PU tactile indicators are trusted across commercial,
                        institutional, healthcare, transportation, and public
                        infrastructure projects to create safer and more accessible
                        environments for everyone.
                    </p>

                </div>

                <div class="row g-4">

                    <div class="col-md-4">
                        <div class="industry">
                            Airports & Metro Stations
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Railway Stations
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Hospitals & Healthcare Facilities
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Shopping Malls
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Educational Institutions
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Corporate Offices
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Government Buildings
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Hotels & Hospitality
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Public Infrastructure Projects
                        </div>
                    </div>

                </div>

            </div>

        </section>

        <!-- ===========================
WHY CHOOSE US
=========================== -->

        <section class="why bg-white">

            <div class="container">

                <div class="text-center mb-4">

                    <h2 class="section-title1">
                        Why Choose <span>Signage And Design?</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-award-fill"></i>

                            <h5>Premium Quality Materials</h5>

                            <p>
                                Manufactured using high-grade polyurethane
                                for excellent durability, flexibility,
                                and long-lasting performance.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-shield-check"></i>

                            <h5>Safety & Accessibility</h5>

                            <p>
                                Designed to improve pedestrian safety
                                and support accessible navigation for
                                visually impaired individuals.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-tools"></i>

                            <h5>Professional Installation</h5>

                            <p>
                                Accurate positioning, secure fixing,
                                and expert installation ensure reliable
                                performance and extended product life.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-patch-check-fill"></i>

                            <h5>Customized Solutions</h5>

                            <p>
                                Available in multiple sizes,
                                colours, fixing options,
                                and layouts to meet the
                                requirements of every project.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- ===========================
CTA
=========================== -->

        <section>

            <div class="container">

                <div class="cta text-center">

                    <h2 class="fw-bold mb-3">
                        Create Safer & More Accessible Spaces
                    </h2>

                    <p class="mb-4">
                        Upgrade your facility with premium PU Tactile Indicators from
                        <strong>Signage And Design</strong>. Our durable, slip-resistant,
                        and high-performance tactile solutions help improve accessibility,
                        enhance pedestrian safety, and support inclusive infrastructure
                        across commercial, healthcare, transportation, and public spaces.
                    </p>

                    <a href="contact.php" class="btn btn-main btn-lg">
                        Request a Free Consultation
                    </a>

                </div>

            </div>

        </section>

        <!--Site Footer Start-->
        <?php include "footer.php"; ?>