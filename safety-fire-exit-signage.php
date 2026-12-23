<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> Signage & Design | Safety & Fire Exit Signage</title>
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
    url("assets/images/services/safety.png");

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

                        <h1 style="color: #fff;">Safety & <span style="color: #F6BE27;">Fire Exit Signage</span></h1>

                        <p class="mt-4">
                            Protect lives with high-quality
                            <strong>Safety & Fire Exit Signage</strong> from
                            Signage And Design. Our comprehensive safety signage
                            solutions provide clear visual guidance during emergencies,
                            helping occupants locate exits, fire equipment, emergency
                            routes, and assembly points quickly and safely.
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

                <img src="images/fire-exit-signage.png"
                    class="img-fluid"
                    alt="Safety & Fire Exit Signage">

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
                            Safety & Fire Exit Signage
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
                            Premium <span>Safety & Fire Exit Signage Solutions</span>
                        </h2>

                        <p class="section-text mt-4">
                            Safety and Fire Exit Signage is one of the most critical
                            components of any building's emergency preparedness system.
                            During fire, smoke, power failures, or other emergency
                            situations, clearly visible signs guide occupants toward
                            safe exits, emergency equipment, refuge areas, and assembly
                            points, helping minimize confusion and support orderly
                            evacuation.
                        </p>

                        <p class="section-text">
                            At <strong>Signage And Design</strong>, we design,
                            manufacture, and install premium safety signage using
                            durable materials, internationally recognized symbols,
                            high-contrast graphics, and optional photoluminescent
                            technology for enhanced visibility in low-light conditions.
                        </p>

                        <p class="section-text">
                            Our Safety & Fire Exit Signage solutions are suitable for
                            hospitals, schools, airports, shopping malls, hotels,
                            industrial facilities, commercial buildings, residential
                            complexes, and government institutions, helping create
                            safer environments while supporting fire safety and
                            emergency management requirements.
                        </p>

                    </div>

                </div>

            </div>

        </section>

        <!-- ===========================
WHY CHOOSE SAFETY & FIRE EXIT SIGNAGE
=========================== -->

        <section class="bg-white">

            <div class="container">

                <div class="text-center mb-4">

                    <h2 class="section-title1">
                        Why Choose <span>Safety & Fire Exit Signage?</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-shield-check"></i>
                            </div>

                            <h4>Life-Saving Guidance</h4>

                            <p>
                                Clearly directs occupants to
                                emergency exits, escape routes,
                                refuge areas, and assembly points
                                during critical situations.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-lightbulb"></i>
                            </div>

                            <h4>High Visibility</h4>

                            <p>
                                Available with reflective and
                                photoluminescent finishes that
                                remain visible during power
                                failures and low-light conditions.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-fire"></i>
                            </div>

                            <h4>Emergency Preparedness</h4>

                            <p>
                                Helps identify fire extinguishers,
                                hose reels, alarms, first aid
                                equipment, and emergency
                                response facilities instantly.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-building-check"></i>
                            </div>

                            <h4>Standards Compliant</h4>

                            <p>
                                Designed using universally
                                recognized symbols and
                                high-contrast graphics to support
                                modern fire safety requirements.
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
                        Design & <span>Installation Process</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">1</div>

                            <h5>Safety Assessment</h5>

                            <p>
                                Evaluate building layouts,
                                emergency exits,
                                fire protection systems,
                                and evacuation routes.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">2</div>

                            <h5>Custom Sign Design</h5>

                            <p>
                                Create clear graphics,
                                internationally recognized
                                safety symbols, arrows,
                                and emergency instructions.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">3</div>

                            <h5>Precision Manufacturing</h5>

                            <p>
                                Produce durable safety signs
                                using premium materials,
                                UV printing,
                                laser cutting,
                                and protective finishes.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">4</div>

                            <h5>Professional Installation</h5>

                            <p>
                                Install signage at strategic
                                locations to ensure maximum
                                visibility and fast recognition
                                during emergencies.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- ===========================
MATERIALS & MANUFACTURING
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
                                Manufactured using aluminium,
                                stainless steel, acrylic,
                                rigid PVC, ACP, and
                                photoluminescent substrates
                                for superior durability.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-brush-fill"></i>

                            <h5>High Visibility Graphics</h5>

                            <p>
                                High-contrast colours,
                                standardized pictograms,
                                UV printing, and reflective
                                graphics ensure instant
                                recognition in emergencies.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-gear-fill"></i>

                            <h5>Precision Manufacturing</h5>

                            <p>
                                CNC routing, laser cutting,
                                UV printing, screen printing,
                                vinyl plotting, and protective
                                lamination ensure premium quality.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-shield-check"></i>

                            <h5>Long-Term Reliability</h5>

                            <p>
                                Resistant to moisture,
                                UV exposure, chemicals,
                                scratches, and everyday wear,
                                ensuring years of dependable use.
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
                        Applications of <span>Safety & Fire Exit Signage</span>
                    </h2>

                    <p class="section-text">
                        Our safety signage systems are installed across commercial,
                        healthcare, industrial, educational, hospitality, and public
                        infrastructure projects where clear emergency communication
                        and occupant safety are essential.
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
                                business parks,
                                and mixed-use developments
                                requiring comprehensive
                                emergency signage systems.
                            </p>

                        </div>

                    </div>

                    <div class="col-lg-4">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-hospital"></i>
                            </div>

                            <h4>Healthcare Facilities</h4>

                            <p>
                                Hospitals,
                                clinics,
                                laboratories,
                                and healthcare campuses
                                where rapid emergency
                                evacuation is critical.
                            </p>

                        </div>

                    </div>

                    <div class="col-lg-4">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-gear-wide-connected"></i>
                            </div>

                            <h4>Industrial & Public Spaces</h4>

                            <p>
                                Manufacturing plants,
                                warehouses,
                                airports,
                                railway stations,
                                schools, and government buildings.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- ===========================
TYPES OF SAFETY & FIRE EXIT SIGNAGE
=========================== -->

        <section class="bg-white">

            <div class="container">

                <div class="text-center mb-4">

                    <h2 class="section-title1">
                        Types of <span>Safety & Fire Exit Signage</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-4">
                        <div class="industry">
                            Fire Exit Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Emergency Exit Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Escape Route Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Fire Extinguisher Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Fire Hose Reel Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Fire Alarm Identification Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Assembly Point Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Refuge Area Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            First Aid Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Emergency Contact Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Hazard Warning Signs
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Custom Safety Signage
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
                        Our Safety & Fire Exit Signage solutions are trusted across
                        commercial, healthcare, industrial, educational, hospitality,
                        and public infrastructure projects where occupant safety,
                        emergency preparedness, and clear evacuation guidance are
                        essential.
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
                            Corporate Offices & IT Parks
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Shopping Malls & Retail Centres
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Hotels & Hospitality
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Airports, Metro & Railway Stations
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Manufacturing Plants & Warehouses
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
                            Residential & Mixed-Use Developments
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

                            <h5>Premium Safety Materials</h5>

                            <p>
                                High-quality aluminium,
                                stainless steel, acrylic,
                                photoluminescent sheets,
                                and reflective materials ensure
                                maximum durability and visibility.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-shield-check"></i>

                            <h5>Safety-Focused Design</h5>

                            <p>
                                Every sign is engineered with
                                universally recognized symbols,
                                high-contrast colours,
                                and clear messaging for
                                instant recognition.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-tools"></i>

                            <h5>Complete Turnkey Solutions</h5>

                            <p>
                                From site surveys and design
                                to manufacturing, installation,
                                and maintenance, we deliver
                                end-to-end signage solutions.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-patch-check-fill"></i>

                            <h5>Customized Signage Systems</h5>

                            <p>
                                Available in multiple sizes,
                                mounting styles,
                                finishes, and glow options
                                to suit every building
                                and safety requirement.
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
                        Build a Safer Environment with Expert Safety Signage
                    </h2>

                    <p class="mb-4">
                        Partner with <strong>Signage And Design</strong> for premium
                        Safety & Fire Exit Signage that enhances emergency preparedness,
                        supports regulatory compliance, and protects lives. From fire
                        exit signs and evacuation routes to complete life safety signage
                        systems, we deliver durable, high-visibility solutions for every
                        type of facility.
                    </p>

                    <a href="contact.php" class="btn btn-main btn-lg">
                        Request a Free Consultation
                    </a>

                </div>

            </div>

        </section>

        <!--Site Footer Start-->
        <?php include "footer.php"; ?>