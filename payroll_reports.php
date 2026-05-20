<?php
// Handle file upload and form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_FILES['admin_photo'])) {
        // Handle profile photo upload here
        $adminPhoto = $_FILES['admin_photo'];
        // Add the code to move the uploaded file to your server (not included here)
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll Reports</title>
    <link rel="stylesheet" href="css/leave_request_approval.css">
</head>
<body>
    <aside class="sidebar">
        <div class="profile">
            <img src="<?php echo htmlspecialchars($adminPhoto['name'] ?? 'default.jpg'); ?>" alt="Admin Profile" class="profile-pic"
                onclick="document.getElementById('admin-photo-input').click();">
            <form method="POST" enctype="multipart/form-data">
                <input type="file" id="admin-photo-input" name="admin_photo" style="display:none;" onchange="this.form.submit();">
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
        <h1>PAYROLL SETUP</h1>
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

       <section>
            <h2>PAYROLL REPORTS SUMMARY</h2> 
                <div class="table">
                    <table class="request-table">
                <thead>
                    <tr>
                        <th >Employee ID</th>
                        <th >Branch</th>
                        <th >Position</th>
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
                </tbody>
                <thead>
                    <th colspan="1">Name</th>
                    <th colspan="4">Pay Period</th>
                    </thead>
                <tfoot>
                     <tr>
                        <td></td>
                    </tr>
            </tfoot>
        </table>   
    </section>


        <section>
                <div class="table">
                    <table class="request-table">
                <thead>
                    <tr>
                        <th>Hours Worked</th>
                        <th>Earnings</th>
                        <th>Mandatory Deduction</th>
                        <th>Other Deduction</th>    
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
                <thead>
                    <th>Regular Hours</th>
                    <th>Basic Salary</th>
                    <th>Pag-IBIG</th>
                    <th>Cash Advance</th>
                    
            </thead>
                <tbody>
                     <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
            </tbody>
                <thead>
                    <th>Overtime Hours</th>
                    <th>Overtime Pay</th>
                    <th>PhilHealth</th>
                    <th>Meals</th>
                    
            </thead>
                <tbody>
                     <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
            </tbody>
            <thead>
                    <th>Holiday Hours</th>
                    <th>Holiday Pay</th>
                    <th>SSS</th>
                    <th>Property Damage</th>
            </thead>
                <tbody>
                     <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
            </tbody>
            </table>   
        </section>

        <section>
                <div class="table">
                    <table class="request-table">
                <thead>
                    <tr>
                        <th>Total Hours Worked</th>
                        <th>Gross Pay</th>
                        <th>Total Deduction</th>
                        <th>Net Pay</th>    
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
        </section>
    </div>
</div>


    <script>
    // Get all the view and edit buttons
    const viewButtons = document.querySelectorAll('.view-btn');
    const editButtons = document.querySelectorAll('.edit-btn');
    
    // Event listener for View buttons
    viewButtons.forEach(button => {
        button.addEventListener('click', (event) => {
            const row = event.target.closest('.table-row');
            const status = row.getAttribute('data-status');
            const rate = row.querySelector('input').value;
            
            // Dynamic action: Show the selected status and rate in a modal or alert
            alert(`Viewing ${status} with rate: ${rate}`);
        });
    });
    
    // Event listener for Edit buttons
    editButtons.forEach(button => {
        button.addEventListener('click', (event) => {
            const row = event.target.closest('.table-row');
            const status = row.getAttribute('data-status');
            const rate = row.querySelector('input').value;
            
            // Dynamic action: Open an edit form, or populate fields for editing
            const newRate = prompt(`Edit rate for ${status}`, rate);
            if (newRate) {
                row.querySelector('input').value = newRate;
            }
        });
    });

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
</body>
</html>
