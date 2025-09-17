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
    /* Website Development Services */
.dev-services {
    background: #fff;
}

.dev-service-card {
    background: #f9f9f9;
    border-radius: 10px;
    padding: 40px 30px;
    height: 100%;
    transition: all 0.3s ease;
    border: 1px solid #eee;
}

.dev-service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    border-color: transparent;
}

.service-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(45deg, #e83e8c, #6f42c1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 25px;
    color: #fff;
    font-size: 30px;
}

.dev-service-card h3 {
    font-size: 22px;
    margin-bottom: 20px;
    color: #222;
}

.dev-service-card ul {
    padding-left: 0;
    list-style: none;
    margin-bottom: 25px;
}

.dev-service-card ul li {
    padding: 8px 0;
    position: relative;
    padding-left: 25px;
    color: #666;
}

.dev-service-card ul li:before {
    content: "\f00c";
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
    position: absolute;
    left: 0;
    color: #e83e8c;
}

.service-link {
    color: #e83e8c;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
}

.service-link i {
    margin-left: 8px;
    font-size: 14px;
    transition: 0.3s;
}

.service-link:hover {
    color: #6f42c1;
}

.service-link:hover i {
    transform: translateX(5px);
}

/* Tech Stack Section */
.tech-stack {
    background: #f9f9f9;
}

.tech-stack h2 span {
    color: #e83e8c;
}

.stack-list {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-top: 30px;
}

.stack-item {
    background: #fff;
    border-radius: 8px;
    padding: 15px 20px;
    display: flex;
    align-items: center;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    transition: 0.3s;
}

.stack-item:hover {
    transform: translateY(-5px);
}

.stack-item img {
    width: 30px;
    height: 30px;
    margin-right: 10px;
}

.stack-item span {
    font-weight: 500;
    color: #333;
}

.security-badge {
    background: #fff;
    border-radius: 10px;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    position: relative;
    overflow: hidden;
    border-top: 4px solid #e83e8c;
}

.badge-icon {
    font-size: 50px;
    color: #e83e8c;
    margin-bottom: 20px;
}

.security-badge h3 {
    font-size: 24px;
    margin-bottom: 15px;
}

.security-badge ul {
    padding-left: 20px;
}

.security-badge ul li {
    padding: 8px 0;
    color: #666;
    position: relative;
}

.security-badge ul li:before {
    content: "";
    position: absolute;
    left: -15px;
    top: 15px;
    width: 6px;
    height: 6px;
    background: #e83e8c;
    border-radius: 50%;
}

/* Responsive */
@media (max-width: 991px) {
    .dev-service-card {
        padding: 30px 20px;
    }
    
    .tech-stack .col-lg-6 {
        margin-bottom: 50px;
    }
}

@media (max-width: 767px) {
    .service-icon {
        width: 60px;
        height: 60px;
        font-size: 25px;
    }
    
    .stack-list {
        justify-content: center;
    }
    
    .security-badge {
        padding: 30px;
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
   <?php include('topbar.php')?>
    <!-- Topbar Section End -->

    <!-- Header Start -->
    <?php include('header.php')?>
	<!-- Header End -->

    <!-- Page Header Start -->
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="wow fadeInUp" data-cursor="-opaque">Website Development</h1>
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
    </div><br><br><br>
    <!-- Page Header End -->

    <!-- Page Blog Start -->
    <!-- Website Development Services Section -->
<section class="dev-services pt-120 pb-90">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center mb-5 wow fadeInUp">
                <h2 class="section-title">Secure <span>Web Development</span></h2>
                <p class="section-subtitle">Building protected digital experiences from the ground up</p>
            </div>
        </div>

        <div class="row">
            <!-- Service 1 -->
            <div class="col-lg-4 col-md-6 wow fadeInUp">
                <div class="dev-service-card">
                    <div class="service-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h3>Security-First Development</h3>
                    <ul>
                        <li>OWASP standards implementation</li>
                        <li>Secure code audits</li>
                        <li>Penetration testing</li>
                        <li>Encrypted data handling</li>
                    </ul>
                    <a href="#" class="service-link">Explore <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                <div class="dev-service-card">
                    <div class="service-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>WordPress Protection</h3>
                    <ul>
                        <li>Malware removal</li>
                        <li>Brute force protection</li>
                        <li>Core file integrity checks</li>
                        <li>Security hardening</li>
                    </ul>
                    <a href="#" class="service-link">Explore <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.4s">
                <div class="dev-service-card">
                    <div class="service-icon">
                        <i class="fas fa-bug"></i>
                    </div>
                    <h3>Vulnerability Patching</h3>
                    <ul>
                        <li>Zero-day exploit protection</li>
                        <li>Dependency updates</li>
                        <li>CVE monitoring</li>
                        <li>Emergency hotfixes</li>
                    </ul>
                    <a href="#" class="service-link">Explore <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section><br><br>

<!-- Tech Stack Section -->
<section class="tech-stack pb-120">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 wow fadeInUp">
                <h2>Our Security-Focused <span>Tech Stack</span></h2>
                <p>We use battle-tested technologies with built-in security features:</p>
                
                <div class="stack-list">
                    <div class="stack-item">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nodejs/nodejs-original.svg" alt="Node.js">
                        <span>Node.js</span>
                    </div>
                    <div class="stack-item">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/react/react-original.svg" alt="React">
                        <span>React</span>
                    </div>
                    <div class="stack-item">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/nginx/nginx-original.svg" alt="NGINX">
                        <span>NGINX</span>
                    </div>
                    <div class="stack-item">
                        <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mongodb/mongodb-original.svg" alt="MongoDB">
                        <span>MongoDB</span>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.2s">
                <div class="security-badge">
                    <div class="badge-icon">
                        <i class="fas fa-shield-virus"></i>
                    </div>
                    <h3>Security Certified</h3>
                    <p>All our projects include:</p>
                    <ul>
                        <li>SSL/TLS encryption</li>
                        <li>DDoS protection</li>
                        <li>OWASP Top 10 compliance</li>
                        <li>Automated vulnerability scanning</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section><br><br><br>
    <!-- Page Blog End -->

    <!-- Main Footer Section Start -->
    <?php include('footer.php')?>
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