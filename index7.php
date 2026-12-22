<?php
require_once 'includes/conexion.php';

// Verificar/Crear la tabla necesaria para esta guía
$sql_create = "CREATE TABLE IF NOT EXISTS formulario_eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_usuario VARCHAR(100) NOT NULL,
    color_favorito VARCHAR(50) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conexion->query($sql_create);

$mensaje = "";
$error = "";

// Procesar inserción de datos
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['guardar_registro'])) {
    $nombre_raw = trim($_POST['nombre_usuario'] ?? '');
    $color_raw = trim($_POST['color'] ?? '');
    
    if (empty($nombre_raw)) {
        $error = "El nombre es obligatorio";
    } else {
        // Sentencia preparada para evitar inyección SQL
        $stmt = $conexion->prepare("INSERT INTO formulario_eventos (nombre_usuario, color_favorito) VALUES (?, ?)");
        if ($stmt) {
            $stmt->bind_param('ss', $nombre_raw, $color_raw);
            if ($stmt->execute()) {
                $mensaje = "Registro guardado exitosamente";
            } else {
                $error = "Error al guardar: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = "Error en la preparación de la consulta";
        }
    }
}

// Obtener todos los registros
$registros = $conexion->query("SELECT * FROM formulario_eventos ORDER BY id DESC");
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PETCARE - Gestión de Eventos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar navbar-dark" style="background-color: #ff7a45;">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-paw"></i> PetCare Connect - Gestión de Eventos
            </a>
            <div>
                <a href="index2.php" class="btn btn-outline-light btn-sm me-2">Clase PHP</a>
                <a href="index.php" class="btn btn-light btn-sm">Volver al inicio</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row">
            <div class="col-lg-5">
                <div class="card shadow">
                    <div class="card-header" style="background-color: #ff7a45; color: white;">
                        <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Formulario de Registro</h4>
                    </div>
                    <div class="card-body">
                        <?php if($mensaje): ?>
                            <div class="alert alert-success"><?php echo htmlspecialchars($mensaje); ?></div>
                        <?php endif; ?>
                        <?php if($error): ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nombre completo *</label>
                                <input type="text" name="nombre_usuario" class="form-control" 
                                       placeholder="Ingresa tu nombre" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Color favorito</label>
                                <select name="color" class="form-select">
                                    <option value="lightblue">🔵 Azul claro</option>
                                    <option value="lightgreen">🟢 Verde claro</option>
                                    <option value="lightcoral">🔴 Rojo coral</option>
                                    <option value="lightyellow">🟡 Amarillo claro</option>
                                    <option value="lavender">🟣 Lavanda</option>
                                </select>
                            </div>
                            <button type="submit" name="guardar_registro" class="btn btn-primary w-100">
                                <i class="bi bi-save"></i> Guardar Registro
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="card mt-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="bi bi-shield-check"></i> Buenas Prácticas</h5>
                    </div>
                    <div class="card-body">
                        <ul class="small">
                            <li><strong>Prepared Statements:</strong> Evita inyección SQL</li>
                            <li><strong>htmlspecialchars():</strong> Previene XSS</li>
                            <li><strong>trim():</strong> Limpia espacios en blanco</li>
                            <li><strong>Validación:</strong> Campos obligatorios</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-7">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="bi bi-table"></i> Registros Guardados</h4>
                    </div>
                    <div class="card-body">
                        <?php if($registros && $registros->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>Color favorito</th>
                                            <th>Ejemplo</th>
                                            <th>Fecha</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($row = $registros->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $row['id']; ?></td>
                                            <td><?php echo htmlspecialchars($row['nombre_usuario']); ?></td>
                                            <td><?php echo htmlspecialchars($row['color_favorito']); ?></td>
                                            <td>
                                                <span style="background-color: <?php echo $row['color_favorito']; ?>; 
                                                             padding: 2px 8px; border-radius: 4px;">
                                                    Texto ejemplo
                                                </span>
                                            </td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($row['fecha_registro'])); ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info text-center">
                                <i class="bi bi-inbox display-4 d-block"></i>
                                No hay registros aún. Completa el formulario para agregar.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <footer class="text-center py-4 bg-light mt-5">
        <div class="container">
            <p class="mb-0">Colegio San Francisco de Asís - Desarrollo de Software</p>
            <small class="text-muted">PETCARE Connect - Sistema de Gestión para el Bienestar Animal</small>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>