<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>List of Supervisor</title>
    <link rel="stylesheet" href="css/position_form.css">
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
                    block: "nearest"    // Adjust scrolling so the dropdown is visible
                });
            }
        }

        function toggleFilter() {
            const filterDropdown = document.getElementById("filterDropdown");
            filterDropdown.style.display =
                filterDropdown.style.display === "block" ? "none" : "block";
        }

        function addPositionInput() {
            const tbody = document.querySelector("table tbody");
            const newRow = document.createElement("tr");
            const newCell = document.createElement("td");
            const newInput = document.createElement("input");

            newInput.type = "text";
            newInput.name = "position";

            newCell.appendChild(newInput);
            newRow.appendChild(newCell);
            tbody.appendChild(newRow);
        }
    </script>
</head>

<body>
    <aside class="sidebar">
        <!-- Sidebar content here -->
    </aside>

    <div class="content">
        <h1>POSITION FORM</h1>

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

        <h2>POSITION INFORMATION</h2>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>POSITION</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><input type="text" name="position"></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="save-btn-container">
            <button class="save-btn">SAVE</button>
            <button class="add-btn" onclick="addPositionInput()">Add More</button>
        </div>
    </div>
</body>

</html>
