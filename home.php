<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Empresa - Inicio</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
        }
        .card-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }
        footer {
            background-color: #f8f9fa;
            padding: 20px 0;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<!-- Barra de navegación igual que en el panel -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="home.php">Mi Empresa</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="home.php">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="panel.php">Panel de Control</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Sección hero / presentación -->
<div class="hero">
    <div class="container">
        <h1 class="display-4">Bienvenidos a Mi Empresa</h1>
        <p class="lead">Soluciones innovadoras para la gestión de inventarios</p>
    </div>
</div>

<div class="container mt-5">
    <div class="row">
        <!-- Misión -->
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <div class="card-icon">🎯</div>
                    <h3 class="card-title">Misión</h3>
                    <p class="card-text">Proveer herramientas tecnológicas eficientes que optimicen la gestión de inventarios, permitiendo a nuestros clientes tomar decisiones basadas en datos precisos y en tiempo real.</p>
                </div>
            </div>
        </div>
        <!-- Visión -->
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <div class="card-icon">🌟</div>
                    <h3 class="card-title">Visión</h3>
                    <p class="card-text">Convertirnos en el aliado estratégico líder en soluciones de inventario para empresas de todos los tamaños, siendo reconocidos por nuestra innovación, confiabilidad y soporte personalizado.</p>
                </div>
            </div>
        </div>
        <!-- Contacto -->
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <div class="card-icon">📞</div>
                    <h3 class="card-title">Contacto</h3>
                    <p class="card-text">
                        <strong>Teléfono:</strong> +58 212 555 1234<br>
                        <strong>Email:</strong> info@miempresa.com<br>
                        <strong>Dirección:</strong> Av. Principal, Caracas, Venezuela
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="text-center">
    <div class="container">
        <p class="mb-0">&copy; <?php echo date('Y'); ?> Mi Empresa. Todos los derechos reservados.</p>
    </div>
</footer>

<!-- Bootstrap JS Bundle (opcional para interacciones) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>