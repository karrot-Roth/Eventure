<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - Eventure</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  
  <!-- CDN bootstrap link -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>
  <style>
    h1, h2, h3{
        font-family:'Trebuchet MS';
        font-weight: bold;
    }
    h1 {
        font-size: 40px;
    }
    p {
        font-size: 18px;
    }
   
    .hero-section {
        background: url(images/about\ us.png) no-repeat center center;
        background-size: cover;
        color: white;
        padding: 150px 0;
        text-align: center;
        position: relative;
    }
    .hero-section::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1;
    }
    .hero-section h1, .hero-section p {
        position: relative;
        z-index: 2;
    }
    .box {
        padding: 0 100px;
    }
    .box h3 {
        margin-top: 40px;
    }
    .team h3{
        margin-top: 40px;
    }
    .team-member {
        text-align: center;
    }
    .avatar {
        width: 150px;
        height: 150px;
        background: #ddd;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin: 0 auto;
        font-size: 2rem;
        font-weight: bold;
    }
    .team-member p {
        font-weight: 500;
        margin-top: 10px;
    }
    .contact-section {
        background: #f8f9fa;
        padding: 40px;
        border-radius: 10px;
    }
    .history p {
        padding-right: 50px;
    }
    .history-contact-container {
        background-color: black;
        background: url(images/about\ us.png) no-repeat center center;
        background-size: cover;
        padding: 40px;  
    }
    .history-contact-container .col {
        padding: 20px;
    }
    .contact input, textarea{
        margin-bottom: 5px;
    }
    .why-us {
        margin-top: 25px;
        margin-bottom: 25px;
    }
    .why-us p {
        margin-top: 20px;
        line-height: 28px;
    }
    .why-us h4 {
        margin-top: 15px;
    }
    </style>
</head>
<body>
    <?php
        include("header.html");
    ?>
    

    <!-- Hero Section -->
    <div class="container-fluid hero-section">
        <div class="container">
            <h1>About Us</h1>
            <p class="lead" style="font-size: 23px;">Learn more about our mission, our team, and our journey.</p>
        </div>
    </div> <!-- Hero Section -->


    <!-- Mission and Vision Section -->
    <div class="container my-5">
        <div class="row">
            <div class="col-md-6 box">
                <h3 class="text-center mb-4">Our Mission</h3>
                <hr>
                <p class="text-center">At Eventure, we aim to revolutionize the way people discover and attend events. We provide an innovative platform that connects organizers and attendees in the most enjoyable way possible.</p>
            </div>
            
            <div class="col-md-6 box">
                <h3 class="text-center mb-4">Our Vision</h3>
                <hr>
                <p class="text-center">At Eventure, our vision is to redefine the future of event discovery and participation. We aspire to create a world where every event is effortlessly accessible, deeply engaging, and profoundly impactful.</p>
            </div>
        </div>
    </div> <!-- Mission and Vision Section -->


    <!-- Team Section -->
    <div class="container my-5 team">
        <div class="row">
            <div class="col-md-10 mx-auto">
                <h3 class="text-center mb-4">Our Team</h3>
                <div class="row text-center">
                    <div class="col-md-6 mb-4"> <!-- First Row (2 members) -->
                        <div class="team-member">
                            <div class="avatar">
                            <span>KK</span>
                            </div>
                            <p>Kimsan Kangloem</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="team-member">
                            <div class="avatar">
                            <span>LC</span>
                            </div>
                            <p>Lynol Chiv</p>
                        </div>
                    </div>
            
            
                    <div class="col-md-6 mb-4"> <!-- Second Row (2 members) -->
                        <div class="team-member">
                            <div class="avatar">
                            <span>PK</span>
                            </div>
                            <p>Puthiroth Kong</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="team-member">
                            <div class="avatar">
                            <span>SC</span>
                            </div>
                            <p>Sreytep Chan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- Team Section -->
  

    <!-- History and Feedback Section -->
    <div class="container-fluid history-contact-container">
        <div class="container">
        <div class="row">
            <!-- History Section -->
            <div class="col-md-6 history">
            <h3 class="text-center mb-4" style="margin: 40px;">Our History</h3>
            <p>Eventure was founded in 2024 with the vision of transforming the event industry.<br><br>Our journey began with a small but passionate team dedicated to creating a platform that would make event discovery and management easier for everyone. Over the years, we have grown and evolved, but our commitment to our mission has remained the same. We are proud of the impact we have made and excited for the future of Eventure.</p>
            </div>
  
            <!-- Feedback Section -->
            <div class="col-md-6">
            <div class="contact-section contact">
                <h3 class="text-center mb-4">Give us Feedback!</h3>
                <form>
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" class="form-control" id="name" placeholder="Enter your name">
                </div>
                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" class="form-control" id="email" placeholder="Enter your email">
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea class="form-control" id="message" rows="1" placeholder="Enter your message"></textarea>
                </div>
                <button type="submit" class="btn btn-dark btn-block">Submit</button>
                </form>
            </div>
            </div>
        </div>
        </div>
    </div> <!-- History and Feedback Section -->
  

    <!--Why Us?-->
    <div class="py-3 py-md-5 py-xl-8">
        <div class="container why-us">
            <div class="row gy-3 gy-md-4 gy-lg-0">
                <div class="col-12 col-lg-6">
                    <div class="card bg-light p-3 m-0">
                        <div class="row gy-3 gy-md-0 align-items-md-center">
                            <div class="col-md-5">
                                <img src="images/concert1.jpg" class="img-fluid rounded-start" alt="concert">
                            </div>
                            <div class="col-md-7">
                                <div class="card-body p-0">
                                    <h4>Why Choose Eventure?</h4>
                                    <p>Eventure isn’t just a platform; it’s a community-driven experience that brings people together. We offer a diverse range of events tailored to your interests, ensuring that you always find something exciting and meaningful. Our intuitive interface makes it easy to discover, attend, and even host events, all in one place.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="card bg-light p-3 m-0">
                        <div class="row gy-3 gy-md-0 align-items-md-center">
                            <div class="col-md-5">
                                <img src="images/concert2.jpg" class="img-fluid rounded-start" alt="concert">
                            </div>
                            <div class="col-md-7">
                                <div class="card-body p-0">
                                    <h4>What Makes Us Unique?</h4>
                                    <p>At Eventure, we believe in the power of connection. We go beyond just listing events; we curate experiences that inspire, educate, and entertain. Our team is dedicated to providing a seamless experience, from browsing to booking, so you can focus on enjoying the moments that matter.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!--Why Us?-->

    <?php
        include("footer.html");
    ?>
   

</body>
</html>
