-- ============================================================
--  DATABASE: Aplikasi Peminjaman Alat
--  Stack    : Laravel + MySQL
--  Dibuat untuk UKK 2025/2026 - Rekayasa Perangkat Lunak
-- ============================================================

CREATE DATABASE IF NOT EXISTS db_peminjaman_alat
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_peminjaman_alat;

-- ============================================================
-- 1. TABEL USERS
-- ============================================================
CREATE TABLE users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama          VARCHAR(100)  NOT NULL,
  username      VARCHAR(50)   NOT NULL UNIQUE,
  password      VARCHAR(255)  NOT NULL,            -- bcrypt via Laravel
  role          ENUM('admin','petugas','peminjam') NOT NULL DEFAULT 'peminjam',
  email         VARCHAR(150)  UNIQUE,
  is_active     TINYINT(1)   NOT NULL DEFAULT 1,
  remember_token VARCHAR(100),
  created_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
  updated_at    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- 2. TABEL KATEGORI
-- ============================================================
CREATE TABLE kategori (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_kategori  VARCHAR(100) NOT NULL,
  deskripsi      TEXT,
  created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- 3. TABEL ALAT
-- ============================================================
CREATE TABLE alat (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kategori_id    INT UNSIGNED NOT NULL,
  nama_alat      VARCHAR(150) NOT NULL,
  kode_alat      VARCHAR(50)  NOT NULL UNIQUE,
  deskripsi      TEXT,
  stok_total     INT UNSIGNED NOT NULL DEFAULT 0,
  stok_tersedia  INT UNSIGNED NOT NULL DEFAULT 0,
  kondisi        ENUM('baik','rusak_ringan','rusak_berat') NOT NULL DEFAULT 'baik',
  created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_alat_kategori FOREIGN KEY (kategori_id)
    REFERENCES kategori(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- 4. TABEL PEMINJAMAN
-- ============================================================
CREATE TABLE peminjaman (
  id                   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode_pinjam          VARCHAR(30)  NOT NULL UNIQUE,
  peminjam_id          INT UNSIGNED NOT NULL,
  petugas_id           INT UNSIGNED,             -- diisi saat disetujui
  tgl_pinjam           DATE         NOT NULL,
  tgl_kembali_rencana  DATE         NOT NULL,
  tgl_kembali_aktual   DATE,
  status               ENUM('menunggu','disetujui','dipinjam','dikembalikan','ditolak','terlambat')
                         NOT NULL DEFAULT 'menunggu',
  catatan              TEXT,
  created_at           TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at           TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_pinjam_peminjam FOREIGN KEY (peminjam_id)
    REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_pinjam_petugas FOREIGN KEY (petugas_id)
    REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- 5. TABEL DETAIL PEMINJAMAN
-- ============================================================
CREATE TABLE detail_peminjaman (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  peminjaman_id  INT UNSIGNED NOT NULL,
  alat_id        INT UNSIGNED NOT NULL,
  jumlah         INT UNSIGNED NOT NULL DEFAULT 1,
  kondisi_kembali ENUM('baik','rusak_ringan','rusak_berat'),
  CONSTRAINT fk_detail_pinjam FOREIGN KEY (peminjaman_id)
    REFERENCES peminjaman(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_detail_alat FOREIGN KEY (alat_id)
    REFERENCES alat(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- 6. TABEL PENGEMBALIAN
-- ============================================================
CREATE TABLE pengembalian (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  peminjaman_id  INT UNSIGNED NOT NULL UNIQUE,
  petugas_id     INT UNSIGNED,
  tgl_kembali    DATE         NOT NULL,
  hari_terlambat INT UNSIGNED NOT NULL DEFAULT 0,
  denda_per_hari DECIMAL(10,2) NOT NULL DEFAULT 5000.00,
  total_denda    DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  status_denda   ENUM('belum_bayar','lunas','dibebaskan') NOT NULL DEFAULT 'belum_bayar',
  catatan        TEXT,
  created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_kembali_pinjam FOREIGN KEY (peminjaman_id)
    REFERENCES peminjaman(id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_kembali_petugas FOREIGN KEY (petugas_id)
    REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- 7. TABEL LOG AKTIVITAS
-- ============================================================
CREATE TABLE log_aktivitas (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id       INT UNSIGNED,
  aksi          VARCHAR(100) NOT NULL,
  tabel_terkait VARCHAR(50),
  id_terkait    INT UNSIGNED,
  deskripsi     TEXT,
  ip_address    VARCHAR(45),
  waktu         TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_log_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- OPERASI RELASIONAL: VIEW
-- ============================================================
CREATE OR REPLACE VIEW v_peminjaman_aktif AS
SELECT
  p.id,
  p.kode_pinjam,
  u.nama           AS nama_peminjam,
  p.tgl_pinjam,
  p.tgl_kembali_rencana,
  p.status,
  DATEDIFF(CURDATE(), p.tgl_kembali_rencana) AS hari_terlambat
FROM peminjaman p
JOIN users u ON u.id = p.peminjam_id
WHERE p.status IN ('disetujui','dipinjam','terlambat');

CREATE OR REPLACE VIEW v_stok_alat AS
SELECT
  a.id,
  a.kode_alat,
  a.nama_alat,
  k.nama_kategori,
  a.stok_total,
  a.stok_tersedia,
  (a.stok_total - a.stok_tersedia) AS stok_dipinjam,
  a.kondisi
FROM alat a
JOIN kategori k ON k.id = a.kategori_id;

-- ============================================================
-- STORED PROCEDURE: ajukan_peminjaman
-- ============================================================
DELIMITER $$

CREATE PROCEDURE ajukan_peminjaman (
  IN  p_peminjam_id         INT,
  IN  p_tgl_kembali_rencana DATE,
  IN  p_catatan             TEXT,
  IN  p_alat_ids            TEXT,   -- format: "1,2,3"
  IN  p_jumlah_alat         TEXT,   -- format: "2,1,1"
  OUT p_kode_pinjam         VARCHAR(30),
  OUT p_pesan               VARCHAR(255)
)
BEGIN
  DECLARE v_kode VARCHAR(30);
  DECLARE v_pinjam_id INT;
  DECLARE EXIT HANDLER FOR SQLEXCEPTION
  BEGIN
    ROLLBACK;
    SET p_pesan = 'Terjadi kesalahan, peminjaman dibatalkan.';
  END;

  START TRANSACTION;

  -- Generate kode unik: PNJ-YYYYMMDD-XXXXX
  SET v_kode = CONCAT('PNJ-', DATE_FORMAT(NOW(),'%Y%m%d'), '-',
                      LPAD(FLOOR(RAND()*99999), 5, '0'));

  INSERT INTO peminjaman (kode_pinjam, peminjam_id, tgl_pinjam,
                          tgl_kembali_rencana, status, catatan)
  VALUES (v_kode, p_peminjam_id, CURDATE(),
          p_tgl_kembali_rencana, 'menunggu', p_catatan);

  SET v_pinjam_id = LAST_INSERT_ID();
  SET p_kode_pinjam = v_kode;

  -- Catatan: parsing p_alat_ids & p_jumlah_alat dilakukan di layer aplikasi (Laravel),
  -- lalu INSERT ke detail_peminjaman sebelum COMMIT.
  -- Contoh insert detail:
  -- INSERT INTO detail_peminjaman (peminjaman_id, alat_id, jumlah) VALUES (v_pinjam_id, ?, ?);

  COMMIT;
  SET p_pesan = 'Peminjaman berhasil diajukan.';
END$$

-- ============================================================
-- STORED PROCEDURE: setujui_peminjaman
-- ============================================================
CREATE PROCEDURE setujui_peminjaman (
  IN  p_peminjaman_id INT,
  IN  p_petugas_id    INT,
  OUT p_pesan         VARCHAR(255)
)
BEGIN
  DECLARE v_status VARCHAR(20);
  DECLARE EXIT HANDLER FOR SQLEXCEPTION
  BEGIN
    ROLLBACK;
    SET p_pesan = 'Gagal menyetujui peminjaman.';
  END;

  START TRANSACTION;

  SELECT status INTO v_status FROM peminjaman WHERE id = p_peminjaman_id FOR UPDATE;

  IF v_status != 'menunggu' THEN
    ROLLBACK;
    SET p_pesan = 'Peminjaman tidak dalam status menunggu.';
  ELSE
    UPDATE peminjaman
    SET status = 'disetujui', petugas_id = p_petugas_id
    WHERE id = p_peminjaman_id;

    -- Kurangi stok tersedia untuk setiap alat
    UPDATE alat a
    JOIN detail_peminjaman dp ON dp.alat_id = a.id
    SET a.stok_tersedia = a.stok_tersedia - dp.jumlah
    WHERE dp.peminjaman_id = p_peminjaman_id;

    COMMIT;
    SET p_pesan = 'Peminjaman disetujui.';
  END IF;
END$$

-- ============================================================
-- STORED PROCEDURE: proses_pengembalian
-- ============================================================
CREATE PROCEDURE proses_pengembalian (
  IN  p_peminjaman_id  INT,
  IN  p_petugas_id     INT,
  IN  p_tgl_kembali    DATE,
  IN  p_denda_per_hari DECIMAL(10,2),
  OUT p_total_denda    DECIMAL(12,2),
  OUT p_pesan          VARCHAR(255)
)
BEGIN
  DECLARE v_tgl_rencana  DATE;
  DECLARE v_terlambat    INT DEFAULT 0;
  DECLARE v_denda        DECIMAL(12,2) DEFAULT 0.00;
  DECLARE EXIT HANDLER FOR SQLEXCEPTION
  BEGIN
    ROLLBACK;
    SET p_pesan = 'Gagal memproses pengembalian.';
  END;

  START TRANSACTION;

  SELECT tgl_kembali_rencana INTO v_tgl_rencana
  FROM peminjaman WHERE id = p_peminjaman_id FOR UPDATE;

  IF p_tgl_kembali > v_tgl_rencana THEN
    SET v_terlambat = DATEDIFF(p_tgl_kembali, v_tgl_rencana);
    SET v_denda     = v_terlambat * p_denda_per_hari;
  END IF;

  SET p_total_denda = v_denda;

  INSERT INTO pengembalian (peminjaman_id, petugas_id, tgl_kembali,
                             hari_terlambat, denda_per_hari, total_denda,
                             status_denda)
  VALUES (p_peminjaman_id, p_petugas_id, p_tgl_kembali,
          v_terlambat, p_denda_per_hari, v_denda,
          IF(v_denda = 0, 'lunas', 'belum_bayar'));

  UPDATE peminjaman
  SET status = 'dikembalikan', tgl_kembali_aktual = p_tgl_kembali
  WHERE id = p_peminjaman_id;

  -- Kembalikan stok tersedia
  UPDATE alat a
  JOIN detail_peminjaman dp ON dp.alat_id = a.id
  SET a.stok_tersedia = a.stok_tersedia + dp.jumlah
  WHERE dp.peminjaman_id = p_peminjaman_id;

  COMMIT;
  SET p_pesan = IF(v_terlambat > 0,
    CONCAT('Terlambat ', v_terlambat, ' hari. Denda: Rp ', FORMAT(v_denda, 0)),
    'Pengembalian tepat waktu, tidak ada denda.');
END$$

-- ============================================================
-- FUNCTION: hitung_denda
-- ============================================================
CREATE FUNCTION hitung_denda (
  tgl_rencana  DATE,
  tgl_aktual   DATE,
  denda_per_hari DECIMAL(10,2)
)
RETURNS DECIMAL(12,2)
DETERMINISTIC
BEGIN
  DECLARE hari_terlambat INT;
  SET hari_terlambat = GREATEST(0, DATEDIFF(tgl_aktual, tgl_rencana));
  RETURN hari_terlambat * denda_per_hari;
END$$

-- ============================================================
-- FUNCTION: cek_stok_tersedia
-- ============================================================
CREATE FUNCTION cek_stok_tersedia (p_alat_id INT, p_jumlah INT)
RETURNS TINYINT(1)
DETERMINISTIC READS SQL DATA
BEGIN
  DECLARE v_stok INT;
  SELECT stok_tersedia INTO v_stok FROM alat WHERE id = p_alat_id;
  RETURN IF(v_stok >= p_jumlah, 1, 0);
END$$

-- ============================================================
-- TRIGGER: setelah insert detail_peminjaman — validasi stok
-- ============================================================
CREATE TRIGGER trg_cek_stok_before_insert
BEFORE INSERT ON detail_peminjaman
FOR EACH ROW
BEGIN
  DECLARE v_stok INT;
  SELECT stok_tersedia INTO v_stok FROM alat WHERE id = NEW.alat_id;
  IF v_stok < NEW.jumlah THEN
    SIGNAL SQLSTATE '45000'
    SET MESSAGE_TEXT = 'Stok alat tidak mencukupi.';
  END IF;
END$$

-- ============================================================
-- TRIGGER: log setiap update status peminjaman
-- ============================================================
CREATE TRIGGER trg_log_status_peminjaman
AFTER UPDATE ON peminjaman
FOR EACH ROW
BEGIN
  IF OLD.status != NEW.status THEN
    INSERT INTO log_aktivitas (user_id, aksi, tabel_terkait, id_terkait, deskripsi)
    VALUES (NEW.petugas_id, 'UPDATE STATUS',
            'peminjaman', NEW.id,
            CONCAT('Status berubah dari [', OLD.status, '] menjadi [', NEW.status, ']'));
  END IF;
END$$

-- ============================================================
-- TRIGGER: log insert user baru
-- ============================================================
CREATE TRIGGER trg_log_user_baru
AFTER INSERT ON users
FOR EACH ROW
BEGIN
  INSERT INTO log_aktivitas (user_id, aksi, tabel_terkait, id_terkait, deskripsi)
  VALUES (NEW.id, 'REGISTER', 'users', NEW.id,
          CONCAT('User baru: ', NEW.username, ' (', NEW.role, ')'));
END$$

DELIMITER ;

-- ============================================================
-- DATA AWAL (SEEDER)
-- ============================================================

-- Users (password = 'password' di-hash oleh bcrypt; untuk demo ini plain-text dicatat)
INSERT INTO users (nama, username, password, role, email) VALUES
('Administrator',  'admin',    '$2y$10$examplehashAdmin',    'admin',    'admin@sekolah.sch.id'),
('Petugas Satu',   'petugas1', '$2y$10$examplehashPetugas1', 'petugas',  'petugas1@sekolah.sch.id'),
('Budi Santoso',   'budi',     '$2y$10$examplehashBudi',     'peminjam', 'budi@siswa.sch.id'),
('Ani Rahayu',     'ani',      '$2y$10$examplehashAni',      'peminjam', 'ani@siswa.sch.id');

-- Kategori
INSERT INTO kategori (nama_kategori, deskripsi) VALUES
('Elektronik',    'Peralatan elektronik seperti laptop, proyektor'),
('Tangan',        'Alat tangan seperti obeng, tang, bor'),
('Ukur',          'Alat ukur seperti multimeter, penggaris besi'),
('Keselamatan',   'APD dan alat keselamatan kerja');

-- Alat
INSERT INTO alat (kategori_id, nama_alat, kode_alat, stok_total, stok_tersedia, kondisi) VALUES
(1, 'Laptop Acer',       'ELK-001', 5, 5, 'baik'),
(1, 'Proyektor Epson',   'ELK-002', 3, 3, 'baik'),
(2, 'Obeng Set',         'TGN-001', 10, 10, 'baik'),
(2, 'Bor Listrik',       'TGN-002', 4,  4, 'baik'),
(3, 'Multimeter',        'UKR-001', 6,  6, 'baik'),
(3, 'Jangka Sorong',     'UKR-002', 8,  8, 'baik'),
(4, 'Helm Safety',       'APD-001', 15, 15, 'baik'),
(4, 'Sarung Tangan',     'APD-002', 20, 20, 'baik');

-- ============================================================
-- CONTOH: COMMIT dan ROLLBACK eksplisit
-- ============================================================

-- Contoh transaksi berhasil (COMMIT)
START TRANSACTION;
  UPDATE alat SET stok_tersedia = stok_tersedia - 1 WHERE kode_alat = 'ELK-001';
  INSERT INTO log_aktivitas (aksi, tabel_terkait, deskripsi)
    VALUES ('MANUAL_UPDATE','alat','Pengurangan stok manual untuk demo');
COMMIT;

-- Contoh transaksi dibatalkan (ROLLBACK)
START TRANSACTION;
  UPDATE alat SET stok_tersedia = -999 WHERE kode_alat = 'ELK-001';  -- sengaja salah
ROLLBACK;  -- batalkan, stok kembali ke nilai sebelumnya

-- ============================================================
-- SELESAI
-- ============================================================
