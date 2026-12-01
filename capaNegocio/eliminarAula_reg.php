<?php
    include("../capaDatos/conexion.php");
    include("../capaDatos/crudAula.php");
    $conexion = conectar();
    
    $id = $_POST['txtid'];
    elimina_aula($conexion,$id);
?>