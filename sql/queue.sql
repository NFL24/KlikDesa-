CREATE TABLE queue (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    layanan_type VARCHAR(100) NOT NULL,
    data_pengajuan TEXT,
    status ENUM('pending', 'diproses', 'selesai', 'ditolak') DEFAULT 'pending',
    tanggal_pengajuan DATE NOT NULL,
    waktu_pengajuan TIME NOT NULL,
    nomor_antrian INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);