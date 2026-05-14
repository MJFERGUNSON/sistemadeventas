<?php

include('../app/config.php');
include('../layout/sesion.php');
include('../layout/parte1.php');

$nro_venta = $_GET['nro_venta'] ?? '';

if (empty($nro_venta)) {
    die("Venta no encontrada");
}

// 🔹 OBTENER DATOS DE LA VENTA
$sql_venta = "SELECT v.*, c.nombre_cliente, c.nit_ci_cliente,
c.celular_cliente, c.email_cliente
FROM tb_ventas v
LEFT JOIN tb_clientes c ON v.id_cliente = c.id_cliente
WHERE v.nro_venta = ?";

$query_venta = $pdo->prepare($sql_venta);
$query_venta->execute([$nro_venta]);

$venta = $query_venta->fetch(PDO::FETCH_ASSOC);

if (!$venta) {
    die("La venta no existe");
}

// 🔹 OBTENER DETALLE
$sql_detalle = "SELECT det.*, pro.nombre
FROM tb_detalle_venta det
INNER JOIN tb_almacen pro
ON det.id_producto = pro.id_producto
WHERE det.nro_venta = ?";

$query_detalle = $pdo->prepare($sql_detalle);
$query_detalle->execute([$nro_venta]);

$detalles = $query_detalle->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
            <h1>
                <i class="fa fa-receipt"></i>
                Detalle de Venta #<?php echo $venta['nro_venta']; ?>
            </h1>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">

            <!-- DATOS -->
            <div class="card card-outline card-primary">

                <div class="card-header">
                    <h3 class="card-title">
                        Información de la Venta
                    </h3>
                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-4">
                            <b>Cliente:</b><br>
                            <?php echo $venta['nombre_cliente'] ?? 'Consumidor Final'; ?>
                        </div>

                        <div class="col-md-4">
                            <b>NIT / CI:</b><br>
                            <?php echo $venta['nit_ci_cliente']; ?>
                        </div>

                        <div class="col-md-4">
                            <b>Celular:</b><br>
                            <?php echo $venta['celular_cliente']; ?>
                        </div>

                    </div>

                    <br>

                    <div class="row">

                        <div class="col-md-4">
                            <b>Método de pago:</b><br>
                            <?php echo $venta['metodo_pago']; ?>
                        </div>

                        <div class="col-md-4">
                            <b>Total:</b><br>
                            C$ <?php echo number_format($venta['total'], 2); ?>
                        </div>

                        <div class="col-md-4">
                            <b>Fecha:</b><br>
                            <?php echo $venta['fyh_creacion']; ?>
                        </div>

                    </div>

                </div>
            </div>

            <!-- PRODUCTOS -->
            <div class="card card-outline card-success">

                <div class="card-header">
                    <h3 class="card-title">
                        Productos Vendidos
                    </h3>
                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped">

                            <thead class="bg-dark text-white">
                                <tr>
                                    <th>#</th>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th>Precio</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php
                                $contador = 0;

                                foreach ($detalles as $detalle) {
                                    $contador++;
                                ?>

                                    <tr>

                                        <td><?php echo $contador; ?></td>

                                        <td>
                                            <?php echo $detalle['nombre']; ?>
                                        </td>

                                        <td>
                                            <?php echo $detalle['cantidad']; ?>
                                        </td>

                                        <td>
                                            C$ <?php echo number_format($detalle['precio'], 2); ?>
                                        </td>

                                        <td>
                                            C$ <?php echo number_format($detalle['subtotal'], 2); ?>
                                        </td>

                                    </tr>

                                <?php } ?>

                            </tbody>

                            <tfoot>
                                <tr class="bg-warning">

                                    <th colspan="4" class="text-right">
                                        TOTAL
                                    </th>

                                    <th>
                                        C$ <?php echo number_format($venta['total'], 2); ?>
                                    </th>

                                </tr>
                            </tfoot>

                        </table>

                    </div>

                    <br>

                    <a href="factura_pdf.php?nro_venta=<?php echo $venta['nro_venta']; ?>"
                       target="_blank"
                       class="btn btn-danger">

                        <i class="fa fa-file-pdf"></i>
                        Imprimir PDF

                    </a>

                    <a href="index.php"
                       class="btn btn-secondary">

                        Volver

                    </a>

                </div>

            </div>

        </div>
    </div>

</div>

<?php include('../layout/parte2.php'); ?>