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
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h2 class="heading">Search Students</h2>

    <div class="search-container">
        <form method="get" action="search.php">
            <label class="label" for="search">Search:</label>
            <input class="input" type="text" name="search" id="search" placeholder="Enter Student Name, IC or Phone Number" required>
            <input class="button" type="submit" value="Search">
        </form>
    </div>

</div>

<div class="container">

    <div class="student-list-container">
        <h2 class="heading">Student Data</h2>
        <?php
        if ($result->num_rows > 0) {
            echo '<table class="table">';
            echo '<tr class="th"><th>IC</th><th>Full Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr>';

            while ($row = $result->fetch_assoc()) {
                echo '<tr class="tr">';
                echo '<td class="td">' . $row['ic'] . '</td>';
                echo '<td class="td">' . $row['fullname'] . '</td>';
                echo '<td class="td">' . $row['email'] . '</td>';
                echo '<td class="td">' . $row['phone'] . '</td>';
                echo '<td class="td">';
                echo '<a class="button" href="details.php?ic=' . $row['ic'] . '">Details</a>';
                echo '<a class="button" href="update.php?ic=' . $row['ic'] . '">Update</a>';
                echo '<a class="button" href="delete.php?ic=' . $row['ic'] . '">Delete</a>';
                echo '</td>';
                echo '</tr>';
            }

            echo '</table>';
        } else {
            echo '<p class="paragraph">No records found</p>';
        }
        ?>
        <a class="button" href="index.php">Back to Home</a>
    </div>

</div>

</body>
</html>
