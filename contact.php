<?php 
include('csslinks.php');
?>
<style>
    /* Certification Section Styles */
.certification-section {
    background-color: #fff;
    padding: 80px 0;
}

.certification-box {
    background: #fff;
    border-radius: 10px;
    padding: 20px;
    transition: all 0.3s ease;
    height: 100%;
    box-shadow: 0 0 20px rgba(0,0,0,0.05);
    margin-bottom: 30px;
}

.certification-box:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.certificate-img {
    margin-bottom: 20px;
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.certificate-img img {
    max-width: 100%;
    max-height: 180px;
}

.certification-box h3 {
    font-size: 18px;
    margin-top: 20px;
    font-weight: 600;
    color: #333;
    text-align: center;
}
</style>
<body>

    <!-- Preloader Start -->
	<!-- <div class="preloader">
		<div class="loading-container">
			<div class="loading"></div>
			<div id="loading-icon"><img src="images/loader.svg" alt=""></div>
		</div>
	</div> -->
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
                        <h1 class="wow fadeInUp" data-cursor="-opaque">Contact us</h1>
                        <nav class="wow fadeInUp" data-wow-delay="0.2s">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index-2.html">home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">contact us</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Page Contact Us Start -->
    <div class="page-contact-us">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <!-- <h3 class="wow fadeInUp">contact us</h3> -->
                         <!-- <h3>contact us</h3> -->
                        <h2 class="wow fadeInUp" data-wow-delay="0.2s" data-cursor="-opaque">Do you have questions? <span>ask us anytime</span></h2>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Contact Box Start -->
                    <div class="page-contact-box parallaxie">
                        <!-- Contact Info List Start -->
                        <div class="contact-info-list">
                            <!-- Contact Info Item Start -->
                            <div class="contact-info-item wow fadeInUp">
                                <div class="icon-box">
                                    <img src="images/icon-phone-accent.svg" alt="">
                                </div>
                                <div class="contact-info-content">
                                    <h3>contact us</h3>
                                    <p><a href="tel:+91123456789">+91-7011381113</a></p>
                                    <!-- <p><a href="tel:+91123456789">+91-123 456 </a></p> -->
                                </div>
                            </div>
                            <!-- Contact Info Item End -->

                            <!-- Contact Info Item Start -->
                            <div class="contact-info-item wow fadeInUp" data-wow-delay="0.2s">
                                <div class="icon-box">
                                    <img src="images/icon-mail-accent.svg" alt="">
                                </div>
                                <div class="contact-info-content">
                                    <h3>e-mail us</h3>
                                    <p><a href="mailto:infodomainname@gmail.com">info@easytoonline.com</a></p>
                                    <!-- <p><a href="mailto:domainname@gmail.com">domainname@gmail.com</a></p> -->
                                </div>
                            </div>
                            <!-- Contact Info Item End -->

                            <!-- Contact Info Item Start -->
                            <div class="contact-info-item wow fadeInUp" data-wow-delay="0.4s">
                                <div class="icon-box">
                                    <img src="images/icon-location.svg" alt="">
                                </div>
                                <div class="contact-info-content">
                                    <h3>our location</h3>
                                    <p>214, Baba Farid Puri, 26 Block, West Patel Nagar, Patel Nagar, New Delhi, Delhi, 110008</p>
                                </div>
                            </div>
                            <!-- Contact Info Item End -->
                        </div>
                        <!-- Contact Info List End -->

                        <div class="contact-us-form">
                            <!-- Section Title Start -->
                            <div class="section-title dark-section wow fadeInUp">
                                <h2 class="wow fadeInUp" data-cursor="-opaque">Get in touch with us</h2>
                            </div>
                            <!-- Section Title End -->

                            <div class="member-contact-form contact-form">
                                <form id="contactForm" action="#" method="POST" data-toggle="validator" class="wow fadeInUp" data-wow-delay="0.2s">
                                    <div class="row">                                
                                        <div class="form-group col-md-6 mb-4">
                                            <input type="text" name="fname" class="form-control" id="fname" placeholder="First name" required>
                                            <div class="help-block with-errors"></div>
                                        </div>
        
                                        <div class="form-group col-md-6 mb-4">
                                            <input type="text" name="lname" class="form-control" id="lname" placeholder="Last name" required>
                                            <div class="help-block with-errors"></div>
                                        </div>
        
                                        <div class="form-group col-md-6 mb-4">
                                            <input type="text" name="phone" class="form-control" id="phone" placeholder="Enter Your Phone No." required>
                                            <div class="help-block with-errors"></div>
                                        </div>
        
                                        <div class="form-group col-md-6 mb-4">
                                            <input type="email" name ="email" class="form-control" id="email" placeholder="Enter Your E-mail" required>
                                            <div class="help-block with-errors"></div>
                                        </div>
        
                                        <div class="form-group col-md-12 mb-5">
                                            <textarea name="message" class="form-control" id="message" rows="4" placeholder="Write Message"></textarea>
                                            <div class="help-block with-errors"></div>
                                        </div>
        
                                        <div class="col-md-12">
                                            <button type="submit" class="btn-default btn-highlighted"><span>submit message</span></button>
                                            <div id="msgSubmit" class="h3 hidden"></div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- Page Contact Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Contact Us End -->
     <!-- Page Contact Us End -->

<!-- Certification Section Start -->
<div class="certification-section" style="padding: 50px 0;">
    <div class="container">
        <div class="row section-row">
            <div class="col-lg-12">
                <!-- Section Title Start -->
                <div class="section-title">
                    <h2 class="wow fadeInUp" data-wow-delay="0.2s" data-cursor="-opaque">CERTIFICATION</h2>
                </div>
                <!-- Section Title End -->
            </div>
        </div>

        <div class="row">
            <!-- Amazon Sponsored Ads Certification -->
            <div class="col-md-3 certification-item wow fadeInUp">
                <div class="certification-box text-center">
                    <div class="certificate-img">
                        <img src="images/certifications/sponsored-ads.png" alt="Amazon Sponsored Ads Certification">
                    </div>
                    <h3>Amazon Sponsored Ads Certification</h3>
                </div>
            </div>

            <!-- Amazon Advertising Foundations -->
            <div class="col-md-3 certification-item wow fadeInUp" data-wow-delay="0.2s">
                <div class="certification-box text-center">
                    <div class="certificate-img">
                        <img src="images/certifications/advertising-foundations.png" alt="Amazon Advertising Foundations">
                    </div>
                    <h3>Amazon Advertising Foundations</h3>
                </div>
            </div>

            <!-- Amazon Ads Retail Certification -->
            <div class="col-md-3 certification-item wow fadeInUp" data-wow-delay="0.4s">
                <div class="certification-box text-center">
                    <div class="certificate-img">
                        <img src="images/certifications/ads-retail.png" alt="Amazon Ads Retail Certification">
                    </div>
                    <h3>Amazon Ads Retail Certification</h3>
                </div>
            </div>

            <!-- Amazon Ads Advanced Retail Certification -->
            <div class="col-md-3 certification-item wow fadeInUp" data-wow-delay="0.6s">
                <div class="certification-box text-center">
                    <div class="certificate-img">
                        <img src="images/certifications/advanced-retail.png" alt="Amazon Ads Advanced Retail Certification">
                    </div>
                    <h3>Amazon Ads Advanced Retail Certification</h3>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Certification Section End -->

<!-- Google Map Section Start -->

    <!-- Google Map Section Start -->
    <div class="google-map-section" style="width: 100%; height: 400px; margin: 20px 0; padding: 0 3%; box-sizing: border-box;">
    <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3501.715426058689!2d77.16324731508312!3d28.63799398241473!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d033d0a6f1a2b%3A0x214114b5f8f7f1f1!2sWest%20Patel%20Nagar%2C%20Patel%20Nagar%2C%20New%20Delhi%2C%20Delhi%20110008!5e0!3m2!1sen!2sin!4v1620000000000!5m2!1sen!2sin" 
        width="100%" 
        height="100%" 
        style="border:0; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);" 
        allowfullscreen="" 
        loading="lazy">
    </iframe>
</div>
    <!-- Google Map Section End -->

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

<!-- Mirrored from html.awaikenthemes.com/proshield/contact.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 22 Mar 2025 01:59:46 GMT -->
</html>