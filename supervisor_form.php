<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "iskina_pares";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handling search and filter functionality
$search = "";
$filters = [];
if (isset($_POST['search'])) {
    $search = $_POST['search'];
}

if (isset($_POST['filter'])) {
    $filters = $_POST['filter'];
}

// SQL query to fetch supervisor data
$sql = "SELECT * FROM supervisors WHERE name LIKE '%$search%'";

// Applying filters to query if any
if (!empty($filters)) {
    foreach ($filters as $filter) {
        $sql .= " AND $filter = 1"; // Assuming filter values are 1 for active
    }
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Supervisor Form</title>
    <link rel="stylesheet" href="css/supervisor_form.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <script>
        function toggleDropdown(event) {
            event.preventDefault();
            const dropdown = event.target.nextElementSibling;
            dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
            dropdown.scrollIntoView({
                behavior: "smooth",
                block: "nearest"
            });
        }

        function toggleFilter() {
            const filterDropdown = document.getElementById("filterDropdown");
            filterDropdown.style.display = filterDropdown.style.display === "block" ? "none" : "block";
        }
    </script>
</head>
<body>
    <aside class="sidebar">
        <div class="profile">
            <img src="<?php echo htmlspecialchars($adminPhoto); ?>" alt="Admin Profile" class="profile-pic" onclick="document.getElementById('admin-photo-input').click();">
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
                    <a href="#" class="dropdown-toggle" onclick="toggleDropdown(event)">Employee Management</a>
                    <ul class="dropdown" style="display: none;">
                        <li><a href="supervisor_form.php">Supervisor Form</a></li>
                        <li><a href="list_of_supervisors.php">List of Supervisors</a></li>
                    </ul>

                    <!-- ADD THE REST OF THE SIDE BAR CONTENT HERE, NICOLE! -->
                </li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </aside>

    <div class="content">
        <h1>Supervisor Form</h1>

        <!-- Search and Filter Form -->
        <form method="POST">
            <div class="search-bar">
                <input type="text" name="search" placeholder="Search" value="<?php echo $search; ?>">
                <button type="submit">Search</button>
                <button type="button" onclick="toggleFilter()">FILTER →</button>
                <div id="filterDropdown" class="filter-dropdown" style="display:none;">
                    <label><input type="checkbox" name="filter[]" value="employee_id"> Employee ID</label>
                    <label><input type="checkbox" name="filter[]" value="name"> Name</label>
                    <label><input type="checkbox" name="filter[]" value="branch"> Branch</label>
                    <label><input type="checkbox" name="filter[]" value="position"> Position</label>
                    <label><input type="checkbox" name="filter[]" value="department"> Department</label>
                    <label><input type="checkbox" name="filter[]" value="date_hire"> Date Hire</label>
                    <label><input type="checkbox" name="filter[]" value="status"> Status</label>
                    <button class="save-button">Save</button>
                </div>
            </div>
        </form>

        <h2>Supervisor Information</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Employee ID</th>
                        <th>Name</th>
                        <th>Branch</th>
                        <th>Position</th>
                        <th>Department</th>
                    </tr>
                </thead>
                <tbody>
                <tr>
                <td><input type="number" name="employee_id" /></td>
                <td><input type="text" name="name" /></td>
                <td>
                    <select name="branch">
                        <option value="Branch1">Branch1</option>
                        <option value="Branch2">Branch2</option>
                        <option value="Branch3">Branch3</option>
                    </select>
                </td>
                <td><input type="text" name="position" /></td>
                <td>
                    <select name="department">
                        <option value="HR">HR</option>
                        <option value="Finance">Finance</option>
                        <option value="Sales">Sales</option>
                    </select>
                </td>
            </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>