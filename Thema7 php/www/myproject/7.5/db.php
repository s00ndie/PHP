<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbnmae = "intranet_knip";

$conn = mysqli_connect($servername, $username, $password, $dbnmae);

if(!$conn){
    die('Connection Failed : '. mysqli_connect_error());    
} else{
    "Succes";
}
?>  