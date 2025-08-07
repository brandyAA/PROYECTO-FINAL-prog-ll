<?php
include 'conexion.php';

if (!isset($_GET['visita'])) {
    echo "Visita no especificada.";
    exit;
}

$visitaID = $_GET['visita'];

// Obtener datos de la visita y del paciente
$sql = "SELECT v.*, p.NombreCompleto 
        FROM Visitas v
        JOIN Pacientes p ON v.PacienteID = p.PacienteID
        WHERE v.VisitaID = ?";
$stmt = sqlsrv_query($conn, $sql, [$visitaID]);
$visita = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

if (!$visita) {
    echo "Visita no encontrada.";
    exit;
}

// Verificar si ya existe factura
$sqlFactura = "SELECT * FROM Facturas WHERE VisitaID = ?";
$stmtFactura = sqlsrv_query($conn, $sqlFactura, [$visitaID]);
$factura = sqlsrv_fetch_array($stmtFactura, SQLSRV_FETCH_ASSOC);

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $costo = $_POST['costo'];
    $metodo = $_POST['metodo'];
    $pagado = isset($_POST['pagado']) ? 1 : 0;

    $sqlInsert = "INSERT INTO Facturas (VisitaID, Costo, MetodoPago, Pagado)
                  VALUES (?, ?, ?, ?)";

    $params = [$visitaID, $costo, $metodo, $pagado];

    if (sqlsrv_query($conn, $sqlInsert, $params)) {
        echo "✅ Factura registrada exitosamente.";
        $factura = true; // fuerza recarga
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

<h2>Factura para la Visita de <?= htmlspecialchars($visita['NombreCompleto']) ?> (<?= $visita['FechaCita']->format('Y-m-d') ?>)</h2>

<?php if ($factura): ?>
    <p><strong>Método de Pago:</strong> <?= $factura['MetodoPago'] ?></p>
    <p><strong>Costo:</strong> RD$<?= number_format($factura['Costo'], 2) ?></p>
    <p><strong>Estado de Pago:</strong> <?= $factura['Pagado'] ? 'Pagado' : 'Pendiente' ?></p>
<?php else: ?>
    <form method="POST">
        Costo: <input type="number" step="0.01" name="costo" required><br>
        Método de Pago:
        <select name="metodo">
            <option value="Efectivo">Efectivo</option>
            <option value="Tarjeta">Tarjeta</option>
            <option value="Transferencia">Transferencia</option>
        </select><br>
        ¿Pagado?: <input type="checkbox" name="pagado"><br>
        <button type="submit">Guardar Factura</button>
    </form>
<?php endif; ?>

<br><a href="visitas.php?paciente=<?= $visita['PacienteID'] ?>">← Volver a visitas</a>
    
</body>
</html>

