<!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>Fingerprint Scanning</title>
        <link rel="stylesheet" href="css/fingerprint_scanner_form.css">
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
        <h1>FINGERPRINT SCANNER FORM</h1>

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
        <div class="form-container">
        <!-- Fingerprint Scanner Information -->
        <div class="section">
            <div class="section-header">FINGERPRINT SCANNER INFORMATION</div>
            <div class="section-body">
                <div class="form-group">
                    <label for="property-id">Property ID</label>
                    <input type="text" id="property-id" placeholder="Enter Property ID">
                </div>
                <div class="form-group">
                    <label for="property-name">Property Name</label>
                    <input type="text" id="property-name" placeholder="Enter Property Name">
                </div>
                <div class="form-group">
                    <label for="property-branch-location">Property Branch Location</label>
                    <select id="property-branch-location">
                        <option value="">Select Location</option>
                        <option value="branch1">Branch 1</option>
                        <option value="branch2">Branch 2</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="property-administrator">Property Administrator</label>
                    <select id="property-administrator">
                        <option value="">Select Administrator</option>
                        <option value="admin1">Admin 1</option>
                        <option value="admin2">Admin 2</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="property-model">Property Model</label>
                    <input type="text" id="property-model" placeholder="Enter Property Model">
                </div>
                <div class="form-group">
                    <label for="installation-area">Installation Area</label>
                    <input type="text" id="installation-area" placeholder="Enter Installation Area">
                </div>
                <div class="form-group">
                    <label for="installation-date">Installation Date</label>
                    <input type="date" id="installation-date">
                </div>
                <div class="form-group">
                    <label for="installation-time">Installation Time</label>
                    <input type="time" id="installation-time">
                </div>
                <div class="form-group">
                    <label for="property-status">Property Status</label>
                    <select id="property-status">
                        <option value="">Select Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Power Requirements and Connectivity Information -->
        <div class="section">
            <div class="section-header">POWER REQUIREMENTS AND CONNECTIVITY INFORMATION</div>
            <div class="section-body">
                <div class="form-group">
                    <label for="power-requirements">Power Requirements</label>
                    <input type="text" id="power-requirements" placeholder="Enter Power Requirements">
                </div>
                <div class="form-group">
                    <label for="backup-power">Backup Power</label>
                    <select id="backup-power">
                        <option value="">Select Power</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="connectivity">Connectivity</label>
                    <select id="connectivity">
                        <option value="">Select Connectivity</option>
                        <option value="wifi">Wi-Fi</option>
                        <option value="wired">Wired</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Installation Information -->
        <div class="section">
            <div class="section-header">INSTALLATION INFORMATION</div>
            <div class="section-body">
                <div class="form-group">
                    <label for="installed-by">Installed By</label>
                    <input type="text" id="installed-by" placeholder="Enter Installer Name">
                </div>
                <div class="form-group">
                    <label for="approved-by">Approved By</label>
                    <input type="text" id="approved-by" placeholder="Enter Approver Name">
                </div>
                <div class="form-group">
                    <label for="approval-date">Approval Date</label>
                    <input type="date" id="approval-date">
                </div>
            </div>
        </div>
    </div>
 
</body>

</html>