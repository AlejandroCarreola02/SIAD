<?php

session_start();

if(!isset($_SESSION['usuario'])){
header("Location: ../../auth/login.php");
exit();
}

require "../../config/conexion.php";

$sql = "SELECT * FROM clientes ORDER BY id DESC";
$stmt = $pdo->query($sql);
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<title>Clientes | Sistema Godavari</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family: "Segoe UI", Arial;
}

body{
background:#f1f5f9;
}

/* NAVBAR */

.navbar{
background:#0f172a;
color:white;
display:flex;
justify-content:space-between;
align-items:center;
padding:15px 30px;
}

/* MENU */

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

/* USER INFO */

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

/* CABECERA */

.header-clientes{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:25px;
}

.header-clientes h2{
color:#0f172a;
}

/* BOTON */

.btn-agregar{
background:#0f172a;
color:white;
padding:10px 16px;
text-decoration:none;
border-radius:6px;
font-size:14px;
}

.btn-agregar:hover{
background:#1e293b;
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

.telefonos{
line-height:1.4;
}

</style>

</head>

<body>

<!-- NAVBAR (MISMA QUE TU DASHBOARD) -->

<div class="navbar">

<div class="menu">

<a href="../dashboard.php">Inicio</a>

<a href="#"><strong>Información Clientes</strong></a>

<a href="../portafolio/portafolio.php">Portafolio</a>

<a href="#">Horarios Clientes</a>

<a href="#">Pagos Clientes</a>

<a href="#">Pagos Pendientes</a>

<a href="#">Fecha Entrega Proyecto</a>

<a href="#">Tareas y Pendientes</a>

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

<div class="header-clientes">

<h2>Clientes Registrados</h2>

<a class="btn-agregar" href="agregar_cliente.php">+ Agregar Cliente</a>

</div>

<table>

<tr>
<th>ID</th>
<th>Fecha Registro</th>
<th>Responsable</th>
<th>Empresa / Estudiante</th>
<th>Correo</th>
<th>Teléfonos</th>
</tr>

<?php foreach($clientes as $c): ?>

<tr>

<td><?= $c['id'] ?></td>

<td><?= $c['fecha_registro'] ?></td>

<td><?= $c['nombre_responsable'] ?></td>

<td><?= $c['empresa_estudiante'] ?></td>

<td><?= $c['correo'] ?></td>

<td class="telefonos">

<?= $c['telefono1'] ?><br>

<?= $c['telefono2'] ?>

</td>

</tr>

<?php endforeach; ?>

</table>

</div>
<script>

/* FECHA */

const fecha = new Date();

const opciones = { 
weekday: 'long', 
year: 'numeric', 
month: 'long', 
day: 'numeric' 
};

document.getElementById("fecha").innerHTML =
fecha.toLocaleDateString("es-ES", opciones);

/* HORA EN TIEMPO REAL */

function actualizarHora(){

const ahora = new Date();

let hora = ahora.toLocaleTimeString();

document.getElementById("hora").innerHTML = hora;

}

setInterval(actualizarHora,1000);

actualizarHora();

</script>
</body>
</html>