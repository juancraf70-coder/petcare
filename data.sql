-- =====================================================
-- PETCARE CONNECT - Base de Datos Completa
-- Versión con nombres de imágenes existentes
-- =====================================================

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS petcare_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE petcare_db;

-- =====================================================
-- TABLA: usuarios
-- =====================================================
CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    mascotas TEXT NULL,
    foto_perfil VARCHAR(255) NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- TABLA: productos
-- =====================================================
CREATE TABLE IF NOT EXISTS productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    imagen VARCHAR(255) DEFAULT 'producto_default.jpg',
    stock INT DEFAULT 10,
    categoria ENUM('alimento', 'accesorio', 'medicina', 'higiene', 'juguete') DEFAULT 'accesorio',
    activo TINYINT DEFAULT 1
);

-- =====================================================
-- TABLA: pedidos
-- =====================================================
CREATE TABLE IF NOT EXISTS pedidos (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    codigo_pedido VARCHAR(20) UNIQUE NOT NULL,
    usuario_id INT NULL,
    nombre_cliente VARCHAR(100) NOT NULL,
    email_cliente VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    direccion TEXT NOT NULL,
    ciudad VARCHAR(50),
    total_productos DECIMAL(10,2) NOT NULL,
    total_envio DECIMAL(10,2) DEFAULT 0,
    total_general DECIMAL(10,2) NOT NULL,
    estado ENUM('pendiente_pago', 'pendiente_verificacion', 'validado', 'en_despacho', 'entregado', 'cancelado') DEFAULT 'pendiente_pago',
    fecha_pedido DATETIME DEFAULT CURRENT_TIMESTAMP,
    comprobante_url VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id_usuario) ON DELETE SET NULL
);

-- =====================================================
-- TABLA: detalle_pedido
-- =====================================================
CREATE TABLE IF NOT EXISTS detalle_pedido (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT NOT NULL,
    id_producto INT NOT NULL,
    nombre_producto VARCHAR(150) NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido) ON DELETE CASCADE,
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
);

-- =====================================================
-- TABLA: contactos
-- =====================================================
CREATE TABLE IF NOT EXISTS contactos (
    id_contacto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    mensaje TEXT NOT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- TABLA: requerimientos
-- =====================================================
CREATE TABLE IF NOT EXISTS requerimientos (
    id_requerimiento INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    tipo_mascota VARCHAR(50),
    descripcion TEXT NOT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- TABLA: formulario_eventos (para la guía)
-- =====================================================
CREATE TABLE IF NOT EXISTS formulario_eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_usuario VARCHAR(100) NOT NULL,
    color_favorito VARCHAR(50) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- INSERTAR PRODUCTOS (CON TUS NOMBRES DE IMAGEN ORIGINALES)
-- =====================================================
INSERT INTO productos (id_producto, nombre, descripcion, precio, imagen, stock, categoria, activo) VALUES
(1, 'Comida Premium Perro Adulto 3kg', 'Alimento balanceado para perros adultos, rico en proteínas', 45000, 'comidaPerro.jpg', 10, 'alimento', 1),
(2, 'Comida Gato Adulto 2kg', 'Alimento premium para gatos, control de pelo y orina', 38000, 'comidaGato.jpg', 10, 'alimento', 1),
(3, 'Cama Ortopédica para Mascota', 'Cama acolchada con memory foam, alivia dolores articulares', 89000, 'cama.webp', 10, 'accesorio', 1),
(4, 'Collar Antipulgas', 'Collar repelente de pulgas y garrapatas, duración 6 meses', 25000, 'collarPulgas.png', 10, 'accesorio', 1),
(5, 'Shampoo Hipoalergénico', 'Shampoo para piel sensible, sin parabenos', 32000, 'shampoo.jpg', 10, 'higiene', 1),
(6, 'Juguete Cuerda Dental', 'Juguete de cuerda para limpieza dental y entretenimiento', 15000, 'jugeteCuerda.webp', 10, 'juguete', 1),
(7, 'Vitaminas para Perros', 'Suplemento vitamínico para pelo y articulaciones', 42000, 'vitaminas.webp', 10, 'medicina', 1),
(8, 'Correa Reflectiva', 'Correa ajustable con reflectores para paseos nocturnos', 28000, 'correa.webp', 10, 'accesorio', 1),
(9, 'Comedero Elevado', 'Comedero ajustable para evitar problemas cervicales', 55000, 'comedero.jpg', 10, 'accesorio', 1),
(10, 'Desparasitante Oral', 'Desparasitante interno para perros y gatos', 18000, 'desparasitante.jpg', 10, 'medicina', 1);

-- =====================================================
-- INSERTAR USUARIO ADMIN (contraseña: admin123)
-- =====================================================
INSERT INTO usuarios (nombre_completo, email, contrasena) VALUES
('Administrador', 'admin@petcare.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- =====================================================
-- INSERTAR USUARIO DE PRUEBA (contraseña: 123456)
-- =====================================================
-- Para generar el hash: echo password_hash('123456', PASSWORD_DEFAULT);
INSERT INTO usuarios (nombre_completo, email, contrasena, telefono) VALUES
('Usuario Prueba', 'prueba@test.com', '$2y$10$YourHashHere', '3001234567');

-- =====================================================
-- VERIFICACIÓN
-- =====================================================
SELECT '✅ Base de datos creada correctamente' as Estado;
SELECT COUNT(*) as Total_Productos FROM productos;
SELECT COUNT(*) as Total_Usuarios FROM usuarios;

-- =====================================================
-- TABLAS DEL FORO (estilo Reddit)
-- =====================================================
CREATE TABLE IF NOT EXISTS foro_categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL UNIQUE,
    slug VARCHAR(60) NOT NULL UNIQUE,
    descripcion VARCHAR(255),
    icono VARCHAR(10) DEFAULT '💬',
    color VARCHAR(20) DEFAULT '#ff7a45'
);

INSERT INTO foro_categorias (nombre, slug, descripcion, icono, color) VALUES
('Perros',        'perros',      'Todo sobre el cuidado de perros',      '🐶', '#ff7a45'),
('Gatos',         'gatos',       'Consejos para felinos',                '🐱', '#6c5ce7'),
('Aves',          'aves',        'Aves y loros domésticos',              '🦜', '#00b894'),
('Roedores',      'roedores',    'Conejos, hámsters, cobayas',           '🐹', '#e17055'),
('Salud',         'salud',       'Veterinaria y salud animal',           '💊', '#0984e3'),
('Adopción',      'adopcion',    'Adopta, no compres',                   '❤️', '#d63031'),
('General',       'general',     'Charla general sobre mascotas',        '💬', '#636e72');

CREATE TABLE IF NOT EXISTS foro_posts (
    id_post INT AUTO_INCREMENT PRIMARY KEY,
    id_categoria INT NOT NULL,
    usuario_id INT NULL,
    autor_nombre VARCHAR(100) NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    contenido TEXT NOT NULL,
    imagen VARCHAR(255) NULL,
    votos INT DEFAULT 0,
    num_comentarios INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_categoria) REFERENCES foro_categorias(id_categoria),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id_usuario) ON DELETE SET NULL,
    INDEX idx_categoria (id_categoria),
    INDEX idx_created (created_at)
);

CREATE TABLE IF NOT EXISTS foro_comentarios (
    id_comentario INT AUTO_INCREMENT PRIMARY KEY,
    id_post INT NOT NULL,
    usuario_id INT NULL,
    autor_nombre VARCHAR(100) NOT NULL,
    contenido TEXT NOT NULL,
    votos INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_post) REFERENCES foro_posts(id_post) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id_usuario) ON DELETE SET NULL,
    INDEX idx_post (id_post)
);

CREATE TABLE IF NOT EXISTS foro_votos (
    id_voto INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    tipo ENUM('post','comentario') NOT NULL,
    id_referencia INT NOT NULL,
    valor TINYINT NOT NULL, -- 1 = upvote, -1 = downvote
    UNIQUE KEY uq_voto (usuario_id, tipo, id_referencia),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
);