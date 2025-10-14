<?php
require 'db.php';

if (isset($_POST['guardar'])) {
    $cliente = $_POST['cliente'];
    $descripcion = $_POST['descripcion'];
    $importe = $_POST['importe'];
    $trabajo = $_POST['trabajo'];

    $stmt = $pdo->prepare("INSERT INTO presupuesto (cliente, trabajo, descripcion, importe) VALUES (?, ?, ?, ?)");
    $stmt->execute([$cliente, $trabajo, $descripcion, $importe]);

    header("Location: index.php?ok=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presupuestos</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <div class="container">
        <h1>Presupuestos Texturiza25 SL</h1>

        <?php if (isset($_GET['ok'])): ?>
            <p class="success">Presupuesto guardado correctamente.</p>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="text" name="cliente" placeholder="Nombre del Cliente" required>
            <input type="text" name="trabajo" placeholder="Nombre del Trabajo" required>
            <textarea name="descripcion" placeholder="Descripción" required></textarea>
            <input type="number" step="0.01" name="importe" placeholder="Importe (€)" required>
            <button type="submit" name="guardar">Guardar Presupuesto</button>
        </form>

        <h2>Presupuestos Guardados</h2>

        <div class="grid-presupuestos">
            <?php
            $stmt = $pdo->query("SELECT * FROM presupuesto ORDER BY id DESC");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
            ?>
                <div class="presupuesto-box">
                    <h3>#<?= $row['id'] ?> - <?= htmlspecialchars($row['trabajo']) ?></h3>
                    <p><strong>Cliente:</strong> <?= htmlspecialchars($row['cliente']) ?></p>
                    <p><strong>Descripción:</strong> <?= htmlspecialchars($row['descripcion']) ?></p>
                    <p class="precio"><?= number_format($row['importe'], 2, ',', '.') ?> €</p>
                    <a class="pdf-btn" href="generar_pdf.php?id=<?= $row['id'] ?>" target="_blank">📄 Descargar PDF</a>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>
