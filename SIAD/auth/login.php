<?php
session_start();

if(isset($_SESSION['usuario'])){
header("Location: ../panel/dashboard.php");
exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<title>Acceso | SIAD Godavari</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family: "Segoe UI", Arial;
}

body{

background: linear-gradient(135deg,#0f172a,#020617);
height:100vh;
display:flex;
align-items:center;
justify-content:center;

}

.login-container{

background:white;
padding:40px;
width:380px;
border-radius:10px;
box-shadow:0px 10px 40px rgba(0,0,0,0.4);
text-align:center;

}

.logo{

width:250px;
margin-bottom:20px;

}

h2{

margin-bottom:20px;
color:#1e293b;
font-weight: bold;

}

label{

display:block;
text-align:left;
margin-top:15px;
color:#334155;
font-size:14px;

}

input{

width:100%;
padding:10px;
margin-top:5px;
border-radius:5px;
border:1px solid #cbd5e1;
outline:none;

}

input:focus{

border:1px solid #2563eb;

}

button{

width:100%;
padding:12px;
margin-top:25px;
background:#0f172a;
border:none;
color:white;
font-size:15px;
border-radius:5px;
cursor:pointer;
transition:0.3s;

}

button:hover{

background:#1e293b;

}

.footer{

margin-top:20px;
font-size:12px;
color:#64748b;

}

</style>

</head>

<body>

<div class="login-container">

<img src="../assets/img/logo-godavari.png" class="logo">

<h2>Acceso | SIAD Godavari</h2>

<form action="validar_login.php" method="POST">

<label>Usuario</label>
<input type="text" name="usuario" required>

<label>Contraseña</label>
<input type="password" name="password" required>

<button type="submit">Iniciar Sesión</button>

</form>

<div class="footer">

Grupo Godavari © 2026

</div>

</div>

</body>
</html>