<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekenmachine</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>
    <?php
    $a=8;
    $b=5;
    $som = $a + $b;
    $verschil = $a - $b;
    $product = $a * $b;
    $quotient = $a / $b;
    $rest = $a % $b;
    ?>
    <table>
        <tr><th>Som</th><th>Verschil</th><th>Product</th><th>Quotient</th><th>Rest</th></tr>
        <tr>
            <td><?= number_format((float)$som, 2, '.',','); ?></td>
            <td><?= number_format((float)$verschil, 2, '.',','); ?></td>
            <td><?= number_format((float)$product, 2, '.',','); ?></td>
            <td><?= number_format((float)$quotient , 2, '.',','); ?></td>
            <td><?= number_format((float)$rest, 2, '.',','); ?></td>
        </tr>
    </table>
    <?php
    $total = 0;
    $table = [['name'=>'Appel','price'=>0.7 ,'btw'=>0] ,
    ['name'=>'Peer','price'=>1.5,'btw'=>9] ,
    ['name'=>'Banan','price'=>1.8,'btw'=>21]  ,
    ['name'=>'Aardappel','price'=>0.9,'btw'=>21] ,
    ['name'=>'Wortel','price'=> 1.2,'btw'=>9],
    ['name'=>'Aardbei','price'=>5,'btw'=>21],
    ['name'=>'Avocado','price'=>0.99,'btw'=>9] , 
    ['name'=>'Meloen','price'=>1.3,'btw'=>21] ,
    ['name'=>'Kip','price'=>8.50,'btw'=>0] ,
    ['name'=>'Vark','price'=>6.33,'btw'=>0] ,
    ['name'=>'Vis','price'=>11,'btw'=>0] ,   
    ];  
     
    //foreach ($table as $product) {
    //    echo "{$product['name']} : {$product['price']} : BTW {$product['btw']}%<br>";
        
    //    $total = $total + ($product['price'] +($product['price']* $product['btw']/100));
    //}
    //$btw = $total*0.21;
    //$totalPrice = $total + $btw;
    //$totalPrice = number_format((float)$totalPrice, 2 , '.', ',');
    //$total = number_format((float)$total, 2, '.', ',');
    //echo "Total price is: $total";
    ?>
    <table>
        <tr><th>Product</th><th>Price €</th><th>BTW</th></tr>
        <?php foreach ($table as $product):?>
            <tr>
                <td><?= $product['name'] ?></td>
                <td><?= $product['price'] ?></td>
                <td>BTW <?= $product['btw'] ?>%</td>
            </tr>
            <?php $total = $total + ($product['price'] +($product['price']* $product['btw']/100));
            $total = number_format((float)$total, 2, '.', ',');?>
        <?php endforeach;?> 
        <tr>
            <td>Total price:</td>
            <td></td>
            <td><?php echo "$total  €"?></td>
        </tr>
    </table>







    <?php
    /*$items = array('Appel'=>1.3 , 'Peer'=>1.1 , 'Banan'=>1 , 'Aardappel'=>1.5 , 'Wortel'=> 0.7 ,
        'Aardbei'=>5 , 'Avocado'=>0.99 , 'Meloen'=>1.3 , 'Kip'=>8.5 , 'Vark'=>6.33);
    echo '<ol>';    
    foreach ($items as $x => $y){
        echo "<li>$x : $y </li>" ;
    }
    echo '</ol>';*/
    ?>
</body>
</html>