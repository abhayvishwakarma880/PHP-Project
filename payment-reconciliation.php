<!DOCTYPE html>
<html lang="zxx">

<!-- Mirrored from html.awaikenthemes.com/proshield/testimonials.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 22 Mar 2025 01:59:59 GMT -->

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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&amp;display=swap" rel="stylesheet">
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
                        <h1 class="wow fadeInUp" data-cursor="-opaque">Payment Reconciliation</h1>
                        <nav class="wow fadeInUp" data-wow-delay="0.2s">
                            <!-- <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index-2.html">home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">testimonials</li>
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
      
      <!-- Left: Text -->
      <div class="col-lg-7 mb-4 mb-lg-0">
        <h1 class="fw-bold text-primary mb-3">Simplify Global Payments with Payoneer</h1>
        <p class="lead text-muted">Receive international payments easily from marketplaces, clients, and companies across the globe. With Payoneer’s local receiving accounts, manage funds in multiple currencies and withdraw directly to your local bank — securely and efficiently.</p>
        <p class="fw-semibold text-success">Expand your business globally with hassle-free cross-border payments.</p>
      </div>
      
      <!-- Right: Form -->
      <div class="col-lg-5">
        <div class="card shadow border-0 rounded-4">
          <div class="card-body p-4">
            <h4 class="text-center text-danger mb-3">Start Receiving Payments</h4>
            
            <form action="../registration_mr.php" method="POST" enctype="multipart/form-data">
              <input type="hidden" name="marketplace" value="Tool">
              <input type="hidden" name="purl" value="/payoneer-global-payment-service/">

              <div class="mb-3">
                <input type="text" class="form-control" name="Name" placeholder="Full Name*" required>
              </div>
              <div class="mb-3">
                <input type="email" class="form-control" name="Email" placeholder="Email Id*" required>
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
                    <!-- Add more if needed -->
                  </select>
                </div>
                <div class="col-8 col-lg-9">
                  <input type="tel" name="Phone" class="form-control" placeholder="Phone Number*" minlength="10" maxlength="10" pattern="\d{10}" required>
                </div>
              </div>

              <div class="mb-3">
                <textarea rows="3" class="form-control" name="Message" placeholder="Your Payment Needs (optional)" maxlength="80"></textarea>
                <small class="form-text text-end text-muted"><span id="remain">80</span> characters remaining</small>
              </div>

              <div class="mb-3 row align-items-center gx-2">
                <div class="col-6 text-center">
                  <img src="https://www.digicommerce.in/captcha-generator/img_gen.php" alt="Captcha" class="img-fluid rounded">
                  <button type="button" onclick="Captcha.refreshCaptcha()" class="btn btn-sm btn-outline-primary mt-2">
                    <i class="fa fa-refresh"></i> Refresh
                  </button>
                </div>
                <div class="col-6">
                  <input type="text" name="user_input" placeholder="Enter Captcha" class="form-control" required>
                </div>
              </div>

              <div class="d-grid">
                <button type="submit" class="btn btn-primary fw-semibold rounded-pill">Get Started</button>
              </div>
            </form>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Service Overview Section -->
<div class="container py-5">
  <div class="text-center mb-4">
    <h2 class="fw-bold text-primary">Fast & Secure Global Payment Receiving with Payoneer</h2>
    <hr class="mx-auto" style="width: 60px; border-top: 3px solid #FF8500;">
  </div>
  <p class="lead text-center text-muted mb-4">Receive payments like a local in the US, UK, EU, Japan, and more. Payoneer lets you access funds quickly, manage multiple currencies, and withdraw to your local bank effortlessly — all while enjoying competitive exchange rates and 24/7 support.</p>
  
  <div class="row g-4 justify-content-center">
    <div class="col-md-6 col-lg-4">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title fw-semibold">Multi-Currency Accounts</h5>
          <p class="card-text text-muted">Get local receiving accounts in USD, EUR, GBP, and more — making it simple to accept payments globally as if you had local bank accounts.</p>
        </div>
      </div>
    </div>
    <div class="col-md-6 col-lg-4">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title fw-semibold">Faster Withdrawals</h5>
          <p class="card-text text-muted">Withdraw your earnings quickly to your local bank account and keep your cash flow healthy for business growth.</p>
        </div>
      </div>
    </div>
    <div class="col-md-6 col-lg-4">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title fw-semibold">Secure & Compliant</h5>
          <p class="card-text text-muted">Enjoy secure transactions backed by advanced compliance and fraud prevention systems — your payments stay safe and protected.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- How We Work Section -->
<div class="container mb-5">
  <div class="text-center mb-4">
    <h2 class="fw-bold text-primary">How We Help You Receive Payments</h2>
    <p class="text-muted">From sign-up to withdrawal — a seamless process designed to grow your business internationally.</p>
    <hr class="mx-auto" style="width: 60px; border-top: 3px solid #FF8500;">
  </div>
  
  <div class="row text-center g-4">
    <div class="col-md-4">
      <div class="p-3">
        <img src="https://www.digicommerce.in/ecommerce-management/image/growth.webp" height="80" class="mb-3" alt="Grow with Payoneer">
        <h5 class="fw-semibold">Easy Onboarding</h5>
        <p class="text-muted">Sign up quickly and start receiving international payments without setting up complex foreign bank accounts.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="p-3">
        <img src="https://www.digicommerce.in/ecommerce-management/image/ask-the-expert-150x150.png.webp" height="80" class="mb-3" alt="Expert Payment Support">
        <h5 class="fw-semibold">Expert Support</h5>
        <p class="text-muted">Our team guides you through setup, compliance, and platform integrations to ensure smooth payment operations.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="p-3">
        <img src="https://www.digicommerce.in/ecommerce-management/image/problem-solving-150x150.png.webp" height="80" class="mb-3" alt="Tailored Payment Solutions">
        <h5 class="fw-semibold">Tailored Solutions</h5>
        <p class="text-muted">Get custom strategies to manage multiple marketplaces, clients, and currencies — all in one Payoneer account.</p>
      </div>
    </div>
  </div>
</div>

<!-- Numbers / Stats Section -->
<div class="container-fluid cont-two py-5 bg-light">
  <div class="text-center mb-4">
    <h2 class="fw-bold text-primary mb-2" style="line-height:1.2;">Trusted Payment Partner by the Numbers</h2>
    <p class="text-muted mb-2" style="line-height:1.4;">Years of experience and expertise powering global payment success</p>
    <hr class="divider mx-auto mb-3" style="width: 60px; border-top: 3px solid #FF8500;">
    <p class="para text-muted">Helping thousands of businesses and freelancers receive international payments quickly, securely, and reliably — making cross-border transactions seamless worldwide.</p>
  </div>
  
  <div class="row text-center justify-content-center g-4 mt-4">
    <div class="col-md-3">
      <div class="talk-div p-3 shadow-sm bg-white rounded-4">
        <i class="bi bi-people-fill talk-icon fs-2 text-primary mb-2"></i>
        <h4 class="fw-semibold mb-1">40k+</h4>
        <p class="small text-muted mb-0">Active Global Clients</p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="talk-div p-3 shadow-sm bg-white rounded-4">
        <i class="bi bi-briefcase-fill talk-icon fs-2 text-primary mb-2"></i>
        <h4 class="fw-semibold mb-1">8+ Years</h4>
        <p class="small text-muted mb-0">Payment Expertise</p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="talk-div p-3 shadow-sm bg-white rounded-4">
        <i class="bi bi-credit-card-fill talk-icon fs-2 text-primary mb-2"></i>
        <h4 class="fw-semibold mb-1">8L+</h4>
        <p class="small text-muted mb-0">Transactions Daily</p>
      </div>
    </div>
    <div class="col-md-3">
      <div class="talk-div p-3 shadow-sm bg-white rounded-4">
        <i class="bi bi-currency-dollar talk-icon fs-2 text-primary mb-2"></i>
        <h4 class="fw-semibold mb-1">8Cr+</h4>
        <p class="small text-muted mb-0">Daily Payment Volume</p>
      </div>
    </div>
  </div>
</div>

<div class="m-4"></div>

<!-- Comment Form Section -->
<div class="container">
  <div class="form-section-banner_selling shadow rounded-4 bg-white p-4">
    <h2 class="text-center text-danger mb-3">Share Your Payoneer Experience</h2>
    <form id="commentForm" action="../registration_cm.php" method="POST">
      <div class="mb-3">
        <input type="text" class="form-control" name="Name" placeholder="Full Name*" required>
      </div>
      <div class="mb-3">
        <textarea rows="3" class="form-control" name="Message" maxlength="150" required placeholder="Enter Your Feedback*"></textarea>
      </div>
      <input type='hidden' name="purl" value='/payoneer-global-payment-service/'>
      <input type='hidden' name="marketplace" value='Tool'>
      <div class="d-grid">
        <button type="submit" class="btn btn-primary rounded-pill">Submit Comment</button>
      </div>
    </form>
  </div>
</div>

<!-- Comments Display -->
<div class="container mt-4" id="commentsSection">
  <!-- Comments will be dynamically loaded here -->
</div>
<div class="m-4"></div>


    <script>
        document.getElementById('commentForm').addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent the default form submission

            const formData = new FormData(this);

            // Send the form data via AJAX
            fetch('../registration_cm.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        alert('Comment submitted successfully!');
                        loadComments(); // Reload comments after successful submission
                    } else {
                        alert('Error submitting comment: ' + data.message);
                    }
                })
                .catch(error => console.error('Error:', error));
        });

        // Function to load comments
        function loadComments() {
            const purl = document.querySelector('input[name="purl"]').value;

            fetch('../registration_cm.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        purl: purl
                    })
                })
                .then(response => response.json())
                .then(comments => {
                    const commentsSection = document.getElementById('commentsSection');
                    commentsSection.innerHTML = ''; // Clear previous comments

                    comments.forEach(comment => {
                        const commentDiv = document.createElement('div');
                        commentDiv.className = 'comment';
                        commentDiv.innerHTML = `
                <strong>${comment.name}</strong>:
                <p>${comment.message}</p>
                <small>${new Date(comment.created_at).toLocaleString()}</small>
            `;
                        commentsSection.appendChild(commentDiv);
                    });
                })
                .catch(error => console.error('Error loading comments:', error));
        }

        // Load comments on page load
        window.onload = function() {
            loadComments();
        };
    </script>
<div class="container mt-5 pt-4">
  <h4 class="section2-head text-center mb-2 text-primary fw-bold">Contact Us</h4>
  <h5 class="section2-head text-center mb-4 text-muted">Take Charge of Your Online Business Now</h5>
  <hr class="mx-auto mb-4" style="width: 60px; border-top: 3px solid #FF8500;">
  
  <div class="row justify-content-center">
    <div class="col-md-10">
      <div class="bg-white shadow rounded-4 p-4">
        <div class="row g-4">
          <!-- Form Section -->
          <div class="col-md-7">
            <h5 class="text-center text-danger mb-3">Start Selling Now</h5>
            <form action="../registration_mr.php" method="POST">
              <input type="hidden" name="marketplace" value="Tool">
              <input type="hidden" name="purl" value="/payoneer-global-payment-service/">
              
              <div class="mb-3">
                <label class="form-label fw-semibold">Full Name</label>
                <input type="text" class="form-control" name="Name" placeholder="Enter your full name*" required>
              </div>
              
              <div class="mb-3">
                <label class="form-label fw-semibold">Email Address</label>
                <input type="email" class="form-control" name="Email" placeholder="Enter your email*" required>
              </div>
              
              <div class="mb-3">
                <label class="form-label fw-semibold">Phone Number</label>
                <div class="row g-2">
                  <div class="col-3">
                    <select name="phone_number_code" class="form-select">
                      <option value="91">+91</option>
                      <option value="1">+1</option>
                      <option value="44">+44</option>
                      <option value="61">+61</option>
                      <option value="49">+49</option>
                      <!-- Add others as needed -->
                    </select>
                  </div>
                  <div class="col-9">
                    <input type="tel" name="Phone" class="form-control" placeholder="10-digit phone*" minlength="10" maxlength="10" pattern="\d{10}" required>
                  </div>
                </div>
              </div>
              
              <div class="mb-3">
                <label class="form-label fw-semibold">Message</label>
                <textarea name="Message" rows="3" maxlength="150" class="form-control" placeholder="Enter your message*" required></textarea>
              </div>
              
              <!-- Captcha -->
              <div class="mb-3">
                <label class="form-label fw-semibold">Captcha</label>
                <div class="row g-2">
                  <div class="col-6">
                    <div class="captcha-container">
                      <img src="https://www.digicommerce.in/captcha-generator/img_gen.php" alt="captcha" width="100%" class="rounded">
                    </div>
                    <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="Captcha.refreshCaptcha()">Refresh</button>
                  </div>
                  <div class="col-6">
                    <input type="text" name="user_input" class="form-control" placeholder="Enter captcha" required>
                  </div>
                </div>
              </div>
              
              <div class="d-grid mt-3">
                <button type="submit" class="btn btn-primary rounded-pill fw-semibold">Send Message</button>
              </div>
            </form>
          </div>
          
          <!-- Contact Info Section -->
          <div class="col-md-5">
            <h5 class="text-center mb-3 text-secondary fw-bold">Get in Touch</h5>
            <div class="d-flex align-items-center mb-3">
              <i class="bi bi-envelope text-primary fs-4 me-3"></i>
              <a href="mailto:info@digicommerce.in" class="text-decoration-none text-dark">info@digicommerce.in</a>
            </div>
            <div class="d-flex align-items-center mb-3">
              <i class="bi bi-telephone text-primary fs-4 me-3"></i>
              <a href="tel:+918851516327" class="text-decoration-none text-dark">+91 8851516327</a>
            </div>
            <div class="d-flex align-items-start">
              <i class="bi bi-geo-alt text-primary fs-4 me-3"></i>
              <span class="text-dark">Block-A5, LGF, Sector 4, Near Sector 16 Metro Station, Noida (201301)</span>
            </div>
            
            <!-- Map -->
            <div class="map-container mt-3">
              <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3503.626226217258!2d77.32033127549893!3d28.58098457569292!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce3df117f72e1%3A0xc7fdb60fd98955dd!2sDigicommerce%20Solutions%20LLP!5e0!3m2!1sen!2sin!4v1713894231838!5m2!1sen!2sin"
                width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                class="rounded shadow-sm">
              </iframe>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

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

<!-- Mirrored from html.awaikenthemes.com/proshield/testimonials.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 22 Mar 2025 02:00:00 GMT -->

</html>