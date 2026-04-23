<?php

require_once("../../config/conexion.php");

if(isset($_GET['id'])){

$id = intval($_GET['id']);

$sql = "UPDATE proyectos 
        SET estado = 'completado' 
        WHERE id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

}

header("Location: portafolio.php");
exit;

?>