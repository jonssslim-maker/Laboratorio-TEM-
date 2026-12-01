<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../recursos/estilos/estilo.css">
	<title>Modificar Materia</title>
</head>
    <div class="header">
        <h1>SISTEMA DE GESTIÓN ESCOLAR</h1>
    </div>
    <div class="logo">
    	<img src="../recursos/img/materia.png">
	</div>

    <center>
        <form action="../capaNegocio/modificarMateria_reg.php" method="POST"> <br><br>
            <table border="1" cellspacing="0" cellpadding="5">
                <tr bgcolor="green">
                    <td colspan="2" align="center">Modificar Materia</td>
                </tr>
                <tr>
                    <td>ID Materia:</td>
                    <td><input type="number" name="txtid"></td>
                </tr>
                <tr>
                    <td>Nombre:</td>
                    <td><input type="text" name="txtnom"></td>
                </tr>
                <tr>
                    <td>Estado:</td>
                    <td><input type="text" name="txtest"></td>
                </tr>
                <tr>
                    <td colspan="2" align="center"><input type="submit" value="Modificar"></td>
                </tr>
            </table>
        </form>
    </center>
</body>
</html>