<?php
require_once('vendor/autoload.php');  // Ensure the path is correct for your project structure

// Database connection
$servername = "localhost";
$username = "root";  // Update with your DB username
$password = "";      // Update with your DB password
$dbname = "cee_db";  // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get examinee_id from the POST request
$exmne_id = $_POST['exmne_id'];

// Fetch examinee details from the database
$sql = "SELECT * FROM examinee_tbl WHERE exmne_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $exmne_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Check if user exists
if ($user) {
    // Create PDF in landscape format
    $pdf = new TCPDF('L', 'mm', 'A4'); // 'L' for landscape
    $pdf->AddPage();

    // Set font
    $pdf->SetFont('helvetica', 'B', 18);

    // Add College Heading
    $pdf->Cell(0, 10, 'BVVS ENGINEERING COLLEGE', 0, 1, 'C');
    $pdf->Ln(10);  // Line break
    
    // Add Hall Ticket Heading
    $pdf->SetFont('helvetica', 'B', 16);
    $pdf->Cell(0, 10, 'Hall Ticket', 0, 1, 'C');
    $pdf->Ln(20);  // Line break

    // Set font for the details section
    $pdf->SetFont('helvetica', '', 12);

    // Add user details
    $pdf->Cell(0, 10, 'Examinee ID: ' . $user['exmne_id'], 0, 1);
    $pdf->Cell(0, 10, 'Full Name: ' . $user['exmne_fullname'], 0, 1);
    $pdf->Cell(0, 10, 'Course: ' . $user['exmne_course'], 0, 1);
    $pdf->Cell(0, 10, 'Gender: ' . $user['exmne_gender'], 0, 1);
    $pdf->Cell(0, 10, 'Date of Birth: ' . $user['exmne_birthdate'], 0, 1);
    $pdf->Cell(0, 10, 'Year Level: ' . $user['exmne_year_level'], 0, 1);
    $pdf->Cell(0, 10, 'Email: ' . $user['exmne_email'], 0, 1);
    $pdf->Cell(0, 10, 'Password: ' . $user['exmne_password'], 0, 1);
    $pdf->Cell(0, 10, 'Status: ' . $user['exmne_status'], 0, 1);
    $pdf->Cell(0, 10, '*login for exam with email and password given above', 0, 1, 'C');

    // Output the PDF as a download
    $pdf->Output('HT_' . $user['exmne_fullname'] . '#' . $user['exmne_id'] . '.pdf', 'D');

    // Close the connection
    $conn->close();

    // Display JavaScript alert after PDF is generated and downloaded
    echo "<script>alert('Hall Ticket Generated Successfully');</script>";
} else {
    echo "No user found with the provided ID.";
    $conn->close();
}
?>
