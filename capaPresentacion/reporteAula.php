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
    <link rel="stylesheet" href="../recursos/estilos/estilo.css">
	<title>Reporte Aula</title>
</head>
<body>
    <div class="header">
        <h1>SISTEMA DE GESTIÓN ESCOLAR</h1>
    </div>
    <div class="logo">
    	<img src="../recursos/img/aula.png">
	</div>
    <center>
        <h2>Reporte de Aula</h2>
        <?php
            lista_aula($conexion);
        ?>
    </center>
</body>
</html>