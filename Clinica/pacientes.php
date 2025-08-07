<?php
include 'conexion.php';

$sql = "SELECT * FROM Pacientes";
$stmt = sqlsrv_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Pacientes</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<h2>Listado de Pacientes</h2>
<a href="agregar_paciente.php" class="btn btn-success">➕ Agregar Nuevo Paciente</a>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Teléfono</th>
        <th>Correo</th>
        <th>Acciones</th>
    </tr>
    <?php while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) { ?>
        <tr>
            <td><?= $row['PacienteID'] ?></td>
            <td><?= $row['NombreCompleto'] ?></td>
            <td><?= $row['Telefono'] ?></td>
            <td><?= $row['Correo'] ?></td>
            <td>
               <a href="visitas.php?paciente=<?= $row['PacienteID'] ?>" class="btn btn-info">👁️ Ver Visitas</a>
               <a href="editar_paciente.php?id=<?= $row['PacienteID'] ?>" class="btn btn-warning">✏️ Editar</a>
               <a href="eliminar_paciente.php?id=<?= $row['PacienteID'] ?>" class="btn btn-danger" onclick="return confirm('¿Seguro que deseas eliminar este paciente?')">🗑️ Eliminar</a>
            </td>

        </tr>
    <?php } ?>
</table>
    
</body>
</html>
