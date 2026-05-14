<?php
include('../app/config.php');
include('../app/libraries/vendor/autoload.php');

date_default_timezone_set('America/Managua');
$fecha = date('d/m/Y H:i');

use Dompdf\Dompdf;

$dompdf = new Dompdf();

$nro_venta = $_GET['nro_venta'] ?? null;

if (empty($nro_venta)) {
    die("Error: nro_venta no recibido");
}

// 🔹 DATOS CLIENTE
$nombre = $_GET['nombre'] ?? 'Consumidor Final';
$nit = $_GET['nit'] ?? '';
$celular = $_GET['celular'] ?? '';
$email = $_GET['email'] ?? '';

$sql_venta = "SELECT * FROM tb_ventas WHERE nro_venta = ?";
$query_venta = $pdo->prepare($sql_venta);
$query_venta->execute([$nro_venta]);
$venta = $query_venta->fetch(PDO::FETCH_ASSOC);

// 🔹 PRIMERO BUSCAR EN DETALLE_VENTA
$sql = "SELECT det.*, pro.nombre
FROM tb_detalle_venta det
INNER JOIN tb_almacen pro
ON det.id_producto = pro.id_producto
WHERE det.nro_venta = ?";

$query = $pdo->prepare($sql);
$query->execute([$nro_venta]);

$productos = $query->fetchAll(PDO::FETCH_ASSOC);

// 🔥 SI NO EXISTE LA VENTA AÚN, USAR CARRITO
if (empty($productos)) {

    $sql = "SELECT carr.*, pro.nombre, pro.precio_venta as precio
    FROM tb_carrito carr
    INNER JOIN tb_almacen pro
    ON carr.id_producto = pro.id_producto
    WHERE carr.nro_venta = ?";

    $query = $pdo->prepare($sql);
    $query->execute([$nro_venta]);

    $productos = $query->fetchAll(PDO::FETCH_ASSOC);
}

$query = $pdo->prepare($sql);
$query->execute([$nro_venta]);
$productos = $query->fetchAll(PDO::FETCH_ASSOC);

if (empty($productos)) {
    exit; // no muestra nada, pero evita errores
}

$total = 0;

// 🔥 RUTA DEL LOGO
$logo_path = realpath(__DIR__ . '/../almacen/logo/logo.png');

if (!$logo_path || !file_exists($logo_path)) {
    die("NO EXISTE EL LOGO EN: " . $logo_path);
}

$logo_data = base64_encode(file_get_contents($logo_path));
$logo = 'data:image/png;base64,' . $logo_data;

// 🔥 HTML DEL PDF
$html = '
<style>
body {
    font-family: Arial, sans-serif;
    font-size: 12px;
}

.header {
    text-align: center;
}

.logo {
    width: 80px;
}

.title {
    font-size: 20px;
    font-weight: bold;
}

.info {
    margin-top: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table th {
    background-color: #f2f2f2;
}

table th, table td {
    border: 1px solid #000;
    padding: 8px;
    text-align: center;
}

.total {
    font-weight: bold;
    background-color: #f2f2f2;
}
</style>

<div class="header">
    <img src="' . $logo . '" class="logo"><br>
    <span class="title">PROFORMA</span><br>
    <small>Tu Negocio</small>
</div>

<div class="info">
    <strong>Cliente:</strong> ' . $nombre . '<br>
    <strong>RUC/CI:</strong> ' . $nit . '<br>
    <strong>Celular:</strong> ' . $celular . '<br>
    <strong>Email:</strong> ' . $email . '
</div>

<table>
<tr>
    <th>Producto</th>
    <th>Cantidad</th>
    <th>Precio</th>
    <th>Subtotal</th>
</tr>';


foreach ($productos as $item) {

    if (isset($item['subtotal'])) {
        $subtotal = $item['subtotal'];
    } else {
        $subtotal = $item['cantidad'] * $item['precio'];
    }

    $total += $subtotal;

    $html .= '
    <tr>
        <td>' . $item['nombre'] . '</td>
        <td>' . $item['cantidad'] . '</td>
        <td>' . $item['precio'] . '</td>
        <td>' . number_format($subtotal,2) . '</td>
    </tr>';
}

$html .= '
<tr class="total">
    <td colspan="3">TOTAL</td>
    <td>' . number_format($total, 2) . '</td>
</tr>
</table>
';

// 🔥 GENERAR PDF
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->set_option('isRemoteEnabled', true);
$dompdf->render();

// MOSTRAR EN NAVEGADOR
$dompdf->stream("proforma_$nro_venta.pdf", ["Attachment" => false]);
