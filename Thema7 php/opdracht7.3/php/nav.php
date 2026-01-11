<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel='stylesheet' href='style/styles.css'>
</head>
<body>
    <nav>
        <?php
            $arMenu = [
                ['URL'=>"index.php", "NAME"=>"Home", "ACTIVE"=>true],
                ['URL'=>"about.php", "NAME"=>"About", "ACTIVE"=>false]
            ];

            echo "<ul>";
            foreach($arMenu as $key=>$value) {
                echo "<li><a href='".$value['URL']."'";
                if ($value['ACTIVE'] === true)  echo "class='active'";
                echo ">".$value['NAME']."</a></li>";        
            };    
            echo'</ul>'   

        ?>
        
    </nav>
    
</body>
</html>
<?php
//<h1><a href="index.php">Home</a></h1>
//<h1><a href="about.php">Over</a></h1>
?>