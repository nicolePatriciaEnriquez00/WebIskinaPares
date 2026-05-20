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
    'sex' => '',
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
    (employee_id, fingerprint_id, branch, position, first_name, middle_name, last_name, suffix, age, birthday, place_birth, sex, address, email, start_date, department, supervisor, employee_type, employee_status, role, pagibig_no, philhealth_no, sss_no, tin_no, emergency_contact_person, contact_no, relationship, photo) 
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
        $employeeData['sex'],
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
    <title>Employee Form</title>
    <link rel="stylesheet" href="css/employee_form.css">
    <script>
        window.onload = function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('status') && urlParams.get('status') === 'success') {
                alert('Employee added successfully!');
            }
        };
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                        <a href="#" class="dropdown-toggle" onclick="toggleDropdown(event)">Scheduling and
                            Attendance</a>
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
                        <a href="branch_branch_form.php" class="dropdown-toggle"
                            onclick="toggleDropdown(event)">Branch</a>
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
            <h1>EMPLOYEE FORM</h1>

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
            <!-- END OF NAVIGATION BAR - DASHBOARD -->

            <main class="content">
                <form method="POST" action="employees_employee_form.php" enctype="multipart/form-data">
                    <div class="employee-form">
                        <div class="form-row">
                            <p>PERSONAL INFORMATION</p>
                        </div>
                        <div class="form-row-first">
                            <div class="form-row">
                                <div class="photo-upload">
                                    <img id="photo-preview" src="default-profile-pic.jpg" alt="Photo Preview"
                                        onclick="document.getElementById('photo').click();">
                                    <input type="file" id="photo" name="photo" accept="image/*" required
                                        onchange="previewImage(event)">
                                </div>
                            </div>

                            <div class="form-row-content">
                                <div class="form-row">
                                    <div class="employee_id">
                                        <label for="employee_id">Employee ID:</label>
                                        <input type="text" name="employee_id" maxlength="12" required
                                            pattern="^0\d{11}$"
                                            onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                                    </div>

                                    <!-- Popup Form Trigger -->
                                    <button class="open-popup-btn-new">Add Fingerprint</button>

                                    <!-- Popup Form -->
                                    <div class="popup-form-container-new">
                                        <div class="popup-form-new">
                                            <span class="close-btn-new">&times;</span>
                                            <form>
                                                <div class="fingerprint-row">
                                                    <div class="fingerprint-column">
                                                        <label for="fingerprint1">SCAN FINGERPRINT 1</label>
                                                        <button class="scan-btn" onclick="scanFingerprint(1)">Add
                                                            1</button>
                                                    </div>
                                                    <div class="fingerprint-column">
                                                        <label for="fingerprint2">SCAN FINGERPRINT 2</label>
                                                        <button class="scan-btn" onclick="scanFingerprint(2)">Add
                                                            2</button>
                                                    </div>
                                                </div>
                                                <button type="submit_btn">Submit</button>
                                            </form>
                                        </div>
                                    </div>

                                </div>

                                <div class="form-row">
                                    <div class="branch">
                                        <label for="branch">Branch:</label>
                                        <select name="branch" id="branch" required>
                                            <option value="" disabled selected>Select Branch</option>
                                            <option value="Branch 1">Branch 1</option>
                                            <option value="Branch 2">Branch 2</option>
                                            <option value="Branch 3">Branch 3</option>
                                            <option value="Branch 3">Branch 4</option>
                                            <option value="Branch 3">Branch 5</option>
                                            <option value="Branch 3">Branch 6</option>
                                            <option value="Branch 3">Branch 7</option>
                                        </select>
                                    </div>

                                    <div class="position">
                                        <label for="position">Position:</label>
                                        <select name="position" id="position" required>
                                            <option value="" disabled selected>Select Position</option>
                                            <option value="Chief Executive Officer">Chief Executive Officer</option>
                                            <option value="Chief Operating Officer">Chief Operating Officer</option>
                                            <option value="Chief Financial Officer">Chief Financial Officer</option>
                                            <option value="Chief Operating Officer">Operations Manager</option>
                                            <option value="Human Resource Manager">Human Resource Manager</option>
                                            <option value="Cashier Manager">Cashier Manager</option>
                                            <option value="Assistant Manager">Assistant Manager</option>
                                            <option value="Lead Cook">Lead Cook</option>
                                            <option value="Cook">Cook</option>
                                            <option value="Dishwasher">Dishwasher</option>
                                            <option value="Waitstaff">Waitstaff</option>
                                            <option value="Maintenance">Maintenance</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="first-name">
                                <label for="first-name">First Name:</label>
                                <input type="text" id="first-name" name="first_name" required
                                    onkeypress="return /^[a-zA-Z\s]*$/.test(event.key)">
                            </div>

                            <div class="m-name">
                                <label for="m-name">Middle Name:</label>
                                <input type="text" id="mi" name="middle_name" required
                                    onkeypress="return /^[a-zA-Z\s]*$/.test(event.key)">
                            </div>

                            <div class="last-name">
                                <label for="last-name">Last Name:</label>
                                <input type="text" id="last-name" name="last_name" required
                                    onkeypress="return /^[a-zA-Z\s]*$/.test(event.key)">
                            </div>

                            <div class="suffix">
                                <label for="suffix">Suffix:</label>
                                <select name="suffix" id="suffix" required>
                                    <option value="" disabled selected>Select Suffix</option>
                                    <option value="Jr. Junior">Jr. Junior</option>
                                    <option value="Sr. Senior">Sr. Senior</option>
                                    <option value="II">II</option>
                                    <option value="III">III</option>
                                    <option value="IV">IV</option>
                                    <option value="Not Applicable">Not Applicable</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="age">
                                <label for="age">Age:</label>
                                <input type="number" id="age" placeholder="Age (18+)" required min="18" name="age"
                                    maxlength="2" required
                                    onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                            </div>

                            <div class="birthday">
                                <label for="birthday">Birthday:</label>
                                <input type="date" id="birthday" name="birthday" required>
                            </div>

                            <div class="place_birth">
                                <label for="place_birth">Place of Birth:</label>
                                <input type="text" id="place_birth" name="place_birth" required>
                            </div>

                            <div class="sex">
                                <label for="sex">Gender:</label>
                                <select name="sex" id="sex" required>
                                    <option value="" disabled selected>Select Sex</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="address">
                                <label for="address">Address:</label>
                                <input type="text" id="address" name="address" required>
                            </div>

                            <div class="email">
                                <label for="email">Email:</label>
                                <input type="email" id="email" name="email" placeholder="Email (e.g. user@example.com)"
                                    required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
                                    title="Please enter a valid email address.">
                            </div>
                        </div>

                        <div class="form-row">
                            <p>EMPLOYEE INFORMATION</p>
                        </div>
                        <div class="form-row">
                            <div class="start_date">
                                <label for="startdate">Start Date:</label>
                                <input type="date" name="start_date" required placeholder="Start Date">
                            </div>

                            <div class="department">
                                <label for="startdate">Deparment:</label>
                                <select name="department" id="department" required>
                                    <option value="" disabled selected>Select Department</option>
                                    <option value="Executive Management">Executive Management</option>
                                    <option value="Human Resources">Human Resources</option>
                                    <option value="Finance">Finance</option>
                                    <option value="Marketing">Marketing</option>
                                    <option value="Food Preparation">Food Preparation</option>
                                    <option value="Front of House">Front of House</option>
                                </select>
                            </div>

                            <!-- This is an ongoing process -->

                            <div class="supervisor">
                                <label for="startdate">Supervisor:</label>
                                <select name="supervisor" id="supervisor" required>
                                    <option value="" disabled selected>Select Supervisor</option>
                                    <option value="N/A">N/A</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="employee-type">
                                <label for="employee-type">Employee Type:</label>
                                <select name="employee_type" id="employee-type" required>
                                    <option value="" disabled selected>Select Employee Type</option>
                                    <option value="Full-time">Full-Time</option>
                                    <option value="Part-time">Part-Time</option>
                                </select>
                            </div>

                            <div class="employee-status">
                                <label for="employee-status">Employee Status:</label>
                                <select name="employee_status" id="employee-status" required>
                                    <option value="" disabled selected>Select Employee Status</option>
                                    <option value="Regular">Regular</option>
                                    <option value="Probationary">Probationary</option>
                                    <option value="Trainee">Trainee</option>
                                    <option value="Terminated">Terminated</option>
                                </select>
                            </div>

                            <div class="role">
                                <label for="role">Role:</label>
                                <select name="role" id="role" required>
                                    <option value="" disabled selected>Select Role</option>
                                    <option value="Admin">Administrator</option>
                                    <option value="Employee">Employee</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="pagibig_no">
                                <label for="pagibig_no">Pag-IBIG No:</label>
                                <input type="text" id="pagibig_no" name="pagibig_no" required
                                    onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                            </div>
                            <div class="philhealth_no">
                                <label for="philhealth_no">PhilHealth No:</label>
                                <input type="text" id="philhealth_no" name="philhealth_no" required
                                    onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                            </div>
                            <div class="sss_no">
                                <label for="sss_no">SSS No:</label>
                                <input type="text" id="sss_no" name="sss_no" required
                                    onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                            </div>
                            <div class="tin_no">
                                <label for="tin_no">TIN No:</label>
                                <input type="text" id="tin_no" name="tin_no" required
                                    onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                            </div>
                        </div>

                        <div class="form-row">
                            <p>INCASE OF EMERGENCY</p>
                        </div>

                        <div class="form-row">
                            <div class="contact-person">
                                <label for="contact-person">Contact Person:</label>
                                <input type="text" id="contact-person" name="emergency_contact_person" required
                                    onkeypress="return /^[a-zA-Z\s]*$/.test(event.key)">
                            </div>

                            <div class="contact-no">
                                <label for="contact-no">Contact No:</label>
                                <input type="text" name="contact_no" maxlength="11" required pattern="\d{11}"
                                    onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                            </div>

                            <div class="relationship">
                                <label for="relationship">Relationship:</label>
                                <select name="relationship" id="relationship" required>
                                    <option value="" disabled selected>Select Relationship</option>
                                    <option value="Full-time">Father</option>
                                    <option value="Mother">Mother</option>
                                    <option value="Sibling">Sibling</option>
                                    <option value="Child">Child</option>
                                    <option value="Spouse">Spouse</option>
                                    <option value="Guardian">Guardian</option>
                                    <option value="Relative">Relative</option>
                                    <option value="Friend">Friend</option>
                                </select>
                            </div>
                        </div>

                        <!--<form class="employee-form" action="employees_create_account.php" method="POST">-->

                        <!--<form method="POST" action="employees_create_account.php" enctype="multipart/form-data">-->

                        <div class="form-row">
                            <button type="submit" class="btn" name="submitBtn">Submit</button>
                        </div>
                </form>
            </main>
        </div>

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

            function toggleFilter() {
                const filterDropdown = document.getElementById("filterDropdown");
                filterDropdown.style.display =
                    filterDropdown.style.display === "block" ? "none" : "block";
            }

            // Get the popup elements with new class names
            const openPopupBtnNew = document.querySelector('.open-popup-btn-new');
            const popupFormContainerNew = document.querySelector('.popup-form-container-new');
            const closeBtnNew = document.querySelector('.close-btn-new');

            // Open the popup form
            openPopupBtnNew.addEventListener('click', () => {
                popupFormContainerNew.style.display = 'flex'; // Show the popup
            });

            // Close the popup form
            closeBtnNew.addEventListener('click', () => {
                popupFormContainerNew.style.display = 'none'; // Hide the popup
            });

            // Close the popup form if the user clicks outside of it
            window.addEventListener('click', (event) => {
                if (event.target === popupFormContainerNew) {
                    popupFormContainerNew.style.display = 'none'; // Hide the popup
                }
            });
        </script>
        <script>
            function populateAttendanceTable() {
                $.get('get_attendance.php', function(data) {
                    $('#attendanceTableBody').html(data);
                });
            };

            $(document).ready(function() {
                populateAttendanceTable();
                setInterval(populateAttendanceTable, 3000);
            });
        </script>
</body>

</html>