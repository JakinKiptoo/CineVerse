<?php

// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$database = "cineverse";

// Create MySQLi connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Retrieve all bookings from the database
$sql = "SELECT * FROM bookings ORDER BY booking_date DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CineVerse | Bookings</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <nav class="navbar">
        <div class="nav-logo">🎬 CineVerse Lounge</div>

        <ul class="nav-links">
            <li><a href="index.html">Home</a></li>
            <li><a href="gallery.html">Now Showing</a></li>
            <li><a href="booking.html">Book Tickets</a></li>
            <li><a href="view_bookings.php" class="active">Bookings</a></li>
        </ul>
    </nav>


    <main class="container">

        <h1 class="page-title">CineVerse Bookings</h1>

        <p class="subtitle">
            Current ticket bookings stored in the database.
        </p>

        <?php

        // Check if there are any bookings
        if ($result->num_rows > 0) {

            echo "<table class='booking-table'>";

            echo "<tr>";
            echo "<th>ID</th>";
            echo "<th>Full Name</th>";
            echo "<th>Email</th>";
            echo "<th>Movie</th>";
            echo "<th>Show Date</th>";
            echo "<th>Tickets</th>";
            echo "<th>Booking Date</th>";
            echo "</tr>";

            // Display each booking
            while ($row = $result->fetch_assoc()) {

                echo "<tr>";

                echo "<td>" . htmlspecialchars($row["id"]) . "</td>";

                echo "<td>" . htmlspecialchars($row["fullname"]) . "</td>";

                echo "<td>" . htmlspecialchars($row["email"]) . "</td>";

                echo "<td>" . htmlspecialchars($row["movie"]) . "</td>";

                echo "<td>" . htmlspecialchars($row["showdate"]) . "</td>";

                echo "<td>" . htmlspecialchars($row["tickets"]) . "</td>";

                echo "<td>" . htmlspecialchars($row["booking_date"]) . "</td>";

                echo "</tr>";
            }

            echo "</table>";

        } else {

            echo "<p>No bookings have been made yet.</p>";

        }

        ?>

        <br>

        <a href="booking.html" class="cta-btn">
            Make a New Booking
        </a>

    </main>


    <footer>
        <p>&copy; 2026 The CineVerse Lounge. Built for Web Dev Class Lab.</p>
    </footer>

</body>
</html>

<?php

// Close the database connection
$conn->close();

?>