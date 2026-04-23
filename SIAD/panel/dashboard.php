<?php

session_start();

if(!isset($_SESSION['usuario'])){
header("Location: ../auth/login.php");
exit();
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<title>Dashboard | Sistema Godavari</title>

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

</style>

</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

<div class="menu">

<a href="#"><strong>Inicio</strong></a>

<a href="clientes/lista_clientes.php">Información Clientes</a>

<a href="#">Portafolio</a>

<a href="#">Horarios Clientes</a>

<a href="portafolio/pagos_clientes.php">Pagos Clientes</a>

<a href="#">Pagos Pendientes</a>

<a href="#">Fecha Entrega Proyecto</a>

<a href="#">Tareas y Pendientes</a>



</div>

<div class="user-info">

<span>Usuario: <?php echo $_SESSION['usuario']; ?></span>

<span id="fecha"></span>

<span id="hora"></span>

<a class="logout" href="../auth/logout.php">Salir</a>

</div>

</div>

<!-- CONTENIDO -->

<div class="contenido">

<h1>Panel de Control</h1>

<p>Sistema de gestión de clientes - Grupo Godavari</p>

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