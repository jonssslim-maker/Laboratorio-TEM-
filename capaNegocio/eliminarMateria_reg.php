<?php
include("../capaDatos/conexion.php");
include("../capaDatos/crudMateria.php");
$conexion = conectar();

$id = $_POST['txtid'];
elimina_materia($conexion,$id);
?>