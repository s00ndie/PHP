<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style/style.css">

</head>
<body>
    <div class="miss">
        <?php
        session_start();
        require_once('db.php');
        $login = $_POST['gnaam'];
        $pass = $_POST['pwd'];


        if (empty($login) || empty($pass) ) {
            echo "Je moet alle velden invullen <br><br>";
            echo '<a href="login.html">Opnieuw inloggen</a>';
        } else {
            //$sql = "SELECT * FROM `logs` WHERE gebruikersnaam = '$login' AND wachtwoord = '$pass'";
            //
            $hash = "SELECT wachtwoord FROM `logs` WHERE gebruikersnaam = '$login'";
            $hashPass = $conn->query($hash)->fetch_assoc();
            //

            if (password_verify($pass, $hashPass["wachtwoord"])) {
                $_SESSION["user"] = $login;
                header("Location: index.php");
            } else {
                echo 'Invalid password. <br><br>';
                echo '<a href="login.html">Opnieuw inloggen</a> <br>';
                echo '<a href="resetpwd.php">Reset your password</a>';

            }}
        /*
            $sql = "SELECT * FROM `logs` WHERE gebruikersnaam = '$login' AND wachtwoord = '$pass' ";
            $result = $conn->query($sql);
            ;
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "Welkom " . $login;

                    
                }
            } else {
                echo 'Onjuiste gebruikersnaam of wachtwoord';
            }
        }
        */
        ?>
    </div>
    
</body>
</html>

