<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PENDAFTARAN A3 SPORT</title>
    <link rel="stylesheet" href="css/style.css">

</head>
<body>

<div class="container">
    <img src="SPOK.jpg" alt="Logo" class="logo">
    <h2 class="heading">SISTEM PENDAFTARAN AHLI A3 SPORT</h2>

    <?php
    include 'conn.php';

    echo '<a class="button" href="list.php">Senarai Pelajar</a>';
    echo '<a class="button" href="new.php">Daftar Pelajar Baharu</a>';
    ?>
</div>

</body>
</html>
