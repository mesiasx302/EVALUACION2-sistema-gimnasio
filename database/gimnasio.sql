CREATE DATABASE IF NOT EXISTS gimnasio_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gimnasio_db;

CREATE TABLE IF NOT EXISTS Miembros (
    miembro_id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellido VARCHAR(50) NOT NULL,
    fecha_nacimiento DATE NOT NULL,
    tipo_membresia VARCHAR(30) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Entrenadores (
    entrenador_id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    especialidad VARCHAR(100),
    telefono VARCHAR(20),
    email VARCHAR(100)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Sesiones (
    sesion_id INT AUTO_INCREMENT PRIMARY KEY,
    miembro_id INT NOT NULL,
    entrenador_id INT NOT NULL,
    fecha_sesion DATETIME NOT NULL,
    descripcion VARCHAR(200),
    CONSTRAINT fk_sesion_miembro FOREIGN KEY (miembro_id)
        REFERENCES Miembros(miembro_id),
    CONSTRAINT fk_sesion_entrenador FOREIGN KEY (entrenador_id)
        REFERENCES Entrenadores(entrenador_id)
) ENGINE=InnoDB;
