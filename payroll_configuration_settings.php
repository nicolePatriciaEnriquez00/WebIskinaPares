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
    <title>Payroll Configuration Settings</title>
    <link rel="stylesheet" href="css/payroll_configuration_settings.css">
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
                        <li><a href="profile_personal_information.php">Personal Information</a></li>
                        <li><a href="">Account Settings</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#" class="dropdown-toggle" onclick="toggleDropdown(event)">Employee Management</a>
                    <ul class="dropdown" style="display: none;">
                        <li><a href="employees_employee_form.php">Employee Form and Account</a></li>
                        <li><a href="employees_list_of_employees.php">List of Employees</a></li>
                        <li><a href="supervisor_form.php">Supervisor Form</a></li>
                        <li><a href="position_form.php">Position Form</a></li>
                        <li><a href="list_of_position.php">List of Position</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#" class="dropdown-toggle" onclick="toggleDropdown(event)">Scheduling and Attendance</a>
                    <ul class="dropdown" style="display: none;">
                        <li><a href="scheduling_create_rotation.php">Schedule Rotation</a></li>
                        <li><a href="attendance_sheet.php">Attendance Sheet</a></li>
                        <li><a href="time_tracking_sheet.php">Time Tracking Sheet</a></li>
                    </ul>
                </li>
                <li>
                    <a href="#" class="dropdown-toggle" onclick="toggleDropdown(event)">Payroll Management</a>
                    <ul class="dropdown" style="display: none;">
                        <li><a href="">Payroll Computation</a></li>
                        <li><a href="">Payroll Reports</a></li>
                        <li><a href="payroll_setup.php">Payroll Setup</a></li>
                        <li><a href="payroll_configuration_settings.php">Payroll Configuration Settings</a></li>
                    </ul>
                </li>
                <li>
                    <a href="" class="dropdown-toggle" onclick="toggleDropdown(event)">Fingerprint Management</a>
                    <ul class="dropdown" style="display: none;">
                        <li><a href="f_s_form.php">Fingerprint Scanner Form</a></li>
                        <li><a href="f_s_status.php">Fingerprint Scanner Status</a></li>
                    </ul>
                </li>
                <li>
                    <a href="leave_request.php" class="dropdown-toggle" onclick="toggleDropdown(event)">Leave
                        Requests</a>
                    <ul class="dropdown" style="display: none;">
                        <li><a href="">Leave Request Form</a></li>
                        <li><a href="">Leave Request Approval</a></li>
                    </ul>
                </li>
                <li>
                    <a href="branch_branch_form.php" class="dropdown-toggle" onclick="toggleDropdown(event)">Branch</a>
                    <ul class="dropdown" style="display: none;">
                        <li><a href="branch_branch_form.php">Branch Form</a></li>
                        <li><a href="branch_branch_list.php">Branch List</a></li>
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
        <h1>PAYROLL CONFIGURATION</h1>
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
    

       <form class="content-form"action="payroll_configuration_settings.php" method="POST">
            <h2>POSITION TITLE CONFIGURATION</h2> 
            <div class="section">
                <div class="table">
                    <div class="table-header">
                        <div class="header-item">Position Title</div>
                        <div class="header-item">Rate Per Hour</div>
                        <div class="header-tool">Tools</div> <!-- New column header -->
                         </div>
                    <div class="table-row">
                        <p type="text" name="position-title" class="table-input" placeholder="Enter Title">
                        <p type="number" name="rate-per-hour" class="table-input" placeholder="Enter Rate">
                <div class="tools">
                    <div class="tool-btn">
                        <button type="button" class="view-btn"><a href="payroll_setup.php">View</a></button>
                        <button type="button" class="edit-btn">Edit</button>
                    </div>
                </div>
            </div>


            <h2>EMPLOYEE STATUS CONFIGURATION</h2>
            <div class="section">
                <div class="table">
                    <div class="table-header">
                        <div class="header-item">Employee Status</div>
                        <div class="header-item">Rate Per Hour</div>
                        <div class="header-tool">Tools</div> <!-- New column header -->
                    </div>
                    <div class="table-row" data-status="regular">
                            <p name="regular" class="table-inputs">Regular</p>
                            <p type="number" name="rate-per-hour-status" class="table-input" placeholder="Enter Rate">
                            <div class="tools">
                    <div class="tool-btn">
                        <button type="button" class="view-btn"><a href="payroll_setup.php">View</a></button>
                        <button type="button" class="edit-btn">Edit</button>
                    </div>
                </div>
            </div>
                            <div class="table-row">
                            <p name="probationary" class="table-inputs">Probationary</p>
                            <p type="number" name="rate-per-hour-status" class="table-input" placeholder="Enter Rate">
                            <div class="tools">
                    <div class="tool-btn">
                        <button type="button" class="view-btn"><a href="payroll_setup.php">View</a></button>
                        <button type="button" class="edit-btn">Edit</button>
                    </div>
                </div>
            </div>
                    <div class="table-row">
                            <p name="trainee" class="table-inputs">Trainee</p>
                            <p type="number" name="rate-per-hour-status" class="table-input" placeholder="Enter Rate">
                            <div class="tools">
                    <div class="tool-btn">
                        <button type="button" class="view-btn"><a href="payroll_setup.php">View</a></button>
                        <button type="button" class="edit-btn">Edit</button>
                    </div>
                </div>
            </div>   
        </div>
    </div>


            <h2>LEAVE CONFIGURATION</h2>
            <div class="section">
                <div class="table">
                    <div class="table-header">
                        <div class="header-item">Leave Type</div>
                        <div class="header-item">Number of Paid Days</div>
                        <div class="header-tool">Tools</div> <!-- New column header -->
                    </div>
                    <div class="table-row">
                        <p name="sick-leave" class="table-inputs">Sick Leave</p>
                        <p type="number" name="sick-leave-days" class="table-input" placeholder="Days">
                        <div class="tools">
                    <div class="tool-btn">
                        <button type="button" class="view-btn"><a href="payroll_setup.php">View</a></button>
                        <button type="button" class="edit-btn">Edit</button>
                    </div>
                </div>
            </div>
                    <div class="table-row">
                        <p name="vacation-leave" class="table-inputs">Vacation Leave</p>
                        <p type="number" name="vacation-leave-days" class="table-input" placeholder="Days">
                        <div class="tools">
                    <div class="tool-btn">
                        <button type="button" class="view-btn"><a href="payroll_setup.php">View</a></button>
                        <button type="button" class="edit-btn">Edit</button>
                    </div>
                </div>
            </div>
                    <div class="table-row">
                        <p type="" name="maternity-leave" class="table-inputs">Maternity Leave</p>
                        <p type="number" name="maternity-leave-days" class="table-input" placeholder="Days">
                        <div class="tools">
                    <div class="tool-btn">
                        <button type="button" class="view-btn"><a href="payroll_setup.php">View</a></button>
                        <button type="button" class="edit-btn">Edit</button>
                    </div>
                </div>
            </div>
                    <div class="table-row">
                        <p type="" name="paternity-leave" class="table-inputs" >Paternity Leave</p>
                        <p type="number" name="paternity-leave-days" class="table-input" placeholder="Days">
                        <div class="tools">
                    <div class="tool-btn">
                        <button type="button" class="view-btn"><a href="payroll_setup.php">View</a></button>
                        <button type="button" class="edit-btn">Edit</button>
                    </div>
                </div>
            </div>
                    <div class="table-row">
                        <p type="" name="special-leave" class="table-inputs" >Special Leave</p>
                        <p type="number" name="special-leave-days" class="table-input" placeholder="Days">
                        <div class="tools">
                    <div class="tool-btn">
                        <button type="button" class="view-btn"><a href="payroll_setup.php">View</a></button>
                        <button type="button" class="edit-btn">Edit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

            <h2>BONUS CONFIGURATION</h2>
            <div class="section">
                <div class="table">
                    <div class="table-header">
                        <div class="header-item">Bonus Type</div>
                        <div class="header-item">Amount</div>
                        <div class="header-tool">Tools</div> <!-- New column header -->
                    </div>
                    <div class="table-row">
                            <p name="13th-month" class="table-inputs">13th Month Pay</p>
                            <p type="number" name="bonus-amount" class="table-input" placeholder="Amount">
                            <div class="tools">
                    <div class="tool-btn">
                        <button type="button" class="view-btn"><a href="payroll_setup.php">View</a></button>
                        <button type="button" class="edit-btn">Edit</button>
                    </div>
                </div>
            </div>
                    <div class="table-row">
                            <p name="regular-holiday" class="table-inputs">Regular Holiday</p>
                            <p type="number" name="bonus-amount" class="table-input" placeholder="Amount">
                            <div class="tools">
                    <div class="tool-btn">
                        <button type="button" class="view-btn"><a href="payroll_setup.php">View</a></button>
                        <button type="button" class="edit-btn">Edit</button>
                    </div>
                </div>
            </div>
                    <div class="table-row">
                            <p name="special-holiday" class="table-inputs">Special Holiday</p>
                            <p type="number" name="bonus-amount" class="table-input" placeholder="Amount">
                            <div class="tools">
                    <div class="tool-btn">
                        <button type="button" class="view-btn"><a href="payroll_setup.php">View</a></button>
                        <button type="button" class="edit-btn">Edit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

            <h2>MANDATORY BENEFITS CONFIGURATION</h2>
            <div class="section">
                <div class="table">
                    <div class="table-header">
                        <div class="header-item">Benefits Type</div>
                        <div class="header-item">Amount</div>
                        <div class="header-tool">Tools</div> <!-- New column header -->
                    </div>
                    <div class="table-row">
                        <p type="" name="pag-ibig" class="table-inputs">Pag-IBIG Fund</p>
                        <p type="number" name="pag-ibig-amount" class="table-input" placeholder="Amount">
                        <div class="tools">
                    <div class="tool-btn">
                        <button type="button" class="view-btn"><a href="payroll_setup.php">View</a></button>
                        <button type="button" class="edit-btn">Edit</button>
                    </div>
                </div>
            </div>
                    <div class="table-row">
                        <p type="text" name="philhealth" class="table-inputs" >PhilHealth</p>
                        <p type="number" name="philhealth-amount" class="table-input" placeholder="Amount">
                        <div class="tools">
                    <div class="tool-btn">
                        <button type="button" class="view-btn"><a href="payroll_setup.php">View</a></button>
                        <button type="button" class="edit-btn">Edit</button>
                    </div>
                </div>
            </div>
                    <div class="table-row">
                        <p type="text" name="sss" class="table-inputs"> SSS</p>
                        <p type="number" name="sss-amount" class="table-input" placeholder="Amount">
                        <div class="tools">
                    <div class="tool-btn">
                        <button type="button" class="view-btn"><a href="payroll_setup.php">View</a></button>
                        <button type="button" class="edit-btn">Edit</button>
                    </div>
                </div>
            </div>
         

            <div class="save-btn">
                <button type="submit">Save</button>
                </div>
             
        </form>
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
            
        });
    });
    
    // Event listener for Edit buttons
    // Event listener for Edit buttons
editButtons.forEach(button => {
    button.addEventListener('click', (event) => {
        const row = event.target.closest('.table-row'); // Get the closest table row
        const paragraphs = row.querySelectorAll('p'); // Get all <p> tags within the row
        
        // Toggle the 'contenteditable' attribute on the <p> tags to make them editable
        paragraphs.forEach(paragraph => {
            if (paragraph.isContentEditable) {
                paragraph.contentEditable = 'false'; // Disable editing
            } else {
                paragraph.contentEditable = 'true'; // Enable editing
                paragraph.focus(); // Optionally focus on the paragraph to start editing
            }
        });

        // Change the button text to indicate the state (editing or not)
        if (paragraphs[0].isContentEditable) {
            button.textContent = 'Save'; // Change to 'Save' while editing
        } else {
            button.textContent = 'Edit'; // Change button text to 'Edit' when done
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
