<?php
session_start();
require_once("../../config/conexion.php");

$actualizado = false;

// ACTUALIZAR PROYECTO
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $id = $_POST['id'];
    $nombre_proyecto = $_POST['nombre_proyecto'];
    $descripcion = $_POST['descripcion'];
    $estado = $_POST['estado'];
    $fecha_entrega = $_POST['fecha_entrega'];
    $horario = $_POST['horario'];
    $requerimientos = $_POST['requerimientos'];
    $observaciones = $_POST['observaciones'];

    $sql = "UPDATE proyectos SET 
            nombre_proyecto=?, descripcion=?, estado=?, fecha_entrega=?, horario=?, requerimientos=?, observaciones=?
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

    $actualizado = true;
}

// OBTENER DATOS DEL PROYECTO
$id = $_GET['id'] ?? $id ?? 0;
$sql = "SELECT * FROM proyectos WHERE id=?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$proyecto = $stmt->fetch(PDO::FETCH_ASSOC);

// OBTENER CLIENTE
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
*{margin:0;padding:0;box-sizing:border-box;font-family:"Segoe UI", Arial;}
body{background:#f1f5f9;}
.navbar{background:#0f172a;color:white;display:flex;justify-content:space-between;align-items:center;padding:15px 30px;}
.menu{display:flex;gap:20px;}
.menu a{color:white;text-decoration:none;font-size:14px;}
.menu a:hover{color:#38bdf8;}
.user-info{display:flex;gap:20px;font-size:14px;align-items:center;}
.logout{background:#dc2626;padding:6px 12px;border-radius:5px;text-decoration:none;color:white;}
.logout:hover{background:#b91c1c;}
.contenido{padding:40px;display:flex;justify-content:center;}
.form-card{background:white;padding:30px;border-radius:10px;width:700px;box-shadow:0px 5px 15px rgba(0,0,0,0.08);}
input,select,textarea{width:100%;padding:10px;margin-bottom:15px;border:1px solid #cbd5e1;border-radius:6px;font-size:14px;}
textarea{height:90px;resize:vertical;}
.botones{display:flex;gap:10px;}
.btn{padding:10px 16px;border-radius:6px;font-size:14px;text-decoration:none;border:none;cursor:pointer;color:white;}
.actualizar{background:#2563eb;}
.actualizar:hover{background:#1d4ed8;}
.cancelar{background:#6b7280;}
.cancelar:hover{background:#4b5563;}
.modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);justify-content:center;align-items:center;z-index:1000;}
.modal-content{background:white;padding:30px;border-radius:10px;width:350px;text-align:center;box-shadow:0 5px 20px rgba(0,0,0,0.3);}
.modal-content h3{margin-bottom:20px;}
.modal-content button{padding:10px 20px;border:none;border-radius:6px;background:#0f172a;color:white;cursor:pointer;}
.modal-content button:hover{background:#1e293b;}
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

<!-- FORMULARIO -->
<div class="contenido">
<div class="form-card">
<h2>Editar Proyecto</h2>
<form method="POST">
<input type="hidden" name="id" value="<?php echo $proyecto['id']; ?>">
<input type="hidden" name="cliente_id" value="<?php echo $proyecto['cliente_id']; ?>">

<label>Cliente</label>
<input type="text" value="<?php echo $cliente['empresa_estudiante']." - ".$cliente['nombre_responsable']; ?>" disabled>

<label>Nombre Proyecto</label>
<input type="text" name="nombre_proyecto" value="<?php echo $proyecto['nombre_proyecto']; ?>" required>

<label>Descripción</label>
<textarea name="descripcion"><?php echo $proyecto['descripcion']; ?></textarea>

<label>Estado</label>
<select name="estado">
<option value="pendiente" <?php if($proyecto['estado']=="pendiente") echo "selected"; ?>>Pendiente</option>
<option value="completado" <?php if($proyecto['estado']=="completado") echo "selected"; ?>>Completado</option>
<option value="urgente" <?php if($proyecto['estado']=="urgente") echo "selected"; ?>>Urgente</option>
</select>

<label>Fecha Entrega</label>
<input type="date" name="fecha_entrega" value="<?php echo $proyecto['fecha_entrega']; ?>">

<label>Horario</label>
<input type="text" name="horario" value="<?php echo $proyecto['horario']; ?>">

<label>Requerimientos</label>
<textarea name="requerimientos"><?php echo $proyecto['requerimientos']; ?></textarea>

<label>Observaciones</label>
<textarea name="observaciones"><?php echo $proyecto['observaciones']; ?></textarea>

<div class="botones">
<button type="submit" class="btn actualizar">Actualizar Proyecto</button>
<a href="portafolio.php" class="btn cancelar">Cancelar</a>
</div>
</form>
</div>
</div>

<!-- MODAL -->
<div id="modal" class="modal">
<div class="modal-content">
<h3>Proyecto actualizado correctamente</h3>
<button onclick="cerrarModal()">Aceptar</button>
</div>
</div>

<script>
function actualizarHora(){
    let ahora=new Date();
    document.getElementById("fecha").innerText=ahora.toLocaleDateString();
    document.getElementById("hora").innerText=ahora.toLocaleTimeString();
}
setInterval(actualizarHora,1000);

// Mostrar modal si proyecto fue actualizado
<?php if($actualizado): ?>
document.getElementById("modal").style.display="flex";
function cerrarModal(){
    window.location="portafolio.php";
}
<?php endif; ?>
</script>
</body>
</html>