<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> Signage & Design | SS Tactile Studs & Strips</title>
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
    url("assets/images/services/ss-tactile.png");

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

                        <h1 style="color: #fff;">SS Tactile <span style="color: #F6BE27;">Studs & Strips</span></h1>

                        <p class="mt-4">
                            Improve accessibility and pedestrian safety with premium
                            <strong>Stainless Steel (SS) Tactile Studs & Strips</strong>
                            from Signage And Design. Designed to guide visually impaired
                            individuals, our tactile solutions combine exceptional
                            durability, corrosion resistance, and modern aesthetics,
                            making them ideal for high-traffic indoor and outdoor
                            environments.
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
                <img src="images/ss-tactile-studs-strips.png"
                    class="img-fluid"
                    alt="SS Tactile Studs & Strips">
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
                            SS Tactile Studs & Strips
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
                            Premium <span>SS Tactile Studs & Strips</span>
                        </h2>

                        <p class="section-text mt-4">
                            Stainless Steel Tactile Studs and Strips are essential
                            accessibility products that help visually impaired people
                            navigate public spaces safely and independently. Installed
                            on walkways, platforms, staircases, ramps, entrances, and
                            public circulation areas, these tactile indicators provide
                            clear tactile guidance and warning signals underfoot.
                        </p>

                        <p class="section-text">
                            At <strong>Signage And Design</strong>, we manufacture
                            premium-quality SS Tactile Studs and Directional Strips
                            using high-grade SS 304 and SS 316 stainless steel.
                            Designed to withstand heavy pedestrian traffic, moisture,
                            corrosion, and harsh weather conditions, our products are
                            ideal for commercial buildings, transport infrastructure,
                            healthcare facilities, educational institutions, and
                            government projects.
                        </p>

                        <p class="section-text">
                            Precision engineered with anti-slip surfaces and durable
                            fixing systems, our stainless steel tactile solutions
                            deliver outstanding performance, elegant aesthetics,
                            and long-term reliability while supporting inclusive
                            infrastructure and accessibility standards.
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
                        Why Choose <span>SS Tactile Studs & Strips?</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-shield-check"></i>
                            </div>

                            <h4>Corrosion Resistant</h4>

                            <p>
                                Manufactured from premium SS 304 and SS 316
                                stainless steel to provide excellent resistance
                                against corrosion, rust, and moisture.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-person-walking"></i>
                            </div>

                            <h4>Enhanced Safety</h4>

                            <p>
                                Raised tactile patterns help visually impaired
                                individuals identify pathways, hazards,
                                staircases, and directional routes safely.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-building"></i>
                            </div>

                            <h4>Heavy Duty Performance</h4>

                            <p>
                                Designed to withstand continuous pedestrian
                                traffic in commercial buildings, transport hubs,
                                and public infrastructure.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-stars"></i>
                            </div>

                            <h4>Premium Finish</h4>

                            <p>
                                Available in brushed, satin, mirror,
                                and anti-slip finishes that blend
                                beautifully with modern architecture.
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

                            <h5>Site Assessment</h5>

                            <p>
                                Inspect pedestrian pathways,
                                flooring material, traffic flow,
                                and accessibility requirements
                                before installation.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">2</div>

                            <h5>Layout Marking</h5>

                            <p>
                                Mark tactile stud and strip
                                positions according to
                                accessibility standards
                                for precise alignment.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">3</div>

                            <h5>Secure Fixing</h5>

                            <p>
                                Install tactile indicators
                                using high-strength adhesives
                                or anchor fixing systems
                                for long-lasting stability.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">4</div>

                            <h5>Final Inspection</h5>

                            <p>
                                Verify alignment,
                                spacing, fixing strength,
                                finish quality,
                                and overall accessibility compliance.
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

                    <h2 class="section-title1">
                        Material Features & <span>Manufacturing Excellence</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-layers-fill"></i>

                            <h5>Premium Stainless Steel</h5>

                            <p>
                                Manufactured using SS 304 and SS 316
                                stainless steel for superior strength,
                                corrosion resistance, and extended
                                service life.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-droplet-half"></i>

                            <h5>Weather Resistant</h5>

                            <p>
                                Designed to withstand rain,
                                humidity, UV exposure,
                                temperature fluctuations,
                                and harsh outdoor conditions.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-grip-horizontal"></i>

                            <h5>Anti-Slip Surface</h5>

                            <p>
                                Precision-machined textured
                                surfaces provide enhanced grip,
                                improving pedestrian safety
                                in all weather conditions.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-tools"></i>

                            <h5>Low Maintenance</h5>

                            <p>
                                Durable stainless steel construction
                                resists wear, scratches,
                                corrosion, and requires
                                minimal maintenance.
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
                        Applications of <span>SS Tactile Studs & Strips</span>
                    </h2>

                    <p class="section-text">
                        Our stainless steel tactile indicators are ideal for high-traffic
                        public and commercial environments where accessibility, safety,
                        durability, and premium aesthetics are equally important.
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
                                Corporate offices,
                                shopping malls,
                                hotels,
                                and commercial complexes
                                requiring premium accessibility
                                solutions.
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
                                universities,
                                and institutional campuses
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
                                and other public transport hubs.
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
                        Types of <span>SS Tactile Studs & Strips</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-4">
                        <div class="industry">
                            SS Tactile Studs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            SS Tactile Strips
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Directional Tactile Strips
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Warning Tactile Studs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            SS 304 Tactile Indicators
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            SS 316 Marine Grade Indicators
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Screw Fixed Tactile Studs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Adhesive Fixed Tactile Studs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Anti-Slip Tactile Studs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Platform Edge Warning Studs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Staircase Tactile Indicators
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Custom Stainless Steel Tactile Solutions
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
                        Our Stainless Steel Tactile Studs and Strips are widely
                        installed across commercial, institutional, healthcare,
                        transportation, and public infrastructure projects where
                        durability, accessibility, and premium aesthetics are essential.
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
                            Corporate Offices
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Educational Institutions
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
                            Smart City & Public Infrastructure Projects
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

                            <h5>Premium SS Materials</h5>

                            <p>
                                Manufactured using high-quality
                                SS 304 and SS 316 stainless steel
                                for maximum strength, durability,
                                and corrosion resistance.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-shield-check"></i>

                            <h5>Built for Safety</h5>

                            <p>
                                Precision-engineered tactile
                                surfaces improve navigation,
                                enhance pedestrian safety,
                                and support accessibility compliance.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-tools"></i>

                            <h5>Expert Installation</h5>

                            <p>
                                Professional installation with
                                accurate alignment, secure fixing,
                                and long-lasting performance
                                in demanding environments.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-gear-wide-connected"></i>

                            <h5>Custom Solutions</h5>

                            <p>
                                Available in multiple sizes,
                                finishes, fixing methods,
                                and customized layouts to
                                suit every project.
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
                        Build Safer & More Accessible Walkways
                    </h2>

                    <p class="mb-4">
                        Partner with <strong>Signage And Design</strong> for premium
                        Stainless Steel Tactile Studs and Strips that deliver
                        exceptional durability, elegant aesthetics, and reliable
                        tactile guidance. Our accessibility solutions help create
                        safer, inclusive environments across commercial, healthcare,
                        transportation, educational, and public infrastructure
                        projects.
                    </p>

                    <a href="contact.php" class="btn btn-main btn-lg">
                        Request a Free Consultation
                    </a>

                </div>

            </div>

        </section>

        <!--Site Footer Start-->
        <?php include "footer.php"; ?>