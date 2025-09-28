<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$userId = $_SESSION['user_id'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $details = trim($_POST['details'] ?? '');
    $date = $_POST['date'] ?? '';

    if ($details && $date) {
        $stmt = $conn->prepare('INSERT INTO bookings (user_id, details, booking_date) VALUES (?, ?, ?)');
        $stmt->bind_param('iss', $userId, $details, $date);

        if ($stmt->execute()) {
            $message = "Booking successful!";
        } else {
            $message = "Failed to book: " . htmlspecialchars($stmt->error);
        }
    } else {
        $message = "All fields are required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Bookings</title>
    <link rel="stylesheet" href="user.css">
</head>
<body>

    <nav class="navbar">
        <div class="logo">Tour Companion</div>
        <ul class="nav-links">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="profile.php">Profile</a></li>
            <li><a href="bookings.php">Bookings</a></li>
            <li><a href="../index.php">Home</a></li>
            <li><a href="../contact.php">Contact</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </nav>

    <main>
        <section class="booking-form">
            <h2>Make a Booking</h2>
            <?php if ($message) echo "<p style='color:green;'>$message</p>"; ?>
            <form method="POST" action="">
                <label for="details">Details</label>
                <input type="text" id="details" name="details" required>

                <label for="date">Date</label>
                <input type="date" id="date" name="date" required>

                <button type="submit">Book Now</button>
            </form>
        </section>

        <section id="bookings">
            <h2>Your Bookings</h2>
            <?php
            $stmt = $conn->prepare('SELECT details, booking_date FROM bookings WHERE user_id = ? ORDER BY booking_date DESC');
            $stmt->bind_param('i', $userId);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="booking-item">';
                    echo '<h3>' . htmlspecialchars($row['details']) . '</h3>';
                    echo '<p>Date: ' . htmlspecialchars($row['booking_date']) . '</p>';
                    echo '</div>';
                }
            } else {
                echo '<p>No bookings found.</p>';
            }
            ?>
        </section>
    </main>
    <script src="../assets/js/script.js"></script>
</body>
</html>
