<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "iskina_pares";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM attendance WHERE checkindate = CURDATE()";
$result = mysqli_stmt_init($conn);
if (!mysqli_stmt_prepare($result, $sql)) {
    echo '<p class="error">SQL Error</p>';
} else {
    mysqli_stmt_execute($result);
    $resultl = mysqli_stmt_get_result($result);
    if (mysqli_num_rows($resultl) > 0) {
        while ($row = mysqli_fetch_assoc($resultl)) {
?>
            <tr>
                <td><?= $row['employee_id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['branch'] ?></td>
                <td><?= $row['checkindate'] ?></td>
                <td><?= $row['timein'] ?></td>
                <td><?= $row['timeout'] ?></td>
                <td class="action-buttons">
                    <button class="edit">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </button>
                    <button class="view">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </td>
            </tr>
        <?php
        }
    } else {
        ?>
        <tr>
            <td colspan="5">No attendance found.</td>
        </tr>

<?php
    }
}
?>