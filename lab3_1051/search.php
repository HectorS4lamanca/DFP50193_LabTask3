<?php
include 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['search'])) {
    $search = $_GET['search'];

    $sql = "SELECT * FROM students WHERE ic LIKE '%$search%' OR fullname LIKE '%$search%' OR status LIKE '%$search%'";
    $result = $conn->query($sql);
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
    <title>Search Results</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h2 class="heading">Search Results</h2>

    <?php if ($result->num_rows > 0): ?>
        <div class="table-container">
            <table class="table">
                <tr class="th">
                    <th>IC</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>

                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr class="tr">
                        <td class="td"><?= $row['ic'] ?></td>
                        <td class="td"><?= $row['fullname'] ?></td>
                        <td class="td"><?= $row['email'] ?></td>
                        <td class="td"><?= $row['phone'] ?></td>
                        <td class="td">
                            <a class="button" href="details.php?ic=<?= $row['ic'] ?>">Details</a>
                            <a class="button" href="update.php?ic=<?= $row['ic'] ?>">Update</a>
                            <a class="button" href="delete.php?ic=<?= $row['ic'] ?>">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>
    <?php else: ?>
        <p class="paragraph">No records found</p>
    <?php endif; ?>

    <a class="button" href="list.php">Back to Student List</a>
</div>

</body>
</html>
