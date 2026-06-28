USE metalmim;

INSERT INTO categorias (nombre, slug, descripcion, orden) VALUES
('Mesas y Mesitas', 'mesas-y-mesitas', 'Mesas, mesitas de noche y mesas de centro de mimbre', 6),
('Accesorios', 'accesorios', 'Canastas, lamparas y accesorios de mimbre', 7),
('Taburetes y Banquetas', 'taburetes-y-banquetas', 'Taburetes, banquetas y asientos altos', 8);

INSERT INTO productos (categoria_id, nombre, slug, descripcion_corta, descripcion_larga, precio_minorista, precio_mayorista, dimensiones, material, colores_disponibles, destacado) VALUES
(6, 'Mesita de Noche Tejida', 'mesita-noche-tejida', 'Mesita de noche con superficie tejida en mimbre', 'Mesita de noche artesanal con superficie tejida a mano en mimbre natural. Dos niveles.', 45000, 38000, '50 x 40 x 55 cm', 'Bambu, mimbre tejido', 'Natural', 0),
(6, 'Mesita de Noche Madera', 'mesita-noche-madera', 'Mesita de noche con superficie de madera maciza', 'Mesita de noche con superficie de madera de pino maciza y estructura de bambu.', 50000, 42000, '50 x 40 x 55 cm', 'Bambu, madera de pino', 'Natural', 0),
(1, 'Sillon Bucket', 'sillon-bucket', 'Sillon tipo bucket con respaldo tejido en mimbre', 'Sillon de diseno ergonomico tipo bucket con asiento y respaldo tejidos en tiras de mimbre.', 65000, 55000, '60 x 65 x 75 cm', 'Bambu, mimbre', 'Natural', 1),
(6, 'Mesa Redonda', 'mesa-redonda', 'Mesa redonda con patas de mimbre y superficie de madera', 'Mesa redonda de comedor o desayunador con superficie de madera maciza de pino.', 85000, 72000, '80 x 80 x 75 cm', 'Madera de pino, mimbre', 'Natural', 0),
(8, 'Juego de Barra (Mesa + 4 Taburetes)', 'juego-barra-4', 'Juego de barra alta con mesa y 4 taburetes de mimbre', 'Juego completo de barra alta con mesa rectangular y 4 taburetes con asiento y respaldo tejidos.', 380000, 320000, '120 x 60 x 105 cm', 'Madera, metal negro, mimbre', 'Natural', 1),
(2, 'Sillas de Comedor (par)', 'sillas-comedor-par', 'Par de sillas de comedor con respaldo decorativo', 'Par de sillas de comedor de mimbre con respaldo alto curvado y diseno decorativo.', 70000, 58000, '45 x 50 x 85 cm', 'Mimbre natural', 'Natural', 0),
(7, 'Otapon de Mimbre', 'otapon-mimbre', 'Puf redondo tejido en mimbre natural', 'Otapon o puf redondo tejido completamente en mimbre natural con patron de trenzado apretado.', 35000, 28000, '40 x 40 x 35 cm', 'Mimbre natural, madera', 'Natural', 0),
(7, 'Canasta Decorativa', 'canasta-decorativa', 'Canasta de mimbre con trenzado abierto decorativo', 'Canasta decorativa de mimbre con trenzado de diamantes abierto. Ideal como macetero.', 20000, 16000, '30 x 30 x 40 cm', 'Mimbre natural', 'Natural', 0),
(7, 'Lampara de Mimbre', 'lampara-mimbre', 'Lampara o pantalla de mimbre tipo campana', 'Lampara de techo o colgante con pantalla de mimbre tejido en patron apretado.', 25000, 20000, '35 x 35 x 40 cm', 'Mimbre natural tenido', 'Cafe oscuro', 0);
