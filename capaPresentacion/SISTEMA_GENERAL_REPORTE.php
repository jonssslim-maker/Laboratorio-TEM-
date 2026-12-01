<?php
    include("../capaDatos/conexion.php");
    include("../capaDatos/crudAula.php");
    $conexion = conectar();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="../recursos/estilos/estilo.css">
	<title>Reporte General del Sistema</title>
</head>
<body>
    <div class="header">
        <h1>SISTEMA DE GESTIÓN ESCOLAR</h1>
    </div>
    <div class="logo">
    	<img src="../recursos/img/sistema_general.jpg">
	</div>

    <center>
        <h2>REPORTE GENERAL DEL SISTEMA</h2>
        <?php
            reporte_general($conexion);
        ?>
    </center>
</body>
</html>