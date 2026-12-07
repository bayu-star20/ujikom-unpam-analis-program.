CREATE DATABASE IF NOT EXISTS db_antrian_cetak
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_antrian_cetak;

CREATE TABLE IF NOT EXISTS pesanan (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_pesanan VARCHAR(100) NOT NULL,
    jenis_cetak VARCHAR(100) NOT NULL,
    jumlah INT UNSIGNED NOT NULL,
    urgensi TINYINT UNSIGNED NOT NULL,
    deadline DATE NOT NULL,
    prioritas DECIMAL(6,2) NOT NULL DEFAULT 0,
    status ENUM('Menunggu','Diproses','Selesai') NOT NULL DEFAULT 'Menunggu',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_antrean (status, prioritas, created_at),
    CONSTRAINT chk_urgensi CHECK (urgensi BETWEEN 1 AND 3),
    CONSTRAINT chk_jumlah CHECK (jumlah > 0)
);

INSERT INTO pesanan
(nama_pesanan, jenis_cetak, jumlah, urgensi, deadline, prioritas, status)
VALUES
('Cetak Brosur', 'Digital Printing', 100, 3, DATE_ADD(CURDATE(), INTERVAL 1 DAY), 90.00, 'Menunggu'),
('Cetak Undangan', 'Offset Printing', 500, 2, DATE_ADD(CURDATE(), INTERVAL 5 DAY), 70.00, 'Menunggu'),
('Cetak Banner', 'Large Format', 2, 3, DATE_ADD(CURDATE(), INTERVAL 2 DAY), 75.00, 'Menunggu');
