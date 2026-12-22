<?php
// =====================================================
// prueba.php - Script con ejemplos comentados
// Según la guía del Colegio San Francisco de Asís
// Páginas 5-8 del PDF
// =====================================================

// 1. VARIABLE GLOBAL (está fuera de funciones)
$mensaje_global = "¡Hola, este mensaje es GLOBAL!";

// 2. VARIABLE LOCAL Y ÁMBITO (scope)
function probarAmbito($nombre) {
    // Variable LOCAL (solo existe dentro de esta función)
    $saludo_local = "Bienvenido/a " . $nombre . "!";
    
    // Para usar la variable global DENTRO de una función, usamos 'global'
    global $mensaje_global;
    
    return $saludo_local . " -> " . $mensaje_global;
}

// Llamamos a la función para ver cómo funciona el ámbito
echo "<h2>Variables Locales y Globales</h2>";
echo probarAmbito("Estudiante Cesar Hernandez");

// 3. DEFINICIÓN DE ARREGLO (array)
$lenguajes = ["PHP", "JavaScript", "Python", "Java"];
$persona = [
    "nombre" => "Carlos",
    "edad" => 30,
    "ciudad" => "Madrid"
];

echo "<h2>Arreglos Simples y Asociativos</h2>";
echo "Arreglo indexado: ";
print_r($lenguajes);
echo "<br>Arreglo asociativo: ";
print_r($persona);

// ==========================================================
// 4. CONDICIONAL (if-else)
// ==========================================================
echo "<h2>Condicionales</h2>";
date_default_timezone_set('America/Bogota');
$hora_actual = date("H"); // Obtiene la hora en formato 24h

if ($hora_actual < 12) {
    echo "Buenos días, son las " . $hora_actual . "hs";
} elseif ($hora_actual < 19) {
    echo "Buenas tardes, son las " . $hora_actual . "hs";
} else {
    echo "Buenas noches, son las " . $hora_actual . "hs";
}

// ==========================================================
// 5. CICLOS (for y foreach)
// ==========================================================
echo "<h2>Ciclos</h2>";
echo "<strong>Bucle 'for' para arreglo indexado:</strong><br>";
for ($i = 0; $i < count($lenguajes); $i++) {
    echo "- El lenguaje $i es: " . $lenguajes[$i] . "<br>";
}

echo "<br><strong>Bucle 'foreach' para arreglo asociativo:</strong><br>";
foreach ($persona as $variable => $valor) {
    echo "- La variable '$variable' tiene el valor: $valor<br>";
}

// ==========================================================
// 6. MANEJO DE EVENTOS (equivalente en PHP: datos de formulario)
// ==========================================================
echo "<h2>Manejo de Datos de Formulario (POST/GET)</h2>";
echo "Esto es lo más parecido a un 'evento' en PHP del lado del servidor.<br>";

// Verificamos si el formulario ha sido enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<strong>¡Evento 'formulario enviado' detectado!</strong><br>";
    
    $usuario = htmlspecialchars($_POST['nombre_usuario'] ?? 'invitado');
    $color = htmlspecialchars($_POST['color'] ?? 'desconocido');
    
    echo "El usuario '$usuario' envió el formulario con el color favorito '$color'.<br>";
    echo "<span style='background-color: $color; padding: 5px 10px; display: inline-block;'>Ejemplo de respuesta dinámica</span>";
} else {
    echo "Esperando evento (envío de formulario)...<br><br>";
    echo '<form method="post" action="">
            <label>Nombre: <input type="text" name="nombre_usuario"></label><br><br>
            <label>Color favorito: 
                <select name="color">
                    <option value="lightblue">Azul claro</option>
                    <option value="lightgreen">Verde claro</option>
                </select>
            </label><br><br>
            <button type="submit">¡Enviar (Esto es como un evento click)!</button>
          </form>';
}

echo "<hr>";
echo "<strong>Nota:</strong> Para probar variables globales en acción, cambia \$mensaje_global y recarga el script.";
?>