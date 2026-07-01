<?php

$host = "mysql";
$db = "holamundo";
$user = "root";
$pass = "123456";

try{

    $conexion = new PDO("mysql:host=$host;dbname=$db",$user,$pass);

    echo "<h1>Hola Mundo!</h1>";
    echo "<h2>Conectado correctamente a MySQL usando Docker Compose.</h2>";

}catch(PDOException $e){

    echo "Error: ".$e->getMessage();

}

?>