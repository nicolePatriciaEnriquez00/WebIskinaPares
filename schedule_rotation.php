<?php
// Initialize connection variables
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "iskina_pares";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$branches = [];
$scheduleGenerated = false;
$message = '';
$employeeList = [];
$scheduleSummary = [];
$error = 0;
$employeeName = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Step 1: Branches and Date range selected
    if (isset($_POST['submit_step1'])) {
        if (!empty($_POST['branch']) && !empty($_POST['start_date']) && !empty($_POST['end_date']) && !empty($_POST['day_off'])) {
            $branches = array_unique($_POST['branch']);
            $start_date = $_POST['start_date'];
            $end_date = $_POST['end_date'];
            $dayOff = $_POST['day_off'];

            // Fetch employees for the selected branches
            foreach ($branches as $branch) {
                $stmt = $conn->prepare("
                    SELECT id, employee_name 
                    FROM employees 
                    WHERE branch_id = (
                        SELECT id 
                        FROM branches 
                        WHERE branch_name = ?
                    )
                ");
                $stmt->bind_param("s", $branch);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $employeeList[$branch][] = $row;
                    }
                } else {
                }
                $stmt->close();
            }

            if (empty($employeeList)) {
                $message = "<p>No employees found for the selected branches.</p>";
            }
        } else {
            $message = "<p>Please select at least one branch, start date, end date, and a day off.</p>";
        }
    }

    // Step 2: Handle employee selection and save schedule to database
    if (isset($_POST['submit_step2'])) {
        if (!empty($_POST['employees']) && !empty($_POST['start_date']) && !empty($_POST['end_date']) && !empty($_POST['day_off']) && !empty($_POST['branch'])) {
            $selectedEmployees = $_POST['employees'];
            $start_date = $_POST['start_date'];
            $end_date = $_POST['end_date'];
            $dayOff = $_POST['day_off'];
            $branches = $_POST['branch'];

            // Insert the schedule into the database
            foreach ($selectedEmployees as $employeeId) {
                foreach ($branches as $branch_name) {
                    $branchStmt = $conn->prepare("SELECT id FROM branches WHERE branch_name = ?");
                    $branchStmt->bind_param("s", $branch_name);
                    $branchStmt->execute();
                    $branchResult = $branchStmt->get_result();
                    $branchRow = $branchResult->fetch_assoc();
                    $branch_id = $branchRow['id'];

                    if ($branch_id) {
                        $checkStmt = $conn->prepare("
                            SELECT id FROM schedules 
                            WHERE employee_id = ? 
                            AND branch_id = ? 
                            AND start_date = ? 
                            AND end_date = ? 
                            AND day_off = ?
                        ");
                        $checkStmt->bind_param("iisss", $employeeId, $branch_id, $start_date, $end_date, $dayOff);
                        $checkStmt->execute();
                        $checkStmt->store_result();

                        if ($checkStmt->num_rows > 0) {
                            $error = 1;
                            echo "<script>console.log('Duplicate schedule found for Employee ID: $employeeId in Branch ID: $branch_id');</script>";
                        } else {
                            $stmt = $conn->prepare("
                                INSERT INTO schedules (employee_id, branch_id, start_date, end_date, day_off)
                                VALUES (?, ?, ?, ?, ?)
                            ");
                            $stmt->bind_param("iisss", $employeeId, $branch_id, $start_date, $end_date, $dayOff);

                            if ($stmt->execute()) {
                                $scheduleSummary[$branch_name][] = [
                                    'employee_id' => $employeeId,
                                    'employee_name' => $employeeName,
                                    'start_date' => $start_date,
                                    'end_date' => $end_date,
                                    'day_off' => $dayOff
                                ];
                                echo "<script>console.log('Schedule added successfully for Employee ID: $employeeId');</script>";
                            } else {
                                echo "<script>console.log('Error inserting schedule: " . $stmt->error . "');</script>";
                            }
                            $stmt->close();
                        }
                        $checkStmt->close();
                    }
                    $branchStmt->close();
                }
            }

            if ($error == 1) {
                $scheduleGenerated = false;
                echo "<script>alert('Duplicate schedule found!');</script>";
            } else {
                $message = "Schedule generated and submitted successfully!";
                $scheduleGenerated = true;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<link rel="stylesheet" href="CSS/schedule_rotation.css ">
<head>
    <meta charset="UTF-8">
    <title>Employee Form</title>
    <script>
    window.onload = function() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('status') && urlParams.get('status') === 'success') {
            alert('Employee added successfully!');
        }
    };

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
</head>

<body>
    <div class="container">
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

        <!-- Form Section (HTML and PHP combined) -->
        <div class="content">
        <div class="sched_rot">LIST OF SUPERVISOR</div>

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
            <?php
            if (!$scheduleGenerated) { 
                
                // If the schedule has not been generated yet, show form
                if (empty($employeeList)) {
            ?>
                            
            <form method="POST" action="" class="form">
                
                <div class="row-form">
                    <div class="form-section">
                    <!--    <h2>Select Branches and Date Range</h2> -->
                    </div>
                </div>
                <h1>Branches:</h1><br>
                <div class="branch-checkboxes">
                    <?php
                            // Fetch all branches from the database
                            $branchesStmt = $conn->prepare("SELECT branch_name FROM branches");
                            if ($branchesStmt === false) {
                                die("Prepare failed: " . htmlspecialchars($conn->error));
                            }
                            $branchesStmt->execute();
                            $branchesResult = $branchesStmt->get_result();
                            while ($branchRow = $branchesResult->fetch_assoc()) {
                                $branchName = htmlspecialchars($branchRow['branch_name']);
                                $isChecked = isset($branches) && in_array($branchName, $branches) ? 'checked' : '';  // Check if branch is selected
                                echo "<div class='branch-group'>";
                                echo "<input type='checkbox' name='branch[]' value=\"$branchName\" id=\"branch_$branchName\" $isChecked> ";
                                echo "<label for=\"branch_$branchName\">$branchName</label>";
                                echo "</div>";
                            }
                            $branchesStmt->close();
                            ?>

                </div><br>
                <div class="row-form">
                    <div>
                        <label for="start_date">Start Date:</label><br>
                        <input type="date" name="start_date" id="start_date" required
                            value="<?php echo isset($_POST['start_date']) ? $_POST['start_date'] : ''; ?>"><br><br>
                    </div>
                    <div>
                        <label for="end_date">End Date:</label><br>
                        <input type="date" name="end_date" id="end_date" required
                            value="<?php echo isset($_POST['end_date']) ? $_POST['end_date'] : ''; ?>"><br><br>
                    </div>
                </div>
                <label for="day_off">Select Day Off:</label><br>
                <select name="day_off" id="day_off" required>
                    <?php
                            $daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                            foreach ($daysOfWeek as $day) {
                                $selectedDay = isset($_POST['day_off']) && $_POST['day_off'] === $day ? 'selected' : '';
                                echo "<option value=\"$day\" $selectedDay>$day</option>";
                            }
                            ?>
                </select><br><br>
                <div>
                    <button type="submit" name="submit_step1">Next</button>
                </div>

            
            <?php
                } else {
                ?>
            <form method="POST" class="form">
                <!-- Step 2: Select employees -->
                <div class="row-form">
                    <div class="form-section">
                        <h2>Employees</h2>
                    </div>
                </div>

                <div class="branch-checkboxes">
                    <!-- Display each branch with employees -->
                    <?php foreach ($employeeList as $branch => $employees): ?>
                    <div class="branch-group three-column-grid">
                        <strong><?php echo htmlspecialchars($branch); ?></strong>
                        <div class="employee-checkboxes">
                            <?php foreach ($employees as $employee): ?>
                            <div>
                                <input type="checkbox" name="employees[]"
                                    value="<?php echo htmlspecialchars($employee['id']); ?>"
                                    id="employee_<?php echo htmlspecialchars($employee['id']); ?>">
                                <label
                                    for="employee_<?php echo htmlspecialchars($employee['id']); ?>"><?php echo htmlspecialchars($employee['employee_name']); ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Hidden inputs for selected branch, date range, and day off -->
                <?php foreach ($branches as $branch): ?>
                <input type="hidden" name="branch[]" value="<?php echo htmlspecialchars($branch); ?>">
                <?php endforeach; ?>
                <input type="hidden" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>">
                <input type="hidden" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>">
                <input type="hidden" name="day_off" value="<?php echo htmlspecialchars($dayOff); ?>">

                <!-- Centered Submit Button at the Bottom -->
                           <button type="button" onclick="history.back()">Back</button>
                           <button type="submit" name="submit_step2">Submit</button>
            </form>
            <?php
                }
            } else {  // Display the summary after schedule is generated
                ?>

<form method="POST" class="form">
                
                <div class="row-form">
                    <div class="form-section">
            <div class="schedule-summary">
                <h2>Generated Schedule Summary</h2>
                <?php
                    foreach($scheduleSummary as $branch => $schedules) {
                        echo "<h3>Branch: " . htmlspecialchars($branch) . "</h3>";
                        echo "</ul>";
                        
                        foreach($schedules as $schedule) {
                           // echo "<li>";
                            echo "</li><strong><br>Employee ID:</strong> " . htmlspecialchars($schedule['employee_id']) . "<br>";
                            echo "<strong>Name:</strong> " . (isset($schedule['employee_name']) ? htmlspecialchars($schedule['employee_name']) : 'N/A') . "<br>";
                            echo "<strong>Start Date:</strong> " . htmlspecialchars($schedule['start_date']) . "<br>";
                            echo "<strong>End Date:</strong> " . htmlspecialchars($schedule['end_date']) . "<br>";
                            echo "<strong>Day Off:</strong> " . htmlspecialchars($schedule['day_off']);
                            echo "</li><br>";
                        }

                        echo "</ul><br>";
                    }
                    ?>
                    <br>
                <button type="button" onclick="history.back()">Back</button>
                <button type="button" name=button-no-decoration><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?> " style="text-decoration: none; color: white;">New Schedule</a></button>
            </div>
                  </form>
            <?php } ?>
        </div>
    </div>
    <?php
    // Close the database connection
    $conn->close();
    ?>

</body>

</html>