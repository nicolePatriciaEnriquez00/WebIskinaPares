<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Communicate with ESP8266 via HTTP to start scanning
    $esp_url = "http://esp8266.local/scan"; // Replace with ESP8266's IP or endpoint
    $data = http_build_query([]);

    // Setup HTTP request
    $options = [
        "http" => [
            "header" => "Content-Type: application/x-www-form-urlencoded\r\n",
            "method" => "POST",
            "content" => $data
        ]
    ];


    $context = stream_context_create($options);

    var_dump($context);

    $result = file_get_contents($esp_url, false, $context);

    // Return result to frontend
    $response = [];
    if ($result === "success") {
        $response = ["status" => "success", "message" => "Fingerprint scanned and saved successfully!"];
    } else {
        $response = ["status" => "error", "message" => "Failed to scan fingerprint."];
    }
    // Encode the result as JSON for JavaScript to process
    echo json_encode($response);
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
        /* Simple modal styling */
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
            background: white;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
        }
    </style>
</head>
<body>

    <h2>Fingerprint Scanner</h2>
    <form id="scannerForm" method="POST">
        <button type="submit">Start Scanning</button>
    </form>

    <div id="responseModal" class="modal">
        <div class="modal-content">
            <p id="responseMessage"></p>
            <button onclick="closeModal()">Close</button>
        </div>
    </div>

    <script>
        document.getElementById('scannerForm').addEventListener('submit', function (e) {
            e.preventDefault(); // Prevent form submission

            fetch('http://localhost/SIAA/employee_form_fingerprint.php',  {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({}) // send an empty request body
            })

            .then(response => /*response.json()*/ console.log(response))
            .then(data => {
                showResponseModal(data);
            })
            .catch(error => {
                showResponseModal({ status: 'error' , message: error.message });
            });
        });

        function showResponseModal(data) {
            const modal = document.getElementById('responseModal');
            const message = document.getElementById('responseMessage');
            message.textContent = data.message;
            modal.style.display = 'flex';
        }

        function closeModal() {
            const modal = document.getElementById('responseModal');
            modal.style.display = 'none';
        }
    </script>

</body>
</html>