-- ============================================================
-- Migrasi: Pemisahan tautan Google Maps dari embed peta
-- Audit Frontend SEC-F #2 — URL embed iframe tidak valid dipakai
-- sebagai href "Buka di Google Maps". Tambah kolom terpisah.
-- Idempotent: aman dijalankan berulang (MariaDB/MySQL 8+).
-- ============================================================

ALTER TABLE profil_perusahaan
    ADD COLUMN IF NOT EXISTS maps_link VARCHAR(600) NULL AFTER maps_embed;
