<?php
include 'conexion.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "ID no especificado.";
    exit;
}

$sql = "DELETE FROM Pacientes WHERE PacienteID = ?";
$stmt = sqlsrv_prepare($conn, $sql, [$id]);
if (sqlsrv_execute($stmt)) {
    header("Location: pacientes.php");
    exit;
} else {
    echo "❌ Error: no se pudo eliminar. Verifica si tiene visitas o facturas.";
}