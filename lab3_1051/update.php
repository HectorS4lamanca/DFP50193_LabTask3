<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Registration</title>
    <link rel="stylesheet" href="style.css">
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
    <h2>Update Registration</h2>

    <?php
    include 'conn.php';

    if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['ic'])) {
        $student_ic = $_GET['ic'];

        $sql = "SELECT * FROM students WHERE ic = $student_ic";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            echo '<form method="post" action="' . htmlspecialchars($_SERVER["PHP_SELF"]) . '">';
            echo '<input type="hidden" name="ic" value="' . $row['ic'] . '">';

            // The IC number is displayed but not editable
            echo '<label for="ic">IC Number:</label>';
            echo '<input type="text" name="ic" value="' . $row['ic'] . '" readonly><br>';

            echo '<label for="fullname">Full Name:</label>';
            echo '<input type="text" name="fullname" value="' . $row['fullname'] . '" required><br>';

            echo '<label for="mothername">Mother\'s Name:</label>';
            echo '<input type="text" name="mothername" value="' . $row['mothername'] . '" required><br>';

            echo '<label for="fathername">Father\'s Name:</label>';
            echo '<input type="text" name="fathername" value="' . $row['fathername'] . '" required><br>';

            echo '<label for="email">Email:</label>';
            echo '<input type="email" name="email" value="' . $row['email'] . '" required><br>';

            echo '<label for="phone">Phone:</label>';
            echo '<input type="text" name="phone" value="' . $row['phone'] . '" required><br>';

            echo '<label for="address">Address:</label>';
            echo '<textarea name="address" rows="3" required>' . $row['address'] . '</textarea><br>';

            echo '<label for="dob">Date of Birth:</label>';
            echo '<input type="date" name="dob" value="' . $row['dob'] . '" required><br>';

            echo '<label for="gender">Gender:</label>';
            echo '<select name="gender" required>';
            echo '<option value="Male" ' . ($row['gender'] == 'Male' ? 'selected' : '') . '>Male</option>';
            echo '<option value="Female" ' . ($row['gender'] == 'Female' ? 'selected' : '') . '>Female</option>';
            echo '<option value="Other" ' . ($row['gender'] == 'Other' ? 'selected' : '') . '>Other</option>';
            echo '</select><br>';

            echo '<label for="status">Status:</label>';
            echo '<select name="status" required>';
            echo '<option value="Active" ' . ($row['status'] == 'Active' ? 'selected' : '') . '>Active</option>';
            echo '<option value="Inactive" ' . ($row['status'] == 'Inactive' ? 'selected' : '') . '>Inactive</option>';
            echo '</select><br>';

            echo '<input type="submit" class="button" value="Update">';
            echo '<a class="button" href="list.php">Back to List</a>';

            echo '</form>';
        } else {
            echo '<p>Student not found.</p>';
        }
    } elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
        // The update logic remains the same as in your original code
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
</div>
</body>
</html>
