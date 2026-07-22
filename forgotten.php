<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event1 - Eventure</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style> 
        /* Global Styles */
        body h2 {
            font-size: 40px;
            font-family: 'Trebuchet MS';
            font-weight: bold;
            margin-top: 50px;
        }
        body h3 {
            font-family: 'Trebuchet MS';
            font-weight: bold;
            margin-top: 50px;
            color: #000; 
            margin-bottom: 10px;
        }

        /* Container */
        .container {
            margin-top: 20px;
        }

        /* Event Header */
        .event-header {
            text-align: center;
            margin-bottom: 20px;
        }

        /* Event Image */
        .event-img {
            width: 100%;
            height: auto;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        /* Event Info */
        .event-info {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .event-info h3 {
            font-size: 1.5rem;
            color: #000; /* Changed to black */
            margin-top: 0;
        }

        .event-info p {
            font-size: 1rem;
            margin: 5px 0;
        }

        .btn-primary {
            display: inline-block;
            padding: 10px 20px;
            font-size: 1rem;
            color: #fff;
            background-color: rgb(0, 195, 195);
            border: none;
            border-radius: 5px;
            text-align: center;
            text-decoration: none;
            margin-bottom: 10px;
        }

        .btn-primary:hover {
            background-color: black;
        }

        /* Created By Section */
        .created-by {
            text-align: center;
            margin-top: 20px;
            font-size: 1rem;
            color: #666;
        }

        .created-by i {
            color: #000; /* Changed to black */
            margin-right: 5px;
        }

        @media (max-width: 768px) {
            .event-title {
                font-size: 2rem;
            }

            .event-info h3 {
                font-size: 1.2rem;
            }
        }
    </style>
</head>

<body>
    <?php include('header.html'); ?>

    <div class="container">
        <div class="event-header">
            <h2 class="event-title">"Don't Think I've Forgotten: Cambodia's Lost Rock and Roll"</h2>
            <p class="event-date"><i class="fa fa-calendar-alt"></i> Friday, 16th August</p>
        </div>
        <img src="images/final.jpg" alt="Event Image" class="event-img">
        <div class="event-info">
        <p style="padding: 30px; font-size: 18px;">"Don't Think I've Forgotten: Cambodia's Lost Rock and Roll" is a documentary that delves into Cambodia's vibrant music scene of the 1960s and early 1970s, before the devastating rise of the Khmer Rouge regime. It highlights the diverse influences—from Western rock to traditional Cambodian melodies—that shaped the music, making it a powerful symbol of hope and expression.</p>

            <h3><i class="fa fa-map-marker-alt"></i> Location:</h3>
            <p style="font-size: 18px; padding-left: 10px; margin-left: 20px; padding-bottom: 30px;">Future Forum (Floor 9, Legacy Business Center)</p>

            <h3><i class="fa fa-user"></i> Host:</h3>
            <p style="font-size: 18px; padding-left: 10px; margin-left: 20px; padding-bottom: 30px;">Future Forum</p>

            <h3><i class="fa fa-calendar"></i> Date:</h3>
            <p style="font-size: 18px; padding-left: 10px; margin-left: 20px; padding-bottom: 30px;">Friday, 16th August</p>

            <h3><i class="fa fa-clock"></i> Time:</h3>
            <p style="font-size: 18px; padding-left: 10px; margin-left: 20px; padding-bottom: 30px;">6:00 PM to 9:00 PM</p>

            <h3><i class="fa fa-ticket-alt"></i> Price:</h3>
            <p style="font-size: 18px; padding-left: 10px; margin-left: 20px; padding-bottom: 30px;">Free</p>
            <a href="Bookingticket.php" class="btn-primary">Book Ticket Now</a>
        </div>
        <div class="created-by">
            <i class="fa fa-user-circle"></i> Created by: Future Forum
        </div>
    </div>

    <?php include('footer.html'); ?>
</body>

</html>
