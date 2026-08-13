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

// Make sure the form was submitted using POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Receive data from the booking form
    $fullname = $_POST["fullname"];
    $email = $_POST["email"];
    $movie = $_POST["movie"];
    $showdate = $_POST["showdate"];
    $tickets = $_POST["tickets"];

    // Insert booking into database
    $sql = "INSERT INTO bookings (fullname, email, movie, showdate, tickets)
            VALUES (?, ?, ?, ?, ?)";

    // Prepare the SQL statement
    $stmt = $conn->prepare($sql);

    // Connect the values to the placeholders
    $stmt->bind_param(
        "ssssi",
        $fullname,
        $email,
        $movie,
        $showdate,
        $tickets
    );

    // Execute the query
    if ($stmt->execute()) {

        echo "<h1>Booking Successful!</h1>";
        echo "<p>Thank you, " . htmlspecialchars($fullname) . ".</p>";
        echo "<p>Your booking has been saved successfully.</p>";

        echo "<h2>Booking Details</h2>";
        echo "<p><strong>Movie:</strong> " . htmlspecialchars($movie) . "</p>";
        echo "<p><strong>Date:</strong> " . htmlspecialchars($showdate) . "</p>";
        echo "<p><strong>Tickets:</strong> " . htmlspecialchars($tickets) . "</p>";

        echo "<br>";
        echo '<a href="booking.html">Make Another Booking</a>';

    } else {

        echo "Error saving booking: " . $stmt->error;

    }

    // Close the prepared statement
    $stmt->close();

} else {

    echo "Invalid request.";

}

// Close the database connection
$conn->close();

?>