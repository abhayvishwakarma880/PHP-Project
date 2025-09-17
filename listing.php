<!DOCTYPE html>
<html lang="zxx">

<!-- Mirrored from html.awaikenthemes.com/proshield/project-single.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 22 Mar 2025 01:59:54 GMT -->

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
                        <h1 class="wow fadeInUp" data-cursor="-opaque">A+ Listing/EBC/RPD</h1>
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
<div class="container-fluid px-0 px-lg-5 my-5">
  <div class="row justify-content-center align-items-center">
    <!-- Banner Text Section -->
    <div class="col-lg-7 mt-3">
      <div class="p-3">
        <h1 class="fw-bold text-primary mb-3">Enhance Your Product Listings with A+ Content (EBC/RPD)</h1>
        <p class="lead text-secondary">
          Our A+ Content (Enhanced Brand Content) and Rich Product Descriptions (RPD) services help brands create visually appealing, informative product listings that drive conversions. We design compelling multimedia content, detailed feature comparisons, and brand storytelling to showcase your products in the best light.
        </p>
        <p class="fw-semibold text-success">Boost Your Sales with Premium Listing Content</p>
      </div>
    </div>

    <!-- Form Section -->
    <div class="col-lg-5 mt-5">
      <div class="card shadow-lg border-0">
        <div class="card-body p-4">
          <h4 class="text-center text-danger mb-3">Get Started Now</h4>
          <form action="../registration_mr.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="marketplace" value="Website">
            <input type="hidden" name="purl" value="/aplus-listing-ebc-rpd-services/">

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
                  <!-- add more as needed -->
                </select>
              </div>
              <div class="col-8 col-lg-9">
                <input type="tel" name="Phone" class="form-control" placeholder="Phone Number*" pattern="\d{10}" minlength="10" maxlength="10" required>
              </div>
            </div>

            <div class="mb-3">
              <textarea class="form-control" name="Message" placeholder="Enter Your Message*" rows="3" maxlength="80" required></textarea>
              <div class="form-text text-end"><span id="remain">80</span> characters remaining</div>
            </div>

            <!-- CAPTCHA -->
            <div class="mb-3 row align-items-center gx-2">
              <div class="col-6 text-center">
                <img src="https://www.digicommerce.in/captcha-generator/img_gen.php" alt="Captcha" class="img-fluid rounded">
                <button type="button" onclick="Captcha.refreshCaptcha()" class="btn btn-outline-primary btn-sm mt-2">
                  <i class="fa fa-refresh"></i> Refresh
                </button>
              </div>
              <div class="col-6">
                <input type="text" name="user_input" placeholder="Enter Captcha" class="form-control" required>
              </div>
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-primary fw-semibold">Send Message</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

    <!-- Heading Section -->
<div class="container py-5">
  <div class="text-center mb-4">
    <h2 class="fw-bold text-primary mb-3">Premium A+ Content (EBC) & Rich Product Description Services</h2>
    <p class="lead text-muted">We transform ordinary product listings into conversion-driving assets by combining design, copywriting, and strategy to exceed customer expectations.</p>
  </div>
</div>

<!-- Why Upgrade Section -->
<div class="container mb-5">
  <div class="row align-items-center">
    <div class="col-lg-6 mb-4 mb-lg-0">
      <h3 class="fw-semibold text-secondary">Transform Your Product Listings with Professional A+ Content</h3>
      <hr>
      <p class="text-muted">In today's competitive e-commerce landscape, standard product listings often fail to capture attention. Our A+ Content (EBC) and Rich Product Description services professionally elevate your pages with striking visuals, benefit-driven copy, and layout strategies that boost conversions and reduce returns.</p>
    </div>
    <div class="col-lg-6">
      <img src="https://via.placeholder.com/500x300" class="img-fluid rounded shadow-sm" alt="A+ content sample">
    </div>
  </div>
</div>

<!-- Key Features Section -->
<div class="container mb-5">
  <div class="text-center mb-4">
    <h3 class="fw-bold text-primary">Key Features of Our A+ Content & RPD Services</h3>
    <hr class="mx-auto" style="width: 60px; border-top: 3px solid #FF8500;">
  </div>
  <div class="row g-4">
    <!-- Example: repeat card -->
    <div class="col-md-6 col-lg-4">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title fw-semibold">Strategic Content Planning</h5>
          <p class="card-text text-muted">We analyze your product line, audience & competitors to craft a content plan that highlights your unique selling points.</p>
        </div>
      </div>
    </div>
    <!-- Repeat for each feature (keep them as cards) -->
    <div class="col-md-6 col-lg-4">
      <div class="card h-100 shadow-sm border-0">
        <div class="card-body">
          <h5 class="card-title fw-semibold">Professional Module Design</h5>
          <p class="card-text text-muted">Visually appealing modules designed to marketplace guidelines, keeping your brand consistent and compelling.</p>
        </div>
      </div>
    </div>
    <!-- ... (continue with remaining 8 features) -->
  </div>
</div>
    <div class="m-4"></div>
    <div class="container mb-5 how-we-work">
        <div class="row">
            <h2 class="section2-head  text-center mt-5 p-0" style="line-height:1.0;">Our A+ Content Creation Process</h2>
            <p class="text-center para" style="line-height:1.0;">We follow a proven methodology to create high-performing product content that drives results.</p>
            <hr class="divider mb-5">
            <div class="row text-center">

                <div class="col-md-4">
                    <div class="we-work-div">
                        <img src="https://www.digicommerce.in/ecommerce-management/image/growth.webp" height="80px" width="90px" class="mb-3" alt="Research and Strategy" title="Research and Strategy">
                        <h4>Research & Strategy</h4>
                        <p class="text-center para">We analyze your products, competitors, and target audience to develop a content strategy that highlights your unique value proposition and differentiators.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="we-work-div">
                        <img src="https://www.digicommerce.in/ecommerce-management/image/ask-the-expert-150x150.png.webp" height="80px" width="90px" class="mb-3" alt="Content Development" title="Content Development">
                        <h4>Content Development</h4>
                        <p class="text-center para">Our copywriters craft compelling product narratives while designers create visual layouts that follow marketplace guidelines and brand standards.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="we-work-div">
                        <img src="https://www.digicommerce.in/ecommerce-management/image/problem-solving-150x150.png.webp" height="80px" width="90px" class="mb-3" alt="Review & Approval" title="Review & Approval">
                        <h4>Review & Approval</h4>
                        <p class="text-center para">We present drafts for your review, incorporating feedback to ensure the final product meets your expectations and marketplace requirements.</p>
                    </div>
                </div>
            </div>
            <div>
            </div>
        </div>
    </div><br>
    <div class="container-fluid cont-two">
        <div class="row">
            <h2 class="section2-head  text-center mt-5" style="line-height:1.0;">Our A+ Content Impact
            </h2>
            <p class="text-center para" style="line-height:1.0;">Measurable Results That Drive Business Growth</p>
            <hr class="divider mb-2">
            <p class="text-center para">Our clients consistently see significant improvements in key performance metrics after implementing our A+ Content solutions.</p>
            <div class="row talk-row justify-content-center">
                <div class=" col-md-3 ">
                    <div class="talk-div d-flex align-items-center">
                        <div class="row">
                            <div class="col col-md-4 talk-div-sec1 ">
                                <i class="bi bi-graph-up-arrow talk-icon"></i>
                            </div>
                            <div class="col col-md-8 talk-div-sec2 m-lg-0 px-4 pt-3">
                                <h4 class="fs-2 mb-0">10-15%</h4>
                                <p>Increase in Conversion Rates</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 ">
                    <div class="talk-div d-flex align-items-center">
                        <div class="row">
                            <div class="col col-md-4 talk-div-sec1">
                                <i class="bi bi-arrow-down-circle talk-icon"></i>
                            </div>
                            <div class="col col-md-8 m-lg-0 px-4 pt-3">
                                <h4 class="fs-2 mb-0 ">20-30%</h4>
                                <p>Reduction in Returns</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 ">
                    <div class="talk-div d-flex align-items-center">
                        <div class="row">
                            <div class="col col-md-4 talk-div-sec1">
                                <i class="bi bi-search talk-icon"></i>
                            </div>
                            <div class="col col-md-8 m-lg-0 px-4 pt-3">
                                <h4 class="fs-2 mb-0">15-25%</h4>
                                <p>Improvement in Search Visibility</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class=" col-md-3 ">
                    <div class="talk-div d-flex align-items-center">
                        <div class="row">
                            <div class="col col-md-4 talk-div-sec1">
                                <i class="bi bi-cart-check talk-icon"></i>
                            </div>
                            <div class="col col-md-8  m-lg-0 px-4 pt-3">
                                <h4 class="fs-2 mb-0">5-10%</h4>
                                <p>Higher Average Order Value</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
    <section class="faq-section" id="faq">
        <div class="container">
            <h1>Frequently Asked Questions About A+ Content</h1>
            <p class="subtitle">Get answers to common questions about Enhanced Brand Content and Rich Product Descriptions</p>
            <div class="faq-container">
                <div class="row g-2 align-items-center justify-content-center">
                    <div class="faq-item col-12 col-lg-5 m-3">
                        <h4 class="faq-question">What is A+ Content (Enhanced Brand Content)?</h4>
                        <div class="faq-answer">
                            <p>A+ Content (also called Enhanced Brand Content or EBC) is premium product content available to brand-registered sellers on Amazon. It allows you to enhance your product descriptions with rich media, comparison charts, lifestyle images, and formatted text to create more engaging product pages that can increase conversions.</p>
                        </div>
                    </div>
                    <div class="faq-item col-12 col-lg-5 m-3">
                        <h4 class="faq-question">How is RPD (Rich Product Description) different from A+ Content?</h4>
                        <div class="faq-answer">
                            <p>Rich Product Descriptions (RPD) are Walmart's version of enhanced content, offering similar benefits to Amazon's A+ Content but with different technical requirements and module options. While the goals are the same (better product presentation), the implementation differs between marketplaces.</p>
                        </div>
                    </div>
                    <div class="faq-item col-12 col-lg-5 m-3">
                        <h4 class="faq-question">Do I need to be brand registered to use A+ Content?</h4>
                        <div class="faq-answer">
                            <p>Yes, Amazon requires brand registration in their Brand Registry program to access A+ Content features. For other marketplaces like Walmart, brand registration may or may not be required depending on their current policies.</p>
                        </div>
                    </div>
                    <div class="faq-item col-12 col-lg-5 m-3">
                        <h4 class="faq-question">How long does it take to create and approve A+ Content?</h4>
                        <div class="faq-answer">
                            <p>The creation process typically takes 5-7 business days from content brief to final design. Amazon's approval process usually takes another 3-7 business days. Walmart's RPD approval is generally faster, often within 1-3 business days.</p>
                        </div>
                    </div>
                    <div class="faq-item col-12 col-lg-5 m-3">
                        <h4 class="faq-question">Can A+ Content help with SEO on Amazon?</h4>
                        <div class="faq-answer">
                            <p>While A+ Content itself isn't directly indexed for Amazon search, well-optimized content can improve dwell time and conversion rates - both of which are positive ranking signals. The text in A+ modules can also reinforce your product's relevant keywords.</p>
                        </div>
                    </div>
                    <div class="faq-item col-12 col-lg-5 m-3">
                        <h4 class="faq-question">How often should I update my A+ Content?</h4>
                        <div class="faq-answer">
                            <p>We recommend reviewing and potentially refreshing your A+ Content every 6-12 months, or whenever you have significant product updates, new competitive pressures, or seasonal changes that warrant content updates.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="container">
        <h2 class="section2-head text-center mt-5 mb-2 p-0 lh-sm" style="line-height:1.0;">
            Get Started With Premium Product Listings Today </h2>
        <hr class="divider mb-4">
        <p class="text-center para">
            In today's competitive e-commerce landscape, basic product listings simply aren't enough to stand out and convert browsers into buyers. Our A+ Content and Rich Product Description services transform your product pages into powerful sales tools that communicate value, build trust, and guide customers toward purchase. Whether you need Amazon A+ Content, Walmart RPD, or enhanced listings for other platforms, our team of content strategists, designers, and marketplace experts will create content that performs. We combine conversion-focused copywriting with visually compelling designs to highlight your products' unique selling points while meeting each marketplace's technical requirements. The result? Listings that not only look professional but actually drive measurable improvements in conversion rates, average order value, and overall sales performance. Don't let your products get lost in crowded marketplaces - elevate your listings with content that converts. Contact us today to discuss how we can enhance your product pages and help you achieve better e-commerce results.</p>
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="row align-items-center justify-content-center">
                </div>
            </div>
        </div>
    </div>
    <div class="m-4"></div>
    <style>
        .form-section-banner_selling {
            /* border: 2px solid #FF8500; */
            box-shadow: rgba(0, 0, 0, 0.19) 0px 10px 20px, rgba(0, 0, 0, 0.23) 0px 6px 6px;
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
    <div class="container mt-4 pt-4">
        <h4 class="section2-head text-center mb-4" style="color: #FF8500;">Contact Us</h4>
        <h4 class="section2-head text-center">Take Charge of Your Product Listings Now</h4>
        <div class="m-4"></div>

        <div class="row align-items-center">
            <div class="col-md-1">
            </div>
            <div class="col-md-10">
                <div class="form-section">
                    <div class="row align-items-center justify-content-center">
                        <div class="col-md-7 form-section1">
                            <h6 class="text-center text-danger mb-3">Start Enhancing Your Listings</h6>
                            <p class="text-center text-success mb-2"></p>
                            <form action="../registration_mr.php" Method="POST">
                                <input type='hidden' name="marketplace" value='Website'>
                                <input type='hidden' name="purl" value='/aplus-listing-ebc-rpd-services/'>
                                <div class="mb-3  container-fluid">
                                    <label for="exampleInputEmail1" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="Name3" name="Name" placeholder="Full Name*">
                                </div>
                                <div class="mb-3  container-fluid">
                                    <label for="exampleInputEmail1" class="form-label">Email address</label>
                                    <input type="email" class="form-control" id="Email3" name="Email" placeholder="Email Id*">
                                </div>
                                <div class="mb-3 container-fluid">
                                    <div class="row">
                                        <div class="col-lg-2"><select name="phone_number_code" id="phone_number_code" class=" form-control">
                                                <option value="91">91</option>
                                                <option value="1">1</option>
                                                <option value="1">1</option>
                                                <option value="44">44</option>
                                                <option value="61">61</option>
                                                <option value="49">49</option>
                                                <option value="33">33</option>
                                                <option value="86">86</option>
                                                <option value="81">81</option>
                                                <option value=" 55"> 55</option>
                                                <option value="27">27</option>
                                                <option value="7">7</option>
                                                <option value="52">52</option>
                                                <option value="39">39</option>
                                                <option value="82">82</option>
                                                <option value="34">34</option>
                                                <option value="966">966</option>
                                                <option value="54">54</option>
                                                <option value="234">234</option>
                                                <option value="90">90</option>
                                                <option value="263">263</option>
                                                <option value="92">92</option>
                                                <option value="880">880</option>
                                                <option value="58">58</option>
                                                <option value="96">96</option>
                                                <option value="20">20</option>
                                                <option value="971">971</option>
                                                <option value="968">968</option>
                                                <option value="233">233</option>
                                                <option value="852">852</option>
                                                <option value="380">380</option>
                                                <option value="254">254</option>
                                                <option value="973">973</option>
                                            </select>
                                        </div>
                                        <div class="col-lg-10"> <input type="tel" placeholder="Phone Number*"
                                                oninput="handleInput(event)"
                                                name="Phone"
                                                class="form-control"
                                                minlength="10"
                                                maxlength="10"
                                                pattern="\d{10}"
                                                required />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12  container-fluid">
                                    <label class="form-label">Message</label>
                                    <textarea rows="3" class="form-control" id="Message3" name="Message" maxlength="150" required placeholder="Enter Your Message*"></textarea>
                                </div>
                                <div class="mb-2 container-fluid">
                                    <div class="row align-items-center">
                                        <div class="ae_captcha_api col-lg-6">
                                            <div class="captcha-container" id="divcaptcha">
                                                <img src="https://www.digicommerce.in/captcha-generator/img_gen.php" alt="verifcation_form" width="158" height="60" />
                                            </div>
                                            <a class="fa fa-refresh" type="button" onclick="Captcha.refreshCaptcha()" title="form-verify">
                                                <button class="btn btn-primary m-2">Refresh</button>
                                            </a>
                                        </div>
                                        <div class="col-lg-6">
                                            <input type="text" placeholder="Enter Captcha" name="user_input" class="form-control" />
                                        </div>
                                    </div>
                                </div>
                                <input type='hidden' name="marketplace" value='Website'>
                                <input type='hidden' name="purl" value='/aplus-listing-ebc-rpd-services/'>
                                <button type="submit" class="btn btn-secondary mt-4" name="submit" aria-label="submit btn">Send Message</button>
                            </form>
                        </div>
                        <div class="col-md-5 form-section2 mt-2">
                            <h4 class="section2-head2 my-4">Contact Us</h4>
                            <div class="contact">
                                <div class="contact-list2">
                                    <i class="bi bi-envelope contact-icon"></i>
                                    <span class="mx-2"><strong>Email : </strong><a href="mailto:info@digicommerce.in"
                                            class="contact-anc">info@digicommerce.in</a></span>
                                </div>
                                <div class="contact-list2">
                                    <i class="bi bi-telephone contact-icon"></i>
                                    <span class="mx-2"><strong>Helpline : </strong><a href="tel:+918851516327" class="contact-anc">
                                            +918851516327</a><br />
                                    </span>
                                </div>
                                <div class="contact-list2">
                                    <i class="bi bi-geo-alt contact-icon"></i>
                                    <span class="mx-2"><strong>Address : </strong>
                                        <div class="contact-anc">Block-A5, LGF, Sector 4,Near Sector 16 Metro Station ,Noida (201301)</div>
                                    </span>
                                </div>
                                <style>
                                    /* Map Container */
                                    .map-container {
                                        width: 100%;
                                        /* Full width for responsiveness */
                                        max-width: 100%;
                                        /* Prevents overflow on larger screens */
                                        margin: 20px auto;
                                        /* Adds spacing above and below the map */
                                        overflow: hidden;
                                        /* Ensures no overflow issues */
                                        border-radius: 10px;
                                        /* Rounded corners for a modern look */
                                        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                                        /* Subtle shadow for depth */
                                    }

                                    /* Map Iframe */
                                    .map-iframe {
                                        width: 100%;
                                        /* Ensures the iframe takes up the full width of its container */
                                        height: 400px;
                                        /* Fixed height for consistent sizing */
                                        border: none;
                                        /* Removes iframe border */
                                        border-radius: 10px;
                                        /* Matches the container's rounded corners */
                                        transition: transform 0.3s ease;
                                        /* Smooth hover effect */
                                    }

                                    .map-iframe:hover {
                                        transform: scale(1.02);
                                        /* Slight zoom effect on hover */
                                    }
                                </style>
                                <div class="map-container">
                                    <iframe
                                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3503.626226217258!2d77.32033127549893!3d28.58098457569292!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce3df117f72e1%3A0xc7fdb60fd98955dd!2sDigicommerce%20Solutions%20LLP!5e0!3m2!1sen!2sin!4v1713894231838!5m2!1sen!2sin"
                                        style="border:0;"
                                        allowfullscreen=""
                                        loading="lazy"
                                        referrerpolicy="no-referrer-when-downgrade"
                                        title="Digicommerce Map for Directions"
                                        class="map-iframe">
                                    </iframe>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
            <div class="col-md-1">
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

<!-- Mirrored from html.awaikenthemes.com/proshield/project-single.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 22 Mar 2025 01:59:57 GMT -->

</html>