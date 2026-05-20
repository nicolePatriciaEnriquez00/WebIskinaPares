<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "iskina_pares";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Attendance Sheet</title>
    <link rel="stylesheet" href="css/attendance_sheet.css ">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <script>
    function toggleDropdown(event) {
        event.preventDefault(); // Prevent default link action
        const dropdown = event.target.nextElementSibling; // Get the dropdown menu

        if (dropdown.style.display === "block") {
            dropdown.style.display = "none"; // Hide the dropdown
        } else {
            dropdown.style.display = "block"; // Show the dropdown

            // Automatically scroll the page to the dropdown
            dropdown.scrollIntoView({
                behavior: "smooth", // Smooth scroll effect
                block: "nearest" // Adjust scrolling so the dropdown is visible
            });
        }
    }

    function toggleFilter() {
        const filterDropdown = document.getElementById("filterDropdown");
        filterDropdown.style.display =
            filterDropdown.style.display === "block" ? "none" : "block";
    }
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
        <h1>ATTENDANCE RECORDS</h1>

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
        <!-- Attendance Overview -->
        <h3>ATTENDANCE OVERVIEW</h3>
        <div class="attendance-overview">
            <button>CALENDAR</button>
            <button>ATTENDANCE SLIP</button>
        </div>
        <div class="attendance-overview_two">
            <button>WEEKLY</button>
            <button>MONTHLY</button>
            <button>YEARLY</button>
        </div>

        <!-- Attendance Table -->
        <table>
            <thead>
                <tr>
                    <th>EMPLOYEE ID</th>
                    <th>NAME</th>
                    <th>BRANCH</th>
                    <th>DATE</th>
                    <th>TIME IN</th>
                    <th>TIME OUT</th>
                    <th>EDIT/ARCHIVE</th>
                </tr>
            </thead>
            <tbody id="attendanceTableBody">
            </tbody>
        </table>

        <!-- Attendance Breakdown -->
        <h2>ATTENDANCE BREAKDOWN</h2>
        <table style="margin: auto;">
            <thead>
                <tr>
                    <th>TOTAL PRESENT</th>
                    <th>TOTAL ABSENT</th>
                    <th>TOTAL LEAVES</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>20</td>
                    <td>5</td>
                    <td>2</td>
                </tr>
            </tbody>
        </table>
    </div>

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