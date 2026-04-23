<?php

require_once '../../config/conexion.php';

/* RECIBIR DATOS */

$cliente_id = $_POST['cliente_id'];
$nombre_proyecto = $_POST['nombre_proyecto'];
$descripcion = $_POST['descripcion'];
$estado = $_POST['estado'];
$fecha_entrega = $_POST['fecha_entrega'];
$horario = $_POST['horario'];
$requerimientos = $_POST['requerimientos'];
$observaciones = $_POST['observaciones'];

/* INSERTAR PROYECTO */

$sql = "INSERT INTO proyectos 
(cliente_id,nombre_proyecto,descripcion,estado,fecha_entrega,horario,requerimientos,observaciones)
VALUES (?,?,?,?,?,?,?,?)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
$cliente_id,
$nombre_proyecto,
$descripcion,
$estado,
$fecha_entrega,
$horario,
$requerimientos,
$observaciones
]);

/* OBTENER EL ID DEL PROYECTO RECIÉN CREADO */
$idProyecto = $pdo->lastInsertId();

/* INSERTAR REGISTRO EN PAGOS CON VALORES POR DEFECTO */
$sqlPago = "INSERT INTO pagos (proyecto_id, total_cotizacion, total_pagado, estado_pago)
            VALUES (?, 0, 0, 'pendiente')";

$stmtPago = $pdo->prepare($sqlPago);
$stmtPago->execute([$idProyecto]);


header("Location: portafolio.php");
exit;

?>