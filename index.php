<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="recursos/estilos/estilo.css">
	<title>ESCUELA</title>
</head>
<body>

<div class="header">
    <h1>SISTEMA DE GESTIÓN ESCOLAR</h1>
</div>

<div class="logo">
    <img src="recursos/img/logo.png">
</div>

<div class="contenedor">

    <div class="tarjeta">
        <h3>ESTUDIANTES</h3>

        <a href="capaPresentacion/crear.php">Crear Estudiante</a>
        <a href="capaPresentacion/modificar.php">Modificar Estudiante</a>
        <a href="capaPresentacion/eliminar.php">Eliminar Estudiante</a>
        <a href="capaPresentacion/reporte.php">Reporte Estudiantes</a>
    </div>

    <div class="tarjeta">
        <h3>MATERIAS</h3>

        <a href="capaPresentacion/crearMateria.php">Registrar Materia</a>
        <a href="capaPresentacion/modificarMateria.php">Modificar Materia</a>
        <a href="capaPresentacion/eliminarMateria.php">Eliminar Materia</a>
        <a href="capaPresentacion/reporteMateria.php">Reporte Materia</a>
    </div>

    <div class="tarjeta">
        <h3>AULAS</h3>

        <a href="capaPresentacion/crearAula.php">Registrar Aula</a>
        <a href="capaPresentacion/modificarAula.php">Modificar Aula</a>
        <a href="capaPresentacion/eliminarAula.php">Eliminar Aula</a>
        <a href="capaPresentacion/reporteAula.php">Reporte Aula</a>
    </div>

</div>

<div class="general">
    <h3>REPORTE GENERAL DEL SISTEMA</h3>

    <a href="capaPresentacion/SISTEMA_GENERAL_REPORTE.php">
        Ver Reporte General
    </a>
</div>

</body>
</html>