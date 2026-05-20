<?php
// Initialize variables for success/error messages
$message = "";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $employee_name = $_POST['employee_name'];
    $employee_id = $_POST['employee_id'];
    $leave_type = $_POST['leave_type'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $reason = $_POST['reason'];
    $branch = $_POST['branch'];
    $department = $_POST['department'];
    $position = $_POST['position'];

    // Calculate the number of leave days
    $start = new DateTime($start_date);
    $end = new DateTime($end_date);
    $interval = $start->diff($end);
    $leave_days = $interval->days + 1; // Adding 1 to include the start date

    // Example validation (you can add more)
    if (!empty($employee_name) && !empty($employee_id) && !empty($leave_type) && !empty($start_date) && !empty($end_date) && !empty($branch) && !empty($department) && !empty($position)) {
        // Connect to the database (modify credentials as needed)
        $conn = new mysqli('localhost', 'username', 'password', 'login_system'); // Use your own database name and credentials

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Prepared statement to insert the data into the database
        $stmt = $conn->prepare("INSERT INTO leave_requests (employee_name, employee_id, leave_type, start_date, end_date, reason, branch, department, position, leave_days) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssssi", $employee_name, $employee_id, $leave_type, $start_date, $end_date, $reason, $branch, $department, $position, $leave_days);

        // Execute query
        if ($stmt->execute()) {
            $message = "<div class='success-message'>Leave request submitted successfully!</div>";
        } else {
            $message = "<div class='error-message'>Error: " . $stmt->error . "</div>";
        }

        // Close statement and connection
        $stmt->close();
        $conn->close();
    } else {
        $message = "<div class='error-message'>All fields are required!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Request Form</title>
    <link rel="stylesheet" href="css/leave_request_form.css">
</head>

<body>
    <!--
    <div class="navbar">
        <a href="home.php">Home</a> Home link added 
    </div>
-->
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
        <h1>LEAVE REQUEST FORM</h1>
        <!-- Search Bar -->
        <div class="search-bar">
            <input type="text" placeholder="Search">
            <button>BRANCH</button>
            <button onclick="toggleFilter()">FILTER →</button>
            <div id="filterDropdown" class="filter-dropdown">
                <label>
                    <input type="checkbox" name="filter" value="employee_id"> Employee ID
                </label>
                <label>
                    <input type="checkbox" name="filter" value="name"> Name
                </label>
                <label>
                    <input type="checkbox" name="filter" value="branch"> Branch
                </label>
                <label>
                    <input type="checkbox" name="filter" value="position"> Position
                </label>
                <label>
                    <input type="checkbox" name="filter" value="department"> Department
                </label>
                <label>
                    <input type="checkbox" name="filter" value="date_hire"> Date Hire
                </label>
                <label>
                    <input type="checkbox" name="filter" value="status"> Status
                </label>
                <button class="save-button">Save</button>
            </div>
        </div>

    <form action="submit.php" method="POST">
        <div class="form-container">
            <!-- Employee Information -->
            <div class="section">
                <h3>Employee Information</h3>
                <div class="row">
                    <div class="form-field">
                        <label for="employee_id">Employee ID</label>
                        <input type="text" id="employee_id" name="employee_id" required>
                    </div>
                    <div class="form-field">
                        <label for="branch">Branch</label>
                        <select id="branch" name="branch">
                            <option value="">Select Branch</option>
                            <option value="branch1">Branch 1</option>
                            <option value="branch2">Branch 2</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="position">Position</label>
                        <select id="position" name="position">
                            <option value="">Select Position</option>
                            <option value="position1">Position 1</option>
                            <option value="position2">Position 2</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="department">Department</label>
                        <select id="department" name="department">
                            <option value="">Select Department</option>
                            <option value="hr">HR</option>
                            <option value="it">IT</option>
                            <option value="finance">Finance</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-field">
                        <label for="contact_no">Contact No.</label>
                        <input type="text" id="contact_no" name="contact_no" required>
                    </div>
                    <div class="form-field">
                        <label for="date_submitted">Date Submitted</label>
                        <input type="date" id="date_submitted" name="date_submitted" required>
                    </div>
                </div>
            </div>

            <!-- Leave Information -->
            <div class="section">
                <h3>Leave Information</h3>
                <div class="row">
                    <div class="form-field">
                        <label for="leave_type">Leave Type</label>
                        <select id="leave_type" name="leave_type" required>
                            <option value="">Select Type</option>
                            <option value="sick">Sick Leave</option>
                            <option value="vacation">Vacation Leave</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="leave_date">Leave Date</label>
                        <input type="date" id="leave_date" name="leave_date" required>
                    </div>
                    <div class="form-field">
                        <label for="from_date">From</label>
                        <input type="date" id="from_date" name="from_date" required>
                    </div>
                    <div class="form-field">
                        <label for="to_date">To</label>
                        <input type="date" id="to_date" name="to_date" required>
                    </div>
                    <div class="form-field">
                        <label for="total_leave_days">Total Leave Days</label>
                        <input type="number" id="total_leave_days" name="total_leave_days" required>
                    </div>
                    <div class="form-field">
                        <label for="reason">Reason For Leave</label>
                        <textarea id="reason" name="reason" maxlength="200" required></textarea>
                    </div>
                </div>
            </div>

            <!-- Approval Information -->
            <div class="section">
                <h3>Approval Information</h3>
                <div class="row">
                    <div class="form-field">
                        <label for="supervisor_name">Supervisor Name</label>
                        <input type="text" id="supervisor_name" name="supervisor_name">
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="section">
                <h3>Additional Information</h3>
                <div class="row">
                    <div class="form-field">
                        <label for="file_attachment">File Attachment</label>
                        <input type="file" id="file_attachment" name="file_attachment">
                    </div>
                </div>
            </div>
            <div class="form-footer">
                <button class="form-btn"type="submit">Submit</button>
            </div>
        </div>
    </form>
</div>
<div>

    <script>
        function toggleDropdown(event) {
        event.preventDefault(); // Prevents the default link behavior
        const dropdown = event.target.nextElementSibling; // Finds the next sibling (the dropdown list)
        if (dropdown.style.display === "none" || dropdown.style.display === "") {
            dropdown.style.display = "block"; // Show the dropdown
        } else {
            dropdown.style.display = "none"; // Hide the dropdown
        }
    }

    function toggleFilter() {
            const filterDropdown = document.getElementById("filterDropdown");
            filterDropdown.style.display =
                filterDropdown.style.display === "block" ? "none" : "block";
        }
</script>

</body>
</html>