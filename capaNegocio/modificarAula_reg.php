<?php
    include("../capaDatos/conexion.php");
    include("../capaDatos/crudAula.php");
    $conexion = conectar();
    
    $idaula       = $_POST['txtidaula'];
    $idestudiante = $_POST['txtidestudiante'];
    $idmateria    = $_POST['txtidmateria'];
    $fecha        = $_POST['txtfecha'];
    modifica_aula($conexion, $idaula, $idestudiante, $idmateria, $fecha);
?>