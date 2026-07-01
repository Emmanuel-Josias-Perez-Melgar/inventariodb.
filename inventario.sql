
CREATE DATABASE inventariodb;

USE inventariodb;

CREATE TABLE articulo(
	idproducto INT AUTO_INCREMENT PRIMARY KEY,
	descripcion VARCHAR(150) NOT NULL,
    fecha_adquisicion DATE NOT NULL,
    cantidad INT NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    total DECIMAL(10,2) NOT NULL
);