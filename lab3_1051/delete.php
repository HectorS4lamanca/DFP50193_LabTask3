<?php
include 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['ic'])) {
    $student_ic = $_GET['ic'];

    $sql = "SELECT * FROM students WHERE ic = $student_ic";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Registration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h2 class="heading">Delete Registration</h2>

    <table class="table">
        <tr class="tr">
            <th class="th">Field</th>
            <th class="th">Value</th>
        </tr>
        <tr class="tr">
            <td class="td">IC</td>
            <td class="td"><?php echo $row['ic']; ?></td>
        </tr>
        <tr class="tr">
            <td class="td">Full Name</td>
            <td class="td"><?php echo $row['fullname']; ?></td>
        </tr>
        <tr class="tr">
            <td class="td">Mother's Name</td>
            <td class="td"><?php echo $row['mothername']; ?></td>
        </tr>
        <tr class="tr">
            <td class="td">Father's Name</td>
            <td class="td"><?php echo $row['fathername']; ?></td>
        </tr>
        <tr class="tr">
            <td class="td">Email</td>
            <td class="td"><?php echo $row['email']; ?></td>
        </tr>
        <tr class="tr">
            <td class="td">Phone</td>
            <td class="td"><?php echo $row['phone']; ?></td>
        </tr>
        <tr class="tr">
            <td class="td">Address</td>
            <td class="td"><?php echo $row['address']; ?></td>
        </tr>
        <tr class="tr">
            <td class="td">Date of Birth</td>
            <td class="td"><?php echo $row['dob']; ?></td>
        </tr>
        <tr class="tr">
            <td class="td">Gender</td>
            <td class="td"><?php echo $row['gender']; ?></td>
        </tr>
        <tr class="tr">
            <td class="td">Status</td>
            <td class="td"><?php echo $row['status']; ?></td>
        </tr>
    </table>

    <script>
        function confirmDelete() {
            var result = confirm("Are you sure you want to delete this registration?");
            if (result) {
                document.forms["deleteForm"].submit();
            }
        }
    </script>

    <form id="deleteForm" class="form-container" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <input type="hidden" name="ic" value="<?php echo $student_ic; ?>">
        <input class="button" type="button" value="Delete" onclick="confirmDelete()">
    </form>
    <a class="button" href="list.php">Cancel</a>

</div>

</body>
</html>

<?php
    } else {
        echo '<p class="paragraph">Student not found.</p>';
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ic'])) {
    $student_ic = $_POST['ic'];

    $sql = "DELETE FROM students WHERE ic = $student_ic";

    if ($conn->query($sql) === TRUE) {
        echo '<script>alert("Registration deleted successfully!"); window.location.href = "list.php";</script>';
    } else {
        echo '<script>alert("Error in deletion: ' . $conn->error . '");</script>';
    }
} else {
    echo '<p class="paragraph">Invalid request.</p>';
}
?>
