<?php
// Database credentials
$servername = "localhost"; // or your server name
$username = "root"; // your MySQL username
$password = ""; // your MySQL password
$dbname = "skin_detection_db"; // your database name

// Create connection

$mysqli = new mysqli('localhost', 'root', '', 'skin_detection_db');
$conn = new mysqli($localhost, $root, $password, $skin_detection_db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'];
$gender = $_POST['gender'];
$age = $_POST['age'];
$skinCondition = $_POST['skinCondition'];
$imageCapture = $_POST['imageCapture'];
$consent = $_POST['consent'];
$suggestions = $_POST['suggestions'];

// SQL to insert data into respective tables
$sql = "INSERT INTO personal_info (name, gender, age)
        VALUES ('$name', '$gender', '$age')";
$sql2 = "INSERT INTO skin_condition (skin_condition)
        VALUES ('$skinCondition')";
$sql3 = "INSERT INTO image_capture (image_capture)
        VALUES ('$imageCapture')";
$sql4 = "INSERT INTO consent (consent)
        VALUES ('$consent')";
$sql5 = "INSERT INTO additional_comments (comments)
        VALUES ('$suggestions')";

// Execute SQL queries
if ($conn->query($sql) === TRUE && $conn->query($sql2) === TRUE && $conn->query($sql3) === TRUE && $conn->query($sql4) === TRUE && $conn->query($sql5) === TRUE) {
    echo "New records inserted successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close connection
$conn->close();
?>
