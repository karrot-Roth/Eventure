<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Eventure</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <link href="css/profile.css" rel="stylesheet">
    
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
                  <li class="nav-item"><a class="nav-link" href="home.html">Home</a></li>
                  <li class="nav-item"><a class="nav-link" href="event-listings.html">Events</a></li>
                  <li class="nav-item"><a class="nav-link" href="host-events.html">Host Event</a></li>
                  <li class="nav-item"><a class="nav-link" href="register.html">Register</a></li>
                  <li class="nav-item"><a class="nav-link" href="login.html">Login</a></li>
                  <li class="nav-item"><a class="nav-link link-body-emphasis active" href="profile.html">Profile</a></li>
               </ul>
         </div>
      </div>
   </nav>  Navigation bar -->

   <div class="container">
      <div class="row">
         <div class="col-md-12">
            <div id="content" class="content content-full-width">
               <!-- begin profile -->
               <div class="profile">
                  <div class="profile-header">
                     <!-- BEGIN profile-header-cover -->
                     <div class="profile-header-cover"></div>
                     <!-- END profile-header-cover -->
                     <!-- BEGIN profile-header-content -->
                     <div class="profile-header-content">
                        <!-- BEGIN profile-header-img -->
                        <div class="profile-header-img">
                           <img src="images/tena.jpeg" alt="">
                        </div>
                        <!-- END profile-header-img -->
                        <!-- BEGIN profile-header-info -->
                        <div class="profile-header-info">
                           <h1 class="m-t-10 m-b-5">Tena</h1>
                           <p class="m-b-10">Singer</p>
                           <button class="btn">Edit Profile</button>
                        </div>
                        <!-- END profile-header-info -->
                     </div>
                     <!-- END profile-header-content -->
                     <!-- BEGIN profile-header-tab -->
                     <ul class="profile-header-tab nav nav-tabs">
                        <li class="nav-item"><a href="#" target="__blank" class="nav-link_ active show">RECENT EVENT JOIN</a></li>
                     </ul>
                     <!-- END profile-header-tab -->
                  </div>
               </div>
               <!-- end profile -->
               <!-- begin profile-content -->
               <div class="profile-content">
                  <!-- begin tab-content -->
                  <div class="tab-content p-0">
                     <!-- begin #profile-post tab -->
                     <div class="tab-pane fade active show" id="profile-post">
                        <!-- begin timeline -->
                        <ul class="timeline">
                           <li>
                              <!-- begin timeline-time -->
                              <div class="timeline-time">
                                 <span class="date">today</span>
                                 <span class="time">04:20</span>
                              </div>
                              <!-- end timeline-time -->
                              <!-- begin timeline-icon -->
                              <div class="timeline-icon">
                                 <a href="javascript:;">&nbsp;</a>
                              </div>
                              <!-- end timeline-icon -->
                              <!-- begin timeline-body -->
                              <div class="timeline-body">
                                 <div class="timeline-header">
                                    <span class="userimage"><img src="images/tena.jpeg" alt=""></span>
                                    <span class="username"><a href="javascript:;">Tena</a> <small></small></span>
                                    <span class="pull-right text-muted">18 Views</span>
                                 </div>
                                 <div class="timeline-content">
                                    <p>
                                       Just joined an event in kompot ... 
                                    </p>
                                 </div>
                                 <div class="timeline-likes">
                                    <div class="stats-right">
                                       <span class="stats-text">259 Shares</span>
                                       <span class="stats-text">21 Comments</span>
                                    </div>
                                    <div class="stats">
                                       <span class="fa-stack fa-fw stats-icon">
                                       <i class="fa fa-circle fa-stack-2x text-danger"></i>
                                       <i class="fa fa-heart fa-stack-1x fa-inverse t-plus-1"></i>
                                       </span>
                                       <span class="fa-stack fa-fw stats-icon">
                                       <i class="fa fa-circle fa-stack-2x text-primary"></i>
                                       <i class="fa fa-thumbs-up fa-stack-1x fa-inverse"></i>
                                       </span>
                                       <span class="stats-total">4.3k</span>
                                    </div>
                                 </div>
                                 <div class="timeline-footer">
                                    <a href="javascript:;" class="m-r-15 text-inverse-lighter"><i class="fa fa-thumbs-up fa-fw fa-lg m-r-3"></i> Like</a>
                                    <a href="javascript:;" class="m-r-15 text-inverse-lighter"><i class="fa fa-comments fa-fw fa-lg m-r-3"></i> Comment</a> 
                                    <a href="javascript:;" class="m-r-15 text-inverse-lighter"><i class="fa fa-share fa-fw fa-lg m-r-3"></i> Share</a>
                                 </div>
                                 <div class="timeline-comment-box">
                                    <div class="user"><img src="images/tena.jpeg"></div>
                                    <div class="input">
                                       <form action="">
                                          <div class="input-group">
                                             <input type="text" class="form-control rounded-corner" placeholder="Write a comment...">
                                             <span class="input-group-btn p-l-10">
                                             <button class="btn btn-primary f-s-12 rounded-corner" type="button">Comment</button>
                                             </span>
                                          </div>
                                       </form>
                                    </div>
                                 </div>
                              </div>
                              <!-- end timeline-body -->
                           </li>
                           <li>
                              <!-- begin timeline-time -->
                              <div class="timeline-time">
                                 <span class="date">01 August</span>
                                 <span class="time">23:23</span>
                              </div>
                              <!-- end timeline-time -->
                              <!-- begin timeline-icon -->
                              <div class="timeline-icon">
                                 <a href="javascript:;">&nbsp;</a>
                              </div>
                              <!-- end timeline-icon -->
                              <!-- begin timeline-body -->
                              <div class="timeline-body">
                                 <div class="timeline-header">
                                    <span class="userimage"><img src="images/tena.jpeg" alt=""></span>
                                    <span class="username">Tena</span>
                                    <span class="pull-right text-muted">82 Views</span>
                                 </div>
                                 <div class="timeline-content">
                                    <p>📍Location: Siem Reap</p>
                                 </div>
                                 <div class="timeline-footer">
                                    <a href="javascript:;" class="m-r-15 text-inverse-lighter"><i class="fa fa-thumbs-up fa-fw fa-lg m-r-3"></i> Like</a>
                                    <a href="javascript:;" class="m-r-15 text-inverse-lighter"><i class="fa fa-comments fa-fw fa-lg m-r-3"></i> Comment</a> 
                                    <a href="javascript:;" class="m-r-15 text-inverse-lighter"><i class="fa fa-share fa-fw fa-lg m-r-3"></i> Share</a>
                                 </div>
                              </div>
                              <!-- end timeline-body -->
                           </li>
                           <li>
                              <!-- begin timeline-time -->
                              <div class="timeline-time">
                                 <span class="date">24 February</span>
                                 <span class="time">08:17</span>
                              </div>
                              <!-- end timeline-time -->
                              <!-- begin timeline-icon -->
                              <div class="timeline-icon">
                                 <a href="javascript:;">&nbsp;</a>
                              </div>
                              <!-- end timeline-icon -->
                              <!-- begin timeline-body -->
                              <div class="timeline-body">
                                 <div class="timeline-header">
                                    <span class="userimage"><img src="images/tena.jpeg" alt=""></span>
                                    <span class="username">Tena</span>
                                    <span class="pull-right text-muted">1,282 Views</span>
                                 </div>
                                 <div class="timeline-content">
                                    <p class="lead">
                                       <i class="fa fa-quote-left fa-fw pull-left"></i>
                                       Come and join this happy event with me in Takeo
                                       <i class="fa fa-quote-right fa-fw pull-right"></i>
                                    </p>
                                 </div>
                                 <div class="timeline-footer">
                                    <a href="javascript:;" class="m-r-15 text-inverse-lighter"><i class="fa fa-thumbs-up fa-fw fa-lg m-r-3"></i> Like</a>
                                    <a href="javascript:;" class="m-r-15 text-inverse-lighter"><i class="fa fa-comments fa-fw fa-lg m-r-3"></i> Comment</a> 
                                    <a href="javascript:;" class="m-r-15 text-inverse-lighter"><i class="fa fa-share fa-fw fa-lg m-r-3"></i> Share</a>
                                 </div>
                              </div>
                              <!-- end timeline-body -->
                           </li>
                           <li>
                              <!-- begin timeline-time -->
                              <div class="timeline-time">
                                 <span class="date">10 January 2014</span>
                                 <span class="time">08:43</span>
                              </div>
                              <!-- end timeline-time -->
                              <!-- begin timeline-icon -->
                              <div class="timeline-icon">
                                 <a href="javascript:;">&nbsp;</a>
                              </div>
                              <!-- end timeline-icon -->
                              <!-- begin timeline-body -->
                              <div class="timeline-body">
                                 <div class="timeline-header">
                                    <span class="userimage"><img src="images/tena.jpeg" alt=""></span>
                                    <span class="username">Tena</span>
                                    <span class="pull-right text-muted">1,021,282 Views</span>
                                 </div>
                                 <div class="timeline-content">
                                    <h4 class="template-title">
                                       <i class="fa fa-map-marker text-danger fa-fw"></i>
                                       Toul kork
                                    </h4>
                                    <p>Saw a lot of people with happy are meaningful, so happy to see that.</p>
                                    <p class="m-t-20">
                                       <img src="images/smile.jpg" alt="">
                                    </p>
                                 </div>
                                 <div class="timeline-footer">
                                    <a href="javascript:;" class="m-r-15 text-inverse-lighter"><i class="fa fa-thumbs-up fa-fw fa-lg m-r-3"></i> Like</a>
                                    <a href="javascript:;" class="m-r-15 text-inverse-lighter"><i class="fa fa-comments fa-fw fa-lg m-r-3"></i> Comment</a> 
                                    <a href="javascript:;" class="m-r-15 text-inverse-lighter"><i class="fa fa-share fa-fw fa-lg m-r-3"></i> Share</a>
                                 </div>
                              </div>
                              <!-- end timeline-body -->
                           </li>
                           <li>
                              <!-- begin timeline-icon -->
                              <div class="timeline-icon">
                                 <a href="javascript:;">&nbsp;</a>
                              </div>
                              <!-- end timeline-icon -->
                              <!-- begin timeline-body -->
                              <div class="timeline-body">
                                 Loading...
                              </div>
                              <!-- begin timeline-body -->
                           </li>
                        </ul>
                        <!-- end timeline -->
                     </div>
                     <!-- end #profile-post tab -->
                  </div>
                  <!-- end tab-content -->
               </div>
               <!-- end profile-content -->
            </div>
         </div>
      </div>
   </div>

 <link href="js/profile.js" rel="stylesheet">
    </body>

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
</html>
 