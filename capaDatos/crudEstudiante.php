<?php

function registra_estudiante(Mysqli $conexion, string $txtnom, string $txtpat, string $txtmat, int $numedad)
{
    $regs = "INSERT INTO estudiante(nombre,ape_paterno,ape_materno,edad) VALUES ('".$txtnom."','".$txtpat."','".$txtmat."','".$numedad."')";
    $regs = mysqli_query($conexion,$regs);
    echo "Registro satisfactorio";
}

function elimina_estudiante(Mysqli $conexion, int $txtid)
{
    $regs = "DELETE FROM estudiante WHERE id_estudiante='$txtid'";
    $regs = mysqli_query($conexion,$regs);
    echo "Eliminacion satisfactoria";
}

function modifica_estudiante(Mysqli $conexion, int $txtid, string $txtnom, string $txtpat, string $txtmat, int $txtedad)
{
    $regs = "UPDATE estudiante SET nombre='$txtnom', ape_paterno='$txtpat', ape_materno='$txtmat', edad='$txtedad' WHERE id_estudiante='$txtid'";
    $regs = mysqli_query($conexion,$regs);
    echo "Modificacion satisfactoria";
}

function lista_estudiante(Mysqli $conexion)
{
    $regs = "SELECT * FROM estudiante";
    $regs = mysqli_query($conexion,$regs);

    echo "<table border='1' cellspacing='2' cellpadding='5'>";
    echo "<tr bgcolor='green'>";
    echo "<td>ID</td>";
    echo "<td>Nombre</td>";
    echo "<td>Apellido Paterno</td>";
    echo "<td>Apellido Materno</td>";
    echo "<td>Edad</td>";
    echo "</tr>";

    while($row=mysqli_fetch_array($regs))
    {
        echo "<tr>";
        echo "<td>".$row['id_estudiante']."</td>";
        echo "<td>".$row['nombre']."</td>";
        echo "<td>".$row['ape_paterno']."</td>";
        echo "<td>".$row['ape_materno']."</td>";
        echo "<td>".$row['edad']."</td>";
        echo "</tr>";
    }

    echo "</table>";
}


function busca_estudiante(Mysqli $conexion, int $txtid)
{
    $sql = "SELECT * FROM estudiante
            WHERE idestudiante='$txtid'";

    $regs = mysqli_query($conexion,$sql);

    return mysqli_fetch_array($regs);
}


?>