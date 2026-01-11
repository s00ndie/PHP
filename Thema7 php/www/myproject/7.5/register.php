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

        require_once('db.php');
        $gnaam = $_POST['gnaam'];
        $pwd = $_POST['pwd'];
        $repeatPwd = $_POST['repeatPwd'];
        $rol = $_POST['rol'];
        if (empty($gnaam) || empty($pwd) || $rol ==='...' || $repeatPwd === '') {
            echo 'Je moet alle velden invullen <br><br>';
            echo '<a href="index.php">Terug naar registratie</a>';
            exit;
        }elseif ($pwd !== $repeatPwd){
            echo 'Wachtwoorden komen niet overeen <br><br>';
            echo '<a href="index.php">Terug naar registratie</a>';
            exit;
        }
        $pwd = password_hash($pwd, PASSWORD_DEFAULT);
        

        

        $sql = "INSERT INTO `logs` (gebruikersnaam, wachtwoord, rol) VALUES ('$gnaam', '$pwd', '$rol')";
        if ($conn->query($sql) === TRUE){
            echo 'Registratie seccesvol';
        };
        header("Location: index.php");
        ?>
    </div>
    
</body>
</html>


