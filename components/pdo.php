<?php
$host ='localhost';
$db = 'myplayer';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

try{
    $sql = new PDO ("mysql:host=$host;dbname=$db;$charset=utf8mb4;",$user,$pass);
    $sql->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "Successfully Connected!";
} catch(PDOException $e){
    echo "Connection Failed" . $e->getMessage();
}


?>