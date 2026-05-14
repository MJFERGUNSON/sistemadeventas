<?php
include('../app/config.php'); 
include('../layout/sesion.php');

include('../layout/parte1.php');
include('../app/controllers/ventas/listado_de_ventas.php');
include('../app/controllers/almacen/listado_de_productos.php');
include('../app/controllers/clientes/listado_de_clientes.php');

//RECIBIR LOS DATOS 
$cliente = $_GET['cliente'] ?? '';
$producto = $_GET['producto'] ?? '';
$cantidad = $_GET['cantidad'] ?? '';
$descripcion = $_GET['descripcion'] ?? '';


date_default_timezone_set('America/Managua');
$fechaHora = date('Y-m-d H:i:s');

if (isset($_GET['success'])): ?>
    <script>
        alert('Venta realizada correctamente');
        window.history.replaceState(null, null, window.location.pathname);
    </script>
<?php endif; ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1 class="m-0">Ventas</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->


    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-md-12">
                    <div class="card card-outline card-primary">
                        <div class="card-header">
                            <?php
                            $contador_de_ventas = 0;
                            foreach ($ventas_datos as $ventas_dato) {
                                $contador_de_ventas = $contador_de_ventas + 1;
                            }
                            ?>
                            <h3 class="card-title"><i class="fa fa-shopping-bag"></i>Venta Nro <input type="text" style="text-align: center" value="<?php echo $contador_de_ventas + 1; ?>" disabled></h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>

                        </div>

                        <div class="card-body">

                            <b>Carrito</b>
                            <button type="button" class="btn btn-primary" data-toggle="modal"
                                data-target="#modal-buscar_producto">
                                <i class="fa fa-search"></i>
                                Buscar producto
                            </button>
                            <!-- modal para visualizar datos de los proveedor -->
                            <div class="modal fade" id="modal-buscar_producto">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header" style="background-color: #1d36b6;color: white">
                                            <h4 class="modal-title">Busqueda del producto</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="table table-responsive">
                                                <table id="example1" class="table table-bordered table-hover table-sm">
                                                    <thead>
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Img</th>
                                                            <th>Producto</th>
                                                            <th>Stock</th>
                                                            <th>Precio</th>
                                                            <th></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $contador = 0;
                                                        foreach ($productos_datos as $productos_dato) {
                                                            $id_producto = $productos_dato['id_producto']; ?>
                                                            <tr>
                                                                <td><?php echo ++$contador; ?></td>

                                                                <td>
                                                                    <img src="<?php echo $URL . "/almacen/img_productos/" . $productos_dato['imagen']; ?>" width="40">
                                                                </td>

                                                                <td><?php echo $productos_dato['nombre']; ?></td>

                                                                <td><?php echo $productos_dato['stock']; ?></td>

                                                                <td><?php echo $productos_dato['precio_venta']; ?></td>

                                                                <td>
                                                                    <?php if ($productos_dato['stock'] > 0): ?>
                                                                        <button type="button" class="btn btn-success btn-sm btn-seleccionar"
                                                                            data-id="<?= $productos_dato['id_producto']; ?>"
                                                                            data-nombre="<?= $productos_dato['nombre']; ?>"
                                                                            data-descripcion="<?= $productos_dato['descripcion']; ?>"
                                                                            data-precio="<?= $productos_dato['precio_venta']; ?>"
                                                                            data-stock="<?= $productos_dato['stock']; ?>">
                                                                            ✔
                                                                        </button>
                                                                    <?php else: ?>
                                                                        <button class="btn btn-secondary btn-sm" disabled>
                                                                            Sin stock
                                                                        </button>
                                                                    <?php endif; ?>
                                                                </td>
                                                            </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <input type="text" id="id_producto" hidden>
                                                            <label for="">Producto</label>
                                                            <input type="text" id="producto" class="form-control" disabled>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label for="">Descripcion</label>
                                                            <input type="text" id="descripcion" class="form-control" disabled>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <label for="">Cantidad</label>
                                                            <input type="text" id="cantidad" class="form-control">
                                                            <small id="error_cantidad" class="text-error"></small>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <label for="">Precio Unitario</label>
                                                            <input type="text" id="precio_venta" class="form-control" disabled>
                                                        </div>
                                                    </div>

                                                </div>
                                                <button style="float: right" id="btn_registrar_carrito" class="btn btn-primary">Guardar</button>
                                                <div id="respuesta_carrito"></div>
                                                <script>
                                                    $('#btn_registrar_carrito').click(function() {

                                                        var nro_venta = '<?php echo $contador_de_ventas + 1; ?>';
                                                        var id_producto = $('#id_producto').val();
                                                        var cantidad = parseInt($('#cantidad').val());

                                                        // limpiar errores
                                                        $('#cantidad').removeClass('input-error');
                                                        $('#error_cantidad').text('');
                                                        $('#error_producto').text('');

                                                        var error = false;

                                                        if (id_producto == "") {
                                                            $('#error_producto').text('Seleccione un producto');
                                                            error = true;
                                                        }

                                                        if (cantidad == "" || cantidad <= 0) {
                                                            $('#cantidad').addClass('input-error');
                                                            $('#error_cantidad').text('Ingrese cantidad válida');
                                                            error = true;
                                                        }

                                                        if (stock_actual === 0) {
                                                            alert("Seleccione un producto primero");
                                                            return;
                                                        }

                                                        if (cantidad > stock_actual) {
                                                            alert("Stock disponible: " + stock_actual);
                                                            $('#cantidad').addClass('input-error');
                                                            return;
                                                        }

                                                        if (error) return;

                                                        var url = "../app/controllers/ventas/registrar_carrito.php";

                                                        $.get(url, {
                                                            nro_venta: nro_venta,
                                                            id_producto: id_producto,
                                                            cantidad: cantidad
                                                        }, function(datos) {
                                                            console.log("RESPUESTA:", datos); //IMPORTANTE
                                                            $('#respuesta_carrito').html(datos);
                                                            $('#modal-buscar_producto').modal('hide');
                                                            setTimeout(() => location.reload(), 300);
                                                        });

                                                    });
                                                    $('#cantidad').on('input', function() {
                                                        $(this).removeClass('input-error');
                                                        $('#error_cantidad').text('');
                                                    });
                                                </script>
                                                <br><br>


                                            </div>
                                        </div>
                                    </div>
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
                            </div>
                            <!-- /.modal -->
                            <br> <br>
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <thead class="bg-dark text-white">
                                        <tr>
                                            <th>#</th>
                                            <th>Producto</th>
                                            <th>Descripción</th>
                                            <th class="text-center">Cant.</th>
                                            <th class="text-center">Precio</th>
                                            <th class="text-center">Subtotal</th>
                                            <th class="text-center">Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $contador_de_carrito = 0;
                                        $cantidad_total = 0;
                                        $precio_unitario_total = 0;
                                        $precio_total = 0;
                                        $nro_venta = $contador_de_ventas + 1;
                                        $sql_carrito = "SELECT *, pro.nombre as nombre_producto, pro.descripcion as descripcion, pro.precio_venta as precio_venta 
                                        FROM tb_carrito AS carr INNER JOIN tb_almacen as pro ON carr.id_producto = pro.id_producto 
                                        WHERE nro_venta = '$nro_venta' ORDER BY id_carrito ASC";
                                        $query_carrito = $pdo->prepare($sql_carrito);
                                        $query_carrito->execute();
                                        $carrito_datos = $query_carrito->fetchAll(PDO::FETCH_ASSOC);
                                        foreach ($carrito_datos as $carrito_dato) {
                                            $id_carrito = $carrito_dato['id_carrito'];
                                            $contador_de_carrito = $contador_de_carrito + 1;
                                            $cantidad_total = $cantidad_total + $carrito_dato['cantidad'];
                                            $precio_unitario_total = $precio_unitario_total + floatval($carrito_dato['precio_venta']);

                                        ?>

                                            <tr>
                                                <td>
                                                    <center><?php echo $contador_de_carrito; ?></center>
                                                </td>
                                                <td><?php echo $carrito_dato['nombre_producto']; ?></td>
                                                <td><?php echo $carrito_dato['descripcion']; ?></td>
                                                <td>
                                                    <center><?php echo $carrito_dato['cantidad']; ?></center>
                                                </td>
                                                <td>
                                                    <center><?php echo $carrito_dato['precio_venta']; ?></center>
                                                </td>
                                                <td>
                                                    <center>
                                                        <?php
                                                        $cantidad = floatval($carrito_dato['cantidad']);
                                                        $precio_venta = floatval($carrito_dato['precio_venta']);
                                                        echo $subtotal = $cantidad * $precio_venta;
                                                        $precio_total = $precio_total + $subtotal;
                                                        ?>
                                                    </center>
                                                </td>
                                                <td>
                                                    <center>
                                                        <form action="../app//controllers//ventas/borrar_carrito.php" method="post">
                                                            <input type="text" name="id_carrito" value="<?php echo $id_carrito ?>" hidden>
                                                            <button type="submit" class="btn btn-danger" btn-sm><i class="fa fa-trash"></i> Borrar</button>
                                                        </form>
                                                    </center>
                                                </td>
                                            </tr>
                                        <?php } // cierre del foreach 
                                        ?>

                                        <tr class="bg-warning font-weight-bold">
                                            <td colspan="3" class="text-right">TOTAL</td>
                                            <td class="text-center"><?php echo $cantidad_total; ?></td>
                                            <td></td>
                                            <td class="text-center"><?php echo number_format($precio_total, 2); ?></td>
                                            <td></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <button class="btn btn-success" data-toggle="modal" data-target="#modal-pago">
                                    Finalizar Venta
                                </button>

                                <button onclick="generarPDF()" class="btn btn-danger">
                                    📄 Generar PDF
                                </button>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            <div class="form-group">
                <label>Tipo de Venta</label>
                <select id="tipo_venta" class="form-control">
                    <option value="rapida">Venta Rápida (Sin cliente)</option>
                    <option value="factura">Factura con datos del cliente</option>
                </select>
            </div>

            <div id="bloque_cliente" style="display:none;">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-outline card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fa fa-user-check"></i>Datos del Cliente</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                </div>

                            </div>

                            <div class="card-body">

                                <b>Cliente</b>
                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                    data-target="#modal-buscar_cliente">
                                    <i class="fa fa-search"></i>
                                    Buscar Cliente
                                </button>
                                <!-- modal para visualizar datos de los clientes -->
                                <div class="modal fade" id="modal-buscar_cliente">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header" style="background-color: #1d36b6;color: white">
                                                <h4 class="modal-title">Busqueda del cliente</h4>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>

                                            <div class="modal-body">
                                                <div class="table table-responsive">
                                                    <table id="example2" class="table table-bordered table-striped table-sm">
                                                        <thead>
                                                            <tr>
                                                                <th>
                                                                    <center>Nro</center>
                                                                </th>
                                                                <th>
                                                                    <center>Selecionar</center>
                                                                </th>
                                                                <th>
                                                                    <center>Nombre del Cliente</center>
                                                                </th>
                                                                <th>
                                                                    <center>Nit/CI</center>
                                                                </th>
                                                                <th>
                                                                    <center>Celular</center>
                                                                </th>
                                                                <th>
                                                                    <center>Email</center>
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $contador_de_clientes = 0;
                                                            foreach ($clientes_datos as $clientes_dato) {
                                                                $id_cliente = $clientes_dato['id_cliente'];
                                                                $contador_de_clientes = $contador_de_clientes + 1; ?>
                                                                <tr>
                                                                    <td>
                                                                        <center><?php echo $contador_de_clientes; ?></center>
                                                                    </td>
                                                                    <td>
                                                                        <center> <button id="btn_pasar_cliente<?php echo $id_cliente; ?>" class="btn btn-info">Seleccionar</button></center>
                                                                        <script>
                                                                            $('#btn_pasar_cliente<?php echo $id_cliente; ?>').click(function() {
                                                                                var id_cliente = '<?php echo $clientes_dato['id_cliente']; ?>';
                                                                                $('#id_cliente_hidden').val(id_cliente);
                                                                                var nombre_cliente = '<?php echo $clientes_dato['nombre_cliente']; ?>';
                                                                                $('#nombre_cliente').val(nombre_cliente);
                                                                                var nit_ci_cliente = '<?php echo $clientes_dato['nit_ci_cliente']; ?>';
                                                                                $('#nit_ci_cliente').val(nit_ci_cliente);
                                                                                var celular_cliente = '<?php echo $clientes_dato['celular_cliente']; ?>';
                                                                                $('#celular_cliente').val(celular_cliente);
                                                                                var email_cliente = '<?php echo $clientes_dato['email_cliente']; ?>';
                                                                                $('#email_cliente').val(email_cliente);

                                                                                $('#modal-buscar_cliente').modal('toggle');
                                                                            });
                                                                        </script>
                                                                    </td>
                                                                    <td><?php echo $clientes_dato['nombre_cliente']; ?></td>
                                                                    <td>
                                                                        <center><?php echo $clientes_dato['nit_ci_cliente']; ?></center>
                                                                    </td>
                                                                    <td>
                                                                        <center><?php echo $clientes_dato['celular_cliente']; ?></center>
                                                                    </td>
                                                                    <td>
                                                                        <center><?php echo $clientes_dato['email_cliente']; ?></center>
                                                                    </td>
                                                                </tr>
                                                            <?php
                                                            }
                                                            ?>
                                                        </tbody>

                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /.modal-content -->
                                    </div>
                                    <!-- /.modal-dialog -->
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">Nombre del Cliente</label>
                                            <input type="text" class="form-control" id="nombre_cliente" value="<?php echo $cliente; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">Nit/Ci del Cliente</label>
                                            <input type="text" class="form-control" id="nit_ci_cliente">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">Celular</label>
                                            <input type="text" class="form-control" id="celular_cliente">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="">Email</label>
                                            <input type="text" class="form-control" id="email_cliente">
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>

            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<div class="modal fade" id="modal-pago">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-success">
                <h4 class="modal-title">💳 Método de Pago</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <form id="form_venta" action="../app/controllers/ventas/guardar_venta.php" method="post">
                <div class="modal-body">

                    <input type="hidden" name="nro_venta" value="<?php echo $contador_de_ventas + 1; ?>">
                    <input type="hidden" name="total" id="total_venta" value="<?php echo $precio_total; ?>">
                    <input type="hidden" name="cliente" id="cliente_hidden">

                    <div class="form-group">
                        <label>Método de Pago</label>
                        <select name="metodo_pago" class="form-control">
                            <option value="EFECTIVO">Efectivo</option>
                            <option value="TARJETA">Tarjeta</option>
                            <option value="TRANSFERENCIA">Transferencia</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Total a pagar</label>
                        <input type="text" class="form-control" value="<?php echo $precio_total; ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label>Monto recibido</label>
                        <input type="number" name="monto_recibido" id="monto_recibido" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Cambio</label>
                        <input type="text" id="cambio" class="form-control" readonly>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-success">Guardar Venta</button>
                </div>
                <input type="hidden" name="id_cliente" id="id_cliente_hidden">
                <input type="hidden" name="nombre_cliente" id="cliente_hidden_nombre">
                <input type="hidden" name="nit_ci_cliente" id="cliente_hidden_nit">
                <input type="hidden" name="celular_cliente" id="cliente_hidden_celular">
                <input type="hidden" name="email_cliente" id="cliente_hidden_email">
            </form>

        </div>
    </div>
</div>

<?php include('../layout/mensajes.php'); ?>
<?php include('../layout/parte2.php'); ?>

<style>
    .input-error {
        border: 1px solid red !important;
    }

    .text-error {
        color: red;
        font-size: 12px;
    }

    table td {
        font-size: 14px;
    }

    table th {
        font-size: 14px;
    }

    .bg-warning {
        font-size: 16px;
    }

    .modal-dialog {
        max-width: 900px;
    }

    .modal-body {
        max-height: 70vh;
        overflow-y: auto;
    }

    .table-responsive {
        overflow-x: auto !important;
    }
</style>

<script>
    //LLENAR PRODUCTOS AUTOMATICAMENTE
    $(document).ready(function() {

        var producto = "<?php echo $producto; ?>";
        var cantidad = "<?php echo $cantidad; ?>";
        var descripcion = "<?php echo $descripcion; ?>";

        if (producto !== "") {
            $('#producto').val(producto);
            $('#descripcion').val(descripcion);
            $('#cantidad').val(cantidad);
        }

    });


    $('#monto_recibido').on('input', function() {
        var recibido = parseFloat($(this).val()) || 0;
        var total = parseFloat($('#total_venta').val()) || 0;
        var cambio = recibido - total;

        $('#cambio').val(cambio.toFixed(2));
    });
</script>

<script>
    $('#form_venta').submit(function() {

        $('#cliente_hidden_nombre').val($('#nombre_cliente').val());
        $('#cliente_hidden_nit').val($('#nit_ci_cliente').val());
        $('#cliente_hidden_celular').val($('#celular_cliente').val());
        $('#cliente_hidden_email').val($('#email_cliente').val());

    });
</script>

<script>
    $('#tipo_venta').change(function() {

        var tipo = $(this).val();

        if (tipo === 'factura') {
            $('#bloque_cliente').slideDown();
        } else {
            $('#bloque_cliente').slideUp();

            // limpiar datos
            $('#nombre_cliente').val('');
            $('#nit_ci_cliente').val('');
            $('#celular_cliente').val('');
            $('#email_cliente').val('');
            $('#id_cliente_hidden').val('');
        }

    });
</script>

<script>
    let stock_actual = 0;

    $('#example1 tbody').on('click', '.btn-seleccionar', function() {

        var id = $(this).data('id');
        var nombre = $(this).data('nombre');
        var descripcion = $(this).data('descripcion');
        var precio = $(this).data('precio');
        stock_actual = $(this).data('stock');

        $('#id_producto').val(id);
        $('#producto').val(nombre);
        $('#descripcion').val(descripcion);
        $('#precio_venta').val(precio);
        $('#cantidad').val(1);

        // 🔥 HACER SCROLL DENTRO DEL MODAL
        $('.modal-body').animate({
            scrollTop: $('#cantidad').offset().top
        }, 500);

        // 🔥 ENFOCAR EL INPUT
        setTimeout(function() {
            $('#cantidad').focus().select();
        }, 300);

    });
</script>

<script>
    function generarPDF() {

        let total = <?php echo $precio_total; ?>;

        if (total <= 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Atención',
                text: 'Debe agregar productos primero',
                confirmButtonColor: '#dc3545'
            });
            return;
        }

        let nombre = $('#nombre_cliente').val();
        let nit = $('#nit_ci_cliente').val();
        let celular = $('#celular_cliente').val();
        let email = $('#email_cliente').val();

        let url = `../ventas/factura_pdf.php?nro_venta=<?php echo $contador_de_ventas + 1; ?>&nombre=${nombre}&nit=${nit}&celular=${celular}&email=${email}`;

        window.open(url, '_blank');
    }
</script>

<script>
    $(function() {
        $("#example1").DataTable({
            "pageLength": 5,
            "language": {
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Productos",
                "infoEmpty": "Mostrando 0 a 0 de 0 Productos",
                "infoFiltered": "(Filtrado de _MAX_ total Productos)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ Productos",
                "loadingRecords": "Cargando...",
                "processing": "Procesando...",
                "search": "Buscador:",
                "zeroRecords": "Sin resultados encontrados",
                "paginate": {
                    "first": "Primero",
                    "last": "Ultimo",
                    "next": "Siguiente",
                    "previous": "Anterior"
                }
            },
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,

        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    });


    $(function() {
        $("#example2").DataTable({
            "pageLength": 5,
            "language": {
                "emptyTable": "No hay información",
                "info": "Mostrando _START_ a _END_ de _TOTAL_ Clientes",
                "infoEmpty": "Mostrando 0 a 0 de 0 Clientes",
                "infoFiltered": "(Filtrado de _MAX_ total Clientes)",
                "infoPostFix": "",
                "thousands": ",",
                "lengthMenu": "Mostrar _MENU_ Clientes",
                "loadingRecords": "Cargando...",
                "processing": "Procesando...",
                "search": "Buscador:",
                "zeroRecords": "Sin resultados encontrados",
                "paginate": {
                    "first": "Primero",
                    "last": "Ultimo",
                    "next": "Siguiente",
                    "previous": "Anterior"
                }
            },
            "responsive": false,
            "lengthChange": true,
            "autoWidth": false,

        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    });
</script>