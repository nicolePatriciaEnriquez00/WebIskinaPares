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

// Fetch employees with full name concatenated and additional fields
$sql = "SELECT * FROM employee_form";
/* $sql = "SELECT employee_id, name, position, branch, department, start_date, supervisor, employee_type, employee_status, role FROM employee_form"; */
$result = $conn->query($sql);
$employees = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $employees[] = $row;
    }
}
$conn->close(); // Close the connection
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee List</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/list_of_employee.css">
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
        <h1>LIST OF EMPLOYEES</h1>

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

        <h2>EMPLOYEE INFORMATION</h2>
        <!-- Employee Table -->
        <table class="employee-table">
            <thead>
                <tr>
                    <th onclick="sortTable(0)">EMPLOYEE ID</th>
                    <th onclick="sortTable(1)">NAME</th>
                    <th onclick="sortTable(2)">BRANCH</th>
                    <th onclick="sortTable(3)">POSITION</th>
                    <th onclick="sortTable(4)">DEPARTMENT</th>
                    <th onclick="sortTable(5)">DATE OF HIRE</th>
                    <th onclick="sortTable(6)">TOOLS</th>
                </tr>
            </thead>
            <tbody id="employeeTableBody">
                <?php foreach ($employees as $employee): ?>
                <tr>
                    <td hidden><?php echo htmlspecialchars($employee['fingerprint_id']); ?></td>
                    <td><?php echo htmlspecialchars($employee['employee_id']); ?></td>
                    <td><?php echo htmlspecialchars($employee['first_name'] . " " . $employee['middle_name'] . " " . $employee['last_name']); ?>
                    </td>
                    <td><?php echo htmlspecialchars($employee['branch']); ?></td>
                    <td><?php echo htmlspecialchars($employee['position']); ?></td>
                    <td><?php echo htmlspecialchars($employee['department']); ?></td>
                    <td><?php echo htmlspecialchars($employee['start_date']); ?></td>
                    <td><?php echo htmlspecialchars($employee['supervisor']); ?>
                        <button class="edit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                        <button class="view">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </td>
                </tr>

                <?php endforeach; ?>
            </tbody>
        </table>
        </main>
    </div>

    <script>
    function searchTable() {
        const searchInput = document.getElementById('searchInput').value.toLowerCase();
        const tableRows = document.querySelectorAll('#employeeTableBody tr');
        tableRows.forEach(row => {
            const nameCell = row.cells[2].textContent.toLowerCase();
            row.style.display = nameCell.includes(searchInput) ? '' : 'none';
        });
    }

    function filterTable() {
        const branchFilter = document.getElementById('branchFilter').value;
        const positionFilter = document.getElementById('positionFilter').value;
        const departmentFilter = document.getElementById('departmentFilter').value;
        const tableRows = document.querySelectorAll('#employeeTableBody tr');

        tableRows.forEach(row => {
            const branch = row.cells[3].textContent;
            const position = row.cells[4].textContent;
            const department = row.cells[5].textContent;

            const matchesBranch = branchFilter === '' || branch === branchFilter;
            const matchesPosition = positionFilter === '' || position === positionFilter;
            const matchesDepartment = departmentFilter === '' || department === departmentFilter;

            row.style.display = (matchesBranch && matchesPosition && matchesDepartment) ? '' : 'none';
        });
    }

    function toggleDropdown(event) {
        const dropdown = event.target.nextElementSibling;
        dropdown.style.display = dropdown.style.display === 'none' || dropdown.style.display === '' ? 'block' : 'none';
    }


    function toggleFilter() {
        const filterDropdown = document.getElementById("filterDropdown");
        filterDropdown.style.display =
            filterDropdown.style.display === "block" ? "none" : "block";
    }
    </script>
    <script>
    let selectedRow = null;
    $(document).ready(function() {

        $('#employeeTableBody').on('click', 'tr', function() {
            selectRow($(this));
        });

        function selectRow(row) {
            if (selectedRow) selectedRow.removeClass('selected');
            row.addClass('selected');
            selectedRow = row;

            const fingerprintId = row.find('td:first').text();
            console.log(fingerprintId);

            $.get('manage_users_conf.php', {
                select: 1,
                Finger_id: fingerprintId
            }, function(response) {
                console.log(response);
            });
        }
    });
    </script>
</body>

</html>