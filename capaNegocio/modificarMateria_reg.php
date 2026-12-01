<?php
include("../capaDatos/conexion.php");
include("../capaDatos/crudMateria.php");
$conexion = conectar();

$id  = $_POST['txtid'];
$nom = $_POST['txtnom'];
$est = $_POST['txtest'];
modifica_materia($conexion, $id, $nom, $est);
?>