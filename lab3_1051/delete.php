<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Delete Registration</h2>

    <?php
    include 'conn.php';

    if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['ic'])) {
        $student_ic = $_GET['ic'];

        $sql = "SELECT * FROM students WHERE ic = $student_ic";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            echo '<table>';
            echo '<tr><th>Field</th><th>Value</th></tr>';
            echo '<tr><td>IC</td><td>' . $row['ic'] . '</td></tr>';
            echo '<tr><td>Full Name</td><td>' . $row['fullname'] . '</td></tr>';
            echo '<tr><td>Mother\'s Name</td><td>' . $row['mothername'] . '</td></tr>';
            echo '<tr><td>Father\'s Name</td><td>' . $row['fathername'] . '</td></tr>';
            echo '<tr><td>Email</td><td>' . $row['email'] . '</td></tr>';
            echo '<tr><td>Phone</td><td>' . $row['phone'] . '</td></tr>';
            echo '<tr><td>Address</td><td>' . $row['address'] . '</td></tr>';
            echo '<tr><td>Date of Birth</td><td>' . $row['dob'] . '</td></tr>';
            echo '<tr><td>Gender</td><td>' . $row['gender'] . '</td></tr>';
            echo '<tr><td>Status</td><td>' . $row['status'] . '</td></tr>';
            echo '</table>';

            echo '<script>
                function confirmDelete() {
                    var result = confirm("Are you sure you want to delete this registration?");
                    if (result) {
                        document.forms["deleteForm"].submit();
                    }
                }
            </script>';

            echo '<form id="deleteForm" method="post" action="' . htmlspecialchars($_SERVER["PHP_SELF"]) . '">';
            echo '<input type="hidden" name="ic" value="' . $student_ic . '">';
            echo '<input type="button" class="button" value="Delete" onclick="confirmDelete()">';
            echo '</form>';
            echo '<a class="button" href="list.php">Cancel</a>';
        } else {
            echo '<p>Student not found.</p>';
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
        echo '<p>Invalid request.</p>';
    }
    ?>

</div>

</body>
</html>