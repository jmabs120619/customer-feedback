<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "feedback";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data and sanitize (for security)
$office = $conn->real_escape_string($_POST['office']);
$SQD1 = intval($_POST['SQD1']);
$SQD2 = intval($_POST['SQD2']);
$SQD3 = intval($_POST['SQD3']);
$SQD4 = intval($_POST['SQD4']);
$SQD5 = intval($_POST['SQD5']);
$SQD6 = intval($_POST['SQD6']);
$SQD7 = intval($_POST['SQD7']);
$SQD8 = intval($_POST['SQD8']);
$rating = intval($_POST['rating']);
$comment = $conn->real_escape_string($_POST['comment']);
$date = $conn->real_escape_string($_POST['date']);

// Construct the SQL query with interpolated variables
$sql = "INSERT INTO ratings (office, SQD1, SQD2, SQD3, SQD4, SQD5, SQD6, SQD7, SQD8, rating, comment, date) 
        VALUES ('$office', $SQD1, $SQD2, $SQD3, $SQD4, $SQD5, $SQD6, $SQD7, $SQD8, $rating, '$comment', '$date')";

// Execute query and check if successful
if ($conn->query($sql) === TRUE) {
    $_SESSION['message'] = 'Ratings Information has been saved!';
    $_SESSION['success'] = 'success';
} else {
    $_SESSION['message'] = 'Error: ' . $conn->error;
    $_SESSION['success'] = 'danger';
}

// Close connection
$conn->close();

header('Location: ../dashboard.php');
exit;
?>