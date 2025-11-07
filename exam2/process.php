<?php
require 'phpqrcode/qrlib.php';
// Database connection details
$servername = "localhost"; // Database server
$username = "root";        // Database username
$password = "";            // Database password
$dbname = "cee_db";        // Database name

// Create a connection to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check if the connection was successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the student name and email from the form
    $student_name = $_POST['student_name'];
    $student_email = $_POST['student_email'];

    // Prepare the SQL query to fetch the student ID based on name and email
    $sql = "SELECT exmne_id FROM examinee_tbl WHERE exmne_fullname = ? AND exmne_email = ?";
    $stmt = $conn->prepare($sql);

    // Bind the parameters to the SQL query
    $stmt->bind_param("ss", $student_name, $student_email);
    
    // Execute the query
    $stmt->execute();
    
    // Bind the result
    $stmt->bind_result($student_id);
}


if ($stmt->fetch()) {
    echo "<h2>Student ID Found: " . htmlspecialchars($student_id) . "</h2>";
    // echo "<br>";
    echo "<h2>Student Name: " . $student_name . "</h2>";
    $qrData = $student_id;
    $qrFile = "qrcodes/" . preg_replace('/[^a-zA-Z0-9_]/', '_', $student_name) . ".png";

    // Create QR code
    QRcode::png($qrData, $qrFile, QR_ECLEVEL_L, 4);
    
    // echo "Registration Alredy Done. QR Code generated: <br>";
    echo "<h4> QR Generated Successfully</h4>";
    echo "<img src='$qrFile' alt='QR Code' style='height:250px;width:250px;'>";
} else {
    echo "<p>No matching student found. Please check the name and email.</p>";
}
// Close the database connection
$conn->close();
?>
