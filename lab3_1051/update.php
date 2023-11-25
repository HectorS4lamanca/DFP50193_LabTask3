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
    <title>Update Registration</title>
    <link rel="stylesheet" href="css/style.css">
    <script>
        <?php
        if (!empty($message)) {
            echo "alert('$message');";
        }
        ?>
    </script>
</head>
<body>

<div class="container">
    <h2 class="heading">Update Registration</h2>

    <form class="form-container" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <input type="hidden" name="ic" value="<?php echo $row['ic']; ?>">

        <!--readonly-->
        <label class="label" for="ic">IC Number:</label>
        <input class="input" type="text" name="ic" value="<?php echo $row['ic']; ?>" readonly><br>

        <label class="label" for="fullname">Full Name:</label>
        <input class="input" type="text" name="fullname" value="<?php echo $row['fullname']; ?>" required><br>

        <label class="label" for="mothername">Mother's Name:</label>
        <input class="input" type="text" name="mothername" value="<?php echo $row['mothername']; ?>" required><br>

        <label class="label" for="fathername">Father's Name:</label>
        <input class="input" type="text" name="fathername" value="<?php echo $row['fathername']; ?>" required><br>

        <label class="label" for="email">Email:</label>
        <input class="input" type="email" name="email" value="<?php echo $row['email']; ?>" required><br>

        <label class="label" for="phone">Phone:</label>
        <input class="input" type="text" name="phone" value="<?php echo $row['phone']; ?>" required><br>

        <label class="label" for="address">Address:</label>
        <textarea class="textarea" name="address" rows="3" required><?php echo $row['address']; ?></textarea><br>

        <label class="label" for="dob">Date of Birth:</label>
        <input class="input" type="date" name="dob" value="<?php echo $row['dob']; ?>" required><br>

        <label class="label" for="gender">Gender:</label>
        <select class="select" name="gender" required>
            <option value="Male" <?php echo ($row['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
            <option value="Female" <?php echo ($row['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
            <option value="Other" <?php echo ($row['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
        </select><br>

        <label class="label" for="status">Status:</label>
        <select class="select" name="status" required>
            <option value="Active" <?php echo ($row['status'] == 'Active') ? 'selected' : ''; ?>>Active</option>
            <option value="Inactive" <?php echo ($row['status'] == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
        </select><br>

        <input class="button" type="submit" value="Update">
        <a class="button" href="list.php">Back to List</a>
    </form>

</div>
</body>
</html>

<?php
    } else {
        echo '<p class="paragraph">Student not found.</p>';
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_ic = $_POST['ic'];
    $fullname = $_POST['fullname'];
    $mothername = $_POST['mothername'];
    $fathername = $_POST['fathername'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $status = $_POST['status'];

    $sql = "UPDATE students SET fullname='$fullname', mothername='$mothername', fathername='$fathername', email='$email', phone='$phone', address='$address', dob='$dob', gender='$gender', status='$status' WHERE ic=$student_ic";

    if ($conn->query($sql) === TRUE) {
        echo '<script>alert("Update successful!"); window.location.href = "list.php";</script>';
    } else {
        echo '<script>alert("Error in updating: ' . $conn->error . '");</script>';
    }
}
?>
