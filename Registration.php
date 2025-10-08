<!DOCTYPE html>
<html lang="zxx">

<head>
  <!-- Meta -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
  <meta name="description" content="">
  <meta name="keywords" content="">
  <meta name="author" content="Awaiken">
  <!-- Page Title -->
  <title>Proshield - Registration</title>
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
  <!-- AOS Animation CSS -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

</head>
<style>
  /* Registration Form Styles */
  .contact-form-box {
    background: #fff;
    border-radius: 10px;
    padding: 50px;
    /* box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); */
    margin-bottom: 30px;
  }

  .section-title {
    text-align: center;
    margin-bottom: 40px;
  }

  .section-title h2 {
    font-size: 36px;
    font-weight: 700;
    color: #222;
    margin-bottom: 15px;
  }

  .section-title h2 span {
    color: #e83e8c;
  }

  .section-title p {
    color: #666;
    font-size: 16px;
    max-width: 600px;
    margin: 0 auto;
  }

  .form-group {
    margin-bottom: 15px;
  }

  .form-control {
    height: 50px;
    border: 1px solid #eee;
    background: #f9f9f9;
    border-radius: 5px;
    padding: 10px 20px;
    width: 100%;
    transition: all 0.3s ease;
  }

  .form-control:focus {
    background: #fff;
    border-color: #e83e8c;
    box-shadow: 0 0 0 0.2rem rgba(232, 62, 140, 0.25);
  }

  textarea.form-control {
    height: auto;
    min-height: 120px;
  }

  .form-check {
    display: flex;
    align-items: center;
  }

  .form-check-input {
    margin-right: 10px;
    width: 18px;
    height: 18px;
    margin-top: 0;
  }

  .form-check-label {
    color: #666;
    font-size: 14px;
  }

  .form-check-label a {
    color: #e83e8c;
    font-weight: 500;
  }

  .form-check-label a:hover {
    text-decoration: underline;
  }

  .btn-default {
    display: inline-block;
    padding: 14px 35px;
    background: linear-gradient(45deg, #e83e8c, #6f42c1);
    border: none;
    color: #fff;
    border-radius: 50px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.3s ease;
    width: 100%;
    cursor: pointer;
  }

  .btn-default:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(232, 62, 140, 0.3);
    color: #fff;
  }

  .text-center {
    text-align: center;
  }

  .text-center a {
    color: #e83e8c;
    font-weight: 500;
  }

  .text-center a:hover {
    text-decoration: underline;
  }

  /* Responsive Styles */
  @media (max-width: 991px) {
    .contact-form-box {
      padding: 40px;
    }
  }

  @media (max-width: 767px) {
    .contact-form-box {
      padding: 30px 20px;
    }

    .section-title h2 {
      font-size: 28px;
    }

    .section-title p {
      font-size: 14px;
    }

    .btn-default {
      padding: 12px 25px;
      font-size: 14px;
    }
  }
</style>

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
            <h1 class="wow fadeInUp" data-cursor="-opaque">Registration</h1>
            <nav class="wow fadeInUp" data-wow-delay="0.2s">
              <!-- <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index-2.html">home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">register</li>
                            </ol> -->
            </nav>
          </div>
          <!-- Page Header Box End -->
        </div>
      </div>
    </div>
  </div>
  <!-- Page Header End -->

  <!-- Registration Form Start -->
  <div class="contact-form pt-120 pb-120">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 offset-lg-2">
          <div class="contact-form-box wow fadeInUp">
            <div class="section-title"><br><br><br><br>
              <h2>Register <span>Now</span></h2>
              <p>Create your account to access all our security services and features.</p>
            </div>
            <form id="register-form" method="post" action="#">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <input type="text" class="form-control" name="first_name" placeholder="First Name" required>
                  </div>
                  <br>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <input type="text" class="form-control" name="last_name" placeholder="Last Name" required>
                  </div><br>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <input type="email" class="form-control" name="email" placeholder="Email Address" required>
                  </div><br>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <input type="tel" class="form-control" name="phone" placeholder="Phone Number">
                  </div><br>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <input type="password" class="form-control" name="password" placeholder="Password" required>
                  </div><br>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <input type="password" class="form-control" name="confirm_password" placeholder="Confirm Password"
                      required>
                  </div><br>
                </div>
                <div class="col-md-12">
                  <div class="form-group">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="terms" required>
                      <label class="form-check-label" for="terms">
                        I agree to the <a href="terms.html">Terms and Conditions</a> and <a href="privacy.html">Privacy
                          Policy</a>
                      </label>
                    </div>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-group mb-0">
                    <button type="submit" class="btn-default" data-cursor-text="Register">Register Now</button>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-group text-center mt-3">
                    <p>Already have an account? <a href="login.html">Login here</a></p>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Registration Form End -->
  
  
  

  <!-- Why Choose Us Section Start -->
<section class="why-choose-us py-5" style="background: linear-gradient(90deg, #fce4ec, #f3e5f5);">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="fw-bold" style="color: #6f42c1;">Why Choose Proshield?</h2>
      <p class="text-muted">We provide a smooth, secure and smart registration experience for every user.</p>
    </div>
    <div class="row">
      <div class="col-md-4 text-center mb-4" data-aos="zoom-in" data-aos-delay="100">
        <div class="p-4 bg-white shadow rounded-4 h-100">
          <img src="images/registration/security-svgrepo-com.svg" alt="Security" class="mb-3" width="60">
          <h5 class="fw-bold">Secure Platform</h5>
          <p class="text-muted">Your personal data is encrypted and stored safely to ensure complete protection.</p>
        </div>
      </div>
      <div class="col-md-4 text-center mb-4" data-aos="zoom-in" data-aos-delay="200">
        <div class="p-4 bg-white shadow rounded-4 h-100">
          <img src="images/registration/support-svgrepo-com.svg" alt="Support" class="mb-3" width="60">
          <h5 class="fw-bold">24/7 Support</h5>
          <p class="text-muted">Our support team is available around the clock to assist you whenever needed.</p>
        </div>
      </div>
      <div class="col-md-4 text-center mb-4" data-aos="zoom-in" data-aos-delay="300">
        <div class="p-4 bg-white shadow rounded-4 h-100">
          <img src="images/registration/speed-svgrepo-com.svg" alt="Performance" class="mb-3" width="60">
          <h5 class="fw-bold">Fast & Reliable</h5>
          <p class="text-muted">Experience lightning-fast processing and real-time response during registration.</p>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Why Choose Us Section End -->


  <!-- How It Works Section Start -->
<section class="how-it-works py-5" style="background: white;">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="fw-bold" style="color: #e83e8c;">How It Works</h2>
      <p class="text-muted">Registering with Proshield is quick and simple. Follow these easy steps:</p>
    </div>
    <div class="row">
      <div class="col-md-3 text-center mb-4" data-aos="flip-left" data-aos-delay="100">
        <div class="p-4 rounded-4 shadow-sm" style="background: #fce4ec;">
          <h1 class="fw-bold text-white" style="background:#e83e8c; width:50px; height:50px; margin:0 auto; border-radius:50%; line-height:50px;">1</h1>
          <h6 class="mt-3 fw-bold">Create Account</h6>
          <p class="text-muted">Fill in your basic information and create a secure password.</p>
        </div>
      </div>
      <div class="col-md-3 text-center mb-4" data-aos="flip-left" data-aos-delay="200">
        <div class="p-4 rounded-4 shadow-sm" style="background: #f3e5f5;">
          <h1 class="fw-bold text-white" style="background:#6f42c1; width:50px; height:50px; margin:0 auto; border-radius:50%; line-height:50px;">2</h1>
          <h6 class="mt-3 fw-bold">Verify Email</h6>
          <p class="text-muted">Confirm your email address through a verification link.</p>
        </div>
      </div>
      <div class="col-md-3 text-center mb-4" data-aos="flip-left" data-aos-delay="300">
        <div class="p-4 rounded-4 shadow-sm" style="background: #fce4ec;">
          <h1 class="fw-bold text-white" style="background:#e83e8c; width:50px; height:50px; margin:0 auto; border-radius:50%; line-height:50px;">3</h1>
          <h6 class="mt-3 fw-bold">Complete Profile</h6>
          <p class="text-muted">Add additional information for personalized services.</p>
        </div>
      </div>
      <div class="col-md-3 text-center mb-4" data-aos="flip-left" data-aos-delay="400">
        <div class="p-4 rounded-4 shadow-sm" style="background: #f3e5f5;">
          <h1 class="fw-bold text-white" style="background:#6f42c1; width:50px; height:50px; margin:0 auto; border-radius:50%; line-height:50px;">4</h1>
          <h6 class="mt-3 fw-bold">Start Exploring</h6>
          <p class="text-muted">Enjoy all the premium  security benefits of Proshield.</p>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- How It Works Section End -->

<!-- Testimonials Section Start -->
<section class="testimonials py-5" style="background: linear-gradient(90deg, #f3e5f5, #fce4ec);">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="fw-bold" style="color: #6f42c1;">What Our Users Say</h2>
      <p class="text-muted">Thousands of users trust Proshield for their registration and data protection needs.</p>
    </div>
    <div class="row">
      <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
        <div class="p-4 bg-white shadow rounded-4 h-100">
          <p class="text-muted">“Proshield made my registration experience smooth and quick. The design is beautiful and the process is secure.”</p>
          <h6 class="mt-3 fw-bold" style="color: #e83e8c;">– Ananya Sharma</h6>
          <small class="text-muted">Freelancer</small>
        </div>
      </div>
      <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
        <div class="p-4 bg-white shadow rounded-4 h-100">
          <p class="text-muted">“I loved how easy it was to register and verify my account. The support team is super helpful.”</p>
          <h6 class="mt-3 fw-bold" style="color: #6f42c1;">– Rohan Mehta</h6>
          <small class="text-muted">Digital Marketer</small>
        </div>
      </div>
      <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
        <div class="p-4 bg-white shadow rounded-4 h-100">
          <p class="text-muted">“Proshield has set a new standard for online registration security. Highly recommended!”</p>
          <h6 class="mt-3 fw-bold" style="color: #e83e8c;">– Priya Verma</h6>
          <small class="text-muted">Software Engineer</small>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Testimonials Section End -->
 <style>
  /* ===== Hover Animations for Sections ===== */

/* Common card hover animation */
.why-choose-us .p-4,
.how-it-works .p-4,
.testimonials .p-4 {
  transition: all 0.4s ease;
}

.why-choose-us .p-4:hover,
.how-it-works .p-4:hover,
.testimonials .p-4:hover {
  transform: translateY(-10px) ;
  box-shadow: 0 10px 25px rgba(232, 62, 140, 0.25);
}

/* Icon hover animation */
.why-choose-us img:hover {
  transform: rotate(10deg) scale(1.1);
  transition: all 0.3s ease-in-out;
}

/* Number circle hover effect in "How It Works" */
.how-it-works h1:hover {
  transform: scale(1.2);
  box-shadow: 0 0 15px rgba(111, 66, 193, 0.4);
  transition: all 0.3s ease;
}

/* Testimonial tilt hover effect */
.testimonials .p-4:hover {
  transform: translateY(-10px) rotate(-3deg);
  box-shadow: 0 10px 25px rgba(111, 66, 193, 0.25);
}

/* Heading hover color flash */
.section-title h2:hover,
.why-choose-us h2:hover,
.how-it-works h2:hover,
.testimonials h2:hover {
  color: #e83e8c;
  transition: color 0.3s ease;
}

/* Smooth hover transition for all cards */
.why-choose-us .p-4,
.how-it-works .p-4,
.testimonials .p-4 {
  cursor: pointer;
  border-radius: 15px;
  background: #fff;
}

 </style>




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
  <!-- AOS Animation JS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 1000,
    offset: 100,
    once: true,
  });
</script>

</body>

</html>