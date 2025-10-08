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
<style>
        .social-media-posts {
            padding: 60px 0;
            background-color: #f8fafc;
            font-family: 'Segoe UI', Roboto, sans-serif;
        }

        .section-heading {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: #2d3748;
            font-weight: 700;
        }

        .section-heading span {
            color: #4299e1;
        }

        .section-subtitle {
            text-align: center;
            color: #4a5568;
            margin-bottom: 50px;
            font-size: 1.1rem;
        }

        .social-post-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .social-post-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .post-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: #4299e1;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            z-index: 2;
        }

        .post-image {
            position: relative;
            overflow: hidden;
            height: 200px;
            flex-shrink: 0;
        }

        .post-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .social-post-card:hover .post-image img {
            transform: scale(1.05);
        }

        .social-share {
            position: absolute;
            bottom: 15px;
            right: 15px;
            display: flex;
            opacity: 0;
            transition: all 0.3s ease;
            gap: 8px;
        }

        .social-post-card:hover .social-share {
            opacity: 1;
        }

        .btn-share {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: white;
            color: #4a5568;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .btn-share:hover {
            transform: scale(1.1);
            color: white;
        }

        .btn-share:nth-child(1):hover {
            background: #25D366;
        }

        /* WhatsApp */
        .btn-share:nth-child(2):hover {
            background: #1877F2;
        }

        /* Facebook */
        .btn-share:nth-child(3):hover {
            background: #0088CC;
        }

        /* Telegram */

        .post-content {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .post-tag {
            color: #4299e1;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .post-content h3 {
            font-size: 1.25rem;
            margin-bottom: 12px;
            color: #2d3748;
            font-weight: 600;
            line-height: 1.4;
        }

        .post-excerpt {
            color: #4a5568;
            font-size: 0.95rem;
            line-height: 1.5;
            margin-bottom: 20px;
            flex-grow: 1;
        }

        .post-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 0.85rem;
            color: #718096;
        }

        .post-meta span {
            display: flex;
            align-items: center;
        }

        .post-meta i {
            margin-right: 5px;
        }

        .post-actions {
            display: flex;
            justify-content: space-between;
            border-top: 1px solid #edf2f7;
            padding-top: 15px;
            margin-top: auto;
        }

        .btn-like,
        .btn-comment,
        .btn-save {
            background: none;
            border: none;
            color: #718096;
            display: flex;
            align-items: center;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 5px 0;
        }

        .btn-like:hover,
        .btn-comment:hover,
        .btn-save:hover {
            color: #2d3748;
        }

        .btn-like.active,
        .btn-save.active {
            color: #e53e3e;
        }

        .btn-load-more {
            background: #4299e1;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 1rem;
            box-shadow: 0 4px 6px rgba(66, 153, 225, 0.3);
        }

        .btn-load-more:hover {
            background: #3182ce;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(66, 153, 225, 0.4);
        }

        .btn-load-more i {
            transition: transform 0.5s ease;
        }

        .btn-load-more:hover i {
            transform: rotate(180deg);
        }

        @media (max-width: 768px) {
            .section-heading {
                font-size: 2rem;
            }

            .post-image {
                height: 180px;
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
                        <h1 class="wow fadeInUp" data-cursor="-opaque">Social Media</h1>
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

    <!-- Section 19: Maximize Your Brand's Impact -->
<section class="py-5" style="background: linear-gradient(135deg, #f5e6d3 0%, #d4b896 100%);">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left Content Column -->
            <div class="col-lg-6 col-md-6 mb-4 mb-md-0">
                <h2 class="fw-bold mb-3" style="color: #1a1a1a; line-height: 1.2; font-size: 2.5rem;">
                    Maximize Your Brand's Impact with Social Media Optimization
                </h2>
                <p class="mb-3" style="color: #333; text-align: justify; font-size: 0.95rem; line-height: 1.6;">
                    Social Media Optimization (SMO) is essential for increasing your brand online visibility and engagement. We provide expert SMO services that improve social media profiles, increase followers, and drive more traffic. Our strategies help your business build a strong social media presence and connect with the right audience.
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
                                        <img src="captcha-placeholder.jpg" alt="Captcha" style="width: 100%; height: 50px; border: 1px solid #ddd; border-radius: 8px; background-color: #f8f9fa;">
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
            font-size: 1.8rem !important;
        }
    }
</style>

    <div class="social-media-posts">
        <div class="container">
            <h2 class="section-heading">Cyber Security <span>Trends & Updates</span></h2>
            <p class="section-subtitle">Stay protected with the latest security insights</p>

            <div class="row">
                <!-- Post 1 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="social-post-card">
                        <div class="post-badge">Trending</div>
                        <div class="post-image">
                            <img src="images/post-1.jpg" alt="Linux Security Threat" class="img-fluid">
                            <div class="social-share">
                                <button class="btn-share"><i class="fab fa-whatsapp"></i></button>
                                <button class="btn-share"><i class="fab fa-facebook-f"></i></button>
                                <button class="btn-share"><i class="fab fa-telegram"></i></button>
                            </div>
                        </div>
                        <div class="post-content">
                            <div class="post-tag">#LinuxSecurity</div>
                            <h3>The Hidden Linux Threat Targeting Servers</h3>
                            <p class="post-excerpt">New stealth malware variants are bypassing traditional Linux security measures. Learn how to detect and prevent these advanced attacks on your critical infrastructure...</p>
                            <div class="post-meta">
                                <span><i class="far fa-clock"></i> 5 min read</span>
                                <span><i class="fas fa-fire"></i> 2.4k views</span>
                            </div>
                            <div class="post-actions">
                                <button class="btn-like"><i class="far fa-heart"></i> 348</button>
                                <button class="btn-comment"><i class="far fa-comment"></i> 42</button>
                                <button class="btn-save"><i class="far fa-bookmark"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Post 2 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="social-post-card">
                        <div class="post-badge">New</div>
                        <div class="post-image">
                            <img src="images/post-2.jpg" alt="Security Innovation" class="img-fluid">
                            <div class="social-share">
                                <button class="btn-share"><i class="fab fa-whatsapp"></i></button>
                                <button class="btn-share"><i class="fab fa-twitter"></i></button>
                                <button class="btn-share"><i class="fab fa-linkedin-in"></i></button>
                            </div>
                        </div>
                        <div class="post-content">
                            <div class="post-tag">#CyberInnovation</div>
                            <h3>Closing Critical Security Gaps in 2024</h3>
                            <p class="post-excerpt">Discover how next-gen AI-powered security solutions are identifying and patching vulnerabilities before attackers can exploit them...</p>
                            <div class="post-meta">
                                <span><i class="far fa-clock"></i> 7 min read</span>
                                <span><i class="fas fa-fire"></i> 1.8k views</span>
                            </div>
                            <div class="post-actions">
                                <button class="btn-like"><i class="far fa-heart"></i> 291</button>
                                <button class="btn-comment"><i class="far fa-comment"></i> 35</button>
                                <button class="btn-save"><i class="far fa-bookmark"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Post 3 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="social-post-card">
                        <div class="post-image">
                            <img src="images/post-3.jpg" alt="Data Extortion" class="img-fluid">
                            <div class="social-share">
                                <button class="btn-share"><i class="fab fa-whatsapp"></i></button>
                                <button class="btn-share"><i class="fab fa-reddit"></i></button>
                                <button class="btn-share"><i class="fab fa-telegram"></i></button>
                            </div>
                        </div>
                        <div class="post-content">
                            <div class="post-tag">#Ransomware</div>
                            <h3>The Rising Trend of Data Extortion Attacks</h3>
                            <p class="post-excerpt">BianLian ransomware group has shifted tactics - they're now stealing data first and extorting victims even before encryption. Here's how to defend your organization...</p>
                            <div class="post-meta">
                                <span><i class="far fa-clock"></i> 4 min read</span>
                                <span><i class="fas fa-fire"></i> 3.1k views</span>
                            </div>
                            <div class="post-actions">
                                <button class="btn-like"><i class="far fa-heart"></i> 412</button>
                                <button class="btn-comment"><i class="far fa-comment"></i> 56</button>
                                <button class="btn-save"><i class="far fa-bookmark"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Post 4 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="social-post-card">
                        <div class="post-badge">Must Read</div>
                        <div class="post-image">
                            <img src="images/post-4.jpg" alt="AI Cyber Defense" class="img-fluid">
                            <div class="social-share">
                                <button class="btn-share"><i class="fab fa-whatsapp"></i></button>
                                <button class="btn-share"><i class="fab fa-linkedin-in"></i></button>
                                <button class="btn-share"><i class="fab fa-twitter"></i></button>
                            </div>
                        </div>
                        <div class="post-content">
                            <div class="post-tag">#AISecurity</div>
                            <h3>AI in Cyber Defense: Game Changer?</h3>
                            <p class="post-excerpt">How machine learning algorithms are detecting zero-day threats 87% faster than traditional methods. Real-world case studies included...</p>
                            <div class="post-meta">
                                <span><i class="far fa-clock"></i> 8 min read</span>
                                <span><i class="fas fa-fire"></i> 2.7k views</span>
                            </div>
                            <div class="post-actions">
                                <button class="btn-like"><i class="far fa-heart"></i> 387</button>
                                <button class="btn-comment"><i class="far fa-comment"></i> 49</button>
                                <button class="btn-save"><i class="far fa-bookmark"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Post 5 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="social-post-card">
                        <div class="post-image">
                            <img src="images/post-5.jpg" alt="Insider Threats" class="img-fluid">
                            <div class="social-share">
                                <button class="btn-share"><i class="fab fa-whatsapp"></i></button>
                                <button class="btn-share"><i class="fab fa-facebook-f"></i></button>
                                <button class="btn-share"><i class="fab fa-telegram"></i></button>
                            </div>
                        </div>
                        <div class="post-content">
                            <div class="post-tag">#InsiderThreats</div>
                            <h3>The Invisible Danger: Insider Threats</h3>
                            <p class="post-excerpt">78% of organizations experienced insider attacks last year. Learn the warning signs and implement effective monitoring without violating privacy...</p>
                            <div class="post-meta">
                                <span><i class="far fa-clock"></i> 6 min read</span>
                                <span><i class="fas fa-fire"></i> 1.5k views</span>
                            </div>
                            <div class="post-actions">
                                <button class="btn-like"><i class="far fa-heart"></i> 225</button>
                                <button class="btn-comment"><i class="far fa-comment"></i> 28</button>
                                <button class="btn-save"><i class="far fa-bookmark"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Post 6 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="social-post-card">
                        <div class="post-badge">Popular</div>
                        <div class="post-image">
                            <img src="images/post-6.jpg" alt="Endpoint Security" class="img-fluid">
                            <div class="social-share">
                                <button class="btn-share"><i class="fab fa-whatsapp"></i></button>
                                <button class="btn-share"><i class="fab fa-reddit"></i></button>
                                <button class="btn-share"><i class="fab fa-linkedin-in"></i></button>
                            </div>
                        </div>
                        <div class="post-content">
                            <div class="post-tag">#EndpointProtection</div>
                            <h3>Endpoint Security: Buyer's Guide 2024</h3>
                            <p class="post-excerpt">Compare top 12 endpoint protection platforms with our detailed analysis. Essential reading before your next security investment...</p>
                            <div class="post-meta">
                                <span><i class="far fa-clock"></i> 9 min read</span>
                                <span><i class="fas fa-fire"></i> 3.5k views</span>
                            </div>
                            <div class="post-actions">
                                <button class="btn-like"><i class="far fa-heart"></i> 498</button>
                                <button class="btn-comment"><i class="far fa-comment"></i> 63</button>
                                <button class="btn-save"><i class="far fa-bookmark"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Load More Button -->
            <div class="text-center mt-5">
                <button class="btn btn-load-more">
                    <i class="fas fa-sync-alt mr-2"></i>Load More Articles
                </button>
            </div>
        </div>
    </div>



    <!-- Section 1: Boost Your Rankings -->
<section class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <h2 class="text-center fw-bold mb-4" style="font-size: 2.2rem; color: #1a1a1a;">Enhance Your Social Media Presence with SMO Services</h2>
        <p class="text-center mx-auto" style="max-width: 1200px; font-size: 0.95rem; line-height: 1.7; color: #333;">
            Social Media Optimization (SMO) is a powerful tool to increase brand awareness and audience engagement. At DigiCommerce, we specialize in crafting customized SMO strategies that help your business grow. Our expert team optimizes your social media profiles, ensuring they are aligned with your brand objectives. From improving user engagement to increasing followers and driving targeted traffic, we implement the best practices to boost your brand’s visibility. Our services also include content creation, campaign management, and analytics reporting, ensuring you achieve measurable results. We work across all major platforms such as Facebook, Instagram, LinkedIn, and Twitter, delivering results-driven strategies tailored to your business needs. Let us help you dominate the social media landscape!
        </p>
    </div>
</section>

    <!-- Section 1: Boost Your Rankings -->
<section class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <h2 class="text-center fw-bold mb-4" style="font-size: 2.2rem; color: #1a1a1a;">Comprehensive Social Media Optimization (SMO) Services: Grow Your Brand and Reach Your Target Audience</h2>
        <p class="text-center mx-auto" style="max-width: 1200px; font-size: 0.95rem; line-height: 1.7; color: #333;">
            Social Media Optimization (SMO) is a crucial aspect of digital marketing that allows brands to improve their social media presence, increase engagement, and build stronger relationships with their audience. With billions of users across platforms like Facebook, Instagram, LinkedIn, and Twitter, SMO is vital for businesses looking to grow in the digital landscape. As an experienced provider of SMO services, we specialize in boosting your brand's visibility and fostering engagement through tailored social media strategies. Here’s a detailed look at how our SMO services can take your brand to new heights:
        </p>
    </div>
</section>
<hr>

<section class="py-5" style="background-color: #fff; border-top: 1px solid #e0e0e0;">
    <div class="container">
        <h3 class="text-center fw-bold mb-3" style="font-size: 1.8rem; color: #1a1a1a;">Why Are Social Media Optimization Services Essential?</h3>
        <div class="text-center mb-4">
            <div style="width: 80px; height: 3px; background-color: #ff8c00; margin: 0 auto;"></div>
        </div>
        <p class="text-center mx-auto mb-4" style="max-width: 1100px; font-size: 0.95rem; line-height: 1.7; color: #333;">
            Social Media Optimization (SMO) services are essential for businesses in today's digital world, where social media plays a pivotal role in brand visibility, engagement, and sales. Here are some key reasons why SMO is needed:
        </p>
        <div class="mx-auto" style="max-width: 1100px;">
            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>1. Increased Brand Visibility:</strong> Social media platforms have billions of active users, making them an ideal place to boost your brand’s visibility. With proper SMO strategies, you can make your brand more discoverable by targeting the right audience at the right time. Effective SMO ensures your content reaches a broader audience, increasing awareness of your brand.</p>

            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>2. Improved Audience Engagement:</strong> SMO focuses on creating compelling content that resonates with your target audience. By optimizing your social media presence, you can generate more likes, shares, comments, and overall interaction with your posts. Engaging content helps build stronger relationships with your followers, fostering a loyal community around your brand.</p>

            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>3. Higher Search Engine Rankings:</strong> SMO is directly linked to SEO. Well-optimized social media profiles and content can drive more organic traffic to your website, which improves your search engine rankings. Additionally, social signals from platforms like Facebook, Twitter, and Instagram can positively impact SEO, making it easier for customers to find you online.</p>

            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>4. Better Lead Generation:</strong> Social media is a powerful tool for lead generation when used strategically. SMO services can help you design targeted campaigns, using paid advertisements and organic methods, to attract and convert followers into leads. By optimizing your social profiles, you create an environment conducive to nurturing prospects through the sales funnel.</p>
            

            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>5. Data-Driven Insights:</strong> With SMO services, you gain access to important metrics and analytics that offer insight into your audience’s preferences and behaviors. These insights help you refine your marketing strategies, ensuring that you’re meeting your target audience’s needs effectively. Monitoring performance allows businesses to adapt and optimize their efforts for better results.</p>

            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>6. Reputation Management:</strong> Social media is a two-way communication channel. Through SMO, businesses can engage with their customers, address grievances, and improve their brand reputation. Proactively managing social media profiles allows businesses to control how their brand is perceived, helping to build trust with existing and potential customers.</p>

            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>7. Competitive Advantage:</strong> Effective SMO allows you to monitor your competitors’ performance and strategies, enabling you to adapt and stay ahead in the market. By analyzing competitors' social media presence and their audience engagement, you can identify gaps and opportunities to outperform them.</p>

            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>8. Targeted Marketing:</strong> SMO helps businesses create content that specifically caters to their target audience’s preferences. With precise targeting through social platforms, businesses can ensure that their content reaches the right people, increasing the chances of conversions. Tailored content results in better engagement and more qualified leads.</p>

            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>9. Cost-Effective Marketing:</strong> Compared to traditional marketing channels, social media optimization is an affordable method for increasing your brand’s reach and engagement. Organic social media efforts can bring long-term results without significant ad spend, while paid campaigns offer flexible budgets that fit any business size.</p>

            <p class="mb-3" style="font-size: 0.95rem; line-height: 1.7; color: #333;"><strong>10. Fostering Brand Loyalty:</strong> Through regular interaction and meaningful engagement with your followers, SMO helps build a loyal customer base. Customers who feel connected to a brand on social media are more likely to continue engaging with the brand and make repeat purchases, boosting customer retention rates. In conclusion, SMO services are crucial for any business looking to enhance its online presence, engage meaningfully with customers, and drive growth. By leveraging expert SMO strategies, businesses can take full advantage of social media platforms, ensuring they remain competitive and relevant in today’s ever-evolving digital landscape.</p>

        </div>
    </div>
</section>


<section class="py-5" style="background-color: #fff; border-top: 1px solid #e0e0e0;">
    <div class="container">
        <h3 class="text-center fw-bold mb-3" style="font-size: 1.8rem; color: #1a1a1a;">How Social Media Platforms Enhance Your Brand's Online Presence</h3>
        <div class="text-center mb-4">
            <div style="width: 80px; height: 3px; background-color: #ff8c00; margin: 0 auto;"></div>
        </div>
        <p class="text-center mx-auto mb-4" style="max-width: 1100px; font-size: 0.95rem; line-height: 1.7; color: #333;">
            Social media platforms are powerful tools for improving your brand's online visibility and engagement. By optimizing your profiles and content for each platform, businesses can reach a wider audience, increase brand awareness, and drive customer interaction. These platforms offer personalized marketing strategies, audience insights, and targeted ads to help businesses grow and connect with their ideal customers.
        </p>
        </div>
    </div>
</section>

<section class="" style="">
    <div class="container" style="width:90%;">

       <div class="mb-4">
            <div class="card p-1 pippp" style="border: 2px solid #ff8c00; border-radius: 20px; ">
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
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">Facebook Marketing</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">Facebook marketing enables businesses to effectively target and engage with potential customers. As a leading social media optimization company, we us...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>

      
       <div class="mb-4">
            <div class="card p-1 pippp" style="border: 2px solid #ff8c00; border-radius: 20px; ">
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
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">Instagram Marketing</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">Instagram is a visually-driven platform perfect for building brand awareness, particularly for businesses with strong visual content. From curated pos...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>
        
      
       <div class="mb-4">
            <div class="card p-1 pippp" style="border: 2px solid #ff8c00; border-radius: 20px; ">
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
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">Twitter Marketing</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">Twitter’s real-time nature makes it an excellent platform for businesses looking to connect with audiences on current trends, customer queries, and ...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>
        
      
       <div class="mb-4">
            <div class="card p-1 pippp" style="border: 2px solid #ff8c00; border-radius: 20px; ">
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
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">LinkedIn Marketing</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">LinkedIn is the premier platform for B2B marketing, offering businesses the opportunity to connect with professionals, potential clients, and partners...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>
        
      
       <div class="mb-4">
            <div class="card p-1 pippp" style="border: 2px solid #ff8c00; border-radius: 20px; ">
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
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">YouTube Marketing</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">YouTube remains the second most visited website globally, making it a powerhouse for content marketing. YouTube allows businesses to reach audiences t...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>
        
      
       <div class="mb-4">
            <div class="card p-1 pippp" style="border: 2px solid #ff8c00; border-radius: 20px; ">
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
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">TikTok Marketing</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">TikTok has taken the social media world by storm with its short-form, highly engaging video content. It’s a great platform for brands targeting youn...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>
        
      
       <div class="mb-4">
            <div class="card p-1 pippp" style="border: 2px solid #ff8c00; border-radius: 20px; ">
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
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">Pinterest Marketing</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">Pinterest is a visual discovery engine where users explore ideas and products they want to buy. It’s a great platform for businesses with visually a...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>
        
      
       <div class="mb-4">
            <div class="card p-1 pippp" style="border: 2px solid #ff8c00; border-radius: 20px; ">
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
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">Snapchat Marketing</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">Snapchat’s short-lived content encourages users to engage with fresh, dynamic posts. Brands can create engaging ads with interactive filters, sponso...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>
        
      
       <div class="mb-4">
            <div class="card p-1 pippp" style="border: 2px solid #ff8c00; border-radius: 20px; ">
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
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">WhatsApp Marketing</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">WhatsApp provides businesses a direct line to communicate with customers through messages, photos, videos, and voice calls. As a tool for customer sup...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>
        
      
       <div class="mb-4">
            <div class="card p-1 pippp" style="border: 2px solid #ff8c00; border-radius: 20px; ">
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
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">Reddit Marketing</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">Reddit is a community-based platform with active discussion forums (subreddits) dedicated to specific topics. It’s a great place for businesses to t...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>
        
      
       <div class="mb-4">
            <div class="card p-1 pippp" style="border: 2px solid #ff8c00; border-radius: 20px; ">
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
                    <h3 class="fw-bold mb-3" style="font-size: 1.5rem; color: #1a1a1a;">Google+ Marketing (Discontinued but Formerly Important)</h3>
                    <p class="mb-3" style="font-size: 0.95rem; line-height: 1.6; color: #333;">While Google+ has been shut down, it once served as a space for businesses to interact with customers and optimize their presence through Google’s e...</p>
                    <button class="btn px-4 py-2" style="background-color: #ff8c00; color: white; border: none; border-radius: 50px; font-size: 0.95rem;">Read More</button>
                </div>
            </div>
        </div>
        

    </div>
</section>
<style>
  .pippp:hover{
    background-color: #ffe6c1ff;
  }
</style>


<!-- Section 20: Ready To Grow Your Business (Blue) -->
<section class="py-5" style="background: linear-gradient(135deg, #00a8e8 0%, #0077b6 100%);">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left Content Column -->
            <div class="col-lg-6 col-md-6 mb-4 mb-md-0 text-white">
                <h2 class="fw-bold mb-3 text-center" style="font-size: 2rem;color:#fff;">Ready To Grow Your Bussiness</h2>
                <p class="mb-0 text-center" style="font-size: 1rem; line-height: 1.6;">Let's Contect with our Ecommerce Account Management Expert for your Valuable Solution.</p>
                <div style="width: 80px; height: 3px; background-color: #ff8c00; margin: 15px auto;" ></div>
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
                                            <img src="verification_form.png" alt="Captcha" style="width: 80px; height: 40px; border: 1px solid #ddd; border-radius: 8px; background-color: #f8f9fa; margin-right: 10px;">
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
    .form-control:focus {
        border-color: #ff8c00;
        box-shadow: 0 0 0 0.2rem rgba(255, 140, 0, 0.25);
        outline: none;
    }

    .btn:hover {
        opacity: 0.9;
        transform: translateY(-2px);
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



<section class="why-choose-section">
    <h2 class="section-title">Why Choose Our Social Media Optimization Services?</h2>
    
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card-custom">
                    <div class="card-header-custom">Expertise Across Platforms</div>
                    <div class="card-body-custom">
                        <p>We have experience with all major social media platforms, including Facebook, Instagram, Twitter, LinkedIn, Pinterest, YouTube, and more....</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card-custom">
                    <div class="card-header-custom">Tailored Strategies</div>
                    <div class="card-body-custom">
                        <p>Every brand is unique. We create customized strategies to meet your specific business goals and target audience....</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card-custom">
                    <div class="card-header-custom">Data-Driven Approach</div>
                    <div class="card-body-custom">
                        <p>We use data to drive decision-making, ensuring that every campaign and post is optimized for the best results....</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card-custom">
                    <div class="card-header-custom">Consistent Growth</div>
                    <div class="card-body-custom">
                        <p>Our goal is to help you achieve sustainable growth on social media. We focus on long-term success, not just quick wins....</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-8 mx-auto">
                <div class="card-custom">
                    <div class="card-header-custom">Full-Service Management</div>
                    <div class="card-body-custom">
                        <p>From content creation to paid campaigns, community management, and reporting, we handle all aspects of your social media presence....</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .why-choose-section {
        padding: 40px 0;
    }

    .section-title {
        text-align: center;
        color: #2d3748;
        font-size: 1.8rem;
        margin-bottom: 35px;
        font-weight: 600;
    }

    .card-custom {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
    }

    .card-custom:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }

    .card-header-custom {
        background: linear-gradient(135deg, #f6d5a8 0%, #f0c78a 100%);
        padding: 15px 20px;
        font-size: 1.1rem;
        font-weight: 700;
        color: #2d3748;
    }

    .card-body-custom {
        padding: 25px 20px;
        background: #f7fafc;
    }

    .card-body-custom p {
        color: #4a5568;
        font-size: 0.95rem;
        line-height: 1.6;
        margin: 0;
        text-align: center;
    }

    @media (max-width: 768px) {
        .section-title {
            font-size: 1.5rem;
        }
    }
</style>


<section class="services-section">
    <h2 class="services-title">Our services include:</h2>
    <p class="services-description">Social Media Optimization (SMO) services are essential for enhancing your brand's visibility, engagement, and reach on various social media platforms. At DigiCommerce Solutions, we offer comprehensive SMO services that cater to all aspects of your brand's social media presence.</p>
    
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">
                        <svg width="60" height="60" viewBox="0 0 60 60" fill="none">
                            <rect x="5" y="10" width="50" height="40" rx="4" stroke="#ff8c00" stroke-width="2" fill="none"/>
                            <circle cx="20" cy="25" r="6" stroke="#ff8c00" stroke-width="2" fill="none"/>
                            <path d="M12 40 Q20 35 28 40" stroke="#ff8c00" stroke-width="2" fill="none"/>
                            <circle cx="48" cy="18" r="10" fill="#ff8c00"/>
                            <path d="M45 18 L47 20 L51 16" stroke="white" stroke-width="2" fill="none"/>
                        </svg>
                    </div>
                    <h3 class="service-title">Profile Optimization</h3>
                    <p class="service-text">We ensure that your social media profiles are complete, consistent, and optimized for maximum impact. This includes crafting compelling bios, choosin...</p>
                    <button class="read-more-btn">Read More</button>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">
                        <svg width="60" height="60" viewBox="0 0 60 60" fill="none">
                            <rect x="5" y="10" width="50" height="40" rx="4" stroke="#ff8c00" stroke-width="2" fill="none"/>
                            <circle cx="20" cy="25" r="6" stroke="#ff8c00" stroke-width="2" fill="none"/>
                            <path d="M12 40 Q20 35 28 40" stroke="#ff8c00" stroke-width="2" fill="none"/>
                            <circle cx="48" cy="18" r="10" fill="#ff8c00"/>
                            <path d="M45 18 L47 20 L51 16" stroke="white" stroke-width="2" fill="none"/>
                        </svg>
                    </div>
                    <h3 class="service-title">Content Strategy</h3>
                    <p class="service-text">We create content that resonates with your audience. From posts and videos to infographics and stories, we focus on sharing value-driven content that ...</p>
                    <button class="read-more-btn">Read More</button>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">
                        <svg width="60" height="60" viewBox="0 0 60 60" fill="none">
                            <rect x="5" y="10" width="50" height="40" rx="4" stroke="#ff8c00" stroke-width="2" fill="none"/>
                            <circle cx="20" cy="25" r="6" stroke="#ff8c00" stroke-width="2" fill="none"/>
                            <path d="M12 40 Q20 35 28 40" stroke="#ff8c00" stroke-width="2" fill="none"/>
                            <circle cx="48" cy="18" r="10" fill="#ff8c00"/>
                            <path d="M45 18 L47 20 L51 16" stroke="white" stroke-width="2" fill="none"/>
                        </svg>
                    </div>
                    <h3 class="service-title">Audience Targeting</h3>
                    <p class="service-text">Our team helps you target the right audience based on demographics, interests, behavior, and location to ensure your content reaches those most likely...</p>
                    <button class="read-more-btn">Read More</button>
                </div>
            </div>

            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">
                        <svg width="60" height="60" viewBox="0 0 60 60" fill="none">
                            <rect x="5" y="10" width="50" height="40" rx="4" stroke="#ff8c00" stroke-width="2" fill="none"/>
                            <circle cx="20" cy="25" r="6" stroke="#ff8c00" stroke-width="2" fill="none"/>
                            <path d="M12 40 Q20 35 28 40" stroke="#ff8c00" stroke-width="2" fill="none"/>
                            <circle cx="48" cy="18" r="10" fill="#ff8c00"/>
                            <path d="M45 18 L47 20 L51 16" stroke="white" stroke-width="2" fill="none"/>
                        </svg>
                    </div>
                    <h3 class="service-title">Social Media Campaigns</h3>
                    <p class="service-text">We develop creative campaigns that promote your brand and products, generating buzz and boosting engagement. Whether it's a product launch, conte...</p>
                    <button class="read-more-btn">Read More</button>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">
                        <svg width="60" height="60" viewBox="0 0 60 60" fill="none">
                            <rect x="5" y="10" width="50" height="40" rx="4" stroke="#ff8c00" stroke-width="2" fill="none"/>
                            <circle cx="20" cy="25" r="6" stroke="#ff8c00" stroke-width="2" fill="none"/>
                            <path d="M12 40 Q20 35 28 40" stroke="#ff8c00" stroke-width="2" fill="none"/>
                            <circle cx="48" cy="18" r="10" fill="#ff8c00"/>
                            <path d="M45 18 L47 20 L51 16" stroke="white" stroke-width="2" fill="none"/>
                        </svg>
                    </div>
                    <h3 class="service-title">Community Management</h3>
                    <p class="service-text">Our team handles engagement by responding to comments, messages, and reviews to foster a community around your brand. We build strong relationships th...</p>
                    <button class="read-more-btn">Read More</button>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">
                        <svg width="60" height="60" viewBox="0 0 60 60" fill="none">
                            <rect x="5" y="10" width="50" height="40" rx="4" stroke="#ff8c00" stroke-width="2" fill="none"/>
                            <circle cx="20" cy="25" r="6" stroke="#ff8c00" stroke-width="2" fill="none"/>
                            <path d="M12 40 Q20 35 28 40" stroke="#ff8c00" stroke-width="2" fill="none"/>
                            <circle cx="48" cy="18" r="10" fill="#ff8c00"/>
                            <path d="M45 18 L47 20 L51 16" stroke="white" stroke-width="2" fill="none"/>
                        </svg>
                    </div>
                    <h3 class="service-title">Analytics and Reporting</h3>
                    <p class="service-text">We provide detailed reports on your social media performance. By analyzing metrics such as reach, engagement, and conversion rates, we refine strategi...</p>
                    <button class="read-more-btn">Read More</button>
                </div>
            </div>
            
        </div>
    </div>
</section>

<style>
    .services-section {
        padding: 60px 0;
        background: #ffffff;
    }

    .services-title {
        text-align: center;
        color: #1a1a1a;
        font-size: 2.2rem;
        margin-bottom: 15px;
        font-weight: 700;
        position: relative;
        display: inline-block;
        width: 100%;
    }

    .services-title::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: #ff8c00;
    }

    .services-description {
        text-align: center;
        color: #333;
        font-size: 1rem;
        line-height: 1.7;
        max-width: 1200px;
        margin: 30px auto 50px;
        padding: 0 20px;
    }

    .service-card {
        background: #ffffff;
        border: 2px solid #ff8c00;
        border-radius: 20px;
        padding: 35px 25px;
        text-align: left;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
        min-height: 380px;
    }

    .service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(255, 140, 0, 0.15);
    }

    .service-icon {
        margin-bottom: 20px;
    }

    .service-title {
        color: #1a1a1a;
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .service-text {
        color: #333;
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 25px;
    }

    .read-more-btn {
        background: #ff8c00;
        color: white;
        border: none;
        padding: 12px 35px;
        border-radius: 25px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    .read-more-btn:hover {
        background: #e67e00;
    }

    @media (max-width: 768px) {
        .services-title {
            font-size: 1.8rem;
        }
        
        .services-description {
            font-size: 0.9rem;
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

<section class="get-started-section">
    <h2 class="get-started-title">How to Get Started Today with DigiCommerce Solutions</h2>
    <p class="get-started-description">Getting started with DigiCommerce Solutions is easy! Whether you're a small business or an established enterprise, our team is ready to help you optimize your online presence and boost your digital marketing efforts.</p>
    
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="step-item">
                    <div class="step-number">➔</div>
                    <div class="step-content">
                        <h3 class="step-heading">Contact Us:</h3>
                        <p class="step-text">Reach out to our team via phone or email to schedule a consultation. Let us know your goals and requirements....</p>
                    </div>
                </div>
                
                <div class="step-item">
                    <div class="step-number">➔</div>
                    <div class="step-content">
                        <h3 class="step-heading">Onboarding Process:</h3>
                        <p class="step-text">After understanding your needs, we'll onboard you to our services, providing you with clear timelines and steps to success....</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="step-item">
                    <div class="step-number">➔</div>
                    <div class="step-content">
                        <h3 class="step-heading">Discuss Your Needs:</h3>
                        <p class="step-text">Our experts will discuss your brand, target audience, and marketing objectives. We'll craft a custom strategy tailored to your business....</p>
                    </div>
                </div>
                
                <div class="step-item">
                    <div class="step-number">➔</div>
                    <div class="step-content">
                        <h3 class="step-heading">Execute & Optimize:</h3>
                        <p class="step-text">Once your campaigns or accounts are set up, our team will monitor, optimize, and improve them to ensure maximum effectiveness....</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-3">
            <div class="col-12">
                <div class="step-item-center">
                    <div class="step-number">➔</div>
                    <div class="step-content">
                        <h3 class="step-heading">Ongoing Support:</h3>
                        <p class="step-text">We're here to support you every step of the way. Get regular updates, reports, and recommendations for continuous growth....</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .get-started-section {
        padding: 60px 0;
        background: #ffffff;
    }

    .get-started-title {
        text-align: center;
        color: #1a1a1a;
        font-size: 2rem;
        margin-bottom: 15px;
        font-weight: 700;
        position: relative;
        display: inline-block;
        width: 100%;
    }

    .get-started-title::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: #ff8c00;
    }

    .get-started-description {
        text-align: center;
        color: #333;
        font-size: 1rem;
        line-height: 1.7;
        max-width: 1200px;
        margin: 30px auto 50px;
        padding: 0 20px;
    }

    .step-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 30px;
        gap: 15px;
    }

    .step-item-center {
        display: flex;
        align-items: flex-start;
        justify-content: center;
        gap: 15px;
        max-width: 800px;
        margin: 0 auto;
    }

    .step-number {
        background: #1a1a1a;
        color: white;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        font-weight: 700;
        flex-shrink: 0;
        margin-top: 3px;
    }

    .step-content {
        flex: 1;
    }

    .step-heading {
        color: #1a1a1a;
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 8px;
        display: inline;
    }

    .step-text {
        color: #333;
        font-size: 0.95rem;
        line-height: 1.6;
        margin: 0;
        display: inline;
    }

    @media (max-width: 768px) {
        .get-started-title {
            font-size: 1.6rem;
        }
        
        .get-started-description {
            font-size: 0.9rem;
        }
    }
</style>


<section class="py-5" style="background-color: #fff; border-top: 1px solid #e0e0e0;">
    <div class="container">
        <h3 class="text-center fw-bold mb-3" style="font-size: 1.8rem; color: #1a1a1a;">Your Search for Social Media Optimization Services Ends Here</h3>
        <div class="text-center mb-4">
            <div style="width: 80px; height: 3px; background-color: #ff8c00; margin: 0 auto;"></div>
        </div>
        <p class="text-center mx-auto mb-4" style="max-width: 1100px; font-size: 0.95rem; line-height: 1.7; color: #333;">
            Looking for effective Social Media Optimization (SMO) services that drive results? You've come to the right place. At DigiCommerce Solutions, we specialize in crafting tailored SMO strategies to help your brand grow and engage with the right audience on platforms like Facebook, Instagram, Twitter, LinkedIn, and more. Our expert team optimizes your social media presence, ensuring higher visibility, engagement, and conversions. From profile optimization and content strategy to advanced targeting, campaign management, and analytics, we offer a complete suite of services designed to take your brand to the next level. Let us manage your social media while you focus on what you do best—running your business!
        </p>
        </div>
    </div>
</section>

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


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Like button functionality
            document.querySelectorAll('.btn-like').forEach(button => {
                button.addEventListener('click', function() {
                    this.classList.toggle('active');
                    const icon = this.querySelector('i');
                    if (this.classList.contains('active')) {
                        icon.classList.replace('far', 'fas');
                        const currentLikes = parseInt(this.textContent.match(/\d+/)[0]);
                        this.innerHTML = `<i class="fas fa-heart"></i> ${currentLikes + 1}`;
                    } else {
                        icon.classList.replace('fas', 'far');
                        const currentLikes = parseInt(this.textContent.match(/\d+/)[0]);
                        this.innerHTML = `<i class="far fa-heart"></i> ${currentLikes - 1}`;
                    }
                });
            });

            // Save button functionality
            document.querySelectorAll('.btn-save').forEach(button => {
                button.addEventListener('click', function() {
                    this.classList.toggle('active');
                    const icon = this.querySelector('i');
                    if (this.classList.contains('active')) {
                        icon.classList.replace('far', 'fas');
                        this.innerHTML = '<i class="fas fa-bookmark"></i> Saved';
                    } else {
                        icon.classList.replace('fas', 'far');
                        this.innerHTML = '<i class="far fa-bookmark"></i> Save';
                    }
                });
            });

            // Load more button functionality
            document.querySelector('.btn-load-more').addEventListener('click', function() {
                this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Loading...';
                setTimeout(() => {
                    this.innerHTML = '<i class="fas fa-check mr-2"></i> More Articles Loaded';
                    setTimeout(() => {
                        this.innerHTML = '<i class="fas fa-sync-alt mr-2"></i> Load More Articles';
                    }, 2000);
                }, 1500);
            });
        });
    </script>
    <!-- Page Blog End -->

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