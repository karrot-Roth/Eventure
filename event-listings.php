<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Listings - Eventure</title>
    <link rel="stylesheet" href="eventlisting.css">
    <!-- <link rel="stylesheet" href="css/styles.css"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>
<body>
    <?php
        include("header.html");
    ?>
    

    <div class="album py-5 bg-light">
        <div class="container">
            <h3 id="eventlisting">Event Listing</h3>
            <hr style="margin-bottom: 50px;">
            <div class="row">
                <div class="col-md-4">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="images/final.jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">Film Screening</h5>
                            <p class="card-text">Fri, Aug 16 / 6pm - 9pm.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="forgotten.php"><button type="button" class="btn btn-md btn-outline-secondary">View</button></a>
                                    <a href="Bookingticket.php"><button type="button" class="btn btn-md btn-outline-secondary" style="border-left: none;">Book tickets</button></a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="./images/travis scott.jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">Circus Maximus</h5>
                            <p class="card-text">Sep 7 - Nov 17</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="events.php"><button type="button" class="btn btn-md btn-outline-secondary">View</button></a>
                                    <a href="Bookingticket.php"><button type="button" class="btn btn-md btn-outline-secondary" style="border-left: none;">Book tickets</button></a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="./images/download.jpeg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">Lil Baby & Friends Birthday Celebration</h5>
                            <p class="card-text">Wed, Dec 27 / 7 pm </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="events.php"><button type="button" class="btn btn-md btn-outline-secondary">View</button></a>
                                    <a href="Bookingticket.php"><button type="button" class="btn btn-md btn-outline-secondary" style="border-left: none;">Book tickets</button></a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="images/up-event4.jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">YARD SALE</h5>
                            <p class="card-text">Sun, Aug 25 / 12pm - 6pm</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="events.php"><button type="button" class="btn btn-md btn-outline-secondary">View</button></a>
                                    <a href="Bookingticket.php"><button type="button" class="btn btn-md btn-outline-secondary" style="border-left: none;">Book tickets</button></a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="images/up-event5.png" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">Singapore Business Expo 2024</h5>
                            <p class="card-text">Aug 16 at 12pm - Aug 17 at 7pm</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="events.php"><button type="button" class="btn btn-md btn-outline-secondary">View</button></a>
                                    <a href="Bookingticket.php"><button type="button" class="btn btn-md btn-outline-secondary" style="border-left: none;">Book tickets</button></a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="images/up-event6.jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">Khmer Rock'N'Roll 1960's concert</h5>
                            <p class="card-text">Fri, Aug 23 / 7pm - 12am</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="events.php"><button type="button" class="btn btn-md btn-outline-secondary">View</button></a>
                                    <a href="Bookingticket.php"><button type="button" class="btn btn-md btn-outline-secondary" style="border-left: none;">Book tickets</button></a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
                <hr style="margin-bottom: 50px;">
            <div class="row">
                <div class="col-md-4">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="images/up-event7.png" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">“Project Three” Premiere</h5>
                            <p class="card-text">Sat, Aug 24, 2024 / 8am - 12pm</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="events.php"><button type="button" class="btn btn-md btn-outline-secondary">View</button></a>
                                    <a href="Bookingticket.php"><button type="button" class="btn btn-md btn-outline-secondary" style="border-left: none;">Book tickets</button></a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="images/up-event8.png" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">Community Boulder Festival 2024</h5>
                            <p class="card-text">Sat, Aug 24, 2024 / 1pm</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="events.php"><button type="button" class="btn btn-md btn-outline-secondary">View</button></a>
                                    <a href="Bookingticket.php"><button type="button" class="btn btn-md btn-outline-secondary" style="border-left: none;">Book tickets</button></a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="images/up-event9.jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">CamTech Summit 2024</h5>
                            <p class="card-text">Thur, Sep 19 / 8:30am - Fri, Sep 20 / 4pm </p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="events.php"><button type="button" class="btn btn-md btn-outline-secondary">View</button></a>
                                    <a href="Bookingticket.php"><button type="button" class="btn btn-md btn-outline-secondary" style="border-left: none;">Book tickets</button></a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="images/up-event10.jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">Group Exhibition Opening</h5>
                            <p class="card-text">Sat, Aug 17, 2024 / 6pm - 8pm</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="events.php"><button type="button" class="btn btn-md btn-outline-secondary">View</button></a>
                                    <a href="Bookingticket.php"><button type="button" class="btn btn-md btn-outline-secondary" style="border-left: none;">Book tickets</button></a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="images/up-event11.jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">Cambodia Robotucs Olympiad 2024</h5>
                            <p class="card-text">Sat, Sep 14, 2024 / 8am - 5pm</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="events.php"><button type="button" class="btn btn-md btn-outline-secondary">View</button></a>
                                    <a href="Bookingticket.php"><button type="button" class="btn btn-md btn-outline-secondary" style="border-left: none;">Book tickets</button></a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="images/up-event12.jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">Brown Leak Kloun</h5>
                            <p class="card-text">Sun, Aug 4 - Sun, Sep 1 / 8am - 5pm</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="events.php"><button type="button" class="btn btn-md btn-outline-secondary">View</button></a>
                                    <a href="Bookingticket.php"><button type="button" class="btn btn-md btn-outline-secondary" style="border-left: none;">Book tickets</button></a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
                <hr style="margin-bottom: 50px;">
            <div class="row">
                <div class="col-md-4">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="images/up-event13.jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">Wine Affair</h5>
                            <p class="card-text">Fri, Aug 23, 2024 / 6pm - 8pm</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="events.php"><button type="button" class="btn btn-md btn-outline-secondary">View</button></a>
                                    <a href="Bookingticket.php"><button type="button" class="btn btn-md btn-outline-secondary" style="border-left: none;">Book tickets</button></a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="images/up-event14.jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">JAZZ NIGHT / MARY & TAKESHI</h5>
                            <p class="card-text">Fri, Aug 30, 2024 / 8:30pm</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="events.php"><button type="button" class="btn btn-md btn-outline-secondary">View</button></a>
                                    <a href="Bookingticket.php"><button type="button" class="btn btn-md btn-outline-secondary" style="border-left: none;">Book tickets</button></a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="images/up-event15.jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">Watch Party KCON LA 2024</h5>
                            <p class="card-text">Sun, Aug 18, 2024 / 2pm</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="events.php"><button type="button" class="btn btn-md btn-outline-secondary">View</button></a>
                                    <a href="Bookingticket.php"><button type="button" class="btn btn-md btn-outline-secondary" style="border-left: none;">Book tickets</button></a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="images/up-event16.jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">Rock & Roll Night</h5>
                            <p class="card-text">Sat, Aug 17, 2024 / 7pm</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="events.php"><button type="button" class="btn btn-md btn-outline-secondary">View</button></a>
                                    <a href="Bookingticket.php"><button type="button" class="btn btn-md btn-outline-secondary" style="border-left: none;">Book tickets</button></a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="images/up-event17.jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">The Velvet Underground</h5>
                            <p class="card-text">Fri, Aug 16, 2024 / 7:30pm</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="events.php"><button type="button" class="btn btn-md btn-outline-secondary">View</button></a>
                                    <a href="Bookingticket.php"><button type="button" class="btn btn-md btn-outline-secondary" style="border-left: none;">Book tickets</button></a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-4 box-shadow">
                        <img class="card-img-top" src="images/up-event18.jpg" alt="Card image cap">
                        <div class="card-body">
                            <h5 class="card-text">Summer Kids Camp 2024</h5>
                            <p class="card-text">Jun 10, 2024 - Aug 20, 2024 / 8:30am - 5pm</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="events.php"><button type="button" class="btn btn-md btn-outline-secondary">View</button></a>
                                    <a href="Bookingticket.php"><button type="button" class="btn btn-md btn-outline-secondary" style="border-left: none;">Book tickets</button></a>
                                </div>
                                <small class="text-muted">Join us!</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>

    
    <?php
        include("footer.html");
    ?>
</body>
</html>