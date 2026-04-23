<?php
session_start();

if(!isset($_SESSION['usuario'])){
header("Location: ../../auth/login.php");
exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<title>Agregar Cliente | Sistema Godavari</title>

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
padding:40px;
display:flex;
justify-content:center;
}

/* TARJETA FORMULARIO */

.card{

background:white;
padding:35px;
border-radius:10px;
box-shadow:0px 8px 25px rgba(0,0,0,0.08);
width:800px;

}

.card h2{

margin-bottom:25px;
color:#0f172a;

}

/* GRID FORM */

.form-grid{

display:grid;
grid-template-columns:1fr 1fr;
gap:20px;

}

.full{

grid-column:1 / 3;

}

label{

font-size:14px;
color:#334155;
}

input,textarea{

width:100%;
padding:10px;
margin-top:6px;
border:1px solid #cbd5e1;
border-radius:5px;

}

input:focus,textarea:focus{

outline:none;
border:1px solid #2563eb;

}

/* BOTONES */

.botones{

margin-top:25px;
display:flex;
gap:10px;

}

.btn{

padding:12px 18px;
border:none;
border-radius:6px;
cursor:pointer;
font-size:14px;

}

.btn-guardar{

background:#0f172a;
color:white;

}

.btn-guardar:hover{

background:#1e293b;

}

.btn-volver{

background:#e2e8f0;

}

</style>

</head>

<body>

<!-- NAVBAR -->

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

<!-- CONTENIDO -->

<div class="contenido">

<div class="card">

<h2>Registrar Cliente</h2>

<form action="guardar_cliente.php" method="POST">

<div class="form-grid">

<div>
<label>Nombre Responsable</label>
<input type="text" name="nombre_responsable" required>
</div>

<div>
<label>Empresa / Estudiante</label>
<input type="text" name="empresa">
</div>

<div>
<label>Correo electrónico</label>
<input type="email" name="correo">
</div>

<div>
<label>Teléfono 1</label>
<input type="text" name="telefono1">
</div>

<div>
<label>Teléfono 2</label>
<input type="text" name="telefono2">
</div>

<div class="full">
<label>Dirección</label>
<textarea name="direccion" rows="3"></textarea>
</div>

</div>

<div class="botones">

<button class="btn btn-guardar" type="submit">Guardar Cliente</button>

<a href="lista_clientes.php" class="btn btn-volver">Cancelar</a>

</div>

</form>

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