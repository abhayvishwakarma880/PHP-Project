<!DOCTYPE html>
<html lang="zxx">

<!-- Mirrored from html.awaikenthemes.com/proshield/team.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 22 Mar 2025 01:59:57 GMT -->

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
</head>

<body>

    <!-- Preloader Start -->
    <div class="preloader">
        <div class="loading-container">
            <div class="loading"></div>
            <div id="loading-icon"><img src="images/loader.svg" alt=""></div>
        </div>
    </div>
    <!-- Preloader End -->

    <!-- Topbar Section Start -->
    <?php include('topbar.php') ?>
    <!-- Topbar Section End -->

    <!-- Header Start -->
    <?php include('header.php') ?>
    <!-- Header End -->

    <!-- Page Header Start -->
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="wow fadeInUp" data-cursor="-opaque">Amazon Store Page Design</h1>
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
    <!-- Page Header End -->
    <!-- Hero / Banner Section -->
    <div class="container-fluid bg-light py-5">
        <div class="container px-3 px-lg-5">
            <div class="row align-items-center justify-content-center">

                <!-- Text Section -->
                <div class="col-lg-7 mb-4 mb-lg-0">
                    <h1 class="fw-bold text-primary mb-3">Optimize Your Amazon Success: Expert Seller Account Management
                        Services</h1>
                    <p class="lead text-muted">Unlock your full potential on Amazon with our comprehensive seller
                        account management services. From strategic optimization to targeted marketing, we handle it all
                        so you can focus on growing your business. Partner with us to elevate your Amazon presence and
                        achieve unparalleled success.</p>
                    <p class="fw-semibold text-success">Join us to achieve your eCommerce dream</p>
                </div>

                <!-- Form Section -->
                <div class="col-lg-5">
                    <div class="card shadow border-0 rounded-4">
                        <div class="card-body p-4">
                            <h4 class="text-center text-danger mb-3">Start Selling Now</h4>

                            <form action="../registration_mr.php" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="marketplace" value="Amazon.in">
                                <input type="hidden" name="purl" value="/amazon-seller-account-management-services/">

                                <div class="mb-3">
                                    <input type="text" class="form-control" name="Name" placeholder="Full Name*"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <input type="email" class="form-control" name="Email" placeholder="Email Id*"
                                        required>
                                </div>

                                <!-- Hidden honeypot -->
                                <div style="display:none;">
                                    <input type="text" name="email2" value="">
                                </div>

                                <div class="mb-3 row gx-2">
                                    <div class="col-4 col-lg-3">
                                        <select name="phone_number_code" class="form-select" required>
                                            <option value='91'>+91</option>
                                            <option value='1'>+1</option>
                                            <option value='44'>+44</option>
                                            <option value='61'>+61</option>
                                            <!-- Add more codes as needed -->
                                        </select>
                                    </div>
                                    <div class="col-8 col-lg-9">
                                        <input type="tel" name="Phone" class="form-control" placeholder="Phone Number*"
                                            minlength="10" maxlength="10" pattern="\d{10}" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <textarea rows="3" class="form-control" name="Message"
                                        placeholder="Enter Your Message*" maxlength="80" required></textarea>
                                    <small class="form-text text-end text-muted"><span id="remain">80</span> characters
                                        remaining</small>
                                </div>

                                <!-- CAPTCHA -->
                                <div class="mb-3 row align-items-center gx-2">
                                    <div class="col-6 text-center">
                                        <img src="https://www.digicommerce.in/captcha-generator/img_gen.php"
                                            alt="Captcha" class="img-fluid rounded">
                                        <button type="button" onclick="Captcha.refreshCaptcha()"
                                            class="btn btn-sm btn-outline-primary mt-2">
                                            <i class="fa fa-refresh"></i> Refresh
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <input type="text" name="user_input" placeholder="Enter Captcha"
                                            class="form-control" required>
                                    </div>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary fw-semibold rounded-pill">Send
                                        Message</button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Section: Service Details -->
    <div class="container py-5">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-primary">Comprehensive Amazon Seller Account Management Services for Maximum Growth
            </h2>
            <hr class="mx-auto" style="width: 60px; border-top: 3px solid #FF8500;">
        </div>
        <p class="lead text-center text-muted mb-4">Our services are crafted to help you grow your business on the
            world’s largest e-commerce platform. From listing optimization to advertising solutions, we manage every
            aspect to boost visibility, sales, and profits — while you focus on your brand.</p>

        <div class="row g-4 justify-content-center">
            <!-- Example service highlights as cards -->
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold">Listing Optimization & Keyword Research</h5>
                        <p class="card-text text-muted">Improve search rankings and attract more buyers with expertly
                            optimized product listings and targeted keywords.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold">Inventory & Order Management</h5>
                        <p class="card-text text-muted">Seamless handling of stock, pricing strategies, and order
                            fulfillment to ensure consistent performance and customer satisfaction.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold">Advertising & Account Health</h5>
                        <p class="card-text text-muted">Effective advertising campaigns, feedback management, and
                            account health strategies that drive sales and sustain growth.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mb-2 mt-2">
        <div class="row justify-content-center align-items-center">
            <div class="col-lg-8 col-sm-12 text-center">
                <h2 class="section2-head  text-center mt-5 p-0 lh-sm"></h2>
                <p class="para"></p>
            </div>
            <div class="col-lg-4 col-sm-12">
            </div>
        </div>
    </div>
    <div class="m-4"></div>
    <style>
        .faq-section {
            padding: 20px 10px;
            text-align: center;
        }

        .faq-section .container {
            margin: 0 auto;
        }

        .faq-section h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: #2c3e50;
        }

        .faq-section .subtitle {
            font-size: 1.2rem;
            color: #7f8c8d;
            margin-bottom: 30px;
        }

        .faq-section .faq-container {
            display: flex;
            flex-direction: column;
        }

        .faq-section .faq-item {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .faq-section .faq-question {
            width: 100%;
            padding: 15px;
            font-size: 1rem;
            font-weight: bold;
            text-align: left;
            border: none;
            background-color: rgb(252, 224, 184);
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .faq-section .faq-question:hover {
            background-color: #000;
            color: #fff;
        }

        .faq-section .faq-answer {
            overflow: hidden;
            transition: max-height 0.3s ease, padding 0.3s ease;
            padding: 0 15px;
            background-color: #fff;
        }

        .faq-section .faq-answer p {
            font-size: 0.9rem;
            color: #34495e;
            padding: 15px 0;
        }

        .faq-section .faq-item.active .faq-answer {
            max-height: 200px;
            /* Adjust based on content */
            padding: 15px;
        }

        @media (max-width: 768px) {
            .faq-section h1 {
                font-size: 2rem;
            }

            .faq-section .subtitle {
                font-size: 1rem;
            }

            .faq-section .faq-question {
                font-size: 0.9rem;
            }
        }
    </style>
    <!-- Hero Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h1 class="display-5 fw-bold mb-4">Amazon Seller Account Management Services</h1>
                    <p class="lead mb-4">Welcome to DigiCommerce Solutions, your gateway to unparalleled success in the
                        e-commerce landscape! As the world's No. 1 e-commerce enabler, we pride ourselves on
                        revolutionizing businesses with our cutting-edge solutions.</p>
                    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                        <a href="#contact" class="btn btn-primary btn-lg px-4 gap-3">Get Started</a>
                        <a href="#services" class="btn btn-outline-secondary btn-lg px-4">Our Services</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="fw-bold mb-3">Our Amazon Seller Services</h2>
                    <p class="lead text-muted">Grow your Amazon business with our comprehensive suite of services</p>
                    <hr class="mx-auto" style="width: 100px; height: 3px; background-color: #FF8500;">
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-gear text-primary fs-4"></i>
                                </div>
                                <h5 class="card-title mb-0">Full Account Management</h5>
                            </div>
                            <p class="card-text">Amazon.in seller account management services refer to the processes and
                                activities involved in managing an Amazon.in seller account...</p>
                            <a href="#" class="btn btn-sm btn-outline-primary">Learn More</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-success bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-list-ul text-success fs-4"></i>
                                </div>
                                <h5 class="card-title mb-0">Product Listing & Cataloging</h5>
                            </div>
                            <p class="card-text">An Amazon.in product listing is a page on the Amazon.in marketplace
                                that provides all the information about a specific product....</p>
                            <a href="#" class="btn btn-sm btn-outline-success">Learn More</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-info bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-megaphone text-info fs-4"></i>
                                </div>
                                <h5 class="card-title mb-0">Advertising & Marketing</h5>
                            </div>
                            <p class="card-text">DigiCommerce provides Amazon.in boost services to their clients that
                                help to increase sales via Account health management, listing, promotion etc....</p>
                            <a href="#" class="btn btn-sm btn-outline-info">Learn More</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-warning bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-calculator text-warning fs-4"></i>
                                </div>
                                <h5 class="card-title mb-0">USA FBA Calculator</h5>
                            </div>
                            <p class="card-text">Becoming an Amazon.in seller is a good way to grow business and opting
                                for FBA is even better because you are freed of the burden of shipping...</p>
                            <a href="#" class="btn btn-sm btn-outline-warning">Learn More</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-danger bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-shop text-danger fs-4"></i>
                                </div>
                                <h5 class="card-title mb-0">Sell on Amazon</h5>
                            </div>
                            <p class="card-text">Amazon.in Beginners (Guide How to Sell on Amazon.in). Anyone who visits
                                Amazon.in will see that it is a marketplace with thousands of sellers...</p>
                            <a href="#" class="btn btn-sm btn-outline-danger">Learn More</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-secondary bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-headset text-secondary fs-4"></i>
                                </div>
                                <h5 class="card-title mb-0">Full Service & Support</h5>
                            </div>
                            <p class="card-text">At Digicommerce, our client relationships do not start at 9 a.m. and
                                end at 6 p.m. The relationships stay, and we strive to deliver real-time support...</p>
                            <a href="#" class="btn btn-sm btn-outline-secondary">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Business Growth Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="fw-bold mb-3">Grow Your Business with Our Amazon Seller Services</h2>
                    <hr class="mx-auto" style="width: 100px; height: 3px; background-color: #FF8500;">
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title">Key Advantages</h5>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item border-0 ps-0">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Product Listing Optimization Services
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Amazon Advertising Management Services
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Amazon FBA Inventory Management
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Comprehensive Account Management
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    Organic Optimization Strategies
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title">Additional Services</h5>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item border-0 ps-0">
                                    <i class="bi bi-check-circle-fill text-primary me-2"></i>
                                    Training on Selling Successfully on Amazon
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    <i class="bi bi-check-circle-fill text-primary me-2"></i>
                                    Reconciliation Accounting Services
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    <i class="bi bi-check-circle-fill text-primary me-2"></i>
                                    Seller Reinstatement Assistance
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    <i class="bi bi-check-circle-fill text-primary me-2"></i>
                                    Seller Flex Program Management
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    <i class="bi bi-check-circle-fill text-primary me-2"></i>
                                    Competitor Analysis & Strategy
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How We Work Section -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="fw-bold mb-3">How We Work</h2>
                    <p class="lead text-muted">Our strategies enhance visibility, conversions, and account efficiency
                    </p>
                    <hr class="mx-auto" style="width: 100px; height: 3px; background-color: #FF8500;">
                </div>
            </div>

            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="p-4">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                            <i class="bi bi-graph-up-arrow fs-1 text-primary"></i>
                        </div>
                        <h4>Sales Growth</h4>
                        <p>We focus on boosting sales, driving higher conversions, increasing revenue, and ensuring
                            business success in the competitive ecommerce marketplace by implementing strategic
                            solutions.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4">
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                            <i class="bi bi-person-check fs-1 text-success"></i>
                        </div>
                        <h4>Expert Services</h4>
                        <p>We provide expert services like seller account management, product listing optimization, and
                            targeted advertising to elevate your presence and performance on ecommerce platforms.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4">
                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                            <i class="bi bi-tools fs-1 text-warning"></i>
                        </div>
                        <h4>Tailored Solutions</h4>
                        <p>Our approach is meticulously tailored to align with your specific needs and goals, ensuring
                            the implementation of efficient and effective strategies that maximize your potential.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row mb-4">
                <div class="col-12 text-center">
                    <h2 class="fw-bold mb-3">Let's Talk Numbers</h2>
                    <p class="lead">Experience and Mindset in Building Success</p>
                </div>
            </div>

            <div class="row g-4 text-center">
                <div class="col-6 col-md-3">
                    <div class="p-3">
                        <i class="bi bi-people-fill fs-1 mb-3"></i>
                        <h3 class="fw-bold">40k+</h3>
                        <p class="mb-0">Served Clients</p>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="p-3">
                        <i class="bi bi-briefcase-fill fs-1 mb-3"></i>
                        <h3 class="fw-bold">8+</h3>
                        <p class="mb-0">Years Experience</p>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="p-3">
                        <i class="bi bi-headset fs-1 mb-3"></i>
                        <h3 class="fw-bold">8L+</h3>
                        <p class="mb-0">Daily Orders</p>
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <div class="p-3">
                        <i class="bi bi-shop fs-1 mb-3"></i>
                        <h3 class="fw-bold">8Cr+</h3>
                        <p class="mb-0">Daily Revenue</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="fw-bold mb-3">What Makes Us The Best Marketplace Service Provider</h2>
                    <hr class="mx-auto" style="width: 100px; height: 3px; background-color: #FF8500;">
                </div>
            </div>

            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <p>Digicommerce Solutions is a well-established ecommerce service provider with years of
                                experience and expertise with not just Amazon, but also all other popular leading
                                marketplaces like Snapdeal, Flipkart, Ebay, Jiomart, Alibaba and Meesho. In addition,
                                Digicommerce Solutions is an accredited, certified and part of Amazon SPN Service
                                Provider Network.</p>

                            <p>We understand how online marketplaces work. Even more important, we understand the seller
                                dilemmas and expectations, the challenges they face, their opportunities and growth
                                achievable. We are experts thoroughly familiar with each online marketplace and its
                                regulations and assist sellers with full commitment and total Amazon seller support to
                                succeed.</p>

                            <p>Our services fuse together innovation, experience backed with expertise, data analytics
                                and marketing wizardry to assure success. We identify emerging opportunities, help you
                                tap them and use IT as the backbone of operations to succeed in driving sales. We are
                                marketplace gurus, here to change your destiny.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="fw-bold mb-3">Leave Your Feedback</h2>
                    <hr class="mx-auto" style="width: 100px; height: 3px; background-color: #FF8500;">
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <form id="commentForm" action="../registration_cm.php" method="POST">
                                <div class="mb-3">
                                    <input type="text" class="form-control" name="Name" placeholder="Full Name*"
                                        required>
                                </div>
                                <div class="mb-3">
                                    <textarea rows="3" class="form-control" name="Message" maxlength="150" required
                                        placeholder="Enter Your Message*"></textarea>
                                </div>
                                <input type='hidden' name="purl" value='/amazon-seller-account-management-services/'>
                                <input type='hidden' name="marketplace" value='Amazon.in'>
                                <button type="submit" class="btn btn-primary w-100">Submit Comment</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Comments Display -->
            <div class="row mt-4 justify-content-center">
                <div class="col-lg-8" id="commentsSection">
                    <!-- Comments will be loaded here -->
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="fw-bold mb-3">Take Charge of Your Online Business Now</h2>
                    <hr class="mx-auto" style="width: 100px; height: 3px; background-color: #FF8500;">
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <h4 class="mb-4">Start Selling Now</h4>
                            <form action="../registration_mr.php" method="POST">
                                <input type='hidden' name="marketplace" value='Amazon.in'>
                                <input type='hidden' name="purl" value='/amazon-seller-account-management-services/'>

                                <div class="mb-3">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" class="form-control" name="Name" placeholder="Full Name*"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Email address</label>
                                    <input type="email" class="form-control" name="Email" placeholder="Email Id*"
                                        required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Phone Number</label>
                                    <div class="row g-2">
                                        <div class="col-3">
                                            <select name="phone_number_code" class="form-select">
                                                <option value="91">+91</option>
                                                <option value="1">+1</option>
                                                <option value="44">+44</option>
                                            </select>
                                        </div>
                                        <div class="col-9">
                                            <input type="tel" class="form-control" name="Phone"
                                                placeholder="Phone Number*" pattern="\d{10}" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Message</label>
                                    <textarea rows="3" class="form-control" name="Message" maxlength="150" required
                                        placeholder="Enter Your Message*"></textarea>
                                </div>

                                <div class="mb-3">
                                    <div class="row align-items-center">
                                        <div class="col-md-6 mb-2 mb-md-0">
                                            <div class="d-flex align-items-center">
                                                <img src="https://www.digicommerce.in/captcha-generator/img_gen.php"
                                                    alt="Captcha" class="img-fluid me-2">
                                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                                    onclick="Captcha.refreshCaptcha()">
                                                    <i class="bi bi-arrow-clockwise"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" name="user_input"
                                                placeholder="Enter Captcha*" required>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100" name="submit">Send Message</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <h4 class="mb-4">Contact Us</h4>

                            <div class="mb-4">
                                <div class="d-flex align-items-start mb-3">
                                    <i class="bi bi-envelope fs-5 me-3 mt-1"></i>
                                    <div>
                                        <h6 class="mb-1">Email</h6>
                                        <a href="mailto:info@digicommerce.in"
                                            class="text-decoration-none">info@digicommerce.in</a>
                                    </div>
                                </div>

                                <div class="d-flex align-items-start mb-3">
                                    <i class="bi bi-telephone fs-5 me-3 mt-1"></i>
                                    <div>
                                        <h6 class="mb-1">Helpline</h6>
                                        <a href="tel:+918851516327" class="text-decoration-none">+91 8851516327</a>
                                    </div>
                                </div>

                                <div class="d-flex align-items-start">
                                    <i class="bi bi-geo-alt fs-5 me-3 mt-1"></i>
                                    <div>
                                        <h6 class="mb-1">Address</h6>
                                        <p class="mb-0">Block-A5, LGF, Sector 4, Near Sector 16 Metro Station, Noida
                                            (201301)</p>
                                    </div>
                                </div>
                            </div>

                            <div class="ratio ratio-16x9">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3503.626226217258!2d77.32033127549893!3d28.58098457569292!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce3df117f72e1%3A0xc7fdb60fd98955dd!2sDigicommerce%20Solutions%20LLP!5e0!3m2!1sen!2sin!4v1713894231838!5m2!1sen!2sin"
                                    allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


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

<!-- Mirrored from html.awaikenthemes.com/proshield/team.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 22 Mar 2025 01:59:58 GMT -->

</html>