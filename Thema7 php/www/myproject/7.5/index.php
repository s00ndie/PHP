<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login pagina</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <div class="container">
        <?php
        session_start();
        if (isset($_SESSION["user"]))
            {
                echo "Welkom " . $_SESSION["user"] . " !";
                #echo '<form action="logout.php" method="post">
            #<input type="submit" value="uitloggen">

            #</form>';
            }
        ?>
        <br>
    
        <form action="register.php" method="post">
            <input type="text" name="gnaam" placeholder="Gebruikersnaam:" class="in">
            <br>
            <input type="password" name="pwd" placeholder="Wachtwoord:" class="in">
            <input type="checkbox" onclick="myFunction()">Show Password
            <br>
            <input type="password" name="repeatPwd" placeholder="Herhaal je wachtwoord:" class="in">
            <input type="checkbox" onclick="myFunction()">Show Password
            <br>
            <div class="roller">           
                <label for="rol">Choose your rol:</label> 
                <br>           
                    <select name="rol" id="rol" class="menu">
                        <option value="...">...</option>
                        <option value="Manager">Manager</option>
                        <option value="Accountant">Accountant</option>
                    </select>
            </div>
            <br>
            <input type="submit" value="Register" class="butt">
        </form>
    
        <br>


    

        <?php
        if (isset($_SESSION["user"]))
            {echo '<form action="logout.php" method="post">
            <input type="submit" value="uitloggen" class="logs">

            </form>';

        } else{
            echo '<br>';
            echo '<a href="login.html">Heb je al een account?</a> <br>';
            echo '<a href="resetpwd.php">Wachtwoord vergeten?</a>';

        }
            

        ?>  
    </div>      
    <!--<#?php
    if (isset($_SESSION["gnaam"])){
        echo '<form action="logout.php" method="post">
        <input type="submit" value="uitloggen">

        </form>';
    }?>-->
    <!--<form action="logout.php" method="post">
        <input type="submit" value="uitloggen">

    </form>-->
</body>
</html>