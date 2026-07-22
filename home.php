<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Eventure</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- CDN bootstrap link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>
    <style>
        body h2 {
            font-size: 40px;
            font-family: 'Trebuchet MS';
            font-weight: bold;
        }
        body h3 {
            font-family: 'Trebuchet MS';
            font-weight: bold;
            margin-top: 50px;
        }
        body p {
            font-size: 17px;
        }
        /* @media (max-width: 992px) {
            .navbar .container {
                flex-wrap: nowrap;
                display: flex;
                justify-content: space-between;
            }
            .navbar-collapse {
                flex-grow: 0;
                justify-content: flex-end;
                position: absolute; 
                right: 0; 
                top: 100%; 
                width: 100%; 
                background-color: #fff; 
                z-index: 1000; 
            }
            .navbar .form-inline {
                flex-grow: 1;
                margin-right: 15px;
            }
            .navbar .form-inline .btn {
                margin-left: 10px;
            }
            .navbar-nav {
                flex-direction: column; 
                width: 100%; 
            }
            .navbar-nav .nav-item {
                margin-left: 0; 
                text-align: center; 
            }
        }
        .filter-dropdown {
            display: none;
            position: absolute;
            background-color: white;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            padding: 15px;
            width: 300px;
            top: 50px;
            left: 0;
            z-index: 1000;
        }
        .filter-dropdown h5 {
            font-size: 18px;
            margin-bottom: 10px;
        }
        .filter-dropdown p {
            margin-bottom: 5px;
        } */
        .carousel-item {
            height: 500px;
            background: black;
            color: white;
            position: relative;
            background-position: center;
            background-size: cover;
        }
        .overlay-image {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            top: 0;
            background-position: center;
            background-size: cover;
            opacity: 0.3;
        }
        .carousel-item.center .container {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding-bottom: 100px;
            text-align: center;
        }
        .carousel-item.left .container {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding-bottom: 100px;
            padding-left: 100px;
            text-align: left;
        }
        .carousel-item.left .container p {
            text-align: left;
        }
        .carousel-inner {
            position: relative;
        }
        .service-info {
            background-color: #000000;
            padding: 50px;
            padding-top: 100px;
        }
        .service-item {
            color: white;
            text-align: center;
            margin-bottom: 50px;
        }
        .service-item i {
            color: white;
            font-size: 80px; 
            margin-bottom: 20px;
        }
        .service-item h5 {
            color: white;
            font-size: 20px; 
        }
        .slide p {
            text-align: center;
            padding: 0 50px;
        }
        .slider-container {
            max-width: 1200px;
            margin: auto;
            overflow-x: auto;
            white-space: nowrap;
        }
        .slider-item {
            display: inline-block;
            position: relative;
            width: 300px;
            margin-top: 10px;
            margin-left: 18px;
            margin-right: 18px;
            margin-bottom: 25px;
            transition: transform 0.3s ease-in-out;
        }
        .slider-item img {
            width: 100%;
            border-radius: 0px;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }
        .slider-item img:hover {
            transform: scale(1.05);
            filter: brightness(50%); 
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.7);
        }
        .slider-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            color: rgb(255, 255, 255);
            padding: 10px 20px;
            text-align: center;
            font-size: 30px;
            font-weight: 500;
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
        }
        .slider-item:hover .slider-caption {
            opacity: 1;
        }
        .card {
            transition: box-shadow 0.3s ease;
        }
        .card:hover {
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }
        .about-us-text {
            background-color: #000000;
            padding: 20px 50px;
        }
        .about-section {
            margin-top: 50px;
            padding: 50px 150px;
        }
        .about-section h2 {
            color: white;
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 20px;
        }
        .about-section p {
            line-height: 25px;
            color: white;
        }
        .about-section h2 span {
            color: rgb(0, 195, 195);
            font-style: italic;
            text-decoration: underline;
        }
        .about-section .btn-primary {
            background-color: rgb(0, 195, 195);
            border-radius: 0;
            border: none;
            font-weight: 500;
            margin-bottom: 20px;
            margin-right: 20px;
            
        }
        .about-section .btn-outline-primary {
            background-color: #000000;
            border-color: rgb(0, 195, 195);
            color: rgb(0, 195, 195);
            border-radius: 0;
            font-weight: 500;
            margin-bottom: 20px;
            margin-right: 20px;
        }
        .about-section .btn-outline-primary:hover {
            background-color: rgb(0, 195, 195);
            color: #fff;
        }
        .rounded-circle-custom {
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3); 
            border: 4px solid #fff; 
        }

    /* Media Queries for about us responsiveness */
    @media (max-width: 768px) {
        .about-section {
            padding: 30px 15px;
        }
        .about-us-text {
            padding: 15px;
        }
        .rounded-circle-custom {
            width: 80%; 
            max-width: 500px; 
            margin-bottom: 20px;
            height: auto;
        }
        .about-section .btn-primary,
        .about-section .btn-outline-primary {
            margin-bottom: 10px;
            margin-right: 0;
            display: block;
            width: 100%;
        }
    }
    </style>
</head>
<body>
    <?php
        include("header.html");
    ?>

    <!-- Navigation bar 
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="home.html"><img src="images/logo.png" alt="EventHub Logo" style="height: 40px;"></a>
            <form class="d-flex ms-auto form-inline position-relative">
                <input class="form-control me-2" type="search" placeholder="Search Events" aria-label="Search" id="search-input">
                <button class="btn btn-outline-dark" type="button" id="toggle-filter">Search</button>
                <div id="category-filter" class="filter-dropdown">
                    <h5>Filter by:</h5>
                    <p>Date: <input type="date" class="form-control"></p>
                    <p>Location: <input type="text" class="form-control" placeholder="Enter location"></p>
                    <p>Category:</p>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="category1">
                        <label class="form-check-label" for="category1">Concerts</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="category2">
                        <label class="form-check-label" for="category2">Festivals</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="category3">
                        <label class="form-check-label" for="category3">Workshops</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="category4">
                        <label class="form-check-label" for="category4">Fairs</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="category5">
                        <label class="form-check-label" for="category5">Arts</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="category7">
                        <label class="form-check-label" for="category7">Others</label>
                    </div>
                </div>
            </form>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="home.html">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="event-listings.html">Events</a></li>
                    <li class="nav-item"><a class="nav-link" href="host-events.html">Host Event</a></li>
                    <li class="nav-item"><a class="nav-link" href="register.html">Register</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.html">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="account.html">Profile</a></li>
                </ul>
            </div>
        </div>
    </nav>  Navigation bar -->


    <!-- Carousel -->
    <div id="myCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active center">
                <div class="overlay-image" style="background-image: url('images/slide1.avif');"></div>
                <div class="container">
                    <h2>Join the Excitement Near You</h2>
                    <p style="padding: 10px 0; font-size: 22px;">Become a part of our vibrant community and <br>stay updated with the latest events.</p>
                    <a href="register.php" class="btn btn-lg" style="border-radius: 0%;color: white; border: 2px solid; background-color: rgb(0, 195, 195);">Sign up</a>
                </div>
            </div>
            <div class="carousel-item left">
                <div class="overlay-image" style="background-image: url('images/slide2.avif');"></div>
                <div class="container">
                    <h2>Discover Exciting Events</h2>
                    <p style="padding: 10px 0; font-size: 22px;">Explore concerts, festivals, and more <br>all in one place.</p>
                    <a href="event-listings.php" class="btn btn-lg" style="border-radius: 0%;color: white; border: 2px solid; background-color: rgb(0, 195, 195);">Browse Events</a>
                </div>
            </div>
            <div class="carousel-item center">
                <div class="overlay-image" style="background-image: url('images/slide3.avif');"></div>
                <div class="container">
                    <h2>Host Your Own Event</h2>
                    <p style="padding: 10px 0; font-size: 22px;">Share your passion with others by hosting an event.</p>
                    <a href="host-events.php" class="btn btn-lg" style="border-radius: 0%;color: white; border: 2px solid; background-color: rgb(0, 195, 195);">Host events</a>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div> <!-- Carousel -->
    
    
    <!-- Upcoming events -->
    <div class="album py-5 bg-light">
        <div class="container">
            <h3>Upcoming events -</h3>
            <hr style="margin-bottom: 50px;">
            <div class="row">
                <div class="col-md-4 event">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="images/final.jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">Film Screening</h5>
                            <p class="card-text">Fri, Aug 16 / 6pm - 9pm.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="forgotten.php" class="btn btn-md btn-outline-secondary" role="button">View</a>
                                    <a href="Bookingticket.php" class="btn btn-md btn-outline-secondary" style="border-left: none;">Ticket</a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 event">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="images/travis scott.jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">Circus Maximus</h5>
                            <p class="card-text">Sep 7 - Nov 17</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="events.php" class="btn btn-md btn-outline-secondary">View</a>
                                    <a href="Bookingticket.php" class="btn btn-md btn-outline-secondary" style="border-left: none;">Ticket</a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 event">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="images/download.jpeg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">Lil Baby & Friends Birthday Celebration</h5>
                            <p class="card-text">Wed, Dec 27 / 7 pm </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="#" class="btn btn-md btn-outline-secondary" role="button">View</a>
                                    <a href="Bookingticket.php" class="btn btn-md btn-outline-secondary" style="border-left: none;">Ticket</a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 event">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="images/up-event4.jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">YARD SALE</h5>
                            <p class="card-text">Sun, Aug 25 / 12pm - 6pm</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="#" class="btn btn-md btn-outline-secondary" role="button">View</a>
                                    <a href="Bookingticket.php" class="btn btn-md btn-outline-secondary" style="border-left: none;">Ticket</a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 event">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="images/up-event5.png" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">Singapore Business Expo 2024</h5>
                            <p class="card-text">Aug 16 / 12pm - Aug 17 / 7pm</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="#" class="btn btn-md btn-outline-secondary" role="button">View</a>
                                    <a href="Bookingticket.php" class="btn btn-md btn-outline-secondary" style="border-left: none;">Ticket</a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 event">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="images/up-event6.jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">Khmer Rock'N'Roll 1960's concert</h5>
                            <p class="card-text">Fri, Aug 23 / 7pm - 12am</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="#" class="btn btn-md btn-outline-secondary" role="button">View</a>
                                    <a href="Bookingticket.php" class="btn btn-md btn-outline-secondary" style="border-left: none;">Ticket</a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <a href="event-listings.php" class="btn btn-lg" style="border-radius: 0%;color: rgb(255, 255, 255); border: 2px solid; background-color: rgb(0, 195, 195);">View more</a>
        </div>
    </div> <!-- Upcoming events -->


    <!-- Create events -->
    <div class="bsb-create-2 py-3 bg-light" > 
        <div class="container" style="margin-bottom: 70px; margin-top: 20px;">
        <div class="row justify-content-center"> 
            <div class="col-12 col-lg-10 col-xl-8 col-xxl-7">
            <div class="card border-light-subtle p-4">
                <div class="row gy-3 align-items-center"> 
                <div class="col-md-4">
                    <a href="#!" class="bsb-hover-image d-block rounded overflow-hidden">
                    <img class="img-fluid create-avatar bsb-scale bsb-hover-scale-up" loading="lazy" src="images/concert2.jpg" alt="concert">
                    </a>
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                    <h6 class="card-subtitle mb-2 text-body-secondary">Create Your Events</h6>
                    <h3 class="card-title mb-2">Start Your Event Journey</h3>
                    <p class="card-text mb-3">At Eventure, we make it easy to bring your vision to life. From customizing event details to publishing and promoting, we’ve got you covered.
                        Use the form below to set up your event and make it a success.</p>
                        <a href="host-events.php" class="btn btn-lg" style="border-radius: 0%;color: rgb(255, 255, 255); border: 2px solid; background-color: rgb(0, 195, 195);">Create events!</a>
                    </div>
                </div>
                </div>
            </div>
            </div>
        </div>
        </div>
    </div>
  

    <!-- Brief Info -->
    <div class="container-fluid service-info" >
        <div class="row">
            <div class="col-md-6"> <!-- Top Row -->
                <div class="service-item text-center">
                    <i class="fa fa-users fa-3x"></i> <!-- Icon for users -->
                    <h5><span style="font-size: 35px; font-weight: bold;">10K+</span> <br>Active Users</h5>
                </div>
            </div>
            <div class="col-md-6">
                <div class="service-item text-center">
                    <i class="fa fa-user-tie fa-3x"></i> <!-- Icon for organizers -->
                    <h5><span style="font-size: 35px; font-weight: bold;">4K+</span> <br>Organizers</h5>
                </div>
                </div>
        </div>
        <div class="row mt-4">
            <div class="col-md-6"> <!-- Bottom Row -->
                <div class="service-item text-center">
                    <i class="fa fa-calendar-alt fa-3x"></i> <!-- Icon for events -->
                    <h5><span style="font-size: 35px; font-weight: bold;">20K+</span> <br>Events</h5>
                </div>
            </div>
            <div class="col-md-6">
                <div class="service-item text-center">
                    <i class="fa fa-ticket-alt fa-3x"></i> <!-- Icon for tickets sold -->
                    <h5><span style="font-size: 35px; font-weight: bold;">50K+</span> <br>Tickets Sold</h5>
                </div>
            </div>
        </div>
    </div> <!-- Brief Info -->
    

    <!-- Image Slider -->
    <div class="container-fluid slide">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <h3 class="my-4" style="padding-top: 50px;">Top Locations</h3>
                <p>Discover the most popular destinations in Cambodia. These top locations offer unique 
                experiences for everyone. Explore the events in these top locations and explore the rich 
                culture and breathtaking landscapes.</p>
            </div>
        </div>
        <div class="slider-container">
            <hr>
            <div class="slider-item">
                <img src="images/location1.jpg" alt="Phnom Penh">
                <div class="slider-caption">Phnom Penh</div>
            </div>
            <div class="slider-item">
                <img src="images/location2.jpg" alt="Siem Reap">
                <div class="slider-caption">Siem Reap</div>
            </div>
            <div class="slider-item">
                <img src="images/location3.jpg" alt="Sihanoukville">
                <div class="slider-caption">Sihanoukville</div>
            </div>
            <div class="slider-item">
                <img src="images/location4.jpg" alt="Kep">
                <div class="slider-caption">Kep</div>
            </div>
            <div class="slider-item">
                <img src="images/location5.jpg" alt="Kompot">
                <div class="slider-caption">Kompot</div>
            </div>
            <div class="slider-item">
                <img src="images/location6.jpg" alt="Battambang">
                <div class="slider-caption">Battambang</div>
            </div>
        </div>
    </div> <!-- Image Slider -->


    <!-- About Us -->
    <div class="about-section text-center text-md-start">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <img src="images/gallery.avif" class="img-fluid rounded-circle rounded-circle-custom" alt="event image">
                </div>
                <div class="col-md-1"></div>
                <div class="col-md-7 about-us-text">
                    <h2>About The <span>Eventure</span></h2>
                    <p>Welcome to Eventure, where innovation meets excitement! Join us for a one-of-a-kind experience filled with unforgettable events.</p>
                    <p>At Eventure, we bring together thought leaders and enthusiasts from various industries. Don't miss your chance to be a part of this extraordinary event!</p>
                    <a href="event-listings.php" class="btn btn-primary">View Events</a>
                    <a href="about.php" class="btn btn-outline-primary">Read More</a>
                </div>
            </div>
        </div>
    </div> <!-- About Us -->


    <!-- Frequently Asked Questions-->
    <div class="container-fluid" style="margin-bottom: 70px;">
        <div class="container">
            <div class="row justify-content-md-center">
                <div class="col-12 col-md-10 col-lg-8 col-xl-7 col-xxl-6">
                    <h3 class="text-center" style="margin-bottom: 30px;">Frequently Asked Questions</h3>
                </div>
            </div>
        </div>
        <div class="mb-8">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-11 col-xl-10">
                        <div class="accordion accordion-flush" id="faqAccount">
                            <div class="accordion-item bg-transparent border-top border-bottom py-3">
                                <h2 class="accordion-header" id="faqAccountHeading1">
                                    <button class="accordion-button collapsed bg-transparent fw-bold shadow-none link-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faqAccountCollapse1" aria-expanded="false" aria-controls="faqAccountCollapse1">
                                        What is Eventure?
                                    </button>
                                </h2>
                                <div id="faqAccountCollapse1" class="accordion-collapse collapse" aria-labelledby="faqAccountHeading1">
                                    <div class="accordion-body">
                                        Eventure is your go-to platform for discovering and experiencing a wide range of events, from concerts and workshops to networking sessions and festivals. We connect event organizers with attendees, making it easier for you to find events that match your interests.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-transparent border-bottom py-3">
                                <h2 class="accordion-header" id="faqAccountHeading2">
                                    <button class="accordion-button collapsed bg-transparent fw-bold shadow-none link-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faqAccountCollapse2" aria-expanded="false" aria-controls="faqAccountCollapse2">
                                        Can I host an event on Eventure?
                                    </button>
                                </h2>
                                <div id="faqAccountCollapse2" class="accordion-collapse collapse" aria-labelledby="faqAccountHeading2">
                                    <div class="accordion-body">
                                        Absolutely! Eventure provides a platform for organizers to create and manage their events. Sign up as an organizer, and you can start listing your events, selling tickets, and managing attendees all in one place.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-transparent border-bottom py-3">
                                <h2 class="accordion-header" id="faqAccountHeading3">
                                    <button class="accordion-button collapsed bg-transparent fw-bold shadow-none link-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faqAccountCollapse3" aria-expanded="false" aria-controls="faqAccountCollapse3">
                                        Can I filter events by category?
                                    </button>
                                </h2>
                                <div id="faqAccountCollapse3" class="accordion-collapse collapse" aria-labelledby="faqAccountHeading3">
                                    <div class="accordion-body">
                                        Yes! Eventure allows you to filter events by category (e.g., concerts, festivals, workshops) and location. Use the filter dropdowns on the search page to narrow down your options and find events that match your interests and location.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-transparent border-bottom py-3">
                                <h2 class="accordion-header" id="faqAccountHeading4">
                                    <button class="accordion-button collapsed bg-transparent fw-bold shadow-none link-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faqAccountCollapse4" aria-expanded="false" aria-controls="faqAccountCollapse4">
                                        What types of events can I find on Eventure?
                                    </button>
                                </h2>
                                <div id="faqAccountCollapse4" class="accordion-collapse collapse" aria-labelledby="faqAccountHeading4">
                                    <div class="accordion-body">
                                        Eventure offers a wide range of events including concerts, workshops, conferences, sports events, and more. There’s something for everyone!
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item bg-transparent border-bottom py-3">
                                <h2 class="accordion-header" id="faqAccountHeading5">
                                    <button class="accordion-button collapsed bg-transparent fw-bold shadow-none link-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faqAccountCollapse5" aria-expanded="false" aria-controls="faqAccountCollapse5">
                                        How can I contact Eventure for support?
                                    </button>
                                </h2>
                                <div id="faqAccountCollapse5" class="accordion-collapse collapse" aria-labelledby="faqAccountHeading5">
                                    <div class="accordion-body">
                                        If you need assistance, you can reach out to our customer support team via the "Contact Us" form on the footer of our website. We’re here to help with any questions or concerns you may have about your Eventure experience.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- Frequently Asked Questions-->
    
    
    <?php
        include("footer.html");
    ?>
    <!-- Footer 
    <div class="container-fluid" style="background-color: rgb(205, 205, 205);">
        <div class="container">
            <footer class="py-5">
            <div class="row">
                <div class="col-6 col-md-2 mb-3">
                <h5>About Us</h5>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2"><a href="about.html" class="nav-link p-0 text-body-secondary">Eventure</a></li>
                    <li class="nav-item mb-2"><a href="about.html" class="nav-link p-0 text-body-secondary">Meet our team</a></li>
                    <li class="nav-item mb-2"><a href="about.html" class="nav-link p-0 text-body-secondary">Mission</a></li>
                    <li class="nav-item mb-2"><a href="about.html" class="nav-link p-0 text-body-secondary">History</a></li>
                </ul>
                </div>
        
                <div class="col-6 col-md-2 mb-3">
                <h5>Quick Links</h5>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2"><a href="home.html" class="nav-link p-0 text-body-secondary">Home</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Events</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Create Events</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Log In</a></li>
                    <li class="nav-item mb-2"><a href="about.html" class="nav-link p-0 text-body-secondary">About Us</a></li>
                </ul>
                </div>
        
                <div class="col-6 col-md-2 mb-3">
                <h5>Support</h5>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Help Center</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Terms of Service</a></li>
                    <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Privacy Policy</a></li>
                </ul>
                </div>
        
                <div class="col-md-5 offset-md-1 mb-3">
                <form>
                    <h5>Contact Us</h5>
                    <p>Get in touch with us by giving the messages!</p>
                    <div class="form-group">
                        <label for="exampleInputEmail1" class="visually-hidden">Email address</label>
                        <input type="email" class="form-control" id="exampleInputEmail1" placeholder="Enter email"> <br>
                    </div>
                    <div class="form-group">
                        <label for="exampleFormControlTextarea1" class="visually-hidden">Message</label>
                        <textarea class="form-control" id="exampleFormControlTextarea1" rows="2" style="color: rgb(91, 91, 91);">Leave your message here!</textarea>
                    </div>
                    <button type="submit" class="btn btn-dark" style="margin-top: 10px;">Submit</button>
                </form>
                </div>
            </div>
        
            <div class="d-flex flex-column flex-sm-row justify-content-between py-4 my-4 border-top">
                <p>&copy; 2024 Eventure, Inc. All rights reserved.</p>
                <ul class="list-unstyled d-flex">
                    <li class="ms-3" style="font-size: 30px;"><a class="link-body-emphasis" href="#"><i class="fab fa-twitter"></i></a></li>
                    <li class="ms-3" style="font-size: 30px;"><a class="link-body-emphasis" href="#"><i class="fab fa-instagram"></i></a></li>
                    <li class="ms-3" style="font-size: 30px;"><a class="link-body-emphasis" href="#"><i class="fab fa-facebook"></i></a></li>
                </ul>
            </div>
            </footer>
        </div>
    </div>  Footer -->


    <!-- <script>
        // document.getElementById('search-input').addEventListener('click', function() {
        //     var filterDropdown = document.getElementById('category-filter');
        //     // Toggle the display of the filter dropdown
        //     if (filterDropdown.style.display === 'none' || filterDropdown.style.display === '') {
        //         filterDropdown.style.display = 'block';
        //     } else {
        //         filterDropdown.style.display = 'none';
        //     }
        // });
        // document.addEventListener('click', function(event) {
        //     var filterDropdown = document.getElementById('category-filter');
        //     var searchInput = document.getElementById('search-input');
        //     // Hide the filter dropdown if clicked outside of it
        //     if (!filterDropdown.contains(event.target) && !searchInput.contains(event.target)) {
        //         filterDropdown.style.display = 'none';
        //     }
        // });

        document.addEventListener('DOMContentLoaded', function() {
            // Get the current URL path (e.g., 'home.html')
            var currentPath = window.location.pathname.split('/').pop();

            // Get all nav links
            var navLinks = document.querySelectorAll('.nav-link');

            // Loop through nav links to find the one that matches the current URL path
            navLinks.forEach(function(link) {
                if (link.getAttribute('href') === currentPath) {
                    link.style.fontWeight = 'bold'; // Make the text bold
                    link.style.textDecoration = 'underline';
                    link.style.color = 'rgb(0, 195, 195)'; // Change color (e.g., tomato color)
                    //link.style.backgroundColor = 'lightGray'; // Light background color
                    link.style.borderRadius = '5px'; // Add border radius
                    // link.style.padding = '5px 10px';  Add padding
                }
            });
        });
    </script>  -->
    
</body>
</html>