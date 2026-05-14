<?php
include('../../config.php'); 

$nro_venta = $_POST['nro_venta'];
$metodo_pago = $_POST['metodo_pago'];
$id_cliente = $_POST['id_cliente'] ?? null;
$monto_recibido = $_POST['monto_recibido'];
date_default_timezone_set('America/Managua');
$fecha = date('Y-m-d H:i:s');

$id_cliente = $_POST['id_cliente'] ?? null;

$nombre = $_POST['nombre_cliente'] ?? '';
$nit = $_POST['nit_ci_cliente'] ?? '';
$celular = $_POST['celular_cliente'] ?? '';
$email = $_POST['email_cliente'] ?? '';

if (empty($nro_venta)) {
    die("Error: nro_venta no recibido");
}

// 🔹 OBTENER CARRITO
$sql_carrito = "SELECT * FROM tb_carrito WHERE nro_venta=?";
$query = $pdo->prepare($sql_carrito);
$query->execute([$nro_venta]);
$carrito = $query->fetchAll(PDO::FETCH_ASSOC);

// VALIDAR CARRITO
if (empty($carrito)) {
    echo "<h3>No hay productos en el carrito</h3>";
    exit;
}
// 🔥 CREAR O BUSCAR CLIENTE
if (!empty($nombre)) {

    // Buscar si ya existe por NIT
    $query_cliente = $pdo->prepare("SELECT id_cliente FROM tb_clientes WHERE nit_ci_cliente = :nit LIMIT 1");
    $query_cliente->bindParam(':nit', $nit);
    $query_cliente->execute();

    $cliente_existente = $query_cliente->fetch(PDO::FETCH_ASSOC);

    if ($cliente_existente) {
        $id_cliente = $cliente_existente['id_cliente'];
    } else {
        // Crear cliente nuevo
        $insert_cliente = $pdo->prepare("INSERT INTO tb_clientes 
        (nombre_cliente, nit_ci_cliente, celular_cliente, email_cliente) 
        VALUES (:nombre, :nit, :celular, :email)");

        $insert_cliente->execute([
            ':nombre' => $nombre,
            ':nit' => $nit,
            ':celular' => $celular,
            ':email' => $email
        ]);

        $id_cliente = $pdo->lastInsertId();
    }
}

// 🔹 OBTENER CARRITO
$sql_carrito = "SELECT * FROM tb_carrito WHERE nro_venta=?";
$query = $pdo->prepare($sql_carrito);
$query->execute([$nro_venta]);
$carrito = $query->fetchAll(PDO::FETCH_ASSOC);

// VALIDAR
if (empty($id_cliente)) {
    $id_cliente = 3; // consumidor final
}

if (empty($carrito)) {
    $id_cliente = $_POST['id_cliente'];
}

// 🔹 CALCULAR TOTAL (AQUÍ SE CREA $total ✅)
$total = 0;

foreach ($carrito as $item) {

    $sql_producto = "SELECT precio_venta, stock FROM tb_almacen WHERE id_producto=?";
    $query_producto = $pdo->prepare($sql_producto);
    $query_producto->execute([$item['id_producto']]);
    $producto = $query_producto->fetch(PDO::FETCH_ASSOC);

    $total += $item['cantidad'] * $producto['precio_venta'];
}

$cambio = $monto_recibido - $total;

// 🔥 TRANSACCIÓN
$pdo->beginTransaction();

try {

    // ✅ INSERT CORRECTO (MISMO # DE CAMPOS Y VALORES)

    $sentencia = $pdo->prepare("INSERT INTO tb_ventas 
        (nro_venta, id_cliente, total, metodo_pago, monto_recibido, cambio, fyh_creacion)
            VALUES (:nro_venta, :id_cliente, :total, :metodo_pago, :monto_recibido, :cambio, :fyh)");

    $sentencia->execute([
        ':nro_venta' => $nro_venta,
        ':id_cliente' => $id_cliente,
        ':total' => $total,
        ':metodo_pago' => $metodo_pago,
        ':monto_recibido' => $monto_recibido,
        ':cambio' => $cambio,
        ':fyh' => $fecha
    ]);

    // 🔹 DETALLE + STOCK
    foreach ($carrito as $item) {

        $id_producto = $item['id_producto'];
        $cantidad = $item['cantidad'];

        $sql_producto = "SELECT precio_venta, stock FROM tb_almacen WHERE id_producto=?";
        $query_producto = $pdo->prepare($sql_producto);
        $query_producto->execute([$id_producto]);
        $producto = $query_producto->fetch(PDO::FETCH_ASSOC);

        $precio = $producto['precio_venta'];
        $stock_actual = $producto['stock'];

        // VALIDAR STOCK
        if ($cantidad > $stock_actual) {
            throw new Exception("Stock insuficiente del producto ID: $id_producto");
        }

        $subtotal = $cantidad * $precio;

        // INSERT DETALLE
        $detalle = $pdo->prepare("
        INSERT INTO tb_detalle_venta 
        (nro_venta, id_producto, cantidad, precio, subtotal)
        VALUES (?, ?, ?, ?, ?)
        ");

        $detalle->execute([
            $nro_venta,
            $id_producto,
            $cantidad,
            $precio,
            $subtotal
        ]);

        // UPDATE STOCK
        $nuevo_stock = $stock_actual - $cantidad;

        $update = $pdo->prepare("UPDATE tb_almacen SET stock=? WHERE id_producto=?");
        $update->execute([$nuevo_stock, $id_producto]);
    }

    // LIMPIAR CARRITO
    $delete = $pdo->prepare("DELETE FROM tb_carrito WHERE nro_venta=?");
    $delete->execute([$nro_venta]);

    $pdo->commit();

    header('Location: ' . $URL . '/ventas/create.php?success=1');
    exit();
} catch (Exception $e) {

    $pdo->rollBack();
    die("Error en la venta: " . $e->getMessage());
}
