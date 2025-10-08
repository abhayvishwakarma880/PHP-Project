<!DOCTYPE html>
<html lang="zxx">

<!-- Mirrored from html.awaikenthemes.com/proshield/blog.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 22 Mar 2025 01:59:50 GMT -->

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
            <h1 class="wow fadeInUp" data-cursor="-opaque">Search Engine Optimization</h1>
            <nav class="wow fadeInUp" data-wow-delay="0.2s">
              <!-- <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index-2.html">home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">blog</li>
                            </ol> -->
            </nav>
          </div>
          <!-- Page Header Box End -->
        </div>
      </div>
    </div>
  </div>
  <!-- Page Header End -->




  <style>
    .main-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }

    .section-header {
      text-align: center;
      margin: 80px 0 60px;
      position: relative;
    }

    .section-header h1 {
      font-size: 2.5rem;
      font-weight: 700;
      color: var(--light);
      margin-bottom: 20px;
      position: relative;
      display: inline-block;
    }

    .section-header h1::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 3px;
      background: var(--accent);
    }

    .section-header p {
      font-size: 1.1rem;
      color: var(--gray);
      max-width: 700px;
      margin: 0 auto;
    }

    .blog-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
      gap: 30px;
      margin-bottom: 60px;
    }

    .security-card {
      background: var(--dark);
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border-top: 3px solid var(--accent);
    }

    .security-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
    }

    .card-image {
      height: 200px;
      position: relative;
      overflow: hidden;
    }

    .card-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }

    .security-card:hover .card-image img {
      transform: scale(1.05);
    }

    .card-content {
      padding: 25px;
    }

    .card-meta {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 15px;
      font-size: 0.85rem;
    }

    .card-date {
      color: var(--gray);
    }

    .card-category {
      background: var(--secondary);
      color: var(--accent);
      padding: 4px 12px;
      border-radius: 4px;
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.75rem;
    }

    .card-title {
      font-size: 1.25rem;
      font-weight: 600;
      margin-bottom: 15px;
      color: var(--light);
      line-height: 1.4;
    }

    .card-title a {
      color: inherit;
      text-decoration: none;
      transition: color 0.3s;
    }

    .card-title a:hover {
      color: var(--accent);
    }

    .card-excerpt {
      color: var(--gray);
      font-size: 0.95rem;
      margin-bottom: 20px;
      line-height: 1.6;
    }

    .card-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-top: 1px solid rgba(125, 141, 167, 0.2);
      padding-top: 15px;
    }

    .read-more {
      background: var(--primary);
      color: white;
      padding: 8px 16px;
      border-radius: 4px;
      text-decoration: none;
      font-weight: 500;
      font-size: 0.85rem;
      transition: background 0.3s;
    }

    .read-more:hover {
      background: var(--accent);
    }

    .threat-level {
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: 0.85rem;
      font-weight: 500;
    }

    .threat-indicator {
      width: 10px;
      height: 10px;
      border-radius: 50%;
    }

    .threat-critical {
      background: var(--critical);
    }

    .threat-high {
      background: var(--high);
    }

    .threat-medium {
      background: var(--medium);
    }

    .threat-low {
      background: var(--low);
    }

    .pagination {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
      margin: 50px 0;
    }

    .pagination a {
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--dark);
      color: var(--light);
      text-decoration: none;
      font-weight: 500;
      border-radius: 4px;
      transition: background 0.3s;
    }

    .pagination a:hover,
    .pagination a.active {
      background: var(--primary);
      color: white;
    }

    @media (max-width: 768px) {
      .blog-grid {
        grid-template-columns: 1fr;
      }

      .section-header {
        margin: 60px 0 40px;
      }

      .section-header h1 {
        font-size: 2rem;
      }
    }
  </style>
  </head>

  <body>
    <!-- <div class="grid-overlay"></div> -->

    <section class="seo-services-section py-5" style="background: linear-gradient(135deg, #f5e6d3 0%, #d4b896 100%);">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left Content Column -->
            <div class="col-lg-6 col-md-6 mb-4 mb-md-0">
                <h1 class="fw-bold mb-3" style="color: #1a1a1a; line-height: 1.2; font-size: 2.5rem;">
                    Unlock Your Website's Potential with Expert SEO Services
                </h1>
                <p class="mb-3" style="color: #333; text-align: justify; font-size: 0.95rem; line-height: 1.6;">
                    Boost your online presence with the best SEO services in Delhi. As one of the top SEO companies in India, we offer tailored SEO solutions to help your business rank higher and attract quality traffic. Choose a trusted SEO marketing agency in India for proven results Achieve higher rankings with expert SEO services India. As a leading SEO marketing agency in India, we offer customized SEO strategies to enhance your online presence and drive business success.
                </p>
                <p class="fw-semibold" style="color: #1a1a1a; font-size: 1rem;">
                    Join Us to Achive Your eCommerce Dream
                </p>
            </div>

            <!-- Right Form Column -->
            <div class="col-lg-6 col-md-6">
                <div class="card shadow-lg border-0" style="border-radius: 15px;">
                    <div class="card-body p-4">
                        <h3 class="text-center fw-bold mb-4" style="color: #dc3545; font-size: 1.75rem;">Start Selling Now</h3>
                        
                        <form>
                            <!-- Full Name -->
                            <div class="mb-3">
                                <input type="text" class="form-control" placeholder="Full Name*" required style="border-radius: 8px; border: 1px solid #ddd; padding: 10px 15px;">
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <input type="email" class="form-control" placeholder="Email Id*" required style="border-radius: 8px; border: 1px solid #ddd; padding: 10px 15px;">
                            </div>

                            <!-- Phone Number with Country Code -->
                            <div class="mb-3">
                                <div class="row g-2">
                                    <div class="col-3">
                                        <input type="text" class="form-control text-center" value="91" readonly style="border-radius: 8px; border: 1px solid #ddd; background-color: #f8f9fa; padding: 10px;">
                                    </div>
                                    <div class="col-9">
                                        <input type="tel" class="form-control" placeholder="Phone Number*" required style="border-radius: 8px; border: 1px solid #ddd; padding: 10px 15px;">
                                    </div>
                                </div>
                            </div>

                            <!-- Character Counter -->
                            <div class="text-end mb-2">
                                <small class="text-success fw-semibold" style="font-size: 0.85rem;">80 characters remaining</small>
                            </div>

                            <!-- Message -->
                            <div class="mb-3">
                                <textarea class="form-control" rows="3" placeholder="Enter Your Message*" maxlength="80" style="border-radius: 8px; border: 1px solid #ddd; resize: none; padding: 10px 15px;"></textarea>
                            </div>

                            <!-- Captcha -->
                            <div class="mb-3">
                                <div class="row g-2 align-items-center">
                                    <div class="col-5">
                                        <div class="captcha-box p-2 text-center fw-bold" style="background-color: #f8f9fa; border: 1px solid #ddd; border-radius: 8px; letter-spacing: 5px; font-family: 'Courier New', monospace; font-size: 1.3rem;">
                                            2p60
                                        </div>
                                    </div>
                                    <div class="col-7">
                                        <input type="text" class="form-control" placeholder="Enter Captcha" required style="border-radius: 8px; border: 1px solid #ddd; padding: 10px 15px;">
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="text-center">
                                <button type="submit" class="btn px-4 fw-semibold" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; padding: 12px 40px; font-size: 1rem;">
                                    Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Action Buttons -->
    <div style="position: fixed; right: 0; top: 50%; transform: translateY(-50%); z-index: 1000;">
        <a href="tel:+911234567890" class="d-block mb-2 p-3 text-white text-center" style="background-color: #007bff; text-decoration: none; border-radius: 8px 0 0 8px; width: 50px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                <path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z"/>
            </svg>
        </a>
        <a href="https://wa.me/911234567890" target="_blank" class="d-block p-3 text-white text-center" style="background-color: #25d366; text-decoration: none; border-radius: 8px 0 0 8px; width: 50px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/>
            </svg>
        </a>
    </div>
</section>

<style>
    .seo-services-section .btn:hover {
        background-color: #e67e00;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 140, 0, 0.3);
    }

    .seo-services-section .form-control:focus {
        border-color: #ff8c00;
        box-shadow: 0 0 0 0.2rem rgba(255, 140, 0, 0.25);
        outline: none;
    }

    .captcha-box {
        user-select: none;
    }

    @media (max-width: 768px) {
        .seo-services-section h1 {
            font-size: 1.8rem !important;
        }
    }
</style>



<!-- Section 1: Boost Your Rankings -->
<section class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <h2 class="text-center fw-bold mb-4" style="font-size: 2.2rem; color: #1a1a1a;">Boost Your Rankings with Expert SEO Services</h2>
        <p class="text-center mx-auto" style="max-width: 1200px; font-size: 0.95rem; line-height: 1.7; color: #333;">
            Our expert SEO services are tailored to help you achieve long-term success by improving your website visibility and search engine ranking. We start with a detailed audit to identify areas for improvement, followed by strategic keyword research to drive targeted traffic to your site. Our on-page and off-page SEO techniques focus on optimizing your content, technical aspects, and user experience. We also provide local SEO strategies to ensure you stand out in your area. Our goal is to bring you sustained organic traffic, increase conversions, and help you achieve your business objectives.
        </p>
    </div>
</section>

<!-- Section 2: Comprehensive SEO Services -->
<section class="py-5" style="background-color: #fff;">
    <div class="container">
        <h2 class="text-center fw-bold mb-3" style="font-size: 2.2rem; color: #1a1a1a;">Comprehensive Search Engine Optimization (SEO) Services</h2>
        <div class="text-center mb-4">
            <div style="width: 80px; height: 3px; background-color: #ff8c00; margin: 0 auto;"></div>
        </div>
        <p class="text-center mx-auto mb-5" style="max-width: 1200px; font-size: 0.95rem; line-height: 1.7; color: #333;">
            In today's highly competitive digital market, it's not enough to simply have a website; you need to ensure that it gets seen by your target audience. At DigiCommerce, we offer comprehensive Search Engine Optimization (SEO) services to help businesses improve their online visibility, drive traffic, and increase conversions. Whether you are a startup, small business, or an established brand, our expert SEO strategies are designed to help you gain a competitive edge and achieve measurable results. SEO is a long-term investment in your online presence, and we are here to guide you through the entire process. From in-depth keyword research to on-page and off-page optimization, we focus on building strategies that deliver sustainable results for your business.
        </p>
    </div>
</section>

<!-- Section 3: Our Full-Spectrum SEO Services -->
<section class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <h2 class="text-center fw-bold mb-3" style="font-size: 2rem; color: #1a1a1a;">Our Full-Spectrum SEO Services</h2>
        <div class="text-center mb-5">
            <div style="width: 80px; height: 3px; background-color: #ff8c00; margin: 0 auto;"></div>
        </div>
    </div>
</section>

<!-- Section 4: Keyword Research -->
<section class="py-5" style="background-color: #fff; border-top: 1px solid #e0e0e0;">
    <div class="container">
        <h3 class="text-center fw-bold mb-3" style="font-size: 1.8rem; color: #1a1a1a;">1. Keyword Research & Strategy Development</h3>
        <div class="text-center mb-4">
            <div style="width: 80px; height: 3px; background-color: #ff8c00; margin: 0 auto;"></div>
        </div>
        <p class="text-center mx-auto mb-4" style="max-width: 1100px; font-size: 0.95rem; line-height: 1.7; color: #333;">
            Keyword research is the foundation of any successful SEO strategy. At DigiCommerce, we begin by understanding your business objectives, target market, and competitors to develop an SEO strategy that aligns with your goals. We use advanced tools to uncover valuable keywords that can attract the right audience to your website. Our keyword strategy includes:
        </p>
        <div class="mx-auto" style="max-width: 1100px;">
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>1. High-Volume Keyword Targeting:</strong> We research keywords with high search volumes that align with your business niche.</p>
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>2. Long-Tail Keyword Strategy:</strong> We focus on long-tail keywords that capture users in the research phase and help boost organic traffic.</p>
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>3. Search Intent Mapping:</strong> We map keywords to their search intent to ensure content relevance and improved user engagement.</p>
        </div>
    </div>
</section>

<!-- Section 5: On-Page SEO -->
<section class="py-5" style="background-color: #f8f9fa; border-top: 1px solid #e0e0e0;">
    <div class="container">
        <h3 class="text-center fw-bold mb-3" style="font-size: 1.8rem; color: #1a1a1a;">2. On-Page SEO Optimization</h3>
        <div class="text-center mb-4">
            <div style="width: 80px; height: 3px; background-color: #ff8c00; margin: 0 auto;"></div>
        </div>
        <p class="text-center mx-auto mb-4" style="max-width: 1100px; font-size: 0.95rem; line-height: 1.7; color: #333;">
            On-page optimization is vital to ensuring that both search engines and users find your content valuable. Our team works to optimize every element of your website to make it SEO-friendly and user-centric.
        </p>
        <div class="mx-auto" style="max-width: 1100px;">
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>1. Title and Meta Tags Optimization</strong> We optimize your title tags, meta descriptions, and header tags to ensure they are keyword-optimized and relevant.</p>
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>2. Content Optimization</strong> We enhance your content by strategically placing target keywords and creating engaging copy that appeals to both search engines and users.</p>
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>3. Internal Linking Strategy:</strong> We improve the navigation of your website through proper internal linking, which helps users discover relevant content and boosts SEO.</p>
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>4. Image Optimization:</strong> We ensure that images are optimized for SEO by including alt text, titles, and compressing them for faster load speeds.</p>
        </div>
    </div>
</section>

<!-- Section 6: Technical SEO -->
<section class="py-5" style="background-color: #fff; border-top: 1px solid #e0e0e0;">
    <div class="container">
        <h3 class="text-center fw-bold mb-3" style="font-size: 1.8rem; color: #1a1a1a;">3. Technical SEO for Site Performance</h3>
        <div class="text-center mb-4">
            <div style="width: 80px; height: 3px; background-color: #ff8c00; margin: 0 auto;"></div>
        </div>
        <p class="text-center mx-auto mb-4" style="max-width: 1100px; font-size: 0.95rem; line-height: 1.7; color: #333;">
            Technical SEO ensures that your website is technically sound and optimized for search engines. Our team uses a detailed technical audit to identify and fix issues that could hinder your website's search engine rankings.
        </p>
        <div class="mx-auto" style="max-width: 1100px;">
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>1. Website Speed Optimization:</strong> We reduce load times by compressing images, utilizing browser caching, and minifying CSS/JavaScript files.</p>
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>2. Mobile Optimization:</strong> We ensure that your website is mobile-responsive, as Google prioritizes mobile-friendly websites.</p>
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>3. Crawlability and Indexability:</strong> We analyze your website's structure to ensure that search engines can crawl and index your pages properly.</p>
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>4. HTTPS Encryption:</strong> We implement SSL certificates for secure browsing, which is also a ranking factor for Google.</p>
        </div>
    </div>
</section>

<!-- Section 7: Content Marketing -->
<section class="py-5" style="background-color: #f8f9fa; border-top: 1px solid #e0e0e0;">
    <div class="container">
        <h3 class="text-center fw-bold mb-3" style="font-size: 1.8rem; color: #1a1a1a;">4. Content Marketing & Optimization</h3>
        <div class="text-center mb-4">
            <div style="width: 80px; height: 3px; background-color: #ff8c00; margin: 0 auto;"></div>
        </div>
        <p class="text-center mx-auto mb-4" style="max-width: 1100px; font-size: 0.95rem; line-height: 1.7; color: #333;">
            Content is the backbone of SEO. Our content marketing and optimization services ensure that you consistently publish content that resonates with both your audience and search engines.
        </p>
        <div class="mx-auto" style="max-width: 1100px;">
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>1. Content Strategy Development:</strong> We develop a custom content strategy that includes blog posts, articles, case studies, and landing pages optimized for targeted keywords.</p>
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>2. Guest Blogging:</strong> We utilize guest posts on authoritative websites in your industry to acquire quality backlinks and drive traffic.</p>
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>3. Content Updates & Audits:</strong> We regularly review your website's content, updating it to remain relevant and optimize it for search engines.</p>
        </div>
    </div>
</section>

<!-- Section 8: Link Building -->
<section class="py-5" style="background-color: #fff; border-top: 1px solid #e0e0e0;">
    <div class="container">
        <h3 class="text-center fw-bold mb-3" style="font-size: 1.8rem; color: #1a1a1a;">5. Link Building & Off-Page SEO</h3>
        <div class="text-center mb-4">
            <div style="width: 80px; height: 3px; background-color: #ff8c00; margin: 0 auto;"></div>
        </div>
        <p class="text-center mx-auto mb-4" style="max-width: 1100px; font-size: 0.95rem; line-height: 1.7; color: #333;">
            Off-page SEO and link building play an important role in improving domain authority and increasing your website's credibility. We use ethical and effective link-building tactics to ensure your website gets the recognition it deserves.
        </p>
        <div class="mx-auto" style="max-width: 1100px;">
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>1. Quality Backlink Acquisition:</strong> We focus on obtaining high-quality backlinks from reputable sources in your industry.</p>
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>2. Influencer & Brand Partnerships:</strong> We help you collaborate with influencers and other businesses to generate backlinks and increase brand exposure.</p>
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>3. Social Media Engagement:</strong> We amplify your content's reach by sharing it across social media platforms, driving traffic and attracting natural backlinks.</p>
        </div>
    </div>
</section>

<!-- Section 9: Local SEO -->
<section class="py-5" style="background-color: #f8f9fa; border-top: 1px solid #e0e0e0;">
    <div class="container">
        <h3 class="text-center fw-bold mb-3" style="font-size: 1.8rem; color: #1a1a1a;">6. Local SEO for Targeting Geographically Relevant Audiences</h3>
        <div class="text-center mb-4">
            <div style="width: 80px; height: 3px; background-color: #ff8c00; margin: 0 auto;"></div>
        </div>
        <p class="text-center mx-auto mb-4" style="max-width: 1100px; font-size: 0.95rem; line-height: 1.7; color: #333;">
            For businesses looking to attract local customers, local SEO is essential. We optimize your website and online presence to ensure you appear in local search results and Google Maps.
        </p>
        <div class="mx-auto" style="max-width: 1100px;">
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>1. Google My Business Optimization:</strong> We set up and optimize your GMB profile to ensure your business appears in local search results.</p>
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>2. NAP Consistency:</strong> We maintain consistency in your Name, Address, and Phone Number (NAP) across local directories and websites to improve local rankings.</p>
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>3. Localized Content Creation:</strong> We develop content that is tailored to specific geographic areas to increase visibility and connect with local customers.</p>
        </div>
    </div>
</section>

<!-- Section 10: E-Commerce SEO -->
<section class="py-5" style="background-color: #fff; border-top: 1px solid #e0e0e0;">
    <div class="container">
        <h3 class="text-center fw-bold mb-3" style="font-size: 1.8rem; color: #1a1a1a;">7. E-Commerce SEO for Online Stores</h3>
        <div class="text-center mb-4">
            <div style="width: 80px; height: 3px; background-color: #ff8c00; margin: 0 auto;"></div>
        </div>
        <p class="text-center mx-auto mb-4" style="max-width: 1100px; font-size: 0.95rem; line-height: 1.7; color: #333;">
            E-commerce websites require a specific approach to SEO due to the nature of product listings, inventory, and customer behavior. Our e-commerce SEO strategies help your online store rank higher in search results, driving more traffic and increasing conversions.
        </p>
        <div class="mx-auto" style="max-width: 1100px;">
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>1. Product Page Optimization:</strong> We optimize product descriptions, images, and titles with relevant keywords to ensure better search visibility.</p>
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>2. Review Optimization:</strong> We help generate and optimize customer reviews to boost product credibility and increase rankings.</p>
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>3. Schema Markup for Products:</strong> We implement schema markup to display product information directly in search results, enhancing visibility.</p>
        </div>
    </div>
</section>

<style>
    @media (max-width: 768px) {
        section h2 {
            font-size: 1.6rem !important;
        }
        section h3 {
            font-size: 1.4rem !important;
        }
    }
</style>

<!-- Section 11: Mobile SEO -->
<section class="py-5" style="background-color: #f8f9fa; border-top: 1px solid #e0e0e0;">
    <div class="container">
        <h3 class="text-center fw-bold mb-3" style="font-size: 1.8rem; color: #1a1a1a;">8. Mobile SEO for Mobile-First Indexing</h3>
        <div class="text-center mb-4">
            <div style="width: 80px; height: 3px; background-color: #ff8c00; margin: 0 auto;"></div>
        </div>
        <p class="text-center mx-auto mb-4" style="max-width: 1100px; font-size: 0.95rem; line-height: 1.7; color: #333;">
            As mobile searches continue to rise, mobile SEO has become a top priority. We ensure that your website is optimized for mobile devices, providing a seamless user experience while boosting your SEO efforts.
        </p>
        <div class="mx-auto" style="max-width: 1100px;">
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>1. Responsive Design:</strong> We design your website to adapt to all screen sizes and devices, enhancing usability and performance.</p>
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>2. Accelerated Mobile Pages (AMP):</strong> We implement AMP to speed up mobile pages, ensuring faster load times and a better user experience.</p>
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>3. Voice Search Optimization:</strong> We optimize your content for voice searches, ensuring it aligns with conversational queries.</p>
        </div>
    </div>
</section>

<!-- Section 12: SEO Analytics -->
<section class="py-5" style="background-color: #fff; border-top: 1px solid #e0e0e0;">
    <div class="container">
        <h3 class="text-center fw-bold mb-3" style="font-size: 1.8rem; color: #1a1a1a;">9. SEO Analytics and Reporting</h3>
        <div class="text-center mb-4">
            <div style="width: 80px; height: 3px; background-color: #ff8c00; margin: 0 auto;"></div>
        </div>
        <p class="text-center mx-auto mb-4" style="max-width: 1100px; font-size: 0.95rem; line-height: 1.7; color: #333;">
            To ensure that our SEO strategies are working effectively, we continuously monitor and report on your website's performance. We provide transparent, data-driven reports that highlight key metrics and insights.
        </p>
        <div class="mx-auto" style="max-width: 1100px;">
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>1. Traffic and Rank Tracking:</strong> We monitor keyword rankings, organic traffic, and user behavior to identify areas for improvement.</p>
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>2. Conversion Tracking:</strong> We track how visitors convert into customers and optimize your site to boost conversion rates.</p>
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>3. Custom SEO Reports:</strong> We provide you with detailed SEO reports, including key performance indicators (KPIs), allowing you to track the ROI of our services.</p>
        </div>
    </div>
</section>

<!-- Section 13: Continuous SEO Monitoring -->
<section class="py-5" style="background-color: #f8f9fa; border-top: 1px solid #e0e0e0;">
    <div class="container">
        <h3 class="text-center fw-bold mb-3" style="font-size: 1.8rem; color: #1a1a1a;">10. Continuous SEO Monitoring & Optimization</h3>
        <div class="text-center mb-4">
            <div style="width: 80px; height: 3px; background-color: #ff8c00; margin: 0 auto;"></div>
        </div>
        <p class="text-center mx-auto mb-4" style="max-width: 1100px; font-size: 0.95rem; line-height: 1.7; color: #333;">
            SEO is not a one-time effort. The digital landscape is constantly evolving, and so are SEO best practices. We monitor your SEO performance, staying up-to-date with algorithm changes, and adjusting our strategy to keep your website ahead of the competition.
        </p>
        <div class="mx-auto" style="max-width: 1100px;">
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>1. Performance Review:</strong> We regularly assess your website's performance and adjust strategies based on analytics.</p>
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>2. Continuous Improvement:</strong> We consistently improve your website's SEO to keep you ahead of industry trends and competitor activities.</p>
        </div>
    </div>
</section>

<style>
    @media (max-width: 768px) {
        section h3 {
            font-size: 1.4rem !important;
        }
    }
</style>


<!-- Section 14: Ready To Grow Your Business -->
<section class="py-5" style="background: linear-gradient(135deg, #00a8e8 0%, #0077b6 100%);">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left Content Column -->
            <div class="col-lg-6 col-md-6 mb-4 mb-md-0 text-white">
                <h2 class="fw-bold mb-3" style="font-size: 2.5rem;">Ready To Grow Your Bussiness</h2>
                <p class="mb-0" style="font-size: 1.1rem; line-height: 1.6;">Let's Contect with our Ecommerce Account Management Expert for your Valuable Solution.</p>
                <div style="width: 80px; height: 3px; background-color: #ff8c00; margin-top: 15px;"></div>
            </div>

            <!-- Right Form Column -->
            <div class="col-lg-6 col-md-6">
                <div class="card shadow-lg border-0" style="border-radius: 15px;">
                    <div class="card-body p-4">
                        <h3 class="text-center fw-bold mb-4" style="color: #dc3545; font-size: 1.75rem;">Start Selling Now</h3>
                        
                        <form>
                            <!-- Full Name -->
                            <div class="mb-3">
                                <input type="text" class="form-control" placeholder="Full Name*" required style="border-radius: 8px; border: 1px solid #ddd; padding: 10px 15px;">
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <input type="email" class="form-control" placeholder="Email Id*" required style="border-radius: 8px; border: 1px solid #ddd; padding: 10px 15px;">
                            </div>

                            <!-- Phone Number with Country Code -->
                            <div class="mb-3">
                                <div class="row g-2">
                                    <div class="col-3">
                                        <input type="text" class="form-control text-center" value="91" readonly style="border-radius: 8px; border: 1px solid #ddd; background-color: #f8f9fa; padding: 10px;">
                                    </div>
                                    <div class="col-9">
                                        <input type="tel" class="form-control" placeholder="Phone Number*" required style="border-radius: 8px; border: 1px solid #ddd; padding: 10px 15px;">
                                    </div>
                                </div>
                            </div>

                            <!-- Character Counter -->
                            <div class="text-end mb-2">
                                <small class="text-success fw-semibold" style="font-size: 0.85rem;">80 characters remaining</small>
                            </div>

                            <!-- Message -->
                            <div class="mb-3">
                                <textarea class="form-control" rows="3" placeholder="Enter Your Message*" maxlength="80" style="border-radius: 8px; border: 1px solid #ddd; resize: none; padding: 10px 15px;"></textarea>
                            </div>

                            <!-- Captcha -->
                            <div class="mb-3">
                                <div class="row g-2 align-items-center">
                                    <div class="col-5">
                                        <div class="d-flex align-items-center">
                                            <div class="captcha-box p-2 text-center fw-bold me-2" style="background-color: #f8f9fa; border: 1px solid #ddd; border-radius: 8px; letter-spacing: 5px; font-family: 'Courier New', monospace; font-size: 1.3rem; flex: 1;">
                                                /JI9
                                            </div>
                                            <button type="button" class="btn btn-warning px-3" style="border-radius: 8px; font-size: 0.9rem; white-space: nowrap;">Refresh</button>
                                        </div>
                                    </div>
                                    <div class="col-7">
                                        <input type="text" class="form-control" placeholder="Enter Captcha" required style="border-radius: 8px; border: 1px solid #ddd; padding: 10px 15px;">
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="text-center">
                                <button type="submit" class="btn px-5 fw-semibold" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; padding: 12px 50px; font-size: 1rem;">
                                    Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .captcha-box {
        user-select: none;
    }

    section .btn:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }

    section .form-control:focus {
        border-color: #ff8c00;
        box-shadow: 0 0 0 0.2rem rgba(255, 140, 0, 0.25);
        outline: none;
    }

    @media (max-width: 768px) {
        section h2 {
            font-size: 1.8rem !important;
        }
        
        section p {
            font-size: 1rem !important;
        }
    }
</style>

<!-- Section 15: How We Work -->
<section class="py-5" style="background-color: #fff;">
    <div class="container">
        <!-- Section Header -->
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-2" style="font-size: 2.2rem; color: #1a1a1a;">How We Work</h2>
            <p class="mx-auto" style="max-width: 900px; font-size: 0.95rem; color: #333;">Our strategies enhance visibility, conversions, and account efficiency, fueling growth and success. Solution.</p>
            <div style="width: 80px; height: 3px; background-color: #ff8c00; margin: 10px auto 0;"></div>
        </div>

        <!-- Three Cards Row -->
        <div class="row g-4">
            <!-- Card 1: Sales Growth -->
            <div class="col-lg-4 col-md-4">
                <div class="card h-100 text-center p-4" style="border: 2px solid #ff8c00; border-radius: 20px; background-color: #fffbf5;">
                    <div class="card-body">
                        <div class="mb-3">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Crect x='20' y='60' width='12' height='30' fill='%23e74c3c'/%3E%3Crect x='35' y='50' width='12' height='40' fill='%23f39c12'/%3E%3Crect x='50' y='40' width='12' height='50' fill='%23f1c40f'/%3E%3Crect x='65' y='30' width='12' height='60' fill='%2327ae60'/%3E%3Cpolyline points='25,65 40,55 55,45 70,35 85,25' fill='none' stroke='%233498db' stroke-width='3'/%3E%3Ccircle cx='25' cy='65' r='3' fill='%23e74c3c'/%3E%3Ccircle cx='40' cy='55' r='3' fill='%23f39c12'/%3E%3Ccircle cx='55' cy='45' r='3' fill='%23f1c40f'/%3E%3Ccircle cx='70' cy='35' r='3' fill='%2327ae60'/%3E%3Cpolygon points='75,20 85,25 80,30' fill='%233498db'/%3E%3Crect x='78' y='15' width='3' height='8' fill='%23e74c3c'/%3E%3Crect x='82' y='12' width='3' height='11' fill='%23f39c12'/%3E%3Cline x1='18' y1='90' x2='82' y2='90' stroke='%23333' stroke-width='2'/%3E%3Cline x1='18' y1='20' x2='18' y2='90' stroke='%23333' stroke-width='2'/%3E%3C/svg%3E" alt="Sales Growth" style="width: 80px; height: 80px;">
                        </div>
                        <h4 class="fw-bold mb-3" style="font-size: 1.4rem; color: #1a1a1a;">Sales Growth</h4>
                        <p style="font-size: 0.95rem; line-height: 1.6; color: #333;">We focus on boosting sales, driving higher conversions, increasing revenue, and ensuring business success in the competitive ecommerce marketplace by implementing strategic solutions tailored to your needs.</p>
                    </div>
                </div>
            </div>

            <!-- Card 2: Expert Services -->
            <div class="col-lg-4 col-md-4">
                <div class="card h-100 text-center p-4" style="border: 2px solid #ff8c00; border-radius: 20px; background-color: #fffbf5;">
                    <div class="card-body">
                        <div class="mb-3">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='35' r='15' fill='%23f5cba7'/%3E%3Cpath d='M35,50 Q50,45 65,50 L65,85 Q50,90 35,85 Z' fill='%233498db'/%3E%3Cline x1='42' y1='55' x2='42' y2='75' stroke='%23fff' stroke-width='2'/%3E%3Cline x1='58' y1='55' x2='58' y2='75' stroke='%23fff' stroke-width='2'/%3E%3Ccircle cx='35' cy='20' r='8' fill='%23f1c40f' stroke='%23333' stroke-width='2'/%3E%3Cpath d='M32,15 L35,10 L38,15' fill='none' stroke='%23333' stroke-width='2'/%3E%3Cline x1='35' y1='22' x2='35' y2='26' stroke='%23333' stroke-width='2'/%3E%3Ccircle cx='65' cy='25' r='10' fill='%2327ae60' stroke='%23333' stroke-width='2'/%3E%3Ctext x='65' y='30' font-size='14' fill='%23fff' text-anchor='middle' font-weight='bold'%3E%3F%3C/text%3E%3C/svg%3E" alt="Expert Services" style="width: 80px; height: 80px;">
                        </div>
                        <h4 class="fw-bold mb-3" style="font-size: 1.4rem; color: #1a1a1a;">Expert Services</h4>
                        <p style="font-size: 0.95rem; line-height: 1.6; color: #333;">We provide expert services like seller account management, product listing optimization, and targeted advertising to elevate your presence and performance on ecommerce platforms, driving growth and visibility.</p>
                    </div>
                </div>
            </div>

            <!-- Card 3: Tailored Solutions -->
            <div class="col-lg-4 col-md-4">
                <div class="card h-100 text-center p-4" style="border: 2px solid #ff8c00; border-radius: 20px; background-color: #fffbf5;">
                    <div class="card-body">
                        <div class="mb-3">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='55' r='25' fill='%23f1c40f'/%3E%3Cpath d='M40,50 L45,45 L55,55 L60,50' fill='none' stroke='%23333' stroke-width='3' stroke-linecap='round'/%3E%3Cline x1='50' y1='30' x2='50' y2='20' stroke='%23333' stroke-width='2'/%3E%3Cline x1='50' y1='80' x2='50' y2='88' stroke='%23333' stroke-width='2'/%3E%3Cline x1='50' y1='88' x2='45' y2='95' stroke='%23333' stroke-width='2'/%3E%3Cline x1='50' y1='88' x2='55' y2='95' stroke='%23333' stroke-width='2'/%3E%3Cpath d='M58,32 L62,28 L65,31' fill='%23f39c12'/%3E%3Cpath d='M42,32 L38,28 L35,31' fill='%23f39c12'/%3E%3Cpath d='M65,45 L70,42 L72,47' fill='%23f39c12'/%3E%3Cpath d='M35,45 L30,42 L28,47' fill='%23f39c12'/%3E%3Ccircle cx='62' cy='38' r='8' fill='%23e67e22'/%3E%3Cpath d='M58,38 L60,35 L62,38 L64,35 L66,38' fill='none' stroke='%23fff' stroke-width='2'/%3E%3C/svg%3E" alt="Tailored Solutions" style="width: 80px; height: 80px;">
                        </div>
                        <h4 class="fw-bold mb-3" style="font-size: 1.4rem; color: #1a1a1a;">Tailored Solutions</h4>
                        <p style="font-size: 0.95rem; line-height: 1.6; color: #333;">Our approach is meticulously tailored to align with your specific needs and goals, ensuring the implementation of efficient and effective strategies that not only drive success but also maximize your potential in the competitive.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(255, 140, 0, 0.3);
    }

    @media (max-width: 768px) {
        section h2 {
            font-size: 1.8rem !important;
        }
        
        section h4 {
            font-size: 1.2rem !important;
        }
    }
</style>


<!-- Section 16: Let's Talk Number -->
<section class="py-5" style="background: linear-gradient(135deg, #d4e7f5 0%, #c1dff0 100%);">
    <div class="container">
        <!-- Section Header -->
        <div class="text-center mb-4">
            <h2 class="fw-bold mb-2" style="font-size: 2.2rem; color: #1a1a1a;">Let's Talk Number</h2>
            <p class="mb-3" style="font-size: 1rem; color: #333;">Experience and Mindset in Building Success</p>
            <div style="width: 80px; height: 3px; background-color: #ff8c00; margin: 0 auto 20px;"></div>
            <p class="mx-auto" style="max-width: 1000px; font-size: 0.95rem; line-height: 1.6; color: #333;">To derive the expected results, it is vital to have a clear path and stay focused that will assist you in achieving your goals. Our vision is to leverage the full potential of the Internet to deliver measurable outcomes to our clients</p>
        </div>

        <!-- Four Stats Cards Row -->
        <div class="row g-4 justify-content-center mt-4">
            <!-- Card 1: Served Clients -->
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card h-100 text-center p-4" style="border: 2px solid #ff8c00; border-radius: 20px; background-color: #fffbf5;">
                    <div class="card-body">
                        <div class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="#ff8c00">
                                <circle cx="20" cy="18" r="8" fill="#ff8c00"/>
                                <circle cx="40" cy="18" r="8" fill="#ff8c00"/>
                                <path d="M12,32 Q20,28 28,32 L28,50 L12,50 Z" fill="#ff8c00"/>
                                <path d="M32,32 Q40,28 48,32 L48,50 L32,50 Z" fill="#ff8c00"/>
                            </svg>
                        </div>
                        <h3 class="fw-bold mb-1" style="font-size: 2rem; color: #1a1a1a;">40k+</h3>
                        <p class="mb-0" style="font-size: 1rem; color: #333;">Served Clients</p>
                    </div>
                </div>
            </div>

            <!-- Card 2: Years Experience -->
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card h-100 text-center p-4" style="border: 2px solid #ff8c00; border-radius: 20px; background-color: #fffbf5;">
                    <div class="card-body">
                        <div class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="#ff8c00">
                                <rect x="15" y="20" width="30" height="25" rx="2" fill="none" stroke="#ff8c00" stroke-width="3"/>
                                <rect x="20" y="15" width="5" height="8" fill="#ff8c00"/>
                                <rect x="35" y="15" width="5" height="8" fill="#ff8c00"/>
                                <path d="M15,28 L45,28" stroke="#ff8c00" stroke-width="2"/>
                            </svg>
                        </div>
                        <h3 class="fw-bold mb-1" style="font-size: 2rem; color: #1a1a1a;">8+</h3>
                        <p class="mb-1" style="font-size: 1rem; color: #333;">Years</p>
                        <p class="mb-0" style="font-size: 1rem; color: #333;">Experience</p>
                    </div>
                </div>
            </div>

            <!-- Card 3: Daily Order -->
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card h-100 text-center p-4" style="border: 2px solid #ff8c00; border-radius: 20px; background-color: #fffbf5;">
                    <div class="card-body">
                        <div class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="#ff8c00">
                                <path d="M20,25 Q30,20 40,25 L40,45 Q30,50 20,45 Z" fill="none" stroke="#ff8c00" stroke-width="3"/>
                                <circle cx="30" cy="15" r="8" fill="none" stroke="#ff8c00" stroke-width="3"/>
                                <path d="M25,35 L28,38 L35,30" fill="none" stroke="#ff8c00" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <h3 class="fw-bold mb-1" style="font-size: 2rem; color: #1a1a1a;">8L+</h3>
                        <p class="mb-0" style="font-size: 1rem; color: #333;">Daily Order</p>
                    </div>
                </div>
            </div>

            <!-- Card 4: Daily Revenue -->
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card h-100 text-center p-4" style="border: 2px solid #ff8c00; border-radius: 20px; background-color: #fffbf5;">
                    <div class="card-body">
                        <div class="mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="#ff8c00">
                                <rect x="15" y="25" width="30" height="20" rx="1" fill="none" stroke="#ff8c00" stroke-width="3"/>
                                <path d="M15,30 Q30,28 45,30" fill="none" stroke="#ff8c00" stroke-width="2"/>
                                <rect x="25" y="18" width="10" height="7" fill="#ff8c00"/>
                                <circle cx="30" cy="38" r="3" fill="#ff8c00"/>
                            </svg>
                        </div>
                        <h3 class="fw-bold mb-1" style="font-size: 2rem; color: #1a1a1a;">8Cr+</h3>
                        <p class="mb-0" style="font-size: 1rem; color: #333;">Daily Revenue</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(255, 140, 0, 0.3);
    }

    @media (max-width: 768px) {
        section h2 {
            font-size: 1.8rem !important;
        }
        
        section h3 {
            font-size: 1.6rem !important;
        }
    }
</style>

<!-- Section 17: Why Choose Our Digicommerce SEO Services -->
<section class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <!-- Section Header -->
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3" style="font-size: 2.2rem; color: #1a1a1a;">Why Choose Our Digicommerce SEO Services?</h2>
            <div style="width: 80px; height: 3px; background-color: #ff8c00; margin: 0 auto;"></div>
        </div>

        <!-- Card 1: Proven SEO Expertise -->
        <div class="mb-4">
            <div class="card p-4" style="border: 2px solid #ff8c00; border-radius: 20px; background-color: #fffbf5;">
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="none" stroke="#ff8c00" stroke-width="2" class="me-3">
                            <rect x="8" y="12" width="44" height="36" rx="2" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="30" cy="28" r="8" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M30,36 L30,42" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M20,42 L40,42" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="45" cy="15" r="8" fill="#ff8c00"/>
                            <path d="M42,15 L44,17 L48,13" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">Proven SEO Expertise and Track Record</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">Our team consists of seasoned SEO professionals with a proven track record of achieving excellent results across various industries. With years of exp...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>

        <!-- Card 2: Tailored SEO Strategies -->
        <div class="mb-4">
            <div class="card p-4" style="border: 2px solid #ff8c00; border-radius: 20px; background-color: #fffbf5;">
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="none" stroke="#ff8c00" stroke-width="2" class="me-3">
                            <rect x="8" y="12" width="44" height="36" rx="2" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="30" cy="28" r="8" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M30,36 L30,42" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M20,42 L40,42" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="45" cy="15" r="8" fill="#ff8c00"/>
                            <path d="M42,15 L44,17 L48,13" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">Tailored SEO Strategies for Unique Goals</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">At DigiCommerce, we understand that no two businesses are alike, which is why we don't rely on a one-size-fits-all approach. We take the time to ...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>


        <div class="mb-4">
            <div class="card p-4" style="border: 2px solid #ff8c00; border-radius: 20px; background-color: #fffbf5;">
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="none" stroke="#ff8c00" stroke-width="2" class="me-3">
                            <rect x="8" y="12" width="44" height="36" rx="2" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="30" cy="28" r="8" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M30,36 L30,42" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M20,42 L40,42" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="45" cy="15" r="8" fill="#ff8c00"/>
                            <path d="M42,15 L44,17 L48,13" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">TaComprehensive SEO Services Across All Channels</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">We offer a full spectrum of SEO services, from on-page SEO, including keyword optimization, content creation, and internal linking, to off-page SEO li...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <div class="card p-4" style="border: 2px solid #ff8c00; border-radius: 20px; background-color: #fffbf5;">
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="none" stroke="#ff8c00" stroke-width="2" class="me-3">
                            <rect x="8" y="12" width="44" height="36" rx="2" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="30" cy="28" r="8" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M30,36 L30,42" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M20,42 L40,42" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="45" cy="15" r="8" fill="#ff8c00"/>
                            <path d="M42,15 L44,17 L48,13" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">Focus on Measurable Results and KPIs</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">Our approach is deeply rooted in data-driven results. We set clear KPIs (Key Performance Indicators) to track the success of each SEO campaign, includ...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <div class="card p-4" style="border: 2px solid #ff8c00; border-radius: 20px; background-color: #fffbf5;">
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="none" stroke="#ff8c00" stroke-width="2" class="me-3">
                            <rect x="8" y="12" width="44" height="36" rx="2" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="30" cy="28" r="8" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M30,36 L30,42" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M20,42 L40,42" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="45" cy="15" r="8" fill="#ff8c00"/>
                            <path d="M42,15 L44,17 L48,13" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">Ethical SEO Practices (White-Hat SEO)</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">We believe in sustainable SEO, which is why we follow ethical, white-hat techniques that adhere to Google's guidelines. Our practices avoid any t...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <div class="card p-4" style="border: 2px solid #ff8c00; border-radius: 20px; background-color: #fffbf5;">
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="none" stroke="#ff8c00" stroke-width="2" class="me-3">
                            <rect x="8" y="12" width="44" height="36" rx="2" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="30" cy="28" r="8" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M30,36 L30,42" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M20,42 L40,42" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="45" cy="15" r="8" fill="#ff8c00"/>
                            <path d="M42,15 L44,17 L48,13" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">Content Optimization for Maximum Engagement</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">Content is central to SEO. We don’t just optimize for keywords; we focus on creating high-quality, relevant, and engaging content that resonates wit...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <div class="card p-4" style="border: 2px solid #ff8c00; border-radius: 20px; background-color: #fffbf5;">
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="none" stroke="#ff8c00" stroke-width="2" class="me-3">
                            <rect x="8" y="12" width="44" height="36" rx="2" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="30" cy="28" r="8" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M30,36 L30,42" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M20,42 L40,42" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="45" cy="15" r="8" fill="#ff8c00"/>
                            <path d="M42,15 L44,17 L48,13" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">Detailed Transparency and Reporting</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">Transparency is key to a successful partnership. We provide you with regular, detailed reports on your SEO progress. From monthly performance reports ...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <div class="card p-4" style="border: 2px solid #ff8c00; border-radius: 20px; background-color: #fffbf5;">
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="none" stroke="#ff8c00" stroke-width="2" class="me-3">
                            <rect x="8" y="12" width="44" height="36" rx="2" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="30" cy="28" r="8" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M30,36 L30,42" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M20,42 L40,42" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="45" cy="15" r="8" fill="#ff8c00"/>
                            <path d="M42,15 L44,17 L48,13" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">Continuous Monitoring and Adaptation</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">SEO is not a one-time task but an ongoing effort. We continuously monitor your website’s performance and make adjustments based on shifts in search ...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <div class="card p-4" style="border: 2px solid #ff8c00; border-radius: 20px; background-color: #fffbf5;">
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="none" stroke="#ff8c00" stroke-width="2" class="me-3">
                            <rect x="8" y="12" width="44" height="36" rx="2" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="30" cy="28" r="8" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M30,36 L30,42" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M20,42 L40,42" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="45" cy="15" r="8" fill="#ff8c00"/>
                            <path d="M42,15 L44,17 L48,13" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">Competitor Analysis and Strategy Optimization</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">One of the advantages of choosing our SEO services is our ability to conduct in-depth competitor analysis. We study your competitors' websites, t...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <div class="card p-4" style="border: 2px solid #ff8c00; border-radius: 20px; background-color: #fffbf5;">
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="none" stroke="#ff8c00" stroke-width="2" class="me-3">
                            <rect x="8" y="12" width="44" height="36" rx="2" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="30" cy="28" r="8" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M30,36 L30,42" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M20,42 L40,42" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="45" cy="15" r="8" fill="#ff8c00"/>
                            <path d="M42,15 L44,17 L48,13" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">Long-Term Results and Growth</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">Unlike paid advertising that generates temporary results, our SEO strategies are designed for long-term, sustainable growth. We aim to improve your we...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <div class="card p-4" style="border: 2px solid #ff8c00; border-radius: 20px; background-color: #fffbf5;">
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="none" stroke="#ff8c00" stroke-width="2" class="me-3">
                            <rect x="8" y="12" width="44" height="36" rx="2" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="30" cy="28" r="8" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M30,36 L30,42" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M20,42 L40,42" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="45" cy="15" r="8" fill="#ff8c00"/>
                            <path d="M42,15 L44,17 L48,13" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">Expert Knowledge of Google’s Algorithm and SEO Trends</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">Search engine algorithms are constantly evolving, and staying updated with the latest changes is essential for maintaining a high search ranking. Our ...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <div class="card p-4" style="border: 2px solid #ff8c00; border-radius: 20px; background-color: #fffbf5;">
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="none" stroke="#ff8c00" stroke-width="2" class="me-3">
                            <rect x="8" y="12" width="44" height="36" rx="2" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="30" cy="28" r="8" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M30,36 L30,42" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M20,42 L40,42" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="45" cy="15" r="8" fill="#ff8c00"/>
                            <path d="M42,15 L44,17 L48,13" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">Mobile and Voice Search Optimization</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">With the rise of mobile device usage and voice search, it’s crucial for your website to be optimized for these platforms. Our SEO services include m...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <div class="card p-4" style="border: 2px solid #ff8c00; border-radius: 20px; background-color: #fffbf5;">
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="none" stroke="#ff8c00" stroke-width="2" class="me-3">
                            <rect x="8" y="12" width="44" height="36" rx="2" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="30" cy="28" r="8" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M30,36 L30,42" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M20,42 L40,42" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="45" cy="15" r="8" fill="#ff8c00"/>
                            <path d="M42,15 L44,17 L48,13" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">Conversion Rate Optimization (CRO) Integration</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">While driving traffic to your website is essential, converting visitors into customers is where the real value lies. Our SEO strategies are integrated...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <div class="card p-4" style="border: 2px solid #ff8c00; border-radius: 20px; background-color: #fffbf5;">
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="none" stroke="#ff8c00" stroke-width="2" class="me-3">
                            <rect x="8" y="12" width="44" height="36" rx="2" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="30" cy="28" r="8" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M30,36 L30,42" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M20,42 L40,42" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="45" cy="15" r="8" fill="#ff8c00"/>
                            <path d="M42,15 L44,17 L48,13" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">Local SEO Expertise</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">If you’re a local business, ranking in local search results is crucial for attracting nearby customers. Our local SEO strategies ensure that your bu...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <div class="card p-4" style="border: 2px solid #ff8c00; border-radius: 20px; background-color: #fffbf5;">
                <div class="card-body">
                    <div class="d-flex align-items-start mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60" fill="none" stroke="#ff8c00" stroke-width="2" class="me-3">
                            <rect x="8" y="12" width="44" height="36" rx="2" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="30" cy="28" r="8" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M30,36 L30,42" stroke="#ff8c00" stroke-width="2"/>
                            <path d="M20,42 L40,42" stroke="#ff8c00" stroke-width="2"/>
                            <circle cx="45" cy="15" r="8" fill="#ff8c00"/>
                            <path d="M42,15 L44,17 L48,13" stroke="#fff" stroke-width="2" fill="none" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">Social Media Integration and Synergy</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">Social media and SEO go hand in hand. As part of our comprehensive SEO services, we also integrate social media strategies to boost your online presen...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>


    </div>
</section>

<style>
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(255, 140, 0, 0.3);
    }

    .btn:hover {
        background-color: #e67e00 !important;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        section h2 {
            font-size: 1.6rem !important;
        }
        
        section h3 {
            font-size: 1.3rem !important;
        }
    }
</style>


<!-- Section 18: Leave the comment -->
<section class="py-5" style="background-color: #fff;">
    <div class="container">
        <div class="card shadow-lg border-0 p-4" style="border-radius: 15px;">
            <div class="card-body">
                <h2 class="text-center fw-bold mb-4" style="color: #dc3545; font-size: 2rem;">Leave the comment as per your experience</h2>
                
                <form>
                    <!-- Full Name -->
                    <div class="mb-3">
                        <input type="text" class="form-control" placeholder="Full Name*" required style="border-radius: 8px; border: 1px solid #ddd; padding: 12px 15px; font-size: 1rem;">
                    </div>

                    <!-- Message -->
                    <div class="mb-3">
                        <textarea class="form-control" rows="5" placeholder="Enter Your Message*" required style="border-radius: 8px; border: 1px solid #ddd; resize: none; padding: 12px 15px; font-size: 1rem;"></textarea>
                    </div>

                    <!-- Submit Button -->
                    <div>
                        <button type="submit" class="btn px-4 py-2 fw-semibold" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 1rem;">
                            Submit Comment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
    .form-control:focus {
        border-color: #ff8c00;
        box-shadow: 0 0 0 0.2rem rgba(255, 140, 0, 0.25);
        outline: none;
    }

    .btn:hover {
        background-color: #e67e00 !important;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        section h2 {
            font-size: 1.5rem !important;
        }
    }
</style>


<section class="contact-section py-5">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="contact-heading" style="color: #ff8800; font-weight: 600; margin-bottom: 15px;">Contact Us
                </h2>
                <h3 style="color: #333; font-weight: 600; font-size: 28px;">Take Charge of Your Online Business Now</h3>
            </div>

            <div class="row">
                <!-- Left Column - Form -->
                <div class="col-md-6">
                    <div class="contact-form-wrapper p-4">
                        <h4 class="text-danger mb-4">Start Selling Now</h4>

                        <form>
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" placeholder="Full Name*">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email address</label>
                                <input type="email" class="form-control" placeholder="Email Id*">
                            </div>

                            <div class="row mb-3">
                                <div class="col-3">
                                    <input type="text" class="form-control" value="91" readonly>
                                </div>
                                <div class="col-9">
                                    <input type="tel" class="form-control" placeholder="Phone Number*">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Message</label>
                                <textarea class="form-control" rows="4" placeholder="Enter Your Message*"></textarea>
                            </div>

                            <div class="captcha-section mb-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="captcha-box p-2 bg-light border"
                                        style="font-size: 24px; font-weight: 600; letter-spacing: 3px; font-style: italic;">
                                        bAtN
                                    </div>
                                    <button type="button" class="btn btn-warning rounded-pill px-4">
                                        <i class="fas fa-sync-alt me-2"></i>Refresh
                                    </button>
                                </div>
                                <input type="text" class="form-control mt-2" placeholder="Enter Captcha">
                            </div>

                            <button type="submit" class="btn btn-warning rounded-pill px-4 py-2">Send Message</button>
                        </form>
                    </div>
                </div>

                <!-- Right Column - Contact Info -->
                <div class="col-md-6">
                    <div class="contact-info-wrapper p-4"
                        style="background: linear-gradient(135deg, #ff8800 0%, #ff9900 100%); border-radius: 10px; color: white;">
                        <h3 class="mb-4">Contact Us</h3>

                        <div class="contact-detail mb-4">
                            <div class="d-flex align-items-start gap-3">
                                <i class="fas fa-envelope" style="font-size: 20px; margin-top: 3px;"></i>
                                <div>
                                    <strong>Email :</strong> info@digicommerce.in
                                </div>
                            </div>
                        </div>

                        <div class="contact-detail mb-4">
                            <div class="d-flex align-items-start gap-3">
                                <i class="fas fa-phone-alt" style="font-size: 20px; margin-top: 3px;"></i>
                                <div>
                                    <strong>Helpline :</strong> +918851516327
                                </div>
                            </div>
                        </div>

                        <div class="contact-detail mb-4">
                            <div class="d-flex align-items-start gap-3">
                                <i class="fas fa-map-marker-alt" style="font-size: 20px; margin-top: 3px;"></i>
                                <div>
                                    <strong>Address :</strong><br>
                                    Block-A5, LGF, Sector 4, Near Sector 16 Metro Station<br>
                                    , Noida (201301)
                                </div>
                            </div>
                        </div>

                        <!-- Map -->
                        <div class="map-wrapper mt-4">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3502.3847315754917!2d77.31634431508097!3d28.61234698242843!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce5f5e6f5e6f5%3A0x5e6f5e6f5e6f5e6f!2sDigicommerce%20Solutions%20LLP!5e0!3m2!1sen!2sin!4v1234567890123!5m2!1sen!2sin"
                                width="100%" height="300" style="border:0; border-radius: 8px;" allowfullscreen=""
                                loading="lazy">
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Scroll to Top Button -->
        <button class="scroll-to-top"
            style="position: fixed; bottom: 100px; left: 20px; width: 50px; height: 50px; background: #000; color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 20px;">
            <i class="fas fa-arrow-up"></i>
        </button>
    </section>
    <!-- Bottom Action Buttons -->
    <div class="bottom-action-bar" style="position: fixed; bottom: 0; left: 0; right: 0; display: flex; z-index: 1000;">
        <a href="#" class="flex-fill text-center py-3 text-white text-decoration-none"
            style="background: #25D366; font-weight: 600;">WhatsApp</a>
        <a href="#" class="flex-fill text-center py-3 text-white text-decoration-none"
            style="background: #0088cc; font-weight: 600;">Call Now</a>
        <a href="#" class="flex-fill text-center py-3 text-white text-decoration-none"
            style="background: #ff8800; font-weight: 600;">Carriers</a>
    </div>

    <script>
      // Simple animation for cards when they come into view
      document.addEventListener('DOMContentLoaded', function () {
        const cards = document.querySelectorAll('.security-card');

        const observer = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting) {
              entry.target.style.opacity = '1';
              entry.target.style.transform = 'translateY(0)';
            }
          });
        }, { threshold: 0.1 });

        cards.forEach((card, index) => {
          card.style.opacity = '0';
          card.style.transform = 'translateY(20px)';
          card.style.transition = `opacity 0.5s ease ${index * 0.1}s, transform 0.5s ease ${index * 0.1}s`;
          observer.observe(card);
        });
      });
    </script>
  </body>

</html>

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

<!-- Mirrored from html.awaikenthemes.com/proshield/blog.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 22 Mar 2025 01:59:51 GMT -->

</html>