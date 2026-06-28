USE metalmim;

-- Imagenes de productos nuevos
INSERT INTO producto_imagenes (producto_id, imagen_url, alt_text, es_principal, orden) VALUES
-- Mesita Tejida (id 9)
(9, 'img/productos/mesita-tejida/mesita-tejida-01.jpeg', 'Mesita de noche tejida vista frontal', 1, 1),
(9, 'img/productos/mesita-tejida/mesita-tejida-02.jpeg', 'Mesita de noche tejida vista angular', 0, 2),
(9, 'img/productos/mesita-tejida/mesita-tejida-03.jpeg', 'Mesita de noche tejida vista frontal baja', 0, 3),
(9, 'img/productos/mesita-tejida/mesita-tejida-04.jpeg', 'Mesita de noche tejida vista superior', 0, 4),
(9, 'img/productos/mesita-tejida/mesita-tejida-05.jpeg', 'Mesita de noche tejida vista superior angular', 0, 5),
-- Mesita Madera (id 10)
(10, 'img/productos/mesita-madera/mesita-madera-01.jpeg', 'Mesita de noche madera vista frontal', 1, 1),
(10, 'img/productos/mesita-madera/mesita-madera-02.jpeg', 'Mesita de noche madera vista angular', 0, 2),
(10, 'img/productos/mesita-madera/mesita-madera-03.jpeg', 'Mesita de noche madera vista completa', 0, 3),
-- Sillon Bucket (id 11)
(11, 'img/productos/sillon-bucket/sillon-bucket-01.jpeg', 'Sillon bucket vista frontal', 1, 1),
(11, 'img/productos/sillon-bucket/sillon-bucket-02.jpeg', 'Sillon bucket vista angular', 0, 2),
(11, 'img/productos/sillon-bucket/sillon-bucket-03.jpeg', 'Sillon bucket vista superior', 0, 3),
-- Mesa Redonda (id 12)
(12, 'img/productos/mesa-redonda/mesa-redonda-01.jpeg', 'Mesa redonda vista completa', 1, 1),
-- Juego de Barra (id 13)
(13, 'img/productos/juego-barra/juego-barra-01.jpeg', 'Juego de barra vista completa', 1, 1),
(13, 'img/productos/juego-barra/juego-barra-02.jpeg', 'Juego de barra vista superior', 0, 2),
(13, 'img/productos/juego-barra/juego-barra-03.jpeg', 'Juego de barra vista lateral', 0, 3),
-- Sillas Comedor (id 14)
(14, 'img/productos/sillas-comedor/sillas-comedor-01.jpeg', 'Sillas de comedor par', 1, 1),
(14, 'img/productos/sillas-comedor/sillas-comedor-02.jpeg', 'Silla de comedor individual', 0, 2),
-- Otapon (id 15)
(15, 'img/productos/otapon/otapon-01.jpeg', 'Otapon de mimbre vista lateral', 1, 1),
(15, 'img/productos/otapon/otapon-02.jpeg', 'Otapon de mimbre vista superior', 0, 2),
-- Canasta Decorativa (id 16)
(16, 'img/productos/canasta-decorativa/canasta-01.jpeg', 'Canasta decorativa vista frontal', 1, 1),
(16, 'img/productos/canasta-decorativa/canasta-02.jpeg', 'Canasta decorativa vista superior', 0, 2),
-- Lampara Mimbre (id 17)
(17, 'img/productos/lampara-mimbre/lampara-01.jpeg', 'Lampara de mimbre vista frontal', 1, 1),
-- Sillon Mecedor (id 3) - agregar imagenes nuevas
(3, 'img/productos/sillon-mecedor/sillon-mecedor-01.jpeg', 'Sillon mecedor vista frontal', 0, 1),
(3, 'img/productos/sillon-mecedor/sillon-mecedor-02.jpeg', 'Sillon mecedor vista superior', 0, 2),
(3, 'img/productos/sillon-mecedor/sillon-mecedor-03.jpeg', 'Sillon mecedor vista lateral', 0, 3),
(3, 'img/productos/sillon-mecedor/sillon-mecedor-04.jpeg', 'Sillon mecedor vista 3/4', 0, 4),
(3, 'img/productos/sillon-mecedor/sillon-mecedor-05.jpeg', 'Sillon mecedor detalle respaldo', 0, 5),
-- Sillon Brasilero (id 2) - agregar imagenes de proceso
(2, 'img/productos/sillon-brasilero/sillon-brasilero-06-proceso.jpeg', 'Sillon brasilero en proceso', 0, 6),
(2, 'img/productos/sillon-brasilero/sillon-brasilero-07-proceso.jpeg', 'Estructura redonda en proceso', 0, 7),
(2, 'img/productos/sillon-brasilero/sillon-brasilero-08-proceso.jpeg', 'Camastro en proceso', 0, 8),
(2, 'img/productos/sillon-brasilero/sillon-brasilero-09-proceso.jpeg', 'Estructura redonda proceso lateral', 0, 9);

-- Stock de productos nuevos
INSERT INTO stock (producto_id, variante_id, cantidad, stock_minimo, disponible_entrega_inmediata, tiempo_fabricacion_dias) VALUES
(9, NULL, 4, 2, 1, 0),
(10, NULL, 3, 2, 1, 0),
(11, NULL, 2, 1, 1, 0),
(12, NULL, 2, 1, 1, 0),
(13, NULL, 1, 1, 0, 20),
(14, NULL, 4, 2, 1, 0),
(15, NULL, 6, 3, 1, 0),
(16, NULL, 8, 3, 1, 0),
(17, NULL, 5, 2, 1, 0);
