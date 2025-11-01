<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>FLASH CARD | ABOUT ME</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="./index.css" />
    <link rel="stylesheet" href="{{ asset('css/ABOUTME-FLASHCARD.CSS') }}">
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
    <!-- HEADER -->
    <section class="hero">
        <div class="overlay"></div>
        <div class="hero-content">
            <p class="small-text">Welcome Edunity online courses</p>
            <h1>
                <span>Achieving Your Dreams</span><br />Through<span class="highlight">Education</span>
            </h1>
            <p class="desc">
                We are experienced in educational platform for the success of our
                online learning.
            </p>
            <button class="discover-btn">DISCOVER MORE</button>
        </div>
    </section>
    <!-- MAIN -->
    <div class="main">
        <!-- ABOUT US -->
        <div class="main-content">
            <section class="about-section">
                <div class="about-container">
                    <div class="about-images">
                        <img src="../IMG-FLASHCARD/img-student1.png" class="img1" alt="Student with headphones" />
                        <img src="../IMG-FLASHCARD/img-student2.png" class="img2" alt="Students learning" />
                    </div>
                    <div class="about-content">
                        <p class="section-title"><i class="fas fa-book"></i>about us</p>
                        <p class="about-text1">
                            We Are Always Ensure Best Course For Your Learning
                        </p>
                        <p class="about-text">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do
                            eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut
                            enim ad minim veniam, quis nostrud exercitation ullamco laboris
                            nisi.
                        </p>

                        <div class="feature">
                            <div class="icon-box">
                                <img src="../IMG-FLASHCARD/SharingaScreen.png" alt="" />
                            </div>
                            <div class="feature-text">
                                <h4>Sharing A Screen</h4>
                                <p>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed
                                    do tempor incididunt ut labore et dolore magna aliqua.
                                </p>
                            </div>
                        </div>

                        <div class="feature">
                            <div class="icon-box">
                                <img src="../IMG-FLASHCARD/PresenterControl.png" alt="" />
                            </div>
                            <div class="feature-text">
                                <h4>Presenter Control</h4>
                                <p>
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed
                                    do tempor incididunt ut labore et dolore magna aliqua.
                                </p>
                            </div>
                        </div>
                        <button class="btn-admission">ADMISSION NOW</button>
                    </div>
                </div>
            </section>
        </div>
        <!-- OFFTER -->
        <section class="offer-section">
            <div class="offter-overlay">
                <div class="offter-content">
                    <p class="offer-tag">
                        <i class="fas fa-file-alt"></i> are you ready for this offter
                    </p>
                    <p class="highlight">40% offer for very first 100</p>
                    <p class="offter-description">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do
                        eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut
                        enim ad minim veniam, quis nostrud exercitation ullamco laboris
                        nisi.
                    </p>
                    <div class="offter-buttons">
                        <a href="#" class="btn primary">ADMISSION NOW</a>
                        <a href="#" class="btn secondary">OUR COURSES</a>
                    </div>
                </div>
            </div>
        </section>
        <!-- ABOUT SECTION -->
        <section class="about-sectionn">
            <div class="about-content">
                <div class="about-left">
                    <div class="image-grid">
                        <div class="ing-backgr">
                            <img src="../IMG-FLASHCARD/teacher5.png" alt="Teacher" class="img-large" />
                            <div class="card-container">
                                <div class="dots-background"></div>
                                <div class="image-wrapper">
                                    <img src="../IMG-FLASHCARD/Building.png" alt="Building" class="img-small" />
                                </div>
                            </div>
                        </div>
                        <img src="../IMG-FLASHCARD/student1.png" alt="Students" class="img-group" />
                        <div class="experience-circle">
                            <span class="number">8+</span>
                            <div class="text">
                                <p>Years Of</p>
                                <p>Experiences</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="about-right">
                    <button class="tag-button">OUR ABOUT US</button>
                    <h2>Learn & Grow Your Skills<br />From Anywhere</h2>
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do
                        eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut
                        enim ad minim veniam,quis nostrud exercitation ullamco laboris..
                    </p>
                    <div class="features">
                        <div class="feature-box">
                            <h4>FLEXIBLE CLASSNAMEES</h4>
                            <p>
                                Suspendisse ultrice gravida dictum fusce placerat ultricies
                                integer quis auctor elit sed vulputate mi sit.
                            </p>
                        </div>
                        <div class="feature-box">
                            <h4>FLEXIBLE CLASSNAMEES</h4>
                            <p>
                                Suspendisse ultrice gravida dictum fusce placerat ultricies
                                integer quis auctor elit sed vulputate mi sit.
                            </p>
                        </div>
                    </div>
                    <button class="admission-btn">
                        <span>Admission Open</span>
                        <img src="../IMG-FLASHCARD/loadmore.png" alt="Arrow Icon" />
                    </button>
                </div>
            </div>
        </section>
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
                        effectively every day. It
                        <strong>promotes active learning</strong>, convenience, and is
                        suitable for all levels.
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