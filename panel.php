<?php
require_once 'functions.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - Inventario</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        .card {
            margin-bottom: 20px;
        }
        .stats-card {
            background: #f8f9fa;
            border-left: 4px solid #0d6efd;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Mi Empresa</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="home.php">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="panel.php">Panel de Control</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="alert alert-info">
                <?php echo saludoDinamico(); ?> Bienvenido al panel de gestión de inventario.
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Estadísticas -->
        <div class="col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <h5 class="card-title">Valor Total del Inventario</h5>
                    <p class="card-text display-6" id="totalValor">$0.00</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <h5 class="card-title">Precio Promedio</h5>
                    <p class="card-text display-6" id="precioPromedio">$0.00</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulario para añadir producto -->
    <div class="card">
        <div class="card-header">
            Añadir Producto
        </div>
        <div class="card-body">
            <form id="formAddProduct">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="categoria" class="form-label">Categoría</label>
                        <input type="text" class="form-control" id="categoria" required>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label for="cantidad" class="form-label">Cantidad</label>
                        <input type="number" class="form-control" id="cantidad" required min="0">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label for="precio" class="form-label">Precio</label>
                        <input type="number" step="0.01" class="form-control" id="precio" required min="0">
                    </div>
                    <div class="col-md-2 mb-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Agregar Producto</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Listado de productos con opciones de editar/eliminar -->
    <div class="card">
        <div class="card-header">
            Listado de Productos
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Cantidad</th>
                            <th>Precio</th>
                            <th>Fecha Registro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tablaProductos">
                        <tr>
                            <td colspan="7" class="text-center">Cargando productos...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal para editar producto -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formEditProduct">
                    <input type="hidden" id="edit_id">
                    <div class="mb-3">
                        <label for="edit_nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="edit_nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_categoria" class="form-label">Categoría</label>
                        <input type="text" class="form-control" id="edit_categoria" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_cantidad" class="form-label">Cantidad</label>
                        <input type="number" class="form-control" id="edit_cantidad" required min="0">
                    </div>
                    <div class="mb-3">
                        <label for="edit_precio" class="form-label">Precio</label>
                        <input type="number" step="0.01" class="form-control" id="edit_precio" required min="0">
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Objeto para representar un producto (opcional pero se pide)
    class Producto {
        constructor(id, nombre, categoria, cantidad, precio, fecha_registro) {
            this.id = id;
            this.nombre = nombre;
            this.categoria = categoria;
            this.cantidad = cantidad;
            this.precio = precio;
            this.fecha_registro = fecha_registro;
        }
    }

    // Función para obtener todos los productos desde el servidor
    async function cargarProductos() {
        try {
            const response = await fetch('api_products.php?action=list');
            const data = await response.json();
            if (data.success) {
                return data.data.map(p => new Producto(p.id, p.nombre, p.categoria, p.cantidad, p.precio, p.fecha_registro));
            } else {
                throw new Error(data.message);
            }
        } catch (error) {
            console.error('Error al cargar productos:', error);
            return [];
        }
    }

    // Función para calcular estadísticas (total valor y precio promedio)
    function calcularEstadisticas(productos) {
        let total = 0;
        let sumaPrecios = 0;
        productos.forEach(p => {
            total += p.cantidad * p.precio;
            sumaPrecios += p.precio;
        });
        const promedio = productos.length > 0 ? sumaPrecios / productos.length : 0;
        return { total, promedio };
    }

    // Función para actualizar la tabla y las estadísticas
    async function actualizarPanel() {
        const productos = await cargarProductos();
        if (productos.length === 0) {
            document.getElementById('tablaProductos').innerHTML = '<tr><td colspan="7" class="text-center">No hay productos registrados.</td></tr>';
            document.getElementById('totalValor').innerText = '$0.00';
            document.getElementById('precioPromedio').innerText = '$0.00';
            return;
        }

        // Construir tabla
        let html = '';
        productos.forEach(p => {
            html += `<tr>
                        <td>${p.id}</td>
                        <td>${escapeHtml(p.nombre)}</td>
                        <td>${escapeHtml(p.categoria)}</td>
                        <td>${p.cantidad}</td>
                        <td>$${p.precio.toFixed(2)}</td>
                        <td>${p.fecha_registro}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="abrirEditar(${p.id})">Editar</button>
                            <button class="btn btn-sm btn-danger" onclick="eliminarProducto(${p.id})">Eliminar</button>
                        </td>
                     </tr>`;
        });
        document.getElementById('tablaProductos').innerHTML = html;

        // Calcular y mostrar estadísticas
        const { total, promedio } = calcularEstadisticas(productos);
        document.getElementById('totalValor').innerText = `$${total.toFixed(2)}`;
        document.getElementById('precioPromedio').innerText = `$${promedio.toFixed(2)}`;
    }

    // Función auxiliar para escapar HTML (evitar XSS)
    function escapeHtml(str) {
        return str.replace(/[&<>]/g, function(m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            return m;
        });
    }

    // Agregar producto con AJAX (POST)
    document.getElementById('formAddProduct').addEventListener('submit', async function(e) {
        e.preventDefault();
        const nuevoProducto = {
            nombre: document.getElementById('nombre').value,
            categoria: document.getElementById('categoria').value,
            cantidad: parseInt(document.getElementById('cantidad').value),
            precio: parseFloat(document.getElementById('precio').value)
        };

        try {
            const response = await fetch('api_products.php?action=add', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(nuevoProducto)
            });
            const data = await response.json();
            if (data.success) {
                Swal.fire('Éxito', data.message, 'success');
                // Limpiar formulario
                document.getElementById('formAddProduct').reset();
                // Actualizar tabla y estadísticas
                await actualizarPanel();
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        } catch (error) {
            Swal.fire('Error', 'Error de conexión', 'error');
        }
    });

    // Función para abrir modal de edición y cargar datos del producto
    window.abrirEditar = async function(id) {
        try {
            const response = await fetch(`api_products.php?action=get&id=${id}`);
            const data = await response.json();
            if (data.success) {
                const p = data.data;
                document.getElementById('edit_id').value = p.id;
                document.getElementById('edit_nombre').value = p.nombre;
                document.getElementById('edit_categoria').value = p.categoria;
                document.getElementById('edit_cantidad').value = p.cantidad;
                document.getElementById('edit_precio').value = p.precio;
                const modal = new bootstrap.Modal(document.getElementById('editModal'));
                modal.show();
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        } catch (error) {
            Swal.fire('Error', 'No se pudo cargar el producto', 'error');
        }
    };

    // Enviar edición
    document.getElementById('formEditProduct').addEventListener('submit', async function(e) {
        e.preventDefault();
        const productoEditado = {
            id: parseInt(document.getElementById('edit_id').value),
            nombre: document.getElementById('edit_nombre').value,
            categoria: document.getElementById('edit_categoria').value,
            cantidad: parseInt(document.getElementById('edit_cantidad').value),
            precio: parseFloat(document.getElementById('edit_precio').value)
        };

        try {
            const response = await fetch('api_products.php?action=edit', {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(productoEditado)
            });
            const data = await response.json();
            if (data.success) {
                Swal.fire('Éxito', data.message, 'success');
                const modal = bootstrap.Modal.getInstance(document.getElementById('editModal'));
                modal.hide();
                await actualizarPanel();
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        } catch (error) {
            Swal.fire('Error', 'Error de conexión', 'error');
        }
    });

    // Eliminar producto
    window.eliminarProducto = async function(id) {
        const result = await Swal.fire({
            title: '¿Estás seguro?',
            text: 'Esta acción no se puede deshacer',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        });
        if (result.isConfirmed) {
            try {
                const response = await fetch(`api_products.php?action=delete&id=${id}`, { method: 'DELETE' });
                const data = await response.json();
                if (data.success) {
                    Swal.fire('Eliminado', data.message, 'success');
                    await actualizarPanel();
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'Error de conexión', 'error');
            }
        }
    };

    // Cargar panel al inicio
    actualizarPanel();
</script>
</body>
</html>