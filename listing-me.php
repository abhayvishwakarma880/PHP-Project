<!DOCTYPE html>
<html lang="zxx">
<!-- Mirrored from html.awaikenthemes.com/proshield/project-single.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 22 Mar 2025 01:59:54 GMT -->

<head>
  <!-- Meta -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1" />
  <meta name="description" content="" />
  <meta name="keywords" content="" />
  <meta name="author" content="Awaiken" />
  <!-- Page Title -->
  <title>Proshield - Cyber Security Services HTML Template</title>
  <!-- Favicon Icon -->
  <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png" />
  <!-- Google Fonts Css-->
  <link rel="preconnect" href="https://fonts.googleapis.com/" />
  <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&amp;display=swap"
    rel="stylesheet" />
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
    body {
      background-color: #f8f9fa;
    }

    /* style by abhay  */

    /* 1st section start  */
    .aplus-section-hero {
      /* wrapper already has this class on container-fluid */
    }

    /* Heading styling + animated underline */
    .aplus-heading {
      position: relative;
      display: inline-block;
      /* makes underline match heading width */
      line-height: 1.1;
      padding-bottom: 10px;
      margin-bottom: 1rem;
    }

    /* underline pseudo-element using transform scaleX for smooth animation */
    .aplus-heading::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: -8px;
      /* distance below text */
      height: 4px;
      width: 100%;
      border-radius: 3px;
      background: linear-gradient(90deg, #0d6efd, #00c6ff, #ff4d4d);
      transform-origin: left center;
      transform: scaleX(0);
      /* animate on load; adjust delay as you like */
      animation: aplusExpand 0.9s cubic-bezier(0.2, 0.8, 0.2, 1) 0.35s forwards;
    }

    /* gentle scale-in keyframes */
    @keyframes aplusExpand {
      to {
        transform: scaleX(1);
      }
    }

    /* small gradient text helper (independent) */
    .aplus-text-gradient {
      background: linear-gradient(90deg, #0d6efd, #00c6ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    /* optional: ensure on very small screens the heading stretches nicely */
    @media (max-width: 767px) {
      .aplus-heading {
        display: block;
        text-align: left;
      }

      .aplus-heading::after {
        left: 0;
      }
    }

    /* 1st section end  */

    /* 2nd section start  */
    /* Gradient text for headings */
    .text-gradient {
      background: linear-gradient(90deg, #0066ff, #00ccff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    /* Gradient underline for headings */
    .heading-underline {
      position: relative;
      display: inline-block;
    }

    .heading-underline::after {
      content: '';
      position: absolute;
      width: 60%;
      height: 4px;
      background: linear-gradient(90deg, #0066ff, #00ccff);
      left: 20%;
      bottom: -8px;
      border-radius: 2px;
    }

    /* Simple fadeIn animation if wow.js not used */
    .wow.fadeInUp {
      opacity: 0;
      transform: translateY(20px);
      animation: fadeInUp 1s forwards;
      animation-delay: 0.2s;
    }

    @keyframes fadeInUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* 2nd section end  */

    /* 3nd section start  */
    /* Gradient headings for cards */
    .text-gradient {
      background: linear-gradient(90deg, #0066ff, #00ffcc);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    /* Gradient underline for section heading */
    .heading-underline {
      position: relative;
      display: inline-block;
    }

    .heading-underline::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: -6px;
      width: 60px;
      height: 4px;
      background: linear-gradient(90deg, #0066ff, #00ffcc);
      border-radius: 2px;
    }

    /* Card hover lift effect */
    .hover-lift:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 30px rgba(0, 0, 0, 0.15);
      transition: all 0.3s ease;
    }

    /* Feature card border + padding */
    .feature-card {
      border-radius: 12px;
      padding: 20px;
      transition: all 0.3s ease;
    }

    /* Feature icons */
    .feature-icon i {
      background: linear-gradient(90deg, #0066ff, #00ffcc);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    /* Gradient underline for section heading */
    .heading-underline {
      position: relative;
      display: inline-block;
      text-align: center;
    }

    .heading-underline::after {
      content: '';
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      bottom: -6px;
      width: 30%;
      height: 4px;
      background: linear-gradient(90deg, #0066ff, #00ffcc);
      border-radius: 2px;
    }

    /* 3nd section end  */

    /* 4nd section start  */
    /* Gradient heading underline */


    /* Gradient text */


    /* Divider style */


    /* Process cards hover effect */
    .process-card {
      transition: all 0.3s ease-in-out;
      background-color: #ffffff;
      cursor: default;
    }

    .process-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 12px 25px rgba(0, 102, 255, 0.25);
    }

    /* .process-card .icon img {
      transition: transform 0.4s ease;
    }

    .process-card:hover .icon img {
      transform: rotate(15deg) scale(1.1);
    } */

    /* 4nd section end  */

    /* 5nd section start  */
    /* Cards hover effect */
    .hover-zoom:hover {
      transform: scale(1.05);
      transition: 0.4s;
    }



    .bg-gradient-light {
      background: linear-gradient(145deg, #ffffff, #f7f7f7);
    }

    .heading-underline {
      position: relative;
    }

    .heading-underline::after {
      content: "";
      width: 30%;
      height: 3px;
      background: linear-gradient(90deg, #0072ff, #00c6ff);
      display: block;
      margin: 6px auto 0 auto;
      border-radius: 2px;
    }

    /* 5nd section end  */

    /* 6nd section start  */
    /* 6nd section end  */

    /* 7nd section start  */
    /* 7nd section end  */

    /* 8nd section start  */
    /* 8nd section end  */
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
              A+ Listing/EBC/RPD
            </h1>
            <nav class="wow fadeInUp" data-wow-delay="0.2s">
              <!-- <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index-2.html">home</a></li>
                                <li class="breadcrumb-item"><a href="projects.html">projects</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Iot security enhancement ...</li>
                            </ol> -->
            </nav>
          </div>
          <!-- Page Header Box End -->
        </div>
      </div>
    </div>
  </div>
  <!-- Page Header End -->
  <!-- A+ Listing Hero (replace your current hero block with this) -->
  <div class="container-fluid bg-light py-5 aplus-section-hero">
    <div class="container px-0 px-lg-5 my-5">
      <div class="row justify-content-center align-items-center">
        <!-- Left Text Section -->
        <div class="col-lg-7 wow fadeInLeft" data-wow-delay="0.2s">
          <small class="text-uppercase text-primary fw-bold mb-2 d-block">
            A+ Listing / EBC / RPD
          </small>

          <!-- Animated Heading (uses scoped CSS below) -->
          <h2 class="fw-bold mb-3 lh-base aplus-heading">
            Enhance Your
            <span class="aplus-text-gradient">Product Listings</span><br />
            with <span class="text-primary">A+ Content & RPD</span>
          </h2>

          <p class="lead mb-3" style="font-size: 1rem; line-height: 1.6">
            Our A+ Content (Enhanced Brand Content) and Rich Product
            Descriptions (RPD) services help brands create visually appealing,
            informative product listings that drive conversions. We design
            compelling multimedia content, feature comparisons, and brand
            storytelling to highlight your products.
          </p>
          <p class="text-muted mb-4" style="font-size: 0.95rem">
            Boost sales, build trust, and give your customers the ultimate
            shopping experience with premium listing content.
          </p>

          <ul class="list-unstyled">
            <li class="mb-2">
              <i class="fas fa-check-circle text-success me-2"></i>
              Professionally designed visuals & layouts
            </li>
            <li class="mb-2">
              <i class="fas fa-check-circle text-success me-2"></i> Engaging
              storytelling for your brand
            </li>
            <li class="mb-2">
              <i class="fas fa-check-circle text-success me-2"></i> Increased
              product visibility & conversions
            </li>
          </ul>
        </div>

        <!-- Right Form Section -->
        <div class="col-lg-5 wow fadeInRight" data-wow-delay="0.3s">
          <div class="card shadow border-0 p-4">
            <h5 class="text-center text-danger mb-3">
              <i class="fas fa-edit me-2"></i> Get Started Now
            </h5>
            <form action="../registration_mr.php" method="POST" enctype="multipart/form-data">
              <input type="hidden" name="service" value="A+ Listing / EBC / RPD" />
              <input type="hidden" name="purl" value="/aplus-listing-ebc-rpd-services/" />

              <div class="mb-3">
                <input type="text" class="form-control" name="Name" placeholder="Full Name*" required />
              </div>

              <div class="mb-3">
                <input type="email" class="form-control" name="Email" placeholder="Email Id*" required />
              </div>

              <div class="mb-3">
                <div class="row g-2">
                  <div class="col-4 col-md-3">
                    <select name="phone_number_code" class="form-select" required>
                      <option value="1">+1</option>
                      <option value="44">+44</option>
                      <option value="91" selected>+91</option>
                    </select>
                  </div>
                  <div class="col-8 col-md-9">
                    <input type="tel" placeholder="Phone Number*" name="Phone" class="form-control" minlength="10"
                      maxlength="10" pattern="\d{10}" required />
                  </div>
                </div>
              </div>

              <div class="mb-3">
                <textarea rows="3" class="form-control" name="Message" placeholder="Your Business Needs*" maxlength="80"
                  required></textarea>
                <p class="text-success small mt-1 text-center">
                  <span id="remain">80</span> characters remaining
                </p>
              </div>

              <div class="mb-3 text-center">
                <img src="https://www.digicommerce.in/captcha-generator/img_gen.php" alt="Captcha"
                  class="img-fluid rounded mb-2" width="150" height="50" />
                <input type="text" name="user_input" class="form-control mt-2" placeholder="Enter Captcha*" required />
              </div>

              <div class="text-center">
                <button type="submit" class="btn btn-primary w-100 mt-2">
                  <i class="fas fa-paper-plane me-1"></i> Submit Request
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Heading Section -->
  <div class="container-fluid bg-light py-5">
    <div class="container text-center mb-4 wow fadeInUp" data-wow-delay="0.2s">
      <!-- Animated Heading with Gradient Underline -->
      <h2 class="fw-bold text-primary mb-3 heading-underline">
        Premium <span class="text-gradient">A+ Content (EBC)</span> & Rich Product Description Services
      </h2>
      <p class="lead text-muted" style="font-size:1rem; line-height:1.6;">
        We transform ordinary product listings into conversion-driving assets by combining design, copywriting, and
        strategy to exceed customer expectations.
      </p>
    </div>
  </div>


  <!-- Why Upgrade Section -->
  <div class="container-fluid bg-light py-5">
    <div class="container">
      <div class="row align-items-center g-4">

        <!-- Text Section -->
        <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.2s">
          <h3 class="fw-semibold text-secondary mb-3 heading-underline">
            Transform Your Product Listings with Professional <span class="text-gradient">A+ Content</span>
          </h3>
          <p class="text-muted" style="font-size:1rem; line-height:1.6;">
            In today's competitive e-commerce landscape, standard product listings often fail to capture attention. Our
            A+ Content (EBC) and Rich Product Description services professionally elevate your pages with striking
            visuals, benefit-driven copy, and layout strategies that boost conversions and reduce returns.
          </p>
          <a href="#contactForm" class="btn btn-primary mt-3 shadow-sm hover-scale">
            Request a Free Consultation
          </a>
        </div>

        <!-- Image Section -->
        <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
          <img src="https://via.placeholder.com/500x300" class="img-fluid rounded shadow-lg hover-zoom"
            alt="A+ content sample" />
        </div>

      </div>
    </div>
  </div>


  <!-- Key Features Section -->
  <div class="container-fluid bg-light py-5">
    <div class="container">
      <div class="text-center mb-5">
        <h3 class="fw-bold text-primary heading-underline">
          Key Features of Our <span class="text-gradient">A+ Content & RPD</span> Services
        </h3>
        <hr class="mx-auto" style="width: 60px; border-top: 3px solid #ff8500" />
      </div>

      <div class="row g-4">

        <!-- Feature Card 1 -->
        <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
          <div class="card h-100 shadow-sm border-0 hover-lift feature-card">
            <div class="card-body text-center">
              <div class="feature-icon mb-3">
                <i class="fas fa-lightbulb text-gradient fa-2x"></i>
              </div>
              <h5 class="card-title fw-semibold text-gradient">Strategic Content Planning</h5>
              <p class="card-text text-muted">
                We analyze your product line, audience & competitors to craft a content plan that highlights your unique
                selling points.
              </p>
            </div>
          </div>
        </div>

        <!-- Feature Card 2 -->
        <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.2s">
          <div class="card h-100 shadow-sm border-0 hover-lift feature-card">
            <div class="card-body text-center">
              <div class="feature-icon mb-3">
                <i class="fas fa-paint-brush text-gradient fa-2x"></i>
              </div>
              <h5 class="card-title fw-semibold text-gradient">Professional Module Design</h5>
              <p class="card-text text-muted">
                Visually appealing modules designed to marketplace guidelines, keeping your brand consistent and
                compelling.
              </p>
            </div>
          </div>
        </div>

        <!-- Feature Card 3 -->
        <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
          <div class="card h-100 shadow-sm border-0 hover-lift feature-card">
            <div class="card-body text-center">
              <div class="feature-icon mb-3">
                <i class="fas fa-file-alt text-gradient fa-2x"></i>
              </div>
              <h5 class="card-title fw-semibold text-gradient">Rich Product Descriptions</h5>
              <p class="card-text text-muted">
                Detailed, persuasive descriptions highlighting benefits, features, and differentiators to drive
                conversions.
              </p>
            </div>
          </div>
        </div>

        <!-- Continue remaining cards similarly with different icons -->

      </div>
    </div>
  </div>

  <!-- complete  -->

  <div class="container mb-5 how-we-work py-5 bg-light">
    <!-- Section Heading -->
    <div class="text-center mb-5">
      <h2 class="section2-head fw-bold mb-2 heading-underline text-gradient">
        Our A+ Content Creation Process
      </h2>
      <p class="text-muted" style="font-size:1rem; line-height:1.6;">
        We follow a proven methodology to create high-performing product content that drives results.
      </p>
      <hr class="divider mx-auto" />
    </div>

    <!-- Process Cards -->
    <div class="row g-4 text-center">
      <!-- Card 1 -->
      <div class="col-md-4">
        <div class="process-card p-4 shadow-sm rounded">
          <div class="icon mb-3">
            <img src="https://www.digicommerce.in/ecommerce-management/image/growth.webp" alt="Research and Strategy"
              title="Research and Strategy" width="90" height="80">
          </div>
          <h5 class="fw-semibold mb-2">Research & Strategy</h5>
          <p class="text-muted" style="font-size:0.95rem;">
            We analyze your products, competitors, and target audience to develop a content strategy that highlights
            your unique value proposition.
          </p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-4">
        <div class="process-card p-4 shadow-sm rounded">
          <div class="icon mb-3">
            <img src="https://www.digicommerce.in/ecommerce-management/image/ask-the-expert-150x150.png.webp"
              alt="Content Development" title="Content Development" width="90" height="80">
          </div>
          <h5 class="fw-semibold mb-2">Content Development</h5>
          <p class="text-muted" style="font-size:0.95rem;">
            Our copywriters craft compelling product narratives while designers create visual layouts that follow
            marketplace guidelines.
          </p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4">
        <div class="process-card p-4 shadow-sm rounded">
          <div class="icon mb-3">
            <img src="https://www.digicommerce.in/ecommerce-management/image/problem-solving-150x150.png.webp"
              alt="Review & Approval" title="Review & Approval" width="90" height="80">
          </div>
          <h5 class="fw-semibold mb-2">Review & Approval</h5>
          <p class="text-muted" style="font-size:0.95rem;">
            We present drafts for your review, incorporating feedback to ensure the final product meets your
            expectations.
          </p>
        </div>
      </div>
    </div>
  </div>


  <!-- hellow -->

  <!-- impact start  -->


  <!-- Include AOS CSS in head -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <!-- Include Bootstrap Icons if not already included -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <div class="container-fluid bg-light py-5 cont-two">
    <div class="container">
      <!-- Section Heading -->
      <div class="text-center mb-5">
        <h2 class="section2-head fw-bold mb-2 heading-underline text-gradient" data-aos="fade-down"
          data-aos-duration="1000">
          Our A+ Content Impact
        </h2>
        <p class="text-muted mb-2" style="font-size:1rem; line-height:1.4;" data-aos="fade-up" data-aos-duration="1000"
          data-aos-delay="200">
          Measurable Results That Drive Business Growth
        </p>
        <p class="text-muted" style="font-size:0.95rem; line-height:1.6;" data-aos="fade-up" data-aos-duration="1000"
          data-aos-delay="400">
          Our clients consistently see significant improvements in key performance metrics after implementing our A+
          Content solutions.
        </p>
      </div>

      <!-- Impact Cards -->
      <div class="row g-4 justify-content-center text-center">
        <!-- Card 1 -->
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
          <div class="impact-card p-4 rounded h-100 hover-zoom shadow-lg bg-gradient-light position-relative">
            <div class="icon-circle mb-3">
              <i class="bi bi-graph-up-arrow impact-icon"></i>
            </div>
            <h4 class="fs-1 fw-bold mb-2">10-15%</h4>
            <h5 class="fw-semibold mb-2">Increase in Conversion Rates</h5>
            <p class="text-muted mb-0">
              Optimized listings help attract and convert more shoppers, boosting overall sales.
            </p>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
          <div class="impact-card p-4 rounded h-100 hover-zoom shadow-lg bg-gradient-light position-relative">
            <div class="icon-circle mb-3">
              <i class="bi bi-arrow-down-circle impact-icon"></i>
            </div>
            <h4 class="fs-1 fw-bold mb-2">20-30%</h4>
            <h5 class="fw-semibold mb-2">Reduction in Returns</h5>
            <p class="text-muted mb-0">
              Clear and informative product descriptions reduce mis-purchases and returns.
            </p>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
          <div class="impact-card p-4 rounded h-100 hover-zoom shadow-lg bg-gradient-light position-relative">
            <div class="icon-circle mb-3">
              <i class="bi bi-search impact-icon"></i>
            </div>
            <h4 class="fs-1 fw-bold mb-2">15-25%</h4>
            <h5 class="fw-semibold mb-2">Improvement in Search Visibility</h5>
            <p class="text-muted mb-0">
              Enhanced content improves search ranking and product discoverability across marketplaces.
            </p>
          </div>
        </div>

        <!-- Card 4 -->
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="400">
          <div class="impact-card p-4 rounded h-100 hover-zoom shadow-lg bg-gradient-light position-relative">
            <div class="icon-circle mb-3">
              <i class="bi bi-cart-check impact-icon"></i>
            </div>
            <h4 class="fs-1 fw-bold mb-2">5-10%</h4>
            <h5 class="fw-semibold mb-2">Higher Average Order Value</h5>
            <p class="text-muted mb-0">
              Effective cross-selling and product presentation increase the average cart value.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Include AOS JS before closing body -->
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 1000,
      once: true,
    });

    // Optional: Icon bounce animation on hover
    const icons = document.querySelectorAll('.impact-icon');
    icons.forEach(icon => {
      icon.parentElement.parentElement.addEventListener('mouseenter', () => {
        icon.classList.add('animate__animated', 'animate__bounce');
      });
      icon.parentElement.parentElement.addEventListener('mouseleave', () => {
        icon.classList.remove('animate__animated', 'animate__bounce');
      });
    });
  </script>

  <style>
    .impact-card {
      transition: all 0.4s ease;
      cursor: pointer;
    }

    .impact-card.hover-zoom:hover {
      transform: translateY(-8px) scale(1.03);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }

    .icon-circle {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      background: linear-gradient(135deg, #ff8500, #ff5e62);
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto;
      transition: transform 0.4s;
    }

    .impact-card:hover .icon-circle {
      transform: rotate(15deg) scale(1.1);
    }

    .impact-icon {
      font-size: 2.5rem;
      color: white;
    }
  </style>




  <!-- impact end  -->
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


  <!-- Frequently start -->

  <section class="faq-section py-5" id="faq">
    <div class="container">
      <!-- Heading -->
      <div class="text-center mb-5">
        <h2 class="fw-bold text-primary mb-2">Frequently Asked Questions About A+ Content</h2>
        <div class="gradient-underline mx-auto mb-3"></div>
        <p class="text-muted">Get answers to common questions about Enhanced Brand Content and Rich Product Descriptions
        </p>
      </div>

      <!-- FAQ Cards -->
      <div class="row g-4 justify-content-center">

        <!-- Card 1 -->
        <div class="col-md-6 col-lg-4">
          <div class="faq-card p-4 h-100 text-center">
            <div class="icon-circle mb-3">
              <i class="fas fa-info-circle faq-icon"></i>
            </div>
            <h5 class="fw-semibold mb-3">What is A+ Content (Enhanced Brand Content)?</h5>
            <p class="text-muted">
              A+ Content (also called Enhanced Brand Content or EBC) is premium product content available to
              brand-registered sellers on Amazon. It allows you to enhance your product descriptions with rich media,
              comparison charts, lifestyle images, and formatted text to create more engaging product pages that can
              increase conversions.
            </p>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="col-md-6 col-lg-4">
          <div class="faq-card p-4 h-100 text-center">
            <div class="icon-circle mb-3">
              <i class="fas fa-file-alt faq-icon"></i>
            </div>
            <h5 class="fw-semibold mb-3">How is RPD different from A+ Content?</h5>
            <p class="text-muted">
              Rich Product Descriptions (RPD) are Walmart's version of enhanced content, offering similar benefits to
              Amazon's A+ Content but with different technical requirements and module options. While the goals are the
              same (better product presentation), the implementation differs between marketplaces.
            </p>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="col-md-6 col-lg-4">
          <div class="faq-card p-4 h-100 text-center">
            <div class="icon-circle mb-3">
              <i class="fas fa-user-check faq-icon"></i>
            </div>
            <h5 class="fw-semibold mb-3">Do I need to be brand registered to use A+ Content?</h5>
            <p class="text-muted">
              Yes, Amazon requires brand registration in their Brand Registry program to access A+ Content features. For
              other marketplaces like Walmart, brand registration may or may not be required depending on their current
              policies.
            </p>
          </div>
        </div>

        <!-- Card 4 -->
        <div class="col-md-6 col-lg-4">
          <div class="faq-card p-4 h-100 text-center">
            <div class="icon-circle mb-3">
              <i class="fas fa-clock faq-icon"></i>
            </div>
            <h5 class="fw-semibold mb-3">How long does it take to create and approve A+ Content?</h5>
            <p class="text-muted">
              The creation process typically takes 5-7 business days from content brief to final design. Amazon's
              approval process usually takes another 3-7 business days. Walmart's RPD approval is generally faster,
              often within 1-3 business days.
            </p>
          </div>
        </div>

        <!-- Card 5 -->
        <div class="col-md-6 col-lg-4">
          <div class="faq-card p-4 h-100 text-center">
            <div class="icon-circle mb-3">
              <i class="fas fa-search faq-icon"></i>
            </div>
            <h5 class="fw-semibold mb-3">Can A+ Content help with SEO on Amazon?</h5>
            <p class="text-muted">
              While A+ Content itself isn't directly indexed for Amazon search, well-optimized content can improve dwell
              time and conversion rates - both of which are positive ranking signals. The text in A+ modules can also
              reinforce your product's relevant keywords.
            </p>
          </div>
        </div>

        <!-- Card 6 -->
        <div class="col-md-6 col-lg-4">
          <div class="faq-card p-4 h-100 text-center">
            <div class="icon-circle mb-3">
              <i class="fas fa-sync-alt faq-icon"></i>
            </div>
            <h5 class="fw-semibold mb-3">How often should I update my A+ Content?</h5>
            <p class="text-muted">
              We recommend reviewing and potentially refreshing your A+ Content every 6-12 months, or whenever you have
              significant product updates, new competitive pressures, or seasonal changes that warrant content updates.
            </p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <style>
    .faq-section {
      background-color: #f8f9fa;
      /* same as page background */
    }

    .gradient-underline {
      width: 30%;
      height: 4px;
      background: linear-gradient(90deg, #ff8500, #ff4d6d);
      border-radius: 2px;
    }

    .faq-card {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
      transition: transform 0.4s, box-shadow 0.4s;
      padding-top: 30px;
      position: relative;
    }

    .faq-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    .icon-circle {
      width: 80px;
      height: 80px;
      margin: 0 auto;
      border-radius: 50%;
      background: linear-gradient(135deg, #ff8500, #ff4d6d);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: transform 0.4s, background 0.4s;
    }

    .faq-card:hover .icon-circle {
      transform: scale(1.2) rotate(10deg);
      background: linear-gradient(135deg, #ff4d6d, #ff8500);
    }

    .faq-icon {
      font-size: 36px;
      color: #fff;
    }

    .faq-card h5 {
      font-size: 1.1rem;
    }

    .faq-card p {
      font-size: 0.95rem;
      line-height: 1.5;
      margin-bottom: 0;
    }
  </style>



  <!-- Frequently end -->

  <!-- tistning today start  -->



  <section class="get-started-section py-5">
    <div class="container">
      <!-- Heading -->
      <div class="text-center mb-4">
        <h2 class="fw-bold text-primary section2-head mb-2 lh-sm">
          Get Started With Premium Product Listings Today
        </h2>
        <div class="gradient-underline mx-auto mb-3"></div>
      </div>

      <!-- Paragraph Content -->
      <div class="text-center px-3 px-md-5">
        <p class="text-muted para" style="line-height:1.8; font-size:1rem;">
          In today's competitive e-commerce landscape, basic product listings simply aren't enough to stand out and
          convert browsers into buyers. Our A+ Content and Rich Product Description services transform your product
          pages into powerful sales tools that communicate value, build trust, and guide customers toward purchase.
          Whether you need Amazon A+ Content, Walmart RPD, or enhanced listings for other platforms, our team of content
          strategists, designers, and marketplace experts will create content that performs. We combine
          conversion-focused copywriting with visually compelling designs to highlight your products' unique selling
          points while meeting each marketplace's technical requirements. The result? Listings that not only look
          professional but actually drive measurable improvements in conversion rates, average order value, and overall
          sales performance. Don't let your products get lost in crowded marketplaces - elevate your listings with
          content that converts. Contact us today to discuss how we can enhance your product pages and help you achieve
          better e-commerce results.
        </p>
      </div>
    </div>
  </section>

  <style>
    .get-started-section {
      background-color: #f8f9fa;
      /* consistent with page background */
    }

    .gradient-underline {
      width: 30%;
      height: 4px;
      background: linear-gradient(90deg, #ff8500, #ff4d6d);
      border-radius: 2px;
    }
  </style>



  <!-- tistning today end  -->


  <div class="m-4"></div>
  <style>
    .form-section-banner_selling {
      /* border: 2px solid #FF8500; */
      box-shadow: rgba(0, 0, 0, 0.19) 0px 10px 20px,
        rgba(0, 0, 0, 0.23) 0px 6px 6px;
      background-color: #fff;
      padding: 10px 10px;
      margin: 30px 50px;
      border-radius: 15px;
    }
  </style>

  <!-- Display Comments -->
  <div id="commentsSection">
    <!-- Comments will be dynamically loaded here -->
  </div>
  <div class="m-4"></div>

  <script>
    document
      .getElementById("commentForm")
      .addEventListener("submit", function (event) {
        event.preventDefault(); // Prevent the default form submission

        const formData = new FormData(this);

        // Send the form data via AJAX
        fetch("../registration_cm.php", {
          method: "POST",
          body: formData,
        })
          .then((response) => response.json())
          .then((data) => {
            if (data.status === "success") {
              alert("Comment submitted successfully!");
              loadComments(); // Reload comments after successful submission
            } else {
              alert("Error submitting comment: " + data.message);
            }
          })
          .catch((error) => console.error("Error:", error));
      });

    // Function to load comments
    function loadComments() {
      const purl = document.querySelector('input[name="purl"]').value;

      fetch("../registration_cm.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify({
          purl: purl,
        }),
      })
        .then((response) => response.json())
        .then((comments) => {
          const commentsSection = document.getElementById("commentsSection");
          commentsSection.innerHTML = ""; // Clear previous comments

          comments.forEach((comment) => {
            const commentDiv = document.createElement("div");
            commentDiv.className = "comment";
            commentDiv.innerHTML = `
                <strong>${comment.name}</strong>:
                <p>${comment.message}</p>
                <small>${new Date(comment.created_at).toLocaleString()}</small>
            `;
            commentsSection.appendChild(commentDiv);
          });
        })
        .catch((error) => console.error("Error loading comments:", error));
    }

    // Load comments on page load
    window.onload = function () {
      loadComments();
    };
  </script>

  <!-- contact us start  -->


  <div class="container my-5 py-4">
    <!-- Heading -->
    <h4 class="text-center fw-bold mb-2  gradient-text animate__animated animate__fadeInDown"
      style="font-size:1.8rem; heading-underline">
      Contact Us
    </h4>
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

            <!-- CAPTCHA -->
            <div class="mb-3 row align-items-center gx-2">
              <div class="col-6 text-center">
                <img src="https://www.digicommerce.in/captcha-generator/img_gen.php" alt="Captcha"
                  class="img-fluid rounded mb-2">
                <button type="button" onclick="Captcha.refreshCaptcha()" class="btn btn-outline-primary btn-sm">
                  <i class="fa fa-refresh"></i> Refresh
                </button>
              </div>
              <div class="col-6">
                <input type="text" name="user_input" placeholder="Enter Captcha" class="form-control" required>
              </div>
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



  <!-- contact us end  -->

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

<!-- Mirrored from html.awaikenthemes.com/proshield/project-single.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 22 Mar 2025 01:59:57 GMT -->

</html>