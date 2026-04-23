<?php
session_start();
require_once("../../config/conexion.php");

// OBTENER TODOS LOS PROYECTOS CON SUS CLIENTES
$sql = "SELECT p.id, c.nombre_responsable, c.empresa_estudiante, p.horario,p.nombre_proyecto
        FROM proyectos p
        INNER JOIN clientes c ON p.cliente_id = c.id
		WHERE p.estado != 'completado'
        ORDER BY c.empresa_estudiante ASC";
$stmt = $pdo->query($sql);
$horarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Horarios Clientes</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:"Segoe UI", Arial;}
body{background:#f1f5f9;}
/* NAVBAR */
.navbar{
    background:#0f172a;
    color:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 30px;
}
.menu{
    display:flex;
    gap:20px;
}
.menu a{
    color:white;
    text-decoration:none;
    font-size:14px;
}
.menu a:hover{
    color:#38bdf8;
}
.user-info{
    display:flex;
    gap:20px;
    font-size:14px;
    align-items:center;
}
.logout{
    background:#dc2626;
    padding:6px 12px;
    border-radius:5px;
    text-decoration:none;
    color:white;
}
.logout:hover{
    background:#b91c1c;
}
/* CONTENIDO */
.contenido{
    padding:40px;
}
h2{
    margin-bottom:20px;
    color:#0f172a;
}
/* TABLA */
table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:8px;
    overflow:hidden;
    box-shadow:0px 5px 15px rgba(0,0,0,0.08);
}
th{
    background:#0f172a;
    color:white;
    padding:12px;
    text-align:left;
    font-size:14px;
}
td{
    padding:12px;
    border-bottom:1px solid #e2e8f0;
    font-size:14px;
}
tr:hover{
    background:#f8fafc;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="menu">
        <a href="../dashboard.php">Inicio</a>
        <a href="../clientes/clientes.php">Información Clientes</a>
        <a href="horarios_clientes.php"><strong>Horarios Clientes</strong></a>
        <a href="portafolio.php">Portafolio</a>
    </div>
    <div class="user-info">
        <span>Usuario: <?php echo $_SESSION['usuario']; ?></span>
        <span id="fecha"></span>
        <span id="hora"></span>
        <a class="logout" href="../../auth/logout.php">Salir</a>
    </div>
</div>

<!-- CONTENIDO -->
<div class="contenido">
<h2>Horarios de Clientes</h2>

<table>
    <thead>
        <tr>
            <th>ID Proyecto</th>
            <th>Responsable</th>
            <th>Empresa / Estudiante</th>
            <th>Horario</th>
			<th>Proyecto</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($horarios as $h): ?>
        <tr>
            <td><?php echo $h['id']; ?></td>
            <td><?php echo $h['nombre_responsable']; ?></td>
            <td><?php echo $h['empresa_estudiante']; ?></td>
            <td><?php echo $h['horario']; ?></td>
			<td><?php echo $h['nombre_proyecto']; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>

<script>
function actualizarHora(){
    let ahora = new Date();
    document.getElementById("fecha").innerText = ahora.toLocaleDateString();
    document.getElementById("hora").innerText = ahora.toLocaleTimeString();
}
actualizarHora();
setInterval(actualizarHora,1000);
</script>

</body>
</html>