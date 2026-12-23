<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> Signage & Design | Wayfinding And Directional Sign </title>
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
            /* background: linear-gradient(135deg, #263E79 0%, #1f3364 100%); */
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
        } */

        /* .hero::after {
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
    url("assets/images/services/wayfinding.png");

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
            margin-top: 20px;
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
                padding: 45px 30px;
            }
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

        <!-- HERO -->
        <section class="hero">
            <div class="hero-bg"></div>
            <div class="container" style="position: relative; z-index: 2;">
                <div class="row align-items-center">

                    <div class="col-lg-7">

                        <h1 style="color: #fff;">Wayfinding & <span style="color: #F6BE27;">Directional Signage</span></h1>

                        <p class="mt-3">
                            Create intuitive navigation experiences with professionally designed
                            wayfinding and directional signage systems. Signage And Design delivers
                            smart, user-focused solutions that improve visitor movement, reduce
                            confusion, and enhance the overall experience across hospitals,
                            corporate offices, educational institutions, airports, shopping malls,
                            and commercial spaces.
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
                <img src="images/wayfinding-signage.png"
                     class="img-fluid"
                     alt="Wayfinding & Directional Signage">
            </div>
            -->

                </div>
            </div>
        </section>

        <!-- BREADCRUMB -->
        

        <!-- ABOUT -->
        <section>
            <div class="container">
                <div class="row align-items-center g-5">

                    <div class="col-lg-12">

                        <h2 class="section-title1">
                            Wayfinding & <span>Directional Signage</span>
                        </h2>

                        <p class="section-text mt-4">
                            Modern buildings are increasingly complex—from multi-specialty hospitals
                            and IT parks to shopping malls, universities, airports, and corporate
                            campuses. Visitors should never have to stop repeatedly to ask for
                            directions. A well-designed wayfinding system transforms complicated
                            environments into intuitive journeys that help people move confidently
                            and efficiently.
                        </p>

                        <p class="section-text">
                            At <strong>Signage And Design</strong>, we design intelligent
                            wayfinding systems that combine functionality with aesthetics.
                            Every sign is strategically positioned, carefully designed, and
                            integrated into the architecture so visitors naturally find their
                            destination without confusion.
                        </p>

                        <p class="section-text">
                            Our philosophy is simple—the best wayfinding system is one people
                            rarely notice because it effortlessly guides them to the right place.
                        </p>

                    </div>

                </div>
            </div>
        </section>

        <!-- SERVICES -->
        <section class="bg-white">

            <div class="container">

                <div class="text-center mb-4">
                    <h2 class="section-title1">
                        Benefits of Effective <span>Wayfinding</span>
                    </h2>
                </div>

                <div class="row g-4">

                    <div class="col-md-6 col-lg-3">
                        <div class="service-card">
                            <div class="icon-box">
                                <i class="bi bi-signpost-2"></i>
                            </div>
                            <h4>Easy Navigation</h4>
                            <p>
                                Helps first-time visitors confidently reach their destination
                                without asking for directions.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="service-card">
                            <div class="icon-box">
                                <i class="bi bi-heart-pulse"></i>
                            </div>
                            <h4>Reduced Anxiety</h4>
                            <p>
                                Creates a stress-free experience in hospitals,
                                government offices, and public buildings.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="service-card">
                            <div class="icon-box">
                                <i class="bi bi-stopwatch"></i>
                            </div>
                            <h4>Improved Efficiency</h4>
                            <p>
                                Reduces delays, wrong turns, and unnecessary staff assistance.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="service-card">
                            <div class="icon-box">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <h4>Emergency Safety</h4>
                            <p>
                                Supports safe and organized evacuation during emergency situations.
                            </p>
                        </div>
                    </div>

                </div>

            </div>

        </section>

        <!-- PROCESS -->
        <section>

            <div class="container">

                <div class="text-center mb-4">
                    <h2 class="section-title1">
                        Our Wayfinding <span>Approach</span>
                    </h2>
                </div>

                <div class="row g-4">

                    <div class="col-md-3">
                        <div class="process-box">
                            <div class="step">1</div>
                            <h5>Site Analysis</h5>
                            <p>
                                Understanding visitor flow, decision points,
                                and circulation patterns.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="process-box">
                            <div class="step">2</div>
                            <h5>System Planning</h5>
                            <p>
                                Creating a clear hierarchy of information,
                                icons, colours, and typography.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="process-box">
                            <div class="step">3</div>
                            <h5>Manufacturing</h5>
                            <p>
                                Precision fabrication using premium materials
                                and advanced production technologies.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="process-box">
                            <div class="step">4</div>
                            <h5>Installation</h5>
                            <p>
                                Professional installation ensuring durability,
                                visibility, and long-term performance.
                            </p>
                        </div>
                    </div>

                </div>

            </div>

        </section>

        <!-- WHY -->
        <section class="why bg-white">

            <div class="container">

                <div class="text-center mb-4">
                    <h2 class=" fw-bold">
                        Materials & Manufacturing
                    </h2>
                </div>

                <div class="row g-4">

                    <div class="col-md-6 col-lg-3">
                        <div class="why-card">
                            <i class="bi bi-layers"></i>
                            <h5>Premium Materials</h5>
                            <p>
                                Aluminium, Stainless Steel, ACP,
                                Acrylic, Polycarbonate, and HPL.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="why-card">
                            <i class="bi bi-tools"></i>
                            <h5>Precision Fabrication</h5>
                            <p>
                                CNC Routing, Laser Cutting,
                                UV Printing, and Screen Printing.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="why-card">
                            <i class="bi bi-brightness-high"></i>
                            <h5>Long-Term Durability</h5>
                            <p>
                                Anti-glare finishes with weather-resistant
                                construction for indoor and outdoor use.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <div class="why-card">
                            <i class="bi bi-building"></i>
                            <h5>Complete Solutions</h5>
                            <p>
                                Wall-mounted, suspended,
                                freestanding, indoor and outdoor signage.
                            </p>
                        </div>
                    </div>

                </div>

            </div>

        </section>

        <!-- INDUSTRIES -->
        <section>

            <div class="container">

                <div class="text-center mb-4">
                    <h2 class="section-title1">
                        Industries We <span>Serve</span>
                    </h2>
                </div>

                <div class="row g-4">

                    <div class="col-md-4">
                        <div class="industry">Hospitals & Healthcare</div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">Corporate Offices</div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">Shopping Malls</div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">Airports & Metro Stations</div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">Educational Institutions</div>
                    </div>

                    <div class="col-md-4">
                        <div class="industry">Commercial Complexes</div>
                    </div>

                </div>

            </div>

        </section>

        <!-- CTA -->
        <section>

            <div class="container">

                <div class="cta text-center">

                    <h2 class="fw-bold mb-3">
                        Need a Complete Wayfinding Solution?
                    </h2>

                    <p class="mb-4">
                        Partner with Signage And Design to create intelligent
                        wayfinding systems that improve visitor experience,
                        simplify navigation, and strengthen your brand identity.
                    </p>

                    <a href="contact.php" class="btn btn-main btn-lg">
                        Request a Consultation
                    </a>

                </div>

            </div>

        </section>

        <!--Site Footer Start-->
        <?php include "footer.php"; ?>