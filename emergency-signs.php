<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> Signage & Design | Emergency Signs </title>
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
    url("assets/images/services/emergency-signs.png");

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
            margin-top: 15px;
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
                font-size: 2.1rem;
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

                        <h1 style="color: #fff;">Emergency & <span style="color: #F6BE27;">Safety Signage</span></h1>

                        <p class="mt-4">
                            Protect lives with reliable emergency and safety signage solutions.
                            At <strong>Signage And Design</strong>, we design, manufacture,
                            and install compliant emergency signage systems that provide
                            clear guidance during critical situations, ensuring safe
                            evacuation and maximum visibility in every environment.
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
                <img src="images/emergency-signage.png"
                    class="img-fluid"
                    alt="Emergency & Safety Signage">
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
                            Emergency & Safety Signage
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
                            Emergency & <span>Safety Signage</span>
                        </h2>

                        <p class="section-text mt-4">
                            During normal operations, emergency signs often go unnoticed.
                            However, in critical situations such as fire, power failures,
                            smoke, or structural emergencies, they become one of the most
                            important communication tools inside a building. When every
                            second matters, clear guidance can save lives.
                        </p>

                        <p class="section-text">
                            At <strong>Signage And Design</strong>, we develop emergency
                            and safety signage systems that guide occupants safely toward
                            exits, assembly points, refuge areas, fire equipment, and
                            emergency facilities. Every sign is designed for maximum
                            visibility, readability, and long-term performance.
                        </p>

                        <p class="section-text">
                            Our approach goes beyond compliance. We carefully consider
                            sign placement, viewing distance, illumination, redundancy,
                            and applicable safety standards to ensure every building
                            continues communicating clearly—even during the most
                            challenging situations.
                        </p>

                    </div>

                </div>

            </div>

        </section>

        <!-- ===========================
SERVICES
=========================== -->

        <section class="bg-white">

            <div class="container">

                <div class="text-center mb-4">

                    <h2 class="section-title1">
                        Why Emergency <span>Safety Signage Matters</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-signpost-split"></i>
                            </div>

                            <h4>Clear Direction</h4>

                            <p>
                                Guides occupants safely toward exits, assembly
                                points, refuge areas, and emergency equipment
                                during critical situations.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-lightbulb"></i>
                            </div>

                            <h4>Visible During Power Loss</h4>

                            <p>
                                Photoluminescent and illuminated signage remains
                                visible in darkness, smoke, and power failures
                                when guidance is needed most.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-shield-check"></i>
                            </div>

                            <h4>Safer Evacuation</h4>

                            <p>
                                Reduces panic, prevents congestion, and supports
                                faster, safer, and more organized evacuation
                                procedures.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-patch-check"></i>
                            </div>

                            <h4>Code Compliance</h4>

                            <p>
                                Designed to comply with applicable safety
                                regulations while improving overall building
                                preparedness.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- ===========================
PROCESS
=========================== -->

        <section>

            <div class="container">

                <div class="text-center mb-4">

                    <h2 class="section-title1">
                        Our Safety Planning <span>Process</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">1</div>

                            <h5>Site Assessment</h5>

                            <p>
                                Evaluate building layout, evacuation routes,
                                emergency exits, and safety equipment locations.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">2</div>

                            <h5>Safety Planning</h5>

                            <p>
                                Identify sign locations, viewing distances,
                                emergency pathways, and regulatory requirements.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">3</div>

                            <h5>Manufacturing</h5>

                            <p>
                                Produce durable emergency signs using premium
                                materials, standardized graphics, and
                                photoluminescent technology.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">4</div>

                            <h5>Professional Installation</h5>

                            <p>
                                Install signage at prescribed heights and
                                strategic locations for maximum visibility
                                and effectiveness.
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

                    <h2 class="fw-bold section-title1">
                        Materials, Visibility & <span>Manufacturing</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-layers"></i>

                            <h5>Durable Materials</h5>

                            <p>
                                Manufactured using aluminium, stainless steel,
                                rigid PVC, photoluminescent sheets, and
                                fire-retardant materials for long-term reliability.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-palette"></i>

                            <h5>High-Visibility Graphics</h5>

                            <p>
                                Standardized pictograms, high-contrast colours,
                                UV printing, screen printing, and protective
                                overlays for superior readability.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-lightbulb"></i>

                            <h5>Maximum Visibility</h5>

                            <p>
                                Glow-in-the-dark films, reflective materials,
                                edge-lit and back-lit options ensure guidance
                                during power failures and low-light conditions.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-shield-check"></i>

                            <h5>Long-Term Performance</h5>

                            <p>
                                Built to withstand cleaning chemicals,
                                scratches, fading, moisture, and continuous
                                indoor or outdoor exposure.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- ===========================
FABRICATION
=========================== -->

        <section>

            <div class="container">

                <div class="text-center mb-4">

                    <h2 class="section-title1">
                        Advanced <span>Safety Sign Manufacturing</span>
                    </h2>

                    <p class="section-text">
                        Every emergency sign is manufactured to remain visible,
                        durable, and compliant with safety standards, ensuring
                        dependable performance when people need it most.
                    </p>

                </div>

                <div class="row g-4">

                    <div class="col-lg-4">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-gear"></i>
                            </div>

                            <h4>Precision Fabrication</h4>

                            <p>
                                CNC cutting, laser cutting,
                                UV printing, screen printing,
                                vinyl graphics, and precision finishing
                                ensure consistent quality.
                            </p>

                        </div>

                    </div>

                    <div class="col-lg-4">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-lightning-charge"></i>
                            </div>

                            <h4>Emergency Visibility</h4>

                            <p>
                                Photoluminescent technology,
                                reflective graphics, LED illumination,
                                and protective coatings deliver
                                maximum visibility.
                            </p>

                        </div>

                    </div>

                    <div class="col-lg-4">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-building-check"></i>
                            </div>

                            <h4>Code-Compliant Installation</h4>

                            <p>
                                Installed at prescribed heights
                                and strategic locations to maximize
                                visibility and support safe evacuation.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- ===========================
EMERGENCY SIGN TYPES
=========================== -->

        <section class="bg-white">

            <div class="container">

                <div class="text-center mb-4">

                    <h2 class="section-title1">
                        Types of <span>Emergency & Safety Signage</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-4">
                        <div class="industry">
                            Emergency Exit Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Fire Exit Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Fire Extinguisher Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Assembly Point Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            First Aid Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Refuge Area Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Fire Hose Reel Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Fire Alarm Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Staircase Exit Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            No Smoking Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Mandatory Safety Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Hazard Warning Signs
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
                        Our emergency and safety signage solutions are designed to protect
                        occupants and support regulatory compliance across commercial,
                        industrial, institutional, and public environments.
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
                            Corporate Offices
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Shopping Malls
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Hotels & Hospitality
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Educational Institutions
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Airports & Metro Stations
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Manufacturing Facilities
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Warehouses & Logistics Parks
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Government Buildings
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

                    <h2 class="section-title1 fw-bold">
                        Why Choose Signage And <span>Design?</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-shield-fill-check"></i>

                            <h5>Safety First</h5>

                            <p>
                                Every signage system is planned with occupant
                                safety, visibility, and efficient evacuation
                                as the highest priority.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-patch-check-fill"></i>

                            <h5>Standards Compliance</h5>

                            <p>
                                Designed to align with applicable safety
                                regulations, standardized symbols,
                                and installation guidelines.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-lightbulb-fill"></i>

                            <h5>Reliable Visibility</h5>

                            <p>
                                High-quality photoluminescent,
                                reflective, and illuminated signage
                                ensures dependable performance during emergencies.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-tools"></i>

                            <h5>Complete Solutions</h5>

                            <p>
                                From planning and design to manufacturing
                                and installation, we deliver complete
                                emergency signage systems.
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
                        Build a Safer Environment with Reliable Signage
                    </h2>

                    <p class="mb-4">
                        Whether you're developing a hospital, corporate office,
                        shopping mall, hotel, industrial facility, or educational
                        campus, Signage And Design provides complete emergency and
                        safety signage solutions that improve preparedness, enhance
                        visibility, and help protect lives when every second counts.
                    </p>

                    <a href="contact.php" class="btn btn-main btn-lg">
                        Request a Free Consultation
                    </a>

                </div>

            </div>

        </section>

        <!--Site Footer Start-->
        <?php include "footer.php"; ?>