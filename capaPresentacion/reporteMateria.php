<?php
    include("../capaDatos/conexion.php");
    include("../capaDatos/crudMateria.php");
    $conexion = conectar();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../recursos/estilos/estilo.css">
	<title>Reporte de Materias</title>
</head>
<body>
    <div class="header">
        <h1>SISTEMA DE GESTIÓN ESCOLAR</h1>
    </div>
    <div class="logo">
    	<img src="../recursos/img/materia.png">
	</div>

    <center>
        <h2>Listado de Materias</h2>
        <?php
            lista_materia($conexion);
        ?>
    </center>
</body>
</html>