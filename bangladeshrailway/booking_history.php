<?php
session_start();
$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    die("You must be logged in to view booking history.");
}

// Connect to DB
$conn = new mysqli("localhost", "root", "", "railway");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Fetch bookings with train info (LEFT JOIN to always get bookings)
$sql = "SELECT b.*, t.train_name, t.from_station, t.to_station 
        FROM booking b 
        LEFT JOIN train_list t ON b.train_id = t.train_id 
        WHERE b.user_id = ?
        ORDER BY b.booking_time DESC";

$stmt = $conn->prepare($sql);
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
    padding: 2rem;
    background: url('bg.jpg') no-repeat center center fixed;
    background-size: cover;
    color: white;
}
h2 { 
    color: #ffffff; 
    text-align: center; 
    text-shadow: 1px 1px 2px #000; 
}
table { 
    border-collapse: collapse; 
    width: 100%; 
    max-width: 900px; 
    margin: auto; 
    background: rgba(255, 255, 255, 0.9);
    color: black;
}
th, td { 
    padding: 0.75rem 1rem; 
    border: 1px solid #ccc; 
    text-align: left; 
}
th { 
    background: #07661fff; 
    color: white; 
}
tr:nth-child(even) { background: #f2f2f2; }
.button-container { 
    text-align: center; 
    margin: 2rem 0; 
}
.button-container a {
    display: inline-block;
    padding: 0.8rem 1.5rem;
    background: #09a349ff;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-size: 1rem;
}
.button-container a:hover { background: #04521bff; }
</style>
</head>
<body>

<h2>Your Booking History</h2>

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
            <th>Action</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['train_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['from_station']) . "</td>";
        echo "<td>" . htmlspecialchars($row['to_station']) . "</td>";
        echo "<td>" . htmlspecialchars($row['journey_date']) . "</td>";
        echo "<td>" . htmlspecialchars($row['class']) . "</td>";
        echo "<td>" . htmlspecialchars($row['seat_number']) . "</td>";
        echo "<td>" . htmlspecialchars($row['booking_time']) . "</td>";

        // Cancel button
        echo "<td>
                <form method='POST' action='cancel_booking.php' onsubmit=\"return confirm('Are you sure you want to cancel this booking?');\">
                    <input type='hidden' name='booking_id' value='" . $row['id'] . "'>
                    <button type='submit'>Cancel</button>
                </form>
              </td>";

        echo "</tr>";
    }
    echo "</table>";
}


$stmt->close();
$conn->close();
?>

<div class="button-container">
    <a href="index.php">Go Back to Home</a>
</div>

</body>
</html>
