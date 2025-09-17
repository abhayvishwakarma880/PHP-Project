<!DOCTYPE html>
<html lang="zxx">

<!-- Mirrored from html.awaikenthemes.com/proshield/blog-single.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 22 Mar 2025 01:59:53 GMT -->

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



  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- AOS Animation CDN -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>


  <!-- Font Awesome CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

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


  <style>
    /* Base Styles */
    body {
      font-family: 'Poppins', sans-serif;
      line-height: 1.6;
      color: #333;
      background-color: #f9f9f9;
    }

    /* Typography */
    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
      font-weight: 700;
      color: #2c3e50;
      margin-bottom: 1rem;
    }

    .banner-title {
      font-size: 2.5rem;
      color: rgb(137, 146, 156);
      line-height: 1.2;
      margin-bottom: 1rem;
    }

    .banner-title2 {
      font-size: 1.1rem;
      color: #555;
    }

    .section2-head {
      font-size: 2.2rem;
      color: rgb(109, 123, 136);
      margin-bottom: 1.5rem;
      position: relative;
      padding-bottom: 15px;
    }

    .section2-head:after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 3px;
      background: #FF8500;
    }

    .para {
      font-size: 1rem;
      color: #555;
      margin-bottom: 1.5rem;
    }

    /* Layout Components */
    .container-fluid {
      padding: 0 15px;
    }

    .carousel-fluid {
      padding: 60px 0;
      background: linear-gradient(135deg, #f5f7fa 0%, #e4e8eb 100%);
    }

    .hero-img-wrap {
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    /* Forms */
    .form-control {
      height: 45px;
      border-radius: 5px;
      border: 1px solid #ddd;
      padding: 10px 15px;
      margin-bottom: 15px;
    }

    .form-control:focus {
      border-color: #FF8500;
      box-shadow: 0 0 0 0.25rem rgba(255, 133, 0, 0.25);
    }

    textarea.form-control {
      min-height: 120px;
    }

    .btn {
      padding: 10px 25px;
      border-radius: 5px;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .btn-secondary {
      background-color: #FF8500;
      border-color: #FF8500;
      color: white;
    }

    .btn-secondary:hover {
      background-color: #e67600;
      border-color: #e67600;
      transform: translateY(-2px);
    }

    .btn-primary {
      background-color: rgb(84, 115, 147);
      border-color: rgb(119, 147, 176);
    }

    /* FAQ Section */
    .faq-section {
      background: white;
      padding: 60px 0;
    }

    .faq-item {
      margin-bottom: 15px;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
      transition: all 0.3s ease;
    }

    .faq-item:hover {
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .faq-question {
      padding: 15px 20px;
      background: #f8f9fa;
      border: none;
      width: 100%;
      text-align: left;
      font-weight: 600;
      color: #2c3e50;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .faq-question:hover {
      background: #FF8500;
      color: white;
    }

    .faq-answer {
      padding: 0 20px;
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease;
    }

    .faq-item.active .faq-answer {
      max-height: 500px;
      padding: 20px;
    }

    /* How We Work Section */
    .how-we-work {
      padding: 60px 0;
      background: #f5f7fa;
    }

    .we-work-div {
      background: white;
      padding: 30px;
      border-radius: 10px;
      height: 100%;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      transition: all 0.3s ease;
    }

    .we-work-div:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .we-work-div h4 {
      color: #FF8500;
      margin: 15px 0;
    }

    /* Stats Section */
    .cont-two {
      background: white;
      color: white;
      padding: 60px 0;
    }

    .talk-div {
      background: rgba(139, 128, 128, 0.1);
      padding: 20px;
      border-radius: 10px;
      margin-bottom: 20px;
      transition: all 0.3s ease;
    }

    .talk-div:hover {
      background: rgba(139, 125, 125, 0.2);
      transform: translateY(-3px);
    }

    .talk-icon {
      font-size: 2rem;
      color: #FF8500;
    }

    /* Contact Section */
    .form-section {
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .form-section1 {
      padding: 30px;
      background: #f8f9fa;
    }

    .form-section2 {
      padding: 30px;
    }

    .contact-icon {
      color: #FF8500;
      font-size: 1.2rem;
      margin-right: 10px;
    }

    .contact-list2 {
      margin-bottom: 20px;
      display: flex;
      align-items: center;
    }

    /* Responsive Adjustments */
    @media (max-width: 992px) {
      .banner-title {
        font-size: 2rem;
      }

      .section2-head {
        font-size: 1.8rem;
      }

      .hero-img-wrap {
        margin-top: 30px;
      }
    }

    @media (max-width: 768px) {
      .banner-title {
        font-size: 1.8rem;
      }

      .section2-head {
        font-size: 1.5rem;
      }

      .we-work-div {
        margin-bottom: 20px;
      }
    }

    /* Animations */
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .fade-in {
      animation: fadeIn 0.6s ease forwards;
    }
  </style>

  <style>
    /* style by abhay  */

    .heading-underline {
      position: relative;
      display: inline-block;
      font-size: 1.8rem;
    }

    .heading-underline::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: -8px;
      width: 0%;
      height: 3px;
      background: linear-gradient(90deg, #007bff, #00c6ff);
      border-radius: 5px;
      animation: underlineSlide 1.5s forwards;
    }

    @keyframes underlineSlide {
      from {
        width: 0%;
      }

      to {
        width: 100%;
      }
    }
    .text-gradient {
        background: linear-gradient(90deg, #007bff, #00c6ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
      }

      .heading-underline {
        position: relative;
        display: inline-block;
        cursor: pointer;
      }

      .heading-underline::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -10px;
        width: 0%;
        height: 4px;
        background: linear-gradient(90deg, #007bff, #00c6ff);
        border-radius: 2px;
        transition: width 0.5s ease-in-out;
      }

      .heading-underline:hover::after {
        width: 100%;
      }

      .hover-card-ams {
        transition: transform 0.35s ease, box-shadow 0.35s ease;
      }

      .hover-card-ams:hover {
        transform: translateY(-8px) scale(1.03);
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.1);
      }


      .gradient-text {
        background: linear-gradient(90deg, #0d6efd, #6610f2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
      }

      /* Gradient line under heading */
      .gradient-line {
        background: linear-gradient(90deg, #0d6efd, #6610f2);
        border: none;
      }

      /* Card Styling */
      .faq-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.08);
        transition: transform 0.4s ease, box-shadow 0.4s ease, background 0.6s ease;
        overflow: hidden;
        padding-top: 50px;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
      }

      .faq-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(120deg, rgba(13, 110, 253, 0.1), rgba(102, 16, 242, 0.1));
        opacity: 0;
        transition: opacity 0.5s ease;
        border-radius: 20px;
      }

      .faq-card:hover {
        transform: translateY(-10px) scale(1.03);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
      }

      .faq-card:hover::before {
        opacity: 1;
      }

      /* Icon circle */
      .icon-circle {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #0d6efd, #6610f2);
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        position: absolute;
        top: -15px;
        left: 50%;
        transform: translateX(-50%);
        opacity: 0;
        transition: all 0.5s ease;
      }

      .faq-card:hover .icon-circle {
        top: 10px;
        opacity: 1;
      }

      /* Card text */
      .faq-card h5 {
        margin-top: 40px;
        font-size: 1.15rem;
      }

      .faq-card p {
        font-size: 0.95rem;
        color: #495057;
      }

      /* AOS fallback */
      [data-aos] {
        opacity: 0;
        transition-property: opacity, transform;
        transition-duration: 1s;
        transition-timing-function: ease;
      }
      .gradient-text {
        background: linear-gradient(90deg, #0d6efd, #6610f2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
      }

      /* Gradient line under heading */
      .divider {
        background: linear-gradient(90deg, #0d6efd, #6610f2);
        border: none;
      }

      /* Benefit Item Card */
      .benefit-item {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.08);
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        position: relative;
        padding-top: 40px;
      }

      .benefit-item:hover {
        transform: translateY(-8px);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
      }

      /* Benefit Number Circle */
      .benefit-number {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #0d6efd, #6610f2);
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.1rem;
        position: absolute;
        top: -20px;
        left: 20px;
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      }

      .benefit-item:hover .benefit-number {
        transform: translateY(-5px) scale(1.1) rotate(-10deg);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
      }

      /* Card Text */
      .benefit-item h4 {
        margin-top: 10px;
        font-size: 1.15rem;
      }

      .benefit-item p {
        font-size: 0.95rem;
        color: #495057;
      }

      /* Responsive adjustments */
      @media (max-width: 767px) {
        .benefit-number {
          left: 15px;
        }
      }



      .gradient-text {
        background: linear-gradient(90deg, #0d6efd, #6610f2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
      }

      /* Gradient line under heading */
      .divider {
        background: linear-gradient(90deg, #0d6efd, #6610f2);
        border: none;
      }

      /* Work Card Styling */
      .work-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.08);
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        position: relative;
        padding-top: 60px;
      }

      .work-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
      }

      /* Icon Circle */
      .work-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #0d6efd, #6610f2);
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        position: absolute;
        top: -30px;
        left: 50%;
        transform: translateX(-50%);
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      }

      .work-card:hover .work-icon {
        transform: translateX(-50%) translateY(-5px) scale(1.1) rotate(-10deg);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
      }

      /* Card Text */
      .work-card h4 {
        margin-top: 15px;
        font-size: 1.25rem;
      }

      .work-card p {
        font-size: 0.95rem;
        color: #495057;
      }

      /* Responsive adjustments */
      @media (max-width: 767px) {
        .work-icon {
          top: -25px;
        }
      }



      .gradient-text {
        background: linear-gradient(90deg, #0d6efd, #6610f2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
      }

      /* Gradient line under heading */
      .gradient-line {
        background: linear-gradient(90deg, #0d6efd, #6610f2);
        border: none;
      }

      /* Card Styling */
      .track-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.08);
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        overflow: hidden;
      }

      .track-card:hover {
        transform: translateY(-10px) scale(1.03);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
      }

      /* Card text */
      .track-card h3 {
        margin-top: 10px;
        font-size: 1.4rem;
      }

      .track-card p {
        font-size: 1rem;
        line-height: 1.6;
        color: #495057;
      }
      .gradient-text {
        background: linear-gradient(90deg, #0d6efd, #6610f2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
      }

      /* Gradient divider line */
      .gradient-line {
        background: linear-gradient(90deg, #0d6efd, #6610f2);
        border: none;
      }

      /* Benefit card */
      .benefit-card {
        background: #fff;
        border-radius: 20px;
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        padding: 30px 25px;
      }

      .benefit-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
      }

      /* Icon animation */
      .icon-card i {
        transition: transform 0.4s ease, text-shadow 0.4s ease;
      }

      .benefit-card:hover .icon-card i {
        transform: translateY(-8px) scale(1.1);
        text-shadow: 0 0 15px rgba(13, 110, 253, 0.6), 0 0 25px rgba(102, 16, 242, 0.4);
      }

      /* Card text */
      .benefit-card h5 {
        font-size: 1.15rem;
      }

      .benefit-card p {
        font-size: 0.95rem;
        line-height: 1.6;
      }

      /* Animate.css fallback */
      .animate__animated {
        animation-duration: 1s;
        animation-fill-mode: both;
      }



      .benefits-list {
        list-style-type: none;
        padding-left: 0;
      }

      .benefit-item {
        margin-bottom: 30px;
        padding: 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
      }

      .feature-icon {
        font-size: 2.5rem;
        color: #0066cc;
        margin-bottom: 15px;
      }




       .gradient-text {
        background: linear-gradient(90deg, #0d6efd, #6610f2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
      }

      /* Gradient line under heading */
      .gradient-line {
        background: linear-gradient(90deg, #0d6efd, #6610f2);
        border: none;
      }

      /* Compact card styling */
      .compact-form-card,
      .contact-card-compact {
        border-radius: 20px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background: #fff;
        padding: 1.8rem;
      }

      .compact-form-card:hover,
      .contact-card-compact:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
      }

      /* Input focus animation */
      .form-input:focus {
        border-color: #6610f2;
        box-shadow: 0 0 8px rgba(102, 16, 242, 0.4);
        outline: none;
      }

      /* Gradient button */
      .btn-gradient {
        background: linear-gradient(90deg, #0d6efd, #6610f2);
        border: none;
        color: #fff;
        padding: 0.55rem 1.5rem;
        font-weight: 500;
        transition: all 0.3s ease;
      }

      .btn-gradient:hover {
        transform: scale(1.05);
        color: #ffF;
        box-shadow: 0 0 12px rgba(102, 16, 242, 0.4), 0 0 22px rgba(13, 110, 253, 0.4);
      }
  </style>



  <body class="text-justify">
    <div class="page-header parallaxie">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-12">
            <!-- Page Header Box Start -->
            <div class="page-header-box">
              <h1 class="wow fadeInUp" data-cursor="-opaque">Account Managment Services</h1>
              <nav class="wow fadeInUp" data-wow-delay="0.2s">
                <!-- <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index-2.html">home</a></li>
                                <li class="breadcrumb-item"><a href="team.html">team</a></li>
                                <li class="breadcrumb-item active" aria-current="page">sophia carter</li>
                            </ol> -->
              </nav>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="container-fluid bg-light py-5">
      <div class="container px-0 px-lg-5">
        <div class="row align-items-center justify-content-center g-4">

          <!-- Left Text Section -->
          <div class="col-lg-7 wow fadeInLeft" data-wow-delay="0.2s">
            <small class="text-uppercase text-primary fw-bold mb-2 d-block">
              Account Management Services
            </small>

            <!-- Animated Heading -->
            <h2 class="fw-bold mb-3 lh-base heading-underline">
              Transform Your <span class="text-gradient">Account Strategy</span> <br>
              and Accelerate <span class="text-primary">Business Growth</span>
            </h2>

            <p class="lead mb-3" style="font-size:1rem; line-height:1.6;">
              Unlock your full business potential with our comprehensive account management services. From strategic
              client portfolio optimization to revenue growth planning, we handle all aspects of client relationship
              management, allowing you to focus on core business growth.
            </p>
            <p class="text-muted mb-4" style="font-size:0.95rem;">
              Partner with us to elevate your client relationships and achieve sustainable growth.
            </p>

            <!-- Feature Points -->
            <ul class="list-unstyled">
              <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Dedicated account strategy team
              </li>
              <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Revenue & growth optimization</li>
              <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Personalized client engagement
                plans</li>
            </ul>
          </div>

          <!-- Right Form Section -->
          <div class="col-lg-5 wow fadeInRight" data-wow-delay="0.3s">
            <div class="card shadow border-0 p-4">
              <h5 class="text-center text-primary mb-3">
                <i class="fas fa-user-edit me-2"></i> Get Started Today
              </h5>
              <form action="../registration_mr.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="service" value="Account Management">

                <div class="mb-3">
                  <input type="text" class="form-control" name="Name" placeholder="Full Name*" required>
                </div>

                <div class="mb-3">
                  <input type="email" class="form-control" name="Email" placeholder="Email Id*" required>
                </div>

                <div class="mb-3">
                  <div class="row g-2">
                    <div class="col-4 col-md-3">
                      <select name="phone_number_code" id="phone_number_code" class="form-select" required>
                        <option value='1'>+1</option>
                        <option value='44'>+44</option>
                        <option value='91' selected>+91</option>
                      </select>
                    </div>
                    <div class="col-8 col-md-9">
                      <input type="tel" placeholder="Phone Number*" name="Phone" class="form-control" minlength="10"
                        maxlength="10" pattern="\d{10}" required>
                    </div>
                  </div>
                </div>

                <div class="mb-3">
                  <textarea rows="3" class="form-control" name="Message" placeholder="Your Business Needs*"
                    maxlength="80" required></textarea>
                  <p class="text-success small mt-1 text-center"><span id="remain">80</span> characters remaining</p>
                </div>

                <div class="text-center">
                  <button type="submit" class="btn btn-primary w-100 mt-2">
                    <i class="fas fa-paper-plane me-1"></i> Request Consultation
                  </button>
                </div>
              </form>
            </div>
          </div>

        </div>
      </div>
    </div>
    <!-- 1st section end  -->

    <div class="container-fluid bg-light py-5 mb-4 mt-4">
      <div class="container">
        <div class="row justify-content-center text-center">
          <div class="col-lg-10">

            <!-- Animated heading-and-underline as before -->
            <h2 class="fw-bold lh-sm mb-3 heading-underline wow fadeInDown" data-wow-delay="0.2s">
              Comprehensive <span class="text-gradient">Account Management</span> <br>
              Services for <span class="text-primary">Business Growth</span>
            </h2>
            <p class="lead text-secondary mb-4 wow fadeInUp" data-wow-delay="0.4s">
              Empowering businesses with strategy, insights, and tools to manage clients effectively.
            </p>

            <!-- Feature cards with hover animation -->
            <div class="row g-4">
              <div class="col-md-4">
                <div class="p-4 bg-white rounded shadow-sm h-100 wow fadeInUp hover-card-ams" data-wow-delay="0.6s">
                  <i class="fas fa-chart-line fa-2x text-primary mb-3"></i>
                  <h5 class="fw-bold">Revenue Growth</h5>
                  <p class="text-muted small">
                    Optimize revenue with smart planning and portfolio management.
                  </p>
                </div>
              </div>

              <div class="col-md-4">
                <div class="p-4 bg-white rounded shadow-sm h-100 wow fadeInUp hover-card-ams" data-wow-delay="0.8s">
                  <i class="fas fa-users fa-2x text-success mb-3"></i>
                  <h5 class="fw-bold">Client Engagement</h5>
                  <p class="text-muted small">
                    Build long-term client relationships with better engagement.
                  </p>
                </div>
              </div>

              <div class="col-md-4">
                <div class="p-4 bg-white rounded shadow-sm h-100 wow fadeInUp hover-card-ams" data-wow-delay="1s">
                  <i class="fas fa-cogs fa-2x text-danger mb-3"></i>
                  <h5 class="fw-bold">CRM Optimization</h5>
                  <p class="text-muted small">
                    Streamline client management with customized CRM solutions.
                  </p>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

    <!-- 2nd section end  -->


    <section class="faq-section py-5" id="faq" style="background: #f8f9fa;">
      <div class="container">
        <!-- Heading -->
        <h2 class="text-center fw-bold mb-2 gradient-text" data-aos="fade-down" style="font-size:2.2rem;">
          Account Management Services
        </h2>
        <hr class="mx-auto mb-4 gradient-line" style="width:80px; height:4px; border-radius:2px;" data-aos="fade-in">
        <p class="text-center text-muted mb-5" style="max-width:720px; margin:auto;" data-aos="fade-up">
          Welcome to our professional account management services, where we transform how you manage client
          relationships. As industry leaders in client portfolio optimization, we deliver strategic solutions that drive
          business growth and client satisfaction.
        </p>

        <!-- Cards -->
        <div class="row g-4 justify-content-center">
          <!-- Card Template -->
          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="50">
            <div class="card faq-card p-4 h-100 text-center position-relative">
              <div class="icon-circle"><i class="bi bi-graph-up"></i></div>
              <h5 class="fw-bold mb-3 gradient-text">Client Portfolio Management</h5>
              <p>
                Our comprehensive portfolio management services analyze your entire client base to identify growth
                opportunities, risk factors, and strategic priorities for each client segment.
              </p>
            </div>
          </div>

          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card faq-card p-4 h-100 text-center position-relative">
              <div class="icon-circle"><i class="bi bi-currency-dollar"></i></div>
              <h5 class="fw-bold mb-3 gradient-text">Revenue Growth Strategies</h5>
              <p>
                Data-driven approaches to uncover upsell and cross-sell opportunities within your existing accounts,
                maximizing lifetime client value.
              </p>
            </div>
          </div>

          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="150">
            <div class="card faq-card p-4 h-100 text-center position-relative">
              <div class="icon-circle"><i class="bi bi-gear"></i></div>
              <h5 class="fw-bold mb-3 gradient-text">CRM Implementation & Optimization</h5>
              <p>
                We design and implement customized CRM solutions tailored to your business processes, ensuring seamless
                adoption and maximum utilization.
              </p>
            </div>
          </div>

          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="card faq-card p-4 h-100 text-center position-relative">
              <div class="icon-circle"><i class="bi bi-people"></i></div>
              <h5 class="fw-bold mb-3 gradient-text">Client Retention Programs</h5>
              <p>
                Proactive strategies to improve client satisfaction, reduce churn, and strengthen long-term
                relationships through structured engagement frameworks.
              </p>
            </div>
          </div>

          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="250">
            <div class="card faq-card p-4 h-100 text-center position-relative">
              <div class="icon-circle"><i class="bi bi-heart-pulse"></i></div>
              <h5 class="fw-bold mb-3 gradient-text">Account Health Monitoring</h5>
              <p>
                Continuous tracking of key account metrics with early warning systems to identify and address potential
                issues before they impact relationships.
              </p>
            </div>
          </div>

          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <div class="card faq-card p-4 h-100 text-center position-relative">
              <div class="icon-circle"><i class="bi bi-lightbulb"></i></div>
              <h5 class="fw-bold mb-3 gradient-text">Strategic Account Planning</h5>
              <p>
                Structured planning processes to align your resources with client needs and business objectives for
                mutual success.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

 

    <!-- Bootstrap Icons CDN -->


    <!-- 3rd section end  -->
    <section class="benefits-section py-5" style="background: #f8f9fa;">
      <div class="container">
        <!-- Heading -->
        <h2 class="section2-head text-center mb-2 gradient-text" data-aos="fade-down"
          style="font-size:2.2rem; font-weight:700; line-height:1.2;">
          Grow Your Business with Professional Account Management
        </h2>
        <hr class="divider mx-auto mb-4" style="width:120px; height:4px; border-radius:2px;" data-aos="fade-in">
        <p class="text-center para mb-5" data-aos="fade-up" style="max-width:700px; margin:auto; color:#6c757d;">
          Our account management services provide the strategic framework and tactical execution needed to optimize your
          client relationships and drive sustainable business growth.
        </p>

        <!-- Benefits List -->
        <div class="row g-4">
          <div class="col-md-6" data-aos="fade-up" data-aos-delay="50">
            <div class="benefit-item p-4 rounded shadow-sm position-relative h-100">
              <div class="benefit-number">1</div>
              <h4 class="gradient-text mb-2">Strategic Client Segmentation</h4>
              <p>We analyze your client base to develop targeted management strategies for different client tiers,
                ensuring optimal resource allocation and maximum ROI from your account management efforts.</p>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="benefit-item p-4 rounded shadow-sm position-relative h-100">
              <div class="benefit-number">2</div>
              <h4 class="gradient-text mb-2">Relationship Development Frameworks</h4>
              <p>Structured approaches to building deeper, more valuable client relationships through multi-level
                engagement strategies and value-added interactions.</p>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-up" data-aos-delay="150">
            <div class="benefit-item p-4 rounded shadow-sm position-relative h-100">
              <div class="benefit-number">3</div>
              <h4 class="gradient-text mb-2">Revenue Growth Planning</h4>
              <p>Comprehensive analysis of your existing accounts to identify and capitalize on expansion opportunities
                through strategic account planning and execution.</p>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="benefit-item p-4 rounded shadow-sm position-relative h-100">
              <div class="benefit-number">4</div>
              <h4 class="gradient-text mb-2">Risk Mitigation Strategies</h4>
              <p>Proactive identification and management of account risks through early warning systems and contingency
                planning to protect your revenue streams.</p>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-up" data-aos-delay="250">
            <div class="benefit-item p-4 rounded shadow-sm position-relative h-100">
              <div class="benefit-number">5</div>
              <h4 class="gradient-text mb-2">Performance Analytics</h4>
              <p>Advanced reporting and analytics to measure account health, relationship strength, and growth
                potential, providing actionable insights for continuous improvement.</p>
            </div>
          </div>
          <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="benefit-item p-4 rounded shadow-sm position-relative h-100">
              <div class="benefit-number">6</div>
              <h4 class="gradient-text mb-2">Technology Integration</h4>
              <p>Seamless implementation of CRM and other tools to enhance account visibility, streamline processes, and
                improve team collaboration in managing client relationships.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

 
  
    <!-- 4th section end  -->

    <section class="how-we-work-section py-5" style="background:#f8f9fa;">
      <div class="container">
        <!-- Heading -->
        <h2 class="section2-head text-center mb-2 gradient-text" data-aos="fade-down"
          style="font-size:2.2rem; font-weight:700; line-height:1.2;">
          Our Account Management Approach
        </h2>
        <hr class="divider mx-auto mb-4" style="width:120px; height:4px; border-radius:2px;" data-aos="fade-in">
        <p class="text-center para mb-5 text-muted" data-aos="fade-up" style="max-width:700px; margin:auto;">
          A structured methodology that delivers measurable results
        </p>

        <!-- Approach Cards -->
        <div class="row g-4 justify-content-center">
          <div class="col-md-4" data-aos="fade-up" data-aos-delay="50">
            <div class="work-card p-4 rounded shadow-sm position-relative h-100 text-center">
              <div class="work-icon"><i class="fas fa-chart-line"></i></div>
              <h4 class="gradient-text mt-3">Analysis & Assessment</h4>
              <p>We begin with a comprehensive analysis of your current account management practices, client portfolio,
                and business objectives.</p>
            </div>
          </div>

          <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
            <div class="work-card p-4 rounded shadow-sm position-relative h-100 text-center">
              <div class="work-icon"><i class="fas fa-chess"></i></div>
              <h4 class="gradient-text mt-3">Strategy Development</h4>
              <p>Customized account management strategies tailored to your specific business needs and client
                characteristics.</p>
            </div>
          </div>

          <div class="col-md-4" data-aos="fade-up" data-aos-delay="150">
            <div class="work-card p-4 rounded shadow-sm position-relative h-100 text-center">
              <div class="work-icon"><i class="fas fa-rocket"></i></div>
              <h4 class="gradient-text mt-3">Implementation</h4>
              <p>Execution of strategies with ongoing support and adjustment to ensure optimal results and continuous
                improvement.</p>
            </div>
          </div>
        </div>
      </div>
    </section>



    <div class="container-fluid bg-light py-5">
      <div class="container">
        <!-- Heading -->
        <h2 class="text-center fw-bold mb-2 gradient-text animate__animated animate__fadeInDown"
          style="font-size:2.2rem;">
          Our Track Record
        </h2>
        <hr class="mx-auto mb-4 gradient-line" style="width:80px; height:4px; border-radius:2px;">
        <p class="text-center text-muted mb-5 animate__animated animate__fadeInUp"
          style="max-width:720px; margin:auto;">
          Proven results across industries with measurable impact on client satisfaction, revenue, and operational
          efficiency.
        </p>

        <!-- Cards -->
        <div class="row g-4 justify-content-center">
          <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="100">
            <div class="card track-card text-center shadow-sm border-0 h-100 p-4">
              <i class="fas fa-users text-primary fs-1 mb-3"></i>
              <h3 class="fw-bold mb-2">95%</h3>
              <p>Client Retention Rate — demonstrating our consistent commitment to strong, long-term client
                relationships.</p>
            </div>
          </div>

          <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="200">
            <div class="card track-card text-center shadow-sm border-0 h-100 p-4">
              <i class="fas fa-dollar-sign text-primary fs-1 mb-3"></i>
              <h3 class="fw-bold mb-2">3.5x</h3>
              <p>Average Revenue Growth — reflecting our strategic account management and business development impact.
              </p>
            </div>
          </div>

          <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="300">
            <div class="card track-card text-center shadow-sm border-0 h-100 p-4">
              <i class="fas fa-heart text-primary fs-1 mb-3"></i>
              <h3 class="fw-bold mb-2">40%</h3>
              <p>CSAT Improvement — highlighting enhanced customer satisfaction through proactive account strategies.
              </p>
            </div>
          </div>

          <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="400">
            <div class="card track-card text-center shadow-sm border-0 h-100 p-4">
              <i class="fas fa-clock text-primary fs-1 mb-3"></i>
              <h3 class="fw-bold mb-2">50%</h3>
              <p>Time Savings — streamlined processes that maximize efficiency and resource utilization in account
                management.</p>
            </div>
          </div>
        </div>
      </div>
    </div>




    <!-- 6th section end  -->


    <div class="container py-5">
      <!-- Heading -->
      <h2 class="text-center fw-bold mb-3 gradient-text animate__animated animate__fadeInDown"
        style="font-size:2.2rem;">
        Why Choose Our Account Management Services?
      </h2>
      <hr class="mx-auto mb-5 gradient-line" style="width:100px; height:4px; border-radius:2px;">

      <!-- Benefits Cards -->
      <div class="row g-4 justify-content-center">
        <!-- Left Column -->
        <div class="col-md-6">
          <div class="benefit-card p-4 shadow-sm h-100" data-aos="fade-right">
            <div class="d-flex align-items-start mb-3 icon-card">
              <i class="fas fa-briefcase text-primary fs-2 me-3"></i>
              <div>
                <h5 class="fw-bold mb-1">Industry Expertise</h5>
                <p class="text-muted mb-0">15+ years specializing in account management across multiple sectors.</p>
              </div>
            </div>
            <div class="d-flex align-items-start mb-3 icon-card">
              <i class="fas fa-cogs text-primary fs-2 me-3"></i>
              <div>
                <h5 class="fw-bold mb-1">Customized Solutions</h5>
                <p class="text-muted mb-0">Tailored approaches that align with your business model.</p>
              </div>
            </div>
            <div class="d-flex align-items-start icon-card">
              <i class="fas fa-network-wired text-primary fs-2 me-3"></i>
              <div>
                <h5 class="fw-bold mb-1">Technology Integration</h5>
                <p class="text-muted mb-0">Seamless implementation with your existing systems.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column -->
        <div class="col-md-6">
          <div class="benefit-card p-4 shadow-sm h-100" data-aos="fade-left">
            <div class="d-flex align-items-start mb-3 icon-card">
              <i class="fas fa-check-circle text-primary fs-2 me-3"></i>
              <div>
                <h5 class="fw-bold mb-1">Proven Methodologies</h5>
                <p class="text-muted mb-0">Frameworks that deliver measurable results.</p>
              </div>
            </div>
            <div class="d-flex align-items-start mb-3 icon-card">
              <i class="fas fa-headset text-primary fs-2 me-3"></i>
              <div>
                <h5 class="fw-bold mb-1">Dedicated Support</h5>
                <p class="text-muted mb-0">Ongoing consultation and strategic guidance.</p>
              </div>
            </div>
            <div class="d-flex align-items-start icon-card">
              <i class="fas fa-chart-line text-primary fs-2 me-3"></i>
              <div>
                <h5 class="fw-bold mb-1">Transparent Reporting</h5>
                <p class="text-muted mb-0">Clear metrics to track progress and ROI.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 7th section end  -->


   
    <div class="container my-5 py-4">
      <!-- Heading -->
      <h4 class="text-center fw-bold mb-2 gradient-text animate__animated animate__fadeInDown"
        style="font-size:1.8rem;">
        Contact Us
      </h4>
      <!-- Gradient line under heading -->
      <hr class="mx-auto mb-4 gradient-line" style="width:120px; height:4px; border-radius:2px;">
      <h5 class="text-center fw-semibold mb-4 animate__animated animate__fadeInDown" style="animation-delay:0.2s;">
        Take Charge of Your Online Business Now
      </h5>

      <div class="row justify-content-center g-4">
        <!-- Form Section -->
        <div class="col-lg-5" data-aos="fade-up">
          <div class="card shadow-sm border-0 p-4 compact-form-card position-relative">
            <h6 class="text-center text-danger mb-3">Start Selling Now</h6>
            <form action="../registration_mr.php" method="POST">
              <input type='hidden' name="marketplace" value='Amazon.in'>
              <input type='hidden' name="purl" value='/amazon-seller-account-management-services/'>

              <div class="mb-3">
                <input type="text" class="form-control form-input" name="Name" placeholder="Full Name*" required>
              </div>

              <div class="mb-3">
                <input type="email" class="form-control form-input" name="Email" placeholder="Email Id*" required>
              </div>

              <div class="mb-3">
                <div class="row g-2">
                  <div class="col-4">
                    <select name="phone_number_code" class="form-select form-input" required>
                      <option value="91">91</option>
                      <option value="1">1</option>
                      <option value="44">44</option>
                    </select>
                  </div>
                  <div class="col-8">
                    <input type="tel" placeholder="Phone Number*" name="Phone" class="form-control form-input"
                      minlength="10" maxlength="10" pattern="\d{10}" required>
                  </div>
                </div>
              </div>

              <div class="mb-3">
                <textarea rows="3" class="form-control form-input" name="Message" maxlength="120"
                  placeholder="Your Message*" required></textarea>
              </div>

              <div class="text-center">
                <button type="submit" class="btn btn-gradient w-100">Send Message</button>
              </div>
            </form>
          </div>
        </div>

        <!-- Contact Info + Map Section -->
        <div class="col-lg-5" data-aos="fade-up" data-aos-delay="200">
          <div class="card shadow-sm border-0 p-4 contact-card-compact">
            <h5 class="fw-semibold mb-3 text-center gradient-text">Contact Us</h5>

            <div class="mb-3 d-flex align-items-start">
              <i class="bi bi-envelope fs-4 text-primary me-2"></i>
              <div>
                <strong>Email:</strong> <a href="mailto:info@digicommerce.in"
                  class="text-decoration-none">info@digicommerce.in</a>
              </div>
            </div>

            <div class="mb-3 d-flex align-items-start">
              <i class="bi bi-telephone fs-4 text-primary me-2"></i>
              <div>
                <strong>Helpline:</strong> <a href="tel:+918851516327" class="text-decoration-none">+91 8851516327</a>
              </div>
            </div>

            <div class="mb-3 d-flex align-items-start">
              <i class="bi bi-geo-alt fs-4 text-primary me-2"></i>
              <div>
                <strong>Address:</strong>
                <div>Block-A5, LGF, Sector 4, Near Sector 16 Metro Station, Noida (201301)</div>
              </div>
            </div>

            <!-- Map Embed -->
            <div class="rounded overflow-hidden shadow-sm mt-3">
              <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3503.626226217258!2d77.32033127549893!3d28.58098457569292!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce3df117f72e1%3A0xc7fdb60fd98955dd!2sDigicommerce%20Solutions%20LLP!5e0!3m2!1sen!2sin!4v1713894231838!5m2!1sen!2sin"
                width="100%" height="220" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade" title="Digicommerce Map">
              </iframe>
            </div>
          </div>
        </div>

      </div>
    </div>


    <script>
      AOS.init({
        duration: 900,
        once: true
      });
    </script>
    <!-- 8th section end  -->

    <script>
      new WOW().init();
      
    </script>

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

  <!-- Mirrored from html.awaikenthemes.com/proshield/blog-single.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 22 Mar 2025 01:59:53 GMT -->

</html>