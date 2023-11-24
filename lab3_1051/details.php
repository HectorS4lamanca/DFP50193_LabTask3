<?php
include 'conn.php';

function sanitizeInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

if (isset($_GET['ic'])) {
    $student_ic = sanitizeInput($_GET['ic']);

    $sql = "SELECT * FROM students WHERE ic = $student_ic";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $fullname = $row['fullname'];
        $mothername = $row['mothername'];
        $fathername = $row['fathername'];
        $email = $row['email'];
        $phone = $row['phone'];
        $address = $row['address'];
        $dob = $row['dob'];
        $gender = $row['gender'];
        $status = $row['status'];
    } else {
        header("Location: list.php");
        exit();
    }
} else {
    header("Location: list.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Student Details</h2>

    <table>
        <tr>
            <td>IC:</td>
            <td><?php echo $student_ic; ?></td>
        </tr>
        <tr>
            <td>Full Name:</td>
            <td><?php echo $fullname; ?></td>
        </tr>
        <tr>
            <td>Mother's Name:</td>
            <td><?php echo $mothername; ?></td>
        </tr>
        <tr>
            <td>Father's Name:</td>
            <td><?php echo $fathername; ?></td>
        </tr>
        <tr>
            <td>Email:</td>
            <td><?php echo $email; ?></td>
        </tr>
        <tr>
            <td>Phone:</td>
            <td><?php echo $phone; ?></td>
        </tr>
        <tr>
            <td>Address:</td>
            <td><?php echo $address; ?></td>
        </tr>
        <tr>
            <td>Date of Birth:</td>
            <td><?php echo $dob; ?></td>
        </tr>
        <tr>
            <td>Gender:</td>
            <td><?php echo $gender; ?></td>
        </tr>
        <tr>
            <td>Status:</td>
            <td><?php echo $status; ?></td>
        </tr>
    </table>

    <a class="button" href="list.php">Back to List</a>
</div>

</body>
</html>