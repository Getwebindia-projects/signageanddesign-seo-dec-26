<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> Signage & Design | Braille Signage</title>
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
    url("assets/images/services/braille.png");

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
            background: #81292B;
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

                        <h1 style="color: #fff;">Braille <span style="color: #F6BE27;">Signage</span></h1>

                        <p class="mt-4">
                            Empower independent navigation with premium
                            <strong>Braille Signage</strong> from Signage And Design.
                            Designed for visually impaired individuals, our Braille
                            signs combine tactile text, raised characters, and
                            high-contrast graphics to create accessible, inclusive,
                            and user-friendly environments across public, commercial,
                            healthcare, and institutional spaces.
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
                <img src="images/braille-signage.png"
                    class="img-fluid"
                    alt="Braille Signage">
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
                            Braille Signage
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
                            Premium <span>Braille Signage Solutions</span>
                        </h2>

                        <p class="section-text mt-4">
                            Braille Signage plays a vital role in creating inclusive
                            environments by enabling visually impaired individuals to
                            identify rooms, facilities, directions, and important
                            information independently. Designed with raised lettering,
                            tactile symbols, and Braille characters, these signs make
                            navigation safer, easier, and more accessible.
                        </p>

                        <p class="section-text">
                            At <strong>Signage And Design</strong>, we manufacture
                            high-quality Braille signs using premium materials such
                            as stainless steel, aluminium, acrylic, and polycarbonate.
                            Every sign is produced with precision to ensure accurate
                            Braille dots, tactile readability, durability, and
                            compliance with accessibility guidelines.
                        </p>

                        <p class="section-text">
                            Whether for hospitals, educational institutions,
                            corporate offices, airports, hotels, shopping malls,
                            or government buildings, our Braille signage solutions
                            enhance accessibility while seamlessly integrating with
                            modern architectural designs.
                        </p>

                    </div>

                </div>

            </div>

        </section>

        <!-- ===========================
WHY CHOOSE BRAILLE SIGNAGE
=========================== -->

        <section class="bg-white">

            <div class="container">

                <div class="text-center mb-4">

                    <h2 class="section-title1">
                        Why Choose <span>Braille Signage?</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-universal-access"></i>
                            </div>

                            <h4>Accessible Navigation</h4>

                            <p>
                                Helps visually impaired individuals
                                identify rooms, facilities,
                                directions, and essential services
                                independently and confidently.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-hand-index-thumb"></i>
                            </div>

                            <h4>Tactile Readability</h4>

                            <p>
                                Raised characters, tactile symbols,
                                and precision Braille dots ensure
                                clear touch-based reading and
                                enhanced user experience.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-award"></i>
                            </div>

                            <h4>Premium Quality</h4>

                            <p>
                                Manufactured using durable
                                stainless steel, aluminium,
                                acrylic, and polycarbonate
                                materials for long-term use.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-building-check"></i>
                            </div>

                            <h4>Accessibility Compliance</h4>

                            <p>
                                Designed to support accessibility
                                standards and inclusive
                                infrastructure across public
                                and commercial buildings.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- ===========================
DESIGN & INSTALLATION PROCESS
=========================== -->

        <section>

            <div class="container">

                <div class="text-center mb-4">

                    <h2 class="section-title1">
                        Our <span>Design & Installation Process</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">1</div>

                            <h5>Requirement Analysis</h5>

                            <p>
                                Study building layouts,
                                accessibility requirements,
                                and user movement to
                                determine sign locations.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">2</div>

                            <h5>Sign Design</h5>

                            <p>
                                Develop tactile layouts with
                                raised text, Braille dots,
                                pictograms, and high-contrast
                                graphics for easy identification.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">3</div>

                            <h5>Precision Fabrication</h5>

                            <p>
                                Manufacture signs using
                                CNC engraving, UV printing,
                                laser cutting, embossing,
                                and precision finishing.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">4</div>

                            <h5>Professional Installation</h5>

                            <p>
                                Install signs at recommended
                                heights and locations with
                                secure fixing for long-lasting
                                performance and usability.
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
                        Materials & <span>Manufacturing Excellence</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-layers-fill"></i>

                            <h5>Premium Materials</h5>

                            <p>
                                Manufactured using acrylic,
                                stainless steel, aluminium,
                                polycarbonate, and engineering
                                plastics for superior durability
                                and elegant appearance.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-hand-index-thumb"></i>

                            <h5>Precision Braille</h5>

                            <p>
                                Accurate Grade 1 and Grade 2
                                Braille dots with raised
                                lettering provide excellent
                                tactile readability and user comfort.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-gear-fill"></i>

                            <h5>Advanced Manufacturing</h5>

                            <p>
                                CNC engraving, laser cutting,
                                UV printing, embossing,
                                resin doming, and precision
                                finishing ensure consistent quality.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-shield-check"></i>

                            <h5>Long Service Life</h5>

                            <p>
                                Scratch-resistant surfaces,
                                UV stability, moisture resistance,
                                and robust fixing methods
                                ensure years of reliable performance.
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
                        Applications of <span>Braille Signage</span>
                    </h2>

                    <p class="section-text">
                        Our Braille signage solutions are widely used across commercial,
                        healthcare, educational, hospitality, transportation, and
                        government facilities to create inclusive and accessible
                        environments for every visitor.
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
                                Office buildings,
                                shopping malls,
                                hotels,
                                business parks,
                                and corporate campuses
                                requiring accessible navigation.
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
                                universities,
                                and medical institutions.
                            </p>

                        </div>

                    </div>

                    <div class="col-lg-4">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-train-front"></i>
                            </div>

                            <h4>Public Infrastructure</h4>

                            <p>
                                Airports,
                                railway stations,
                                metro stations,
                                government offices,
                                museums,
                                and public buildings.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- ===========================
TYPES OF BRAILLE SIGNAGE
=========================== -->

        <section class="bg-white">

            <div class="container">

                <div class="text-center mb-4">

                    <h2 class="section-title1">
                        Types of <span>Braille Signage</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-4">
                        <div class="industry">
                            Room Identification Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Directional Braille Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Floor Directory Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Lift & Elevator Braille Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Staircase Identification Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Washroom Braille Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Emergency Exit Braille Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Accessible Parking Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Reception & Information Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Hospital Department Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Office Name Plates
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Custom Braille Signage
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
                        Our Braille signage solutions are designed for organizations
                        committed to creating accessible, inclusive, and user-friendly
                        environments. From healthcare facilities to transportation hubs,
                        our tactile signage systems improve navigation and promote
                        independent movement for every visitor.
                    </p>

                </div>

                <div class="row g-4">

                    <div class="col-md-4">
                        <div class="industry">
                            Hospitals & Healthcare Facilities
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
                            Shopping Malls & Retail Stores
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Hotels & Hospitality
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Airports & Metro Stations
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Railway Stations & Bus Terminals
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Government & Public Buildings
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Museums, Libraries & Cultural Centres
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

                            <h5>Precision Braille Manufacturing</h5>

                            <p>
                                Accurate raised lettering,
                                Grade 1 & Grade 2 Braille,
                                and tactile symbols produced
                                with exceptional precision.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-universal-access-circle"></i>

                            <h5>Inclusive Design</h5>

                            <p>
                                Solutions designed to improve
                                accessibility, independence,
                                and confidence for people with
                                visual impairments.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-shield-check"></i>

                            <h5>Durable Materials</h5>

                            <p>
                                Premium acrylic,
                                stainless steel,
                                aluminium, and
                                polycarbonate ensure
                                long-lasting performance.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-tools"></i>

                            <h5>Complete Turnkey Service</h5>

                            <p>
                                From design and fabrication
                                to installation and maintenance,
                                we provide end-to-end
                                Braille signage solutions.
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
                        Make Your Facility Truly Accessible
                    </h2>

                    <p class="mb-4">
                        Partner with <strong>Signage And Design</strong> for premium
                        Braille Signage solutions that combine precision, durability,
                        and inclusive design. From room identification and directional
                        signs to complete accessibility systems, we help create safer,
                        more welcoming environments for everyone.
                    </p>

                    <a href="contact.php" class="btn btn-main btn-lg">
                        Request a Free Consultation
                    </a>

                </div>

            </div>

        </section>

        <!--Site Footer Start-->
        <?php include "footer.php"; ?>