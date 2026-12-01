<?php
    include("../capaDatos/conexion.php");
    include("../capaDatos/crudAula.php");
    $conexion = conectar();

    $idestudiante = $_POST['txtidestudiante'];
    $idmateria    = $_POST['txtidmateria'];
    $fecha        = $_POST['txtfecha'];
    registra_aula($conexion, $idestudiante, $idmateria, $fecha);
?>