<?php
$sname="localhost";
$unmae="root";
$password="Missi0naccomplish!";
$db_name="test";


$conn=mysqli_connect($sname, $unmae, $password, $db_name);
if(!$conn){
    echo "Connection failed!";
}


?>