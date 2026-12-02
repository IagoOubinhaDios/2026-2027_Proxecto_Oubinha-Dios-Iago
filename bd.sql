USE pawtnersfurever;

-- =========================================================
-- TIPOS USUARIO
-- =========================================================

CREATE TABLE TIPOS_USUARIO (
    id_tipo INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL
);

INSERT INTO TIPOS_USUARIO (id_tipo, nombre)
VALUES
    (1, 'Administrador'),
    (2, 'Usuario'),
    (3, 'Refugio');

-- =========================================================
-- REFUGIOS
-- =========================================================

CREATE TABLE REFUGIOS (
    id_refugio INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    email VARCHAR(150) NOT NULL,
    telefono VARCHAR(20),
    direccion VARCHAR(255) NOT NULL,
    ciudad VARCHAR(100) NOT NULL,
    provincia VARCHAR(100) NOT NULL,
    comunidad VARCHAR(100) NOT NULL,
    fotografia VARCHAR(255),
    fecha_alta DATETIME NOT NULL
);

-- =========================================================
-- USUARIOS
-- =========================================================
-- IMPORTANTE:
-- TODOS los refugios DEBEN tener cuenta.
-- Si el usuario es un refugio (id_tipo = 3),
-- id_refugio NO puede ser NULL.
--
-- Si es usuario normal o admin,
-- id_refugio será NULL.
-- =========================================================

CREATE TABLE USUARIOS (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,

    nombre_usuario VARCHAR(50) NOT NULL UNIQUE,

    nombre VARCHAR(100),

    apellidos VARCHAR(150),

    email VARCHAR(150) NOT NULL UNIQUE,

    contrasena VARCHAR(255) NOT NULL,

    telefono VARCHAR(20),

    localizacion VARCHAR(150),

    id_tipo INT NOT NULL,

    estado VARCHAR(50) NOT NULL,

    fotografia VARCHAR(255),

    fecha_registro DATETIME NOT NULL,

    premium BOOLEAN NOT NULL DEFAULT FALSE,

    id_refugio INT NULL UNIQUE,

    FOREIGN KEY (id_tipo)
    	REFERENCES TIPOS_USUARIO(id_tipo)
    	ON DELETE CASCADE,

    FOREIGN KEY (id_refugio)
        REFERENCES REFUGIOS(id_refugio)
        ON DELETE SET NULL
);

-- =========================================================
-- ESTADOS ANIMAL
-- =========================================================

CREATE TABLE ESTADOS_ANIMAL (
    id_estado INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL
);

INSERT INTO ESTADOS_ANIMAL (id_estado, nombre)
VALUES
    (1, 'Disponible'),
    (2, 'No disponible'),
    (3, 'Adoptado');

-- =========================================================
-- ANIMALES
-- =========================================================

CREATE TABLE ANIMALES (
    id_animal INT AUTO_INCREMENT PRIMARY KEY,

    nombre VARCHAR(100) NOT NULL,

    especie VARCHAR(50) NOT NULL,

    raza VARCHAR(100) NOT NULL,

    sexo VARCHAR(20) NOT NULL,

    edad INT NOT NULL,

    tamano DECIMAL(5,2) NOT NULL,

    peso DECIMAL(5,2) NOT NULL,

    descripcion TEXT,

    id_estado INT NOT NULL,

    fecha_publicacion DATETIME NOT NULL,

    fotografia VARCHAR(255),

    id_refugio INT NOT NULL,

    FOREIGN KEY (id_estado)
    	REFERENCES ESTADOS_ANIMAL(id_estado)
    	ON DELETE CASCADE,

    FOREIGN KEY (id_refugio)
    	REFERENCES REFUGIOS(id_refugio)
    	ON DELETE CASCADE
);

-- =========================================================
-- FAVORITOS
-- =========================================================

CREATE TABLE FAVORITOS (
    id_favorito INT AUTO_INCREMENT PRIMARY KEY,

    id_usuario INT NOT NULL,

    id_animal INT NOT NULL,

    fecha DATETIME NOT NULL,

    FOREIGN KEY (id_usuario)
        REFERENCES USUARIOS(id_usuario)
        ON DELETE CASCADE,

    FOREIGN KEY (id_animal)
        REFERENCES ANIMALES(id_animal)
        ON DELETE CASCADE
);

-- =========================================================
-- MENSAJES
-- =========================================================
-- Ahora TODO funciona entre usuarios:
-- usuarios normales <-> refugios <-> admins
-- porque TODOS son USUARIOS.
-- =========================================================

CREATE TABLE MENSAJES (
    id_mensaje INT AUTO_INCREMENT PRIMARY KEY,

    contenido TEXT NOT NULL,

    fecha_envio DATETIME NOT NULL,

    id_usuario_manda INT NOT NULL,

    id_usuario_recibe INT NOT NULL,

    FOREIGN KEY (id_usuario_manda)
        REFERENCES USUARIOS(id_usuario)
        ON DELETE CASCADE,

    FOREIGN KEY (id_usuario_recibe)
        REFERENCES USUARIOS(id_usuario)
        ON DELETE CASCADE
);

-- =========================================================
-- COMENTARIOS
-- =========================================================

CREATE TABLE COMENTARIOS (
    id_comentario INT AUTO_INCREMENT PRIMARY KEY,

    contenido TEXT NOT NULL,

    puntuacion INT NOT NULL,

    fecha DATETIME NOT NULL,

    id_usuario INT NOT NULL,

    id_animal INT NOT NULL,

    FOREIGN KEY (id_usuario)
        REFERENCES USUARIOS(id_usuario)
        ON DELETE CASCADE,

    FOREIGN KEY (id_animal)
        REFERENCES ANIMALES(id_animal)
        ON DELETE CASCADE
);

-- =========================================================
-- ENFERMEDADES
-- =========================================================

CREATE TABLE ENFERMEDADES (
    id_enfermedad INT AUTO_INCREMENT PRIMARY KEY,

    nombre VARCHAR(100) NOT NULL,

    descripcion TEXT,

    tratamiento TEXT,

    contagiosa BOOLEAN
);

-- =========================================================
-- ANIMAL_ENFERMEDAD
-- =========================================================

CREATE TABLE ANIMAL_ENFERMEDAD (
    id_animal INT NOT NULL,

    id_enfermedad INT NOT NULL,

    fecha_diagnostico DATE,

    estado VARCHAR(50) NOT NULL,

    observaciones TEXT,

    PRIMARY KEY (id_animal, id_enfermedad),

    FOREIGN KEY (id_animal)
        REFERENCES ANIMALES(id_animal)
        ON DELETE CASCADE,

    FOREIGN KEY (id_enfermedad)
        REFERENCES ENFERMEDADES(id_enfermedad)
        ON DELETE CASCADE
);

-- =========================================================
-- ESTADOS ADOPCION
-- =========================================================

CREATE TABLE ESTADOS_ADOPCION (
    id_estado INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL
);

INSERT INTO ESTADOS_ADOPCION (id_estado, nombre)
VALUES
    (1, 'Pendiente'),
    (2, 'Aceptada'),
    (3, 'Rechazada'),
    (4, 'Cancelada');

-- =========================================================
-- ADOPCIONES
-- =========================================================

CREATE TABLE ADOPCIONES (
    id_adopcion INT AUTO_INCREMENT PRIMARY KEY,

    id_estado INT NOT NULL,

    mensaje TEXT,

    nombre VARCHAR(100) NOT NULL,

    apellidos VARCHAR(150) NOT NULL,

    email VARCHAR(150) NOT NULL,

    telefono VARCHAR(20) NOT NULL,

    direccion VARCHAR(255) NOT NULL,

    codigo_postal VARCHAR(10) NOT NULL,

    fecha DATETIME NOT NULL,

    id_usuario INT NOT NULL,

    id_animal INT NOT NULL,

    FOREIGN KEY (id_usuario)
        REFERENCES USUARIOS(id_usuario)
        ON DELETE CASCADE,

    FOREIGN KEY (id_animal)
        REFERENCES ANIMALES(id_animal)
        ON DELETE CASCADE,

    FOREIGN KEY (id_estado)
    	REFERENCES ESTADOS_ADOPCION(id_estado)
    	ON DELETE CASCADE
);

-- REFUGIOS

INSERT INTO REFUGIOS
(nombre, descripcion, email, telefono, direccion, ciudad, provincia, comunidad, fotografia, fecha_alta)
VALUES
('Patitas Felices', 'Refugio especializado en perros abandonados.', 'contacto@patitasfelices.org', '600111111', 'Calle Sol 12', 'Madrid', 'Madrid', 'Comunidad de Madrid', 'patitas.jpg', NOW()),
('Hogar Animal', 'Centro de acogida temporal para mascotas.', 'info@hogaranimal.org', '600222222', 'Avenida Galicia 4', 'Vigo', 'Pontevedra', 'Galicia', 'hogar.jpg', NOW()),
('Nueva Vida', 'Refugio dedicado a rescates urgentes.', 'contacto@nuevavida.org', '600333333', 'Calle Luna 20', 'Sevilla', 'Sevilla', 'Andalucía', 'vida.jpg', NOW()),
('Refugio Esperanza', 'Asociación protectora de animales.', 'info@esperanza.org', '600444444', 'Calle Mayor 8', 'Valencia', 'Valencia', 'Comunidad Valenciana', 'esperanza.jpg', NOW()),
('Animal Rescue', 'Rescate y adopción responsable.', 'contacto@animalrescue.org', '600555555', 'Plaza Norte 15', 'Bilbao', 'Vizcaya', 'País Vasco', 'rescue.jpg', NOW()),
('Bigotes y Huellas', 'Ayuda a gatos y perros abandonados.', 'info@bigotes.org', '600666666', 'Calle Verde 2', 'A Coruña', 'A Coruña', 'Galicia', 'bigotes.jpg', NOW()),
('Casa Animal', 'Protección y acogida animal.', 'contacto@casaanimal.org', '600777777', 'Calle Azul 30', 'Zaragoza', 'Zaragoza', 'Aragón', 'casa.jpg', NOW()),
('Amigos Peludos', 'Refugio de animales domésticos.', 'info@amigospeludos.org', '600888888', 'Avenida Sur 11', 'Málaga', 'Málaga', 'Andalucía', 'peludos.jpg', NOW()),
('Refugio San Francisco', 'Asociación protectora local.', 'contacto@sanfrancisco.org', '600999999', 'Calle Real 18', 'Oviedo', 'Asturias', 'Asturias', 'sanfrancisco.jpg', NOW()),
('Huellas de Amor', 'Refugio con atención veterinaria.', 'info@huellas.org', '600101010', 'Calle Central 7', 'Barcelona', 'Barcelona', 'Cataluña', 'huellas.jpg', NOW());

-- =========================================================
-- USUARIOS DE PRUEBA
-- =========================================================

INSERT INTO USUARIOS
(nombre_usuario, nombre, apellidos, email, contrasena,
 telefono, localizacion, id_tipo, estado, fotografia,
 fecha_registro, premium, id_refugio)
VALUES
(
    'admin',
    'Administrador',
    'Sistema',
    'admin@gmail.com',
    '$2y$10$XAsXpriJUbTcKpzHj6yt6OgB9g2VihmVFqxPq5yNmTtFZ8U.2WvOe',
    '600000001',
    'Localización de prueba',
    1,
    'Activo',
    NULL,
    NOW(),
    FALSE,
    NULL
),
(
    'ioubina',
    'Usuario',
    'Prueba',
    'usuario@gmail.com',
    '$2y$10$XAsXpriJUbTcKpzHj6yt6OgB9g2VihmVFqxPq5yNmTtFZ8U.2WvOe',
    '600000002',
    'Localización de prueba',
    2,
    'Activo',
    NULL,
    NOW(),
    FALSE,
    NULL
),
(
    'pfelices',
    '',
    '',
    'refugio@gmail.com',
    '$2y$10$XAsXpriJUbTcKpzHj6yt6OgB9g2VihmVFqxPq5yNmTtFZ8U.2WvOe',
    '600000003',
    'Localización de prueba',
    3,
    'Activo',
    NULL,
    NOW(),
    FALSE,
    1
);

-- ANIMALES (5 por refugio)
INSERT INTO ANIMALES
(nombre, especie, raza, sexo, edad, tamano, peso, descripcion, id_estado, fecha_publicacion, fotografia, id_refugio)
VALUES

('Max', 'Perro', 'Labrador', 'Macho', 3, 60, 25, 'Muy cariñoso y juguetón.', 1, NOW(), 'max.jpg', 1),
('Luna', 'Perro', 'Pastor Alemán', 'Hembra', 2, 58, 22, 'Muy obediente.', 1, NOW(), 'luna.jpg', 1),
('Rocky', 'Perro', 'Mestizo', 'Macho', 5, 50, 20, 'Le encanta correr.', 1, NOW(), 'rocky.jpg', 1),
('Nina', 'Gato', 'Europeo', 'Hembra', 1, 25, 4, 'Muy tranquila.', 1, NOW(), 'nina.jpg', 1),
('Thor', 'Perro', 'Boxer', 'Macho', 4, 62, 28, 'Protector y sociable.', 1, NOW(), 'thor.jpg', 1),

('Milo', 'Gato', 'Siamés', 'Macho', 2, 30, 5, 'Muy curioso y activo.', 1, NOW(), 'milo.jpg', 2),
('Kira', 'Perro', 'Golden Retriever', 'Hembra', 3, 61, 26, 'Muy amigable.', 1, NOW(), 'kira.jpg', 2),
('Simba', 'Gato', 'Persa', 'Macho', 4, 28, 6, 'Le encanta dormir.', 1, NOW(), 'simba.jpg', 2),
('Nala', 'Perro', 'Border Collie', 'Hembra', 2, 55, 19, 'Muy inteligente.', 1, NOW(), 'nala.jpg', 2),
('Toby', 'Perro', 'Beagle', 'Macho', 5, 40, 15, 'Cariñoso y tranquilo.', 1, NOW(), 'toby.jpg', 2),

('Coco', 'Perro', 'Caniche', 'Macho', 1, 35, 8, 'Muy juguetón.', 1, NOW(), 'coco.jpg', 3),
('Mia', 'Gato', 'Europeo', 'Hembra', 3, 24, 4, 'Muy cariñosa.', 1, NOW(), 'mia.jpg', 3),
('Bruno', 'Perro', 'Rottweiler', 'Macho', 6, 70, 35, 'Muy protector.', 1, NOW(), 'bruno.jpg', 3),
('Lola', 'Perro', 'Bulldog Francés', 'Hembra', 2, 33, 11, 'Muy divertida.', 1, NOW(), 'lola.jpg', 3),
('Leo', 'Gato', 'Maine Coon', 'Macho', 4, 40, 7, 'Muy sociable.', 1, NOW(), 'leo.jpg', 3),

('Daisy', 'Perro', 'Chihuahua', 'Hembra', 2, 20, 3, 'Pequeña y cariñosa.', 1, NOW(), 'daisy.jpg', 4),
('Rex', 'Perro', 'Doberman', 'Macho', 5, 68, 32, 'Muy fiel.', 1, NOW(), 'rex.jpg', 4),
('Bella', 'Gato', 'Persa', 'Hembra', 1, 26, 4, 'Muy tranquila.', 1, NOW(), 'bella.jpg', 4),
('Jack', 'Perro', 'Jack Russell', 'Macho', 3, 38, 9, 'Muy energético.', 1, NOW(), 'jack.jpg', 4),
('Molly', 'Perro', 'Setter', 'Hembra', 4, 59, 21, 'Le encanta jugar.', 1, NOW(), 'molly.jpg', 4),

('Zeus', 'Perro', 'Husky', 'Macho', 3, 64, 29, 'Muy activo.', 1, NOW(), 'zeus.jpg', 5),
('Lily', 'Gato', 'Europeo', 'Hembra', 2, 25, 4, 'Muy dulce.', 1, NOW(), 'lily.jpg', 5),
('Otto', 'Perro', 'Gran Danés', 'Macho', 5, 80, 45, 'Gigante amable.', 1, NOW(), 'otto.jpg', 5),
('Ruby', 'Perro', 'Cocker', 'Hembra', 4, 42, 13, 'Muy alegre.', 1, NOW(), 'ruby.jpg', 5),
('Tom', 'Gato', 'Azul Ruso', 'Macho', 3, 27, 5, 'Muy elegante.', 1, NOW(), 'tom.jpg', 5),

('Bobby', 'Perro', 'Mestizo', 'Macho', 6, 50, 18, 'Muy noble.', 1, NOW(), 'bobby.jpg', 6),
('Kiwi', 'Gato', 'Bengalí', 'Hembra', 2, 29, 5, 'Muy activa.', 1, NOW(), 'kiwi.jpg', 6),
('Duke', 'Perro', 'Pastor Belga', 'Macho', 4, 63, 27, 'Muy obediente.', 1, NOW(), 'duke.jpg', 6),
('Sasha', 'Perro', 'Akita', 'Hembra', 5, 60, 30, 'Muy tranquila.', 1, NOW(), 'sasha.jpg', 6),
('Oliver', 'Gato', 'Europeo', 'Macho', 1, 23, 3, 'Muy juguetón.', 1, NOW(), 'oliver.jpg', 6),

('Tina', 'Perro', 'Pinscher', 'Hembra', 2, 28, 5, 'Muy protectora.', 1, NOW(), 'tina.jpg', 7),
('Apollo', 'Perro', 'Labrador', 'Macho', 3, 61, 26, 'Le encanta nadar.', 1, NOW(), 'apollo.jpg', 7),
('Cleo', 'Gato', 'Sphynx', 'Hembra', 4, 24, 4, 'Muy cariñosa.', 1, NOW(), 'cleo.jpg', 7),
('Ringo', 'Perro', 'Bóxer', 'Macho', 5, 58, 25, 'Muy sociable.', 1, NOW(), 'ringo.jpg', 7),
('Perla', 'Perro', 'Mestiza', 'Hembra', 3, 45, 16, 'Muy tranquila.', 1, NOW(), 'perla.jpg', 7),

('Bolt', 'Perro', 'Galgo', 'Macho', 4, 67, 24, 'Muy rápido.', 1, NOW(), 'bolt.jpg', 8),
('Canela', 'Gato', 'Europeo', 'Hembra', 2, 26, 4, 'Muy mimosa.', 1, NOW(), 'canela.jpg', 8),
('Tango', 'Perro', 'Shar Pei', 'Macho', 3, 48, 19, 'Muy tranquilo.', 1, NOW(), 'tango.jpg', 8),
('Noa', 'Perro', 'Caniche', 'Hembra', 1, 30, 7, 'Muy juguetona.', 1, NOW(), 'noa.jpg', 8),
('Misu', 'Gato', 'Siamés', 'Macho', 5, 29, 5, 'Muy curioso.', 1, NOW(), 'misu.jpg', 8),

('Kenzo', 'Perro', 'Samoyedo', 'Macho', 2, 60, 24, 'Muy amigable.', 1, NOW(), 'kenzo.jpg', 9),
('Lia', 'Gato', 'Europeo', 'Hembra', 3, 25, 4, 'Muy tranquila.', 1, NOW(), 'lia.jpg', 9),
('Ares', 'Perro', 'Pitbull', 'Macho', 4, 55, 27, 'Muy protector.', 1, NOW(), 'ares.jpg', 9),
('Nube', 'Perro', 'Bichón Maltés', 'Hembra', 1, 22, 4, 'Muy cariñosa.', 1, NOW(), 'nube.jpg', 9),
('Félix', 'Gato', 'Persa', 'Macho', 6, 30, 6, 'Muy dormilón.', 1, NOW(), 'felix.jpg', 9),

('Neo', 'Perro', 'Weimaraner', 'Macho', 3, 62, 28, 'Muy atlético.', 1, NOW(), 'neo.jpg', 10),
('Luna', 'Gato', 'Bengalí', 'Hembra', 2, 27, 5, 'Muy activa.', 1, NOW(), 'luna2.jpg', 10),
('Thor', 'Perro', 'Mastín', 'Macho', 5, 78, 42, 'Muy tranquilo.', 1, NOW(), 'thor2.jpg', 10),
('Mara', 'Perro', 'Podenco', 'Hembra', 4, 52, 18, 'Muy ágil.', 1, NOW(), 'mara.jpg', 10),
('Romeo', 'Gato', 'Maine Coon', 'Macho', 3, 35, 7, 'Muy sociable.', 1, NOW(), 'romeo.jpg', 10);

-- ENFERMEDADES
INSERT INTO ENFERMEDADES (nombre, descripcion, tratamiento, contagiosa)
VALUES
(
    'Moquillo',
    'Enfermedad vírica grave que afecta principalmente a perros.',
    'Tratamiento de soporte y control de síntomas.',
    TRUE
),
(
    'Parvovirosis',
    'Infección viral que provoca vómitos y diarreas severas.',
    'Fluidoterapia y cuidados intensivos.',
    TRUE
),
(
    'Leishmaniosis',
    'Enfermedad parasitaria transmitida por flebótomos.',
    'Tratamiento farmacológico de larga duración.',
    FALSE
),
(
    'Sarna',
    'Enfermedad cutánea causada por ácaros.',
    'Antiparasitarios y cuidados dermatológicos.',
    TRUE
),
(
    'Otitis',
    'Inflamación o infección del oído.',
    'Limpieza y medicación específica.',
    FALSE
),
(
    'Artritis',
    'Inflamación de las articulaciones.',
    'Antiinflamatorios y control del peso.',
    FALSE
),
(
    'Displasia de cadera',
    'Alteración en la articulación de la cadera.',
    'Fisioterapia, medicación o cirugía.',
    FALSE
),
(
    'Conjuntivitis',
    'Inflamación de la conjuntiva ocular.',
    'Colirios y tratamiento según la causa.',
    TRUE
),
(
    'Gingivitis',
    'Inflamación de las encías.',
    'Higiene dental y tratamiento veterinario.',
    FALSE
),
(
    'Insuficiencia renal',
    'Pérdida progresiva de la función renal.',
    'Dieta específica y medicación.',
    FALSE
),
(
    'Diabetes',
    'Trastorno metabólico relacionado con la glucosa.',
    'Administración de insulina y dieta.',
    FALSE
),
(
    'Obesidad',
    'Exceso de peso corporal.',
    'Control alimentario y ejercicio.',
    FALSE
),
(
    'Anemia',
    'Disminución de glóbulos rojos en sangre.',
    'Tratamiento según la causa subyacente.',
    FALSE
),
(
    'Hepatitis',
    'Inflamación del hígado.',
    'Medicación y dieta específica.',
    TRUE
),
(
    'Rabia',
    'Enfermedad vírica mortal que afecta al sistema nervioso.',
    'No tiene tratamiento efectivo.',
    TRUE
),
(
    'Tos de las perreras',
    'Enfermedad respiratoria infecciosa.',
    'Reposo y medicación sintomática.',
    TRUE
),
(
    'Dermatitis alérgica',
    'Reacción inflamatoria de la piel por alergias.',
    'Antihistamínicos y control de alérgenos.',
    FALSE
),
(
    'Cataratas',
    'Opacidad del cristalino que afecta a la visión.',
    'Cirugía en casos avanzados.',
    FALSE
),
(
    'Epilepsia',
    'Trastorno neurológico que provoca convulsiones.',
    'Tratamiento anticonvulsivo.',
    FALSE
),
(
    'Hipotiroidismo',
    'Producción insuficiente de hormonas tiroideas.',
    'Suplementación hormonal.',
    FALSE
);
