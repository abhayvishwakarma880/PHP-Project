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
      <div class="col-lg-7">
        <h1 class="fw-bold mb-3">
          Transform Your <span class="text-primary">Account Management</span> Strategy
        </h1>
        <p class="lead mb-3">
          Unlock your full business potential with our comprehensive account management services. From strategic client portfolio optimization to revenue growth planning, we handle all aspects of client relationship management, allowing you to focus on core business growth. Our expert team ensures your accounts are strategically managed, your client engagement is maximized, and your business strategies align with current market trends.
        </p>
        <p class="text-muted">
          Partner with us to elevate your client relationships and achieve sustainable growth.
        </p>
      </div>

      <!-- Right Form Section -->
      <div class="col-lg-5">
        <div class="card shadow-sm border-0 p-4">
          <h4 class="text-center text-danger mb-3">Get Started Today</h4>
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
                    <option value='1'>1</option>
                    <option value='44'>44</option>
                    <option value='91'>91</option>
                  </select>
                </div>
                <div class="col-8 col-md-9">
                  <input type="tel" placeholder="Phone Number*" name="Phone" class="form-control" minlength="10" maxlength="10" pattern="\d{10}" required>
                </div>
              </div>
            </div>

            <div class="mb-2">
              <p class="text-success small mb-1 text-center"><span id="remain">80</span> characters remaining</p>
              <textarea rows="3" class="form-control" name="Message" placeholder="Your Business Needs*" oninput="validateInput(event)" maxlength="80" required></textarea>
            </div>

            <div class="text-center">
              <button type="submit" class="btn btn-primary mt-3 w-100">Request Consultation</button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>


<div class="container-fluid bg-light py-5 mb-4 mt-4">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10 text-center">
        <h2 class="fw-bold lh-sm mb-3">
          Comprehensive Account Management Services for Business Growth
        </h2>
        <hr class="mx-auto mb-4" style="width:80px; height:4px; background-color:#0d6efd; border:0; border-radius:2px;">
        <p class="text-muted">
          Our Account Management Services are designed to help you optimize and grow your client relationships. We offer end-to-end solutions including client portfolio analysis, relationship strategy development, revenue growth planning, and CRM optimization. Our expert team ensures your accounts are strategically managed for maximum profitability and long-term success. We also provide performance tracking, client satisfaction analysis, and strategic consulting to enhance your account management effectiveness.
        </p>
      </div>
    </div>
  </div>
</div>


<section class="faq-section" id="faq">
    <div class="container">
        <h1>Account Management Services</h1>
        <p class="subtitle">Welcome to our professional account management services, where we transform how you manage client relationships. As industry leaders in client portfolio optimization, we pride ourselves on delivering strategic solutions that drive business growth and client satisfaction.</p>
        
        <div class="faq-container">
            <div class="row g-2 align-items-center justify-content-center">
                <div class="faq-item col-12 col-lg-5 m-3">
                    <h4 class="faq-question">Client Portfolio Management</h4>
                    <div class="faq-answer">
                        <p>Our comprehensive portfolio management services analyze your entire client base to identify growth opportunities, risk factors, and strategic priorities for each client segment.</p>
                    </div>
                </div>
                <div class="faq-item col-12 col-lg-5 m-3">
                    <h4 class="faq-question">Revenue Growth Strategies</h4>
                    <div class="faq-answer">
                        <p>Data-driven approaches to uncover upsell and cross-sell opportunities within your existing accounts, maximizing lifetime client value.</p>
                    </div>
                </div>
                <div class="faq-item col-12 col-lg-5 m-3">
                    <h4 class="faq-question">CRM Implementation & Optimization</h4>
                    <div class="faq-answer">
                        <p>We design and implement customized CRM solutions tailored to your business processes, ensuring seamless adoption and maximum utilization.</p>
                    </div>
                </div>
                <div class="faq-item col-12 col-lg-5 m-3">
                    <h4 class="faq-question">Client Retention Programs</h4>
                    <div class="faq-answer">
                        <p>Proactive strategies to improve client satisfaction, reduce churn, and strengthen long-term relationships through structured engagement frameworks.</p>
                    </div>
                </div>
                <div class="faq-item col-12 col-lg-5 m-3">
                    <h4 class="faq-question">Account Health Monitoring</h4>
                    <div class="faq-answer">
                        <p>Continuous tracking of key account metrics with early warning systems to identify and address potential issues before they impact relationships.</p>
                    </div>
                </div>
                <div class="faq-item col-12 col-lg-5 m-3">
                    <h4 class="faq-question">Strategic Account Planning</h4>
                    <div class="faq-answer">
                        <p>Structured planning processes to align your resources with client needs and business objectives for mutual success.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <div class="row justify-content-center align-items-center">
        <h2 class="section2-head text-center mt-5 mb-2 p-0 lh-sm">Grow Your Business with Professional Account Management</h2>
        <hr class="divider mb-4">
        <p class="text-center para">Our account management services provide the strategic framework and tactical execution needed to optimize your client relationships and drive sustainable business growth.</p>
        
        <div class="benefits-list">
            <div class="benefit-item">
                <h4>1. Strategic Client Segmentation</h4>
                <p>We analyze your client base to develop targeted management strategies for different client tiers, ensuring optimal resource allocation and maximum ROI from your account management efforts.</p>
            </div>
            <div class="benefit-item">
                <h4>2. Relationship Development Frameworks</h4>
                <p>Structured approaches to building deeper, more valuable client relationships through multi-level engagement strategies and value-added interactions.</p>
            </div>
            <div class="benefit-item">
                <h4>3. Revenue Growth Planning</h4>
                <p>Comprehensive analysis of your existing accounts to identify and capitalize on expansion opportunities through strategic account planning and execution.</p>
            </div>
            <div class="benefit-item">
                <h4>4. Risk Mitigation Strategies</h4>
                <p>Proactive identification and management of account risks through early warning systems and contingency planning to protect your revenue streams.</p>
            </div>
            <div class="benefit-item">
                <h4>5. Performance Analytics</h4>
                <p>Advanced reporting and analytics to measure account health, relationship strength, and growth potential, providing actionable insights for continuous improvement.</p>
            </div>
            <div class="benefit-item">
                <h4>6. Technology Integration</h4>
                <p>Seamless implementation of CRM and other tools to enhance account visibility, streamline processes, and improve team collaboration in managing client relationships.</p>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5 how-we-work">
    <div class="row">
        <h2 class="section2-head text-center mt-5 p-0">Our Account Management Approach</h2>
        <p class="text-center para">A structured methodology that delivers measurable results</p>
        <hr class="divider mb-5">
        
        <div class="row text-center">
            <div class="col-md-4">
                <div class="we-work-div">
                    <i class="fas fa-chart-line feature-icon"></i>
                    <h4>Analysis & Assessment</h4>
                    <p>We begin with a comprehensive analysis of your current account management practices, client portfolio, and business objectives.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="we-work-div">
                    <i class="fas fa-chess feature-icon"></i>
                    <h4>Strategy Development</h4>
                    <p>Customized account management strategies tailored to your specific business needs and client characteristics.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="we-work-div">
                    <i class="fas fa-rocket feature-icon"></i>
                    <h4>Implementation</h4>
                    <p>Execution of strategies with ongoing support and adjustment to ensure optimal results and continuous improvement.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid bg-light py-5">
  <div class="container">
    <h2 class="text-center fw-bold mb-2">Our Track Record</h2>
    <p class="text-center text-muted mb-4">Proven results across industries</p>
    <hr class="mx-auto mb-5" style="width:80px; height:4px; background-color:#0d6efd; border:0; border-radius:2px;">

    <div class="row g-4 justify-content-center">
      <div class="col-6 col-md-3">
        <div class="card text-center shadow-sm border-0 h-100">
          <div class="card-body">
            <i class="fas fa-users text-primary fs-1 mb-3"></i>
            <h3 class="fw-bold mb-1">95%</h3>
            <p class="text-muted mb-0">Client Retention Rate</p>
          </div>
        </div>
      </div>

      <div class="col-6 col-md-3">
        <div class="card text-center shadow-sm border-0 h-100">
          <div class="card-body">
            <i class="fas fa-dollar-sign text-primary fs-1 mb-3"></i>
            <h3 class="fw-bold mb-1">3.5x</h3>
            <p class="text-muted mb-0">Average Revenue Growth</p>
          </div>
        </div>
      </div>

      <div class="col-6 col-md-3">
        <div class="card text-center shadow-sm border-0 h-100">
          <div class="card-body">
            <i class="fas fa-heart text-primary fs-1 mb-3"></i>
            <h3 class="fw-bold mb-1">40%</h3>
            <p class="text-muted mb-0">CSAT Improvement</p>
          </div>
        </div>
      </div>

      <div class="col-6 col-md-3">
        <div class="card text-center shadow-sm border-0 h-100">
          <div class="card-body">
            <i class="fas fa-clock text-primary fs-1 mb-3"></i>
            <h3 class="fw-bold mb-1">50%</h3>
            <p class="text-muted mb-0">Time Savings</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<div class="container">
    <h2 class="section2-head text-center mt-5 mb-2 p-0 lh-sm">Why Choose Our Account Management Services?</h2>
    <hr class="divider mb-5">
    <div class="row">
        <div class="col-md-6">
            <ul class="benefits-list">
                <li><strong>Industry Expertise:</strong> 15+ years specializing in account management across multiple sectors</li>
                <li><strong>Customized Solutions:</strong> Tailored approaches that align with your business model</li>
                <li><strong>Technology Integration:</strong> Seamless implementation with your existing systems</li>
            </ul>
        </div>
        <div class="col-md-6">
            <ul class="benefits-list">
                <li><strong>Proven Methodologies:</strong> Frameworks that deliver measurable results</li>
                <li><strong>Dedicated Support:</strong> Ongoing consultation and strategic guidance</li>
                <li><strong>Transparent Reporting:</strong> Clear metrics to track progress and ROI</li>
            </ul>
        </div>
    </div>
</div>

<style>
    .benefits-list {
        list-style-type: none;
        padding-left: 0;
    }
    .benefit-item {
        margin-bottom: 30px;
        padding: 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .feature-icon {
        font-size: 2.5rem;
        color: #0066cc;
        margin-bottom: 15px;
    }
</style>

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
<div class="container my-5 py-4">
  <h4 class="text-center fw-bold mb-2" style="color: #FF8500;">Contact Us</h4>
  <h4 class="text-center fw-semibold mb-4">Take Charge of Your Online Business Now</h4>
  
  <div class="row justify-content-center">
    <div class="col-lg-11">
      <div class="row g-4 align-items-start">
        
        <!-- Form Section -->
        <div class="col-md-7">
          <div class="card shadow-sm border-0 p-4">
            <h6 class="text-center text-danger mb-3">Start Selling Now</h6>
            <form action="../registration_mr.php" method="POST">
              <input type='hidden' name="marketplace" value='Amazon.in'>
              <input type='hidden' name="purl" value='/amazon-seller-account-management-services/'>
              
              <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" class="form-control" name="Name" placeholder="Full Name*" required>
              </div>
              
              <div class="mb-3">
                <label class="form-label">Email address</label>
                <input type="email" class="form-control" name="Email" placeholder="Email Id*" required>
              </div>
              
              <div class="mb-3">
                <div class="row g-2">
                  <div class="col-4 col-md-3">
                    <select name="phone_number_code" class="form-select" required>
                      <option value="91">91</option>
                      <option value="1">1</option>
                      <option value="44">44</option>
                      <!-- Add other country codes as needed -->
                    </select>
                  </div>
                  <div class="col-8 col-md-9">
                    <input type="tel" placeholder="Phone Number*" name="Phone"
                      class="form-control" minlength="10" maxlength="10" pattern="\d{10}" required>
                  </div>
                </div>
              </div>
              
              <div class="mb-3">
                <label class="form-label">Message</label>
                <textarea rows="3" class="form-control" name="Message" maxlength="150" placeholder="Enter Your Message*" required></textarea>
              </div>
              
              <div class="mb-3">
                <div class="row g-2 align-items-center">
                  <div class="col-md-6 text-center">
                    <img src="https://www.digicommerce.in/captcha-generator/img_gen.php" alt="verification_form" width="158" height="60" class="img-fluid rounded">
                    <button type="button" class="btn btn-outline-primary btn-sm mt-2">Refresh</button>
                  </div>
                  <div class="col-md-6">
                    <input type="text" placeholder="Enter Captcha" name="user_input" class="form-control" required>
                  </div>
                </div>
              </div>
              
              <div class="text-center">
                <button type="submit" class="btn btn-secondary mt-3 px-4">Send Message</button>
              </div>
            </form>
          </div>
        </div>
        
        <!-- Contact Info + Map Section -->
        <div class="col-md-5">
          <div class="card shadow-sm border-0 p-4">
            <h4 class="fw-semibold mb-3 text-center">Contact Us</h4>
            
            <div class="mb-3 d-flex align-items-start">
              <i class="bi bi-envelope fs-4 text-primary me-2"></i>
              <div>
                <strong>Email:</strong> <a href="mailto:info@digicommerce.in" class="text-decoration-none">info@digicommerce.in</a>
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

    <!-- Mirrored from html.awaikenthemes.com/proshield/blog-single.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 22 Mar 2025 01:59:53 GMT -->

</html>