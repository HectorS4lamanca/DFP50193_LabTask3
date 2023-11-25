<?php
include 'conn.php';

function sanitizeInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ic = isset($_REQUEST['ic']) ? sanitizeInput($_REQUEST['ic']) : '';
    $fullname = isset($_REQUEST['fullname']) ? sanitizeInput($_REQUEST['fullname']) : '';
    $mothername = isset($_REQUEST['mothername']) ? sanitizeInput($_REQUEST['mothername']) : '';
    $fathername = isset($_REQUEST['fathername']) ? sanitizeInput($_REQUEST['fathername']) : '';
    $email = isset($_REQUEST['email']) ? sanitizeInput($_REQUEST['email']) : '';
    $phone = isset($_REQUEST['phone']) ? sanitizeInput($_REQUEST['phone']) : '';
    $address = isset($_REQUEST['address']) ? sanitizeInput($_REQUEST['address']) : '';
    $dob = isset($_REQUEST['dob']) ? sanitizeInput($_REQUEST['dob']) : '';
    $gender = isset($_REQUEST['gender']) ? sanitizeInput($_REQUEST['gender']) : '';
    $status = isset($_REQUEST['status']) ? sanitizeInput($_REQUEST['status']) : '';

    //check if ic already exists
    $checkSql = "SELECT * FROM students WHERE ic = '$ic'";
    $result = $conn->query($checkSql);

    if ($result->num_rows > 0) {
        $message = 'IC number already exists. Please use a different IC number.';
    } else {
        $insertSql = "INSERT INTO students (ic, fullname, mothername, fathername, email, phone, address, dob, gender, status) VALUES ('$ic', '$fullname', '$mothername', '$fathername', '$email', '$phone', '$address', '$dob', '$gender', '$status')";

        if ($conn->query($insertSql) === TRUE) {
            $message = 'Registration successful!';

            header("Location: list.php");
            exit();
        } else {
            $message = 'Error in registration: ' . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Registration</title>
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
    <h2 class="heading">New Registration</h2>

    <form class="form-container" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">

        <label class="label" for="ic">IC Number:</label>
        <input class="input" type="text" name="ic" required><br>

        <label class="label" for="fullname">Full Name:</label>
        <input class="input" type="text" name="fullname" required><br>

        <label class="label" for="mothername">Mother's Name:</label>
        <input class="input" type="text" name="mothername" required><br>

        <label class="label" for="fathername">Father's Name:</label>
        <input class="input" type="text" name="fathername" required><br>

        <label class="label" for="email">Email:</label>
        <input class="input" type="email" name="email" required><br>

        <label class="label" for="phone">Phone:</label>
        <input class="input" type="text" name="phone" required><br>

        <label class="label" for="address">Address:</label>
        <textarea class="textarea" name="address" rows="3" required></textarea><br>

        <label class="label" for="dob">Date of Birth:</label>
        <input class="input" type="date" name="dob" required><br>

        <label class="label" for="gender">Gender:</label>
        <select class="select" name="gender" required>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select><br>

        <label class="label" for="status">Status:</label>
        <select class="select" name="status" required>
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
        </select><br>

        <input class="button" type="submit" value="Submit">
        <a class="button" href="index.php">Back to Home</a>
    </form>

</div>

</body>
</html>
