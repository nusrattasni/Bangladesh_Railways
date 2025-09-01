<?php
session_start();
include 'db_connection.php'; // ensures $conn is defined

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$train_id = $train_no = $train_name = $from = $to = $date = $class = '';
$tickets = 1;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $train_id   = intval($_POST['train_id'] ?? 0);
    $train_no   = trim($_POST['train_no'] ?? '');
    $train_name = trim($_POST['train_name'] ?? '');
    $from       = trim($_POST['fromStation'] ?? '');
    $to         = trim($_POST['toStation'] ?? '');
    $date       = $_POST['date'] ?? '';
    $class      = $_POST['class'] ?? 'Economy';
    $tickets    = intval($_POST['tickets'] ?? 1);

    $name       = trim($_POST['name'] ?? '');
    $email      = trim($_POST['email'] ?? '');

    // Validate
    if (!$train_id || !$train_name || !$from || !$to || !$date || !$class || !$name || !$email || $tickets < 1) {
        $error = "Please fill in all fields correctly.";
    } else {
        $seat_number = strval($tickets); // simplistic seat assignment

        // Insert booking
        $stmt = $conn->prepare("
            INSERT INTO booking (user_id, train_id, journey_date, seat_number, class, booking_time)
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("iisss", $user_id, $train_id, $date, $seat_number, $class);

        if ($stmt->execute()) {
            // Redirect to success page with info for display
            header("Location: reservation_success.php?"
                . "name=" . urlencode($name)
                . "&train=" . urlencode($train_name)
                . "&train_no=" . urlencode($train_no)
                . "&from=" . urlencode($from)
                . "&to=" . urlencode($to)
                . "&date=" . urlencode($date)
                . "&class=" . urlencode($class)
                . "&tickets=" . urlencode($tickets));
            exit;
        } else {
            $error = "Reservation failed: " . htmlspecialchars($stmt->error);
        }
        $stmt->close();
    }
} else {
    // Pre-filled from search form
    $train_id   = intval($_POST['train_id'] ?? 0);
    $train_no   = trim($_POST['train_no'] ?? '');
    $train_name = trim($_POST['train_name'] ?? '');
    $from       = trim($_POST['fromStation'] ?? '');
    $to         = trim($_POST['toStation'] ?? '');
    $date       = $_POST['date'] ?? '';
    $class      = $_POST['class'] ?? 'Economy';

    if (!$train_id || !$train_name || !$from || !$to || !$date) {
        header("Location: find_train.php");
        exit;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Make a Reservation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: url('bg.jpg');
            background-size: cover;
            padding: 2rem;
            max-width: 600px;
            margin: auto;
            color: black;
        }
        h2 { text-align:center; }
        form, .train-summary {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
        }
        label { display:block; margin-top:1rem; font-weight:600; }
        input { width:100%; padding:0.6rem; margin-top:0.3rem; border-radius:8px; border:none; }
        button {
            margin-top:1.5rem;
            width:100%;
            padding:0.7rem;
            font-size:1rem;
            background-color:rgba(0,123,255,0.8);
            color:white;
            border:none;
            border-radius:8px;
            cursor:pointer;
        }
        button:hover { background-color:rgba(0,86,179,0.9); }
        .message { text-align:center; margin-bottom:1rem; font-weight:bold; }
        .train-summary { font-size:0.95rem; }
    </style>
</head>
<body>
    <h2>Make a Reservation</h2>

    <?php if($error): ?>
        <div class="message" style="color:red;"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="train-summary">
        <strong>Train:</strong> <?= htmlspecialchars($train_name) ?> (<?= htmlspecialchars($train_no) ?>)<br>
        <strong>From:</strong> <?= htmlspecialchars($from) ?> → <strong>To:</strong> <?= htmlspecialchars($to) ?><br>
        <strong>Date:</strong> <?= htmlspecialchars($date) ?><br>
        <strong>Class:</strong> <?= htmlspecialchars($class) ?>
    </div>

    <form action="reserve_train.php" method="POST">
        <!-- Hidden fields -->
        <input type="hidden" name="train_id" value="<?= htmlspecialchars($train_id) ?>">
        <input type="hidden" name="train_no" value="<?= htmlspecialchars($train_no) ?>">
        <input type="hidden" name="train_name" value="<?= htmlspecialchars($train_name) ?>">
        <input type="hidden" name="fromStation" value="<?= htmlspecialchars($from) ?>">
        <input type="hidden" name="toStation" value="<?= htmlspecialchars($to) ?>">
        <input type="hidden" name="date" value="<?= htmlspecialchars($date) ?>">
        <input type="hidden" name="class" value="<?= htmlspecialchars($class) ?>">

        <!-- Passenger info -->
        <label for="name">Full Name:</label>
        <input type="text" name="name" id="name" required>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required>

        <label for="tickets">Number of Tickets:</label>
        <input type="number" name="tickets" id="tickets" min="1" value="<?= $tickets ?>" required>

        <button type="submit">Confirm Reservation</button>
    </form>
</body>
</html>
