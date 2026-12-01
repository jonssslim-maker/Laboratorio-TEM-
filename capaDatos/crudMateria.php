<?php

function registra_materia(Mysqli $conexion, string $nombre, string $estado)
{
    $regs="INSERT INTO materia(nombre,estado) VALUES('".$nombre."','".$estado."')";
    $regs = mysqli_query($conexion,$regs);
    echo "Registro satisfactorio";
}

function elimina_materia(Mysqli $conexion, int $id_materia)
{
    $regs="DELETE FROM materia WHERE id_materia='".$id_materia."'";
    $regs = mysqli_query($conexion,$regs);
    echo "Eliminacion satisfactoria";
}

function modifica_materia(Mysqli $conexion, int $id_materia, string $nombre, string $estado)
{
    $regs="UPDATE materia SET nombre='".$nombre."', estado='".$estado."' WHERE id_materia='".$id_materia."'";
    $regs = mysqli_query($conexion,$regs);
    echo "Modificacion satisfactoria";
}

function lista_materia(Mysqli $conexion)
{
    $regs="SELECT * FROM materia";
    $regs = mysqli_query($conexion,$regs);
    echo "<table border='1' cellspacing='2' cellpadding='5'>";
    echo "<tr bgcolor='green'>";
    echo "<td>ID</td>";
    echo "<td>Nombre</td>";
    echo "<td>Estado</td>";
    echo "</tr>";
    while($row=mysqli_fetch_array($regs))
    {
        echo "<tr>";
        echo "<td>".$row[0]."</td>";
        echo "<td>".$row[1]."</td>";
        echo "<td>".$row[2]."</td>";
        echo "</tr>";
    }
    echo "</table>";
}
?>