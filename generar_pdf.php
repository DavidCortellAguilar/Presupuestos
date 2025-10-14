<?php
require 'db.php';
require 'vendor/autoload.php'; // Asegúrate de tener Dompdf instalado con Composer

use Dompdf\Dompdf;
use Dompdf\Options;

if (!isset($_GET['id'])) {
    die("ID de presupuesto no especificado.");
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM presupuesto WHERE id = ?");
$stmt->execute([$id]);
$presupuesto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$presupuesto) {
    die("Presupuesto no encontrado.");
}

// Variables del presupuesto
$cliente = htmlspecialchars($presupuesto['cliente']);
$descripcion = nl2br(htmlspecialchars($presupuesto['descripcion']));
$importe = number_format($presupuesto['importe'], 2, ',', '.');
$fecha = null;

// Asegurar zona horaria y obtener la fecha actual del servidor en formato d/m/Y
// Si tu servidor ya tiene date.timezone configurado en php.ini esto es redundante,
// pero lo forzamos aquí para evitar discrepancias.
if (!ini_get('date.timezone')) {
  date_default_timezone_set('Europe/Madrid');
}
try {
  $dt = new DateTime('now', new DateTimeZone(date_default_timezone_get()));
  $fecha = $dt->format('d/m/Y');
} catch (Exception $e) {
  // Fallback por si hay algún problema con DateTime
  $fecha = date('d/m/Y');
}

$num_presupuesto = str_pad($presupuesto['id'], 4, "0", STR_PAD_LEFT);
$trabajo = htmlspecialchars($presupuesto['trabajo']);

// HTML del presupuesto
$html = "
<!DOCTYPE html>
<html lang='es'>
<head>
<meta charset='UTF-8'>
<title>Presupuesto</title>
<style>
body {
  font-family: 'DejaVu Sans', sans-serif;
  font-size: 12px;
  margin: 40px;
  color: #000;
}

h1, h2, h3 {
  margin: 0;
  padding: 0;
}

.header {
  text-align: right;
  margin-bottom: 20px;
}

.header h1 {
  color: #0046ad;
  font-size: 18px;
  font-weight: bold;
}

.header p {
  font-size: 11px;
  line-height: 1.4;
}

.title {
  text-align: center;
  font-weight: bold;
  font-size: 16px;
  text-decoration: underline;
  margin: 25px 0 15px;
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 20px;
}

table, th, td {
  border: 1px solid #444;
}

th, td {
  padding: 6px 10px;
  text-align: left;
}

.section {
  margin: 40px 0;
}

.section-title {
  font-weight: bold;
  color: #0046ad;
  margin-bottom: 5px;
  font-size: 13px;
}

.line {
  border-bottom: 1px solid #0046ad;
  margin: 4px 0 10px;
}

ul {
  margin-top: 5px;
  padding-left: 15px;
}

ul li {
  margin-bottom: 4px;
}

.footer {
  margin-top: 30px;
  font-size: 12px;
}

.signature {
  margin-top: 40px;
}
</style>
</head>
<body>

<div class='header'>
  <h1>TEXTURIZA 25 SL</h1>
  <p>Calle San Antonio, 36 bajo – Godella<br>
  Tel: 679 70 50 66 / 670 52 51 95</p>
</div>

<div class='title'>PRESUPUESTO</div>

<table>
  <tr>
    <td><strong>Cliente:</strong></td>
    <td>$cliente</td>
  </tr>
  <tr>
    <td><strong>Nº Presupuesto:</strong></td>
    <td>$num_presupuesto</td>
  </tr>
  <tr>
    <td><strong>Fecha:</strong></td>
    <td>$fecha</td>
  </tr>
  <tr>
    <td><strong>Obra / Trabajo:</strong></td>
    <td>$trabajo</td>
  </tr>
</table>

<div class='section'>
  <div class='section-title'>Descripción de los trabajos</div>
  <div class='line'></div>
  <p>$descripcion</p>
</div>

<div class='section'>
  <div class='section-title'>Importe</div>
  <div class='line'></div>
  <table>
    <tr>
      <td><strong>TOTAL PRESUPUESTO (sin IVA):</strong></td>
      <td style='text-align:right;'>$importe €</td>
    </tr>
  </table>
</div>

<div class='section'>
  <div class='section-title'>Notas y Aclaraciones</div>
  <div class='line'></div>
  <ul>
    <li>Este presupuesto no tiene IVA incluido (21%).</li>
    <li>Suministro de agua y luz: a cargo de la propiedad.</li>
    <li>Forma de pago: 50% al inicio de los trabajos y 50% al finalizar.</li>
    <li>Los trabajos por administración serán: Operario 28,50€/h.</li>
    <li>De no ser de aplicación el precio de la propiedad (incluye gestión de licencia de Obras Menores y contenedor).</li>
    <li>En el caso de realizar algún trabajo no descrito en este presupuesto se valorará con anterioridad a su ejecución.</li>
  </ul>
</div>

<div class='footer'>
  Godella, a $fecha<br><br>
  <div class='signature'>
    <strong>Firma:</strong> ________________________________
  </div>
</div>

</body>
</html>
";

// Configurar dompdf
$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Mostrar PDF en el navegador (si quieres que se descargue, cambia a true)
$dompdf->stream("Presupuesto_$num_presupuesto.pdf", ["Attachment" => false]);
?>
