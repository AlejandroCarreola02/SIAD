<?php
require_once '../../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $total_cotizacion = floatval($_POST['total_cotizacion']);
    $total_pagado = floatval($_POST['total_pagado']);
    $estado_pago = $_POST['estado_pago'];

    $sql = "UPDATE pagos SET total_cotizacion=?, total_pagado=?, estado_pago=? WHERE proyecto_id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$total_cotizacion, $total_pagado, $estado_pago, $id]);

    echo "Actualizado correctamente";
}
?>