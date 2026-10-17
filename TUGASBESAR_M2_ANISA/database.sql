CREATE DATABASE IF NOT EXISTS `progres tubes`;
USE `progres tubes`;

CREATE TABLE IF NOT EXISTS ruang_sidang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_ruang VARCHAR(100) NOT NULL,
    gedung VARCHAR(100) NOT NULL,
    proyektor ENUM('Ada','Tidak Ada') NOT NULL DEFAULT 'Ada',
    pc ENUM('Ada','Tidak Ada') NOT NULL DEFAULT 'Ada'
);

INSERT INTO ruang_sidang (nama_ruang, gedung, proyektor, pc) VALUES
('Ruang Sidang A', 'Gedung FRI 1', 'Ada', 'Ada'),
('Ruang Sidang B', 'Gedung FRI 2', 'Ada', 'Tidak Ada');
