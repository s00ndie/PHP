<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    
    <div class="container">
        <p class="text">Voel je gebruikersnaam in</p>
        <form action="resetpwdprocess.php" method="post">
            <input type="text" name="gnaam" placeholder="Gebruikersnaam:" class="in">
            <br>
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
            <a href="resetpwdprocess.php"><input type="submit" value="Verstuur" class="butt"></a>

        </form>
        
        <br>

        <a href="index.php">Terug</a>
    </div>
    
</body>
</html>