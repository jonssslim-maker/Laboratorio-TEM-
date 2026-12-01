<?php
include("../capaDatos/conexion.php");
include("../capaDatos/crudEstudiante.php");
$conexion = conectar();
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="../recursos/estilos/estilo.css">
	<title>Reporte</title>
</head>
<body>
    <div class="header">
        <h1>SISTEMA DE GESTIÓN ESCOLAR</h1>
    </div>
    <div class="logo">
    	<img src="../recursos/img/estudiante.png">
	</div>
    <center>
        <h2>Listado de Estudiantes</h2>
        <?php
            lista_estudiante($conexion);
        ?>
    </center>
</body>
</html>