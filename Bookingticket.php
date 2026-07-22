<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Ticket - Eventure</title>
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>
<body>

    <?php
        include("header.html");
    ?>

    <div class="cntainer">
        <h2 id="payment">
            Make The Payment
        </h2>
            <div class="card-booking" style="width: 30rem;">
                <img src="./images/final.jpg" class="card-img-top" alt="...">
                <div class="card-body"><br>
                <p style="text-align: center;"   class="card-text" id="caption">Don't think I've Forgotten : Film Screening</p> <br>
                <p style="text-align: center; margin-top: -30px;" class="card-text" id="caption">Ticket Price : Free</p> <br>
                <p style="text-align: center; margin-left: 35%; margin-top: -30px; display: inline-flex; align-items: center;" class="card-text" id="caption">Number of tickets:</p>
                <input type="number" id="ticket-quantity" class="form-control" style="width: 100px; margin-left: 40%;">
                <a href="#" class="btn btn-primary" id="price" style="margin:20px;">Ticket Reservation</a>
                <a href="payment.php" class="btn btn-primary" id="price" style="margin:20px;">Ticket Payment</a>
                </div>
            </div>
    </div>
</body>
</html>