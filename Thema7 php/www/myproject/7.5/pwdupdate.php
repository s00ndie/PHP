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
        echo "PISYN";

        require_once('db.php');
        $pwd = $_POST['pwd'];
        $repeatPwd = $_POST['repeatPwd'];
        if (empty($pwd) || $repeatPwd === '') {
            echo 'Je moet alle velden invullen <br><br>';
            echo '<a href="resetpwd.php">Probeer opnieuw</a>';
            echo '<a href="index.php">Terug naar registratie</a>';
            exit;
        } elseif ($pwd !== $repeatPwd) {
            echo 'Wachtwoorden komen niet overeen <br><br>';
            echo '<a href="index.php">Terug naar registratie</a>';
            exit;
        }
        $pwd = password_hash($pwd, PASSWORD_DEFAULT);

        $sql = "UPDATE `logs` SET Wachtwoord=$pwd";
        if ($conn->query($sql) === TRUE) {
            echo 'Registratie seccesvol';
        }
        ;
        header("Location: index.php");
        ?>
    </div>
</body>

</html>