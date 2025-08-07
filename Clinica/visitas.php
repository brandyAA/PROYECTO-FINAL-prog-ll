<?php
include 'conexion.php';

if (!isset($_GET['paciente'])) {
    echo "Paciente no especificado.";
    exit;
}

$pacienteID = $_GET['paciente'];

// Obtener datos del paciente
$sqlPaciente = "SELECT * FROM Pacientes WHERE PacienteID = ?";
$stmtPaciente = sqlsrv_query($conn, $sqlPaciente, [$pacienteID]);
$paciente = sqlsrv_fetch_array($stmtPaciente, SQLSRV_FETCH_ASSOC);

// Obtener visitas del paciente
$sqlVisitas = "SELECT * FROM Visitas WHERE PacienteID = ? ORDER BY FechaCita DESC";
$stmtVisitas = sqlsrv_query($conn, $sqlVisitas, [$pacienteID]);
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

<h2>Visitas de <?= htmlspecialchars($paciente['NombreCompleto']) ?></h2>
<a href="pacientes.php" class="btn btn-secondary">← Volver a Pacientes</a>
<a href="agregar_visita.php?paciente=<?= $pacienteID ?>" class="btn btn-success">➕ Nueva Visita</a>

<table border="1" cellpadding="5">
    <tr>
        <th>Fecha</th>
        <th>Motivo</th>
        <th>Diagnóstico</th>
        <th>Tratamiento</th>
        <th>Próxima Cita</th>
        <th>Estado</th>
        <th>Factura</th> <!-- Nueva columna -->
    </tr>
    <?php while ($visita = sqlsrv_fetch_array($stmtVisitas, SQLSRV_FETCH_ASSOC)) { ?>
        <tr>
            <td><?= $visita['FechaCita']->format('Y-m-d H:i') ?></td>
            <td><?= $visita['MotivoConsulta'] ?></td>
            <td><?= $visita['Diagnostico'] ?></td>
            <td><?= $visita['TratamientoRealizado'] ?></td>
            <td><?= $visita['ProximaCita'] ? $visita['ProximaCita']->format('Y-m-d H:i') : '—' ?></td>
            <td><?= $visita['EstadoCita'] ?></td>
            <td>
               <a href="factura.php?visita=<?= $visita['VisitaID'] ?>" class="btn btn-primary">💳 Ver/Agregar</a>
            </td>
        </tr>
    <?php } ?>
</table>
    
</body>
</html>





