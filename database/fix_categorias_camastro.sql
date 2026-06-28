USE metalmim;

-- Imagenes del camastro (producto id=7)
INSERT INTO producto_imagenes (producto_id, imagen_url, alt_text, es_principal, orden) VALUES
(7, 'img/productos/camastro/camastro-01.jpeg', 'Camastro vista lateral', 1, 1),
(7, 'img/productos/camastro/camastro-02.jpeg', 'Camastro vista angular', 0, 2),
(7, 'img/productos/camastro/camastro-03.jpeg', 'Camastro vista frontal', 0, 3),
(7, 'img/productos/camastro/camastro-04.jpeg', 'Camastro con medidas', 0, 4),
(7, 'img/productos/camastro/camastro-05.jpeg', 'Camastro respaldo decorativo', 0, 5);

-- Asignar imagenes a categorias
UPDATE categorias SET imagen = 'img/productos/sillon-flor/sillon-flor-01.jpeg' WHERE id = 1;
UPDATE categorias SET imagen = 'img/productos/silla-mimbre/silla-mimbre-01.jpeg' WHERE id = 2;
UPDATE categorias SET imagen = 'img/productos/juego-barra/juego-barra-01.jpeg' WHERE id = 3;
UPDATE categorias SET imagen = 'img/productos/camastro/camastro-01.jpeg' WHERE id = 4;
UPDATE categorias SET imagen = 'img/productos/sillon-bucket/sillon-bucket-01.jpeg' WHERE id = 5;
UPDATE categorias SET imagen = 'img/productos/mesita-tejida/mesita-tejida-01.jpeg' WHERE id = 6;
UPDATE categorias SET imagen = 'img/productos/canasta-decorativa/canasta-01.jpeg' WHERE id = 7;
UPDATE categorias SET imagen = 'img/productos/juego-barra/juego-barra-01.jpeg' WHERE id = 8;
