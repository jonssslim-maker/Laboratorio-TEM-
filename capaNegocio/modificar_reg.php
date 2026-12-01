<?php
include("../capaDatos/conexion.php");
include("../capaDatos/crudEstudiante.php");
$conexion = conectar();

$txtid   = $_POST['txtid'];
$txtnom  = $_POST['txtnom'];
$txtpat  = $_POST['txtpat'];
$txtmat  = $_POST['txtmat'];
$txtedad = $_POST['txtedad'];

modifica_estudiante($conexion, $txtid, $txtnom, $txtpat, $txtmat, $txtedad);

?>
