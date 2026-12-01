<?php

function registra_aula(
    Mysqli $conexion,
    int $id_estudiante,
    int $id_materia,
    string $fecha_registro
)
{
    $verifica = mysqli_query(
        $conexion,
        "SELECT * FROM materia
         WHERE id_materia='$id_materia'"
    );

    if(mysqli_num_rows($verifica)==0)
    {
        echo "Error: El ID de materia o ID del estudiante no existe";
        return;
    }

    $sql = "INSERT INTO aula(
                id_estudiante,
                id_materia,
                fecha_registro
            )
            VALUES(
                '$id_estudiante',
                '$id_materia',
                '$fecha_registro'
            )";

    mysqli_query($conexion,$sql);

    echo "Registro satisfactorio";
}



function elimina_aula(Mysqli $conexion, int $id_aula)
{
    $regs="DELETE FROM aula WHERE id_aula='" . $id_aula . "'";
    $regs = mysqli_query($conexion,$regs);
    echo "Eliminacion satisfactoria";
}

function modifica_aula(Mysqli $conexion, int $idaula, int $id_estudiante, int $id_materia, string $fecha)
{
    $regs="UPDATE aula SET id_estudiante='" . $id_estudiante . "', id_materia='" . $id_materia . "', fecha_registro='" . $fecha . "' WHERE id_aula='" . $id_aula . "'";
    $regs = mysqli_query($conexion,$regs);
    echo "Modificacion satisfactoria";
}

function lista_aula(Mysqli $conexion)
{
    $regs = "SELECT a.id_aula, e.nombre, e.ape_paterno, e.ape_materno, m.nombre, a.fecha_registro FROM aula a INNER JOIN estudiante e ON a.id_estudiante=e.id_estudiante INNER JOIN materia m ON a.id_materia=m.id_materia";
    $regs = mysqli_query($conexion,$regs);

    echo "<table border='1' cellspacing='0' cellpadding='5'>";
    echo "<tr bgcolor='green'>";
    echo "<td>ID Aula</td>";
    echo "<td>Nombre</td>";
    echo "<td>Apellido Paterno</td>";
    echo "<td>Apellido Materno</td>";
    echo "<td>Materia</td>";
    echo "<td>Fecha</td>";
    echo "</tr>";

    while($row=mysqli_fetch_array($regs))
    {
        echo "<tr>";
        echo "<td>".$row[0]."</td>";
        echo "<td>".$row[1]."</td>";
        echo "<td>".$row[2]."</td>";
        echo "<td>".$row[3]."</td>";
        echo "<td>".$row[4]."</td>";
        echo "<td>".$row[5]."</td>";
        echo "</tr>";
    }
    echo "</table>";
}


function reporte_general(Mysqli $conexion)
{
    $regs = "SELECT a.id_aula, e.id_estudiante, e.nombre, e.ape_paterno, e.ape_materno, e.edad, m.id_materia, m.nombre, m.estado, a.fecha_registro FROM aula a INNER JOIN estudiante e ON a.id_estudiante=e.id_estudiante INNER JOIN materia m ON a.id_materia=m.id_materia";

    $regs = mysqli_query($conexion,$regs);
    echo "<table border='1' cellspacing='0' cellpadding='5'>";
    echo "<tr bgcolor='green'>";
    echo "<td>ID Aula</td>";
    echo "<td>ID Estudiante</td>";
    echo "<td>Nombre</td>";
    echo "<td>Apellido Paterno</td>";
    echo "<td>Apellido Materno</td>";
    echo "<td>Edad</td>";
    echo "<td>ID Materia</td>";
    echo "<td>Materia</td>";
    echo "<td>Estado</td>";
    echo "<td>Fecha</td>";
    echo "</tr>";

    while($row=mysqli_fetch_array($regs))
    {
        echo "<tr>";
        for($i=0;$i<10;$i++)
        {
            echo "<td>".$row[$i]."</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}
?>


