<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>FLASH CARD | HOME</title>
    <base href="{{asset('')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="./index.css" />
    <link rel="stylesheet" href="{{ asset('css/HOME-FLASHCARD.CSS') }}">
    <link rel="stylesheet" href="{{ asset('IMG-FLASHCARD') }}">
    <link rel="stylesheet" href="{{ asset('css/css-flashcard.css') }}">


</head>

<body>
    <!-- HEADER -->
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
        <div class="background1">
            <img src="../IMG-FLASHCARD/background1.png" alt="" />
        </div>
        <div class="background2">
            <img src="../IMG-FLASHCARD/background2.png" alt="" />
        </div>
        <div class="header-item">
            <div class="main-content">
                <p class="header-item1">SMART FLASHCARD</p>
                <h2 class="header-item2">
                    Upgrade your language skills – learn English daily with flashcards
                    and AI that personalizes your journey.
                </h2>
                <div class="header-button">
                    <button>Start now</button>
                </div>
            </div>
        </div>
    </div>
    <!-- MAIN -->
    <div class="main">
        <!-- ABOUT US -->
        <div class="main-content">
            <div class="main-about-us">
                <div class="img-about-us">
                    <img class="imgconten1" src="../IMG-FLASHCARD/imgconten1.png" alt="" />
                    <div class="img-conten">
                        <img src="../IMG-FLASHCARD/imgconten2.png" alt="" class="imgcontent2" />
                        <img class="imgconten3" src="../IMG-FLASHCARD/imgconten3.png" alt="" />
                    </div>
                </div>
                <div class="text-about-us">
                    <h4 class="text">ABOUT US</h4>
                    <h1 class="text2">
                        Benefit From Our Online Learning Expertise Earn
                    </h1>
                    <h1 class="text1">Professional</h1>
                    <h6 class="text3">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do
                        eiusmod tempor incididunt ut labore
                    </h6>
                    <div class="text-our">
                        <div class="text-our-mission">
                            <div class="our-mission">
                                <h3>OUR MISSION:</h3>
                            </div>
                            <h4 class="text-mission">
                                Suspendisse ultrice gravida dictum fusce placerat ultricies
                                integer quis auctor elit sed vulputate mi sit.
                            </h4>
                        </div>
                        <div class="text-our-vission">
                            <div class="our-vission">
                                <h3>OUR MISSION:</h3>
                            </div>
                            <h4 class="text-vission">
                                Suspendisse ultrice gravida dictum fusce placerat ultricies
                                integer quis auctor elit sed vulputate mi sit.
                            </h4>
                        </div>
                    </div>
                    <button class="admission-btn">
                        <span>Admission Open</span>
                        <img src="../IMG-FLASHCARD/admission.png" alt="Arrow Icon" />
                    </button>
                </div>
            </div>
        </div>
        <!-- STATISTICS -->
        <div class="statis">
            <div class="main-content">
                <div class="main-stat">
                    <div class="circle">
                        <h2 class="stat-number" id="learners">6,879+</h2>
                        <p class="stat-label">Learners & counting</p>
                    </div>
                    <div class="circle">
                        <h2 class="stat-number" id="courses">1,327+</h2>
                        <p class="stat-label">Courses & Video</p>
                    </div>
                    <div class="circle">
                        <h2 class="stat-number" id="certified">1,359+</h2>
                        <p class="stat-label">Certified Students</p>
                    </div>
                    <div class="circle">
                        <h2 class="stat-number" id="enrolls">1,557+</h2>
                        <p class="stat-label">Registered Enrolls</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- TESTIMONIALS -->
        <section class="testimonials">
            <div class="main-content">
                <div class="section-subtitle-img">
                    <img src="../IMG-FLASHCARD/subtitle.png" alt="subtitle" />
                    <p class="section-subtitle">TESTIMONIAL</p>
                </div>
                <h2 class="section-title">What Parents Say</h2>

                <div class="testimonial-container">
                    <div class="testimonial-card">
                        <div class="stars">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <p class="testimonial-text">
                            “Lorem ipsum dolor sit amet, elit, sed do eiusmod tempor
                            incididunt ut labore et dolore magna aliqua. Orci nulla
                            pellentesque dignissim enim. Amet consectetur adipiscing”
                        </p>
                        <div class="testimonial-author">
                            <img src="../IMG-FLASHCARD/kathysullivan.png" alt="kathy Sullivan" />
                            <div>
                                <p class="author-name">Kathy Sullivan</p>
                                <p class="author-role">CEO at ordian it</p>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-card">
                        <div class="stars">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <p class="testimonial-text">
                            “Lorem ipsum dolor sit amet, elit, sed do eiusmod tempor
                            incididunt ut labore et dolore magna aliqua. Orci nulla
                            pellentesque dignissim enim. Amet consectetur adipiscing”
                        </p>
                        <div class="testimonial-author">
                            <img src="../IMG-FLASHCARD/ElsieStroud.png" alt="Elsie Stroud" />
                            <div>
                                <p class="author-name">Elsie Stroud</p>
                                <p class="author-role">CEO at Edwards</p>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial-card">
                        <div class="stars">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <p class="testimonial-text">
                            “Lorem ipsum dolor sit amet, elit, sed do eiusmod tempor
                            incididunt ut labore et dolore magna aliqua. Orci nulla
                            pellentesque dignissim enim. Amet consectetur adipiscing”
                        </p>
                        <div class="testimonial-author">
                            <img src="../IMG-FLASHCARD/kathysullivan.png" alt="kathy Sullivan" />
                            <div>
                                <p class="author-name">Kathy Sullivan</p>
                                <p class="author-role">CEO at ordian it</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- SPEECH -->
        <div class="speech-main">
            <div class="main-content">
                <div class="speech-container">
                    <div class="speech-image">
                        <img src="../IMG-FLASHCARD/student.png" alt="Student Image" />
                    </div>
                    <div class="speech-content">
                        <div class="quote-mark">❝</div>
                        <p class="speech-text" id="speech-text">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do
                            eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut
                            enim ad minim veniam, quis nostrud exercitation ullamco laboris
                            nisi ut aliquipLorem ipsum dolor sit amet, consectetur
                            adipiscing elit.
                        </p>
                        <div class="speech-user">
                            <img src="../IMG-FLASHCARD/avata-student.png" alt="Gloria Burnett" class="avatar" />
                            <div class="user-info">
                                <h4 id="speech-name">Gloria Burnett</h4>
                                <p id="speech-title">Software Developer</p>
                            </div>
                        </div>
                        <div class="speech-dots">
                            <span class="dot"></span>
                            <span class="dot active"></span>
                            <span class="dot"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- COURSE -->
        <div class="main-content">
            <div class="course-container">
                <div class="course-card">
                    <div class="icon">
                        <img src="../IMG-FLASHCARD/abc.png" alt="ABC Icon" />
                    </div>
                    <p class="courses-title">START COURSE</p>
                    <p class="description" id="desc1">
                        Duis aute irure dolor reprehenderit in voluptate velit esse cillum
                        dolore fugiat nulla pariatur. Excepteur
                    </p>
                </div>
                <div class="course-card course-active">
                    <div class="icon">
                        <img src="../IMG-FLASHCARD/expertteacher.png" alt="Teacher Icon" />
                    </div>
                    <p class="courses-title">EXPERT TEACHERS</p>
                    <p class="course-description" id="desc2">
                        Duis aute irure dolor reprehenderit in voluptate velit esse cillum
                        dolore fugiat nulla pariatur. Excepteur
                    </p>
                </div>
                <div class="course-card">
                    <div class="icon">
                        <img src="../IMG-FLASHCARD/STRATEGI LOCATION.png" alt="Location Icon" />
                    </div>
                    <p class="courses-title">STRATEGI LOCATION</p>
                    <p class="course-description" id="desc3">
                        Duis aute irure dolor reprehenderit in voluptate velit esse cillum
                        dolore fugiat nulla pariatur. Excepteur
                    </p>
                </div>
            </div>
        </div>
        <!-- COURSE STUDENT -->
        <div class="main-content">
            <section class="course-student-section">
                <div class="course-title">
                    <div class="section-student-title">
                        <span class="top-label">Top Popular Course</span>
                        <p>Edunity Course Student Can Join With Us.</p>
                    </div>
                    <div class="load-more">
                        <a href="#" class="load-more-btn">Load More Course →</a>
                    </div>
                </div>

                <div class="course-student-grid">
                    <div class="course-student-card">
                        <div class="course-student-img">
                            <img src="../IMG-FLASHCARD/course-student.jpg" alt="Course Image" />
                            <span class="course-student-category">Digital Marketing</span>
                        </div>

                        <div class="course-student-info">
                            <div class="course-student-rating">
                                <div class="starss">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </div>
                                <span class="rating-number">4.5k</span>
                                <span class="price-student">$50.00</span>
                            </div>

                            <p class="course-student-title">
                                It Statistics Data Science And Business Analysis
                            </p>
                        </div>
                        <div class="course-student-meta">
                            <span class="course-icon"><i class="fa-solid fa-book"></i> Lesson 10</span>
                            <span class="course-icon"><i class="fa-solid fa-clock"></i> 19h 30m</span>
                            <span class="course-icon"><i class="fa-solid fa-user"></i> Students 20+</span>
                        </div>

                        <div class="course-student-footer">
                            <img src="../IMG-FLASHCARD/icon-student.png" alt="Instructor" class="instructor-avatar" />
                            <a href="#" class="enroll-btn">Enroll →</a>
                        </div>
                    </div>

                    <div class="course-student-card">
                        <div class="course-student-img">
                            <img src="../IMG-FLASHCARD/course-student.jpg" alt="Course Image" />
                            <span class="course-student-category">Digital Marketing</span>
                        </div>

                        <div class="course-student-info">
                            <div class="course-student-rating">
                                <div class="starss">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </div>
                                <span class="rating-number">4.5k</span>
                                <span class="price-student">$50.00</span>
                            </div>

                            <p class="course-student-title">
                                It Statistics Data Science And Business Analysis
                            </p>
                        </div>
                        <div class="course-student-meta">
                            <span class="course-icon"><i class="fa-solid fa-book"></i> Lesson 10</span>
                            <span class="course-icon"><i class="fa-solid fa-clock"></i> 19h 30m</span>
                            <span class="course-icon"><i class="fa-solid fa-user"></i> Students 20+</span>
                        </div>

                        <div class="course-student-footer">
                            <img src="../IMG-FLASHCARD/icon-student.png" alt="Instructor" class="instructor-avatar" />
                            <a href="#" class="enroll-btn">Enroll →</a>
                        </div>
                    </div>

                    <div class="course-student-card">
                        <div class="course-student-img">
                            <img src="../IMG-FLASHCARD/course-student.jpg" alt="Course Image" />
                            <span class="course-student-category">Digital Marketing</span>
                        </div>

                        <div class="course-student-info">
                            <div class="course-student-rating">
                                <div class="starss">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </div>
                                <span class="rating-number">4.5k</span>
                                <span class="price-student">$50.00</span>
                            </div>

                            <p class="course-student-title">
                                It Statistics Data Science And Business Analysis
                            </p>
                        </div>
                        <div class="course-student-meta">
                            <span class="course-icon"><i class="fa-solid fa-book"></i> Lesson 10</span>
                            <span class="course-icon"><i class="fa-solid fa-clock"></i> 19h 30m</span>
                            <span class="course-icon"><i class="fa-solid fa-user"></i> Students 20+</span>
                        </div>

                        <div class="course-student-footer">
                            <img src="../IMG-FLASHCARD/icon-student.png" alt="Instructor" class="instructor-avatar" />
                            <a href="#" class="enroll-btn">Enroll →</a>
                        </div>
                    </div>

                    <div class="course-student-card">
                        <div class="course-student-img">
                            <img src="../IMG-FLASHCARD/course-student.jpg" alt="Course Image" />
                            <span class="course-student-category">Digital Marketing</span>
                        </div>

                        <div class="course-student-info">
                            <div class="course-student-rating">
                                <div class="starss">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </div>
                                <span class="rating-number">4.5k</span>
                                <span class="price-student">$50.00</span>
                            </div>

                            <p class="course-student-title">
                                It Statistics Data Science And Business Analysis
                            </p>
                        </div>
                        <div class="course-student-meta">
                            <span class="course-icon"><i class="fa-solid fa-book"></i> Lesson 10</span>
                            <span class="course-icon"><i class="fa-solid fa-clock"></i> 19h 30m</span>
                            <span class="course-icon"><i class="fa-solid fa-user"></i> Students 20+</span>
                        </div>

                        <div class="course-student-footer">
                            <img src="../IMG-FLASHCARD/icon-student.png" alt="Instructor" class="instructor-avatar" />
                            <a href="#" class="enroll-btn">Enroll →</a>
                        </div>
                    </div>
                </div>
                <div class="course-student-grid">
                    <div class="course-student-card">
                        <div class="course-student-img">
                            <img src="../IMG-FLASHCARD/course-student.jpg" alt="Course Image" />
                            <span class="course-student-category">Digital Marketing</span>
                        </div>

                        <div class="course-student-info">
                            <div class="course-student-rating">
                                <div class="starss">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </div>
                                <span class="rating-number">4.5k</span>
                                <span class="price-student">$50.00</span>
                            </div>

                            <p class="course-student-title">
                                It Statistics Data Science And Business Analysis
                            </p>
                        </div>
                        <div class="course-student-meta">
                            <span class="course-icon"><i class="fa-solid fa-book"></i> Lesson 10</span>
                            <span class="course-icon"><i class="fa-solid fa-clock"></i> 19h 30m</span>
                            <span class="course-icon"><i class="fa-solid fa-user"></i> Students 20+</span>
                        </div>

                        <div class="course-student-footer">
                            <img src="../IMG-FLASHCARD/icon-student.png" alt="Instructor" class="instructor-avatar" />
                            <a href="#" class="enroll-btn">Enroll →</a>
                        </div>
                    </div>

                    <div class="course-student-card">
                        <div class="course-student-img">
                            <img src="../IMG-FLASHCARD/course-student.jpg" alt="Course Image" />
                            <span class="course-student-category">Digital Marketing</span>
                        </div>

                        <div class="course-student-info">
                            <div class="course-student-rating">
                                <div class="starss">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </div>
                                <span class="rating-number">4.5k</span>
                                <span class="price-student">$50.00</span>
                            </div>

                            <p class="course-student-title">
                                It Statistics Data Science And Business Analysis
                            </p>
                        </div>
                        <div class="course-student-meta">
                            <span class="course-icon"><i class="fa-solid fa-book"></i> Lesson 10</span>
                            <span class="course-icon"><i class="fa-solid fa-clock"></i> 19h 30m</span>
                            <span class="course-icon"><i class="fa-solid fa-user"></i> Students 20+</span>
                        </div>

                        <div class="course-student-footer">
                            <img src="../IMG-FLASHCARD/icon-student.png" alt="Instructor" class="instructor-avatar" />
                            <a href="#" class="enroll-btn">Enroll →</a>
                        </div>
                    </div>

                    <div class="course-student-card">
                        <div class="course-student-img">
                            <img src="../IMG-FLASHCARD/course-student.jpg" alt="Course Image" />
                            <span class="course-student-category">Digital Marketing</span>
                        </div>

                        <div class="course-student-info">
                            <div class="course-student-rating">
                                <div class="starss">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </div>
                                <span class="rating-number">4.5k</span>
                                <span class="price-student">$50.00</span>
                            </div>

                            <p class="course-student-title">
                                It Statistics Data Science And Business Analysis
                            </p>
                        </div>
                        <div class="course-student-meta">
                            <span class="course-icon"><i class="fa-solid fa-book"></i> Lesson 10</span>
                            <span class="course-icon"><i class="fa-solid fa-clock"></i> 19h 30m</span>
                            <span class="course-icon"><i class="fa-solid fa-user"></i> Students 20+</span>
                        </div>

                        <div class="course-student-footer">
                            <img src="../IMG-FLASHCARD/icon-student.png" alt="Instructor" class="instructor-avatar" />
                            <a href="#" class="enroll-btn">Enroll →</a>
                        </div>
                    </div>

                    <div class="course-student-card">
                        <div class="course-student-img">
                            <img src="../IMG-FLASHCARD/course-student.jpg" alt="Course Image" />
                            <span class="course-student-category">Digital Marketing</span>
                        </div>

                        <div class="course-student-info">
                            <div class="course-student-rating">
                                <div class="starss">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </div>
                                <span class="rating-number">4.5k</span>
                                <span class="price-student">$50.00</span>
                            </div>

                            <p class="course-student-title">
                                It Statistics Data Science And Business Analysis
                            </p>
                        </div>
                        <div class="course-student-meta">
                            <span class="course-icon"><i class="fa-solid fa-book"></i> Lesson 10</span>
                            <span class="course-icon"><i class="fa-solid fa-clock"></i> 19h 30m</span>
                            <span class="course-icon"><i class="fa-solid fa-user"></i> Students 20+</span>
                        </div>

                        <div class="course-student-footer">
                            <img src="../IMG-FLASHCARD/icon-student.png" alt="Instructor" class="instructor-avatar" />
                            <a href="#" class="enroll-btn">Enroll →</a>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <!-- instructor -->
        <section class="instructor-section">
            <div class="main-content">
                <h5 class="sub-title">TEACHER</h5>
                <h2 class="main-title">Meet Our Expert Instructor</h2>

                <div class="instructor-grid">
                    <div class="card">
                        <img src="../IMG-FLASHCARD/teacher1.png" alt="Nathan Allen" />
                        <div class="card-content">
                            <div class="share-btn">
                                <i class="fa-solid fa-share-nodes"></i>
                            </div>
                            <h3>NATHAN ALLEN</h3>
                            <p>Teacher</p>
                        </div>
                    </div>

                    <div class="card">
                        <img src="../IMG-FLASHCARD/teacher2.png" alt="Esther Boyd" />
                        <div class="card-content">
                            <div class="share-btn">
                                <i class="fa-solid fa-share-nodes"></i>
                            </div>
                            <h3>ESTHER BOYD</h3>
                            <p>Teacher</p>
                        </div>
                    </div>

                    <div class="card">
                        <img src="../IMG-FLASHCARD/teacher3.png" alt="Jamie Keller" />
                        <div class="card-content">
                            <div class="share-btn">
                                <i class="fa-solid fa-share-nodes"></i>
                            </div>
                            <h3>JAMIE KELLER</h3>
                            <p>Teacher</p>
                        </div>
                    </div>

                    <div class="card">
                        <img src="../IMG-FLASHCARD/teacher4.png" alt="Jesus Pendley" />
                        <div class="card-content">
                            <div class="share-btn">
                                <i class="fa-solid fa-share-nodes"></i>
                            </div>
                            <h3>JESUS PENDLEY</h3>
                            <p>Teacher</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--  -->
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
                    <p>+0913-705-3875</p>
                    <p>
                        <a href="mailto:ElizabethJ@jourrapide.com">ElizabethJ@jourrapide.com</a>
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

<script src="./index.js"></script>
<script src="../nav.js"></script>

</html>