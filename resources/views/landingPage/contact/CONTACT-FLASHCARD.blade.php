<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>FLASH CARD | CONTACT</title>
    <link rel="stylesheet" href="index.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="../CSS-FLASHCARD/css-flashcard.css" />
    <link rel="stylesheet" href="{{ asset('css/CONTACT-FLASHCARD.CSS') }}">
    <link rel="stylesheet" href="{{ asset('IMG-FLASHCARD') }}">
    <link rel="stylesheet" href="{{ asset('css/css-flashcard.css') }}">
</head>

<body>
    <!-- NAVBAR -->
    <div class="header">
        <div class="main-content">
            <div class="header-navbar">
                <img class="logo1" src="../IMG-FLASHCARD/logo1.png" alt="" />
                <a href="{{ url('/') }}">HOME</a>
                <a href="{{ url('/about') }}">ABOUT ME</a>
                <a href="{{ url('/contact') }}">CONTACT</a>
                <a href="{{ url('/signin') }}">SIGN IN</a>
                <a href="{{ url('/signup') }}">SIGN UP</a>
            </div>
        </div>
    </div>
    <!--  -->
    <div class="main">
        <div class="main-content">
            <section class="contact-section">
                <div class="container">
                    <h2>Contact us</h2>
                    <p>
                        Suspendisse ultrice gravida dictum fusce placerat Suspendisse
                        ultrice gravida dictum fusce placerat ultricies integerSuspendisse
                        ultrice gravida dictum fusce placerat ultricies integer ultricies
                        integer.
                    </p>

                    <div class="contact-wrapper">
                        <div class="contact-info">
                            <img src="../IMG-FLASHCARD/contact-map.png" class="map-img" alt="Map" />

                            <div class="info-box">
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <strong>Our Address</strong><br />
                                    1564 Goosetown Drive<br />
                                    Matthews, NC 28105
                                </div>
                            </div>

                            <div class="info-box">
                                <i class="fas fa-clock"></i>
                                <div>
                                    <strong>Hours Of Operation</strong><br />
                                    Mon - Fri: 9.00am to 5.00pm<br />
                                    [2nd Sat Holiday]
                                </div>
                            </div>

                            <div class="info-box">
                                <i class="fas fa-phone-alt"></i>
                                <div>
                                    <strong>Contact</strong><br />
                                    +99- 36595-4565<br />
                                    supportyou@info.com
                                </div>
                            </div>
                        </div>

                        <form class="contact-form">
                            <label>Name<span class="required">*</span><input type="text" placeholder="Name"
                                    required /></label>
                            <label>Email Address<span class="required">*</span><input type="email" placeholder="Email"
                                    required /></label>
                            <label>Phone<span class="required">*</span><input type="tel" placeholder="Phone"
                                    required /></label>
                            <label>Subject<span class="required">*</span><input type="text" placeholder="Subject"
                                    required /></label>
                            <label>Message<textarea placeholder="Message"></textarea>
                            </label>
                            <div class="contact-form-internet">
                                <div class="contact-form-icon">
                                    <div class="icon-contact">
                                        <i class="fa-brands fa-facebook-f icon"></i>
                                    </div>
                                    <div class="icon-contact">
                                        <i class="fa-brands fa-instagram icon"></i>
                                    </div>
                                    <div class="icon-contact">
                                        <i class="fa-brands fa-pinterest-p icon"></i>
                                    </div>
                                    <div class="icon-contact">
                                        <i class="fa-brands fa-twitter icon"></i>
                                    </div>
                                </div>
                                <button type="submit">Send</button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </div>
        <!-- FOOTER -->
        <footer class="footer">
            <div class="footer-container">
                <div class="footer-logo">
                    <div class="logo-footer">
                        <img src="../IMG-FLASHCARD/logo-footer.png" alt="Smart Flashcard Logo" />
                        <h2>Smart Flashcard</h2>
                    </div>
                    <p>
                        Smart Flashcard is an intelligent English learning platform
                        integrated with AI, helping you memorize vocabulary more
                        effectively every day. It promotes active learning, convenience,
                        and is suitable for all levels.
                    </p>
                </div>

                <div class="footer-column">
                    <h4>Company</h4>
                    <ul>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">How to work?</a></li>
                        <li><a href="#">Populer Course</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Service</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h4>Courses</h4>
                    <ul>
                        <li><a href="#">Categories</a></li>
                        <li><a href="#">Offline Course</a></li>
                        <li><a href="#">Vidio Course</a></li>
                        <li><a href="#">Workshops</a></li>
                        <li><a href="#">Live Classes</a></li>
                        <li><a href="#">Free Courses</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h4>Support</h4>
                    <ul>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Career</a></li>
                        <li><a href="#">Privacy</a></li>
                        <li><a href="#">Community</a></li>
                        <li><a href="#">Feedback</a></li>
                        <li><a href="#">Security</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h4>Contac Info</h4>
                    <p>+0867-605-357</p>
                    <p>
                        <a href="mailto:vothuongb5k@gmail.com">vothuongb5k@gmail.com</a>
                    </p>
                    <p>
                        <a href="#">4808 Skinner Hollow Road,<br />Days Creek, OR 97429</a>
                    </p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>Smart Flashcard All Right Reserved, 2022</p>
            </div>
        </footer>
    </div>
</body>
<script src="../nav.js"></script>

</html>