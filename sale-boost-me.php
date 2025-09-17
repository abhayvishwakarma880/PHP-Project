<!DOCTYPE html>
<html lang="zxx">

<!-- Mirrored from html.awaikenthemes.com/proshield/team-single.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 22 Mar 2025 01:59:58 GMT -->

<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="Awaiken">
    <!-- Page Title -->
    <title>Proshield - Cyber Security Services HTML Template</title>
    <!-- Favicon Icon -->
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png">
    <!-- Google Fonts Css-->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&amp;display=swap"
        rel="stylesheet">
    <!-- Bootstrap Css -->
    <link href="css/bootstrap.min.css" rel="stylesheet" media="screen">
    <!-- SlickNav Css -->
    <link href="css/slicknav.min.css" rel="stylesheet">
    <!-- Swiper Css -->
    <link rel="stylesheet" href="css/swiper-bundle.min.css">
    <!-- Font Awesome Icon Css-->
    <link href="css/all.min.css" rel="stylesheet" media="screen">
    <!-- Animated Css -->
    <link href="css/animate.css" rel="stylesheet">
    <!-- Magnific Popup Core Css File -->
    <link rel="stylesheet" href="css/magnific-popup.css">
    <!-- Mouse Cursor Css File -->
    <link rel="stylesheet" href="css/mousecursor.css">
    <!-- Main Custom Css -->
    <link href="css/custom.css" rel="stylesheet" media="screen">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">


    <style>
        /* css by abhay  */

        /* 1st section start  */
        .text-gradient {
            background: linear-gradient(45deg, #ff6a00, #ee0979);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .gradient-underline {
            height: 3px;
            width: 40%;
            background: linear-gradient(90deg, #ff6a00, #ee0979);
            border-radius: 10px;
            animation: slideIn 1.5s ease;
        }

        @keyframes slideIn {
            from {
                width: 0;
                opacity: 0;
            }

            to {
                width: 40%;
                opacity: 1;
            }
        }

        .hover-glow:hover {
            box-shadow: 0 0 12px rgba(255, 106, 0, 0.6);
            transform: translateY(-2px);
            transition: 0.3s ease-in-out;
        }

        .form-animate {
            animation: fadeUp 1.2s ease;
        }

        @keyframes fadeUp {
            from {
                transform: translateY(40px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* 1st section end  */

        /* 2st section start  */
        .service-card {
            transition: all 0.4s ease;
        }

        .service-card:hover {
            transform: translateY(-10px) scale(1.03);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        /* Icon hover rotate */
        .service-icon {
            transition: transform 0.5s ease;
            display: inline-block;
        }

        .service-card:hover .service-icon {
            transform: rotate(-15deg);
        }

        /* 2st section end  */

        /* 3st section start  */
        .benefit-card {
            background: #fff;
            transition: transform 0.5s cubic-bezier(0.68, -0.55, 0.27, 1.55), box-shadow 0.4s ease;
            cursor: pointer;
            transform-origin: center center;
            will-change: transform;
        }

        .benefit-card:hover {
            transform: rotateX(20deg) scale(1.1);
            /* Lift + Scale with bounce */
            box-shadow: 0 30px 50px rgba(0, 0, 0, 0.2);
        }

        .benefit-icon {
            transition: transform 0.6s ease, color 0.3s ease;
            display: inline-block;
        }

        .benefit-card:hover .benefit-icon {
            transform: rotateX(20deg) scale(1.3);
            color: #0d6efd;
        }

        /* 3st section end  */

        /* 4st section start  */

        .process-card {
            background: #fff;
            transition: transform 0.5s cubic-bezier(0.68, -0.55, 0.27, 1.55), box-shadow 0.4s ease;
            cursor: pointer;
            will-change: transform;
            height: 100%;
            /* fix height for all cards */
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .process-card:hover {
            transform: translateY(-10px) scale(1.07);
            box-shadow: 0 30px 50px rgba(0, 0, 0, 0.2);
        }

        .process-number {
            font-size: 1.5rem;
            width: 60px;
            height: 60px;
            line-height: 60px;
            font-weight: bold;
            transition: transform 0.6s ease;
            display: inline-block;
        }

        .process-card:hover .process-number {
            animation: popRotate 0.8s ease forwards;
        }

        @keyframes popRotate {
            0% {
                transform: scale(1) rotate(0deg);
            }

            30% {
                transform: scale(1.1) rotate(15deg);
            }

            50% {
                transform: scale(1.1) rotate(-10deg);
            }

            70% {
                transform: scale(1.1) rotate(5deg);
            }

            100% {
                transform: scale(1.1) rotate(0deg);
            }
        }

        /* 4st section end  */

        /* 5st section start  */
        /* 5st section end  */

        /* 6st section start  */
        .testimonial-card {
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            cursor: pointer;
        }

        .testimonial-card:hover {
            transform: scale(1.05);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }

        .testimonial-card img {
            transition: transform 0.5s ease;
        }

        .testimonial-card:hover img {
            transform: rotate(-10deg) scale(1.1);
        }

        .testimonial-card .fa-star {
            transition: transform 0.3s ease, color 0.3s ease;
        }

        .testimonial-card:hover .fa-star {
            transform: scale(1.2) rotate(15deg);
            color: #0d6efd;
        }

        /* 6st section end  */

        /* 7st section start  */
        .gradient-text {
            background: linear-gradient(90deg, #ffdd00, #ff5f7e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
        }

        .btn.shadow-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .btn.shadow-hover:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .cta-card h2::after {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            bottom: -10px;
            width: 60px;
            height: 4px;
            background: #fff;
            border-radius: 2px;
        }

        /* 7st section end  */

        /* 8st section start  */
        .gradient-text {
            background: linear-gradient(90deg, #0d6efd, #6610f2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradientMove 3s ease-in-out infinite alternate;
        }

        @keyframes gradientMove {
            0% {
                background-position: 0% 50%;
            }

            100% {
                background-position: 100% 50%;
            }
        }

        .contact-card,
        .info-card {
            transition: all 0.5s ease;
        }

        .contact-card:hover,
        .info-card:hover {
            transform: scale(1.05);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
        }

        .btn-gradient {
            background: linear-gradient(90deg, #0d6efd, #6610f2);
            color: #fff;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .btn-gradient:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            color: #fff;
        }

        .icon {
            transition: all 0.4s ease;
        }

        .icon:hover {
            transform: rotate(15deg) scale(1.2);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        /* Floating abstract shapes */
        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            100% {
                transform: translateY(20px);
            }
        }

        /* 8st section end  */

        /* 9st section start  */
        /* 9st section end  */
    </style>

</head>

<style>
    /* General Styling */
    .container-fluid {
        padding: 0 15px;
    }

    .section2-head {
        font-size: 2.2rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 1rem;
    }

    .para {
        font-size: 1.1rem;
        color: #555;
        line-height: 1.6;
    }

    .divider {
        border: 1px solid #FF8500;
        width: 100px;
        margin: 0 auto 2rem;
    }

    /* Banner Section */
    .banner-left-section {
        padding: 2rem;
    }

    .banner-title {
        font-size: 2.8rem;
        font-weight: 700;
        color: #333;
        line-height: 1.2;
    }

    .banner-title2 {
        font-size: 1.2rem;
        color: #555;
    }

    /* Form Styling */
    .form-section-banner {
        background: #fff;
        padding: 2rem;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .form-control {
        padding: 12px;
        border-radius: 8px;
        border: 1px solid #ddd;
        margin-bottom: 1rem;
    }

    .btn-secondary {
        background-color: #FF8500;
        border: none;
        padding: 12px 30px;
        font-weight: 600;
        border-radius: 50px;
        transition: all 0.3s;
    }

    .btn-secondary:hover {
        background-color: #e67600;
        transform: translateY(-2px);
    }

    /* Services Boxes */
    .main-box {
        padding: 15px;
    }

    .box {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        height: 100%;
        transition: all 0.3s;
        border: 1px solid #eee;
    }

    .box:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        border-color: #FF8500;
    }

    .box h4 {
        font-size: 1.3rem;
        color: #333;
    }

    /* Benefits Section */
    .list-unstyled li {
        padding: 10px 0;
        border-bottom: 1px dashed #eee;
    }

    .bi-arrow-right-circle-fill {
        color: #FF8500;
        font-size: 1.2rem;
    }

    /* FAQ Section */
    .faq-question {
        background-color: #FF8500;
        color: white;
        padding: 15px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .faq-question:hover {
        background-color: #e67600;
    }

    .faq-answer {
        padding: 15px;
        background: #f9f9f9;
        border-radius: 0 0 8px 8px;
    }

    /* Testimonials/Comments */
    .comment {
        background: #f9f9f9;
        padding: 15px;
        margin-bottom: 15px;
        border-radius: 8px;
        border-left: 4px solid #FF8500;
    }

    /* Footer */
    .footer-section {
        background: #333;
        color: white;
        padding: 3rem 0;
    }

    .footer-list-heading {
        font-size: 1.3rem;
        color: white;
    }

    .footer-section a {
        color: #ddd;
        text-decoration: none;
        transition: all 0.3s;
    }

    .footer-section a:hover {
        color: #FF8500;
        padding-left: 5px;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .banner-title {
            font-size: 2rem;
        }

        .section2-head {
            font-size: 1.8rem;
        }

        .form-section-banner {
            margin-top: 2rem;
        }
    }

    /* Stats Section */
    .talk-div {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        height: 100%;
    }

    .talk-icon {
        font-size: 2rem;
        color: #FF8500;
    }

    /* How We Work Section */
    .we-work-div {
        padding: 20px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        height: 100%;
    }

    /* Background Banner */
    .bg-banner {
        background: linear-gradient(135deg, #FF8500 0%, #FFA726 100%);
        padding: 3rem 0;
        color: white;
    }

    /* List Group Items */
    .list-group-item {
        border: none;
        padding: 15px;
        margin-bottom: 10px;
        background: #f9f9f9;
        border-radius: 8px;
    }
</style>
</head>

<body>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000, // animation speed (ms)
            once: true      // ek hi baar chale
        });
    </script>
    <!-- Preloader -->
    <div class="preloader">
        <div class="loading-container">
            <div class="loading"></div>
            <div id="loading-icon"><img src="images/loader.svg" alt="Loading..."></div>
        </div>
    </div>

    <!-- Topbar Section Start -->
    <?php include('topbar.php') ?>
    <!-- Topbar Section End -->

    <!-- Header Section -->
    <?php include('header.php') ?>

    <div class="page-header parallaxie">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="wow fadeInUp" data-cursor="-opaque">Sale Boost Page Design</h1>
                        <nav class="wow fadeInUp" data-wow-delay="0.2s">
                            <!-- <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index-2.html">home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">team</li>
                            </ol> -->
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>

    <!-- Hero Section -->

    <!-- 1st section start  -->




    <section class="hero-section py-4 bg-light">
        <div class="container px-3 px-lg-5">
            <div class="row align-items-center justify-content-center g-4">

                <!-- Left Content -->
                <div class="col-lg-6" data-aos="fade-right" data-aos-duration="1200">
                    <!-- Gradient underline heading -->
                    <h1 class="fw-bold display-6 mb-3 lh-base position-relative d-inline-block">
                        Elevate Your <span class="text-gradient">Amazon Sales</span><br>
                        with Expert <span class="text-primary">Boost Services</span>
                    </h1>
                    <div class="gradient-underline mb-3"></div>

                    <p class="lead mb-3 small" style="line-height:1.5;">
                        Maximize your Amazon potential with our comprehensive boost services designed
                        to increase visibility, improve rankings, and drive more sales to your products.
                    </p>

                    <!-- Feature points -->
                    <ul class="list-unstyled small">
                        <li class="mb-2" data-aos="fade-up" data-aos-delay="100"><i
                                class="fas fa-check-circle text-success me-2 fs-6"></i> Increase product visibility</li>
                        <li class="mb-2" data-aos="fade-up" data-aos-delay="200"><i
                                class="fas fa-check-circle text-success me-2 fs-6"></i> Optimize PPC campaigns</li>
                        <li class="mb-3" data-aos="fade-up" data-aos-delay="300"><i
                                class="fas fa-check-circle text-success me-2 fs-6"></i> Enhance conversion rates</li>
                    </ul>

                    <!-- Buttons -->
                    <div data-aos="zoom-in" data-aos-delay="400">
                        <a href="#contact"
                            class="btn btn-primary btn-sm rounded-pill px-3 me-2 shadow-sm hover-glow">Get Started</a>
                        <a href="#services" class="btn btn-outline-secondary btn-sm rounded-pill px-3 hover-glow">Learn
                            More</a>
                    </div>
                </div>

                <!-- Right Form -->
                <div class="col-lg-5" data-aos="fade-left" data-aos-duration="1200">
                    <div class="card shadow border-0 p-3 rounded-4 form-animate">
                        <h5 class="text-center text-primary mb-3 fw-bold">Start Selling Now</h5>
                        <form action="../registration_mr.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="marketplace" value="Amazon.in">
                            <input type="hidden" name="purl" value="/amazon-boost-services/">

                            <div class="mb-2">
                                <input type="text" class="form-control rounded-pill form-control-sm" name="Name"
                                    placeholder="Full Name*" required>
                            </div>

                            <div class="mb-2">
                                <input type="email" class="form-control rounded-pill form-control-sm" name="Email"
                                    placeholder="Email*" required>
                            </div>

                            <div class="mb-2">
                                <div class="row g-1">
                                    <div class="col-4">
                                        <select name="phone_number_code"
                                            class="form-select rounded-pill form-select-sm">
                                            <option value="91">+91</option>
                                            <option value="1">+1</option>
                                            <option value="44">+44</option>
                                        </select>
                                    </div>
                                    <div class="col-8">
                                        <input type="tel" class="form-control rounded-pill form-control-sm" name="Phone"
                                            placeholder="Phone Number*" required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-2">
                                <textarea class="form-control rounded-3 form-control-sm" name="Message" rows="2"
                                    placeholder="Your Message*" required></textarea>
                            </div>

                            <div class="mb-2">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center">
                                            <img src="https://www.digicommerce.in/captcha-generator/img_gen.php"
                                                alt="CAPTCHA" class="img-fluid rounded captcha-img">
                                            <button type="button" class="btn btn-sm btn-outline-secondary ms-2"
                                                onclick="document.querySelector('.captcha-img').src='https://www.digicommerce.in/captcha-generator/img_gen.php?'+Math.random()">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mt-2 mt-md-0">
                                        <input type="text" class="form-control rounded-pill form-control-sm"
                                            name="user_input" placeholder="Enter CAPTCHA*" required>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill shadow-sm hover-glow"
                                name="submit">
                                Get Free Consultation
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 1st section end  -->


    <!-- 2st section start  -->

    <!-- Services Section -->
    <section id="services" class="py-5 bg-light" data-aos="fade-up">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold display-5 text-primary mb-3">Our Amazon <span class="text-gradient">Boost
                        Services</span></h2>
                <div class="gradient-underline mb-3" style="margin:0 auto"></div>
                <p class="lead text-muted">Comprehensive solutions to maximize your Amazon performance</p>
            </div>

            <div class="row g-4">
                <!-- Service Card -->
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
                    <div class="card service-card shadow-lg border-0 h-100 p-4 rounded-4">
                        <div class="text-center mb-3">
                            <i class="fas fa-search-dollar fa-3x text-primary mb-3 service-icon"></i>
                            <h4 class="fw-bold">PPC Campaign Management</h4>
                        </div>
                        <p class="text-muted">Expert setup and optimization of Sponsored Products, Brands, and Display
                            campaigns to drive targeted traffic and maximize ROI.</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Keyword research & targeting</li>
                            <li><i class="fas fa-check text-success me-2"></i>Bid optimization</li>
                            <li><i class="fas fa-check text-success me-2"></i>Performance monitoring</li>
                        </ul>
                    </div>
                </div>

                <!-- Repeat Cards -->
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
                    <div class="card service-card shadow-lg border-0 h-100 p-4 rounded-4">
                        <div class="text-center mb-3">
                            <i class="fas fa-chart-line fa-3x text-primary mb-3 service-icon"></i>
                            <h4 class="fw-bold">SEO Optimization</h4>
                        </div>
                        <p class="text-muted">Comprehensive optimization of product listings to improve organic rankings
                            and conversion rates.</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Title & bullet point optimization</li>
                            <li><i class="fas fa-check text-success me-2"></i>Backend keyword research</li>
                            <li><i class="fas fa-check text-success me-2"></i>A+ Content creation</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
                    <div class="card service-card shadow-lg border-0 h-100 p-4 rounded-4">
                        <div class="text-center mb-3">
                            <i class="fas fa-star fa-3x text-primary mb-3 service-icon"></i>
                            <h4 class="fw-bold">Review Enhancement</h4>
                        </div>
                        <p class="text-muted">Strategic programs to increase positive reviews and manage feedback to
                            build social proof.</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Review generation strategies</li>
                            <li><i class="fas fa-check text-success me-2"></i>Negative feedback management</li>
                            <li><i class="fas fa-check text-success me-2"></i>Brand loyalty programs</li>
                        </ul>
                    </div>
                </div>

                <!-- More Cards... -->
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
                    <div class="card service-card shadow-lg border-0 h-100 p-4 rounded-4">
                        <div class="text-center mb-3">
                            <i class="fas fa-bullhorn fa-3x text-primary mb-3 service-icon"></i>
                            <h4 class="fw-bold">Deals & Promotions</h4>
                        </div>
                        <p class="text-muted">Strategic planning and execution of Lightning Deals, Coupons, and other
                            promotions to boost sales velocity.</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Deal timing optimization</li>
                            <li><i class="fas fa-check text-success me-2"></i>Promotion strategy</li>
                            <li><i class="fas fa-check text-success me-2"></i>Performance tracking</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
                    <div class="card service-card shadow-lg border-0 h-100 p-4 rounded-4">
                        <div class="text-center mb-3">
                            <i class="fas fa-store fa-3x text-primary mb-3 service-icon"></i>
                            <h4 class="fw-bold">Store Optimization</h4>
                        </div>
                        <p class="text-muted">Professional design and optimization of your Amazon Store to enhance brand
                            experience and drive conversions.</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Custom store design</li>
                            <li><i class="fas fa-check text-success me-2"></i>Navigation optimization</li>
                            <li><i class="fas fa-check text-success me-2"></i>Content strategy</li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
                    <div class="card service-card shadow-lg border-0 h-100 p-4 rounded-4">
                        <div class="text-center mb-3">
                            <i class="fas fa-tasks fa-3x text-primary mb-3 service-icon"></i>
                            <h4 class="fw-bold">Competitor Analysis</h4>
                        </div>
                        <p class="text-muted">In-depth analysis of competitor strategies to identify opportunities and
                            gain competitive advantage.</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Pricing analysis</li>
                            <li><i class="fas fa-check text-success me-2"></i>Keyword gap analysis</li>
                            <li><i class="fas fa-check text-success me-2"></i>Promotion tracking</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section py-5 bg-primary text-white" data-aos="fade-up">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-item shadow-lg p-4 rounded-4">
                        <div class="stat-number h2 fw-bold">40K+</div>
                        <p class="mb-0">Satisfied Clients</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-item shadow-lg p-4 rounded-4">
                        <div class="stat-number h2 fw-bold">8+</div>
                        <p class="mb-0">Years Experience</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-item shadow-lg p-4 rounded-4">
                        <div class="stat-number h2 fw-bold">8L+</div>
                        <p class="mb-0">Daily Orders</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-item shadow-lg p-4 rounded-4">
                        <div class="stat-number h2 fw-bold">8Cr+</div>
                        <p class="mb-0">Daily Revenue</p>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <!-- 2st section end  -->


    <!-- 3rd section start  -->
    <!-- Benefits Section -->

    <section class="py-5 bg-light" data-aos="fade-up">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold display-5 text-primary mb-3">Why Choose Our Amazon <span class="text-gradient">Boost
                        Services</span></h2>
                <p class="lead text-muted">We deliver measurable results that impact your bottom line</p>
            </div>

            <div class="row g-4">
                <!-- Left Column -->
                <div class="col-lg-6">
                    <div class="benefit-card shadow-sm p-4 rounded-4 mb-4" data-aos="zoom-in" data-aos-delay="300">
                        <h5 class="fw-bold">
                            <i class="fas fa-chart-pie text-primary me-2 benefit-icon"></i>
                            Increased Sales Velocity
                        </h5>
                        <p class="text-muted mt-2">
                            Our strategies are designed to accelerate your sales growth through targeted campaigns and
                            optimization techniques.
                        </p>
                    </div>

                    <div class="benefit-card shadow-sm p-4 rounded-4 mb-4" data-aos="zoom-in" data-aos-delay="300">
                        <h5 class="fw-bold">
                            <i class="fas fa-search text-primary me-2 benefit-icon"></i>
                            Improved Search Visibility
                        </h5>
                        <p class="text-muted mt-2">
                            We optimize your listings to rank higher in Amazon search results, putting your products in
                            front of more buyers.
                        </p>
                    </div>

                    <div class="benefit-card shadow-sm p-4 rounded-4 mb-4" data-aos="zoom-in" data-aos-delay="300">
                        <h5 class="fw-bold">
                            <i class="fas fa-dollar-sign text-primary me-2 benefit-icon"></i>
                            Higher Conversion Rates
                        </h5>
                        <p class="text-muted mt-2">
                            By enhancing your product pages and targeting the right audience, we help convert more
                            browsers into buyers.
                        </p>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-lg-6">
                    <div class="benefit-card shadow-sm p-4 rounded-4 mb-4" data-aos="zoom-in" data-aos-delay="300">
                        <h5 class="fw-bold">
                            <i class="fas fa-trophy text-primary me-2 benefit-icon"></i>
                            Competitive Advantage
                        </h5>
                        <p class="text-muted mt-2">
                            Stay ahead of competitors with our data-driven strategies and continuous optimization
                            approach.
                        </p>
                    </div>

                    <div class="benefit-card shadow-sm p-4 rounded-4 mb-4" data-aos="zoom-in" data-aos-delay="300">
                        <h5 class="fw-bold">
                            <i class="fas fa-cogs text-primary me-2 benefit-icon"></i>
                            Full-Service Management
                        </h5>
                        <p class="text-muted mt-2">
                            We handle all aspects of your Amazon advertising so you can focus on other areas of your
                            business.
                        </p>
                    </div>

                    <div class="benefit-card shadow-sm p-4 rounded-4 mb-4" data-aos="zoom-in" data-aos-delay="300">
                        <h5 class="fw-bold">
                            <i class="fas fa-lightbulb text-primary me-2 benefit-icon"></i>
                            Strategic Insights
                        </h5>
                        <p class="text-muted mt-2">
                            Regular reporting and analysis provide actionable insights to continually improve
                            performance.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <!-- 3rd section end  -->



    <!-- 4th section start  -->
    <!-- Process Section -->


    <section class="py-5 bg-light" data-aos="fade-up">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold display-5 text-primary mb-3">Our Proven <span class="text-gradient">Process</span>
                </h2>

                <p class="lead text-muted">A systematic approach to maximizing your Amazon success</p>
            </div>

            <div class="row g-4">
                <!-- Step 1 -->
                <div class="col-md-3" data-aos="zoom-in" data-aos-delay="100">
                    <div class="process-card shadow-sm p-4 rounded-4 text-center">
                        <div class="process-number bg-primary text-white rounded-circle mb-3">1</div>
                        <h5 class="fw-bold">Discovery</h5>
                        <p class="text-muted mt-2">We analyze your current Amazon presence and identify growth
                            opportunities.</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="col-md-3" data-aos="zoom-in" data-aos-delay="200">
                    <div class="process-card shadow-sm p-4 rounded-4 text-center">
                        <div class="process-number bg-primary text-white rounded-circle mb-3">2</div>
                        <h5 class="fw-bold">Strategy</h5>
                        <p class="text-muted mt-2">Customized plan development tailored to your business goals.</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="col-md-3" data-aos="zoom-in" data-aos-delay="300">
                    <div class="process-card shadow-sm p-4 rounded-4 text-center">
                        <div class="process-number bg-primary text-white rounded-circle mb-3">3</div>
                        <h5 class="fw-bold">Implementation</h5>
                        <p class="text-muted mt-2">Execution of optimization strategies and campaign setup.</p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="col-md-3" data-aos="zoom-in" data-aos-delay="400">
                    <div class="process-card shadow-sm p-4 rounded-4 text-center">
                        <div class="process-number bg-primary text-white rounded-circle mb-3">4</div>
                        <h5 class="fw-bold">Optimization</h5>
                        <p class="text-muted mt-2">Continuous monitoring and refinement for maximum results.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- 4th section end  -->


    <!-- 5th section start  -->
    <!-- FAQ Section -->

    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title fw-bold display-5 text-primary mb-3">Frequently Asked <span
                        class="text-gradient">Questions</span></h2>
                <p class="lead text-muted">Get answers to common questions about our Amazon Boost Services</p>
            </div>

            <div class="row g-4 justify-content-center">
                <!-- FAQ Item 1 -->
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="faq-card p-4 rounded-4 shadow-sm">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-question-circle faq-icon me-3"></i>
                            <div>
                                <div class="faq-question fw-bold mb-2">What exactly are Amazon Boost Services?</div>
                                <div class="faq-answer text-muted">
                                    <p>Amazon Boost Services are a suite of professional services designed to enhance
                                        your
                                        product visibility, increase sales, and improve overall performance on the
                                        Amazon
                                        marketplace. These services include PPC campaign management, SEO optimization,
                                        review
                                        enhancement, and strategic promotions.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="150">
                    <div class="faq-card p-4 rounded-4 shadow-sm">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-question-circle faq-icon me-3"></i>
                            <div>
                                <div class="faq-question fw-bold mb-2">How long does it take to see results?</div>
                                <div class="faq-answer text-muted">
                                    <p>While some improvements can be seen within the first few weeks (especially with
                                        PPC
                                        campaigns), most comprehensive results become evident within 2-3 months as
                                        optimization
                                        strategies take full effect and Amazon's algorithm responds to the changes.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="faq-card p-4 rounded-4 shadow-sm">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-question-circle faq-icon me-3"></i>
                            <div>
                                <div class="faq-question fw-bold mb-2">Do you work with both new and established Amazon
                                    sellers?</div>
                                <div class="faq-answer text-muted">
                                    <p>Yes, we work with sellers at all stages. For new sellers, we focus on
                                        establishing a
                                        strong foundation. For established sellers, we concentrate on scaling and
                                        optimizing
                                        existing performance.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="250">
                    <div class="faq-card p-4 rounded-4 shadow-sm">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-question-circle faq-icon me-3"></i>
                            <div>
                                <div class="faq-question fw-bold mb-2">What makes your services different from others?
                                </div>
                                <div class="faq-answer text-muted">
                                    <p>Our approach combines data-driven strategies with extensive Amazon marketplace
                                        expertise.
                                        We don't use cookie-cutter solutions - every strategy is customized to your
                                        specific
                                        products, competition, and business goals.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQ Item 5 -->
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="faq-card p-4 rounded-4 shadow-sm">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-question-circle faq-icon me-3"></i>
                            <div>
                                <div class="faq-question fw-bold mb-2">How do you measure success?</div>
                                <div class="faq-answer text-muted">
                                    <p>We track key metrics including sales growth, conversion rates, advertising cost
                                        of sale
                                        (ACoS), organic ranking improvements, and overall profitability. You'll receive
                                        regular
                                        reports showing exactly how your account is performing.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <style>
        .faq-card {
            background: #fff;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }

        .faq-card:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.15);
        }

        .faq-icon {
            font-size: 1.5rem;
            color: #0d6efd;
            transition: transform 0.3s ease, color 0.3s ease;
        }

        .faq-card:hover .faq-icon {
            transform: rotate(20deg) scale(1.2);
            color: #6610f2;
        }

        .faq-question {
            font-size: 1.1rem;
            background: #0d6efd;
        }

        .faq-question:hover {
            background: #6610f2;
        }

        .faq-answer p {
            margin-bottom: 0;
        }

        .faq-icon {
            font-size: 1.5rem;
            color: #0d6efd;
            /* Blue primary color instead of orange */
            transition: transform 0.3s ease, color 0.3s ease;
        }

        .faq-card:hover .faq-icon {
            transform: rotate(20deg) scale(1.2);
            color: #0d6efd;
            /* Hover color matches primary blue */
        }
    </style>


    <!-- 5th section end  -->



    <!-- 6th section start  -->
    <!-- Testimonials Section -->


    <section class="py-5 bg-light" data-aos="fade-up">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title fw-bold text-primary">What Our Clients Say</h2>
                <p class="lead text-muted">Success stories from satisfied Amazon sellers</p>
            </div>

            <div class="row g-4">
                <!-- Testimonial Card -->
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
                    <div
                        class="testimonial-card p-4 bg-white shadow-lg rounded-4 h-100 position-relative overflow-hidden">
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3">
                                <img src="https://randomuser.me/api/portraits/women/45.jpg" alt="Client"
                                    class="rounded-circle border border-3 border-primary" width="60">
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">Sarah Johnson</h5>
                                <small class="text-muted">Home Goods Seller</small>
                            </div>
                        </div>
                        <p class="text-muted">"Working with Digicommerce transformed our Amazon business. Our sales
                            increased by 300% within 6 months of using their boost services. Their PPC management alone
                            was worth the investment."</p>
                        <div class="text-primary">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
                    <div
                        class="testimonial-card p-4 bg-white shadow-lg rounded-4 h-100 position-relative overflow-hidden">
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3">
                                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Client"
                                    class="rounded-circle border border-3 border-primary" width="60">
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">Michael Chen</h5>
                                <small class="text-muted">Electronics Brand Owner</small>
                            </div>
                        </div>
                        <p class="text-muted">"The SEO optimization and A+ content services made a dramatic difference
                            in our conversion rates. We went from struggling to get visibility to ranking on page 1 for
                            our main keywords."</p>
                        <div class="text-primary">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
                    <div
                        class="testimonial-card p-4 bg-white shadow-lg rounded-4 h-100 position-relative overflow-hidden">
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3">
                                <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Client"
                                    class="rounded-circle border border-3 border-primary" width="60">
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold">Emily Rodriguez</h5>
                                <small class="text-muted">Beauty Products Seller</small>
                            </div>
                        </div>
                        <p class="text-muted">"Their review enhancement strategies helped us build credibility and
                            social proof. Combined with their PPC expertise, we've been able to scale profitably while
                            maintaining healthy margins."</p>
                        <div class="text-primary">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6th section end  -->



    <!-- 7th section start  -->
    <!-- CTA Section -->


    <section class="py-5 position-relative" style="background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);"
        data-aos="zoom-in">
        <div class="container text-center text-white">
            <div class="cta-card p-5 rounded-4 shadow-lg position-relative"
                style="background: rgba(255,255,255,0.05); backdrop-filter: blur(10px);">
                <h2 class="fw-bold display-5 mb-3 " style="color: #9efb24ff;">Ready to Boost Your Amazon Sales?</h2>
                <p class="lead mb-4">Get started with a free consultation to discuss how we can help grow your Amazon
                    business.</p>
                <a href="#contact" class="btn btn-light btn-lg rounded-pill px-5 shadow-hover">
                    <i class="fas fa-rocket me-2"></i> Get Your Free Strategy Session
                </a>
            </div>
        </div>
    </section>

    <!-- 7th section end  -->



    <!-- 8th section start  -->
    <!-- Contact Section -->



    <section id="contact" class="py-5 position-relative" style="background: linear-gradient(135deg,#f8f9fa,#e9ecef);">
        <div class="container position-relative" style="z-index:2;">
            <!-- Heading -->
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="section-title gradient-text">Contact Us</h2>
                <p class="lead text-muted">Let's discuss how we can help grow your Amazon business</p>
            </div>

            <div class="row g-0 justify-content-center align-items-center">
                <!-- Form Card -->
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="contact-card p-5 rounded-5 shadow-lg bg-white position-relative" data-aos="fade-right">
                        <form action="../registration_mr.php" method="POST">
                            <input type="hidden" name="marketplace" value="Amazon.in">
                            <input type="hidden" name="purl" value="/amazon-boost-services/">

                            <div class="form-floating mb-3">
                                <input type="text" class="form-control form-control-lg" name="Name"
                                    placeholder="Your Name*" required>
                                <label>Your Name*</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="email" class="form-control form-control-lg" name="Email"
                                    placeholder="Email Address*" required>
                                <label>Email Address*</label>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-3">
                                    <select name="phone_number_code" class="form-select form-select-lg">
                                        <option value="91">+91</option>
                                        <option value="1">+1</option>
                                        <option value="44">+44</option>
                                    </select>
                                </div>
                                <div class="col-9">
                                    <div class="form-floating">
                                        <input type="tel" class="form-control form-control-lg" name="Phone"
                                            placeholder="Phone Number*" required>
                                        <label>Phone Number*</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-floating mb-4">
                                <textarea class="form-control form-control-lg" name="Message"
                                    placeholder="How can we help you?*" style="height:120px" required></textarea>
                                <label>How can we help you?*</label>
                            </div>

                            <button type="submit" class="btn btn-gradient w-100 py-3 rounded-pill">Send Message</button>
                        </form>
                    </div>
                </div>

                <!-- Info Card -->
                <div class="col-lg-5 position-relative" style="top:-30px;" data-aos="fade-left">
                    <div class="info-card p-5 rounded-5 shadow-lg bg-white">
                        <div class="info-item d-flex align-items-start mb-4">
                            <div
                                class="icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 fs-5">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h6>Address</h6>
                                <p class="mb-0">Block-A5, LGF, Sector 4, Near Sector 16 Metro Station, Noida (201301)
                                </p>
                            </div>
                        </div>

                        <div class="info-item d-flex align-items-start mb-4">
                            <div
                                class="icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 fs-5">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div>
                                <h6>Phone</h6>
                                <p class="mb-0"><a href="tel:+918851516327" class="text-decoration-none text-dark">+91
                                        8851516327</a></p>
                            </div>
                        </div>

                        <div class="info-item d-flex align-items-start mb-4">
                            <div
                                class="icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 fs-5">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h6>Email</h6>
                                <p class="mb-0"><a href="mailto:info@digicommerce.in"
                                        class="text-decoration-none text-dark">info@digicommerce.in</a></p>
                            </div>
                        </div>

                        <div class="map-container rounded-3 overflow-hidden shadow-sm mt-3">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3503.626226217258!2d77.32033127549893!3d28.58098457569292!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce3df117f72e1%3A0xc7fdb60fd98955dd!2sDigicommerce%20Solutions%20LLP!5e0!3m2!1sen!2sin!4v1713894231838!5m2!1sen!2sin"
                                width="100%" height="220" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Abstract background shapes -->
        <div class="position-absolute top-0 start-0 w-100 h-100" style="z-index:1;overflow:hidden;">
            <div class="shape bg-primary opacity-10 rounded-circle"
                style="width:200px;height:200px;top:10%;left:-50px;position:absolute; animation: float 6s ease-in-out infinite alternate;">
            </div>
            <div class="shape bg-primary opacity-10 rounded-circle"
                style="width:150px;height:150px;bottom:10%;right:-50px;position:absolute; animation: float 5s ease-in-out infinite alternate-reverse;">
            </div>
        </div>
    </section>



    <!-- 8th section end  -->


    <!-- Main Footer Section Start -->
    <?php include('footer.php') ?>
    <!-- Main Footer Section End -->

    <!-- Jquery Library File -->
    <script src="js/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap js file -->
    <script src="js/bootstrap.min.js"></script>
    <!-- Validator js file -->
    <script src="js/validator.min.js"></script>
    <!-- SlickNav js file -->
    <script src="js/jquery.slicknav.js"></script>
    <!-- Swiper js file -->
    <script src="js/swiper-bundle.min.js"></script>
    <!-- Counter js file -->
    <script src="js/jquery.waypoints.min.js"></script>
    <script src="js/jquery.counterup.min.js"></script>
    <!-- Magnific js file -->
    <script src="js/jquery.magnific-popup.min.js"></script>
    <!-- SmoothScroll -->
    <script src="js/SmoothScroll.js"></script>
    <!-- Parallax js -->
    <script src="js/parallaxie.js"></script>
    <!-- MagicCursor js file -->
    <script src="js/gsap.min.js"></script>
    <script src="js/magiccursor.js"></script>
    <!-- Text Effect js file -->
    <script src="js/SplitText.js"></script>
    <script src="js/ScrollTrigger.min.js"></script>
    <!-- YTPlayer js File -->
    <script src="js/jquery.mb.YTPlayer.min.js"></script>
    <!-- Wow js file -->
    <script src="js/wow.min.js"></script>
    <!-- Main Custom js file -->
    <script src="js/function.js"></script>
    <script src="../../demo.awaikenthemes.com/assets/js/theme-panel.js"></script>
</body>

<!-- Mirrored from html.awaikenthemes.com/proshield/team-single.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 22 Mar 2025 01:59:59 GMT -->

</html>