<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> Signage & Design | Turnkey Projects </title>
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
    url("assets/images/services/turnkey.png");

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

                        <h1 style="color: #fff;">Turnkey <span style="color: #F6BE27;">Signage Projects</span></h1>

                        <p class="mt-4">
                            Simplify complex signage projects with a single trusted partner.
                            <strong>Signage And Design</strong> delivers complete turnkey
                            signage solutions—from concept and planning to fabrication,
                            installation, and project handover—ensuring consistency,
                            quality, and accountability at every stage.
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
                <img src="images/turnkey-signage-projects.png"
                    class="img-fluid"
                    alt="Turnkey Signage Projects">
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
                            Turnkey Signage Projects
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
                            Complete <span>Turnkey Signage Solutions</span>
                        </h2>

                        <p class="section-text mt-4">
                            Successful signage is never just a collection of individual
                            boards or displays—it is a carefully planned communication
                            system that delivers a consistent experience throughout an
                            entire facility. When different vendors use different
                            materials, finishes, and installation methods, the result
                            is often an inconsistent and confusing environment.
                        </p>

                        <p class="section-text">
                            At <strong>Signage And Design</strong>, we provide complete
                            turnkey signage solutions that manage every phase of the
                            project, including site surveys, planning, design,
                            approvals, prototyping, manufacturing, logistics,
                            installation, and final handover. Our integrated approach
                            ensures every sign reflects the same quality, branding,
                            and design standards.
                        </p>

                        <p class="section-text">
                            With one experienced team overseeing the entire project,
                            clients benefit from streamlined communication, faster
                            execution, consistent quality control, and complete
                            accountability from concept to completion.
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
                        Why Choose <span>Turnkey Signage Projects?</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-grid-1x2-fill"></i>
                            </div>

                            <h4>Unified Design Language</h4>

                            <p>
                                Maintain a consistent visual identity across
                                every building, department, floor, and
                                customer touchpoint.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-patch-check-fill"></i>
                            </div>

                            <h4>Consistent Quality</h4>

                            <p>
                                Standardized materials, fabrication,
                                finishes, and installation methods
                                ensure uniform quality throughout
                                the project.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-clock-history"></i>
                            </div>

                            <h4>On-Time Delivery</h4>

                            <p>
                                Efficient coordination of planning,
                                approvals, manufacturing,
                                logistics, and installation
                                keeps projects on schedule.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-person-check-fill"></i>
                            </div>

                            <h4>Single Point of Contact</h4>

                            <p>
                                One experienced team manages the
                                complete project, ensuring faster
                                communication and complete
                                accountability.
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
                        Our Turnkey <span>Execution Process</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">1</div>

                            <h5>Survey & Planning</h5>

                            <p>
                                Conduct site surveys,
                                understand project requirements,
                                prepare signage strategies,
                                and define project scope.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">2</div>

                            <h5>Design & Approvals</h5>

                            <p>
                                Develop detailed drawings,
                                sign schedules,
                                mock-ups, and obtain
                                client approvals before production.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">3</div>

                            <h5>Manufacturing</h5>

                            <p>
                                Precision fabrication using
                                advanced machinery,
                                quality inspections,
                                and standardized production
                                processes.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="process-box">

                            <div class="step">4</div>

                            <h5>Installation & Handover</h5>

                            <p>
                                Professional installation,
                                final quality inspection,
                                project documentation,
                                and successful handover
                                with complete support.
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

                    <h2 class="section-title1 fw-bold">
                        Materials, Quality Control & <span>Standardization</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-layers-fill"></i>

                            <h5>Standardized Materials</h5>

                            <p>
                                Uniform use of stainless steel,
                                ACP, acrylic, aluminium,
                                premium vinyl, LED modules,
                                and approved material brands
                                across every location.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-check2-square"></i>

                            <h5>Quality Assurance</h5>

                            <p>
                                Every product undergoes
                                strict quality inspections,
                                dimensional checks,
                                finish verification,
                                and performance testing.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-gear-fill"></i>

                            <h5>Advanced Manufacturing</h5>

                            <p>
                                CNC routing,
                                laser cutting,
                                metal fabrication,
                                powder coating,
                                UV printing,
                                and precision assembly.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-tools"></i>

                            <h5>Professional Installation</h5>

                            <p>
                                Standardized fixing systems,
                                concealed frames,
                                chemical anchors,
                                electrical accessories,
                                and safe installation practices.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- ===========================
MANUFACTURING
=========================== -->

        <section>

            <div class="container">

                <div class="text-center mb-4">

                    <h2 class="section-title1">
                        Integrated <span>Manufacturing & Installation</span>
                    </h2>

                    <p class="section-text">
                        Every stage of production is carefully managed to maintain
                        design consistency, structural integrity, and long-term
                        durability across single-site and multi-location projects.
                    </p>

                </div>

                <div class="row g-4">

                    <div class="col-lg-4">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-cpu"></i>
                            </div>

                            <h4>Precision Fabrication</h4>

                            <p>
                                CNC machining,
                                laser cutting,
                                welding,
                                routing,
                                bending,
                                acrylic fabrication,
                                and precision finishing.
                            </p>

                        </div>

                    </div>

                    <div class="col-lg-4">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-brush-fill"></i>
                            </div>

                            <h4>Premium Finishing</h4>

                            <p>
                                Powder coating,
                                PU painting,
                                anodizing,
                                vinyl application,
                                UV printing,
                                lamination,
                                and protective coatings.
                            </p>

                        </div>

                    </div>

                    <div class="col-lg-4">

                        <div class="service-card">

                            <div class="icon-box">
                                <i class="bi bi-building-check"></i>
                            </div>

                            <h4>Site Coordination</h4>

                            <p>
                                Logistics,
                                phased installation,
                                safety management,
                                commissioning,
                                inspection,
                                and final project handover.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- ===========================
TURNKEY SOLUTIONS
=========================== -->

        <section class="bg-white">

            <div class="container">

                <div class="text-center mb-4">

                    <h2 class="section-title1">
                        Scope of <span>Turnkey Signage Projects</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-4">
                        <div class="industry">Wayfinding Signage Systems</div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">Directional Signage</div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">3D Brand Signage</div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">Reception Branding</div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">Emergency & Safety Signage</div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">Braille & Accessibility Signage</div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">Parking Signage</div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">Building Identification Signs</div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">Directory Boards</div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">Digital Signage Integration</div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">Campus Signage Systems</div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">Multi-City Signage Rollouts</div>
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
                        Our turnkey signage solutions are trusted by organizations
                        that require consistent branding, seamless execution, and
                        professional project management across single or multiple
                        locations.
                    </p>

                </div>

                <div class="row g-4">

                    <div class="col-md-4">
                        <div class="industry">
                            Hospitals & Healthcare Campuses
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Corporate Offices & Business Parks
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Shopping Malls & Retail Chains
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
                            Manufacturing Plants
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Government Buildings
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">
                            Smart Cities & Infrastructure Projects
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
                        Why Choose <span>Signage And Design ?</span>
                    </h2>

                </div>

                <div class="row g-4">

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-diagram-3-fill"></i>

                            <h5>Complete Project Management</h5>

                            <p>
                                A single experienced team manages planning,
                                design, manufacturing, logistics,
                                installation, and final project delivery.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-award-fill"></i>

                            <h5>Consistent Quality Standards</h5>

                            <p>
                                Uniform materials, finishes,
                                fabrication methods, and quality
                                inspections across every sign.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-lightning-charge-fill"></i>

                            <h5>Efficient Execution</h5>

                            <p>
                                Streamlined coordination minimizes
                                delays and ensures timely project
                                completion without compromising quality.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="why-card">

                            <i class="bi bi-shield-check"></i>

                            <h5>Single Point Accountability</h5>

                            <p>
                                One trusted partner responsible
                                for every stage of the project,
                                ensuring smooth communication
                                and dependable support.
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
                        Deliver a Complete Signage System with Confidence
                    </h2>

                    <p class="mb-4">
                        Whether you're developing a hospital, corporate campus,
                        airport, university, shopping mall, or multi-location
                        commercial project, <strong>Signage And Design</strong>
                        provides complete turnkey signage solutions that ensure
                        consistent branding, superior quality, timely execution,
                        and long-term performance—all through a single,
                        experienced partner.
                    </p>

                    <a href="contact.php" class="btn btn-main btn-lg">
                        Start Your Turnkey Signage Project
                    </a>

                </div>

            </div>

        </section>

        <!--Site Footer Start-->
        <?php include "footer.php"; ?>