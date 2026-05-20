<?php
session_start(); // Make sure this is at the top before any output

include 'db_connect.php';
$conn = include 'db_connect.php'; // Capture the returned connection

// Initialize branches array if not set
if (!isset($_SESSION['branches'])) {
    $_SESSION['branches'] = [];
}

// Variables to store branch details for editing
$edit_mode = false;
$edit_index = null;
$branch_name = "";
$year_established = "";
$branch_location = "";
$branch_manager = "";
$contact_number = "";

// Handle form submission (for both adding and editing)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $branch_data = [
        'name' => $_POST['branch_name'],
        'year' => $_POST['year_established'],
        'location' => $_POST['branch_location'],
        'manager' => $_POST['branch_manager'],
        'contact' => $_POST['contact_number']
    ];

    if (isset($_POST['edit_index']) && $_POST['edit_index'] !== "") {
        // Update an existing branch
        $index = $_POST['edit_index'];
        $_SESSION['branches'][$index] = $branch_data;
    } else {
        // Add a new branch
        $_SESSION['branches'][] = $branch_data;
    }
    header("Location: branch_branch_form.php");
    exit;
}

// Handle deletion of a branch
if (isset($_GET['delete'])) {
    $index = $_GET['delete'];
    if (isset($_SESSION['branches'][$index])) {
        // Remove the branch from session
        unset($_SESSION['branches'][$index]);
        // Reindex the session array
        $_SESSION['branches'] = array_values($_SESSION['branches']);
    }
    header("Location: branch_branch_form.php");
    exit;
}

// Handle editing of a branch
if (isset($_GET['edit'])) {
    $edit_mode = true;
    $edit_index = $_GET['edit'];

    // Get the branch details to pre-fill the form
    if (isset($_SESSION['branches'][$edit_index])) {
        $branch_name = $_SESSION['branches'][$edit_index]['name'];
        $year_established = $_SESSION['branches'][$edit_index]['year'];
        $branch_location = $_SESSION['branches'][$edit_index]['location'];
        $branch_manager = $_SESSION['branches'][$edit_index]['manager'];
        $contact_number = $_SESSION['branches'][$edit_index]['contact'];
    }
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Branch Form</title>
    <link rel="stylesheet" href="css/branch_form.css">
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
    <div class="content">
    <h1>BRANCH FORM</h1>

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
    <h3><?php echo $edit_mode ? "Edit Branch" : "Add New Branch"; ?></h3>

    <!-- Branch Form -->
    <form method="POST" action="branch_branch_form.php" class="employee-form">
        <div class="form-row">
            <div>
                <label for="branch_name">Branch Name:</label>
                <input type="text" id="branch_name" name="branch_name" value="<?php echo htmlspecialchars($branch_name); ?>" required>
            </div>
            <div>
                <label for="year_established">Year Established:</label>
                <input type="text" id="year_established" name="year_established" value="<?php echo htmlspecialchars($year_established); ?>" required>
            </div>
        </div>
        <div class="form-row">
            <div>
                <label for="branch_location">Branch Location:</label>
                <input type="text" id="branch_location" name="branch_location" value="<?php echo htmlspecialchars($branch_location); ?>" required>
            </div>
            <div>
                <label for="branch_manager">Branch Manager:</label>
                <input type="text" id="branch_manager" name="branch_manager" value="<?php echo htmlspecialchars($branch_manager); ?>" required>
            </div>
        </div>
        <div class="form-row">
            <div>
                <label for="contact_number">Contact Number:</label>
                <input type="text" id="contact_number" name="contact_number" value="<?php echo htmlspecialchars($contact_number); ?>" required>
            </div>
        </div>

        <div class="button-container">
            <?php if ($edit_mode): ?>
                <input type="hidden" name="edit_index" value="<?php echo $edit_index; ?>">
                <button type="submit" class="btn edit-btn" style="margin-left: 27%;">Update Branch</button>
            <?php else: ?>
                <button type="submit" class="btn" style="margin-left: 27%;">Add Branch</button>
            <?php endif; ?>
        </div>
    </form>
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
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.getElementById('branch-form');
        const branchesListContainer = document.getElementById('branches-list-container');
        const submitButton = document.getElementById('submit-btn');

        form.addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent form from submitting the traditional way

            const formData = new FormData(form);
            const editIndex = formData.get('edit_index');
            const isEdit = editIndex !== "";

            // Simulate server response by updating the branches list dynamically
            const branchName = formData.get('branch_name');
            const yearEstablished = formData.get('year_established');
            const branchLocation = formData.get('branch_location');
            const branchManager = formData.get('branch_manager');
            const contactNumber = formData.get('contact_number');

            // Generate a new branch row or update existing one
            if (isEdit) {
                updateBranch(editIndex, branchName, yearEstablished, branchLocation, branchManager, contactNumber);
            } else {
                addBranch(branchName, yearEstablished, branchLocation, branchManager, contactNumber);
            }

            // Clear the form after adding/updating
            form.reset();
        });

        function addBranch(name, year, location, manager, contact) {
            const newBranch = document.createElement('div');
            newBranch.classList.add('branch-item');
            newBranch.innerHTML = `
                <p><strong>Name:</strong> ${name}</p>
                <p><strong>Year:</strong> ${year}</p>
                <p><strong>Location:</strong> ${location}</p>
                <p><strong>Manager:</strong> ${manager}</p>
                <p><strong>Contact:</strong> ${contact}</p>
                <button onclick="editBranch('${name}', '${year}', '${location}', '${manager}', '${contact}')">Edit</button>
                <button onclick="deleteBranch(this)">Delete</button>
            `;
            branchesListContainer.appendChild(newBranch);
        }

        function updateBranch(index, name, year, location, manager, contact) {
            // Implement the logic to update an existing branch in the list
        }

        window.editBranch = function(name, year, location, manager, contact) {
            // Populate the form fields with branch details for editing
            document.getElementById('branch_name').value = name;
            document.getElementById('year_established').value = year;
            document.getElementById('branch_location').value = location;
            document.getElementById('branch_manager').value = manager;
            document.getElementById('contact_number').value = contact;

            // Change the form to Edit mode
            document.getElementById('form-title').innerText = "Edit Branch";
            submitButton.innerText = "Update Branch";
        };

        window.deleteBranch = function(button) {
            // Remove the branch item
            const branchItem = button.parentElement;
            branchesListContainer.removeChild(branchItem);
        };
    });

    function toggleFilter() {
         const filterDropdown = document.getElementById("filterDropdown");
         filterDropdown.style.display =
             filterDropdown.style.display === "block" ? "none" : "block";
     }
</script>

    <!-- Branches List -->
    <div class="branches-list">
        <?php include 'branch_branch_list.php'; ?>
    </div>
</div>
</body>
</html>