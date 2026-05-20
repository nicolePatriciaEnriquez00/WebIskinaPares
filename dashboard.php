    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>Dashboard</title>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
        <link rel="stylesheet" href="CSS/dashboard.css">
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
            block: "nearest"    // Adjust scrolling so the dropdown is visible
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
        <h1>DASHBOARD</h1>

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
        <main class="dashboard-content">
            <div class="dashboard-header">
                <div class="name">Your Name</div>
                <div class="actions">
                    <button>Announcement Form</button>
                    <button>Start</button>
                    <button>End</button>
                </div>
            </div>
            <div class="dashboard-overview">
            <div class="card blue">
            <i class="fa-solid fa-user-group"></i>
        <h2>85</h2>
        <p>Total Number of Employees</p>
    </div>
    <div class="card red">
        <i class="fas fa-calendar-check"></i>
        <h2>Today's Attendance</h2>
        <p>2nd Oct, 2024</p>
    </div>
    <div class="card brown">
        <i class="fas fa-fingerprint"></i>
        <h2>Online</h2>
        <p>Fingerprint Scanner Status</p>
    </div>
    <div class="card orange">
        <i class="fas fa-exclamation-circle"></i>
        <h2>5</h2>
        <p>Pending Requests</p>
    </div>
    <div class="card light_red">
    <i class="fa-solid fa-dollar-sign"></i>
        <h2>Pending</h2>
        <p>Payroll Status</p>
    </div>
    <div class="card grey">
        <i class="fas fa-calendar-alt"></i>
        <h2>October 1st - October 15th</h2>
        <p>Next Payday</p>
    </div>
</div>
<h3>BRANCH STATUS</h3>
            <div class="branch-status">
                <table>
                    <thead>
                        <tr>
                            <th>Branch Name</th>
                            <th>Total Employees</th>
                            <th>Present Employees</th>
                            <th>Late Employees</th>
                            <th>On Leave</th>
                            <th>Absent Employees</th>
                            <th>Attendance Percentage</th>
                            <th>Fingerprint Scanner Status</th>
                            <th>Branch Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Branch A</td>
                            <td>50</td>
                            <td>45</td>
                            <td>3</td>
                            <td>2</td>
                            <td>0</td>
                            <td>90%</td>
                            <td>Active</td>
                            <td>Operational</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>

</html>