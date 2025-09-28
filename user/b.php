<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Bookings</title>
    <link rel="stylesheet" href="user.css">
</head>
<body>
    <header>
        <h1>Your Bookings</h1>
    </header>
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
            <form method="POST">
                <label for="destination">Destination</label>
                <input type="text" id="destination" name="destination" required>

                <label for="date">Date</label>
                <input type="date" id="date" name="date" required>

                <button type="submit">Book Now</button>
            </form>
        </section>

        <section id="bookings">
            <h2>Your Bookings</h2>
            <?php
            require_once '../includes/db.php';
            session_start();

            if (!isset($_SESSION['user_id'])) {
                echo '<p>Please log in to view your bookings.</p>';
                exit();
            }

            $userId = $_SESSION['user_id'];

            // Handle new booking
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $destination = trim($_POST['destination'] ?? '');
                $date = $_POST['date'] ?? '';

                if ($destination && $date) {
                    $stmt = $conn->prepare('INSERT INTO bookings (user_id, destination, date) VALUES (?, ?, ?)');
                    $stmt->bind_param('iss', $userId, $destination, $date);

                    if ($stmt->execute()) {
                        echo '<p style="color:green;">Booking successful!</p>';
                    } else {
                        echo '<p style="color:red;">Failed to book: ' . htmlspecialchars($stmt->error) . '</p>';
                    }
                } else {
                    echo '<p style="color:red;">All fields are required.</p>';
                }
            }

            // Fetch and display bookings
            $stmt = $conn->prepare('SELECT destination, date FROM bookings WHERE user_id = ? ORDER BY date DESC');
            $stmt->bind_param('i', $userId);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="booking-item">';
                    echo '<h3>' . htmlspecialchars($row['destination']) . '</h3>';
                    echo '<p>Date: ' . htmlspecialchars($row['date']) . '</p>';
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
</html> -->
