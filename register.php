<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Eventure</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

<link href="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>
    

    <link href="css/signup.css" rel="stylesheet">
</head>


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
                <li class="nav-item"><a class="nav-link" href="home.html">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="event-listings.html">Events</a></li>
                <li class="nav-item"><a class="nav-link" href="host-events.html">Host Event</a></li>
                <li class="nav-item"><a class="nav-link link-body-emphasis active" href="register.html">Register</a></li>
                <li class="nav-item"><a class="nav-link" href="login.html">Login</a></li>
                <li class="nav-item"><a class="nav-link" href="profile.html">Profile</a></li>
            </ul>
        </div>
    </div>
</nav>  Navigation bar -->


    <body>
        <div class="container"> 
            <div class="row"> 
                <div class="col-md-6"> 
                    <div class="card"> 
                        <form onsubmit="event.preventDefault()" class="box"> 
                            <h1>Sign Up</h1> 
                            <p style="color: green;"> Please enter your email and password to sign up!</p> 
                            <input type="text" name="" placeholder="Username"> 
                            <input type="password" name="" placeholder="Password"> 
                            <a style="color: wheat;" href="login.php">log in</a> 
                            <input type="submit" name="" value="Sign Up" href="#"> 
                            <div class="col-md-12"> <ul class="social-network social-circle"> 
                                <li><a href="#" class="icoFacebook" title="Facebook">
                                    <i class="fab fa-facebook-f"></i></a></li> 
                                    <li><a href="#" class="icoTwitter" title="Twitter">
                                        <i class="fab fa-twitter"></i></a></li> 
                                        <li><a href="#" class="icoGoogle" title="Google +">
                                            <i class="fab fa-google-plus"></i>
                                        </a></li> </ul> </div> </form> </div> </div> </div>
</div>
<link href="js/signup.js" rel="stylesheet">
    </body>
</html>