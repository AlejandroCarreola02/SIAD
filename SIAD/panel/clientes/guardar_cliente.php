<?php

session_start();

if(!isset($_SESSION['usuario'])){
header("Location: ../../auth/login.php");
exit();
}

require "../../config/conexion.php";

$nombre = $_POST['nombre_responsable'];
$empresa = $_POST['empresa'];
$correo = $_POST['correo'];
$telefono1 = $_POST['telefono1'];
$telefono2 = $_POST['telefono2'];
$direccion = $_POST['direccion'];

$id_usuario = $_SESSION['id_usuario'];

$sql = "INSERT INTO clientes
(nombre_responsable,empresa_estudiante,correo,telefono1,telefono2,direccion,usuario_creador)
VALUES
(:nombre,:empresa,:correo,:tel1,:tel2,:direccion,:usuario)";

$stmt = $pdo->prepare($sql);

$stmt->execute([

':nombre'=>$nombre,
':empresa'=>$empresa,
':correo'=>$correo,
':tel1'=>$telefono1,
':tel2'=>$telefono2,
':direccion'=>$direccion,
':usuario'=>$id_usuario

]);

?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<title>Cliente Guardado</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:"Segoe UI", Arial;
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

/* CONTENIDO */

.contenido{
display:flex;
justify-content:center;
align-items:center;
height:80vh;
}

/* TARJETA */

.card{
background:white;
padding:40px;
border-radius:10px;
box-shadow:0px 10px 25px rgba(0,0,0,0.1);
text-align:center;
width:420px;
}

.icon{
font-size:50px;
margin-bottom:15px;
}

.card h2{
color:#0f172a;
margin-bottom:10px;
}

.card p{
color:#475569;
margin-bottom:25px;
}

.btn{
background:#0f172a;
color:white;
padding:12px 20px;
text-decoration:none;
border-radius:6px;
margin:5px;
display:inline-block;
}

.btn:hover{
background:#1e293b;
}

</style>

</head>

<body>

<!-- NAVBAR (MISMA DEL DASHBOARD) -->

<!-- NAVBAR (MISMA QUE TU DASHBOARD) -->

<div class="navbar">

<div class="menu">

<a href="../dashboard.php">Inicio</a>

<a href="#"><strong>Información Clientes</strong></a>

<a href="#">Portafolio</a>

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

<div class="contenido">

<div class="card">

<div class="icon">✅</div>

<h2>Cliente registrado</h2>

<p>El cliente fue guardado correctamente en el sistema.</p>

<a class="btn" href="lista_clientes.php">Ver Clientes</a>

<a class="btn" href="agregar_cliente.php">Agregar Otro</a>

</div>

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