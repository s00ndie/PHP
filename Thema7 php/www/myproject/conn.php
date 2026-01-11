<?php 
$pair_ip = "127.0.0.1";
$pair_name = "root";
$pair_pass = "";
$pair_db = "shop";
$induction = mysqli_connect($pair_ip, $pair_name, $pair_pass, $pair_db);
if(!$induction){
    die("Connection failed: " . mysqli_connect_error());
}
?>
