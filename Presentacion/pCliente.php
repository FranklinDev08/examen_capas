<?php
include '../NEGOCIO/nCliente.php';
//$clientes = [];
$clientes = nCliente::CargarTabla();
$nCliente = new nCliente();
$valoresCiudad = $nCliente->obtenerValoresCiudad();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['guardar'])) {
        $nombre = $_POST['nombre'];
        $nit_ci = $_POST['nit_ci'];
        $empresa = $_POST['empresa'];
        $telefono = $_POST['telefono'];
        $correo = $_POST['correo'];
        $direccion = $_POST['direccion'];
        $ciudad = $_POST['ciudad'];
        $res = new nCliente();
        $res->AdicionarCliente($nombre, $nit_ci, $empresa, $telefono, $correo, $direccion, $ciudad);
        $clientes = nCliente::CargarTabla();
    }
    if (isset($_POST['modificar'])) {
        $id_cliente = $_POST['id_cliente'];
        $nombre = $_POST['nombre'];
        $nit_ci = $_POST['nit_ci'];
        $empresa = $_POST['empresa'];
        $telefono = $_POST['telefono'];
        $correo = $_POST['correo'];
        $direccion = $_POST['direccion'];
        $ciudad = $_POST['ciudad'];
        $res = new nCliente();
        $res->ModificarCliente($id_cliente, $nombre, $nit_ci, $empresa, $telefono, $correo, $direccion, $ciudad);
        $clientes = nCliente::CargarTabla();
    }
    if (isset($_POST['Eliminar'])) {
        $id_cliente = $_POST['id_cliente'];
        $res = new nCliente(); 
        $res->EliminarCliente($id_cliente); 
        $clientes = nCliente::CargarTabla();
    }
    if (isset($_POST['buscar'])) {
        $busqueda = $_POST['buscar'];
        $res = new nCliente();
        $cliente_encontrado = $res->BuscarCliente($busqueda);
    }
}

if (!isset($cliente_encontrado) || empty($cliente_encontrado)) {
    $clientes = nCliente::CargarTabla(); 
} else {
    $clientes = $cliente_encontrado;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador de Clientes</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
</head>
<body class="bg-light">

<div class="container py-4">
    <div class="content-wrapper">
        <div class="content-header mb-4">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <h1 class="m-0 text-dark">Administrador de Clientes</h1>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="content">
            <div class="container-fluid">
                <div class="row g-3 mb-4 align-items-center">
                    <div class="col-md-6">
                        <form id="formularioBuscar" action="pCliente.php" method="POST" class="d-flex align-items-center">
                            <label for="buscar" class="me-2 text-nowrap">Buscar Cliente:</label>
                            <input type="text" id="buscar" name="buscar" class="form-control me-2" placeholder="Ingrese el nombre o NIT">
                            <button type="submit" class="btn btn-primary">Buscar</button>
                        </form>
                    </div>
                    <div class="col-md-6 text-end">
                        <button type="button" class="btn btn-warning me-2" data-bs-toggle="modal" data-bs-target="#exampleModal">Registrar Nuevo Cliente</button>
                        <a href="../REPORTES/exportarClientes.php" class="btn btn-success">
                            <i class="fas fa-file-excel"></i> Exportar a Excel
                        </a>
                    </div>
                </div>

                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Registrar nuevo Cliente</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form method="post" action="pCliente.php">
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="nombre" class="form-label">Nombre del Cliente:</label>
                                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="nit_ci" class="form-label">NIT o C.I.:</label>
                                        <input type="text" class="form-control" id="nit_ci" name="nit_ci" required>
                                        <small id="nitError" class="text-danger" style="display:none;">Solo se permiten números.</small>
                                    </div>
                                    <div class="mb-3">
                                        <label for="empresa" class="form-label">Nombre de Empresa:</label>
                                        <input type="text" class="form-control" id="empresa" name="empresa" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="telefono" class="form-label">Número de Teléfono:</label>
                                        <input type="text" class="form-control" id="telefono" name="telefono" required>
                                        <small id="telefonoError" class="text-danger" style="display:none;">Ingrese solo números por favor.</small>
                                    </div>
                                    <div class="mb-3">
                                        <label for="correo" class="form-label">Correo electrónico:</label>
                                        <input type="email" class="form-control" id="correo" name="correo" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="direccion" class="form-label">Dirección Cliente:</label>
                                        <input type="text" class="form-control" id="direccion" name="direccion" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="ciudad" class="form-label">Ciudad de residencia:</label>
                                        <select class="form-select" id="ciudad" name="ciudad">
                                            <option value="">Selecciona una Ciudad</option>
                                            <?php foreach ($valoresCiudad as $ciudad): ?>
                                                <option value="<?php echo htmlspecialchars($ciudad); ?>"><?php echo htmlspecialchars($ciudad); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                    <button type="submit" name="guardar" class="btn btn-primary">Guardar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-primary shadow-sm">
                            <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between">
                                <h3 class="card-title mb-0">Clientes Registrados</h3>
                            </div>
                            <div class="card-body">
                                <?php if (count($clientes) > 0): ?>
                                    <div class="table-responsive">
                                        <table id="example1" class="table table-bordered table-striped align-middle">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Nombre</th>
                                                    <th>Nit/C.I.</th>
                                                    <th>Empresa</th>
                                                    <th>Teléfono</th>
                                                    <th style="width: 200px; text-align: center;">Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $contador = 1;
                                                foreach ($clientes as $cliente): ?>
                                                    <tr>
                                                        <td><?php echo $contador; ?></td>
                                                        <td><?php echo htmlspecialchars($cliente['nombre']); ?></td>
                                                        <td><?php echo htmlspecialchars($cliente['nit_ci']); ?></td>
                                                        <td><?php echo htmlspecialchars($cliente['empresa']); ?></td>
                                                        <td><?php echo htmlspecialchars($cliente['telefono']); ?></td>
                                                        <td class="text-center">
                                                            <div class="d-flex justify-content-center gap-1">
                                                                <button type="button" class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#verModal_<?php echo $cliente['id_cliente']; ?>">
                                                                    <i class="fa fa-eye"></i>
                                                                </button>
                                                                <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#editarModal_<?php echo $cliente['id_cliente']; ?>">
                                                                    <i class="fa fa-pencil-alt"></i> Modificar
                                                                </button>
                                                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#eliminarModal_<?php echo $cliente['id_cliente']; ?>">
                                                                    Eliminar
                                                                </button>
                                                            </div>

                                                            <div class="modal fade" id="verModal_<?php echo $cliente['id_cliente']; ?>" tabindex="-1" aria-labelledby="verModalLabel_<?php echo $cliente['id_cliente']; ?>" aria-hidden="true">
                                                                <div class="modal-dialog modal-lg text-start">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title" id="verModalLabel_<?php echo $cliente['id_cliente']; ?>">Detalles del Cliente</h5>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <table class="table table-bordered">
                                                                                <tr><th>Nombre del Cliente</th><td><?php echo htmlspecialchars($cliente['nombre']); ?></td></tr>
                                                                                <tr><th>Nit o Cédula de identidad</th><td><?php echo htmlspecialchars($cliente['nit_ci']); ?></td></tr>
                                                                                <tr><th>Empresa</th><td><?php echo htmlspecialchars($cliente['empresa']); ?></td></tr>
                                                                                <tr><th>Teléfono del Cliente</th><td><?php echo htmlspecialchars($cliente['telefono']); ?></td></tr>
                                                                                <tr><th>Email Cliente</th><td><?php echo htmlspecialchars($cliente['correo']); ?></td></tr>
                                                                                <tr><th>Dirección</th><td><?php echo htmlspecialchars($cliente['direccion']); ?></td></tr>
                                                                                <tr><th>Ciudad de Residencia</th><td><?php echo htmlspecialchars($cliente['ciudad']); ?></td></tr>
                                                                                <tr><th>Fecha de Registro</th><td><?php echo htmlspecialchars($cliente['fecha'] ?? 'N/A'); ?></td></tr>
                                                                            </table>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="modal fade" id="editarModal_<?php echo $cliente['id_cliente']; ?>" tabindex="-1" aria-labelledby="actualizarModalLabel_<?php echo $cliente['id_cliente']; ?>" aria-hidden="true">
                                                                <div class="modal-dialog text-start">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title" id="actualizarModalLabel_<?php echo $cliente['id_cliente']; ?>">Actualizar Cliente</h5>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                        </div>
                                                                        <form action="pCliente.php" method="post">
                                                                            <div class="modal-body">
                                                                                <input type="hidden" name="id_cliente" value="<?php echo $cliente['id_cliente']; ?>">
                                                                                <div class="mb-3">
                                                                                    <label class="form-label" for="nombre_<?php echo $cliente['id_cliente']; ?>">Nombre del Cliente</label>
                                                                                    <input type="text" class="form-control" id="nombre_<?php echo $cliente['id_cliente']; ?>" name="nombre" value="<?php echo htmlspecialchars($cliente['nombre']); ?>" required>
                                                                                </div>
                                                                                <div class="mb-3">
                                                                                    <label class="form-label" for="nit_<?php echo $cliente['id_cliente']; ?>">NIT / Cédula Identidad</label>
                                                                                    <input type="text" class="form-control" id="nit_<?php echo $cliente['id_cliente']; ?>" name="nit_ci" pattern="[0-9]*" title="Ingrese solo números" value="<?php echo htmlspecialchars($cliente['nit_ci']); ?>" required>
                                                                                </div>
                                                                                <div class="mb-3">
                                                                                    <label class="form-label" for="empresa_<?php echo $cliente['id_cliente']; ?>">Nombre de Empresa</label>
                                                                                    <input type="text" class="form-control" id="empresa_<?php echo $cliente['id_cliente']; ?>" name="empresa" value="<?php echo htmlspecialchars($cliente['empresa']); ?>" required>
                                                                                </div>
                                                                                <div class="mb-3">
                                                                                    <label class="form-label" for="telefono_<?php echo $cliente['id_cliente']; ?>">Teléfono</label>
                                                                                    <input type="text" class="form-control" id="telefono_<?php echo $cliente['id_cliente']; ?>" name="telefono" pattern="[0-9]*" title="Ingrese solo números" value="<?php echo htmlspecialchars($cliente['telefono']); ?>" required>
                                                                                </div>
                                                                                <div class="mb-3">
                                                                                    <label class="form-label" for="correo_<?php echo $cliente['id_cliente']; ?>">Correo Electrónico</label>
                                                                                    <input type="email" class="form-control" id="correo_<?php echo $cliente['id_cliente']; ?>" name="correo" value="<?php echo htmlspecialchars($cliente['correo']); ?>" required>
                                                                                </div>
                                                                                <div class="mb-3">
                                                                                    <label class="form-label" for="direccion_<?php echo $cliente['id_cliente']; ?>">Dirección</label>
                                                                                    <input type="text" class="form-control" id="direccion_<?php echo $cliente['id_cliente']; ?>" name="direccion" value="<?php echo htmlspecialchars($cliente['direccion']); ?>" required>
                                                                                </div>
                                                                                <div class="mb-3">
                                                                                    <label class="form-label" for="ciudad_<?php echo $cliente['id_cliente']; ?>">Ciudad de Residencia</label>
                                                                                    <select class="form-select" id="ciudad_<?php echo $cliente['id_cliente']; ?>" name="ciudad">
                                                                                        <?php foreach ($valoresCiudad as $ciudad): ?>
                                                                                            <option value="<?php echo htmlspecialchars($ciudad); ?>" <?php echo ($ciudad === $cliente['ciudad']) ? 'selected' : ''; ?>>
                                                                                                <?php echo htmlspecialchars($ciudad); ?>
                                                                                            </option>
                                                                                        <?php endforeach; ?>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                                                <button type="submit" class="btn btn-primary" name="modificar">Guardar cambios</button>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="modal fade" id="eliminarModal_<?php echo $cliente['id_cliente']; ?>" tabindex="-1" aria-labelledby="eliminarModalLabel_<?php echo $cliente['id_cliente']; ?>" aria-hidden="true">
                                                                <div class="modal-dialog text-start">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title" id="eliminarModalLabel_<?php echo $cliente['id_cliente']; ?>">Confirmar Eliminación</h5>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                        </div>
                                                                        <form action="pCliente.php" method="post">
                                                                            <div class="modal-body">
                                                                                <input type="hidden" name="id_cliente" value="<?php echo $cliente['id_cliente']; ?>">
                                                                                <p>¿Está seguro de que desea eliminar al siguiente cliente?</p>
                                                                                <div class="mb-3">
                                                                                    <label class="form-label">Nombre del Cliente</label>
                                                                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($cliente['nombre']); ?>" readonly>
                                                                                </div>
                                                                                <div class="mb-3">
                                                                                    <label class="form-label">NIT / Cédula de Identidad</label>
                                                                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($cliente['nit_ci']); ?>" readonly>
                                                                                </div>
                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                                                <input type="submit" class="btn btn-danger" value="Eliminar" name="Eliminar">
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </td>
                                                    </tr>
                                                    <?php 
                                                    $contador++;
                                                endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted mb-0">No hay usuarios para mostrar.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.colVis.min.js"></script>

<script>
$(document).ready(function () {
    // Inicialización de DataTable (corregido el id que apuntaba a "#example1")
    var table = $("#example1").DataTable({
        "pageLength": 7,
        "language": {
            "emptyTable": "No hay información",
            "info": "Mostrando _START_ a _END_ de _TOTAL_ usuarios",
            "infoEmpty": "Mostrando 0 a 0 de 0 usuarios",
            "infoFiltered": "(filtrado de _MAX_ total usuarios)",
            "lengthMenu": "Mostrar _MENU_ usuarios",
            "loadingRecords": "Cargando...",
            "processing": "Procesando...",
            "search": "Buscador de usuarios",
            "zeroRecords": "No se encontraron resultados",
            "paginate": {
                "first": "Primero",
                "last": "Último",
                "next": "Siguiente",
                "previous": "Anterior"
            }
        },
        "responsive": true, 
        "lengthChange": true, 
        "autoWidth": false,
        "buttons": [
            {
                extend: 'collection',
                text: 'Reportes',
                className: 'btn btn-secondary',
                buttons: [
                    { text: 'Copiar', extend: 'copy' },
                    { extend: 'pdf' },
                    { extend: 'csv' },
                    { extend: 'excel' },
                    { text: 'Imprimir', extend: 'print' }
                ]
            }, 
            {
                extend: 'colvis',
                text: 'Visor de columnas',
                className: 'btn btn-secondary',
                collectionLayout: 'fixed three column'
            }
        ]
    });
    
    // Mover los botones al contenedor adecuado si existe en tu DOM (ej: AdminLTE wrappers)
    table.buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
});

// Validaciones en tiempo de ejecución nativas
document.addEventListener('DOMContentLoaded', function() {
    var nitInput = document.getElementById('nit_ci');
    var nitError = document.getElementById('nitError');

    if (nitInput) {
        nitInput.addEventListener('input', function() {
            var value = nitInput.value.replace(/\D/g, '');
            if (nitInput.value !== value) {
                nitError.style.display = 'block';
                nitInput.value = value;
            } else {
                nitError.style.display = 'none';
            }
        });
    }

    var telefonoInput = document.getElementById('telefono');
    var telefonoError = document.getElementById('telefonoError');

    if (telefonoInput) {
        telefonoInput.addEventListener('input', function() {
            var value = telefonoInput.value.replace(/\D/g, '');
            if (telefonoInput.value !== value) {
                telefonoError.style.display = 'block';
                telefonoInput.value = value;
            } else {
                telefonoError.style.display = 'none';
            }
        });
    }
});
</script>
</body>
</html>