-- =====================================================
-- MetalMim - Base de Datos
-- Plataforma E-commerce y Gestión Integral
-- =====================================================

CREATE DATABASE IF NOT EXISTS metalmim CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE metalmim;

-- =====================================================
-- Tabla: admin_users
-- =====================================================
CREATE TABLE admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    activo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: categorias
-- =====================================================
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    descripcion TEXT,
    imagen VARCHAR(255),
    orden INT DEFAULT 0,
    activo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: productos
-- =====================================================
CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT NOT NULL,
    nombre VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    descripcion_corta VARCHAR(300),
    descripcion_larga TEXT,
    precio_minorista DECIMAL(10,2) NOT NULL DEFAULT 0,
    precio_mayorista DECIMAL(10,2) NOT NULL DEFAULT 0,
    dimensiones VARCHAR(100),
    material VARCHAR(200),
    colores_disponibles VARCHAR(300),
    video_url VARCHAR(500),
    activo TINYINT(1) DEFAULT 1,
    destacado TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: producto_variantes
-- =====================================================
CREATE TABLE producto_variantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    nombre_variante VARCHAR(150) NOT NULL,
    precio_minorista DECIMAL(10,2) NOT NULL DEFAULT 0,
    precio_mayorista DECIMAL(10,2) NOT NULL DEFAULT 0,
    sku VARCHAR(50),
    activo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: producto_imagenes
-- =====================================================
CREATE TABLE producto_imagenes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    imagen_url VARCHAR(500) NOT NULL,
    alt_text VARCHAR(200),
    es_principal TINYINT(1) DEFAULT 0,
    orden INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: stock
-- =====================================================
CREATE TABLE stock (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    variante_id INT,
    cantidad INT NOT NULL DEFAULT 0,
    stock_minimo INT DEFAULT 3,
    disponible_entrega_inmediata TINYINT(1) DEFAULT 1,
    tiempo_fabricacion_dias INT DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE,
    FOREIGN KEY (variante_id) REFERENCES producto_variantes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- Tabla: consultas_whatsapp
-- =====================================================
CREATE TABLE consultas_whatsapp (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT,
    variante_id INT,
    tipo_precio ENUM('minorista','mayorista') DEFAULT 'minorista',
    mensaje TEXT,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ip VARCHAR(45),
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE SET NULL,
    FOREIGN KEY (variante_id) REFERENCES producto_variantes(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =====================================================
-- DATOS INICIALES
-- =====================================================

-- Admin por defecto (password: admin123)
INSERT INTO admin_users (nombre, email, password_hash) VALUES
('Administrador', 'admin@metalmim.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Categorías
INSERT INTO categorias (nombre, slug, descripcion, orden) VALUES
('Sillones', 'sillones', 'Sillones de mimbre artesanales para living y outdoor', 1),
('Sillas', 'sillas', 'Sillas de mimbre con acabados en madera natural', 2),
('Desayunadores', 'desayunadores', 'Juegos de desayuno con mesas y banquetas de mimbre', 3),
('Camastros', 'camastros', 'Camastros de mimbre para descanso', 4),
('Juegos de Living', 'juegos-de-living', 'Conjuntos de muebles para living completo', 5);

-- Productos del catálogo
INSERT INTO productos (categoria_id, nombre, slug, descripcion_corta, descripcion_larga, precio_minorista, precio_mayorista, dimensiones, material, colores_disponibles, destacado) VALUES
(1, 'Sillón Flor', 'sillon-flor', 'Sillón redondo de mimbre con cojín tupido', 'Elegante sillón redondo con estructura envolvente de mimbre natural. Incluye cojín acolchado disponible en tono dorado o verde bosque. Detalles decorativos trenzados que realzan su diseño artesanal.', 79000, 69000, '80 x 80 x 75 cm', 'Mimbre natural, tela', 'Dorado, Verde bosque', 1),
(1, 'Sillón Brasilero', 'sillon-brasilero', 'Sillón robusto de mimbre con asiento de madera', 'Sillón de diseño brasileño con estructura de mimbre resistente y asiento de madera maciza. Backrest con forma de corazón y detail trenzado. Ideal para espacios interiores y cubiertos.', 75000, 85000, '65 x 65 x 80 cm', 'Mimbre natural, madera', 'Natural', 1),
(1, 'Sillón Brasileño Mecedor', 'sillon-brasile-no-mecedor', 'Mecedor de mimbre con diseño brasileño', 'Mecedor de mimbre con el characteristicas del estilo brasileño. Estructura ergonómica para máximo confort. Trenzado artesanal en cada detalle.', 70000, 80000, '70 x 90 x 100 cm', 'Mimbre natural', 'Natural', 0),
(2, 'Silla Mimbre', 'silla-mimbre', 'Silla redonda con asiento de madera natural', 'Silla artesanal de mimbre con asiento redondo de madera maciza. Espaldar con diseño de corazón y detail trenzado. Patas cruzadas para mayor estabilidad.', 45000, 38000, '45 x 45 x 85 cm', 'Mimbre natural, madera', 'Natural', 1),
(3, 'Desayunador con Banquetas (4 piezas)', 'desayunador-4-banquetas', 'Desayunador con 4 banquetas de hierro tejidas', 'Juego de desayuno completo con mesa y 4 banquetas tejidas en hierro y mimbre. Estructura robusta y diseño funcional para el día a día.', 530000, 640000, '120 x 70 x 75 cm', 'Mimbre, hierro', 'Natural', 0),
(3, 'Desayunador con Banquetas (2 piezas)', 'desayunador-2-banquetas', 'Desayunador con 2 banquetas de hierro tejidas', 'Versión compacta del desayunador con 2 banquetas tejidas. Ideal para espacios reducidos o desayunadores.', 350000, 420000, '90 x 60 x 75 cm', 'Mimbre, hierro', 'Natural', 0),
(4, 'Camastro', 'camastro', 'Camastro de mimbre para descanso', 'Camastro artesanal de mimbre con estructura firme y acabado natural. Dimensiones generosas para máximo confort. Perfecto para terrazas, jardines o espacios interiores.', 150000, 180000, '190 x 80 x 70 cm', 'Mimbre natural', 'Natural', 0),
(5, 'Juego de Living Cuadrado', 'juego-living-cuadrado', 'Conjunto de muebles de living en mimbre', 'Juego completo de living con diseño cuadrado en mimbre natural. Incluye piezas coordinadas para crear un ambiente acogedor y armónico.', 210000, 250000, 'Variable', 'Mimbre natural', 'Natural', 1);

-- Variantes del desayunador
INSERT INTO producto_variantes (producto_id, nombre_variante, precio_minorista, precio_mayorista, sku) VALUES
(5, '4 Banquetas', 530000, 640000, 'DES-4B'),
(6, '2 Banquetas', 350000, 420000, 'DES-2B');

-- Imágenes de productos (rutas basadas en la estructura organizada)
INSERT INTO producto_imagenes (producto_id, imagen_url, alt_text, es_principal, orden) VALUES
-- Sillón Flor
(1, 'img/productos/sillon-flor/sillon-flor-01.jpeg', 'Sillón Flor vista 3/4', 1, 1),
(1, 'img/productos/sillon-flor/sillon-flor-02.jpeg', 'Sillón Flor vista frontal', 0, 2),
(1, 'img/productos/sillon-flor/sillon-flor-03.jpeg', 'Sillón Flor vista superior', 0, 3),
(1, 'img/productos/sillon-flor/sillon-flor-04.jpeg', 'Sillón Flor vista lateral', 0, 4),
(1, 'img/productos/sillon-flor/sillon-flor-05-verde.jpeg', 'Sillón Flor cojín verde', 0, 5),
(1, 'img/productos/sillon-flor/sillon-flor-06-verde.jpeg', 'Sillón Flor cojín verde frontal', 0, 6),
-- Silla Mimbre
(4, 'img/productos/silla-mimbre/silla-mimbre-01.jpeg', 'Silla Mimbre vista frontal', 1, 1),
(4, 'img/productos/silla-mimbre/silla-mimbre-02.jpeg', 'Silla Mimbre vista frontal superior', 0, 2),
(4, 'img/productos/silla-mimbre/silla-mimbre-03.jpeg', 'Silla Mimbre vista 3/4', 0, 3),
(4, 'img/productos/silla-mimbre/silla-mimbre-04.jpeg', 'Silla Mimbre vista 3/4 alternativa', 0, 4),
(4, 'img/productos/silla-mimbre/silla-mimbre-05.jpeg', 'Silla Mimbre vista superior', 0, 5),
(4, 'img/productos/silla-mimbre/silla-mimbre-06.jpeg', 'Silla Mimbre vista frontal completa', 0, 6),
(4, 'img/productos/silla-mimbre/silla-mimbre-07.jpeg', 'Silla Mimbre vista lateral', 0, 7),
-- Sillón Barra (asociado a categoría Sillones)
(2, 'img/productos/sillon-barra/sillon-barra-01.jpeg', 'Sillón Barra vista 3/4', 1, 1),
(2, 'img/productos/sillon-barra/sillon-barra-02.jpeg', 'Sillón Barra vista superior', 0, 2),
(2, 'img/productos/sillon-barra/sillon-barra-03.jpeg', 'Sillón Barra vista frontal', 0, 3),
(2, 'img/productos/sillon-barra/sillon-barra-04.jpeg', 'Sillón Barra vista lateral', 0, 4),
(2, 'img/productos/sillon-barra/sillon-barra-05.jpeg', 'Sillón Barra vista alternativa', 0, 5);

-- Stock inicial
INSERT INTO stock (producto_id, variante_id, cantidad, stock_minimo, disponible_entrega_inmediata, tiempo_fabricacion_dias) VALUES
(1, NULL, 5, 2, 1, 0),
(2, NULL, 3, 2, 1, 0),
(3, NULL, 2, 1, 0, 15),
(4, NULL, 10, 3, 1, 0),
(5, 1, 1, 1, 0, 20),
(6, 2, 2, 1, 1, 0),
(7, NULL, 1, 1, 0, 25),
(8, NULL, 4, 2, 1, 0);
