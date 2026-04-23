<?php
session_start();
include '../../config/conexion.php';

$sql = "SELECT p.*, c.nombre_responsable, c.empresa_estudiante
FROM proyectos p
LEFT JOIN clientes c ON p.cliente_id = c.id
ORDER BY p.fecha_entrega ASC";

$result = $pdo->query($sql);
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<title>Portafolio | Sistema Godavari</title>

<style>
.modal{
display:none;
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.5);
justify-content:center;
align-items:center;
z-index:1000;
}

.modal-content{
background:white;
padding:30px;
border-radius:10px;
width:350px;
text-align:center;
box-shadow:0 5px 20px rgba(0,0,0,0.3);
animation:fadeIn .2s ease;
}

.modal-botones{
margin-top:20px;
display:flex;
justify-content:space-around;
}

.btn{
padding:8px 16px;
border:none;
border-radius:5px;
cursor:pointer;
text-decoration:none;
color:white;
}

.aceptar{
background:#e74c3c;
}

.cancelar{
background:#7f8c8d;
}

.completar{
background:#27ae60;
}

.eliminar{
background:#e74c3c;
}

@keyframes fadeIn{
from{transform:scale(.9);opacity:0}
to{transform:scale(1);opacity:1}
}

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

.logout:hover{
background:#b91c1c;
}

/* CONTENIDO */

.contenido{
padding:40px;
}

/* CABECERA */

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:25px;
}

.header h2{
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

/* ESTADOS */

.estado{
padding:4px 10px;
border-radius:6px;
font-size:12px;
font-weight:bold;
}

.urgente{
background:#ef4444;
color:white;
}

.pendiente{
background:#facc15;
}

.completado{
background:#22c55e;
color:white;
}

/* BOTONES */

.btn{
padding:6px 10px;
border-radius:5px;
font-size:12px;
text-decoration:none;
color:white;
margin-right:4px;
}

.editar{
background:#3b82f6;
}
.info{
background:#170080;
}

.completar{
background:#22c55e;
}

.eliminar{
background:#ef4444;
}

</style>

</head>

<body>

<!-- NAVBAR (MISMA QUE TU DASHBOARD) -->

<div class="navbar">

<div class="menu">

<a href="../dashboard.php">Inicio</a>

<a href="clientes.php">Información Clientes</a>

<a href="#"><strong>Portafolio</strong></a>

<a href="horarios_clientes.php">Horarios Clientes</a>

<a href="#">Pagos Clientes</a>

<a href="pagos_clientes.php">Pagos Pendientes</a>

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

<div class="header">

<h2>Portafolio de Proyectos</h2>

<a class="btn-agregar" href="nuevo_proyecto.php">+ Nuevo Proyecto</a>

</div>

<table>

<thead>

<tr>
<th>ID</th>
<th>Cliente</th>
<th>Proyecto</th>
<th>Estado</th>
<th>Fecha Entrega</th>
<th>Horario</th>
<th>Acciones</th>
</tr>

</thead>

<tbody>

<?php while($row = $result->fetch(PDO::FETCH_ASSOC)) { ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
<strong><?php echo $row['empresa_estudiante']; ?></strong><br>
<?php echo $row['nombre_responsable']; ?>
</td>

<td><?php echo $row['nombre_proyecto']; ?></td>

<td>

<?php
if($row['estado']=="urgente"){
echo "<span class='estado urgente'>Urgente</span>";
}
elseif($row['estado']=="pendiente"){
echo "<span class='estado pendiente'>Pendiente</span>";
}
else{
echo "<span class='estado completado'>Completado</span>";
}
?>

</td>

<td><?php echo $row['fecha_entrega']; ?></td>

<td><?php echo $row['horario']; ?></td>

<td>

<a class="btn editar" href="editar_proyecto.php?id=<?php echo $row['id']; ?>">Editar</a>
<a class="btn info" href="ver_proyecto.php?id=<?php echo $row['id']; ?>">Información</a>

<a class="btn completar"
href="#"
onclick="abrirModal('completar_proyecto.php?id=<?php echo $row['id']; ?>','¿Marcar este proyecto como COMPLETADO?')">
✔
</a>

<a class="btn eliminar"
href="#"
onclick="abrirModal('eliminar_proyecto.php?id=<?php echo $row['id']; ?>','¿Seguro que deseas ELIMINAR este proyecto?')">
X
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>
<div id="modalConfirmacion" class="modal">

<div class="modal-content">

<h3 id="modalMensaje"></h3>

<div class="modal-botones">
<button class="btn cancelar" onclick="cerrarModal()">Cancelar</button>
<a id="modalAceptar" class="btn aceptar">Aceptar</a>
</div>

</div>
</div>
<script>

function abrirModal(url,mensaje){

document.getElementById("modalConfirmacion").style.display="flex";

document.getElementById("modalMensaje").innerText = mensaje;

document.getElementById("modalAceptar").href = url;

}

function cerrarModal(){

document.getElementById("modalConfirmacion").style.display="none";

}

</script>
<script>

function actualizarHora(){
let ahora = new Date()

let fecha = ahora.toLocaleDateString()
let hora = ahora.toLocaleTimeString()

document.getElementById("fecha").innerText = fecha
document.getElementById("hora").innerText = hora
}

setInterval(actualizarHora,1000)

</script>

</body>
</html>