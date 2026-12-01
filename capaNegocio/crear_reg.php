<?php

include("../capaDatos/conexion.php");
include("../capaDatos/crudEstudiante.php");
$conexion = conectar();

$txtnom = $_POST['txtnom'];
$txtpat = $_POST['txtpat'];
$txtmat = $_POST['txtmat'];
$numedad = $_POST['numedad'];

registra_estudiante($conexion, $txtnom, $txtpat, $txtmat, $numedad);

?>