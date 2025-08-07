<?php
include 'conexion.php';

if (!isset($_GET['paciente'])) {
    echo "Paciente no especificado.";
    exit;
}

$pacienteID = $_GET['paciente'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fecha = $_POST['fecha'];
    $motivo = $_POST['motivo'];
    $diagnostico = $_POST['diagnostico'];
    $tratamiento = $_POST['tratamiento'];
    $observaciones = $_POST['observaciones'];
    $proxima = $_POST['proxima'] ?: NULL;
    $estado = $_POST['estado'];

    $sql = "INSERT INTO Visitas (PacienteID, FechaCita, MotivoConsulta, Diagnostico, TratamientoRealizado, Observaciones, ProximaCita, EstadoCita)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $params = [$pacienteID, $fecha, $motivo, $diagnostico, $tratamiento, $observaciones, $proxima, $estado];

    if (sqlsrv_query($conn, $sql, $params)) {
        header("Location: visitas.php?paciente=$pacienteID");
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

<h2>Registrar Nueva Visita</h2>
<form method="POST">
    Fecha y Hora: <input type="datetime-local" name="fecha" required><br>
    Motivo: <input type="text" name="motivo" required><br>
    Diagnóstico: <input type="text" name="diagnostico"><br>
    Tratamiento: <input type="text" name="tratamiento"><br>
    Observaciones: <input type="text" name="observaciones"><br>
    Próxima Cita (opcional): <input type="datetime-local" name="proxima"><br>
    Estado:
    <select name="estado">
        <option value="Pendiente">Pendiente</option>
        <option value="Atendida">Atendida</option>
        <option value="Cancelada">Cancelada</option>
        <option value="Reprogramada">Reprogramada</option>
    </select><br>
    <button type="submit">Guardar Visita</button>
</form>
    
</body>
</html>

