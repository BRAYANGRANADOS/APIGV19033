CREATE DATABASE IF NOT EXISTS casa_top;
USE casa_top;

CREATE TABLE IF NOT EXISTS MarcasVehiculos (
    IdMarca VARCHAR(20) PRIMARY KEY,
    DescripMarca VARCHAR(100) NOT NULL,
    PaisMarca VARCHAR(50) NOT NULL,
    SitioWebOficial VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS Vehiculos (
    Placa VARCHAR(20) PRIMARY KEY,
    ModeloVehiculo VARCHAR(100) NOT NULL,
    Color VARCHAR(50) NOT NULL,
    AnioFabricacion INT NOT NULL,
    Kilometraje INT NOT NULL,
    PrecioOriginal DECIMAL(10, 2) NOT NULL,
    IdMarca VARCHAR(20) NOT NULL,
    FOREIGN KEY (IdMarca) REFERENCES MarcasVehiculos(IdMarca)
);

-- Datos de ejemplo para MarcasVehiculos
INSERT INTO MarcasVehiculos (IdMarca, DescripMarca, PaisMarca, SitioWebOficial) VALUES 
('TOYOTA', 'Toyota Motor Corporation', 'Japón', 'https://www.toyota.com'),
('FORD', 'Ford Motor Company', 'Estados Unidos', 'https://www.ford.com'),
('HONDA', 'Honda Motor Co., Ltd.', 'Japón', 'https://www.honda.com'),
('CHEVROLET', 'Chevrolet', 'Estados Unidos', 'https://www.chevrolet.com'),
('NISSAN', 'Nissan Motor Co., Ltd.', 'Japón', 'https://www.nissan.com');

-- Datos de ejemplo para Vehiculos
INSERT INTO Vehiculos (Placa, ModeloVehiculo, Color, AnioFabricacion, Kilometraje, PrecioOriginal, IdMarca) VALUES 
('P123ABC', 'Corolla', 'Blanco', 2020, 50000, 25000.00, 'TOYOTA'),
('P456DEF', 'Fiesta', 'Rojo', 2019, 75000, 18000.00, 'FORD'),
('P789GHI', 'Civic', 'Azul', 2021, 30000, 22000.00, 'HONDA'),
('P012JKL', 'Silverado', 'Negro', 2018, 100000, 35000.00, 'CHEVROLET'),
('P345MNO', 'Sentra', 'Gris', 2022, 15000, 20000.00, 'NISSAN'),
('P678PQR', 'Camry', 'Azul Marino', 2019, 60000, 28000.00, 'TOYOTA'),
('P901STU', 'Mustang', 'Amarillo', 2020, 40000, 45000.00, 'FORD'),
('P234VWX', 'CR-V', 'Verde', 2021, 25000, 32000.00, 'HONDA'),
('P567YZA', 'Tahoe', 'Negro', 2017, 120000, 40000.00, 'CHEVROLET'),
('P890BCD', 'Altima', 'Rojo', 2022, 10000, 23000.00, 'NISSAN');
