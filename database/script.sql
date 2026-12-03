CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(255) NOT NULL DEFAULT 'voluntario',
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE convocatorias (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    actividad VARCHAR(255) NOT NULL,
    ong VARCHAR(255) NOT NULL,
    descripcion TEXT NULL,
    fecha DATE NOT NULL,
    ubicacion VARCHAR(255) NOT NULL,
    cupos INT UNSIGNED NOT NULL DEFAULT 20,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE postulaciones (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    convocatoria_id BIGINT UNSIGNED NOT NULL,
    estado VARCHAR(255) NOT NULL DEFAULT 'pendiente',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE (user_id, convocatoria_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (convocatoria_id) REFERENCES convocatorias(id) ON DELETE CASCADE
);

CREATE TABLE perfil_voluntarios (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL UNIQUE,
    habilidades VARCHAR(255) NOT NULL,
    intereses VARCHAR(255) NOT NULL,
    experiencia TEXT NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE perfil_ongs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL UNIQUE,
    nombre VARCHAR(255) NOT NULL,
    descripcion TEXT NOT NULL,
    contacto VARCHAR(255) NOT NULL,
    sitio_web VARCHAR(255) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE asistencias (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    postulacion_id BIGINT UNSIGNED NOT NULL UNIQUE,
    presente BOOLEAN NOT NULL DEFAULT FALSE,
    horas INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (postulacion_id) REFERENCES postulaciones(id) ON DELETE CASCADE
);

CREATE TABLE constancias (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    postulacion_id BIGINT UNSIGNED NOT NULL UNIQUE,
    codigo VARCHAR(255) NOT NULL UNIQUE,
    horas INT UNSIGNED NOT NULL,
    emitida_en DATE NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (postulacion_id) REFERENCES postulaciones(id) ON DELETE CASCADE
);

INSERT INTO users (name, email, email_verified_at, password, rol, created_at, updated_at) VALUES
('Admin Portal', 'admin@voluntariado.test', NOW(), '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'administrador', NOW(), NOW()),
('Coordinador Demo', 'coordinador@voluntariado.test', NOW(), '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'coordinador', NOW(), NOW()),
('Voluntario Demo', 'voluntario@voluntariado.test', NOW(), '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'voluntario', NOW(), NOW());

INSERT INTO convocatorias (actividad, ong, fecha, ubicacion, cupos, created_at, updated_at) VALUES
('Limpieza de Parque', 'Huanuco Verde', '2026-11-15', 'Huanuco', 30, NOW(), NOW()),
('Campana Medica', 'Manos Unidas', '2026-11-22', 'Tingo Maria', 15, NOW(), NOW()),
('Apoyo Escolar', 'Educa Peru', '2026-11-29', 'Amarilis', 20, NOW(), NOW()),
('Reforestacion', 'Huanuco Verde', '2026-12-06', 'Pillco Marca', 40, NOW(), NOW()),
('Entrega de Abrigo', 'Corazones Solidarios', '2026-12-13', 'Cayhuayna', 25, NOW(), NOW());

INSERT INTO perfil_ongs (user_id, nombre, descripcion, contacto, sitio_web, created_at, updated_at)
SELECT id, 'Huanuco Verde', 'ONG dedicada al cuidado del ambiente y la reforestacion en la region.', 'contacto@huanucoverde.test', 'https://huanucoverde.test', NOW(), NOW()
FROM users WHERE email = 'coordinador@voluntariado.test';