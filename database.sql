CREATE DATABASE mental_care;
USE mental care;

-- TABEL USER
CREATE TABLE user (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100),
  email VARCHAR(100),
  password VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- TABEL PENYAKIT
CREATE TABLE penyakit (
  kode_penyakit VARCHAR(10) PRIMARY KEY,
  nama_penyakit VARCHAR(100),
  deskripsi TEXT,
  solusi TEXT
);

-- TABEL GEJALA
CREATE TABLE gejala (
  kode_gejala VARCHAR(10) PRIMARY KEY,
  nama_gejala TEXT,
  bobot FLOAT
);

-- TABEL RULE (FORWARD CHAINING)
CREATE TABLE rule_basis (
  id_rule INT AUTO_INCREMENT PRIMARY KEY,
  kode_penyakit VARCHAR(10),
  kode_gejala VARCHAR(10)
);

-- TABEL CF USER
CREATE TABLE cf_user (
  pilihan VARCHAR(50),
  nilai FLOAT
);

-- TABEL KONSULTASI
CREATE TABLE konsultasi (
  id_konsultasi INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT,
  tanggal DATETIME,
  kode_penyakit VARCHAR(10),
  nilai_cf FLOAT
);

-- DETAIL KONSULTASI
CREATE TABLE detail_konsultasi (
  id_konsultasi INT,
  kode_gejala VARCHAR(10),
  cf_user FLOAT
);
