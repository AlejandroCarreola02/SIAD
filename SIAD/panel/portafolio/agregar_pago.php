<?php
require_once '../../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $monto = floatval($_POST['monto']);

    // Obtener lo que ya tiene
    $stmt = $pdo->prepare("SELECT total_pagado FROM pagos WHERE proyecto_id=?");
    $stmt->execute([$id]);
    $pago = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($pago) {
        $nuevo_total = $pago['total_pagado'] + $monto;
        $stmt = $pdo->prepare("UPDATE pagos SET total_pagado=? WHERE proyecto_id=?");
        $stmt->execute([$nuevo_total, $id]);
        echo "Abono registrado correctamente";
    } else {
        echo "Proyecto no tiene registro de pago";
    }
}
?>