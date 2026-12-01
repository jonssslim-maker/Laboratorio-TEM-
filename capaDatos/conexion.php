<?php

function conectar()
{
    $host="localhost"; 
	$usuario="root";  
	$contraseña="";  
	$basedatos="bdescuela"; 
	$conexion = mysqli_connect($host,$usuario,$contraseña,$basedatos) or die("Fallo la Conexion"); 
    return $conexion;
}

?>