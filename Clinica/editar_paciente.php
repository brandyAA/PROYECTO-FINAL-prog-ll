<?php
include 'conexion.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "ID no especificado.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];

    $sql = "UPDATE Pacientes SET NombreCompleto = ?, Correo = ?, Telefono = ? WHERE PacienteID = ?";
    $stmt = sqlsrv_prepare($conn, $sql, [$nombre, $correo, $telefono, $id]);
    if (sqlsrv_execute($stmt)) {
        header("Location: pacientes.php");
        exit;
    } else {
        echo "Error al actualizar.";
    }
}

$sql = "SELECT * FROM Pacientes WHERE PacienteID = ?";
$stmt = sqlsrv_prepare($conn, $sql, [$id]);
sqlsrv_execute($stmt);
$paciente = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<h2>Editar Paciente</h2>
<form method="post">
    <label>Nombre: <input type="text" name="nombre" value="<?= $paciente['NombreCompleto'] ?>"></label><br>
    <label>Correo: <input type="email" name="correo" value="<?= $paciente['Correo'] ?>"></label><br>
    <label>Teléfono: <input type="text" name="telefono" value="<?= $paciente['Telefono'] ?>"></label><br>
    <button type="submit">Guardar Cambios</button>
</form>
    
</body>
</html>

