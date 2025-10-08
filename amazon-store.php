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

  <!-- Animate.css -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
    }

    /* 1st section start  */
    .text-gradient {
      background: linear-gradient(90deg, #1E90FF, #00BFFF);
      -webkit-background-clip: text;
      color: transparent;
    }

    /* Input Hover & Focus Effect */
    .hover-effect:focus,
    .hover-effect:hover {
      box-shadow: 0 0 10px rgba(30, 144, 255, 0.6);
      transition: all 0.3s ease-in-out;
    }

    /* Animated Floating Icons */
    .animated-bg {
      position: absolute;
      width: 100%;
      height: 100%;
      top: 0;
      left: 0;
      pointer-events: none;
      overflow: hidden;
      z-index: 0;
    }

    .float-icon {
      position: absolute;
      font-size: 2rem;
      animation: floatAnim 6s ease-in-out infinite;
      opacity: 0.7;
    }

    @keyframes floatAnim {
      0% {
        transform: translateY(0) rotate(0deg);
      }

      50% {
        transform: translateY(-20px) rotate(15deg);
      }

      100% {
        transform: translateY(0) rotate(0deg);
      }
    }

    /* Card above icons */
    .card {
      position: relative;
      z-index: 1;
    }

    /* Gradient Line under heading */
    .gradient-line {
      height: 4px;
      width: 40%;
      background: linear-gradient(90deg, #1288feff, #00eeffff);
      border-radius: 2px;
    }

    /* 1st section end  */


    /* 2st section start  */
    /* Gradient line under heading */
    .gradient-line {
      height: 4px;
      width: 80px;
      background: linear-gradient(90deg, #FF8500, #FF5E00);
      border-radius: 2px;
    }

    /* Gradient text for heading */
    .text-gradient {
      background: linear-gradient(90deg, #1E90FF, #00BFFF);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    /* Service Card Hover Animation */
    .service-card {
      transition: transform 0.4s ease, box-shadow 0.4s ease;
      border-radius: 15px;
      padding: 20px 15px;
    }

    .service-card:hover {
      transform: translateY(-10px) scale(1.03);
      box-shadow: 0 25px 45px rgba(0, 0, 0, 0.15);
    }

    /* Icon Hover Animation */
    .service-icon i {
      transition: transform 0.3s ease, color 0.3s ease;
    }

    .service-card:hover .service-icon i {
      transform: scale(1.2) rotate(10deg);
      color: #FF5E00;
    }

    /* 2st section end  */


    /* 3st section start  */
    .service-card {
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(8px);
      transition: all 0.3s ease;
    }

    .service-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 25px rgba(0, 0, 0, 0.15);
    }

    .icon-box {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 55px;
      height: 55px;
      border-radius: 12px;
      transition: transform 0.3s ease;
    }

    .service-card:hover .icon-box {
      transform: rotate(12deg) scale(1.1);
    }

    /* 3st section end  */


    /* 4st section start  */

    /* Gradient Heading */
    .heading-gradient {
      background: linear-gradient(90deg, #ff7e5f, #feb47b, #ff6a00, #ffcc70);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      display: inline-block;
    }

    /* Service Cards */
    .service-card {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 16px;
      transition: all 0.3s ease-in-out;
    }

    .service-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    /* Icons */
    .icon-anim {
      font-size: 1.3rem;
      transition: transform 0.3s ease;
    }

    .list-group-item:hover .icon-anim {
      transform: scale(1.3) rotate(10deg);
    }

    /* 4st section end  */


    /* 5st section start  */

    /* Gradient Heading */
    .text-gradient {
      background: linear-gradient(90deg, #007bff, #ff8500);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      display: inline-block;
    }

    /* Gradient Underline */
    .gradient-line {
      width: 120px;
      height: 4px;
      background: linear-gradient(90deg, #007bff, #ff8500);
      border: none;
      border-radius: 5px;
    }

    /* Work Cards */
    .work-card {
      transition: all 0.4s ease;
      background: #fff;
    }

    .work-card:hover {
      transform: translateY(-10px) scale(1.03);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    /* Icon Animation */
    .icon-wrapper {
      transition: transform 0.4s ease;
    }

    .work-card:hover .icon-wrapper {
      transform: rotate(15deg) scale(1.2);
    }

    .work-card:hover i {
      animation: bounce 0.8s;
    }

    /* Bounce Animation */
    @keyframes bounce {

      0%,
      100% {
        transform: translateY(0);
      }

      50% {
        transform: translateY(-8px);
      }
    }

    /* 5st section end  */


    /* 6st section start  */


    .text-gradient {
      background: linear-gradient(90deg, #ffdf00, #ff8500);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .gradient-line {
      width: 120px;
      height: 4px;
      background: linear-gradient(90deg, #ffdf00, #ff8500);
      border: none;
      border-radius: 5px;
    }

    /* Cards */
    .stats-card {
      background: rgba(255, 255, 255, 0.1);
      transition: all 0.4s ease;
      border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .stats-card:hover {
      transform: translateY(-10px) scale(1.05);
      background: rgba(255, 255, 255, 0.2);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
    }

    /* Icon Animation */
    .icon-wrapper {
      display: inline-block;
      transition: transform 0.4s ease;
    }

    .stats-card:hover .icon-wrapper {
      transform: rotate(15deg) scale(1.2);
    }

    .stats-card:hover i {
      animation: bounce 0.8s;
    }

    @keyframes bounce {

      0%,
      100% {
        transform: translateY(0);
      }

      50% {
        transform: translateY(-8px);
      }
    }

    /* 6st section end  */


    /* 7st section start  */
    .text-gradient {
      background: linear-gradient(90deg, #ff8500, #ffdf00);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .gradient-line {
      width: 140px;
      height: 4px;
      background: linear-gradient(90deg, #ff8500, #ffdf00);
      border: none;
      border-radius: 5px;
    }

    /* Card Styling */
    .about-card {
      background: #fff;
      border-left: 5px solid #ff8500;
      transition: all 0.4s ease;
    }

    .about-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
      border-left: 5px solid #ffdf00;
    }

    /* Text Animation */
    .fade-text {
      opacity: 0;
      transform: translateY(20px);
      animation: fadeUp 0.8s ease forwards;
    }

    .fade-text:nth-child(1) {
      animation-delay: 0.2s;
    }

    .fade-text:nth-child(2) {
      animation-delay: 0.4s;
    }

    .fade-text:nth-child(3) {
      animation-delay: 0.6s;
    }

    @keyframes fadeUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* 7st section end  */


    /* 8st section start  */
    .text-gradient {
      background: linear-gradient(90deg, #0ea9ff, #66d3ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    /* Card hover */
    .form-card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .form-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    /* Input focus effect */
    .custom-input {
      border-radius: 10px;
      border: 1px solid #ddd;
      transition: 0.3s;
    }

    .custom-input:focus {
      border-color: #0ea9ff;
      box-shadow: 0 0 8px rgba(14, 169, 255, 0.6);
    }

    /* Gradient Button */
    .btn-gradient {
      background: linear-gradient(90deg, #0ea9ff, #66d3ff);
      border: none;
      padding: 12px;
      font-weight: 600;
      border-radius: 10px;
      color: #fff;
      transition: all 0.3s ease-in-out;
    }

    .btn-gradient:hover {
      transform: scale(1.05);
      box-shadow: 0 5px 20px rgba(14, 169, 255, 0.5);
    }

    /* Comments */
    .comment-card {
      background: #fff;
      border-left: 5px solid #0ea9ff;
      animation: fadeInUp 0.6s ease both;
    }

    /* Fade In Animation */
    @keyframes fadeInUp {
      from {
        transform: translateY(20px);
        opacity: 0;
      }

      to {
        transform: translateY(0);
        opacity: 1;
      }
    }

    /* 8st section end  */
  </style>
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

  <!-- 1st section start  -->


  <!-- Amazon Seller Account Management Section Start -->
  <div class="position-relative overflow-hidden bg-light py-5">

    <!-- Floating Animated Icons -->
    <!-- <div class="animated-bg">
      <span class="float-icon" style="top:15%; left:10%;">📦</span>
      <span class="float-icon" style="top:40%; left:80%;">🚚</span>
      <span class="float-icon" style="top:60%; left:30%;">💰</span>
      <span class="float-icon" style="top:75%; left:55%;">📈</span>
    </div> -->

    <div class="container px-3 px-lg-5">
      <div class="row align-items-center justify-content-center">

        <!-- Text Section -->
        <div class="col-lg-7 mb-4 mb-lg-0 animate__animated animate__fadeInLeft" >
          <h1 class="fw-bold text-gradient mb-3 ">
            Optimize Your Amazon Success: Expert Seller Account Management Services
          </h1>
          <div class="gradient-line mb-3"></div>
          <p class="lead text-muted mb-2">
            Unlock your full potential on Amazon with our comprehensive seller account management services.
            From strategic optimization to targeted marketing, we handle it all so you can focus on growing
            your business. Partner with us to elevate your Amazon presence and achieve unparalleled success.
          </p>
          <p class="fw-semibold text-success">Join us to achieve your eCommerce dream</p>
        </div>

        <!-- Form Section -->
        <div class="col-lg-5 animate__animated animate__fadeInRight">
          <div class="card shadow border-0 rounded-4">
            <div class="card-body p-4">
              <h4 class="text-center text-danger mb-3">Start Selling Now</h4>

              <form action="../registration_mr.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="marketplace" value="Amazon.in">
                <input type="hidden" name="purl" value="/amazon-seller-account-management-services/">

                <div class="mb-3">
                  <input type="text" class="form-control rounded-pill shadow-sm hover-effect" name="Name"
                    placeholder="Full Name*" required>
                </div>

                <div class="mb-3">
                  <input type="email" class="form-control rounded-pill shadow-sm hover-effect" name="Email"
                    placeholder="Email Id*" required>
                </div>

                <!-- Hidden honeypot -->
                <div style="display:none;">
                  <input type="text" name="email2" value="">
                </div>

                <div class="mb-3 row gx-2">
                  <div class="col-4 col-lg-3">
                    <select name="phone_number_code" class="form-select rounded-pill shadow-sm hover-effect" required>
                      <option value='91'>+91</option>
                      <option value='1'>+1</option>
                      <option value='44'>+44</option>
                      <option value='61'>+61</option>
                    </select>
                  </div>
                  <div class="col-8 col-lg-9">
                    <input type="tel" name="Phone" class="form-control rounded-pill shadow-sm hover-effect"
                      placeholder="Phone Number*" minlength="10" maxlength="10" pattern="\d{10}" required>
                  </div>
                </div>

                <div class="mb-3">
                  <textarea rows="3" class="form-control rounded-3 shadow-sm hover-effect" name="Message"
                    placeholder="Enter Your Message*" maxlength="80" required></textarea>
                  <small class="form-text text-end text-muted"><span id="remain">80</span> characters
                    remaining</small>
                </div>

                <!-- CAPTCHA -->
                <div class="mb-3 row align-items-center gx-2">
                  <div class="col-6 text-center">
                    <img src="https://www.digicommerce.in/captcha-generator/img_gen.php" alt="Captcha"
                      class="img-fluid rounded shadow-sm mb-2">
                    <button type="button" onclick="Captcha.refreshCaptcha()" class="btn btn-sm btn-outline-primary">
                      <i class="fa fa-refresh"></i> Refresh
                    </button>
                  </div>
                  <div class="col-6">
                    <input type="text" name="user_input" placeholder="Enter Captcha"
                      class="form-control rounded-pill shadow-sm hover-effect" required>
                  </div>
                </div>

                <div class="d-grid mt-3">
                  <button type="submit" class="btn btn-primary fw-semibold rounded-pill shadow-sm hover-effect">Send
                    Message</button>
                </div>
              </form>

            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
  <!-- Amazon Seller Account Management Section End -->

  <!-- Character Count Script -->
  <script>
    const messageInput = document.querySelector('textarea[name="Message"]');
    const remain = document.getElementById('remain');
    messageInput.addEventListener('input', () => {
      const max = messageInput.getAttribute('maxlength');
      remain.textContent = max - messageInput.value.length;
    });
  </script>





  <!-- 1st section end  -->


  <!-- 2nd section start  -->
  <!-- Section: Service Details -->


  <div class="container-fluid bg-light py-5">
    <!-- Heading Section -->
    <div class="text-center mb-5">
      <h2 class="fw-bold text-gradient mb-3" >
        Comprehensive Amazon Seller Account Management Services for Maximum Growth
      </h2>
      <div class="gradient-line mx-auto mb-4"></div>
      <p class="lead text-center text-muted">
        Our services are crafted to help you grow your business on the world’s largest e-commerce platform. From
        listing optimization to advertising solutions, we manage every aspect to boost visibility, sales, and
        profits — while you focus on your brand.
      </p>
    </div>

    <!-- Service Cards -->
    <div class="row g-4 justify-content-center">
      <!-- Card 1 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-lg border-0 service-card" style="animation-delay: 0.2s;">
          <div class="card-body text-center">
            <div class="service-icon mb-3">
              <i class="fa fa-search fa-3x text-primary"></i>
            </div>
            <h5 class="card-title fw-semibold">Listing Optimization & Keyword Research</h5>
            <p class="card-text text-muted">Improve search rankings and attract more buyers with expertly
              optimized product listings and targeted keywords.</p>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-lg border-0 service-card" style="animation-delay: 0.4s;">
          <div class="card-body text-center">
            <div class="service-icon mb-3">
              <i class="fa fa-box fa-3x text-primary"></i>
            </div>
            <h5 class="card-title fw-semibold">Inventory & Order Management</h5>
            <p class="card-text text-muted">Seamless handling of stock, pricing strategies, and order
              fulfillment to ensure consistent performance and customer satisfaction.</p>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-lg border-0 service-card" style="animation-delay: 0.6s;">
          <div class="card-body text-center">
            <div class="service-icon mb-3">
              <i class="fa fa-bullhorn fa-3x text-primary"></i>
            </div>
            <h5 class="card-title fw-semibold">Advertising & Account Health</h5>
            <p class="card-text text-muted">Effective advertising campaigns, feedback management, and
              account health strategies that drive sales and sustain growth.</p>
          </div>
        </div>
      </div>
    </div>
  </div>



  <!-- 2nd section end  -->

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


    /* contact  */
    .contact-container {
      max-width: 1000px;
      /* 👈 section ki width chhoti */
      margin: auto;
    }

    .text-gradient {
      background: linear-gradient(90deg, #0ea9ff, #66d3ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .form-card,
    .info-card {
      border-radius: 10px;
      transition: all 0.3s ease;
    }

    .form-card:hover,
    .info-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 15px rgba(14, 169, 255, 0.25);
    }

    .btn-gradient {
      background: linear-gradient(90deg, #0ea9ff, #66d3ff);
      border: none;
      padding: 10px;
      font-weight: 600;
      border-radius: 6px;
      color: #fff;
      transition: 0.3s ease;
    }

    .btn-gradient:hover {
      transform: scale(1.05);
      box-shadow: 0 4px 10px rgba(14, 169, 255, 0.3);
    }

    .contact-item:hover .contact-icon {
      transform: scale(1.2);
      color: #0078cc;
    }

    .contact-icon {
      transition: all 0.3s ease;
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


  <!-- 3rd section start  -->
  <!-- Services Section -->


  <section id="services" class="py-5" style="background: linear-gradient(135deg, #f8f9fa, #ffffff);">
    <div class="container">
      <!-- Heading -->
      <div class="row mb-5">
        <div class="col-12 text-center">
          <h2 class="fw-bold mb-3 display-5 " style="color:#0ea9ff;">Our Amazon Seller Services</h2>
          <p class="lead text-muted">Grow your Amazon business with our comprehensive suite of services</p>
          <!-- Gradient line -->
          <div class="mx-auto mb-4" style="width:120px; height:4px; border-radius:50px;
          background: linear-gradient(90deg, #ff7e5f, #feb47b);"></div>
        </div>
      </div>

      <!-- Cards -->
      <div class="row g-4">
        <!-- Card 1 -->
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 border-0 shadow-lg rounded-4 p-3 service-card">
            <div class="card-body">
              <div class="d-flex align-items-center mb-3">
                <div class="icon-box bg-primary bg-opacity-10 me-3">
                  <i class="bi bi-gear text-primary fs-2"></i>
                </div>
                <h5 class="card-title mb-0 fw-semibold">Full Account Management</h5>
              </div>
              <p class="card-text text-muted">
                Amazon.in seller account management services refer to the processes and
                activities involved in managing an Amazon.in seller account...
              </p>
              <a href="#" class="btn btn-sm btn-outline-primary">Learn More</a>
            </div>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 border-0 shadow-lg rounded-4 p-3 service-card">
            <div class="card-body">
              <div class="d-flex align-items-center mb-3">
                <div class="icon-box bg-success bg-opacity-10 me-3">
                  <i class="bi bi-list-ul text-success fs-2"></i>
                </div>
                <h5 class="card-title mb-0 fw-semibold">Product Listing & Cataloging</h5>
              </div>
              <p class="card-text text-muted">
                An Amazon.in product listing is a page on the Amazon.in marketplace
                that provides all the information about a specific product....
              </p>
              <a href="#" class="btn btn-sm btn-outline-success">Learn More</a>
            </div>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 border-0 shadow-lg rounded-4 p-3 service-card">
            <div class="card-body">
              <div class="d-flex align-items-center mb-3">
                <div class="icon-box bg-info bg-opacity-10 me-3">
                  <i class="bi bi-megaphone text-info fs-2"></i>
                </div>
                <h5 class="card-title mb-0 fw-semibold">Advertising & Marketing</h5>
              </div>
              <p class="card-text text-muted">
                DigiCommerce provides Amazon.in boost services to their clients that
                help to increase sales via Account health management, listing, promotion etc....
              </p>
              <a href="#" class="btn btn-sm btn-outline-info">Learn More</a>
            </div>
          </div>
        </div>

        <!-- Card 4 -->
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 border-0 shadow-lg rounded-4 p-3 service-card">
            <div class="card-body">
              <div class="d-flex align-items-center mb-3">
                <div class="icon-box bg-warning bg-opacity-10 me-3">
                  <i class="bi bi-calculator text-warning fs-2"></i>
                </div>
                <h5 class="card-title mb-0 fw-semibold">USA FBA Calculator</h5>
              </div>
              <p class="card-text text-muted">
                Becoming an Amazon.in seller is a good way to grow business and opting
                for FBA is even better because you are freed of the burden of shipping...
              </p>
              <a href="#" class="btn btn-sm btn-outline-warning">Learn More</a>
            </div>
          </div>
        </div>

        <!-- Card 5 -->
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 border-0 shadow-lg rounded-4 p-3 service-card">
            <div class="card-body">
              <div class="d-flex align-items-center mb-3">
                <div class="icon-box bg-danger bg-opacity-10 me-3">
                  <i class="bi bi-shop text-danger fs-2"></i>
                </div>
                <h5 class="card-title mb-0 fw-semibold">Sell on Amazon</h5>
              </div>
              <p class="card-text text-muted">
                Amazon.in Beginners (Guide How to Sell on Amazon.in). Anyone who visits
                Amazon.in will see that it is a marketplace with thousands of sellers...
              </p>
              <a href="#" class="btn btn-sm btn-outline-danger">Learn More</a>
            </div>
          </div>
        </div>

        <!-- Card 6 -->
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 border-0 shadow-lg rounded-4 p-3 service-card">
            <div class="card-body">
              <div class="d-flex align-items-center mb-3">
                <div class="icon-box bg-secondary bg-opacity-10 me-3">
                  <i class="bi bi-headset text-secondary fs-2"></i>
                </div>
                <h5 class="card-title mb-0 fw-semibold">Full Service & Support</h5>
              </div>
              <p class="card-text text-muted">
                At Digicommerce, our client relationships do not start at 9 a.m. and
                end at 6 p.m. The relationships stay, and we strive to deliver real-time support...
              </p>
              <a href="#" class="btn btn-sm btn-outline-secondary">Learn More</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>



  <!-- 3rd section end  -->

  <!-- Business Growth Section -->
  <!-- Bootstrap Icons Link (head me add karna mat bhulna) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <section class="py-5" style="background: linear-gradient(135deg, #fdfbfb, #ebedee);">
    <div class="container">
      <!-- Heading -->
      <div class="row mb-5">
        <div class="col-12 text-center">
          <h2 class="fw-bold mb-3 display-6" style="color:#0ea9ff">
            Grow Your Business with Our Amazon Seller Services
          </h2>
          <div class="mx-auto" style="width:120px; height:4px; border-radius:50px;
          background: linear-gradient(90deg, #ff7e5f, #feb47b);"></div>
        </div>
      </div>

      <!-- Cards -->
      <div class="row g-4">
        <!-- Key Advantages -->
        <div class="col-lg-6">
          <div class="card border-0 shadow-lg h-100 service-card">
            <div class="card-body p-4">
              <h5 class="card-title fw-semibold mb-4 text-primary">Key Advantages</h5>
              <ul class="list-group list-group-flush">
                <li class="list-group-item border-0 ps-0 d-flex align-items-center">
                  <i class="bi bi-check-circle-fill text-success me-3 icon-anim"></i>
                  Product Listing Optimization Services
                </li>
                <li class="list-group-item border-0 ps-0 d-flex align-items-center">
                  <i class="bi bi-check-circle-fill text-success me-3 icon-anim"></i>
                  Amazon Advertising Management Services
                </li>
                <li class="list-group-item border-0 ps-0 d-flex align-items-center">
                  <i class="bi bi-check-circle-fill text-success me-3 icon-anim"></i>
                  Amazon FBA Inventory Management
                </li>
                <li class="list-group-item border-0 ps-0 d-flex align-items-center">
                  <i class="bi bi-check-circle-fill text-success me-3 icon-anim"></i>
                  Comprehensive Account Management
                </li>
                <li class="list-group-item border-0 ps-0 d-flex align-items-center">
                  <i class="bi bi-check-circle-fill text-success me-3 icon-anim"></i>
                  Organic Optimization Strategies
                </li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Additional Services -->
        <div class="col-lg-6">
          <div class="card border-0 shadow-lg h-100 service-card">
            <div class="card-body p-4">
              <h5 class="card-title fw-semibold mb-4 text-primary">Additional Services</h5>
              <ul class="list-group list-group-flush">
                <li class="list-group-item border-0 ps-0 d-flex align-items-center">
                  <i class="bi bi-check-circle-fill text-primary me-3 icon-anim"></i>
                  Training on Selling Successfully on Amazon
                </li>
                <li class="list-group-item border-0 ps-0 d-flex align-items-center">
                  <i class="bi bi-check-circle-fill text-primary me-3 icon-anim"></i>
                  Reconciliation Accounting Services
                </li>
                <li class="list-group-item border-0 ps-0 d-flex align-items-center">
                  <i class="bi bi-check-circle-fill text-primary me-3 icon-anim"></i>
                  Seller Reinstatement Assistance
                </li>
                <li class="list-group-item border-0 ps-0 d-flex align-items-center">
                  <i class="bi bi-check-circle-fill text-primary me-3 icon-anim"></i>
                  Seller Flex Program Management
                </li>
                <li class="list-group-item border-0 ps-0 d-flex align-items-center">
                  <i class="bi bi-check-circle-fill text-primary me-3 icon-anim"></i>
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
  <section class="py-5 bg-light">
    <div class="container">
      <!-- Heading Section -->
      <div class="row mb-5">
        <div class="col-12 text-center">
          <h2 class="fw-bold mb-3 text-gradient">How We Work</h2>
          <p class="lead text-muted">
            Our strategies enhance visibility, conversions, and account efficiency
          </p>
          <hr class="mx-auto gradient-line">
        </div>
      </div>

      <!-- Cards Section -->
      <div class="row g-4 text-center">
        <!-- Sales Growth -->
        <div class="col-md-4">
          <div class="work-card h-100 p-4 shadow-sm rounded">
            <div class="icon-wrapper bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
              <i class="bi bi-graph-up-arrow fs-1 text-primary"></i>
            </div>
            <h4 class="fw-semibold">Sales Growth</h4>
            <p class="text-muted">
              We focus on boosting sales, driving higher conversions, increasing
              revenue, and ensuring business success in the competitive ecommerce
              marketplace by implementing strategic solutions.
            </p>
          </div>
        </div>

        <!-- Expert Services -->
        <div class="col-md-4">
          <div class="work-card h-100 p-4 shadow-sm rounded">
            <div class="icon-wrapper bg-success bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
              <i class="bi bi-person-check fs-1 text-success"></i>
            </div>
            <h4 class="fw-semibold">Expert Services</h4>
            <p class="text-muted">
              We provide expert services like seller account management, product
              listing optimization, and targeted advertising to elevate your
              presence and performance on ecommerce platforms.
            </p>
          </div>
        </div>

        <!-- Tailored Solutions -->
        <div class="col-md-4">
          <div class="work-card h-100 p-4 shadow-sm rounded">
            <div class="icon-wrapper bg-warning bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
              <i class="bi bi-tools fs-1 text-warning"></i>
            </div>
            <h4 class="fw-semibold">Tailored Solutions</h4>
            <p class="text-muted">
              Our approach is meticulously tailored to align with your specific
              needs and goals, ensuring the implementation of efficient and
              effective strategies that maximize your potential.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>



  <!-- Stats Section -->
  <section class="py-5 bg-primary text-white">
    <div class="container">
      <!-- Heading -->
      <div class="row mb-4">
        <div class="col-12 text-center">
          <h2 class="fw-bold mb-3 text-gradient">Let's Talk Numbers</h2>
          <p class="lead">Experience and Mindset in Building Success</p>
          <hr class="mx-auto gradient-line" />
        </div>
      </div>

      <!-- Stats -->
      <div class="row g-4 text-center">
        <!-- Clients -->
        <div class="col-6 col-md-3">
          <div class="stats-card p-3 rounded shadow-sm">
            <div class="icon-wrapper mb-3">
              <i class="bi bi-people-fill fs-1"></i>
            </div>
            <h3 class="fw-bold">40k+</h3>
            <p class="mb-0">Served Clients</p>
          </div>
        </div>

        <!-- Years -->
        <div class="col-6 col-md-3">
          <div class="stats-card p-3 rounded shadow-sm">
            <div class="icon-wrapper mb-3">
              <i class="bi bi-briefcase-fill fs-1"></i>
            </div>
            <h3 class="fw-bold">8+</h3>
            <p class="mb-0">Years Experience</p>
          </div>
        </div>

        <!-- Orders -->
        <div class="col-6 col-md-3">
          <div class="stats-card p-3 rounded shadow-sm">
            <div class="icon-wrapper mb-3">
              <i class="bi bi-headset fs-1"></i>
            </div>
            <h3 class="fw-bold">8L+</h3>
            <p class="mb-0">Daily Orders</p>
          </div>
        </div>

        <!-- Revenue -->
        <div class="col-6 col-md-3">
          <div class="stats-card p-3 rounded shadow-sm">
            <div class="icon-wrapper mb-3">
              <i class="bi bi-shop fs-1"></i>
            </div>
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
      <!-- Heading -->
      <div class="row mb-5">
        <div class="col-12 text-center">
          <h2 class="fw-bold mb-3 text-gradient">
            What Makes Us The Best Marketplace Service Provider
          </h2>
          <hr class="mx-auto gradient-line" />
        </div>
      </div>

      <!-- Content Card -->
      <div class="row">
        <div class="col-lg-10 mx-auto">
          <div class="card border-0 shadow-lg about-card">
            <div class="card-body p-4">
              <p class="fade-text">
                Digicommerce Solutions is a well-established ecommerce service
                provider with years of experience and expertise with not just
                Amazon, but also all other popular leading marketplaces like
                Snapdeal, Flipkart, Ebay, Jiomart, Alibaba and Meesho. In
                addition, Digicommerce Solutions is an accredited, certified and
                part of Amazon SPN Service Provider Network.
              </p>

              <p class="fade-text">
                We understand how online marketplaces work. Even more important,
                we understand the seller dilemmas and expectations, the
                challenges they face, their opportunities and growth achievable.
                We are experts thoroughly familiar with each online marketplace
                and its regulations and assist sellers with full commitment and
                total Amazon seller support to succeed.
              </p>

              <p class="fade-text">
                Our services fuse together innovation, experience backed with
                expertise, data analytics and marketing wizardry to assure
                success. We identify emerging opportunities, help you tap them
                and use IT as the backbone of operations to succeed in driving
                sales. We are marketplace gurus, here to change your destiny.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>



  <!-- Testimonials Section -->
  <section class="py-5 bg-light">
    <div class="container">
      <!-- Heading -->
      <div class="row mb-5">
        <div class="col-12 text-center">
          <h2 class="fw-bold mb-3 text-gradient">Leave Your Feedback</h2>
          <hr class="mx-auto" style="width: 100px; height: 3px; background: #0ea9ff; border: none;">
        </div>
      </div>

      <!-- Feedback Form -->
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="card border-0 shadow-lg form-card">
            <div class="card-body p-4">
              <form id="commentForm" action="../registration_cm.php" method="POST">
                <div class="mb-3">
                  <input type="text" class="form-control custom-input" name="Name" placeholder="Full Name*" required>
                </div>
                <div class="mb-3">
                  <textarea rows="3" class="form-control custom-input" name="Message" maxlength="150" required
                    placeholder="Enter Your Message*"></textarea>
                </div>
                <input type="hidden" name="purl" value="/amazon-seller-account-management-services/">
                <input type="hidden" name="marketplace" value="Amazon.in">
                <button type="submit" class="btn btn-gradient w-100">🚀 Submit Comment</button>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Comments Section -->

    </div>
  </section>



  <!-- Contact Section -->
  <section id="contact" class="py-5 bg-light">
    <div class="container contact-container">
      <!-- Heading -->
      <div class="row mb-4" data-aos="fade-left">
        <div class="col-12 text-center">
          <h2 class="fw-bold mb-2 text-gradient">Take Charge of Your Online Business Now</h2>
          <hr class="mx-auto" style="width: 100px; height: 3px; background: #0ea9ff; border-radius: 10px;">
        </div>
      </div>

      <div class="row g-3">
        <!-- Form -->
        <div class="col-lg-7">
          <div class="card border-0 shadow-sm form-card">
            <div class="card-body p-4">
              <h5 class="mb-3 fw-semibold text-primary">Start Selling Now</h5>
              <form>
                <div class="mb-3">
                  <input type="text" class="form-control" placeholder="Full Name*" required>
                </div>
                <div class="mb-3">
                  <input type="email" class="form-control" placeholder="Email Id*" required>
                </div>
                <div class="mb-3 row g-2">
                  <div class="col-4">
                    <select class="form-select">
                      <option>+91</option>
                      <option>+1</option>
                      <option>+44</option>
                    </select>
                  </div>
                  <div class="col-8">
                    <input type="tel" class="form-control" placeholder="Phone*" required>
                  </div>
                </div>
                <div class="mb-3">
                  <textarea rows="3" class="form-control" placeholder="Message*" required></textarea>
                </div>
                <button type="submit" class="btn btn-gradient w-100">🚀 Send</button>
              </form>
            </div>
          </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-5">
          <div class="card border-0 shadow-sm info-card">
            <div class="card-body p-4">
              <h5 class="mb-3 fw-semibold text-primary">Contact Us</h5>
              <div class="sidebar-info">
                <div class="d-flex align-items-start mb-3 contact-item">
                  <i class="bi bi-envelope fs-5 me-2 text-primary contact-icon"></i>
                  <div>
                    <small class="fw-bold">Email</small><br>
                    <a href="mailto:info@digicommerce.in" class="text-decoration-none">info@digicommerce.in</a>
                  </div>
                </div>
                <div class="d-flex align-items-start mb-3 contact-item">
                  <i class="bi bi-telephone fs-5 me-2 text-primary contact-icon"></i>
                  <div>
                    <small class="fw-bold">Helpline</small><br>
                    <a href="tel:+918851516327" class="text-decoration-none">+91 8851516327</a>
                  </div>
                </div>
                <div class="d-flex align-items-start contact-item">
                  <i class="bi bi-geo-alt fs-5 me-2 text-primary contact-icon"></i>
                  <div>
                    <small class="fw-bold">Address</small><br>
                    <small>Block-A5, LGF, Sector 4,<br>Noida (201301)</small>
                  </div>
                </div>
              </div>
              <div class="ratio ratio-16x9 rounded mt-3">
                <iframe src="https://www.google.com/maps/embed?..."></iframe>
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

  <script>
    AOS.init();
  </script>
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

  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
</body>

<!-- Mirrored from html.awaikenthemes.com/proshield/team.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 22 Mar 2025 01:59:58 GMT -->

</html>