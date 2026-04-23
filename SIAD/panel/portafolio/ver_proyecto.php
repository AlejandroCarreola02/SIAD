<?php
session_start();
require_once("../../config/conexion.php");

/* ACTUALIZAR PROYECTO */

if($_SERVER["REQUEST_METHOD"] == "POST"){

$id = $_POST['id'];
$cliente_id = $_POST['cliente_id'];
$nombre_proyecto = $_POST['nombre_proyecto'];
$descripcion = $_POST['descripcion'];
$estado = $_POST['estado'];
$fecha_entrega = $_POST['fecha_entrega'];
$horario = $_POST['horario'];
$requerimientos = $_POST['requerimientos'];
$observaciones = $_POST['observaciones'];

$sql = "UPDATE proyectos SET
nombre_proyecto=?,
descripcion=?,
estado=?,
fecha_entrega=?,
horario=?,
requerimientos=?,
observaciones=?
WHERE id=?";

$stmt = $pdo->prepare($sql);

$stmt->execute([
$nombre_proyecto,
$descripcion,
$estado,
$fecha_entrega,
$horario,
$requerimientos,
$observaciones,
$id
]);

echo "<script>
alert('Proyecto actualizado correctamente');
window.location='portafolio.php';
</script>";

exit;
}

/* OBTENER DATOS DEL PROYECTO */

$id = $_GET['id'];

$sql = "SELECT * FROM proyectos WHERE id=?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$proyecto = $stmt->fetch(PDO::FETCH_ASSOC);

/* OBTENER NOMBRE DEL CLIENTE */

$sqlCliente = "SELECT empresa_estudiante, nombre_responsable FROM clientes WHERE id=?";
$stmtCliente = $pdo->prepare($sqlCliente);
$stmtCliente->execute([$proyecto['cliente_id']]);
$cliente = $stmtCliente->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<title>Editar Proyecto</title>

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

.logout:hover{
background:#b91c1c;
}

/* CONTENIDO */

.container{
width:650px;
margin:40px auto;
background:white;
padding:30px;
border-radius:8px;
box-shadow:0px 5px 15px rgba(0,0,0,0.08);
}

h2{
margin-bottom:20px;
color:#0f172a;
}

input,select,textarea{
width:100%;
padding:10px;
margin-top:5px;
margin-bottom:15px;
border:1px solid #cbd5e1;
border-radius:6px;
font-size:14px;
}

textarea{
height:90px;
}

.botones{
display:flex;
gap:10px;
}

/* BOTONES */

.btn{
padding:10px 16px;
border-radius:6px;
font-size:14px;
text-decoration:none;
border:none;
cursor:pointer;
color:white;
}

.actualizar{
background:#2563eb;
}

.actualizar:hover{
background:#1d4ed8;
}

.cancelar{
background:#2563eb;
}

.cancelar:hover{
background:#4b5563;
}

</style>

</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

<div class="menu">

<a href="../dashboard.php">Inicio</a>
<a href="../clientes/clientes.php">Información Clientes</a>
<a href="#"><strong>Portafolio</strong></a>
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

<div class="container">

<h2>Editar Proyecto</h2>

<form method="POST">

<input type="hidden" name="id" value="<?php echo $proyecto['id']; ?>">
<input type="hidden" name="cliente_id" value="<?php echo $proyecto['cliente_id']; ?>">

<label>Cliente</label>
<input type="text" value="<?php echo $cliente['empresa_estudiante'] . " - " . $cliente['nombre_responsable']; ?>" disabled>

<label>Nombre Proyecto</label>
<input type="text" name="nombre_proyecto" value="<?php echo $proyecto['nombre_proyecto']; ?>" disabled>

<label>Descripción</label>
<textarea name="descripcion" disabled><?php echo $proyecto['descripcion']; ?></textarea>

<label>Estado</label>

<select name="estado" disabled>

<option value="pendiente" <?php if($proyecto['estado']=="pendiente") echo "selected"; ?>>Pendiente</option>
<option value="completado" <?php if($proyecto['estado']=="completado") echo "selected"; ?>>Completado</option>
<option value="completado" <?php if($proyecto['estado']=="urgente") echo "selected"; ?>>Urgente</option>

</select>

<label>Fecha Entrega</label>
<input type="date" name="fecha_entrega" value="<?php echo $proyecto['fecha_entrega']; ?>" disabled>

<label>Horario</label>
<input type="text" name="horario" value="<?php echo $proyecto['horario']; ?>" disabled>

<label>Requerimientos</label>
<textarea name="requerimientos" disabled><?php echo $proyecto['requerimientos']; ?></textarea>

<label>Observaciones</label>
<textarea name="observaciones" disabled><?php echo $proyecto['observaciones']; ?></textarea>

<div class="botones">


<a href="portafolio.php" class="btn cancelar">Salir</a>

</div>

</form>

</div>

<script>

function actualizarHora(){

let ahora = new Date()

let fecha = ahora.toLocaleDateString()
let hora = ahora.toLocaleTimeString()

document.getElementById("fecha").innerText = fecha
document.getElementById("hora").innerText = hora

}

actualizarHora()
setInterval(actualizarHora,1000)

</script>

</body>
</html>

