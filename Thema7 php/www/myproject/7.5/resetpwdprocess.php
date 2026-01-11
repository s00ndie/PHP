<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style/style.css">
</head>

<body>

    <div class="container">
        <?php
        session_start();
        require_once('db.php');
        $login = $_POST['gnaam'];
        $position = $_POST['rol'];
        $result = $conn->query("SELECT Gebruikersnaam FROM `logs` WHERE Gebruikersnaam = '$login' AND Rol = '$position'");

        if ($result->num_rows == 0) {
            echo "Deze gebruikersnaam bestaat niet. <br><br>";
            echo '<a href="resetpwd.php">Probeer opnieuw</a>';
            exit;
        } else {
            echo "Vul je nieuwe wachtwoord in. <br><br>";

        }
        ?>
        <form action="pwdupdate.php" method="post">
            <input type="password" name="pwd" placeholder="Wachtwoord:" class="in">

            <input type="password" name="repeatPwd" placeholder="Herhaal je wachtwoord:" class="in">
            <br>
            <a href="login.html"><input type="submit" value="Change" class="butt1"></a>
            <a href="index.php">Register pagina</a>
        </form>
    </div>


</body>

</html>