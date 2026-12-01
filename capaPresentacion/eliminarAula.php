<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../recursos/estilos/estilo.css">
	<title>Eliminar Aula</title>
</head>
<body>
    <div class="header">
        <h1>SISTEMA DE GESTIÓN ESCOLAR</h1>
    </div>
    <div class="logo">
    	<img src="../recursos/img/aula.png">
	</div>

    <center>
        <form action="../capaNegocio/eliminarAula_reg.php" method="POST"> <br><br>
            <table border="1" cellspacing="0" cellpadding="5">
                <tr bgcolor="green">
                    <td colspan="2" align="center">Eliminar Aula</td>
                </tr>
                <tr>
                    <td>ID Aula:</td>
                    <td><input type="number" name="txtid"></td>
                </tr>
                <tr>
                    <td colspan="2" align="center"><input type="submit" value="Eliminar"></td>
                </tr>
            </table>
        </form>
    </center>
</body>
</html>