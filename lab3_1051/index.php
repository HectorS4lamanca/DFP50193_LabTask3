<!-- You are a registration officer at a school/factory/association. Your job is to manage the registration of new students/employees/members. 
The existing registration printed form has 10 details that need to be filled up by students/employees/members. 
As your organization has scaled up its operations, mass recruitment will take place. You are required to build a web application to save the registration record. 
Start by building the database structure using phpMyAdmin. Next, build an interface to manage the data. 
The facilities provided by the interface are list, new register, update and delete records. The list displays some basic details. 
Provide hyperlinks to display detailed information. In addition, there is a search function. 
Use CSS code so that all buttons and hyperlinks look like buttons, and all have the same shape.

kamu boleh pilih mana-mana sekolah, institusi pengajian, kilang atau persatuan apa-apa.
Siapkan petang ni -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PENDAFTARAN A3 SPORT</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <img src="SPOK.jpg" alt="Logo" class="logo">
    <h2>SISTEM PENDAFTARAN AHLI A3 SPORT</h2>

    <?php
    include 'conn.php';

    echo '<a class="button" href="list.php">Senarai Pelajar</a>';
    echo '<a class="button" href="new.php">Daftar Pelajar Baharu</a>';
    ?>
</div>

</body>
</html>