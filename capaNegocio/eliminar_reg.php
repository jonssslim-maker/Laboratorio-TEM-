<?php
include("../capaDatos/conexion.php");
include("../capaDatos/crudEstudiante.php");
$conexion = conectar();

$txtid = $_POST['txtid'];
elimina_estudiante($conexion, $txtid);


?>