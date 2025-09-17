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