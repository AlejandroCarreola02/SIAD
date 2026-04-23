<?php
require_once("../../config/conexion.php");

if(isset($_GET['id'])){
    $id = intval($_GET['id']);

    // 1️⃣ Eliminar pagos asociados al proyecto
    $sqlPagos = "DELETE FROM pagos WHERE proyecto_id = ?";
    $stmtPagos = $pdo->prepare($sqlPagos);
    $stmtPagos->execute([$id]);

    // 2️⃣ Eliminar el proyecto
    $sqlProyecto = "DELETE FROM proyectos WHERE id = ?";
    $stmtProyecto = $pdo->prepare($sqlProyecto);
    $stmtProyecto->execute([$id]);
}

// 3️⃣ Redireccionar a portafolio
header("Location: portafolio.php");
exit;
?>