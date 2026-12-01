<?php
include("../capaDatos/conexion.php");
include("../capaDatos/crudMateria.php");
$conexion = conectar();

$nom = $_POST['txtnom'];
$est = $_POST['txtest'];
registra_materia($conexion, $nom, $est);
?>