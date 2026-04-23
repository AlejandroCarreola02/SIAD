<?php
session_start();
require_once("../../config/conexion.php");

// Obtener todos los proyectos urgentes o pendientes con pagos
$sql = "SELECT p.id AS proyecto_id, p.nombre_proyecto, c.nombre_responsable, c.empresa_estudiante,
        pa.total_cotizacion, pa.total_pagado, pa.restante, pa.estado_pago
        FROM proyectos p
        INNER JOIN clientes c ON p.cliente_id = c.id
        LEFT JOIN pagos pa ON pa.proyecto_id = p.id
        WHERE p.estado IN ('pendiente','urgente')
        ORDER BY c.empresa_estudiante ASC";
$stmt = $pdo->query($sql);
$pagos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Pagos Clientes</title>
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
.menu{display:flex;gap:20px;}
.menu a{color:white;text-decoration:none;font-size:14px;}
.menu a:hover{color:#38bdf8;}
.user-info{display:flex;gap:20px;font-size:14px;align-items:center;}
.logout{background:#dc2626;padding:6px 12px;border-radius:5px;text-decoration:none;color:white;}
.logout:hover{background:#b91c1c;}

/* CONTENIDO */
.contenido{padding:40px;}
h2{margin-bottom:20px;color:#0f172a;}

/* TABLA */
table{width:100%;border-collapse:collapse;background:white;border-radius:8px;overflow:hidden;box-shadow:0px 5px 15px rgba(0,0,0,0.08);}
th{background:#0f172a;color:white;padding:12px;text-align:left;font-size:14px;}
td{padding:12px;border-bottom:1px solid #e2e8f0;font-size:14px;}
tr:hover{background:#f8fafc;}

input, select{width:100%;padding:6px;border-radius:4px;border:1px solid #cbd5e1;font-size:14px;}
.btn{padding:6px 10px;border:none;border-radius:5px;color:white;cursor:pointer;text-decoration:none;margin-right:4px;}
.actualizar{background:#2563eb;}
.actualizar:hover{background:#1d4ed8;}
.guardar{background:#16a34a;}
.guardar:hover{background:#15803d;}
.abonar{background:#f59e0b;}
.abonar:hover{background:#d97706;}

/* MODAL */
#modalAbono{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);justify-content:center;align-items:center;}
#modalAbono .modal-content{background:white;padding:20px;border-radius:10px;width:300px;text-align:center;}
#modalAbono input{width:90%;padding:6px;margin-bottom:10px;}
#modalAbono button{padding:6px 12px;margin:5px;border:none;border-radius:5px;background:#0f172a;color:white;cursor:pointer;}
#modalAbono button:hover{background:#1e293b;}
</style>
</head>
<body>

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

<div class="contenido">
<h2>Pagos Clientes</h2>



<table>
<thead>
<tr>
<th>ID Proyecto</th>
<th>Proyecto</th>
<th>Responsable</th>
<th>Empresa / Estudiante</th>
<th>Total Cotización</th>
<th>Total Pagado</th>
<th>Restante</th>
<th>Estado Pago</th>
<th>Agregar Abono</th>
</tr>
</thead>
<tbody>
<?php foreach($pagos as $p): ?>
<tr data-id="<?php echo $p['proyecto_id']; ?>">
<td><?php echo $p['proyecto_id']; ?></td>
<td><?php echo $p['nombre_proyecto']; ?></td>
<td><?php echo $p['nombre_responsable']; ?></td>
<td><?php echo $p['empresa_estudiante']; ?></td>
<td><input type="number" name="total_cotizacion" value="<?php echo $p['total_cotizacion']; ?>" step="0.01" disabled></td>
<td><input type="number" name="total_pagado" value="<?php echo $p['total_pagado']; ?>" step="0.01" disabled></td>
<td><?php echo $p['restante']; ?></td>
<td>
<select name="estado_pago" disabled>
<option value="pendiente" <?php if($p['estado_pago']=='pendiente') echo 'selected'; ?>>Pendiente</option>
<option value="pagado" <?php if($p['estado_pago']=='pagado') echo 'selected'; ?>>Pagado</option>
<option value="cancelado" <?php if($p['estado_pago']=='cancelado') echo 'selected'; ?>>Cancelado</option>
</select>
</td>
<td>
<button class="btn actualizar" onclick="activarCampos()">Actualizar</button>
<button class="btn guardar" onclick="guardarCambios()">Guardar</button>
<button class="btn abonar" onclick="abrirModalAbono(<?php echo $p['proyecto_id']; ?>)">Abonar</button></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<!-- MODAL ABONO -->
<div id="modalAbono">
<div class="modal-content">
<h3>Agregar Abono</h3>
<input type="number" id="montoAbono" placeholder="Monto a abonar">
<input type="hidden" id="idAbono">
<br>
<button onclick="confirmarAbono()">Abonar</button>
<button onclick="cerrarModalAbono()">Cancelar</button>
</div>
</div>

<script>
function actualizarHora(){
    let ahora = new Date();
    document.getElementById("fecha").innerText = ahora.toLocaleDateString();
    document.getElementById("hora").innerText = ahora.toLocaleTimeString();
}
actualizarHora();
setInterval(actualizarHora,1000);

let camposBloqueados = true;

function activarCampos(){
    camposBloqueados = false;
    document.querySelectorAll('input, select').forEach(input=>{
        input.disabled = false;
    });
    alert('Ahora puedes editar los campos.');
}

function guardarCambios(){
    if(camposBloqueados){
        alert('Primero presiona Actualizar para desbloquear los campos.');
        return;
    }

    document.querySelectorAll('tbody tr').forEach(row=>{
        const id = row.dataset.id;
        const total_cotizacion = row.querySelector('input[name="total_cotizacion"]').value;
        const total_pagado = row.querySelector('input[name="total_pagado"]').value;
        const estado_pago = row.querySelector('select[name="estado_pago"]').value;

        fetch('actualizar_pago.php', {
            method: 'POST',
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:`id=${id}&total_cotizacion=${total_cotizacion}&total_pagado=${total_pagado}&estado_pago=${estado_pago}`
        }).then(res=>res.text())
          .then(data=>console.log(data));
    });

    alert('Todos los cambios se han guardado.');
    location.reload();
}

// MODAL ABONO
function abrirModalAbono(id){
    document.getElementById('modalAbono').style.display='flex';
    document.getElementById('idAbono').value = id;
}

function cerrarModalAbono(){
    document.getElementById('modalAbono').style.display='none';
}

function confirmarAbono(){
    const id = document.getElementById('idAbono').value;
    const monto = document.getElementById('montoAbono').value;

    fetch('agregar_pago.php', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:`id=${id}&monto=${monto}`
    }).then(res=>res.text())
      .then(data=>{
        alert(data);
        cerrarModalAbono();
        location.reload();
      });
}
</script>

</body>
</html>