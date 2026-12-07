CREATE DATABASE IF NOT EXISTS perpustakaan;
USE perpustakaan;

DROP TABLE IF EXISTS ulasan;
DROP TABLE IF EXISTS buku;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS penulis;

CREATE TABLE penulis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    negara VARCHAR(50) NOT NULL
);

CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL,
    deskripsi VARCHAR(150)
);

-- buku punya 2 fk: penulis & kategori
CREATE TABLE buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    tahun INT NOT NULL,
    penulis_id INT NOT NULL,
    kategori_id INT NOT NULL,
    FOREIGN KEY (penulis_id) REFERENCES penulis(id) ON DELETE CASCADE,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE CASCADE
);

-- ulasan punya fk ke buku
CREATE TABLE ulasan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    buku_id INT NOT NULL,
    pengulas VARCHAR(100) NOT NULL,
    rating INT NOT NULL,
    komentar VARCHAR(255),
    FOREIGN KEY (buku_id) REFERENCES buku(id) ON DELETE CASCADE
);

INSERT INTO penulis (nama, negara) VALUES
('Andrea Hirata', 'Indonesia'),
('Tere Liye', 'Indonesia'),
('J.K. Rowling', 'Inggris');

INSERT INTO kategori (nama, deskripsi) VALUES
('Novel', 'Cerita fiksi panjang'),
('Fantasi', 'Cerita dengan dunia imajinasi');

INSERT INTO buku (judul, tahun, penulis_id, kategori_id) VALUES
('Laskar Pelangi', 2005, 1, 1),
('Bumi', 2014, 2, 2),
('Harry Potter 1', 1997, 3, 2);

INSERT INTO ulasan (buku_id, pengulas, rating, komentar) VALUES
(1, 'Reza', 5, 'inspiratif banget'),
(3, 'Budi', 4, 'seru ceritanya');
