CREATE DATABASE db_buku;
USE db_buku;

CREATE TABLE buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(100),
    pengarang VARCHAR(100),
    tahun_terbit VARCHAR(10),
    foto VARCHAR(255)
);

INSERT INTO buku (judul, pengarang, tahun_terbit, foto) VALUES
('Laut Bercerita', 'Leila S. Chudori', '2017', 'default.jpg'),
('Bumi', 'Tere Liye', '2014', 'default.jpg'),
('Hujan', 'Tere Liye', '2016', 'default.jpg'),
('Pulang', 'Tere Liye', '2015', 'default.jpg'),
('Pergi', 'Tere Liye', '2018', 'default.jpg'),
('Selamat Tinggal', 'Tere Liye', '2020', 'default.jpg'),
('Dilan 1990', 'Pidi Baiq', '2014', 'default.jpg'),
('Dilan 1991', 'Pidi Baiq', '2015', 'default.jpg'),
('Milea: Suara dari Dilan', 'Pidi Baiq', '2016', 'default.jpg'),
('Ayat-Ayat Cinta', 'Habiburrahman El Shirazy', '2004', 'default.jpg'),
('Negeri 5 Menara', 'Ahmad Fuadi', '2009', 'default.jpg'),
('Ranah 3 Warna', 'Ahmad Fuadi', '2011', 'default.jpg'),
('Rantau 1 Muara', 'Ahmad Fuadi', '2013', 'default.jpg'),
('Filosofi Teras', 'Henry Manampiring', '2018', 'default.jpg'),
('Atomic Habits versi Indonesia', 'James Clear', '2019', 'default.jpg'),
('Garis Waktu', 'Fiersa Besari', '2016', 'default.jpg'),
('Konspirasi Alam Semesta', 'Fiersa Besari', '2017', 'default.jpg'),
('Sebuah Seni untuk Bersikap Bodo Amat', 'Mark Manson', '2018', 'default.jpg'),
('Cantik Itu Luka', 'Eka Kurniawan', '2002', 'default.jpg'),
('Perahu Kertas', 'Dee Lestari', '2009', 'default.jpg');