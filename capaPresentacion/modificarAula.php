<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../recursos/estilos/estilo.css">
	<title>Modificar Aula</title>
</head>
<body>
    <div class="header">
        <h1>SISTEMA DE GESTIÓN ESCOLAR</h1>
    </div>
    <div class="logo">
    	<img src="../recursos/img/aula.png">
	</div>

    <center>
        <form action="../capaNegocio/modificarAula_reg.php" method="POST"> <br><br>
            <table border="1" cellspacing="0" cellpadding="5">
                <tr bgcolor="green">
                    <td colspan="2" align="center">Modificar Aula</td>
                </tr>
                <tr>
                    <td>ID Aula:</td>
                    <td><input type="number" name="txtidaula"></td>
                </tr>
                <tr>
                    <td>ID Estudiante:</td>
                    <td><input type="number" name="txtidestudiante"></td>
                </tr>
                <tr>
                    <td>ID Materia:</td>
                    <td><input type="number" name="txtidmateria"></td>
                </tr>
                <tr>
                    <td>Fecha:</td>
                    <td><input type="date" name="txtfecha"></td>
                </tr>
                <tr>
                    <td colspan="2" align="center">
                        <input type="submit" value="Modificar">
                    </td>
                </tr>
            </table>
        </form>
    </center>
</body>
</html>