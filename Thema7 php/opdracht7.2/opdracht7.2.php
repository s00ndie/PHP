<?php
$naam = 'Jeese';
$paginaTitel = 'Mijn site';
$description = 'Mijn eerste PHP webpagina'
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8" >
    <meta name=<?=$description;?>>
    <title><?php echo $paginaTitel;?> </title>
</head>
<body>
    <h1>Welkom op <?=$paginaTitel;?></h1>
    <h1>Welkom</h1>
    <p>Vaandag is: <?= date('l d-m-y');?></p>
    <p>Ingelogd als: <?= htmlspecialchars($naam);?></p>
    <?php $items = ['Home','Over','Contact'];?>
    <ul>
        <?php foreach ($items as $i => $item):?>
            <li><?=($i+1) . '. ' . htmlspecialchars($item);?></li>
        <?php endforeach ; ?>
    </ul>
    <?php 
    $fruits = ['Banan', 'Appel', 'Aardbei', 'Framboos', 'Ananas'];
    echo '<ul>';
    for ($i = 0; $i<3; $i++) {
        echo '<li>'.($i+1).'. '.$fruits[$i].'</li>';
    }    
    echo '</ul>';
    ?>
</body>
</html>