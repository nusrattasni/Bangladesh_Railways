<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<p>You must be logged in to view booking history.</p>";
    exit();
}

$user_id = $_SESSION['user_id'];

// Connect to DB
$conn = new mysqli("localhost", "root", "", "railway");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Use correct column for join
$sql = "SELECT b.journey_date, b.class, b.seat_number, b.booking_time,
               t.train_name, t.from_station, t.to_station
        FROM booking b
        LEFT JOIN train_list t ON b.train_id = t.train_id
        WHERE b.user_id = ?
        ORDER BY b.booking_time DESC";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Booking History</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: url('bg.jpg') no-repeat center center fixed;
    background-size: cover;
    padding: 1rem;
    color: white;
    text-align: center;
}
h2 {
    margin-bottom: 0.5rem;
}
.subtitle {
    background: rgba(0,0,0,0.6);
    display: inline-block;
    padding: 8px 15px;
    border-radius: 8px;
    margin-bottom: 15px;
}
.session {
    margin: 10px auto;
    background: #444;
    display: inline-block;
    padding: 6px 12px;
    border-radius: 6px;
}
table {
    border-collapse: collapse;
    width: 90%;
    max-width: 900px;
    margin: 2rem auto;
    background-color: rgba(0,0,0,0.6); /* semi-transparent */
    color: white;
}
th, td {
    padding: 0.75rem 1rem;
    border: 1px solid #fff;
    text-align: left;
}
th {
    background-color: rgba(0,123,255,0.8);
    color: white;
}
tr:nth-child(even) {
    background-color: rgba(255,255,255,0.1);
}
.btn-home {
    display: block;
    width: 200px;
    margin: 1rem auto;
    padding: 0.6rem;
    text-align: center;
    background: #28a745;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}
.btn-home:hover { background: #218838; }
</style>
</head>
<body>

<h2>Booking History</h2>
<div class="subtitle">
    Here you can view your past reservations and booking details for Bangladesh Railways.
</div>
<div class="session">Session user ID: <?php echo htmlspecialchars($user_id); ?></div>

<?php
if ($result && $result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>Train</th>
            <th>From</th>
            <th>To</th>
            <th>Date</th>
            <th>Class</th>
            <th>Seats</th>
            <th>Booked At</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['train_name'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['from_station'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['to_station'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['journey_date']) . "</td>";
        echo "<td>" . htmlspecialchars($row['class']) . "</td>";
        echo "<td>" . htmlspecialchars($row['seat_number']) . "</td>";
        echo "<td>" . htmlspecialchars($row['booking_time']) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<p style='text-align:center;'>You have no bookings yet.</p>";
}

$stmt->close();
$conn->close();
?>

<a href="intro.php" class="btn-home">Go Back to Home</a>

</body>
</html>
