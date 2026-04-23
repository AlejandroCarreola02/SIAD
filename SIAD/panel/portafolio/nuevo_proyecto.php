<?php
session_start();
require_once '../../config/conexion.php';

/* OBTENER CLIENTES PARA EL SELECT */

$sql = "SELECT * FROM clientes ORDER BY empresa_estudiante ASC";
$stmt = $pdo->query($sql);
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<title>Nuevo Proyecto | Sistema Godavari</title>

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

.contenido{
padding:40px;
display:flex;
justify-content:center;
}

.form-card{
background:white;
padding:30px;
border-radius:10px;
width:700px;
box-shadow:0px 5px 15px rgba(0,0,0,0.08);
}

.form-card h2{
margin-bottom:20px;
}

.form-group{
margin-bottom:15px;
}

label{
font-size:14px;
font-weight:bold;
display:block;
margin-bottom:6px;
}

input, select, textarea{
width:100%;
padding:10px;
border:1px solid #cbd5e1;
border-radius:6px;
font-size:14px;
}

textarea{
height:100px;
resize:vertical;
}

.btn-guardar{
margin-top:15px;
background:#0f172a;
color:white;
border:none;
padding:12px 18px;
border-radius:6px;
cursor:pointer;
}

.btn-guardar:hover{
background:#1e293b;
}

</style>

</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

<div class="menu">

<a href="../dashboard.php">Inicio</a>

<a href="../clientes/clientes.php">Información Clientes</a>

<a href="portafolio.php"><strong>Portafolio</strong></a>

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

<div class="form-card">

<h2>Agregar Nuevo Proyecto</h2>

<form action="guardar_proyecto.php" method="POST">

<div class="form-group">
<label>Cliente</label>

<select name="cliente_id" required>

<option value="">Seleccionar cliente</option>

<?php foreach($clientes as $cliente): ?>

<option value="<?php echo $cliente['id']; ?>">
<?php echo $cliente['empresa_estudiante']." - ".$cliente['nombre_responsable']; ?>
</option>

<?php endforeach; ?>

</select>

</div>


<div class="form-group">
<label>Nombre del Proyecto</label>
<input type="text" name="nombre_proyecto" required>
</div>


<div class="form-group">
<label>Descripción</label>
<textarea name="descripcion"></textarea>
</div>


<div class="form-group">
<label>Estado</label>

<select name="estado">

<option value="pendiente">Pendiente</option>
<option value="urgente">Urgente</option>

</select>

</div>


<div class="form-group">
<label>Fecha de Entrega</label>
<input type="date" name="fecha_entrega">
</div>


<div class="form-group">
<label>Horario</label>
<input type="text" name="horario" placeholder="Ej: Lunes 10:00 - 12:00">
</div>


<div class="form-group">
<label>Requerimientos</label>
<textarea name="requerimientos"></textarea>
</div>


<div class="form-group">
<label>Observaciones</label>
<textarea name="observaciones"></textarea>
</div>


<button class="btn-guardar">Guardar Proyecto</button>

</form>

</div>

</div>


<script>

function actualizarHora(){
let ahora = new Date()

document.getElementById("fecha").innerText = ahora.toLocaleDateString()
document.getElementById("hora").innerText = ahora.toLocaleTimeString()
}

setInterval(actualizarHora,1000)

</script>

</body>
</html>