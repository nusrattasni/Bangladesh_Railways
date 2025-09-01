<?php
session_start();
include 'db_connection.php';

// Get reservation details from GET parameters
$reservationId = intval($_GET['reservation_id'] ?? 0);
$name = htmlspecialchars($_GET['name'] ?? 'Guest');
$train = htmlspecialchars($_GET['train'] ?? '');
$train_no = htmlspecialchars($_GET['train_no'] ?? '');
$from = htmlspecialchars($_GET['from'] ?? '');
$to = htmlspecialchars($_GET['to'] ?? '');
$date = htmlspecialchars($_GET['date'] ?? '');
$class = htmlspecialchars($_GET['class'] ?? '');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reservation Successful</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            padding: 2rem; 
            max-width: 600px; 
            margin: auto; 
            text-align:center; 
            background-color:#f0f8ff; 
        }
        h2 { color:green; }
        .details { margin-top: 2rem; text-align:left; }
        .buttons { margin-top:2rem; }
        a, button { 
            display:inline-block; 
            margin:0.5rem; 
            text-decoration:none; 
            color:white; 
            padding:0.6rem 1.2rem; 
            border-radius:8px; 
            font-size:1rem;
            cursor:pointer;
        }
        a.home { background-color:green; }
        a.book { background-color:blue; }
        button.cancel { background-color:red; border:none; }
    </style>
</head>
<body>

<h2>Reservation Successful!</h2>
<p>Thank you, <?= $name ?>. Your tickets have been booked.</p>

<div class="details">
    <strong>Train:</strong> <?= $train ?> (<?= $train_no ?>)<br>
    <strong>From:</strong> <?= $from ?> → <strong>To:</strong> <?= $to ?><br>
    <strong>Date:</strong> <?= $date ?><br>
    <strong>Class:</strong> <?= $class ?><br>
</div>

<div class="buttons">
    <a href="find_train.php" class="book">Book Another Train</a>
    <a href="index.php" class="home">Go Back to Home</a>

    <?php if ($reservationId > 0): ?>
        <form action="cancel_booking.php" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to cancel this booking?');">
            <input type="hidden" name="reservation_id" value="<?= $reservationId ?>">
            <button type="submit" class="cancel">Cancel Booking</button>
        </form>
    <?php endif; ?>
</div>

</body>
</html>
