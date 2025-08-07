<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $cedula = $_POST['cedula'];
    $fecha = $_POST['fecha'];
    $sexo = $_POST['sexo'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $direccion = $_POST['direccion'];
    $alergias = $_POST['alergias'];

    $sql = "INSERT INTO Pacientes (NombreCompleto, Cedula, FechaNacimiento, Sexo, Telefono, Correo, Direccion, Alergias)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $params = [$nombre, $cedula, $fecha, $sexo, $telefono, $correo, $direccion, $alergias];

    if (sqlsrv_query($conn, $sql, $params)) {
        echo "Paciente agregado exitosamente.";
        echo "<a href='pacientes.php'>Volver</a>";
        exit;
    } else {
        die(print_r(sqlsrv_errors(), true));
    }
}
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

<h2>Agregar Paciente</h2>
<form method="POST">
    Nombre: <input type="text" name="nombre" required><br>
    Cédula: <input type="text" name="cedula"><br>
    Fecha Nacimiento: <input type="date" name="fecha"><br>
    Sexo: 
    <select name="sexo">
        <option value="M">M</option>
        <option value="F">F</option>
    </select><br>
    Teléfono: <input type="text" name="telefono"><br>
    Correo: <input type="email" name="correo"><br>
    Dirección: <input type="text" name="direccion"><br>
    Alergias: <input type="text" name="alergias"><br>
    <button type="submit">Guardar</button>
</form>
    
</body>
</html>

