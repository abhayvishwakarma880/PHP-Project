<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Meta -->
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, maximum-scale=1"
    />
    <meta
      name="description"
      content="Register as a Flipkart seller and grow your business with India's largest e-commerce platform. Get expert assistance for seller account setup and management."
    />
    <meta
      name="keywords"
      content="Flipkart seller registration, sell on Flipkart, ecommerce seller, online selling, Flipkart seller account"
    />
    <meta name="author" content="Awaiken" />

    <!-- Page Title -->
    <title>Flipkart Seller Registration | Grow Your Business Online</title>

    <!-- Favicon Icon -->
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png" />

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/" />
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap"
      rel="stylesheet"
    />

    <!-- Bootstrap Css -->
    <link href="css/bootstrap.min.css" rel="stylesheet" media="screen" />
    <!-- SlickNav Css -->
    <link href="css/slicknav.min.css" rel="stylesheet" />
    <!-- Swiper Css -->
    <link rel="stylesheet" href="css/swiper-bundle.min.css" />
    <!-- Font Awesome Icon Css-->
    <link href="css/all.min.css" rel="stylesheet" media="screen" />
    <!-- Animated Css -->
    <link href="css/animate.css" rel="stylesheet" />
    <!-- Magnific Popup Core Css File -->
    <link rel="stylesheet" href="css/magnific-popup.css" />
    <!-- Mouse Cursor Css File -->
    <link rel="stylesheet" href="css/mousecursor.css" />
    <!-- Main Custom Css -->
    <link href="css/custom.css" rel="stylesheet" media="screen" />

    <style>
      /* General Styles */
      body {
        font-family: "Plus Jakarta Sans", sans-serif;
        color: #333;
        line-height: 1.6;
      }

      .hero-section {
        background-color: #f8f9fa;
        padding: 60px 0;
      }

      .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #2874f0;
        margin-bottom: 20px;
        position: relative;
        padding-bottom: 15px;
      }

      .section-title:after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: #2874f0;
      }

      .section-subtitle {
        font-size: 1.2rem;
        color: #555;
        margin-bottom: 30px;
      }

      .highlight-text {
        color: #fb641b;
        font-weight: 600;
      }

      /* Registration Form Styles */
      .registration-form {
        background: white;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        border-top: 4px solid #2874f0;
      }

      .form-control {
        height: 50px;
        border-radius: 5px;
        border: 1px solid #ddd;
        margin-bottom: 15px;
      }

      .form-control:focus {
        border-color: #2874f0;
        box-shadow: 0 0 0 0.2rem rgba(40, 116, 240, 0.25);
      }

      textarea.form-control {
        height: auto;
        min-height: 120px;
      }

      .btn-primary {
        background-color: #2874f0;
        border-color: #2874f0;
        padding: 12px 30px;
        font-weight: 600;
        letter-spacing: 0.5px;
      }

      .btn-primary:hover {
        background-color: #1a5cb0;
        border-color: #1a5cb0;
      }

      .btn-secondary {
        background-color: #fb641b;
        border-color: #fb641b;
      }

      .btn-secondary:hover {
        background-color: #e05a17;
        border-color: #e05a17;
      }

      /* Benefits Section */
      .benefits-card {
        background: white;
        border-radius: 10px;
        padding: 30px;
        height: 100%;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        border-top: 3px solid #2874f0;
      }

      .benefits-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      }

      .benefits-icon {
        font-size: 2.5rem;
        color: #2874f0;
        margin-bottom: 15px;
      }

      /* Stats Section */
      .stats-section {
        background: linear-gradient(135deg, #2874f0 0%, #1a5cb0 100%);
        padding: 60px 0;
        color: white;
      }

      .stat-card {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        padding: 30px;
        height: 100%;
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.2);
      }

      .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 5px;
      }

      /* Testimonials */
      .testimonial-card {
        background: white;
        border-radius: 10px;
        padding: 25px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        position: relative;
      }

      .testimonial-card:before {
        content: '"';
        font-size: 5rem;
        color: rgba(40, 116, 240, 0.1);
        position: absolute;
        top: 10px;
        left: 20px;
        line-height: 1;
      }

      /* Contact Section */
      .contact-info {
        list-style: none;
        padding-left: 0;
      }

      .contact-info li {
        margin-bottom: 20px;
        padding-left: 40px;
        position: relative;
      }

      .contact-icon {
        position: absolute;
        left: 0;
        top: 0;
        font-size: 1.5rem;
        color: #2874f0;
      }

      /* Responsive Adjustments */
      @media (max-width: 991px) {
        .section-title {
          font-size: 2rem;
        }
      }

      @media (max-width: 767px) {
        .section-title {
          font-size: 1.8rem;
        }

        .hero-section {
          padding: 40px 0;
        }
      }

      /* Character Counter */
      .char-counter {
        font-size: 0.8rem;
        color: #6c757d;
        text-align: right;
      }

      /* Map Styles */
      .map-container {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      }

      .map-iframe {
        width: 100%;
        height: 350px;
        border: none;
      }
    </style>
    <style>
      /* style by abhay  */
      .btn-gradient {
        background: linear-gradient(90deg, #2874f0, #6cb2eb);
        color: #fff;
        transition: all 0.3s ease;
      }
      .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
      }
      .registration-form:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
      }
      .highlight-text {
        display: inline-block;
        animation: highlightPulse 2s infinite;
      }
      @keyframes highlightPulse {
        0%,
        100% {
          text-shadow: 0 0 5px rgba(255, 165, 0, 0.5);
        }
        50% {
          text-shadow: 0 0 12px rgba(255, 165, 0, 0.8);
        }
      }
      .char-counter {
        font-size: 0.7rem;
        color: #6c757d;
      }
      .hover-scale {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
      }
      .hover-scale:hover {
        transform: translateY(-10px) scale(1.03);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
      }
      .hover-scale {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
      }
      .hover-scale:hover {
        transform: translateY(-10px) scale(1.03);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
      }
      .step-number {
        width: 60px;
        height: 60px;
        line-height: 60px;
        border-radius: 50%;
        background-color: #2874f0;
        color: #fff;
        font-size: 1.2rem;
        margin: 0 auto;
        font-weight: bold;
      }

      /* Step Card Base */
      .step-card {
        transition: all 0.3s ease-in-out;
        cursor: pointer;
      }

      /* Step Card Hover Effect with Animation */
      .step-card:hover {
        transform: translateY(-10px) scale(1.05);
        box-shadow: 0 12px 24px rgba(40, 116, 240, 0.25);
        animation: hoverBounce 0.6s ease;
      }

      /* Hover Animation Keyframes */
      @keyframes hoverBounce {
        0% {
          transform: translateY(0) scale(1);
        }
        40% {
          transform: translateY(-8px) scale(1.05);
        }
        60% {
          transform: translateY(-4px) scale(1.03);
        }
        100% {
          transform: translateY(-10px) scale(1.05);
        }
      }

      /* Begin Registration Button */
      .begin-btn {
        background-color: #2874f0;
        color: #fff;
        border-radius: 50px;
        font-size: 1.2rem;
        transition: all 0.3s ease-in-out;
        box-shadow: 0 4px 12px rgba(40, 116, 240, 0.3);
      }

      .begin-btn:hover {
        background-color: #1a5ecb;
        color: #f9f9fb;
        transform: scale(1.08);
        box-shadow: 0 8px 20px rgba(40, 116, 240, 0.5);
      }
      .fk-stat-card {
        transition: transform 0.4s ease, box-shadow 0.4s ease;
      }
      .fk-stat-card .stat-number {
        font-size: 1.8rem;
        font-weight: 700;
        color: #333;
      }
      .fk-stat-card:hover {
        transform: translateY(-10px) scale(1.05);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        animation: fkStatHoverBounce 0.6s ease;
      }

      /* Pehle wala Hover Bounce Animation */
      @keyframes fkStatHoverBounce {
        0% {
          transform: translateY(0) scale(1);
        }
        40% {
          transform: translateY(-8px) scale(1.05);
        }
        60% {
          transform: translateY(-4px) scale(1.03);
        }
        100% {
          transform: translateY(-10px) scale(1.05);
        }
      }
      .testimonial-card {
        position: relative;
        border-left: 5px solid #2874f0;
        transition: transform 0.4s ease, box-shadow 0.4s ease;
      }
      .testimonial-card:hover {
        transform: translateY(-10px) scale(1.03);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        animation: testimonialBounce 0.6s ease;
      }
      .testimonial-text {
        font-size: 0.95rem;
        line-height: 1.6;
        color: #444;
        font-style: italic;
      }
      .testimonial-name {
        font-size: 1rem;
        font-weight: 600;
        color: #2874f0;
      }
      /* Bounce Hover Animation */
      @keyframes testimonialBounce {
        0% {
          transform: translateY(0) scale(1);
        }
        40% {
          transform: translateY(-6px) scale(1.03);
        }
        60% {
          transform: translateY(-3px) scale(1.02);
        }
        100% {
          transform: translateY(-10px) scale(1.03);
        }
      }
      .faq-item {
        background: #fff;
        border-left: 5px solid transparent;
        transition: all 0.3s ease;
      }
      .faq-item:hover {
        border-left: 5px solid #2874f0;
        transform: translateX(5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      }
      .faq-question {
        width: 100%;
        background: none;
        border: none;
        font-size: 1rem;
        font-weight: 600;
        padding: 15px 20px;
        text-align: left;
        color: #333;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
      }
      .faq-question:focus {
        outline: none;
      }
      .faq-answer {
        padding: 0 20px 15px 45px;
        font-size: 0.95rem;
        color: #555;
        animation: fadeIn 0.4s ease;
      }

      @keyframes fadeIn {
        from {
          opacity: 0;
          transform: translateY(-5px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      /* Chevron rotate on collapse */
      .faq-question .rotate-icon {
        transition: transform 0.3s ease;
      }
      .faq-question:not(.collapsed) .rotate-icon {
        transform: rotate(180deg);
      }
      .contact-card {
        background: #fff;
        transition: all 0.3s ease;
        cursor: pointer;
      }

      .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
        border-left: 5px solid #2874f0;
      }

      .contact-icon {
        transition: transform 0.3s ease, color 0.3s ease;
      }

      .hover-card:hover .contact-icon {
        transform: scale(1.2) rotate(10deg);
        color: #ff6600;
      }

      .map-wrapper iframe {
        transition: transform 0.3s ease;
      }

      .map-wrapper:hover iframe {
        transform: scale(1.02);
      }

      .section-title span {
        background-color: #2874f0;
      }
      .cta-section {
        position: relative;
        overflow: hidden;
      }

      .btn-cta {
        background: #fff;
        color: #2874f0;
        border-radius: 50px;
        transition: all 0.4s ease;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
      }

      .btn-cta:hover {
        transform: scale(1.05);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.25);
        background: #ffe066;
        color: #2874f0;
      }

      /* Floating Circles Animation */
      .circle {
        position: absolute;
        border-radius: 50%;
        opacity: 0.15;
        animation: floatCircle 10s linear infinite;
      }

      .c1 {
        width: 120px;
        height: 120px;
        background: #fff;
        top: -30px;
        left: -50px;
        animation-delay: 0s;
      }

      .c2 {
        width: 200px;
        height: 200px;
        background: #fff;
        bottom: -50px;
        right: -70px;
        animation-delay: 2s;
      }

      .c3 {
        width: 80px;
        height: 80px;
        background: #fff;
        top: 50%;
        right: -40px;
        animation-delay: 4s;
      }

      @keyframes floatCircle {
        0% {
          transform: translateY(0) translateX(0) rotate(0deg);
        }
        50% {
          transform: translateY(-20px) translateX(10px) rotate(45deg);
        }
        100% {
          transform: translateY(0) translateX(0) rotate(0deg);
        }
      }
    </style>
  </head>

  <body>
    <!-- Preloader Start -->
    <div class="preloader">
      <div class="loading-container">
        <div class="loading"></div>
        <div id="loading-icon"><img src="images/loader.svg" alt="" /></div>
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
              <h1 class="wow fadeInUp" data-cursor="-opaque">
                Flipkart Seller Registration
              </h1>
              <nav class="wow fadeInUp" data-wow-delay="0.2s">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">
                    Seller Registration
                  </li>
                </ol>
              </nav>
            </div>
            <!-- Page Header Box End -->
          </div>
        </div>
      </div>
    </div>
    <!-- Page Header End -->

    <!-- hero with form start  -->
    <section
      class="hero-section py-5"
      style="background: linear-gradient(135deg, #f1f5f9, #eef3ff)"
      >
      <div class="container">
        <div class="row align-items-center justify-content-center">
          <!-- Left Content -->
          <div class="col-lg-6 mb-4 mb-lg-0 text-center text-lg-start">
            <h1 class="mb-3 fw-bold" style="font-size: 2.2rem; color: #2874f0">
              Launch Your Business on
              <span class="highlight-text" style="color: #f97316"
                >Flipkart</span
              >
            </h1>
            <p class="lead mb-3" style="font-size: 1rem; color: #495057">
              Join over 400,000 sellers growing their business on India's
              largest marketplace. Expand reach and manage your store
              effortlessly.
            </p>

            <div class="benefits-list mb-3">
              <ul class="list-unstyled text-start">
                <li class="mb-1">
                  <i class="fas fa-check-circle text-success me-2"></i> 300M+
                  active customers
                </li>
                <li class="mb-1">
                  <i class="fas fa-check-circle text-success me-2"></i>
                  Competitive commission rates
                </li>
                <li class="mb-1">
                  <i class="fas fa-check-circle text-success me-2"></i>
                  Fulfillment & logistics support
                </li>
                <li class="mb-1">
                  <i class="fas fa-check-circle text-success me-2"></i>
                  Dedicated support team
                </li>
              </ul>
            </div>

            <a
              href="#registration-form"
              class="btn btn-gradient btn-lg px-4 py-2 fw-bold"
            >
              Register Now
            </a>
          </div>

          <!-- Right Registration Form (Compact & Half Width) -->
          <div class="col-lg-4">
            <div class="registration-form p-3 bg-white rounded-4 shadow-sm">
              <h3 class="text-center mb-3 fw-bold" style="color: #2874f0">
                Start Selling
              </h3>
              <p class="text-center text-muted mb-3" style="font-size: 0.85rem">
                Fill the form and our expert will guide you through
                registration.
              </p>

              <form
                action="../registration_mr.php"
                method="POST"
                enctype="multipart/form-data"
              >
                <input type="hidden" name="marketplace" value="Flipkart" />
                <input
                  type="hidden"
                  name="purl"
                  value="/flipkart-advertising-services/"
                />

                <div class="mb-2">
                  <input
                    type="text"
                    class="form-control form-control-sm rounded-pill"
                    name="Name"
                    placeholder="Full Name*"
                    required
                  />
                </div>

                <div class="mb-2">
                  <input
                    type="email"
                    class="form-control form-control-sm rounded-pill"
                    name="Email"
                    placeholder="Email Id*"
                    required
                  />
                </div>

                <div style="display: none">
                  <input type="text" name="email2" value="" />
                </div>

                <div class="mb-2">
                  <div class="row g-1">
                    <div class="col-4">
                      <select
                        name="phone_number_code"
                        class="form-select form-select-sm rounded-pill"
                        required
                      >
                        <option value="91">+91</option>
                        <option value="1">+1</option>
                        <option value="44">+44</option>
                      </select>
                    </div>
                    <div class="col-8">
                      <input
                        type="tel"
                        placeholder="Phone*"
                        oninput="handleInput(event)"
                        name="Phone"
                        class="form-control form-control-sm rounded-pill"
                        minlength="10"
                        maxlength="10"
                        pattern="\d{10}"
                        required
                      />
                    </div>
                  </div>
                </div>

                <div class="mb-2">
                  <textarea
                    rows="2"
                    class="form-control rounded-3"
                    name="Message"
                    placeholder="Tell us about your business*"
                    oninput="validateInput(event)"
                    maxlength="200"
                    required
                  ></textarea>
                  <div class="char-counter text-end">
                    <span id="remain">200</span> chars left
                  </div>
                </div>

                <div class="mb-2">
                  <div class="row g-1 align-items-center">
                    <div class="col-6">
                      <div class="d-flex align-items-center">
                        <img
                          src="https://www.digicommerce.in/captcha-generator/img_gen.php"
                          alt="CAPTCHA"
                          width="100"
                          height="35"
                          class="me-1"
                          id="captcha-image"
                        />
                        <button
                          type="button"
                          class="btn btn-outline-secondary btn-sm rounded-circle"
                          onclick="refreshCaptcha()"
                        >
                          <i class="fas fa-sync-alt"></i>
                        </button>
                      </div>
                    </div>
                    <div class="col-6">
                      <input
                        type="text"
                        placeholder="Enter CAPTCHA*"
                        name="user_input"
                        class="form-control form-control-sm rounded-pill"
                        required
                      />
                    </div>
                  </div>
                </div>

                <div class="text-center mt-2">
                  <button
                    type="submit"
                    class="btn btn-primary btn-sm w-100 rounded-pill fw-bold"
                  >
                    Get Started
                  </button>
                </div>

                <p class="text-muted small mt-2 text-center">
                  By registering, you agree to our
                  <a href="#" class="text-decoration-none">Terms of Service</a>
                </p>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- hero with form end  -->

    
    <!-- Services Section -->
    <!-- Our Seller Services Section with Animations -->
    <section class="services-section py-5" style="background-color: #f9f9fb">
      <div class="container">
        <!-- Section Header -->
        <div
          class="text-center mb-5"
          data-aos="fade-up"
          data-aos-duration="1000"
        >
          <h2 class="fw-bold" style="color: #2874f0; font-size: 2.5rem">
            Our Seller Services
          </h2>
          <p class="text-muted" style="font-size: 1.05rem">
            Everything you need to grow your online business with Flipkart
          </p>
        </div>

        <!-- Service Cards -->
        <div class="row g-4">
          <!-- Service 1 -->
          <div
            class="col-lg-4 col-md-6"
            data-aos="zoom-in"
            data-aos-delay="100"
          >
            <div
              class="service-card p-4 text-center bg-white rounded-4 shadow h-100 hover-scale"
            >
              <i
                class="fas fa-bullhorn text-primary mb-3"
                style="font-size: 2rem"
              ></i>
              <h5 class="fw-bold mb-2">Marketing & Promotions</h5>
              <p class="text-muted">
                Boost your products with Flipkart’s marketing tools and
                promotions to reach millions of customers effortlessly.
              </p>
            </div>
          </div>

          <!-- Service 2 -->
          <div
            class="col-lg-4 col-md-6"
            data-aos="zoom-in"
            data-aos-delay="200"
          >
            <div
              class="service-card p-4 text-center bg-white rounded-4 shadow h-100 hover-scale"
            >
              <i
                class="fas fa-truck text-primary mb-3"
                style="font-size: 2rem"
              ></i>
              <h5 class="fw-bold mb-2">Fulfillment & Logistics</h5>
              <p class="text-muted">
                Seamless delivery with Flipkart’s logistics services, ensuring
                fast and reliable shipping to your customers.
              </p>
            </div>
          </div>

          <!-- Service 3 -->
          <div
            class="col-lg-4 col-md-6"
            data-aos="zoom-in"
            data-aos-delay="300"
          >
            <div
              class="service-card p-4 text-center bg-white rounded-4 shadow h-100 hover-scale"
            >
              <i
                class="fas fa-chart-line text-primary mb-3"
                style="font-size: 2rem"
              ></i>
              <h5 class="fw-bold mb-2">Analytics & Insights</h5>
              <p class="text-muted">
                Gain valuable insights about your sales and customer behavior to
                make informed business decisions.
              </p>
            </div>
          </div>

          <!-- Service 4 -->
          <div
            class="col-lg-4 col-md-6"
            data-aos="zoom-in"
            data-aos-delay="400"
          >
            <div
              class="service-card p-4 text-center bg-white rounded-4 shadow h-100 hover-scale"
            >
              <i
                class="fas fa-headset text-primary mb-3"
                style="font-size: 2rem"
              ></i>
              <h5 class="fw-bold mb-2">Dedicated Seller Support</h5>
              <p class="text-muted">
                Get expert guidance and 24/7 support from our seller team to
                solve all your queries quickly.
              </p>
            </div>
          </div>

          <!-- Service 5 -->
          <div
            class="col-lg-4 col-md-6"
            data-aos="zoom-in"
            data-aos-delay="500"
          >
            <div
              class="service-card p-4 text-center bg-white rounded-4 shadow h-100 hover-scale"
            >
              <i
                class="fas fa-credit-card text-primary mb-3"
                style="font-size: 2rem"
              ></i>
              <h5 class="fw-bold mb-2">Secure Payments</h5>
              <p class="text-muted">
                Fast and secure payment settlement for your products directly to
                your bank account.
              </p>
            </div>
          </div>

          <!-- Service 6 -->
          <div
            class="col-lg-4 col-md-6"
            data-aos="zoom-in"
            data-aos-delay="600"
          >
            <div
              class="service-card p-4 text-center bg-white rounded-4 shadow h-100 hover-scale"
            >
              <i
                class="fas fa-cogs text-primary mb-3"
                style="font-size: 2rem"
              ></i>
              <h5 class="fw-bold mb-2">Business Tools</h5>
              <p class="text-muted">
                Access Flipkart’s seller dashboard and tools to manage your
                inventory, orders, and growth efficiently.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Custom Hover Animation -->
   <!-- Hero Section end -->

    
    <!-- Why Choose Flipkart for Your Business Section start -->
    <section class="why-choose-section py-5" style="background-color: #f8f9fa">
      <div class="container">
        <!-- Section Header -->
        <div
          class="text-center mb-5"
          data-aos="fade-up"
          data-aos-duration="1000"
        >
          <h2 class="fw-bold" style="color: #2874f0; font-size: 2.3rem">
            Why Choose Flipkart for Your Business?
          </h2>
          <p class="text-muted" style="font-size: 1.05rem">
            Flipkart provides the tools and support to grow your online business
            efficiently
          </p>
        </div>

        <!-- Benefits Row -->
        <div class="row g-4 justify-content-center">
          <div
            class="col-lg-4 col-md-6"
            data-aos="fade-up"
            data-aos-delay="100"
          >
            <div
              class="benefit-card text-center p-4 bg-white rounded-4 shadow hover-scale h-100"
            >
              <div class="benefit-icon mb-3">
                <i
                  class="fas fa-users text-primary"
                  style="font-size: 2.5rem"
                ></i>
              </div>
              <h5 class="fw-bold mb-2">Massive Customer Base</h5>
              <p class="text-muted">
                Access over 300 million customers across India with Flipkart’s
                trusted platform.
              </p>
            </div>
          </div>

          <div
            class="col-lg-4 col-md-6"
            data-aos="fade-up"
            data-aos-delay="200"
          >
            <div
              class="benefit-card text-center p-4 bg-white rounded-4 shadow hover-scale h-100"
            >
              <div class="benefit-icon mb-3">
                <i
                  class="fas fa-truck text-primary"
                  style="font-size: 2.5rem"
                ></i>
              </div>
              <h5 class="fw-bold mb-2">Fulfillment Services</h5>
              <p class="text-muted">
                Use Flipkart’s warehousing and logistics network to store, pack,
                and ship products nationwide.
              </p>
            </div>
          </div>

          <div
            class="col-lg-4 col-md-6"
            data-aos="fade-up"
            data-aos-delay="300"
          >
            <div
              class="benefit-card text-center p-4 bg-white rounded-4 shadow hover-scale h-100"
            >
              <div class="benefit-icon mb-3">
                <i
                  class="fas fa-chart-line text-primary"
                  style="font-size: 2.5rem"
                ></i>
              </div>
              <h5 class="fw-bold mb-2">Growth Tools</h5>
              <p class="text-muted">
                Powerful seller tools and analytics to help optimize listings
                and manage inventory efficiently.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Why Choose Flipkart for Your Business Section start -->

    <!-- Registration Process Section start -->
    <section
      class="registration-process py-5"
      style="background-color: #f9f9fb"
     >
      <div class="container">
        <!-- Section Header -->
        <div class="text-center mb-5">
          <h2 class="fw-bold" style="color: #2874f0; font-size: 2.5rem">
            Simple Registration Process
          </h2>
          <p class="text-muted" style="font-size: 1.05rem">
            Get started with Flipkart in just a few simple steps
          </p>
        </div>

        <!-- Steps Row -->
        <div class="row g-4">
          <!-- Step 1 -->
          <div class="col-lg-3 col-md-6">
            <div
              class="step-card p-4 text-center bg-white rounded-4 shadow h-100"
            >
              <div class="step-number mb-3">1</div>
              <h5 class="fw-bold mb-2">Submit Details</h5>
              <p class="text-muted">
                Fill in your business and contact details in minutes. Our guided
                process ensures everything is quick and smooth.
              </p>
            </div>
          </div>

          <!-- Step 2 -->
          <div class="col-lg-3 col-md-6">
            <div
              class="step-card p-4 text-center bg-white rounded-4 shadow h-100"
            >
              <div class="step-number mb-3">2</div>
              <h5 class="fw-bold mb-2">Document Verification</h5>
              <p class="text-muted">
                Upload GSTIN, PAN, and bank details securely. Flipkart ensures
                complete safety and transparency during verification.
              </p>
            </div>
          </div>

          <!-- Step 3 -->
          <div class="col-lg-3 col-md-6">
            <div
              class="step-card p-4 text-center bg-white rounded-4 shadow h-100"
            >
              <div class="step-number mb-3">3</div>
              <h5 class="fw-bold mb-2">Account Setup</h5>
              <p class="text-muted">
                Set up your seller account, add your product categories, and
                prepare your store for launch with ease.
              </p>
            </div>
          </div>

          <!-- Step 4 -->
          <div class="col-lg-3 col-md-6">
            <div
              class="step-card p-4 text-center bg-white rounded-4 shadow h-100"
            >
              <div class="step-number mb-3">4</div>
              <h5 class="fw-bold mb-2">Start Selling</h5>
              <p class="text-muted">
                List your products, go live instantly, and reach millions of
                customers across India with Flipkart.
              </p>
            </div>
          </div>
        </div>

        <!-- Begin Registration Button -->
        <div class="text-center mt-5">
          <a href="#registration-form" class="btn begin-btn px-5 py-3 fw-bold">
            Begin Registration
          </a>
        </div>
      </div>
    </section>
    <!-- Registration Process Section end -->

    <!-- Stats Section start -->
    <section class="fk-stats-section py-5" style="background-color: #f9f9fb">
      <div class="container">
        <!-- Section Header -->
        <div class="text-center mb-5">
          <h2 class="fw-bold" style="color: #2874f0; font-size: 2.5rem">
            Flipkart by the Numbers
          </h2>
          <p class="text-muted" style="font-size: 1.05rem">
            India's most trusted ecommerce ecosystem at scale
          </p>
        </div>

        <!-- Stats Grid -->
        <div class="row g-4">
          <!-- Stat 1 -->
          <div class="col-md-4 col-lg-3 col-sm-6">
            <div
              class="fk-stat-card text-center p-4 bg-white rounded-4 shadow-sm h-100"
            >
              <i
                class="fas fa-users mb-3 text-primary"
                style="font-size: 2.2rem"
              ></i>
              <div class="stat-number">300M+</div>
              <p class="text-muted">Customers</p>
            </div>
          </div>

          <!-- Stat 2 -->
          <div class="col-md-4 col-lg-3 col-sm-6">
            <div
              class="fk-stat-card text-center p-4 bg-white rounded-4 shadow-sm h-100"
            >
              <i
                class="fas fa-store mb-3 text-success"
                style="font-size: 2.2rem"
              ></i>
              <div class="stat-number">400K+</div>
              <p class="text-muted">Sellers</p>
            </div>
          </div>

          <!-- Stat 3 -->
          <div class="col-md-4 col-lg-3 col-sm-6">
            <div
              class="fk-stat-card text-center p-4 bg-white rounded-4 shadow-sm h-100"
            >
              <i
                class="fas fa-chart-line mb-3 text-warning"
                style="font-size: 2.2rem"
              ></i>
              <div class="stat-number">150M+</div>
              <p class="text-muted">Monthly Visits</p>
            </div>
          </div>

          <!-- Stat 4 -->
          <div class="col-md-4 col-lg-3 col-sm-6">
            <div
              class="fk-stat-card text-center p-4 bg-white rounded-4 shadow-sm h-100"
            >
              <i
                class="fas fa-map-marker-alt mb-3 text-danger"
                style="font-size: 2.2rem"
              ></i>
              <div class="stat-number">10K+</div>
              <p class="text-muted">Pincodes Served</p>
            </div>
          </div>

          <!-- Stat 5 -->
          <div class="col-md-4 col-lg-3 col-sm-6">
            <div
              class="fk-stat-card text-center p-4 bg-white rounded-4 shadow-sm h-100"
            >
              <i
                class="fas fa-box-open mb-3 text-info"
                style="font-size: 2.2rem"
              ></i>
              <div class="stat-number">50M+</div>
              <p class="text-muted">Products Listed</p>
            </div>
          </div>

          <!-- Stat 6 -->
          <div class="col-md-4 col-lg-3 col-sm-6">
            <div
              class="fk-stat-card text-center p-4 bg-white rounded-4 shadow-sm h-100"
            >
              <i
                class="fas fa-shipping-fast mb-3 text-secondary"
                style="font-size: 2.2rem"
              ></i>
              <div class="stat-number">1M+</div>
              <p class="text-muted">Daily Deliveries</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Stats Section end -->

    <!-- Testimonials Section start -->
    <section
      class="testimonial-section py-5"
      style="background: linear-gradient(135deg, #f9f9fb, #eef3ff)"
     >
      <div class="container">
        <!-- Heading -->
        <div class="text-center mb-5">
          <h2
            class="section-title fw-bold"
            style="color: #2874f0; font-size: 2.2rem"
          >
            What Our Sellers Say
          </h2>
          <p class="section-subtitle text-muted" style="font-size: 1.05rem">
            Hear from businesses that grew with Flipkart
          </p>
        </div>

        <!-- Testimonials -->
        <div class="row g-4">
          <!-- Testimonial 1 -->
          <div class="col-md-4">
            <div
              class="testimonial-card p-4 bg-white rounded-4 shadow-sm h-100"
            >
              <p class="testimonial-text">
                "Since joining Flipkart, our sales have increased by 300% in
                just 6 months. The seller support team helped us optimize our
                listings and we saw immediate results."
              </p>
              <div class="mt-4 d-flex flex-column">
                <strong class="testimonial-name">Rajesh Sharma</strong>
                <span class="text-muted small">Founder, HomeDecor India</span>
              </div>
            </div>
          </div>

          <!-- Testimonial 2 -->
          <div class="col-md-4">
            <div
              class="testimonial-card p-4 bg-white rounded-4 shadow-sm h-100"
            >
              <p class="testimonial-text">
                "Flipkart's fulfillment services saved us so much time and
                effort. Now we can focus on product development while they
                handle storage and shipping."
              </p>
              <div class="mt-4 d-flex flex-column">
                <strong class="testimonial-name">Priya Patel</strong>
                <span class="text-muted small">CEO, FashionHub</span>
              </div>
            </div>
          </div>

          <!-- Testimonial 3 -->
          <div class="col-md-4">
            <div
              class="testimonial-card p-4 bg-white rounded-4 shadow-sm h-100"
            >
              <p class="testimonial-text">
                "The analytics tools provided by Flipkart helped us understand
                customer behavior better. We've optimized our inventory based on
                these insights."
              </p>
              <div class="mt-4 d-flex flex-column">
                <strong class="testimonial-name">Amit Kumar</strong>
                <span class="text-muted small">Director, GadgetZone</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Testimonials Section end -->

    <!-- FAQ Section start -->
    <section
      class="faq-section py-5"
      style="background: linear-gradient(135deg, #f9f9fb, #eef3ff)"
     >
      <div class="container">
        <!-- Section Header -->
        <div class="text-center mb-5">
          <h2 class="fw-bold" style="color: #2874f0; font-size: 2.2rem">
            Frequently Asked Questions
          </h2>
          <p class="text-muted" style="font-size: 1.05rem">
            Everything you need to know about selling on Flipkart
          </p>
        </div>

        <!-- FAQ Accordion -->
        <div class="faq-accordion" id="faqAccordion">
          <!-- Item 1 -->
          <div class="faq-item mb-3 rounded-4 shadow-sm">
            <button
              class="faq-question d-flex align-items-center"
              type="button"
              data-bs-toggle="collapse"
              data-bs-target="#faqOne"
              aria-expanded="true"
            >
              <i class="fas fa-file-alt me-2 text-primary"></i>
              What documents do I need to register as a Flipkart seller?
              <i class="fas fa-chevron-down ms-auto rotate-icon"></i>
            </button>
            <div
              id="faqOne"
              class="collapse show"
              data-bs-parent="#faqAccordion"
            >
              <div class="faq-answer">
                You'll need your PAN card, bank account details, GSTIN (if
                applicable), address proof, and identity proof. The exact
                documents may vary based on your business type (individual,
                private limited, LLP etc.).
              </div>
            </div>
          </div>

          <!-- Item 2 -->
          <div class="faq-item mb-3 rounded-4 shadow-sm">
            <button
              class="faq-question d-flex align-items-center collapsed"
              type="button"
              data-bs-toggle="collapse"
              data-bs-target="#faqTwo"
            >
              <i class="fas fa-tags me-2 text-success"></i>
              How much does it cost to sell on Flipkart?
              <i class="fas fa-chevron-down ms-auto rotate-icon"></i>
            </button>
            <div id="faqTwo" class="collapse" data-bs-parent="#faqAccordion">
              <div class="faq-answer">
                Flipkart charges a commission fee that varies by product
                category (typically 5-20%). There may also be fixed fees for
                shipping and collection. There's no upfront fee to register as a
                seller.
              </div>
            </div>
          </div>

          <!-- Item 3 -->
          <div class="faq-item mb-3 rounded-4 shadow-sm">
            <button
              class="faq-question d-flex align-items-center collapsed"
              type="button"
              data-bs-toggle="collapse"
              data-bs-target="#faqThree"
            >
              <i class="fas fa-clock me-2 text-warning"></i>
              How long does the registration process take?
              <i class="fas fa-chevron-down ms-auto rotate-icon"></i>
            </button>
            <div id="faqThree" class="collapse" data-bs-parent="#faqAccordion">
              <div class="faq-answer">
                The registration process typically takes 3-5 business days after
                submitting all required documents. Our team can help expedite
                this process.
              </div>
            </div>
          </div>

          <!-- Item 4 -->
          <div class="faq-item mb-3 rounded-4 shadow-sm">
            <button
              class="faq-question d-flex align-items-center collapsed"
              type="button"
              data-bs-toggle="collapse"
              data-bs-target="#faqFour"
            >
              <i class="fas fa-check-circle me-2 text-danger"></i>
              Can I sell without GST registration?
              <i class="fas fa-chevron-down ms-auto rotate-icon"></i>
            </button>
            <div id="faqFour" class="collapse" data-bs-parent="#faqAccordion">
              <div class="faq-answer">
                For most product categories, GST registration is mandatory to
                sell on Flipkart. However, some categories like books may not
                require GST. Our team can guide you based on your products.
              </div>
            </div>
          </div>

          <!-- Item 5 -->
          <div class="faq-item mb-3 rounded-4 shadow-sm">
            <button
              class="faq-question d-flex align-items-center collapsed"
              type="button"
              data-bs-toggle="collapse"
              data-bs-target="#faqFive"
            >
              <i class="fas fa-wallet me-2 text-info"></i>
              How will I receive payments for my sales?
              <i class="fas fa-chevron-down ms-auto rotate-icon"></i>
            </button>
            <div id="faqFive" class="collapse" data-bs-parent="#faqAccordion">
              <div class="faq-answer">
                Flipkart transfers payments to your registered bank account
                weekly after deducting their fees. You can track all payments
                and settlements through your seller dashboard.
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- FAQ Section end -->

    <!-- Contact Section start -->
    <section
      class="py-5 contact-section"
      style="background: linear-gradient(135deg, #eef3ff, #f9f9fb)"
     >
      <div class="container">
        <div class="row align-items-center">
          <!-- Contact Info -->
          <div class="col-lg-6 mb-4 mb-lg-0">
            <div class="contact-header mb-4 text-center text-lg-start">
              <h2
                class="fw-bold section-title"
                style="
                  color: #2874f0;
                  font-size: 2.2rem;
                  position: relative;
                  display: inline-block;
                  padding-bottom: 10px;
                "
              >
                Have Questions? Contact Us
                <span
                  style="
                    position: absolute;
                    left: 50%;
                    bottom: 0;
                    transform: translateX(-50%);
                    width: 60px;
                    height: 3px;
                    background: #2874f0;
                    border-radius: 2px;
                  "
                ></span>
              </h2>
              <p class="text-muted mt-3" style="font-size: 1rem">
                Our seller support team is ready to help you with registration
                and answer any queries about selling on Flipkart.
              </p>
            </div>

            <!-- Contact Cards -->
            <div class="contact-cards">
              <div
                class="contact-card p-3 mb-3 rounded-4 shadow-sm d-flex align-items-start hover-card"
              >
                <i
                  class="fas fa-envelope contact-icon text-primary me-3"
                  style="font-size: 1.5rem"
                ></i>
                <div>
                  <strong>Email</strong>
                  <p class="mb-0">
                    <a
                      href="mailto:support@digicommerce.in"
                      class="text-decoration-none text-dark"
                      >support@digicommerce.in</a
                    >
                  </p>
                </div>
              </div>

              <div
                class="contact-card p-3 mb-3 rounded-4 shadow-sm d-flex align-items-start hover-card"
              >
                <i
                  class="fas fa-phone contact-icon text-success me-3"
                  style="font-size: 1.5rem"
                ></i>
                <div>
                  <strong>Phone</strong>
                  <p class="mb-0">
                    <a
                      href="tel:+918851516327"
                      class="text-decoration-none text-dark"
                      >+91 8851516327</a
                    >
                  </p>
                </div>
              </div>

              <div
                class="contact-card p-3 mb-3 rounded-4 shadow-sm d-flex align-items-start hover-card"
              >
                <i
                  class="fas fa-map-marker-alt contact-icon text-danger me-3"
                  style="font-size: 1.5rem"
                ></i>
                <div>
                  <strong>Address</strong>
                  <p class="mb-0">
                    Block-A5, LGF, Sector 4,<br />
                    Near Sector 16 Metro Station,<br />
                    Noida, Uttar Pradesh 201301
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Map -->
          <div class="col-lg-6">
            <div
              class="map-wrapper rounded-4 shadow-sm overflow-hidden"
              style="border: 3px solid #2874f0"
            >
              <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3503.626226217258!2d77.32033127549893!3d28.58098457569292!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce3df117f72e1%3A0xc7fdb60fd98955dd!2sDigicommerce%20Solutions%20LLP!5e0!3m2!1sen!2sin!4v1713894231838!5m2!1sen!2sin"
                class="map-iframe w-100"
                style="height: 400px; border: 0"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
              ></iframe>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Contact Section end -->

    <!-- Final CTA Section start-->
    <section
      class="py-5 cta-section position-relative overflow-hidden"
      style="background: linear-gradient(135deg, #2874f0, #6cb2eb)"
     >
      <div class="container text-center position-relative" style="z-index: 2">
        <h2
          class="fw-bold text-white mb-3"
          style="font-size: 2.5rem; text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.2)"
        >
          Ready to Grow Your Business with Flipkart?
        </h2>
        <p class="lead text-white-75 mb-4" style="font-size: 1.1rem">
          Join thousands of successful sellers reaching millions of customers
          every day.
        </p>
        <a
          href="#registration-form"
          class="btn btn-cta btn-lg px-5 py-3 fw-bold"
        >
          Start Selling Now
        </a>
      </div>

      <!-- Animated Background Circles -->
      <span class="circle c1"></span>
      <span class="circle c2"></span>
      <span class="circle c3"></span>
    </section>
    <!-- Final CTA Section end -->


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

    <script>
      // Character counter for textarea
      function validateInput(event) {
        const textarea = event.target;
        const remaining = 200 - textarea.value.length;
        document.getElementById("remain").textContent = remaining;
      }

      // Phone number validation
      function handleInput(event) {
        const input = event.target;
        input.value = input.value.replace(/\D/g, "");
      }

      // Refresh CAPTCHA
      function refreshCaptcha() {
        const captchaImage = document.getElementById("captcha-image");
        captchaImage.src =
          "https://www.digicommerce.in/captcha-generator/img_gen.php?" +
          new Date().getTime();
      }

      // Smooth scrolling for anchor links
      document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener("click", function (e) {
          e.preventDefault();
          document.querySelector(this.getAttribute("href")).scrollIntoView({
            behavior: "smooth",
          });
        });
      });

      // Initialize tooltips
      $(function () {
        $('[data-toggle="tooltip"]').tooltip();
      });
    </script>
  </body>
</html>
