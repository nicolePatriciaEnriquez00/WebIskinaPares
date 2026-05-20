<?php
// Set the appropriate headers for the response
header('Content-Type: application/json');

// If it's a POST request, initiate the scan with the ESP8266
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Define the ESP8266 URL where scanning is triggered
    $esp_url = "http://192.168.254.105/scan";  // Replace with the actual IP or domain of ESP8266

    // Data to send in the request (can include additional parameters as needed)
    $data = http_build_query([]);

    // Setup the HTTP request context
    $options = [
        "http" => [
            "header" => "Content-Type: application/x-www-form-urlencoded\r\n",
            "method" => "POST",
            "content" => $data
        ]
    ];

    // Create the stream context for the request
    $context = stream_context_create($options);
    // Send the request and get the result from ESP8266
    $result = file_get_contents($esp_url, false, $context);
    

    // Return a JSON response based on the result
    if ($result === "success") {
        echo json_encode(["status" => "success", "message" => "Fingerprint scanned and saved successfully!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to scan fingerprint."]);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fingerprint Scanner</title>
    <style>
        /* Basic styling for the UI */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4;
        }
        .container {
            text-align: center;
            padding: 20px;
            background-color: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        button {
            padding: 15px 30px;
            font-size: 18px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            width: 300px;
            text-align: center;
        }
        .modal .button {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Fingerprint Scanner</h1>
        <button onclick="startScan()">Start Fingerprint Scan</button>
    </div>

    <!-- Modal for showing scan status -->
    <div id="scanModal" class="modal">
        <div class="modal-content">
            <p id="scanMessage">Scanning...</p>
            <button class="button" onclick="closeModal()">Close</button>
        </div>
    </div>

    <script>
        // Function to trigger the fingerprint scan via AJAX
        function startScan() {
            // Show the modal
            document.getElementById("scanModal").style.display = "flex";
            document.getElementById("scanMessage").textContent = "Scanning... Please wait.";

            // Send POST request to the PHP script to initiate the scan
            fetch(window.location.href, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                // Handle response and update UI based on result
                if (data.status === "success") {
                    document.getElementById("scanMessage").textContent = data.message;
                } else {
                    document.getElementById("scanMessage").textContent = data.message;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById("scanMessage").textContent = "An error occurred.";
            });
        }

        // Function to close the modal
        function closeModal() {
            document.getElementById("scanModal").style.display = "none";
        }
    </script>

</body>
</html>
