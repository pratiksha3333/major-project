<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Hall Ticket</title>
</head>
<body>
    <h1>Generate Hall Ticket</h1>
    <form method="POST" action="generate_pdf.php">
        <label for="exmne_id">Enter Examinee ID:</label>
        <input type="text" id="exmne_id" name="exmne_id" required>
        <button type="submit">Generate Hall Ticket</button>
    </form>
</body>
</html> -->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Hall Ticket</title>
    <style>
        #qr-reader {
            width: 100%;
            height: 400px;
            border: 2px solid #ddd; /* Optional: add border to see the QR scanner container */
        }
        #qr-result {
            margin-top: 10px;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <h1>Generate Hall Ticket</h1>
    <h2>Scan QR</h2>
    <!-- QR code scanner container -->
    <div id="qr-reader"></div>
    <div id="qr-result"></div>

    <form id="hallTicketForm" method="POST" action="generate_pdf.php" style="display:none;">
        <input type="hidden" id="exmne_id" name="exmne_id">
        <button type="submit" style="height:35px;width:200px;background-color:black;border:none;border-radius:15px;color:white;font-size:20px;">Generate Hall Ticket</button>
    </form>
     <!-- Upload QR Code Image Button -->
      <h4><i>or</i></h4>
      <h2>Upload QR image from local storage</h2>
     <input type="file" id="image-input" accept="image/*" />

<!-- Include QR code scanner script -->
<script src="https://unpkg.com/html5-qrcode/minified/html5-qrcode.min.js"></script>

    <!-- Correct CDN for html5-qrcode library -->
    <!-- <script src="https://unpkg.com/html5-qrcode/minified/html5-qrcode.min.js"></script> -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js" integrity="sha512-r6rDA7W6ZeQhvl8S7yRVQUKVHdexq+GAlNkNNqVC7YyIV+NwqCTJe2hDWCiffTyRNOeGEzRRJ9ifvRm/HCzGYg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        // Initialize QR scanner
        const html5QrCode = new Html5Qrcode("qr-reader");
        // html5QrCode.style.width = "200px";
        // html5QrCode.style.height = "100px";
        // Function to handle QR code scan result
        function onScanSuccess(decodedText, decodedResult) {
            // Set the exmne_id to the hidden field
            document.getElementById("exmne_id").value = decodedText;

            // Display the ID and submit the form
            document.getElementById("qr-result").innerHTML = "Scanned Examinee ID: " + decodedText;
            document.getElementById("hallTicketForm").style.display = "block";  // Show form after QR scan
            html5QrCode.stop(); // Stop scanning after successful scan
        }

        // Function to handle errors during scanning
        function onScanError(errorMessage) {
            // Handle scanning error (optional)
            console.error(errorMessage);
        }

        // Start the QR Code scanner
        html5QrCode.start(
            { facingMode: "environment" }, // Use rear camera
            {
                fps: 10, // Frame rate
                qrbox: 250, // QR code box size
            },
            onScanSuccess,
            onScanError
        ).catch((err) => {
            // Handle error if QR scanning cannot start
            console.error(err);
        });

        // Function to handle QR code scan from an image
        function scanFromImage(file) {
            // Use html5-qrcode's scanFile method directly with the image file
            html5QrCode.scanFile(file, false).then((decodedText) => {
                // Set the exmne_id to the hidden field
                document.getElementById("exmne_id").value = decodedText;

                // Display the scanned ID and show the form
                document.getElementById("qr-result").innerHTML = "Scanned Examinee ID: " + decodedText;
                document.getElementById("hallTicketForm").style.display = "block";  // Show form after QR scan
            }).catch((err) => {
                console.error("Error scanning QR code from image: ", err);
            });
        }

        // Event listener for image file input
        document.getElementById("image-input").addEventListener("change", function(event) {
            const file = event.target.files[0];
            if (file) {
                scanFromImage(file); // Scan the QR code from the uploaded image
            }
        });
    </script>
</body>
</html>
