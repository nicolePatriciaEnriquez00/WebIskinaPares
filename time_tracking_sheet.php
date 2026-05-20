<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Time Tracking Sheet</title>
    <link rel="stylesheet" href="css/time_tracking_sheet.css">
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
                        <li><a href="time_tracking_sheet">Time Tracking Sheet</a></li>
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
        <div class="group-col">
            <h1>TIME TRACKING SHEET</h1>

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
        </div>
        <div class="group-row group">
            <div class="navigation-content">
                <button>Calender</button>
                <button>Weekly</button>
                <button>Monthly</button>
                <button>Yearly</button>
            </div>
            <div class="navigation-content">
                <button>Time Slip</button>
            </div>
        </div>
        <div class="group-col group">
            <h2 class="header">TIME TRACKING OVERVIEW</h2>
        </div>
        <div class="group-col group">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Branch</th>
                            <th>Position</th>
                            <th>Department</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="group-col group">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="group-col group">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Time In</th>
                            <th>Time Out</th>
                            <th>Fingerprint Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="group-col group">
            <h2 class="header">TIME TRACKING BREAKDOWN</h2>
        </div>
        <div class="group-row group">
            <div class="group-col inner-group">
                <h2 class="header-col">TIME IN RECORDS</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Time-in Count</th>
                                <th>Time</th>
                                <th>Total Time-in</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <h2 class="header-col">BREAK RECORDS</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Break Count</th>
                                <th>Time</th>
                                <th>Total Break</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="group-col inner-group">
                <h2 class="header-col">TIME OUT RECORDS</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Time Out Count</th>
                                <th>Time</th>
                                <th>Total Time-Out</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <h2 class="header-col">TOTAL HOURS WORKED</h2>
                <div class="table-container">
                    <table>
                        <tbody>
                            <tr>
                                <td></td>
                            </tr>
                            <tr>
                                <td></td>
                            </tr>
                            <tr>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>

</html>