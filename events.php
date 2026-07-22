<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="css/event1.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
    <title>Events - Eventure</title>
    <style>
        .bgtravis{
    background-image: url(images/travist\ scott\ perform.jpg);
    height: 100vh;
    width: 100%;
}

.bgvannda{
    background-image: url("images/vdperform.jpg");
    width: 100%;
    height: 100vh;

}
.white{
    color: white;
}
    </style>

</head>
<body>
    <?php
        include("header.html")
    ?>
    
    <div class="row bgtravis">
        <div class="col m-top">
        <img id="travis" src="images/Travis Scott.webp">
    </div>
    
    <div class="col white m-top">
        <h1 class="bebas-neue-regular bigfont">Travis "Cactus Jack" Scott</h1>
        <p> Get ready to experience the electrifying energy of Travis Scott live in concert! Known for his high-octane performances 
        and genre-defying music, Travis Scott is set to take the stage for a night that promises to be unforgettable. 
        Fans can expect a dynamic show filled with mind-blowing visuals, groundbreaking beats, and the infectious energy that only 
        Travis can bring. Whether you're a longtime fan or new to his music, this event is your chance to be part of the phenomenon that 
        has taken the music world by storm. Don’t miss out on what’s sure to be the concert of the year—secure your tickets now and prepare 
        to rage!</p><br><br>
                <a href="Bookingticket.php"><button type="button" class="btn btn-success">Book Your Ticket Here</button></a>
    </div></div>
   <!--Ticket Section-->
     <div class="row bgvannda">
    <div class="col m-top">
      <img id="vannda" src="images/vannda.jpg">
    </div>
    
    <div class="col white m-top">
      <h1 class="bebas-neue-regular bigfont">Mann "GOLDEN BOY" VannDa</h1>
      <p> Get ready to be blown away by the unparalleled talent of VannDa, Cambodia's rising star taking the global music scene by storm! 
                With his unique blend of hip-hop, traditional Khmer influences, and innovative beats, VannDa's performances are nothing short of 
                extraordinary. Each show is a vibrant celebration of culture and creativity, featuring electrifying energy and powerful lyrics that 
                resonate with fans worldwide. Whether you're a dedicated fan or discovering his music for the first time, VannDa's concert 
                promises an unforgettable experience filled with passion, rhythm, and a connection that transcends borders. Don't miss your 
                chance to witness the future of music—grab your tickets now and join the movement with VannDa live in concert!            
            </p><br><br>
                <a href="Bookingticket.php"><button type="button" class="btn btn-success">Book Your Ticket Here</button></a>
    </div></div>

</body>
<footer>

    <?php
        include("footer.html")
    ?>
 
<!--JS for filter dropdown-->
<script>
    document.getElementById('search-input').addEventListener('click', function() {
        var filterDropdown = document.getElementById('category-filter');
        // Toggle the display of the filter dropdown
        if (filterDropdown.style.display === 'none' || filterDropdown.style.display === '') {
            filterDropdown.style.display = 'block';
        } else {
            filterDropdown.style.display = 'none';
        }
    });

    document.addEventListener('click', function(event) {
        var filterDropdown = document.getElementById('category-filter');
        var searchInput = document.getElementById('search-input');
        // Hide the filter dropdown if clicked outside of it
        if (!filterDropdown.contains(event.target) && !searchInput.contains(event.target)) {
            filterDropdown.style.display = 'none';
        }
    });
</script> <!--JS for filter dropdown-->
</footer>
</html>