CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password_hash VARCHAR(64) NOT NULL
);

CREATE TABLE proyectos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    fecha DATE NOT NULL,
    img LONGTEXT, 
    repo VARCHAR(255),
    live VARCHAR(255),
    descripcion TEXT,
    visible TINYINT(1) DEFAULT 1
);

CREATE TABLE auditoria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    accion VARCHAR(50),
    detalle TEXT,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inserta tu usuario con el hash SHA-256 que ya usas
INSERT INTO usuarios (username, password_hash) 
VALUES ('admin', 'c0e1cd8fc8386315b37205f95cd4918b8820715968f4b0c6bd910ce0c78045ba');
