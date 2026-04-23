<?php

$host = "localhost";
$db = "sistema_clientes";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=sistema_clientes;charset=utf8","root","");
    echo "Conexión exitosa";
} catch(PDOException $e){
    echo $e->getMessage();
}