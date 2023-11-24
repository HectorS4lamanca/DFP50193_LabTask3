<?php
include 'conn.php';

$sql = "SELECT * FROM students";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Search Students</h2>   

    <div class="search-container">
        <form method="get" action="search.php">
            <label for="search">Search:</label>
            <input type="text" name="search" id="search" placeholder="Enter Student Name, IC or Phone Number" required>
            <input type="submit" class="button" value="Search">
        </form>
    </div>

</div>

<div class="container">

    <div class="student-list-container">
        <h2>Student Data</h2>
        <?php
        if ($result->num_rows > 0) {
            echo '<table>';
            echo '<tr><th>IC</th><th>Full Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr>';

            while ($row = $result->fetch_assoc()) {
                echo '<tr>';
                echo '<td>' . $row['ic'] . '</td>';
                echo '<td>' . $row['fullname'] . '</td>';
                echo '<td>' . $row['email'] . '</td>';
                echo '<td>' . $row['phone'] . '</td>';
                echo '<td>';
                echo '<a class="button" href="details.php?ic=' . $row['ic'] . '">Details</a>';
                echo '<a class="button" href="update.php?ic=' . $row['ic'] . '">Update</a>';
                echo '<a class="button" href="delete.php?ic=' . $row['ic'] . '">Delete</a>';
                echo '</td>';
                echo '</tr>';
            }

            echo '</table>';
        } else {
            echo 'No records found';
        }
        ?>
        <a class="button" href="index.php">Back to Home</a>
    </div>

</div>

</body>
</html>
