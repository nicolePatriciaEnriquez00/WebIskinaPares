<?php
session_start();

$host = "localhost";
$username = "root";  // Change if needed
$password = "";      // Change if needed
$database = "iskina_pares";  // Database name

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // Enables MySQL errors to show in the browser
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize employee data array with default values
$employeeData = [
    'employee_id' => '',
    'fingerprint_id' => '',
    'branch' => '',
    'position' => '',
    'first_name' => '',
    'middle_name' => '',
    'last_name' => '',
    'suffix' => '',
    'age' => '',
    'birthday' => '',
    'place_birth' => '',
    'gender' => '',
    'address' => '',
    'email' => '',
    'start_date' => '',
    'department' => '',
    'supervisor' => '',
    'employee_type' => '',
    'employee_status' => '',
    'role' => '',
    'pagibig_no' => '',
    'philhealth_no' => '',
    'sss_no' => '',
    'tin_no' => '',
    'emergency_contact_person' => '',
    'contact_no' => '',
    'relationship' => '',
    'photo' => '',
];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submitBtn'])) {
    // Populate employee data array from POST data
    foreach ($employeeData as $key => &$value) {
        $value = $_POST[$key] ?? '';
    }

    // Populate employee data array from POST data
    foreach ($employeeData as $key => &$value) {
        $value = $_POST[$key] ?? '';
    }

    $employeeData['name'] = trim($employeeData['first_name'] . ' ' . $employeeData['middle_name'] . ' ' . $employeeData['last_name']);

    // Handle photo upload if available
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'UPLOADS/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $targetFilePath = $uploadDir . basename($_FILES['photo']['name']);
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetFilePath)) {
            $employeeData['photo'] = $targetFilePath;
        } else {
            echo 'Error uploading file';
        }
    }

    // Prepare SQL statement and check for errors
    $stmt = $conn->prepare("INSERT INTO employees_employee_form 
    (employee_id, fingerprint_id, branch, position, first_name, middle_name, last_name, suffix, age, birthday, place_birth, gender, address, email, start_date, department, supervisor, employee_type, employee_status, role, pagibig_no, philhealth_no, sss_no, tin_no, emergency_contact_person, contact_no, relationship, photo) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
    die('Prepare failed: ' . htmlspecialchars($conn->error));
    }

    // Bind parameters
    // Corrected bind_param statement
    $stmt->bind_param(
        "ssssssssssssssssssssssssssss",
        $employeeData['employee_id'],
        $employeeData['fingerprint_id'],
        $employeeData['branch'],
        $employeeData['position'],
        $employeeData['first_name'],
        $employeeData['middle_name'],
        $employeeData['last_name'],
        $employeeData['suffix'],
        $employeeData['age'],
        $employeeData['birthday'],
        $employeeData['place_birth'],
        $employeeData['gender'],
        $employeeData['address'],
        $employeeData['email'],
        $employeeData['start_date'],
        $employeeData['department'],
        $employeeData['supervisor'],
        $employeeData['employee_type'],
        $employeeData['employee_status'],
        $employeeData['role'],
        $employeeData['pagibig_no'],
        $employeeData['philhealth_no'],
        $employeeData['sss_no'],
        $employeeData['tin_no'],
        $employeeData['emergency_contact_person'],
        $employeeData['contact_no'], 
        $employeeData['relationship'],
        $employeeData['photo']

);

    // Step 3: Attempt to execute the statement and debug
    try {
        if ($stmt->execute()) {
            echo "<script>
                    alert('Employee added successfully!');
                    window.location.href = 'employees_create_account.php';
                  </script>";
            exit;
        }
    } catch (Exception $e) {
        echo "<p>Error executing the statement: " . $e->getMessage() . "</p>";
    }

    echo "<p>Execution failed; data not saved to the database.</p>";
}

// Profile photo update for admin
if (isset($_POST['update_profile_photo'])) {
    if (isset($_FILES['admin_photo']) && $_FILES['admin_photo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/admin/';
        $photoName = basename($_FILES['admin_photo']['name']);
        $targetFilePath = $uploadDir . $photoName;

        // Ensure the upload directory exists and is writable
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        if (move_uploaded_file($_FILES['admin_photo']['tmp_name'], $targetFilePath)) {
            $stmt = $conn->prepare("UPDATE admin SET photo = ? WHERE admin_id = 1");
            $stmt->bind_param("s", $targetFilePath);
            $stmt->execute();
        } else {
            die('Error uploading admin photo.');
        }
    }
}

// Close database connection
if ($conn) {
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Account Setting</title>
    <link rel="stylesheet" href="CSS/account_setting.css">
    <script>
        window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('status') && urlParams.get('status') === 'success') {
                alert('Employee added successfully!');
            }
        };
    </script>
</head>

<body>
<aside class="sidebar">
        <div class="profile">
            <img src="<?php echo htmlspecialchars($adminPhoto); ?>" alt="Admin Profile" class="profile-pic"
                onclick="document.getElementById('admin-photo-input').click();">
            <form method="POST" enctype="multipart/form-data">
                <input type="file" id="admin-photo-input" name="admin_photo" style="display:none;"
                    onchange="this.form.submit();">
                <input type="hidden" name="update_profile_photo" value="1">
            </form>
            <p>Hello Admin</p>
        </div>
        <nav class="menu">
        <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li>
                    <a href="#" class="dropdown-toggle" onclick="toggleDropdown(event)">Account Management</a>
                    <ul class="dropdown" style="display: none;">
                        <li><a href="personal_information.php">Personal Information</a></li>
                        <li><a href="account_settings.php">Account Settings</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#" class="dropdown-toggle" onclick="toggleDropdown(event)">Employee Management</a>
                    <ul class="dropdown" style="display: none;">
                        <li><a href="employee_form.php">Employee Form and Account</a></li>
                        <li><a href="list_of_employees.php">List of Employees</a></li>
                        <li><a href="supervisor_form.php">Supervisor Form</a></li>
                        <li><a href="position_form.php">Position Form</a></li>
                        <li><a href="list_of_supervisors.php">List of Supervisors</a></li>
                        <li><a href="list_of_positions.php">List of Positions</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#" class="dropdown-toggle" onclick="toggleDropdown(event)">Scheduling and Attendance</a>
                    <ul class="dropdown" style="display: none;">
                        <li><a href="schedule_rotation.php">Schedule Rotation</a></li>
                        <li><a href="attendance_sheet.php">Attendance Sheet</a></li>
                        <li><a href="time_tracking_sheet.php">Time Tracking Sheet</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#" class="dropdown-toggle" onclick="toggleDropdown(event)">Payroll Management</a>
                    <ul class="dropdown" style="display: none;">
                        <li><a href="payroll_computations.php">Payroll Computations</a></li>
                        <li><a href="payroll_reports.php">Payroll Reports</a></li>
                        <li><a href="payroll_setup.php">Payroll Setup</a></li>
                        <li><a href="payroll_configuration_settings.php">Payroll Configuration Settings</a></li>
                    </ul>
                </li>
                <li>
                    <a href="" class="dropdown-toggle" onclick="toggleDropdown(event)">Fingerprint Management</a>
                    <ul class="dropdown" style="display: none;">
                        <li><a href="fingerprint_scanner_form.php">Fingerprint Scanner Form</a></li>
                        <li><a href="list_of_fingerprint_scanners.php">List of Fingerprint Scanners</a></li>
                    </ul>
                </li>
                <li>
                    <a href="leave_request.php" class="dropdown-toggle" onclick="toggleDropdown(event)">Leave
                        Requests</a>
                    <ul class="dropdown" style="display: none;">
                        <li><a href="leave_request_form.php">Leave Request Form</a></li>
                        <li><a href="leave_request_approval.php">Leave Request Approval</a></li>
                    </ul>
                </li>
                <li>
                    <a href="branch_branch_form.php" class="dropdown-toggle" onclick="toggleDropdown(event)">Branch</a>
                    <ul class="dropdown" style="display: none;">
                        <li><a href="branch_form.php">Branch Form</a></li>
                        <li><a href="list_of_branches.php">List of Branches</a></li>
                    </ul>
                </li>
                <li>
                    <a href="" class="dropdown-toggle" onclick="toggleDropdown(event)">Announcements</a>
                    <ul class="dropdown" style="display: none;">
                        <li><a href="announcement_form.php">Announcement Form</a></li>
                        <li><a href="announcement_board.php">Announcement Board</a></li>
                    </ul>
                </li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </aside>
        <div class="content">
        <!-- Attendance Records Header -->
        <h1>YOUR NAME</h1>


        <!-- END OF NAVIGATION BAR - DASHBOARD -->
           <!-- Main Content -->
    <main class="main-content">
      <div class="form-container">
        <form method="POST" action="index.php">
          <!-- Account Information Section -->
          <div class="section">
            <div class="section-title">ACCOUNT INFORMATION</div>
            <div class="form-row">
              <label>Email</label>
              <div class="output">admin@example.com</div>
            </div>
            <div class="form-row">
              <label>Contact no.</label>
              <div class="output">09123456789</div>
            </div>
          </div>

<!-- Security Settings Section -->
<div class="section">
  <div class="section-title">SECURITY SETTINGS</div>
  <div class="form-row">
    <label for="change-password">Change Password</label>
    <input type="password" id="change-password" name="change_password" placeholder="Enter new password" required>
  </div>
  <div class="form-row">
    <button type="button" class="edit-button">EDIT</button>
  </div>
  <div class="form-row">
    <label for="current-password">Current Password</label>
    <input type="password" id="current-password" name="current_password" placeholder="Enter current password" required>
  </div>
  <div class="form-row">
    <label for="new-password">New Password</label>
    <input type="password" id="new-password" name="new_password" placeholder="Enter new password" required>
  </div>
  <div class="form-row">
    <label for="confirm-password">Confirm Password</label>
    <input type="password" id="confirm-password" name="confirm_password" placeholder="Confirm new password" required>
  </div>
  <button type="submit" class="button">SAVE</button>
</div>

        </form>
      </div>
    </main>

       

    <script>
        function checkEmail() {
            const emailInput = document.getElementById('email');
            let emailValue = emailInput.value.trim();

            if (emailValue && !emailValue.includes('@')) {
                emailValue += '@gmail.com';
                emailInput.value = emailValue;
            }

            if (emailInput.checkValidity()) {
                alert('Email is valid: ' + emailInput.value);

            } else {
                alert('Please enter a valid email address.');
                emailInput.focus();
            }
        }

        function toggleDropdown(event) {
            event.preventDefault();
            const dropdown = event.target.nextElementSibling;
            if (dropdown.style.display === "none" || dropdown.style.display === "") {
                dropdown.style.display = "block";
            } else {
                dropdown.style.display = "none";
            }
        }

        function previewImage(event) {
            const photoPreview = document.getElementById('photo-preview');
            photoPreview.src = URL.createObjectURL(event.target.files[0]);
            photoPreview.onload = function() {
                URL.revokeObjectURL(photoPreview.src);
            };

        };
    </script>

</body>

</html>