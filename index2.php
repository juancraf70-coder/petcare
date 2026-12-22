<?php
// Variables globales para ejemplos
$mensaje_global = "¡Hola, este mensaje es GLOBAL!";
$lenguajes = ["PHP", "JavaScript", "Python", "Java"];
$persona = [
    "nombre" => "Carlos",
    "edad" => 30,
    "ciudad" => "Madrid"
];

function probarAmbito($nombre) {
    global $mensaje_global;
    $saludo_local = "Bienvenido/a " . $nombre . "!";
    return $saludo_local . " -> " . $mensaje_global;
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PETCARE - Recordando PHP y Bootstrap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .contenido-centrado {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100%;
            padding: 20px;
        }
        code {
            background: #f4f4f4;
            padding: 2px 5px;
            border-radius: 4px;
            font-size: 0.85rem;
        }
        pre {
            background: #1e1e1e;
            color: #d4d4d4;
            padding: 12px;
            border-radius: 8px;
            font-size: 0.75rem;
            overflow-x: auto;
        }
        .ejemplo-card {
            transition: transform 0.2s;
        }
        .ejemplo-card:hover {
            transform: translateY(-3px);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark" style="background-color: #ff7a45;">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-paw"></i> PetCare Connect - Clase PHP
            </a>
            <div>
                <a href="prueba.php" class="btn btn-outline-light btn-sm me-2">
                    <i class="bi bi-file-code"></i> prueba.php
                </a>
                <a href="index.php" class="btn btn-light btn-sm">
                    <i class="bi bi-house"></i> Volver
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Columna izquierda: Ejemplos PHP -->
            <div class="col-lg-6" style="background-color: #f0f8ff; min-height: 100vh;">
                <div class="contenido-centrado">
                    <h2 class="text-primary mb-4">
                        <i class="bi bi-code-slash"></i> Ejemplos de PHP
                    </h2>
                    
                    <!-- 1. Variables Locales y Globales -->
                    <div class="card w-100 mb-3 ejemplo-card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">1. Variables Locales y Globales</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Resultado:</strong> <?php echo probarAmbito("Estudiante"); ?></p>
                            <pre>
// Variable GLOBAL
$mensaje_global = "¡Hola, este mensaje es GLOBAL!";

function probarAmbito($nombre) {
    // Variable LOCAL
    $saludo_local = "Bienvenido/a " . $nombre;
    // Usamos 'global' para acceder a variable global
    global $mensaje_global;
    return $saludo_local . " -> " . $mensaje_global;
}</pre>
                        </div>
                    </div>

                    <!-- 2. Arreglos -->
                    <div class="card w-100 mb-3 ejemplo-card">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">2. Arreglos Indexados y Asociativos</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Arreglo indexado:</strong></p>
                            <pre>&lt;?php
$lenguajes = ["PHP", "JavaScript", "Python", "Java"];
print_r($lenguajes);
?&gt;</pre>
                            <p><strong>Resultado:</strong> <?php print_r($lenguajes); ?></p>
                            <hr>
                            <p><strong>Arreglo asociativo:</strong></p>
                            <pre>&lt;?php
$persona = [
    "nombre" => "Carlos",
    "edad" => 30,
    "ciudad" => "Madrid"
];
print_r($persona);
?&gt;</pre>
                            <p><strong>Resultado:</strong> <?php print_r($persona); ?></p>
                        </div>
                    </div>

                    <!-- 3. Condicionales -->
                    <div class="card w-100 mb-3 ejemplo-card">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">3. Condicionales (if/elseif/else)</h5>
                        </div>
                        <div class="card-body">
                            <?php
                            date_default_timezone_set('America/Bogota');
                            $hora_actual = date("H");
                            ?>
                            <p><strong>Hora actual:</strong> <?php echo $hora_actual; ?> horas</p>
                            <pre>
if ($hora_actual < 12) {
    echo "Buenos días";
} elseif ($hora_actual < 19) {
    echo "Buenas tardes";
} else {
    echo "Buenas noches";
}</pre>
                            <p><strong>Resultado:</strong> 
                            <?php
                            if ($hora_actual < 12) {
                                echo "<span class='text-success'>🌅 Buenos días, son las " . $hora_actual . "hs</span>";
                            } elseif ($hora_actual < 19) {
                                echo "<span class='text-warning'>🌤️ Buenas tardes, son las " . $hora_actual . "hs</span>";
                            } else {
                                echo "<span class='text-info'>🌙 Buenas noches, son las " . $hora_actual . "hs</span>";
                            }
                            ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Columna derecha: Más ejemplos y formulario -->
            <div class="col-lg-6" style="background-color: #e8f4f8; min-height: 100vh;">
                <div class="contenido-centrado">
                    
                    <!-- 4. Ciclos -->
                    <div class="card w-100 mb-3 ejemplo-card">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">4. Ciclos (for y foreach)</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Bucle for:</strong></p>
                            <pre>
for ($i = 0; $i < count($lenguajes); $i++) {
    echo "- " . $lenguajes[$i];
}</pre>
                            <p><strong>Resultado:</strong></p>
                            <ul>
                                <?php for ($i = 0; $i < count($lenguajes); $i++): ?>
                                    <li><?php echo $lenguajes[$i]; ?></li>
                                <?php endfor; ?>
                            </ul>
                            
                            <p><strong>Bucle foreach:</strong></p>
                            <pre>
foreach ($persona as $variable => $valor) {
    echo "- $variable: $valor";
}</pre>
                            <p><strong>Resultado:</strong></p>
                            <ul>
                                <?php foreach ($persona as $variable => $valor): ?>
                                    <li><strong><?php echo ucfirst($variable); ?>:</strong> <?php echo $valor; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>

                    <!-- 5. Manejo de Formularios (Evento POST) -->
                    <div class="card w-100 mb-3 ejemplo-card">
                        <div class="card-header bg-danger text-white">
                            <h5 class="mb-0">5. Manejo de Eventos (Formulario POST)</h5>
                        </div>
                        <div class="card-body">
                            <?php
                            if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['enviar_form'])) {
                                $usuario = htmlspecialchars($_POST['nombre_usuario'] ?? 'invitado');
                                $color = htmlspecialchars($_POST['color'] ?? 'lightblue');
                                echo "<div class='alert alert-success'>";
                                echo "<strong>✅ ¡Evento 'formulario enviado' detectado!</strong><br>";
                                echo "Usuario: <strong>$usuario</strong><br>";
                                echo "Color favorito: <strong>$color</strong><br>";
                                echo "<span style='background-color: $color; padding: 5px 10px; display: inline-block; margin-top: 10px;'>
                                        Respuesta dinámica con tu color favorito
                                      </span>";
                                echo "</div>";
                            } else {
                                ?>
                                <form method="post" action="">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Nombre:</label>
                                        <input type="text" name="nombre_usuario" class="form-control" placeholder="Tu nombre">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Color favorito:</label>
                                        <select name="color" class="form-select">
                                            <option value="lightblue">🔵 Azul claro</option>
                                            <option value="lightgreen">🟢 Verde claro</option>
                                            <option value="lightcoral">🔴 Rojo coral</option>
                                            <option value="lightyellow">🟡 Amarillo claro</option>
                                        </select>
                                    </div>
                                    <button type="submit" name="enviar_form" class="btn btn-danger w-100">
                                        <i class="bi bi-send"></i> Enviar (Evento POST)
                                    </button>
                                </form>
                                <?php
                            }
                            ?>
                            <hr>
                            <div class="alert alert-secondary small mt-2">
                                <strong><i class="bi bi-info-circle"></i> Explicación:</strong>
                                PHP detecta el evento cuando el formulario se envía vía POST.
                                Usamos <code>$_SERVER["REQUEST_METHOD"]</code> para verificar.
                            </div>
                        </div>
                    </div>

                    <!-- Resumen de conceptos -->
                    <div class="card w-100 mb-3">
                        <div class="card-header bg-dark text-white">
                            <h5 class="mb-0"><i class="bi bi-list-check"></i> Conceptos aprendidos</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <ul class="small">
                                        <li>✅ Variables globales vs locales</li>
                                        <li>✅ Uso de <code>global</code></li>
                                        <li>✅ Arreglos indexados</li>
                                        <li>✅ Arreglos asociativos</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul class="small">
                                        <li>✅ Condicionales if/elseif/else</li>
                                        <li>✅ Ciclos for y foreach</li>
                                        <li>✅ <code>$_POST</code> y formularios</li>
                                        <li>✅ <code>htmlspecialchars()</code></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center py-3 bg-light">
        <div class="container">
            <small>Colegio San Francisco de Asís - Desarrollo de Software | PETCARE Connect</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>