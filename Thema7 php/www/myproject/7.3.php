<?php
include 'conn.php';
$result = mysqli_query($induction, "SELECT * FROM `products`");

while ($devices = mysqli_fetch_assoc($result))
{
    echo $devices['Naam'];
    echo '  ';
    echo $devices['Prijs'];
    echo '<br>';
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>MySQL</h1>
</body>
</html>