<?php

session_start();

require "../config/conexion.php";

$usuario = $_POST['usuario'] ?? '';
$password = $_POST['password'] ?? '';

$sql = "SELECT * FROM usuarios WHERE usuario = :usuario LIMIT 1";

$stmt = $pdo->prepare($sql);

$stmt->bindParam(':usuario',$usuario);

$stmt->execute();

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if($user){

if(password_verify($password,$user['password'])){

session_regenerate_id(true);

$_SESSION['usuario'] = $user['usuario'];
$_SESSION['id_usuario'] = $user['id'];

header("Location: ../panel/dashboard.php");

exit();

}else{

echo "Contraseña incorrecta";

}

}else{

echo "Usuario no encontrado";

}

?>