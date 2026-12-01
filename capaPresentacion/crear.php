<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="../recursos/estilos/estilo.css">
	<title>Crear Estudiante</title>
</head>
<body>
	<div class="header">
    	<h1>SISTEMA DE GESTIÓN ESCOLAR</h1>
	</div>
	<div class="logo">
    	<img src="../recursos/img/estudiante.png">
	</div>

	<center>
		<form action="../capaNegocio/crear_reg.php" method="POST"> <br><br>
			<table border="1" cellspacing="0" cellpadding="5" >
				<tr bgcolor="green">
					<td colspan="2" align="center">Registro a base de datos</td>
				</tr>
				<tr>
					<td>Nombre:</td>
					<td><input type="text" name="txtnom"></td>
				</tr>
				<tr>
					<td>Apellido Paterno:</td>
					<td><input type="text" name="txtpat"></td>
				</tr>
				<tr>
					<td>Apellido Materno:</td>
					<td><input type="text" name="txtmat"></td>
				</tr>
				<tr>
					<td>Edad:</td>
					<td><input type="number" name="numedad"></td>
				</tr>
				<tr>
					<td colspan="2" align="center"><input type="submit" value="Registrar"></td>
				</tr>
			</table>
		</form>
	</center>
</body>




