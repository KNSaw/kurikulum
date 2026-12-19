-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 14 Apr 2026 pada 18.01
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `si_smk_boda`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `access_log`
--

CREATE TABLE `access_log` (
  `ID_ACCESS_LOG` int(11) NOT NULL,
  `START_LOGIN` datetime DEFAULT NULL,
  `END_LOGIN` datetime DEFAULT NULL,
  `USERNAME` varchar(25) DEFAULT NULL,
  `ROLE` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `activity_log`
--

CREATE TABLE `activity_log` (
  `ID_ACTIVITY_LOG` int(11) NOT NULL,
  `ID_ACCESS_LOG` int(11) DEFAULT NULL,
  `EVENT_TIME` datetime DEFAULT NULL,
  `ACTOR_USERNAME` varchar(25) DEFAULT NULL,
  `ACTOR_ROLE` varchar(100) DEFAULT NULL,
  `ACTIVITY_NAME` varchar(100) DEFAULT NULL,
  `RELATED_DATA` varchar(100) DEFAULT NULL,
  `ACTIVITY_DESCRIPTION` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cp_koleksi`
--

CREATE TABLE `cp_koleksi` (
  `ID_CP_KOLEKSI` int(11) NOT NULL,
  `ISBN` varchar(25) DEFAULT NULL,
  `ID_MST_LAPORAN` int(11) DEFAULT NULL,
  `STATUS_BUKU` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `diskon`
--

CREATE TABLE `diskon` (
  `ID_DISKON` int(11) NOT NULL,
  `NAMA_DISKON` varchar(100) DEFAULT NULL,
  `PERSEN_DISKON` float DEFAULT NULL,
  `STATUS_DISKON` varchar(100) DEFAULT NULL,
  `TGL_MULAI_DISKON` datetime DEFAULT NULL,
  `TGL_SELESAI_DISKON` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokumen_calon_siswa`
--

CREATE TABLE `dokumen_calon_siswa` (
  `ID_DOKUMEN` int(11) NOT NULL,
  `ID_PENDAFTARAN` int(11) DEFAULT NULL,
  `NAMA_DOKUMEN` varchar(100) DEFAULT NULL,
  `JENIS_DOKUMEN` varchar(100) DEFAULT NULL,
  `LINK_DOKUMEN_CALON` varchar(255) DEFAULT NULL,
  `STATUS_VERIF_DOKUMEN` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokumen_karyawan`
--

CREATE TABLE `dokumen_karyawan` (
  `ID_DOK_KARYAWAN` int(11) NOT NULL,
  `NIP_KARYAWAN` varchar(20) DEFAULT NULL,
  `NAMA_DOK_KARYAWAN` char(10) DEFAULT NULL,
  `STATUS_DOK_KARYAWAN` varchar(100) DEFAULT NULL,
  `LINK_DOK_KARYAWAN` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokumen_prestasi_pelatihan`
--

CREATE TABLE `dokumen_prestasi_pelatihan` (
  `ID_DOK_PRESTASI_PELATIHAN` int(11) NOT NULL,
  `ID_PRESTASI_PELATIHAN` int(11) DEFAULT NULL,
  `NAMA_DOK_PRESTASI_PELATIHAN` varchar(100) DEFAULT NULL,
  `LINK_DOK_PRESTASI_PELATIHAN` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dtl_fpd`
--

CREATE TABLE `dtl_fpd` (
  `ID_DT_FPD` int(11) NOT NULL,
  `ID_FPD` int(11) DEFAULT NULL,
  `ID_DT_PROGKER` int(11) DEFAULT NULL,
  `QTY` int(11) DEFAULT NULL,
  `HARGA_SATUAN` double DEFAULT NULL,
  `VOLUME` int(11) DEFAULT NULL,
  `SATUAN` char(10) DEFAULT NULL,
  `TOTAL` double DEFAULT NULL,
  `LINK_BUKTI_NOTA_FPD` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dtl_program_kerja`
--

CREATE TABLE `dtl_program_kerja` (
  `ID_DT_PROGKER` int(11) NOT NULL,
  `ID_PROGRAM_KERJA` int(11) DEFAULT NULL,
  `ID_REF_DANA` int(11) DEFAULT NULL,
  `NOMINAL` double DEFAULT NULL,
  `TGL_AWAL` datetime DEFAULT NULL,
  `TGL_AKHIR` datetime DEFAULT NULL,
  `QTY` int(11) DEFAULT NULL,
  `HARGA_SATUAN` double DEFAULT NULL,
  `VOLUME` int(11) DEFAULT NULL,
  `SATUAN` char(10) DEFAULT NULL,
  `TOTAL_PROGKER` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dt_evaluasi_mandiri`
--

CREATE TABLE `dt_evaluasi_mandiri` (
  `ID_DT_EVALUASI_MANDIRI` int(11) NOT NULL,
  `ID_MST_EVALUASI_MANDIRI` int(11) DEFAULT NULL,
  `ID_TR_EVALUASI_MANDIRI` int(11) DEFAULT NULL,
  `NILAI_EVALUASI_MANDIRI` char(2) DEFAULT NULL,
  `CATATAN_KHUSUS_EVALUASI` varchar(255) DEFAULT NULL,
  `REKOMENDASI_EVALUASI` varchar(255) DEFAULT NULL,
  `TINDAKLANJUT_EVALUASI` varchar(255) DEFAULT NULL,
  `KETERANGAN_EVALUASI` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dt_jurnal_harian_guru`
--

CREATE TABLE `dt_jurnal_harian_guru` (
  `ID_DT_JURNAL_GURU` int(11) NOT NULL,
  `ID_JURNAL_MENGAJAR` int(11) DEFAULT NULL,
  `ID_LESSON_PLAN` int(11) DEFAULT NULL,
  `DT_TGL_JURNAL_GURU` datetime DEFAULT NULL,
  `DT_WAKTU_MULAI_GURU` time DEFAULT NULL,
  `DT_WAKTU_SELESAI_GURU` time DEFAULT NULL,
  `DT_KEGIATAN_GURU` varchar(255) DEFAULT NULL,
  `DT_INDIKATOR_GURU` varchar(255) DEFAULT NULL,
  `DT_TARGET_GURU` varchar(255) DEFAULT NULL,
  `DT_KENDALA_GURU` varchar(255) DEFAULT NULL,
  `DT_SOLUSI_GURU` varchar(255) DEFAULT NULL,
  `DT_KET_GURU` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dt_jurnal_karyawan`
--

CREATE TABLE `dt_jurnal_karyawan` (
  `ID_DT_JURNAL_KARYAWAN` int(11) NOT NULL,
  `ID_TR_JURNAL_KARYAWAN` int(11) DEFAULT NULL,
  `TGL_DT_KARYAWAN` datetime DEFAULT NULL,
  `WAKTU_MULAI_KARYAWAN` time DEFAULT NULL,
  `WAKTU_SELESAI_KARYAWAN` time DEFAULT NULL,
  `KEGIATAN_KARYAWAN` varchar(255) DEFAULT NULL,
  `INDIKATOR_KARYAWAN` varchar(255) DEFAULT NULL,
  `STATUS_KEGIATAN_KARYAWAN` varchar(255) DEFAULT NULL,
  `SARAN_KEGIATAN_KARYAWAN` varchar(255) DEFAULT NULL,
  `SOLUSI_KEGIATAN_KARYAWAN` varchar(255) DEFAULT NULL,
  `KETERANGAN_KEGIATAN_KARYAWAN` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dt_jurnal_manajemen`
--

CREATE TABLE `dt_jurnal_manajemen` (
  `ID_DT_JURNAL_MANAJEMEN` int(11) NOT NULL,
  `ID_JURNAL_MANAJEMEN` int(11) DEFAULT NULL,
  `DT_TGL_JURNAL_MANAJEMEN` datetime DEFAULT NULL,
  `DT_PROGRAM_MANAJEMEN` varchar(255) DEFAULT NULL,
  `DT_KEGIATAN_MANAJEMEN` varchar(255) DEFAULT NULL,
  `DT_INDIKATOR_MANAJEMEN` varchar(255) DEFAULT NULL,
  `DT_SASARAN_MANAJEMEN` varchar(255) DEFAULT NULL,
  `DT_TARGET_MANAJEMEN` varchar(255) DEFAULT NULL,
  `DT_KENDALA_MANAJEMEN` varchar(255) DEFAULT NULL,
  `DT_SARAN_MANAJEMEN` varchar(255) DEFAULT NULL,
  `DT_SOLUSI_MANAJEMEN` varchar(255) DEFAULT NULL,
  `DT_KET_MANAJEMEN` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dt_jurnal_walikelas`
--

CREATE TABLE `dt_jurnal_walikelas` (
  `ID_DT_JURNAL_WALI` int(11) NOT NULL,
  `ID_JURNAL_WALI` int(11) DEFAULT NULL,
  `DT_TGL_JURNAL_WALI` datetime DEFAULT NULL,
  `DT_PROGRAM_WALI` varchar(255) DEFAULT NULL,
  `DT_KEGIATAN_WALI` varchar(255) DEFAULT NULL,
  `DT_INDIKATOR_WALI` varchar(255) DEFAULT NULL,
  `DT_SASARAN_WALI` varchar(255) DEFAULT NULL,
  `DT_TARGET_WALI` varchar(255) DEFAULT NULL,
  `DT_KENDALA_WALI` varchar(255) DEFAULT NULL,
  `DT_SARAN_WALI` varchar(255) DEFAULT NULL,
  `DT_SOLUSI_WALI` varchar(255) DEFAULT NULL,
  `DT_KET_WALI` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dt_nilai`
--

CREATE TABLE `dt_nilai` (
  `ID_DT_NILAI` int(11) NOT NULL,
  `ID_SISWA_KELAS` int(11) DEFAULT NULL,
  `KODE_MAPEL` char(10) DEFAULT NULL,
  `JENIS_NILAI` varchar(100) DEFAULT NULL,
  `NILAI_KOMPONEN` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dt_pembelian_bahan_baku`
--

CREATE TABLE `dt_pembelian_bahan_baku` (
  `ID_DT_PEMBELIAN_BAHAN` int(11) NOT NULL,
  `ID_BAHAN_BAKU` int(11) DEFAULT NULL,
  `ID_TR_PEMBELIAN_BAHAN` int(11) DEFAULT NULL,
  `JUMLAH_PEMBELIAN` float DEFAULT NULL,
  `SATUAN_PEMBELIAN_BAHAN_BAKU` varchar(25) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dt_peminjaman_inventaris`
--

CREATE TABLE `dt_peminjaman_inventaris` (
  `ID_DT_PINJAM_INV` int(11) NOT NULL,
  `ID_TR_PEMINJAMAN_INV` int(11) DEFAULT NULL,
  `ID_INVENTARIS` int(11) DEFAULT NULL,
  `ID_RUANG` int(11) DEFAULT NULL,
  `KONDISI_SEBELUM` varchar(255) DEFAULT NULL,
  `KONDISI_SESUDAH` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dt_pengeluaran_coffeeshop`
--

CREATE TABLE `dt_pengeluaran_coffeeshop` (
  `ID_DT_PENGELUARAN` int(11) NOT NULL,
  `ID_TR_PENGELUARAN` int(11) DEFAULT NULL,
  `LINK_NOTA_PENGELUARAN` varchar(255) DEFAULT NULL,
  `SUBTOTAL_PENGELUARAN` double DEFAULT NULL,
  `DESKRIPSI_PENGELUARAN` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dt_penjualan`
--

CREATE TABLE `dt_penjualan` (
  `ID_DT_PENJUALAN` int(11) NOT NULL,
  `ID_TR_PENJUALAN` int(11) DEFAULT NULL,
  `ID_MENU_COFFEESHOP` int(11) DEFAULT NULL,
  `ID_PROMO` int(11) DEFAULT NULL,
  `JML_ITEM_PENJUALAN` int(11) DEFAULT NULL,
  `SUBTOTAL_PENJUALAN` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dt_promo`
--

CREATE TABLE `dt_promo` (
  `ID_DT_PROMO` int(11) NOT NULL,
  `ID_PROMO` int(11) DEFAULT NULL,
  `ID_MENU_COFFEESHOP` int(11) DEFAULT NULL,
  `SUBTOTAL_PROMO` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dt_resep`
--

CREATE TABLE `dt_resep` (
  `ID_DT_RESEP` int(11) NOT NULL,
  `ID_BAHAN_BAKU` int(11) DEFAULT NULL,
  `ID_MENU_COFFEESHOP` int(11) DEFAULT NULL,
  `KUANTITI_BAHAN_RESEP` float DEFAULT NULL,
  `SATUAN_BAHAN_RESEP` varchar(10) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dt_tr_pkg`
--

CREATE TABLE `dt_tr_pkg` (
  `ID_DT_TR_PKG` int(11) NOT NULL,
  `ID_TR_PKG` int(11) DEFAULT NULL,
  `ID_MST_PKG` int(11) DEFAULT NULL,
  `NILAI_KOMPETENSI_PKG` char(10) DEFAULT NULL,
  `IS_VALID_PKG` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `fpd_anggaran`
--

CREATE TABLE `fpd_anggaran` (
  `ID_FPD` int(11) NOT NULL,
  `ID_PROGRAM_KERJA` int(11) DEFAULT NULL,
  `TGL_FPD` datetime DEFAULT NULL,
  `NOMINAL_ANGGARAN` double DEFAULT NULL,
  `NOMINAL_FPD` double DEFAULT NULL,
  `NOMINAL_SISA` double DEFAULT NULL,
  `NIP_VALIDATOR_FPD` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `guru_mapel`
--

CREATE TABLE `guru_mapel` (
  `ID_GURU_MAPEL` int(11) NOT NULL,
  `NIP_KARYAWAN` varchar(20) DEFAULT NULL,
  `KODE_MAPEL` char(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `hst_kelas`
--

CREATE TABLE `hst_kelas` (
  `ID_HST_KELAS` int(11) NOT NULL,
  `ID_SISWA_TETAP` int(11) DEFAULT NULL,
  `KODE_TA` int(11) DEFAULT NULL,
  `KELAS` char(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `inventaris_barang_coffeeshop`
--

CREATE TABLE `inventaris_barang_coffeeshop` (
  `ID_INVENTARIS_COFFEESHOP` int(11) NOT NULL,
  `NAMA_BARANG_COFFEESHOP` varchar(100) DEFAULT NULL,
  `TGL_BELI_BARANG_COFFEESHOP` datetime DEFAULT NULL,
  `HARGA_BARANG_COFFEESHOP` double DEFAULT NULL,
  `JML_BARANG_COFFEESHOP` int(11) DEFAULT NULL,
  `STATUS_BARANG_COFFEESHOP` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jabatan_menu`
--

CREATE TABLE `jabatan_menu` (
  `ID_HAK_AKSES` int(11) NOT NULL,
  `ID_SI_ROLE_MENU` int(11) DEFAULT NULL,
  `ID_JABATAN` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal_coffeeshop`
--

CREATE TABLE `jadwal_coffeeshop` (
  `ID_JADWAL_COFFEESHOP` int(11) NOT NULL,
  `ID_ROLE_COFFEESHOP` int(11) DEFAULT NULL,
  `ID_SISWA_TETAP` int(11) DEFAULT NULL,
  `NIP_KARYAWAN` varchar(20) DEFAULT NULL,
  `ID_NILAI_KINERJA` int(11) NOT NULL,
  `TANGGAL_JADWAL_COFFEESHOP` datetime DEFAULT NULL,
  `STATUS_PRESENSI` varchar(100) DEFAULT NULL,
  `NIP_VALIDATOR_PRESENSI` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `keranjang_coffeeshop`
--

CREATE TABLE `keranjang_coffeeshop` (
  `ID_KERANJANG` int(11) NOT NULL,
  `ID_MENU_COFFEESHOP` int(11) DEFAULT NULL,
  `JML_ITEM_KERANJANG` int(11) DEFAULT NULL,
  `SUBTOTAL_KERANJANG` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `log_barang_coffeeshop`
--

CREATE TABLE `log_barang_coffeeshop` (
  `ID_LOG_BARANG_COFFEESHOP` int(11) NOT NULL,
  `ID_INVENTARIS_COFFEESHOP` int(11) DEFAULT NULL,
  `TGL_CEK_BARANG_COFFEESHOP` datetime DEFAULT NULL,
  `KONDISI_BARANG_COFFEESHOP` varchar(25) DEFAULT NULL,
  `KET_BARANG_COFFEESHOP` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu_coffeeshop`
--

CREATE TABLE `menu_coffeeshop` (
  `ID_MENU_COFFEESHOP` int(11) NOT NULL,
  `NAMA_MENU_COFFEESHOP` varchar(100) DEFAULT NULL,
  `HARGA_JUAL_MENU` double DEFAULT NULL,
  `HARGA_POKOK_MENU` double DEFAULT NULL,
  `KATEGORI_MENU` varchar(100) DEFAULT NULL,
  `LINK_FOTO_MENU` varchar(255) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mitra_pkl`
--

CREATE TABLE `mitra_pkl` (
  `ID_MITRA_PKL` int(11) NOT NULL,
  `NAMA_MITRA_PKL` varchar(255) DEFAULT NULL,
  `STATUS_MITRA_PKL` varchar(100) DEFAULT NULL,
  `ALAMAT_MITRA_PKL` varchar(255) DEFAULT NULL,
  `NO_TELP_MITRA_PKL` varchar(255) DEFAULT NULL,
  `JARAK_TEMPAT_PKL` varchar(100) DEFAULT NULL,
  `NO_MOU_PKL` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `modul_ajar`
--

CREATE TABLE `modul_ajar` (
  `ID_MODUL_AJAR` int(11) NOT NULL,
  `ID_KKTP` int(11) DEFAULT NULL,
  `JUDUL_MODUL` varchar(255) DEFAULT NULL,
  `KEGIATAN_AWAL` char(254) DEFAULT NULL,
  `KEGIATAN_INTI` char(254) DEFAULT NULL,
  `KEGIATAN_PENUTUP` char(254) DEFAULT NULL,
  `LAMPIRAN_MODUL` char(254) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_arah_tujuan_pembelajaran`
--

CREATE TABLE `mst_arah_tujuan_pembelajaran` (
  `ID_ATP` int(11) NOT NULL,
  `ID_TUJUAN_PEMB` int(11) DEFAULT NULL,
  `ID_GURU_MAPEL` int(11) DEFAULT NULL,
  `DESKRIPSI_ATP` char(254) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_bahan_baku`
--

CREATE TABLE `mst_bahan_baku` (
  `ID_BAHAN_BAKU` int(11) NOT NULL,
  `NAMA_BAHAN` varchar(100) DEFAULT NULL,
  `KUANTITI_STOK_BAHAN` float DEFAULT NULL,
  `HARGA_BELI` double DEFAULT NULL,
  `SATUAN_BAHAN_BAKU` varchar(25) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_calon_siswa`
--

CREATE TABLE `mst_calon_siswa` (
  `KODE_CALON` char(20) NOT NULL,
  `KODE_TA` int(11) DEFAULT NULL,
  `NAMA_CALON` varchar(100) DEFAULT NULL,
  `NISN_CALON` char(10) DEFAULT NULL,
  `TGL_LAHIR_CALON` datetime DEFAULT NULL,
  `GENDER_CALON` varchar(10) DEFAULT NULL,
  `TEMPAT_LAHIR_CALON` varchar(100) DEFAULT NULL,
  `NO_HP_CALON` varchar(20) DEFAULT NULL,
  `GOLDAR_CALON` char(10) DEFAULT NULL,
  `ALAMAT_JALAN_CALON` varchar(100) DEFAULT NULL,
  `RT_CALON` char(3) DEFAULT NULL,
  `RW_CALON` char(3) DEFAULT NULL,
  `KELURAHAN_CALON` varchar(100) DEFAULT NULL,
  `KECAMATAN_CALON` varchar(100) DEFAULT NULL,
  `KOTA_KAB_CALON` varchar(100) DEFAULT NULL,
  `PROVINSI_CALON` varchar(50) DEFAULT NULL,
  `KODE_POS_CALON` char(6) DEFAULT NULL,
  `STATUS_TINGGAL` varchar(100) DEFAULT NULL,
  `NIK_CALON` char(20) DEFAULT NULL,
  `AGAMA_CALON` varchar(25) DEFAULT NULL,
  `ASAL_SEKOLAH` varchar(255) DEFAULT NULL,
  `ALAMAT_ASAL_SEKOLAH` varchar(255) DEFAULT NULL,
  `STATUS_ASAL_SEKOLAH` varchar(100) DEFAULT NULL,
  `NAMA_AYAH` varchar(255) DEFAULT NULL,
  `NAMA_IBU` varchar(255) DEFAULT NULL,
  `NAMA_WALI` varchar(255) DEFAULT NULL,
  `PEKERJAAN_AYAH` varchar(255) DEFAULT NULL,
  `PEKERJAAN_IBU` varchar(255) DEFAULT NULL,
  `PENGHASILAN_AYAH` double DEFAULT NULL,
  `PENGHASILAN_IBU` double DEFAULT NULL,
  `JUMLAH_PENGHASILAN_ORTU` double DEFAULT NULL,
  `JARAK_RUMAH` varchar(100) DEFAULT NULL,
  `JENIS_TRANSPORTASI` varchar(100) DEFAULT NULL,
  `ALAMAT_WALI` varchar(255) DEFAULT NULL,
  `PEKERJAAN_WALI` varchar(255) DEFAULT NULL,
  `EMAIL_CALON_SISWA` varchar(255) DEFAULT NULL,
  `PASSWORD_CALON_SISWA` varchar(255) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_capaian_pembelajaran`
--

CREATE TABLE `mst_capaian_pembelajaran` (
  `ID_CAP_PEMB` int(11) NOT NULL,
  `DESKRIPSI_CAP_PEMB` char(254) DEFAULT NULL,
  `ELEMEN_CAP_PEMB` char(254) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_coa`
--

CREATE TABLE `mst_coa` (
  `ID_MASTER_COA` int(11) NOT NULL,
  `MST_ID_MASTER_COA` int(11) DEFAULT NULL,
  `KODE_COA` char(10) DEFAULT NULL,
  `DESKRIPSI_COA` varchar(100) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_evaluasi_mandiri`
--

CREATE TABLE `mst_evaluasi_mandiri` (
  `ID_MST_EVALUASI_MANDIRI` int(11) NOT NULL,
  `NAMA_KOMPETENSI_EVALUASI` varchar(255) DEFAULT NULL,
  `IS_VALID_EVAL` tinyint(1) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_inventaris`
--

CREATE TABLE `mst_inventaris` (
  `ID_INVENTARIS` int(11) NOT NULL,
  `ID_KAT_BARANG` int(11) DEFAULT NULL,
  `ID_PEMBELIAN` int(11) DEFAULT NULL,
  `ID_TR_LAPORAN` int(11) DEFAULT NULL,
  `KODE_INVENTARIS` char(15) DEFAULT NULL,
  `NAMA_INVENTARIS` varchar(25) DEFAULT NULL,
  `NILAI_INVENTARIS` double DEFAULT NULL,
  `TGL_HABIS_GARANSI` datetime DEFAULT NULL,
  `LINK_FOTO_BARANG` varchar(255) DEFAULT NULL,
  `MEREK_INV` varchar(100) DEFAULT NULL,
  `NO_SERI_INV` varchar(100) DEFAULT NULL,
  `DIMENSI_INV` varchar(100) DEFAULT NULL,
  `KETERANGAN_INV` varchar(255) DEFAULT NULL,
  `TGL_BELI_INV` datetime DEFAULT NULL,
  `KONDISI_TERAKHIR_INV` varchar(255) DEFAULT NULL,
  `STATUS_INV` varchar(100) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_karyawan`
--

CREATE TABLE `mst_karyawan` (
  `NIP_KARYAWAN` varchar(20) NOT NULL,
  `ID_UNIT` int(11) DEFAULT NULL,
  `NAMA_KARYAWAN` varchar(50) DEFAULT NULL,
  `NAMA_LENGKAP_GELAR` varchar(50) DEFAULT NULL,
  `GOLONGAN_KARYAWAN` varchar(25) DEFAULT NULL,
  `JABATAN_FUNGSIONAL` varchar(25) DEFAULT NULL,
  `TANGGAL_MASUK` datetime DEFAULT NULL,
  `STATUS_KEPEGAWAIAN` varchar(100) DEFAULT NULL,
  `NIK_KARYAWAN` varchar(16) DEFAULT NULL,
  `TEMPAT_LAHIR_KARYAWAN` varchar(100) DEFAULT NULL,
  `GENDER_KARYAWAN` varchar(20) DEFAULT NULL,
  `TGL_LAHIR_KARYAWAN` datetime DEFAULT NULL,
  `ALAMAT_KARYAWAN` varchar(255) DEFAULT NULL,
  `NO_HP_KARYAWAN` char(15) DEFAULT NULL,
  `EMAIL_KARYAWAN` varchar(100) DEFAULT NULL,
  `PASSWORD_KARYAWAN` varchar(255) DEFAULT NULL,
  `PEND_TERAKHIR_KARYAWAN` varchar(100) DEFAULT NULL,
  `PRODI_KARYAWAN` varchar(100) DEFAULT NULL,
  `SERTIFIKAT_PENDIDIK` varchar(100) DEFAULT NULL,
  `LINK_FOTO_KARYAWAN` varchar(255) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_kegiatan`
--

CREATE TABLE `mst_kegiatan` (
  `ID_KEGIATAN` int(11) NOT NULL,
  `MST_ID_KEGIATAN` int(11) DEFAULT NULL,
  `DESKRIPSI_KEGIATAN` varchar(100) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_kelas`
--

CREATE TABLE `mst_kelas` (
  `ID_KELAS` int(11) NOT NULL,
  `ID_TINGKAT` int(11) DEFAULT NULL,
  `KODE_KELAS` char(3) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL,
  `KUOTA_KELAS` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_koleksi_buku`
--

CREATE TABLE `mst_koleksi_buku` (
  `ISBN` varchar(25) NOT NULL,
  `ID_REF_KOLEKSI` int(11) DEFAULT NULL,
  `JUDUL_KOLEKSI` varchar(25) DEFAULT NULL,
  `PENGARANG` varchar(25) DEFAULT NULL,
  `PENERBIT` varchar(25) DEFAULT NULL,
  `TAHUN` char(4) DEFAULT NULL,
  `NB_KOLEKSI` int(11) DEFAULT NULL,
  `TGL_MASUK_KOLEKSI` datetime DEFAULT NULL,
  `JUMLAH_EKSEMPLAR` int(11) DEFAULT NULL,
  `JUMLAH_HALAMAN` int(11) DEFAULT NULL,
  `UKURAN_BUKU` varchar(25) DEFAULT NULL,
  `BIBLIOGRAFI` varchar(255) DEFAULT NULL,
  `INDEKS_AWAL_AKHIR` int(11) DEFAULT NULL,
  `KETERANGAN_BUKU` varchar(255) DEFAULT NULL,
  `NO_RAK_BUKU` varchar(100) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_koleksi_laporan`
--

CREATE TABLE `mst_koleksi_laporan` (
  `ID_MST_LAPORAN` int(11) NOT NULL,
  `ID_PKL_SISWA` int(11) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_kriteria_ketuntasan`
--

CREATE TABLE `mst_kriteria_ketuntasan` (
  `ID_KKTP` int(11) NOT NULL,
  `ID_ATP` int(11) DEFAULT NULL,
  `ID_MODUL_AJAR` int(11) NOT NULL,
  `INTERVAL_NILAI` varchar(100) DEFAULT NULL,
  `DESKRIPSI_INTERVAL` varchar(255) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_kurikulum`
--

CREATE TABLE `mst_kurikulum` (
  `ID_KURIKULUM` int(11) NOT NULL,
  `NAMA_KURIKULUM` varchar(100) DEFAULT NULL,
  `NO_SK_PENETAPAN` varchar(100) DEFAULT NULL,
  `STATUS_KURIKULUM` varchar(100) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_mapel`
--

CREATE TABLE `mst_mapel` (
  `KODE_MAPEL` char(10) NOT NULL,
  `ID_KURIKULUM` int(11) DEFAULT NULL,
  `ID_PROG_KEAHLIAN` int(11) DEFAULT NULL,
  `ID_KONSENTRASI_KEAHLIAN` int(11) DEFAULT NULL,
  `KATEGORI_KEJURUAN` char(10) DEFAULT NULL,
  `NAMA_MAPEL` varchar(25) DEFAULT NULL,
  `JP` float DEFAULT NULL,
  `TOTAL_JP` float DEFAULT NULL,
  `FASE` char(10) DEFAULT NULL,
  `SEMESTER_MAPEL` varchar(10) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_pertanyaan_tracer`
--

CREATE TABLE `mst_pertanyaan_tracer` (
  `ID_MST_PERTANYAAN` int(11) NOT NULL,
  `ID_TRACER` int(11) DEFAULT NULL,
  `PERTANYAAN_TRACER` varchar(255) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_pkg`
--

CREATE TABLE `mst_pkg` (
  `ID_MST_PKG` int(11) NOT NULL,
  `NAMA_KOMPETENSI_PKG` varchar(255) DEFAULT NULL,
  `JENIS_KOMPETENSI_PKG` varchar(255) DEFAULT NULL,
  `BOBOT_KOMPETENSI_PKG` float DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_program_kerja`
--

CREATE TABLE `mst_program_kerja` (
  `ID_PROGRAM_KERJA` int(11) NOT NULL,
  `ID_TA_ANGGARAN` int(11) DEFAULT NULL,
  `ID_UNIT` int(11) DEFAULT NULL,
  `ID_TAN` int(11) DEFAULT NULL,
  `ID_MASTER_COA` int(11) DEFAULT NULL,
  `ID_KEGIATAN` int(11) DEFAULT NULL,
  `NOMINAL` double DEFAULT NULL,
  `INDIKATOR` varchar(100) DEFAULT NULL,
  `SASARAN` varchar(100) DEFAULT NULL,
  `WAKTU_AWAL` datetime DEFAULT NULL,
  `WAKTU_AKHIR` datetime DEFAULT NULL,
  `KELUARAN_PROGKER` varchar(100) DEFAULT NULL,
  `PROGRAM_KERJA` varchar(255) DEFAULT NULL,
  `NIP_PENANGGUNG_JAWAB` varchar(20) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_prota_prosem`
--

CREATE TABLE `mst_prota_prosem` (
  `ID_PROTA_PROSEM` int(11) NOT NULL,
  `ID_ATP` int(11) DEFAULT NULL,
  `KODE_MAPEL` char(10) DEFAULT NULL,
  `POKOK_MATERI` varchar(100) DEFAULT NULL,
  `ALOKASI_JP` float DEFAULT NULL,
  `ALOKASI_TA` varchar(10) DEFAULT NULL,
  `ALOKASI_SEMESTER` varchar(10) DEFAULT NULL,
  `ALOKASI_BULAN` varchar(100) DEFAULT NULL,
  `ALOKASI_MINGGU` int(11) DEFAULT NULL,
  `NIP_VALIDATOR_PROTA_PROSEM` varchar(20) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_ruang`
--

CREATE TABLE `mst_ruang` (
  `ID_RUANG` int(11) NOT NULL,
  `NAMA_RUANG` varchar(20) DEFAULT NULL,
  `LUAS` int(11) DEFAULT NULL,
  `KAPASITAS` int(11) DEFAULT NULL,
  `KONDISI_RUANGAN` varchar(255) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_si`
--

CREATE TABLE `mst_si` (
  `ID_SI` int(11) NOT NULL,
  `NAMA_SI` varchar(25) DEFAULT NULL,
  `DESKRIPSI_SI` varchar(100) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_siswa`
--

CREATE TABLE `mst_siswa` (
  `ID_SISWA_TETAP` int(11) NOT NULL,
  `ID_PENDAFTARAN` int(11) DEFAULT NULL,
  `KODE_TA` int(11) DEFAULT NULL,
  `KODE_CALON_SISWA` char(20) DEFAULT NULL,
  `NISN_SISWA` char(10) DEFAULT NULL,
  `NAMA_SISWA_TETAP` varchar(100) DEFAULT NULL,
  `TGL_LAHIR_SISWA` datetime DEFAULT NULL,
  `TEMPAT_LAHIR_SISWA` varchar(100) DEFAULT NULL,
  `GENDER_SISWA` char(10) DEFAULT NULL,
  `GOLDAR_SISWA` char(10) DEFAULT NULL,
  `NO_HP_SISWA` char(20) DEFAULT NULL,
  `ALAMAT_JALAN_SISWA` varchar(100) DEFAULT NULL,
  `RT_SISWA` char(3) DEFAULT NULL,
  `RW_SISWA` char(3) DEFAULT NULL,
  `KELURAHAN_SISWA` varchar(50) DEFAULT NULL,
  `KECAMATAN_SISWA` varchar(50) DEFAULT NULL,
  `KOTA_KAB_SISWA` varchar(50) DEFAULT NULL,
  `PROVINSI_SISWA` varchar(50) DEFAULT NULL,
  `KODE_POS_SISWA` char(6) DEFAULT NULL,
  `NIK_SISWA` char(20) DEFAULT NULL,
  `TAHUN_LULUS` varchar(4) DEFAULT NULL,
  `PASSWORD_SISWA` varchar(255) DEFAULT NULL,
  `NAMA_AYAH_SISWA` varchar(255) DEFAULT NULL,
  `NAMA_IBU_SISWA` varchar(255) DEFAULT NULL,
  `NAMA_WALI_SISWA` varchar(255) DEFAULT NULL,
  `PEKERJAAN_AYAH_SISWA` varchar(255) DEFAULT NULL,
  `PEKERJAAN_IBU_SISWA` varchar(255) DEFAULT NULL,
  `PEKERJAAN_WALI_SISWA` varchar(255) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_si_menu`
--

CREATE TABLE `mst_si_menu` (
  `ID_SI_ROLE_MENU` int(11) NOT NULL,
  `ID_SI` int(11) DEFAULT NULL,
  `NAMA_MENU` varchar(25) DEFAULT NULL,
  `DESKRIPSI_MENU` varchar(100) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_tingkat`
--

CREATE TABLE `mst_tingkat` (
  `ID_TINGKAT` int(11) NOT NULL,
  `NAMA_TINGKATAN` varchar(100) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_tujuan_pembelajaran`
--

CREATE TABLE `mst_tujuan_pembelajaran` (
  `ID_TUJUAN_PEMB` int(11) NOT NULL,
  `ID_CAP_PEMB` int(11) DEFAULT NULL,
  `DESKRIPSI_TUJUAN_PEMB` char(254) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mst_unit`
--

CREATE TABLE `mst_unit` (
  `ID_UNIT` int(11) NOT NULL,
  `NIP_KARYAWAN` varchar(20) NOT NULL,
  `KODE_UNIT` char(10) DEFAULT NULL,
  `NAMA_UNIT` char(30) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `nilai_kinerja_coffeeshop`
--

CREATE TABLE `nilai_kinerja_coffeeshop` (
  `ID_NILAI_KINERJA` int(11) NOT NULL,
  `ID_SISWA_TETAP` int(11) DEFAULT NULL,
  `ID_JADWAL_COFFEESHOP` int(11) DEFAULT NULL,
  `KET_KINERJA` varchar(255) DEFAULT NULL,
  `NILAI_KINERJA` float DEFAULT NULL,
  `NIP_VALIDATOR_KOORDINATOR` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pendaf_pkl`
--

CREATE TABLE `pendaf_pkl` (
  `ID_PENDAF_PKL` int(11) NOT NULL,
  `KODE_TA` int(11) DEFAULT NULL,
  `TGL_MULAI_PKL` datetime DEFAULT NULL,
  `TGL_SELESAI_PKL` datetime DEFAULT NULL,
  `STATUS_PKL` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pkl_siswa`
--

CREATE TABLE `pkl_siswa` (
  `ID_PKL_SISWA` int(11) NOT NULL,
  `ID_PENDAF_PKL` int(11) DEFAULT NULL,
  `ID_SISWA_TETAP` int(11) DEFAULT NULL,
  `ID_MITRA_PKL` int(11) DEFAULT NULL,
  `NIP_KARYAWAN` varchar(20) DEFAULT NULL,
  `STATUS_PKL` varchar(100) DEFAULT NULL,
  `NILAI_PKL` float DEFAULT NULL,
  `JUDUL_LAPORAN_PKL` varchar(100) DEFAULT NULL,
  `LINK_LAPORAN_PKL` varchar(255) DEFAULT NULL,
  `LINK_GAMBAR_MAP` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `presensi_siswa`
--

CREATE TABLE `presensi_siswa` (
  `ID_PRESENSI_SISWA` int(11) NOT NULL,
  `ID_TR_JADWAL` int(11) DEFAULT NULL,
  `ID_SISWA_KELAS` int(11) DEFAULT NULL,
  `STATUS_PRESENSI_SISWA` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `prestasi_calon_siswa`
--

CREATE TABLE `prestasi_calon_siswa` (
  `ID_PRESTASI_CALON` int(11) NOT NULL,
  `KODE_CALON` char(20) DEFAULT NULL,
  `JENIS_PRESTASI` varchar(100) DEFAULT NULL,
  `NAMA_PRESTASI` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `promo`
--

CREATE TABLE `promo` (
  `ID_PROMO` int(11) NOT NULL,
  `NAMA_PROMO` varchar(100) DEFAULT NULL,
  `HARGA_PROMO` double DEFAULT NULL,
  `STATUS_PROMO` varchar(100) DEFAULT NULL,
  `TGL_MULAI_PROMO` datetime DEFAULT NULL,
  `TGL_SELESAI_PROMO` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `rapor_integritas`
--

CREATE TABLE `rapor_integritas` (
  `ID_R_INTEGRITAS` int(11) NOT NULL,
  `ID_REF_INTEGRITAS` int(11) DEFAULT NULL,
  `ID_SISWA_TETAP` int(11) DEFAULT NULL,
  `NILAI_INTEGRITAS` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_integritas`
--

CREATE TABLE `ref_integritas` (
  `ID_REF_INTEGRITAS` int(11) NOT NULL,
  `REF_ID_REF_INTEGRITAS` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_jabatan_str`
--

CREATE TABLE `ref_jabatan_str` (
  `ID_JABATAN` int(11) NOT NULL,
  `DESKRIPSI_JABATAN` varchar(100) DEFAULT NULL,
  `IS_VALID_JABATAN` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_jalur_pendaftaran`
--

CREATE TABLE `ref_jalur_pendaftaran` (
  `ID_JALUR_PENDAFTARAN` int(11) NOT NULL,
  `NAMA_JALUR` varchar(100) DEFAULT NULL,
  `TGL_MULAI_JALUR` datetime DEFAULT NULL,
  `TGL_SELESAI_JALUR` datetime DEFAULT NULL,
  `KETERANGAN_JALUR` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_jenis_pembayaran`
--

CREATE TABLE `ref_jenis_pembayaran` (
  `ID_JENIS_PEMBAYARAN` int(11) NOT NULL,
  `DESKRIPSI_JENIS_PEMBAYARAN` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_jenis_tarif`
--

CREATE TABLE `ref_jenis_tarif` (
  `ID_JENIS_TARIF` int(11) NOT NULL,
  `DESKRIPSI_JENIS_TARIF` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_kategori_barang`
--

CREATE TABLE `ref_kategori_barang` (
  `ID_KAT_BARANG` int(11) NOT NULL,
  `NAMA_KAT_BARANG` varchar(100) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_kecamatan`
--

CREATE TABLE `ref_kecamatan` (
  `ID_KECAMATAN` int(11) NOT NULL,
  `ID_KOTA_KAB` int(11) DEFAULT NULL,
  `NAMA_KEC` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_kelurahan`
--

CREATE TABLE `ref_kelurahan` (
  `ID_KELURAHAN` int(11) NOT NULL,
  `ID_KECAMATAN` int(11) DEFAULT NULL,
  `NAMA_KEL` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_koleksi`
--

CREATE TABLE `ref_koleksi` (
  `ID_REF_KOLEKSI` int(11) NOT NULL,
  `NO_KATEGORI_BUKU` varchar(10) DEFAULT NULL,
  `DESKRIPSI_KATEGORI` varchar(255) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_konsentrasi_keahlian`
--

CREATE TABLE `ref_konsentrasi_keahlian` (
  `ID_KONSENTRASI_KEAHLIAN` int(11) NOT NULL,
  `ID_PROG_KEAHLIAN` int(11) DEFAULT NULL,
  `NAMA_KONSENTRASI_KEAHLIAN` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_kota_kab`
--

CREATE TABLE `ref_kota_kab` (
  `ID_KOTA_KAB` int(11) NOT NULL,
  `ID_PROVINSI` int(11) DEFAULT NULL,
  `NAMA_KOTA_KAB` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_pelanggaran`
--

CREATE TABLE `ref_pelanggaran` (
  `ID_REF_PELANGGARAN` int(11) NOT NULL,
  `NAMA_PELANGGARAN` varchar(255) DEFAULT NULL,
  `JENIS_PELANGGARAN` varchar(255) DEFAULT NULL,
  `POIN_PELANGGARAN` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_pembelian`
--

CREATE TABLE `ref_pembelian` (
  `ID_REF_PEMBELIAN` int(11) NOT NULL,
  `DESKRIPSI_PEMBELIAN` varchar(255) DEFAULT NULL,
  `KODE_COA` char(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_penerimaan`
--

CREATE TABLE `ref_penerimaan` (
  `ID_REF_PENERIMAAN` int(11) NOT NULL,
  `REF_ID_REF_PENERIMAAN` int(11) DEFAULT NULL,
  `DESKRIPSI_REF_PENERIMAAN` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_pm`
--

CREATE TABLE `ref_pm` (
  `ID_REF_PM` int(11) NOT NULL,
  `REF_ID_REF_PM` int(11) DEFAULT NULL,
  `NAMA_PM` char(25) DEFAULT NULL,
  `DESKRIPSI_PM` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_prestasi`
--

CREATE TABLE `ref_prestasi` (
  `ID_REF_PRESTASI` int(11) NOT NULL,
  `NAMA_PRESTASI` varchar(255) DEFAULT NULL,
  `JENIS_PRESTASI` varchar(100) DEFAULT NULL,
  `POIN_PRESTASI` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_program_keahlian`
--

CREATE TABLE `ref_program_keahlian` (
  `ID_PROG_KEAHLIAN` int(11) NOT NULL,
  `ID_KURIKULUM` int(11) DEFAULT NULL,
  `NAMA_PROG_KEAHLIAN` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_provinsi`
--

CREATE TABLE `ref_provinsi` (
  `ID_PROVINSI` int(11) NOT NULL,
  `NAMA_PROV` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_sumber_dana`
--

CREATE TABLE `ref_sumber_dana` (
  `ID_REF_DANA` int(11) NOT NULL,
  `REF_ID_REF_DANA` int(11) DEFAULT NULL,
  `DESKRIPSI_SUMBER_DANA` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_ta`
--

CREATE TABLE `ref_ta` (
  `KODE_TA` int(11) NOT NULL,
  `TA` varchar(10) DEFAULT NULL,
  `SEMESTER` varchar(10) DEFAULT NULL,
  `IS_CURRENT` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_tahun_anggaran`
--

CREATE TABLE `ref_tahun_anggaran` (
  `ID_TA_ANGGARAN` int(11) NOT NULL,
  `IS_CURRENT` tinyint(1) DEFAULT NULL,
  `DESKRIPSI_TAHUN_ANGGARAN` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_tan`
--

CREATE TABLE `ref_tan` (
  `ID_TAN` int(11) NOT NULL,
  `TAHUN` char(4) DEFAULT NULL,
  `IS_CURRENT` tinyint(1) DEFAULT NULL,
  `DESKRIPSI_TAN` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ref_tarif`
--

CREATE TABLE `ref_tarif` (
  `ID_REF_TARIF` int(11) NOT NULL,
  `ID_JENIS_TARIF` int(11) DEFAULT NULL,
  `ID_TA_ANGGARAN` int(11) DEFAULT NULL,
  `DESKRIPSI_TARIF` varchar(100) DEFAULT NULL,
  `NOMINAL` double DEFAULT NULL,
  `TGL_PENETAPAN` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `role_coffeeshop`
--

CREATE TABLE `role_coffeeshop` (
  `ID_ROLE_COFFEESHOP` int(11) NOT NULL,
  `NAMA_ROLE_COFFEESHOP` varchar(100) DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa_kelas`
--

CREATE TABLE `siswa_kelas` (
  `ID_SISWA_KELAS` int(11) NOT NULL,
  `ID_SISWA_TETAP` int(11) DEFAULT NULL,
  `ID_KELAS` int(11) DEFAULT NULL,
  `KODE_TA` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `stok_menu`
--

CREATE TABLE `stok_menu` (
  `ID_STOK_MENU` int(11) NOT NULL,
  `ID_MENU_COFFEESHOP` int(11) DEFAULT NULL,
  `TGL_STOK_MENU` datetime DEFAULT NULL,
  `JML_STOK_MENU` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tagihan_siswa`
--

CREATE TABLE `tagihan_siswa` (
  `ID_TAGIHAN_SISWA` int(11) NOT NULL,
  `ID_SISWA_TETAP` int(11) DEFAULT NULL,
  `ID_JENIS_PEMBAYARAN` int(11) DEFAULT NULL,
  `BULAN_TAGIHAN_SISWA` varchar(25) DEFAULT NULL,
  `TAHUN_TAGIHAN_SISWA` varchar(4) DEFAULT NULL,
  `JUMLAH_TAGIHAN_SISWA` double DEFAULT NULL,
  `STATUS_TAGIHAN_SISWA` varchar(100) DEFAULT NULL,
  `DUEDATETIME_TAGIHAN_SISWA` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_cicilan`
--

CREATE TABLE `tr_cicilan` (
  `ID_TR_CICILAN` int(11) NOT NULL,
  `ID_PEMBAYARAN` int(11) DEFAULT NULL,
  `TGL_CICILAN` datetime DEFAULT NULL,
  `JUMLAH_CICILAN` double DEFAULT NULL,
  `CICILAN_KE` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_evaluasi_mandiri`
--

CREATE TABLE `tr_evaluasi_mandiri` (
  `ID_TR_EVALUASI_MANDIRI` int(11) NOT NULL,
  `NIP_KARYAWAN` varchar(20) DEFAULT NULL,
  `TGL_EVALUASI_MANDIRI` datetime DEFAULT NULL,
  `NIP_VALIDATOR_EVALUASI_MANDIRI` varchar(20) DEFAULT NULL,
  `STATUS_EVAL_MANDIRI` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_ijin_cuti`
--

CREATE TABLE `tr_ijin_cuti` (
  `ID_TR_IC` int(11) NOT NULL,
  `NIP_KARYAWAN` varchar(20) DEFAULT NULL,
  `TGL_AWAL` datetime DEFAULT NULL,
  `TGL_SELESAI` datetime DEFAULT NULL,
  `KETERANGAN_IJIN_CUTI` varchar(255) DEFAULT NULL,
  `LINK_BUKTI_IJIN_CUTI` varchar(255) DEFAULT NULL,
  `STATUS_IJIN_CUTI` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_jabatan`
--

CREATE TABLE `tr_jabatan` (
  `ID_TR_JABATAN` int(11) NOT NULL,
  `ID_JABATAN` int(11) DEFAULT NULL,
  `NIP_KARYAWAN` varchar(20) DEFAULT NULL,
  `TGL_MULAI_JABATAN` datetime DEFAULT NULL,
  `TGL_SELESAI_JABATAN` datetime DEFAULT NULL,
  `NO_SK_JABATAN` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_jadwal`
--

CREATE TABLE `tr_jadwal` (
  `ID_TR_JADWAL` int(11) NOT NULL,
  `NIP_KARYAWAN` varchar(20) DEFAULT NULL,
  `KODE_MAPEL` char(10) DEFAULT NULL,
  `ID_KELAS` int(11) DEFAULT NULL,
  `HARI_JADWAL` varchar(10) DEFAULT NULL,
  `TGL_JADWAL` datetime DEFAULT NULL,
  `RUANGAN_MAPEL` varchar(100) DEFAULT NULL,
  `JAM_MULAI_MAPEL` time DEFAULT NULL,
  `JAM_SELESAI_MAPEL` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_jurnal_karyawan`
--

CREATE TABLE `tr_jurnal_karyawan` (
  `ID_TR_JURNAL_KARYAWAN` int(11) NOT NULL,
  `NIP_KARYAWAN` varchar(20) DEFAULT NULL,
  `KETUGASAN_KARYAWAN` varchar(255) DEFAULT NULL,
  `MINGGU_KARYAWAN` varchar(255) DEFAULT NULL,
  `TGL_PENYERAHAN_KARYAWAN` datetime DEFAULT NULL,
  `NIP_VALIDATOR_KARYAWAN` varchar(20) DEFAULT NULL,
  `STATUS_J_KARYAWAN` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_jurnal_manajemen`
--

CREATE TABLE `tr_jurnal_manajemen` (
  `ID_JURNAL_MANAJEMEN` int(11) NOT NULL,
  `NIP_KARYAWAN` varchar(20) DEFAULT NULL,
  `KETUGASAN_MANAJEMEN` varchar(255) DEFAULT NULL,
  `MINGGU_MANAJEMEN` varchar(255) DEFAULT NULL,
  `TGL_PENYERAHAN_MANAJEMEN` varchar(255) DEFAULT NULL,
  `NIP_VALIDATOR_MANAJEMEN` varchar(20) DEFAULT NULL,
  `STATUS_JURNAL_MANAJEMEN` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_jurnal_mengajar`
--

CREATE TABLE `tr_jurnal_mengajar` (
  `ID_JURNAL_MENGAJAR` int(11) NOT NULL,
  `NIP_KARYAWAN` varchar(20) DEFAULT NULL,
  `KETUGASAN_GURU` varchar(255) DEFAULT NULL,
  `MINGGU_KE` varchar(255) DEFAULT NULL,
  `TGL_PENYERAHAN` datetime DEFAULT NULL,
  `NIP_VALIDATOR_PENGAJARAN` varchar(20) DEFAULT NULL,
  `STATUS_JURNAL_MENGAJAR` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_jurnal_walikelas`
--

CREATE TABLE `tr_jurnal_walikelas` (
  `ID_JURNAL_WALI` int(11) NOT NULL,
  `NIP_KARYAWAN` varchar(20) DEFAULT NULL,
  `KETUGASAN_WALI` varchar(255) DEFAULT NULL,
  `MINGGU_WALI` varchar(255) DEFAULT NULL,
  `TGL_PENYERAHAN_WALI` varchar(255) DEFAULT NULL,
  `NIP_VALIDATOR_WALI` varchar(20) DEFAULT NULL,
  `STATUS_JURNAL_WALI` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_kunjungan_perpus`
--

CREATE TABLE `tr_kunjungan_perpus` (
  `ID_KUNJUNGAN` int(11) NOT NULL,
  `ID_SISWA_TETAP` int(11) DEFAULT NULL,
  `START_KUNJUNGAN` datetime DEFAULT NULL,
  `END_KUNJUNGAN` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_laporan_kerusakan`
--

CREATE TABLE `tr_laporan_kerusakan` (
  `ID_TR_LAPORAN` int(11) NOT NULL,
  `NIP_KARYAWAN` varchar(20) DEFAULT NULL,
  `TGL_LAPORAN_KERUSAKAN` datetime DEFAULT NULL,
  `KETERANGAN_LAPORAN` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_lesson_plan`
--

CREATE TABLE `tr_lesson_plan` (
  `ID_LESSON_PLAN` int(11) NOT NULL,
  `ID_ATP` int(11) DEFAULT NULL,
  `KODE_MAPEL` char(10) DEFAULT NULL,
  `ID_KELAS` int(11) DEFAULT NULL,
  `TGL_MULAI_LESSON_PLAN` datetime DEFAULT NULL,
  `TGL_SELESAI_LESSON_PLAN` datetime DEFAULT NULL,
  `MATERI_PELAJARAN` varchar(255) DEFAULT NULL,
  `STATUS_LESSON_PLAN` varchar(100) DEFAULT NULL,
  `NIP_VALIDATOR_LESSON_PLAN` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_pembayaran`
--

CREATE TABLE `tr_pembayaran` (
  `ID_PEMBAYARAN` int(11) NOT NULL,
  `ID_SISWA_TETAP` int(11) DEFAULT NULL,
  `KODE_TA` int(11) DEFAULT NULL,
  `ID_JENIS_PEMBAYARAN` int(11) DEFAULT NULL,
  `ID_TAGIHAN_SISWA` int(11) DEFAULT NULL,
  `REF_ID_JENIS_PEMBAYARAN` int(11) DEFAULT NULL,
  `TGL_BAYAR` datetime DEFAULT NULL,
  `JUMLAH_BAYAR` double DEFAULT NULL,
  `LINK_BUKTI_BAYAR` varchar(255) DEFAULT NULL,
  `NIP_VALIDATOR_PEMBAYARAN` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_pembelian_bahan_baku`
--

CREATE TABLE `tr_pembelian_bahan_baku` (
  `ID_TR_PEMBELIAN_BAHAN` int(11) NOT NULL,
  `ID_JADWAL_COFFEESHOP` int(11) DEFAULT NULL,
  `TGL_PEMBELIAN_BAHAN` datetime DEFAULT NULL,
  `TOTAL_PEMBELIAN` double DEFAULT NULL,
  `LINK_NOTA_PEMBELIAN` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_pembelian_inventaris`
--

CREATE TABLE `tr_pembelian_inventaris` (
  `ID_PEMBELIAN` int(11) NOT NULL,
  `ID_REF_PEMBELIAN` int(11) DEFAULT NULL,
  `LINK_NOTA_BELI_INV` varchar(255) DEFAULT NULL,
  `TGL_PESAN_INV` datetime DEFAULT NULL,
  `TGL_DATANG_INV` datetime DEFAULT NULL,
  `STATUS_PEMBELIAN` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_peminjaman`
--

CREATE TABLE `tr_peminjaman` (
  `ID_PEMINJAMAN` int(11) NOT NULL,
  `ID_SISWA_TETAP` int(11) DEFAULT NULL,
  `ID_CP_KOLEKSI` int(11) DEFAULT NULL,
  `NIP_KARYAWAN` varchar(20) DEFAULT NULL,
  `TGL_PINJAM` datetime DEFAULT NULL,
  `TGL_HARUS_KEMBALI` datetime DEFAULT NULL,
  `TGL_KEMBALI` datetime DEFAULT NULL,
  `STATUS_PEMINJAMAN` varchar(100) DEFAULT NULL,
  `KONDISI_BUKU` varchar(25) DEFAULT NULL,
  `KETERANGAN_PEMINJAMAN` varchar(255) DEFAULT NULL,
  `DENDA_PEMINJAMAN` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_peminjaman_inventaris`
--

CREATE TABLE `tr_peminjaman_inventaris` (
  `ID_TR_PEMINJAMAN_INV` int(11) NOT NULL,
  `NIP_KARYAWAN` varchar(20) DEFAULT NULL,
  `TGL_MULAI_PINJAM` datetime DEFAULT NULL,
  `TGL_SELESAI_PINJAM` datetime DEFAULT NULL,
  `STATUS_PEMINJAMAN_INV` varchar(100) DEFAULT NULL,
  `KETERANGAN_PEMINJAMAN_INV` varchar(255) DEFAULT NULL,
  `NIP_VALIDATOR_PEMINJAMAN` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_pemusnahan_buku`
--

CREATE TABLE `tr_pemusnahan_buku` (
  `ID_PEMUSNAHAN_BUKU` int(11) NOT NULL,
  `ID_CP_KOLEKSI` int(11) DEFAULT NULL,
  `KET_PEMUSNAHAN_BUKU` varchar(255) DEFAULT NULL,
  `TGL_PEMUSNAHAN_BUKU` datetime DEFAULT NULL,
  `IS_DELETE` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_pendaftaran`
--

CREATE TABLE `tr_pendaftaran` (
  `ID_PENDAFTARAN` int(11) NOT NULL,
  `KODE_CALON` char(20) DEFAULT NULL,
  `KODE_TA` int(11) DEFAULT NULL,
  `NO_PENDAFTARAN` varchar(20) DEFAULT NULL,
  `TGL_DAFTAR` datetime DEFAULT NULL,
  `BUKTI_BAYAR` varchar(255) DEFAULT NULL,
  `BAYAR_SPS` double DEFAULT NULL,
  `NILAI_BHS_INDO` float DEFAULT NULL,
  `NILAI_BHS_ING` float DEFAULT NULL,
  `NILAI_MTK` float DEFAULT NULL,
  `NILAI_IPA` float DEFAULT NULL,
  `UKURAN_BAJU` char(3) DEFAULT NULL,
  `PILIHAN_PRODI` varchar(100) DEFAULT NULL,
  `SUMBER_INFO` varchar(100) DEFAULT NULL,
  `ALASAN_DAFTAR` varchar(255) DEFAULT NULL,
  `ALASAN_PRODI` varchar(255) DEFAULT NULL,
  `HOBI` varchar(255) DEFAULT NULL,
  `CITA_CITA` varchar(255) DEFAULT NULL,
  `ORANG_DIHORMATI` varchar(100) DEFAULT NULL,
  `ORGANISASI_DIIKUTI` varchar(255) DEFAULT NULL,
  `JALUR_PENDAF` int(11) DEFAULT NULL,
  `STATUS_PENDAF` varchar(255) DEFAULT NULL,
  `STATUS_VERIF_BAYAR` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_penempatan_inventaris`
--

CREATE TABLE `tr_penempatan_inventaris` (
  `ID_PENEMPATAN` int(11) NOT NULL,
  `ID_INVENTARIS` int(11) DEFAULT NULL,
  `ID_RUANG` int(11) DEFAULT NULL,
  `TGL_MULAI_PENEMPATAN` datetime DEFAULT NULL,
  `TGL_SELESAI_PENEMPATAN` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_penerimaan`
--

CREATE TABLE `tr_penerimaan` (
  `ID_TR_PENERIMAAN` int(11) NOT NULL,
  `ID_REF_PENERIMAAN` int(11) DEFAULT NULL,
  `ID_REF_DANA` int(11) DEFAULT NULL,
  `DESKRIPSI_TR_PENERIMAAN` varchar(100) DEFAULT NULL,
  `TANGGAL_TR_PENERIMAAN` datetime DEFAULT NULL,
  `JUMLAH_TR_PENERIMAAN` double DEFAULT NULL,
  `NIP_PENERIMA` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_pengeluaran_coffeeshop`
--

CREATE TABLE `tr_pengeluaran_coffeeshop` (
  `ID_TR_PENGELUARAN` int(11) NOT NULL,
  `TGL_TR_PENGELUARAN` datetime DEFAULT NULL,
  `TOTAL_PENGELUARAN` double DEFAULT NULL,
  `KET_PENGELUARAN` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_penghapusan_inventaris`
--

CREATE TABLE `tr_penghapusan_inventaris` (
  `ID_PENGHAPUSAN_INV` int(11) NOT NULL,
  `ID_INVENTARIS` int(11) DEFAULT NULL,
  `TGL_PENGHAPUSAN_INV` datetime DEFAULT NULL,
  `KET_PENGHAPUSAN_INV` varchar(255) DEFAULT NULL,
  `NOMINAL_PENJUALAN` double DEFAULT NULL,
  `TGL_PENJUALAN_INV` datetime DEFAULT NULL,
  `NIP_VALIDATOR_PENGHAPUSAN` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_penjualan_coffeeshop`
--

CREATE TABLE `tr_penjualan_coffeeshop` (
  `ID_TR_PENJUALAN` int(11) NOT NULL,
  `ID_JADWAL_COFFEESHOP` int(11) DEFAULT NULL,
  `ID_DISKON` int(11) DEFAULT NULL,
  `TGL_TR_PENJUALAN` datetime DEFAULT NULL,
  `NAMA_PEMBELI` varchar(25) DEFAULT NULL,
  `TGL_PEMESANAN` datetime DEFAULT NULL,
  `JENIS_PENJUALAN` varchar(100) DEFAULT NULL,
  `DP_PENJUALAN` double DEFAULT NULL,
  `METODE_BAYAR` varchar(100) DEFAULT NULL,
  `ALAMAT_PEMBELI` varchar(100) DEFAULT NULL,
  `TOTAL_PENJUALAN` double DEFAULT NULL,
  `POTONGAN_DISKON` double DEFAULT NULL,
  `STATUS_TR_PENJUALAN` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_pkg`
--

CREATE TABLE `tr_pkg` (
  `ID_TR_PKG` int(11) NOT NULL,
  `NIP_KARYAWAN` varchar(20) DEFAULT NULL,
  `KODE_TA` int(11) DEFAULT NULL,
  `TGL_TR_PKG` datetime DEFAULT NULL,
  `NIP_EVALUATOR_PKG` varchar(20) DEFAULT NULL,
  `CATATAN_EVALUATOR` char(10) DEFAULT NULL,
  `NIP_VALIDATOR_PKG` varchar(20) DEFAULT NULL,
  `NILAI_AKHIR_PKG` float DEFAULT NULL,
  `STATUS_TR_PKG` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_pm`
--

CREATE TABLE `tr_pm` (
  `ID_PM` int(11) NOT NULL,
  `ID_PROGRAM_KERJA` int(11) DEFAULT NULL,
  `ID_REF_PM` int(11) DEFAULT NULL,
  `TGL_PM` datetime DEFAULT NULL,
  `DESKRIPSI_TR_PM` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_presensi_karyawan`
--

CREATE TABLE `tr_presensi_karyawan` (
  `ID_PRESENSI_KARYAWAN` int(11) NOT NULL,
  `NIP_KARYAWAN` varchar(20) DEFAULT NULL,
  `STATUS_PRESENSI_KARYAWAN` varchar(255) DEFAULT NULL,
  `WAKTU_MASUK` datetime DEFAULT NULL,
  `WAKTU_KELUAR` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_prestasi_pelanggaran_siswa`
--

CREATE TABLE `tr_prestasi_pelanggaran_siswa` (
  `ID_PRESTASI_PELANGGARAN_SISWA` int(11) NOT NULL,
  `KODE_TA` int(11) DEFAULT NULL,
  `ID_SISWA_TERCATAT` int(11) DEFAULT NULL,
  `NAMA_PRESTASI_SISWA` varchar(255) DEFAULT NULL,
  `POIN_PRESTASI_SISWA` int(11) DEFAULT NULL,
  `NAMA_PELANGGARAN_SISWA` varchar(255) DEFAULT NULL,
  `POIN_PELANGGARAN` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_prestasi_pelatihan_karyawan`
--

CREATE TABLE `tr_prestasi_pelatihan_karyawan` (
  `ID_PRESTASI_PELATIHAN` int(11) NOT NULL,
  `NIP_KARYAWAN` varchar(20) DEFAULT NULL,
  `JENIS_PRESTASI_PELATIHAN` varchar(100) DEFAULT NULL,
  `NAMA_PRETASI_PELATIHAN` varchar(100) DEFAULT NULL,
  `TEMPAT_PRESTASI_PELATIHAN` varchar(100) DEFAULT NULL,
  `TGL_PRESTASI_PELATIHAN` datetime DEFAULT NULL,
  `KET_PRESTASI_PELATIHAN` varchar(255) DEFAULT NULL,
  `TGL_LAPOR` datetime DEFAULT NULL,
  `STATUS_PRESTASI_PELATIHAN` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_rapor`
--

CREATE TABLE `tr_rapor` (
  `ID_TR_RAPOR` int(11) NOT NULL,
  `ID_SISWA_KELAS` int(11) DEFAULT NULL,
  `KODE_MAPEL` char(10) DEFAULT NULL,
  `NILAI_AKHIR_MAPEL` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_stock_opname`
--

CREATE TABLE `tr_stock_opname` (
  `ID_STOCK_OPNAME` int(11) NOT NULL,
  `ID_INVENTARIS` int(11) DEFAULT NULL,
  `TGL_STOCK_OPNAME` datetime DEFAULT NULL,
  `KONDISI_AKTUAL` varchar(255) DEFAULT NULL,
  `KONDISI_DI_SISTEM` varchar(255) DEFAULT NULL,
  `TINDAK_LANJUT` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_tracer`
--

CREATE TABLE `tr_tracer` (
  `ID_TRACER` int(11) NOT NULL,
  `ID_MST_PERTANYAAN` int(11) DEFAULT NULL,
  `ID_SISWA_TETAP` int(11) DEFAULT NULL,
  `JAWABAN_PERTANYAAN` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tr_wawancara`
--

CREATE TABLE `tr_wawancara` (
  `ID_WAWANCARA` int(11) NOT NULL,
  `ID_PENDAFTARAN` int(11) DEFAULT NULL,
  `NIP_KARYAWAN` varchar(20) DEFAULT NULL,
  `TGL_WAWANCARA` datetime DEFAULT NULL,
  `WAKTU_WAWANCARA` char(10) DEFAULT NULL,
  `TEMPAT_WAWANCARA` varchar(100) DEFAULT NULL,
  `HASIL_WAWANCARA` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `access_log`
--
ALTER TABLE `access_log`
  ADD PRIMARY KEY (`ID_ACCESS_LOG`),
  ADD UNIQUE KEY `ACCESS_LOG_PK` (`ID_ACCESS_LOG`);

--
-- Indeks untuk tabel `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`ID_ACTIVITY_LOG`),
  ADD UNIQUE KEY `ACTIVITY_LOG_PK` (`ID_ACTIVITY_LOG`),
  ADD KEY `RELATION_6979_FK` (`ID_ACCESS_LOG`);

--
-- Indeks untuk tabel `cp_koleksi`
--
ALTER TABLE `cp_koleksi`
  ADD PRIMARY KEY (`ID_CP_KOLEKSI`),
  ADD UNIQUE KEY `CP_KOLEKSI_PK` (`ID_CP_KOLEKSI`),
  ADD KEY `RELATION_1100_FK` (`ISBN`),
  ADD KEY `RELATION_2595_FK` (`ID_MST_LAPORAN`);

--
-- Indeks untuk tabel `diskon`
--
ALTER TABLE `diskon`
  ADD PRIMARY KEY (`ID_DISKON`),
  ADD UNIQUE KEY `DISKON_PK` (`ID_DISKON`);

--
-- Indeks untuk tabel `dokumen_calon_siswa`
--
ALTER TABLE `dokumen_calon_siswa`
  ADD PRIMARY KEY (`ID_DOKUMEN`),
  ADD UNIQUE KEY `DOKUMEN_CALON_SISWA_PK` (`ID_DOKUMEN`),
  ADD KEY `RELATION_2336_FK` (`ID_PENDAFTARAN`);

--
-- Indeks untuk tabel `dokumen_karyawan`
--
ALTER TABLE `dokumen_karyawan`
  ADD PRIMARY KEY (`ID_DOK_KARYAWAN`),
  ADD UNIQUE KEY `DOKUMEN_KARYAWAN_PK` (`ID_DOK_KARYAWAN`),
  ADD KEY `RELATION_2418_FK` (`NIP_KARYAWAN`);

--
-- Indeks untuk tabel `dokumen_prestasi_pelatihan`
--
ALTER TABLE `dokumen_prestasi_pelatihan`
  ADD PRIMARY KEY (`ID_DOK_PRESTASI_PELATIHAN`),
  ADD UNIQUE KEY `DOKUMEN_PRESTASI_PELATIHAN_PK` (`ID_DOK_PRESTASI_PELATIHAN`),
  ADD KEY `RELATION_7010_FK` (`ID_PRESTASI_PELATIHAN`);

--
-- Indeks untuk tabel `dtl_fpd`
--
ALTER TABLE `dtl_fpd`
  ADD PRIMARY KEY (`ID_DT_FPD`),
  ADD UNIQUE KEY `DTL_FPD_PK` (`ID_DT_FPD`),
  ADD KEY `RELATION_1753_FK` (`ID_FPD`),
  ADD KEY `RELATION_1761_FK` (`ID_DT_PROGKER`);

--
-- Indeks untuk tabel `dtl_program_kerja`
--
ALTER TABLE `dtl_program_kerja`
  ADD PRIMARY KEY (`ID_DT_PROGKER`),
  ADD UNIQUE KEY `DTL_PROGRAM_KERJA_PK` (`ID_DT_PROGKER`),
  ADD KEY `RELATION_1275_FK` (`ID_PROGRAM_KERJA`),
  ADD KEY `RELATION_1797_FK` (`ID_REF_DANA`);

--
-- Indeks untuk tabel `dt_evaluasi_mandiri`
--
ALTER TABLE `dt_evaluasi_mandiri`
  ADD PRIMARY KEY (`ID_DT_EVALUASI_MANDIRI`),
  ADD UNIQUE KEY `DT_EVALUASI_MANDIRI_PK` (`ID_DT_EVALUASI_MANDIRI`),
  ADD KEY `RELATION_2513_FK` (`ID_MST_EVALUASI_MANDIRI`),
  ADD KEY `RELATION_2517_FK` (`ID_TR_EVALUASI_MANDIRI`);

--
-- Indeks untuk tabel `dt_jurnal_harian_guru`
--
ALTER TABLE `dt_jurnal_harian_guru`
  ADD PRIMARY KEY (`ID_DT_JURNAL_GURU`),
  ADD UNIQUE KEY `DT_JURNAL_HARIAN_GURU_PK` (`ID_DT_JURNAL_GURU`),
  ADD KEY `RELATION_8765_FK` (`ID_JURNAL_MENGAJAR`),
  ADD KEY `RELATION_8766_FK` (`ID_LESSON_PLAN`);

--
-- Indeks untuk tabel `dt_jurnal_karyawan`
--
ALTER TABLE `dt_jurnal_karyawan`
  ADD PRIMARY KEY (`ID_DT_JURNAL_KARYAWAN`),
  ADD UNIQUE KEY `DT_JURNAL_KARYAWAN_PK` (`ID_DT_JURNAL_KARYAWAN`),
  ADD KEY `RELATION_8825_FK` (`ID_TR_JURNAL_KARYAWAN`);

--
-- Indeks untuk tabel `dt_jurnal_manajemen`
--
ALTER TABLE `dt_jurnal_manajemen`
  ADD PRIMARY KEY (`ID_DT_JURNAL_MANAJEMEN`),
  ADD UNIQUE KEY `DT_JURNAL_MANAJEMEN_PK` (`ID_DT_JURNAL_MANAJEMEN`),
  ADD KEY `RELATION_8796_FK` (`ID_JURNAL_MANAJEMEN`);

--
-- Indeks untuk tabel `dt_jurnal_walikelas`
--
ALTER TABLE `dt_jurnal_walikelas`
  ADD PRIMARY KEY (`ID_DT_JURNAL_WALI`),
  ADD UNIQUE KEY `DT_JURNAL_WALIKELAS_PK` (`ID_DT_JURNAL_WALI`),
  ADD KEY `RELATION_8810_FK` (`ID_JURNAL_WALI`);

--
-- Indeks untuk tabel `dt_nilai`
--
ALTER TABLE `dt_nilai`
  ADD PRIMARY KEY (`ID_DT_NILAI`),
  ADD UNIQUE KEY `DT_NILAI_PK` (`ID_DT_NILAI`),
  ADD KEY `RELATION_4276_FK` (`ID_SISWA_KELAS`),
  ADD KEY `RELATION_4277_FK` (`KODE_MAPEL`);

--
-- Indeks untuk tabel `dt_pembelian_bahan_baku`
--
ALTER TABLE `dt_pembelian_bahan_baku`
  ADD PRIMARY KEY (`ID_DT_PEMBELIAN_BAHAN`),
  ADD UNIQUE KEY `DT_PEMBELIAN_BAHAN_BAKU_PK` (`ID_DT_PEMBELIAN_BAHAN`),
  ADD KEY `RELATION_3425_FK` (`ID_BAHAN_BAKU`),
  ADD KEY `RELATION_3426_FK` (`ID_TR_PEMBELIAN_BAHAN`);

--
-- Indeks untuk tabel `dt_peminjaman_inventaris`
--
ALTER TABLE `dt_peminjaman_inventaris`
  ADD PRIMARY KEY (`ID_DT_PINJAM_INV`),
  ADD UNIQUE KEY `DT_PEMINJAMAN_INVENTARIS_PK` (`ID_DT_PINJAM_INV`),
  ADD KEY `RELATION_5155_FK` (`ID_TR_PEMINJAMAN_INV`),
  ADD KEY `RELATION_5156_FK` (`ID_INVENTARIS`),
  ADD KEY `RELATION_6920_FK` (`ID_RUANG`);

--
-- Indeks untuk tabel `dt_pengeluaran_coffeeshop`
--
ALTER TABLE `dt_pengeluaran_coffeeshop`
  ADD PRIMARY KEY (`ID_DT_PENGELUARAN`),
  ADD UNIQUE KEY `DT_PENGELUARAN_COFFEESHOP_PK` (`ID_DT_PENGELUARAN`),
  ADD KEY `RELATION_6932_FK` (`ID_TR_PENGELUARAN`);

--
-- Indeks untuk tabel `dt_penjualan`
--
ALTER TABLE `dt_penjualan`
  ADD PRIMARY KEY (`ID_DT_PENJUALAN`),
  ADD UNIQUE KEY `DT_PENJUALAN_PK` (`ID_DT_PENJUALAN`),
  ADD KEY `RELATION_105_FK` (`ID_TR_PENJUALAN`),
  ADD KEY `RELATION_104_FK` (`ID_MENU_COFFEESHOP`),
  ADD KEY `RELATION_6922_FK` (`ID_PROMO`);

--
-- Indeks untuk tabel `dt_promo`
--
ALTER TABLE `dt_promo`
  ADD PRIMARY KEY (`ID_DT_PROMO`),
  ADD UNIQUE KEY `DT_PROMO_PK` (`ID_DT_PROMO`),
  ADD KEY `RELATION_3386_FK` (`ID_PROMO`),
  ADD KEY `RELATION_3387_FK` (`ID_MENU_COFFEESHOP`);

--
-- Indeks untuk tabel `dt_resep`
--
ALTER TABLE `dt_resep`
  ADD PRIMARY KEY (`ID_DT_RESEP`),
  ADD UNIQUE KEY `DT_RESEP_PK` (`ID_DT_RESEP`),
  ADD KEY `RELATION_86_FK` (`ID_BAHAN_BAKU`),
  ADD KEY `RELATION_85_FK` (`ID_MENU_COFFEESHOP`);

--
-- Indeks untuk tabel `dt_tr_pkg`
--
ALTER TABLE `dt_tr_pkg`
  ADD PRIMARY KEY (`ID_DT_TR_PKG`),
  ADD UNIQUE KEY `DT_TR_PKG_PK` (`ID_DT_TR_PKG`),
  ADD KEY `RELATION_2557_FK` (`ID_TR_PKG`),
  ADD KEY `RELATION_2558_FK` (`ID_MST_PKG`);

--
-- Indeks untuk tabel `fpd_anggaran`
--
ALTER TABLE `fpd_anggaran`
  ADD PRIMARY KEY (`ID_FPD`),
  ADD UNIQUE KEY `FPD_ANGGARAN_PK` (`ID_FPD`),
  ADD KEY `RELATION_1284_FK` (`ID_PROGRAM_KERJA`);

--
-- Indeks untuk tabel `guru_mapel`
--
ALTER TABLE `guru_mapel`
  ADD PRIMARY KEY (`ID_GURU_MAPEL`),
  ADD UNIQUE KEY `GURU_MAPEL_PK` (`ID_GURU_MAPEL`),
  ADD KEY `RELATION_477_FK` (`NIP_KARYAWAN`),
  ADD KEY `RELATION_478_FK` (`KODE_MAPEL`);

--
-- Indeks untuk tabel `hst_kelas`
--
ALTER TABLE `hst_kelas`
  ADD PRIMARY KEY (`ID_HST_KELAS`),
  ADD UNIQUE KEY `HST_KELAS_PK` (`ID_HST_KELAS`),
  ADD KEY `RELATION_433_FK` (`ID_SISWA_TETAP`),
  ADD KEY `RELATION_434_FK` (`KODE_TA`);

--
-- Indeks untuk tabel `inventaris_barang_coffeeshop`
--
ALTER TABLE `inventaris_barang_coffeeshop`
  ADD PRIMARY KEY (`ID_INVENTARIS_COFFEESHOP`),
  ADD UNIQUE KEY `INVENTARIS_BARANG_COFFEESHOP_P` (`ID_INVENTARIS_COFFEESHOP`);

--
-- Indeks untuk tabel `jabatan_menu`
--
ALTER TABLE `jabatan_menu`
  ADD PRIMARY KEY (`ID_HAK_AKSES`),
  ADD UNIQUE KEY `JABATAN_MENU_PK` (`ID_HAK_AKSES`),
  ADD KEY `RELATION_8842_FK` (`ID_SI_ROLE_MENU`),
  ADD KEY `RELATION_8843_FK` (`ID_JABATAN`);

--
-- Indeks untuk tabel `jadwal_coffeeshop`
--
ALTER TABLE `jadwal_coffeeshop`
  ADD PRIMARY KEY (`ID_JADWAL_COFFEESHOP`),
  ADD UNIQUE KEY `JADWAL_COFFEESHOP_PK` (`ID_JADWAL_COFFEESHOP`),
  ADD KEY `RELATION_136_FK` (`ID_ROLE_COFFEESHOP`),
  ADD KEY `RELATION_3379_FK` (`ID_SISWA_TETAP`),
  ADD KEY `RELATION_3380_FK` (`NIP_KARYAWAN`),
  ADD KEY `RELATION_6921_FK2` (`ID_NILAI_KINERJA`);

--
-- Indeks untuk tabel `keranjang_coffeeshop`
--
ALTER TABLE `keranjang_coffeeshop`
  ADD PRIMARY KEY (`ID_KERANJANG`),
  ADD UNIQUE KEY `KERANJANG_COFFEESHOP_PK` (`ID_KERANJANG`),
  ADD KEY `RELATION_8883_FK` (`ID_MENU_COFFEESHOP`);

--
-- Indeks untuk tabel `log_barang_coffeeshop`
--
ALTER TABLE `log_barang_coffeeshop`
  ADD PRIMARY KEY (`ID_LOG_BARANG_COFFEESHOP`),
  ADD UNIQUE KEY `LOG_BARANG_COFFEESHOP_PK` (`ID_LOG_BARANG_COFFEESHOP`),
  ADD KEY `RELATION_552_FK` (`ID_INVENTARIS_COFFEESHOP`);

--
-- Indeks untuk tabel `menu_coffeeshop`
--
ALTER TABLE `menu_coffeeshop`
  ADD PRIMARY KEY (`ID_MENU_COFFEESHOP`),
  ADD UNIQUE KEY `MENU_COFFEESHOP_PK` (`ID_MENU_COFFEESHOP`);

--
-- Indeks untuk tabel `mitra_pkl`
--
ALTER TABLE `mitra_pkl`
  ADD PRIMARY KEY (`ID_MITRA_PKL`),
  ADD UNIQUE KEY `MITRA_PKL_PK` (`ID_MITRA_PKL`);

--
-- Indeks untuk tabel `modul_ajar`
--
ALTER TABLE `modul_ajar`
  ADD PRIMARY KEY (`ID_MODUL_AJAR`),
  ADD UNIQUE KEY `MODUL_AJAR_PK` (`ID_MODUL_AJAR`),
  ADD KEY `RELATION_6028_FK` (`ID_KKTP`);

--
-- Indeks untuk tabel `mst_arah_tujuan_pembelajaran`
--
ALTER TABLE `mst_arah_tujuan_pembelajaran`
  ADD PRIMARY KEY (`ID_ATP`),
  ADD UNIQUE KEY `MST_ARAH_TUJUAN_PEMBELAJARAN_P` (`ID_ATP`),
  ADD KEY `RELATION_4315_FK` (`ID_TUJUAN_PEMB`),
  ADD KEY `RELATION_6000_FK` (`ID_GURU_MAPEL`);

--
-- Indeks untuk tabel `mst_bahan_baku`
--
ALTER TABLE `mst_bahan_baku`
  ADD PRIMARY KEY (`ID_BAHAN_BAKU`),
  ADD UNIQUE KEY `MST_BAHAN_BAKU_PK` (`ID_BAHAN_BAKU`);

--
-- Indeks untuk tabel `mst_calon_siswa`
--
ALTER TABLE `mst_calon_siswa`
  ADD PRIMARY KEY (`KODE_CALON`),
  ADD UNIQUE KEY `MST_CALON_SISWA_PK` (`KODE_CALON`),
  ADD KEY `RELATION_94_FK` (`KODE_TA`);

--
-- Indeks untuk tabel `mst_capaian_pembelajaran`
--
ALTER TABLE `mst_capaian_pembelajaran`
  ADD PRIMARY KEY (`ID_CAP_PEMB`),
  ADD UNIQUE KEY `MST_CAPAIAN_PEMBELAJARAN_PK` (`ID_CAP_PEMB`);

--
-- Indeks untuk tabel `mst_coa`
--
ALTER TABLE `mst_coa`
  ADD PRIMARY KEY (`ID_MASTER_COA`),
  ADD UNIQUE KEY `MST_COA_PK` (`ID_MASTER_COA`),
  ADD KEY `RELATION_1251_FK` (`MST_ID_MASTER_COA`);

--
-- Indeks untuk tabel `mst_evaluasi_mandiri`
--
ALTER TABLE `mst_evaluasi_mandiri`
  ADD PRIMARY KEY (`ID_MST_EVALUASI_MANDIRI`),
  ADD UNIQUE KEY `MST_EVALUASI_MANDIRI_PK` (`ID_MST_EVALUASI_MANDIRI`);

--
-- Indeks untuk tabel `mst_inventaris`
--
ALTER TABLE `mst_inventaris`
  ADD PRIMARY KEY (`ID_INVENTARIS`),
  ADD UNIQUE KEY `MST_INVENTARIS_PK` (`ID_INVENTARIS`),
  ADD KEY `RELATION_1156_FK` (`ID_KAT_BARANG`),
  ADD KEY `RELATION_1199_FK` (`ID_PEMBELIAN`),
  ADD KEY `RELATION_5167_FK` (`ID_TR_LAPORAN`);

--
-- Indeks untuk tabel `mst_karyawan`
--
ALTER TABLE `mst_karyawan`
  ADD PRIMARY KEY (`NIP_KARYAWAN`),
  ADD UNIQUE KEY `MST_KARYAWAN_PK` (`NIP_KARYAWAN`),
  ADD KEY `RELATION_2400_FK2` (`ID_UNIT`);

--
-- Indeks untuk tabel `mst_kegiatan`
--
ALTER TABLE `mst_kegiatan`
  ADD PRIMARY KEY (`ID_KEGIATAN`),
  ADD UNIQUE KEY `MST_KEGIATAN_PK` (`ID_KEGIATAN`),
  ADD KEY `RELATION_1751_FK` (`MST_ID_KEGIATAN`);

--
-- Indeks untuk tabel `mst_kelas`
--
ALTER TABLE `mst_kelas`
  ADD PRIMARY KEY (`ID_KELAS`),
  ADD UNIQUE KEY `MST_KELAS_PK` (`ID_KELAS`),
  ADD KEY `TINGKAT_KELAS_FK` (`ID_TINGKAT`);

--
-- Indeks untuk tabel `mst_koleksi_buku`
--
ALTER TABLE `mst_koleksi_buku`
  ADD PRIMARY KEY (`ISBN`),
  ADD UNIQUE KEY `MST_KOLEKSI_BUKU_PK` (`ISBN`),
  ADD KEY `RELATION_1116_FK` (`ID_REF_KOLEKSI`);

--
-- Indeks untuk tabel `mst_koleksi_laporan`
--
ALTER TABLE `mst_koleksi_laporan`
  ADD PRIMARY KEY (`ID_MST_LAPORAN`),
  ADD UNIQUE KEY `MST_KOLEKSI_LAPORAN_PK` (`ID_MST_LAPORAN`),
  ADD KEY `RELATION_9834_FK` (`ID_PKL_SISWA`);

--
-- Indeks untuk tabel `mst_kriteria_ketuntasan`
--
ALTER TABLE `mst_kriteria_ketuntasan`
  ADD PRIMARY KEY (`ID_KKTP`),
  ADD UNIQUE KEY `MST_KRITERIA_KETUNTASAN_PK` (`ID_KKTP`),
  ADD KEY `RELATION_5979_FK` (`ID_ATP`),
  ADD KEY `RELATION_6028_FK2` (`ID_MODUL_AJAR`);

--
-- Indeks untuk tabel `mst_kurikulum`
--
ALTER TABLE `mst_kurikulum`
  ADD PRIMARY KEY (`ID_KURIKULUM`),
  ADD UNIQUE KEY `MST_KURIKULUM_PK` (`ID_KURIKULUM`);

--
-- Indeks untuk tabel `mst_mapel`
--
ALTER TABLE `mst_mapel`
  ADD PRIMARY KEY (`KODE_MAPEL`),
  ADD UNIQUE KEY `MST_MAPEL_PK` (`KODE_MAPEL`),
  ADD KEY `RELATION_223_FK` (`ID_KURIKULUM`),
  ADD KEY `RELATION_228_FK` (`ID_PROG_KEAHLIAN`),
  ADD KEY `RELATION_234_FK` (`ID_KONSENTRASI_KEAHLIAN`);

--
-- Indeks untuk tabel `mst_pertanyaan_tracer`
--
ALTER TABLE `mst_pertanyaan_tracer`
  ADD PRIMARY KEY (`ID_MST_PERTANYAAN`),
  ADD UNIQUE KEY `MST_PERTANYAAN_TRACER_PK` (`ID_MST_PERTANYAAN`),
  ADD KEY `PERTANYAAN_TR_TRACER_FK` (`ID_TRACER`);

--
-- Indeks untuk tabel `mst_pkg`
--
ALTER TABLE `mst_pkg`
  ADD PRIMARY KEY (`ID_MST_PKG`),
  ADD UNIQUE KEY `MST_PKG_PK` (`ID_MST_PKG`);

--
-- Indeks untuk tabel `mst_program_kerja`
--
ALTER TABLE `mst_program_kerja`
  ADD PRIMARY KEY (`ID_PROGRAM_KERJA`),
  ADD UNIQUE KEY `MST_PROGRAM_KERJA_PK` (`ID_PROGRAM_KERJA`),
  ADD KEY `RELATION_1264_FK` (`ID_TA_ANGGARAN`),
  ADD KEY `RELATION_1265_FK` (`ID_UNIT`),
  ADD KEY `RELATION_1721_FK` (`ID_TAN`),
  ADD KEY `RELATION_1722_FK` (`ID_MASTER_COA`),
  ADD KEY `RELATION_1727_FK` (`ID_KEGIATAN`);

--
-- Indeks untuk tabel `mst_prota_prosem`
--
ALTER TABLE `mst_prota_prosem`
  ADD PRIMARY KEY (`ID_PROTA_PROSEM`),
  ADD UNIQUE KEY `MST_PROTA_PROSEM_PK` (`ID_PROTA_PROSEM`),
  ADD KEY `RELATION_5986_FK` (`ID_ATP`),
  ADD KEY `RELATION_6029_FK` (`KODE_MAPEL`);

--
-- Indeks untuk tabel `mst_ruang`
--
ALTER TABLE `mst_ruang`
  ADD PRIMARY KEY (`ID_RUANG`),
  ADD UNIQUE KEY `MST_RUANG_PK` (`ID_RUANG`);

--
-- Indeks untuk tabel `mst_si`
--
ALTER TABLE `mst_si`
  ADD PRIMARY KEY (`ID_SI`),
  ADD UNIQUE KEY `MST_SI_PK` (`ID_SI`);

--
-- Indeks untuk tabel `mst_siswa`
--
ALTER TABLE `mst_siswa`
  ADD PRIMARY KEY (`ID_SISWA_TETAP`),
  ADD UNIQUE KEY `MST_SISWA_PK` (`ID_SISWA_TETAP`),
  ADD KEY `RELATION_189_FK` (`ID_PENDAFTARAN`),
  ADD KEY `RELATION_191_FK` (`KODE_TA`);

--
-- Indeks untuk tabel `mst_si_menu`
--
ALTER TABLE `mst_si_menu`
  ADD PRIMARY KEY (`ID_SI_ROLE_MENU`),
  ADD UNIQUE KEY `MST_SI_MENU_PK` (`ID_SI_ROLE_MENU`),
  ADD KEY `RELATION_15_FK` (`ID_SI`);

--
-- Indeks untuk tabel `mst_tingkat`
--
ALTER TABLE `mst_tingkat`
  ADD PRIMARY KEY (`ID_TINGKAT`),
  ADD UNIQUE KEY `MST_TINGKAT_PK` (`ID_TINGKAT`);

--
-- Indeks untuk tabel `mst_tujuan_pembelajaran`
--
ALTER TABLE `mst_tujuan_pembelajaran`
  ADD PRIMARY KEY (`ID_TUJUAN_PEMB`),
  ADD UNIQUE KEY `MST_TUJUAN_PEMBELAJARAN_PK` (`ID_TUJUAN_PEMB`),
  ADD KEY `RELATION_4314_FK` (`ID_CAP_PEMB`);

--
-- Indeks untuk tabel `mst_unit`
--
ALTER TABLE `mst_unit`
  ADD PRIMARY KEY (`ID_UNIT`),
  ADD UNIQUE KEY `MST_UNIT_PK` (`ID_UNIT`),
  ADD KEY `RELATION_2400_FK` (`NIP_KARYAWAN`);

--
-- Indeks untuk tabel `nilai_kinerja_coffeeshop`
--
ALTER TABLE `nilai_kinerja_coffeeshop`
  ADD PRIMARY KEY (`ID_NILAI_KINERJA`),
  ADD UNIQUE KEY `NILAI_KINERJA_COFFEESHOP_PK` (`ID_NILAI_KINERJA`),
  ADD KEY `RELATION_3454_FK` (`ID_SISWA_TETAP`),
  ADD KEY `RELATION_6921_FK` (`ID_JADWAL_COFFEESHOP`);

--
-- Indeks untuk tabel `pendaf_pkl`
--
ALTER TABLE `pendaf_pkl`
  ADD PRIMARY KEY (`ID_PENDAF_PKL`),
  ADD UNIQUE KEY `PENDAF_PKL_PK` (`ID_PENDAF_PKL`),
  ADD KEY `RELATION_4278_FK` (`KODE_TA`);

--
-- Indeks untuk tabel `pkl_siswa`
--
ALTER TABLE `pkl_siswa`
  ADD PRIMARY KEY (`ID_PKL_SISWA`),
  ADD UNIQUE KEY `PKL_SISWA_PK` (`ID_PKL_SISWA`),
  ADD KEY `RELATION_4262_FK` (`ID_PENDAF_PKL`),
  ADD KEY `RELATION_4279_FK` (`ID_SISWA_TETAP`),
  ADD KEY `RELATION_4280_FK` (`ID_MITRA_PKL`),
  ADD KEY `RELATION_6034_FK` (`NIP_KARYAWAN`);

--
-- Indeks untuk tabel `presensi_siswa`
--
ALTER TABLE `presensi_siswa`
  ADD PRIMARY KEY (`ID_PRESENSI_SISWA`),
  ADD UNIQUE KEY `PRESENSI_SISWA_PK` (`ID_PRESENSI_SISWA`),
  ADD KEY `RELATION_4231_FK` (`ID_TR_JADWAL`),
  ADD KEY `RELATION_4265_FK` (`ID_SISWA_KELAS`);

--
-- Indeks untuk tabel `prestasi_calon_siswa`
--
ALTER TABLE `prestasi_calon_siswa`
  ADD PRIMARY KEY (`ID_PRESTASI_CALON`),
  ADD UNIQUE KEY `PRESTASI_CALON_SISWA_PK` (`ID_PRESTASI_CALON`),
  ADD KEY `RELATION_2286_FK` (`KODE_CALON`);

--
-- Indeks untuk tabel `promo`
--
ALTER TABLE `promo`
  ADD PRIMARY KEY (`ID_PROMO`),
  ADD UNIQUE KEY `PROMO_PK` (`ID_PROMO`);

--
-- Indeks untuk tabel `rapor_integritas`
--
ALTER TABLE `rapor_integritas`
  ADD PRIMARY KEY (`ID_R_INTEGRITAS`),
  ADD UNIQUE KEY `RAPOR_INTEGRITAS_PK` (`ID_R_INTEGRITAS`),
  ADD KEY `RELATION_1127_FK` (`ID_REF_INTEGRITAS`),
  ADD KEY `RELATION_1129_FK` (`ID_SISWA_TETAP`);

--
-- Indeks untuk tabel `ref_integritas`
--
ALTER TABLE `ref_integritas`
  ADD PRIMARY KEY (`ID_REF_INTEGRITAS`),
  ADD UNIQUE KEY `REF_INTEGRITAS_PK` (`ID_REF_INTEGRITAS`),
  ADD KEY `RELATION_1126_FK` (`REF_ID_REF_INTEGRITAS`);

--
-- Indeks untuk tabel `ref_jabatan_str`
--
ALTER TABLE `ref_jabatan_str`
  ADD PRIMARY KEY (`ID_JABATAN`),
  ADD UNIQUE KEY `REF_JABATAN_STR_PK` (`ID_JABATAN`);

--
-- Indeks untuk tabel `ref_jalur_pendaftaran`
--
ALTER TABLE `ref_jalur_pendaftaran`
  ADD PRIMARY KEY (`ID_JALUR_PENDAFTARAN`),
  ADD UNIQUE KEY `REF_JALUR_PENDAFTARAN_PK` (`ID_JALUR_PENDAFTARAN`);

--
-- Indeks untuk tabel `ref_jenis_pembayaran`
--
ALTER TABLE `ref_jenis_pembayaran`
  ADD PRIMARY KEY (`ID_JENIS_PEMBAYARAN`),
  ADD UNIQUE KEY `REF_JENIS_PEMBAYARAN_PK` (`ID_JENIS_PEMBAYARAN`);

--
-- Indeks untuk tabel `ref_jenis_tarif`
--
ALTER TABLE `ref_jenis_tarif`
  ADD PRIMARY KEY (`ID_JENIS_TARIF`),
  ADD UNIQUE KEY `REF_JENIS_TARIF_PK` (`ID_JENIS_TARIF`);

--
-- Indeks untuk tabel `ref_kategori_barang`
--
ALTER TABLE `ref_kategori_barang`
  ADD PRIMARY KEY (`ID_KAT_BARANG`),
  ADD UNIQUE KEY `REF_KATEGORI_BARANG_PK` (`ID_KAT_BARANG`);

--
-- Indeks untuk tabel `ref_kecamatan`
--
ALTER TABLE `ref_kecamatan`
  ADD PRIMARY KEY (`ID_KECAMATAN`),
  ADD UNIQUE KEY `REF_KECAMATAN_PK` (`ID_KECAMATAN`),
  ADD KEY `RELATION_308_FK` (`ID_KOTA_KAB`);

--
-- Indeks untuk tabel `ref_kelurahan`
--
ALTER TABLE `ref_kelurahan`
  ADD PRIMARY KEY (`ID_KELURAHAN`),
  ADD UNIQUE KEY `REF_KELURAHAN_PK` (`ID_KELURAHAN`),
  ADD KEY `RELATION_309_FK` (`ID_KECAMATAN`);

--
-- Indeks untuk tabel `ref_koleksi`
--
ALTER TABLE `ref_koleksi`
  ADD PRIMARY KEY (`ID_REF_KOLEKSI`),
  ADD UNIQUE KEY `REF_KOLEKSI_PK` (`ID_REF_KOLEKSI`);

--
-- Indeks untuk tabel `ref_konsentrasi_keahlian`
--
ALTER TABLE `ref_konsentrasi_keahlian`
  ADD PRIMARY KEY (`ID_KONSENTRASI_KEAHLIAN`),
  ADD UNIQUE KEY `REF_KONSENTRASI_KEAHLIAN_PK` (`ID_KONSENTRASI_KEAHLIAN`),
  ADD KEY `RELATION_235_FK` (`ID_PROG_KEAHLIAN`);

--
-- Indeks untuk tabel `ref_kota_kab`
--
ALTER TABLE `ref_kota_kab`
  ADD PRIMARY KEY (`ID_KOTA_KAB`),
  ADD UNIQUE KEY `REF_KOTA_KAB_PK` (`ID_KOTA_KAB`),
  ADD KEY `PROV_KOTA_KAB_FK` (`ID_PROVINSI`);

--
-- Indeks untuk tabel `ref_pelanggaran`
--
ALTER TABLE `ref_pelanggaran`
  ADD PRIMARY KEY (`ID_REF_PELANGGARAN`),
  ADD UNIQUE KEY `REF_PELANGGARAN_PK` (`ID_REF_PELANGGARAN`);

--
-- Indeks untuk tabel `ref_pembelian`
--
ALTER TABLE `ref_pembelian`
  ADD PRIMARY KEY (`ID_REF_PEMBELIAN`),
  ADD UNIQUE KEY `REF_PEMBELIAN_PK` (`ID_REF_PEMBELIAN`);

--
-- Indeks untuk tabel `ref_penerimaan`
--
ALTER TABLE `ref_penerimaan`
  ADD PRIMARY KEY (`ID_REF_PENERIMAAN`),
  ADD UNIQUE KEY `REF_PENERIMAAN_PK` (`ID_REF_PENERIMAAN`),
  ADD KEY `RELATION_5994_FK` (`REF_ID_REF_PENERIMAAN`);

--
-- Indeks untuk tabel `ref_pm`
--
ALTER TABLE `ref_pm`
  ADD PRIMARY KEY (`ID_REF_PM`),
  ADD UNIQUE KEY `REF_PM_PK` (`ID_REF_PM`),
  ADD KEY `RELATION_1798_FK` (`REF_ID_REF_PM`);

--
-- Indeks untuk tabel `ref_prestasi`
--
ALTER TABLE `ref_prestasi`
  ADD PRIMARY KEY (`ID_REF_PRESTASI`),
  ADD UNIQUE KEY `REF_PRESTASI_PK` (`ID_REF_PRESTASI`);

--
-- Indeks untuk tabel `ref_program_keahlian`
--
ALTER TABLE `ref_program_keahlian`
  ADD PRIMARY KEY (`ID_PROG_KEAHLIAN`),
  ADD UNIQUE KEY `REF_PROGRAM_KEAHLIAN_PK` (`ID_PROG_KEAHLIAN`),
  ADD KEY `RELATION_229_FK` (`ID_KURIKULUM`);

--
-- Indeks untuk tabel `ref_provinsi`
--
ALTER TABLE `ref_provinsi`
  ADD PRIMARY KEY (`ID_PROVINSI`),
  ADD UNIQUE KEY `REF_PROVINSI_PK` (`ID_PROVINSI`);

--
-- Indeks untuk tabel `ref_sumber_dana`
--
ALTER TABLE `ref_sumber_dana`
  ADD PRIMARY KEY (`ID_REF_DANA`),
  ADD UNIQUE KEY `REF_SUMBER_DANA_PK` (`ID_REF_DANA`),
  ADD KEY `RELATION_1796_FK` (`REF_ID_REF_DANA`);

--
-- Indeks untuk tabel `ref_ta`
--
ALTER TABLE `ref_ta`
  ADD PRIMARY KEY (`KODE_TA`),
  ADD UNIQUE KEY `REF_TA_PK` (`KODE_TA`);

--
-- Indeks untuk tabel `ref_tahun_anggaran`
--
ALTER TABLE `ref_tahun_anggaran`
  ADD PRIMARY KEY (`ID_TA_ANGGARAN`),
  ADD UNIQUE KEY `REF_TAHUN_ANGGARAN_PK` (`ID_TA_ANGGARAN`);

--
-- Indeks untuk tabel `ref_tan`
--
ALTER TABLE `ref_tan`
  ADD PRIMARY KEY (`ID_TAN`),
  ADD UNIQUE KEY `REF_TAN_PK` (`ID_TAN`);

--
-- Indeks untuk tabel `ref_tarif`
--
ALTER TABLE `ref_tarif`
  ADD PRIMARY KEY (`ID_REF_TARIF`),
  ADD UNIQUE KEY `REF_TARIF_PK` (`ID_REF_TARIF`),
  ADD KEY `RELATION_318_FK` (`ID_JENIS_TARIF`),
  ADD KEY `RELATION_6919_FK` (`ID_TA_ANGGARAN`);

--
-- Indeks untuk tabel `role_coffeeshop`
--
ALTER TABLE `role_coffeeshop`
  ADD PRIMARY KEY (`ID_ROLE_COFFEESHOP`),
  ADD UNIQUE KEY `ROLE_COFFEESHOP_PK` (`ID_ROLE_COFFEESHOP`);

--
-- Indeks untuk tabel `siswa_kelas`
--
ALTER TABLE `siswa_kelas`
  ADD PRIMARY KEY (`ID_SISWA_KELAS`),
  ADD UNIQUE KEY `SISWA_KELAS_PK` (`ID_SISWA_KELAS`),
  ADD KEY `RELATION_4209_FK` (`ID_SISWA_TETAP`),
  ADD KEY `RELATION_4210_FK` (`ID_KELAS`),
  ADD KEY `RELATION_4264_FK` (`KODE_TA`);

--
-- Indeks untuk tabel `stok_menu`
--
ALTER TABLE `stok_menu`
  ADD PRIMARY KEY (`ID_STOK_MENU`),
  ADD UNIQUE KEY `STOK_MENU_PK` (`ID_STOK_MENU`),
  ADD KEY `RELATION_93_FK` (`ID_MENU_COFFEESHOP`);

--
-- Indeks untuk tabel `tagihan_siswa`
--
ALTER TABLE `tagihan_siswa`
  ADD PRIMARY KEY (`ID_TAGIHAN_SISWA`),
  ADD UNIQUE KEY `TAGIHAN_SISWA_PK` (`ID_TAGIHAN_SISWA`),
  ADD KEY `RELATION_6902_FK` (`ID_SISWA_TETAP`),
  ADD KEY `RELATION_6905_FK` (`ID_JENIS_PEMBAYARAN`);

--
-- Indeks untuk tabel `tr_cicilan`
--
ALTER TABLE `tr_cicilan`
  ADD PRIMARY KEY (`ID_TR_CICILAN`),
  ADD UNIQUE KEY `TR_CICILAN_PK` (`ID_TR_CICILAN`),
  ADD KEY `RELATION_6904_FK` (`ID_PEMBAYARAN`);

--
-- Indeks untuk tabel `tr_evaluasi_mandiri`
--
ALTER TABLE `tr_evaluasi_mandiri`
  ADD PRIMARY KEY (`ID_TR_EVALUASI_MANDIRI`),
  ADD UNIQUE KEY `TR_EVALUASI_MANDIRI_PK` (`ID_TR_EVALUASI_MANDIRI`),
  ADD KEY `RELATION_2518_FK` (`NIP_KARYAWAN`);

--
-- Indeks untuk tabel `tr_ijin_cuti`
--
ALTER TABLE `tr_ijin_cuti`
  ADD PRIMARY KEY (`ID_TR_IC`),
  ADD UNIQUE KEY `TR_IJIN_CUTI_PK` (`ID_TR_IC`),
  ADD KEY `RELATION_470_FK` (`NIP_KARYAWAN`);

--
-- Indeks untuk tabel `tr_jabatan`
--
ALTER TABLE `tr_jabatan`
  ADD PRIMARY KEY (`ID_TR_JABATAN`),
  ADD UNIQUE KEY `TR_JABATAN_PK` (`ID_TR_JABATAN`),
  ADD KEY `RELATION_354_FK` (`ID_JABATAN`),
  ADD KEY `RELATION_355_FK` (`NIP_KARYAWAN`);

--
-- Indeks untuk tabel `tr_jadwal`
--
ALTER TABLE `tr_jadwal`
  ADD PRIMARY KEY (`ID_TR_JADWAL`),
  ADD UNIQUE KEY `TR_JADWAL_PK` (`ID_TR_JADWAL`),
  ADD KEY `RELATION_4271_FK` (`NIP_KARYAWAN`),
  ADD KEY `RELATION_4272_FK` (`KODE_MAPEL`),
  ADD KEY `RELATION_9839_FK` (`ID_KELAS`);

--
-- Indeks untuk tabel `tr_jurnal_karyawan`
--
ALTER TABLE `tr_jurnal_karyawan`
  ADD PRIMARY KEY (`ID_TR_JURNAL_KARYAWAN`),
  ADD UNIQUE KEY `TR_JURNAL_KARYAWAN_PK` (`ID_TR_JURNAL_KARYAWAN`),
  ADD KEY `RELATION_8826_FK` (`NIP_KARYAWAN`);

--
-- Indeks untuk tabel `tr_jurnal_manajemen`
--
ALTER TABLE `tr_jurnal_manajemen`
  ADD PRIMARY KEY (`ID_JURNAL_MANAJEMEN`),
  ADD UNIQUE KEY `TR_JURNAL_MANAJEMEN_PK` (`ID_JURNAL_MANAJEMEN`),
  ADD KEY `RELATION_409_FK` (`NIP_KARYAWAN`);

--
-- Indeks untuk tabel `tr_jurnal_mengajar`
--
ALTER TABLE `tr_jurnal_mengajar`
  ADD PRIMARY KEY (`ID_JURNAL_MENGAJAR`),
  ADD UNIQUE KEY `TR_JURNAL_MENGAJAR_PK` (`ID_JURNAL_MENGAJAR`),
  ADD KEY `RELATION_8764_FK` (`NIP_KARYAWAN`);

--
-- Indeks untuk tabel `tr_jurnal_walikelas`
--
ALTER TABLE `tr_jurnal_walikelas`
  ADD PRIMARY KEY (`ID_JURNAL_WALI`),
  ADD UNIQUE KEY `TR_JURNAL_WALIKELAS_PK` (`ID_JURNAL_WALI`),
  ADD KEY `RELATION_8811_FK` (`NIP_KARYAWAN`);

--
-- Indeks untuk tabel `tr_kunjungan_perpus`
--
ALTER TABLE `tr_kunjungan_perpus`
  ADD PRIMARY KEY (`ID_KUNJUNGAN`),
  ADD UNIQUE KEY `TR_KUNJUNGAN_PERPUS_PK` (`ID_KUNJUNGAN`),
  ADD KEY `RELATION_1182_FK` (`ID_SISWA_TETAP`);

--
-- Indeks untuk tabel `tr_laporan_kerusakan`
--
ALTER TABLE `tr_laporan_kerusakan`
  ADD PRIMARY KEY (`ID_TR_LAPORAN`),
  ADD UNIQUE KEY `TR_LAPORAN_KERUSAKAN_PK` (`ID_TR_LAPORAN`),
  ADD KEY `RELATION_5168_FK` (`NIP_KARYAWAN`);

--
-- Indeks untuk tabel `tr_lesson_plan`
--
ALTER TABLE `tr_lesson_plan`
  ADD PRIMARY KEY (`ID_LESSON_PLAN`),
  ADD UNIQUE KEY `TR_LESSON_PLAN_PK` (`ID_LESSON_PLAN`),
  ADD KEY `RELATION_4317_FK` (`ID_ATP`),
  ADD KEY `RELATION_4318_FK` (`KODE_MAPEL`),
  ADD KEY `RELATION_8749_FK` (`ID_KELAS`);

--
-- Indeks untuk tabel `tr_pembayaran`
--
ALTER TABLE `tr_pembayaran`
  ADD PRIMARY KEY (`ID_PEMBAYARAN`),
  ADD UNIQUE KEY `TR_PEMBAYARAN_PK` (`ID_PEMBAYARAN`),
  ADD KEY `RELATION_277_FK` (`ID_SISWA_TETAP`),
  ADD KEY `RELATION_278_FK` (`KODE_TA`),
  ADD KEY `RELATION_284_FK` (`ID_JENIS_PEMBAYARAN`),
  ADD KEY `RELATION_6901_FK` (`ID_TAGIHAN_SISWA`),
  ADD KEY `RELATION_6906_FK` (`REF_ID_JENIS_PEMBAYARAN`);

--
-- Indeks untuk tabel `tr_pembelian_bahan_baku`
--
ALTER TABLE `tr_pembelian_bahan_baku`
  ADD PRIMARY KEY (`ID_TR_PEMBELIAN_BAHAN`),
  ADD UNIQUE KEY `TR_PEMBELIAN_BAHAN_BAKU_PK` (`ID_TR_PEMBELIAN_BAHAN`),
  ADD KEY `RELATION_3382_FK` (`ID_JADWAL_COFFEESHOP`);

--
-- Indeks untuk tabel `tr_pembelian_inventaris`
--
ALTER TABLE `tr_pembelian_inventaris`
  ADD PRIMARY KEY (`ID_PEMBELIAN`),
  ADD UNIQUE KEY `TR_PEMBELIAN_INVENTARIS_PK` (`ID_PEMBELIAN`),
  ADD KEY `RELATION_1205_FK` (`ID_REF_PEMBELIAN`);

--
-- Indeks untuk tabel `tr_peminjaman`
--
ALTER TABLE `tr_peminjaman`
  ADD PRIMARY KEY (`ID_PEMINJAMAN`),
  ADD UNIQUE KEY `TR_PEMINJAMAN_PK` (`ID_PEMINJAMAN`),
  ADD KEY `RELATION_1110_FK` (`ID_SISWA_TETAP`),
  ADD KEY `RELATION_1111_FK` (`ID_CP_KOLEKSI`),
  ADD KEY `RELATION_2603_FK` (`NIP_KARYAWAN`);

--
-- Indeks untuk tabel `tr_peminjaman_inventaris`
--
ALTER TABLE `tr_peminjaman_inventaris`
  ADD PRIMARY KEY (`ID_TR_PEMINJAMAN_INV`),
  ADD UNIQUE KEY `TR_PEMINJAMAN_INVENTARIS_PK` (`ID_TR_PEMINJAMAN_INV`),
  ADD KEY `RELATION_5145_FK` (`NIP_KARYAWAN`);

--
-- Indeks untuk tabel `tr_pemusnahan_buku`
--
ALTER TABLE `tr_pemusnahan_buku`
  ADD PRIMARY KEY (`ID_PEMUSNAHAN_BUKU`),
  ADD UNIQUE KEY `TR_PEMUSNAHAN_BUKU_PK` (`ID_PEMUSNAHAN_BUKU`),
  ADD KEY `RELATION_2598_FK` (`ID_CP_KOLEKSI`);

--
-- Indeks untuk tabel `tr_pendaftaran`
--
ALTER TABLE `tr_pendaftaran`
  ADD PRIMARY KEY (`ID_PENDAFTARAN`),
  ADD UNIQUE KEY `TR_PENDAFTARAN_PK` (`ID_PENDAFTARAN`),
  ADD KEY `RELATION_55_FK` (`KODE_CALON`),
  ADD KEY `RELATION_279_FK` (`KODE_TA`);

--
-- Indeks untuk tabel `tr_penempatan_inventaris`
--
ALTER TABLE `tr_penempatan_inventaris`
  ADD PRIMARY KEY (`ID_PENEMPATAN`),
  ADD UNIQUE KEY `TR_PENEMPATAN_INVENTARIS_PK` (`ID_PENEMPATAN`),
  ADD KEY `RELATION_1159_FK` (`ID_INVENTARIS`),
  ADD KEY `RELATION_1166_FK` (`ID_RUANG`);

--
-- Indeks untuk tabel `tr_penerimaan`
--
ALTER TABLE `tr_penerimaan`
  ADD PRIMARY KEY (`ID_TR_PENERIMAAN`),
  ADD UNIQUE KEY `TR_PENERIMAAN_PK` (`ID_TR_PENERIMAAN`),
  ADD KEY `RELATION_5991_FK` (`ID_REF_PENERIMAAN`),
  ADD KEY `RELATION_6900_FK` (`ID_REF_DANA`);

--
-- Indeks untuk tabel `tr_pengeluaran_coffeeshop`
--
ALTER TABLE `tr_pengeluaran_coffeeshop`
  ADD PRIMARY KEY (`ID_TR_PENGELUARAN`),
  ADD UNIQUE KEY `TR_PENGELUARAN_COFFEESHOP_PK` (`ID_TR_PENGELUARAN`);

--
-- Indeks untuk tabel `tr_penghapusan_inventaris`
--
ALTER TABLE `tr_penghapusan_inventaris`
  ADD PRIMARY KEY (`ID_PENGHAPUSAN_INV`),
  ADD UNIQUE KEY `TR_PENGHAPUSAN_INVENTARIS_PK` (`ID_PENGHAPUSAN_INV`),
  ADD KEY `RELATION_1223_FK` (`ID_INVENTARIS`);

--
-- Indeks untuk tabel `tr_penjualan_coffeeshop`
--
ALTER TABLE `tr_penjualan_coffeeshop`
  ADD PRIMARY KEY (`ID_TR_PENJUALAN`),
  ADD UNIQUE KEY `TR_PENJUALAN_COFFEESHOP_PK` (`ID_TR_PENJUALAN`),
  ADD KEY `RELATION_3381_FK` (`ID_JADWAL_COFFEESHOP`),
  ADD KEY `RELATION_3413_FK` (`ID_DISKON`);

--
-- Indeks untuk tabel `tr_pkg`
--
ALTER TABLE `tr_pkg`
  ADD PRIMARY KEY (`ID_TR_PKG`),
  ADD UNIQUE KEY `TR_PKG_PK` (`ID_TR_PKG`),
  ADD KEY `RELATION_456_FK` (`NIP_KARYAWAN`),
  ADD KEY `RELATION_797_FK` (`KODE_TA`);

--
-- Indeks untuk tabel `tr_pm`
--
ALTER TABLE `tr_pm`
  ADD PRIMARY KEY (`ID_PM`),
  ADD UNIQUE KEY `TR_PM_PK` (`ID_PM`),
  ADD KEY `RELATION_1766_FK` (`ID_PROGRAM_KERJA`),
  ADD KEY `RELATION_1789_FK` (`ID_REF_PM`);

--
-- Indeks untuk tabel `tr_presensi_karyawan`
--
ALTER TABLE `tr_presensi_karyawan`
  ADD PRIMARY KEY (`ID_PRESENSI_KARYAWAN`),
  ADD UNIQUE KEY `TR_PRESENSI_KARYAWAN_PK` (`ID_PRESENSI_KARYAWAN`),
  ADD KEY `RELATION_9829_FK` (`NIP_KARYAWAN`);

--
-- Indeks untuk tabel `tr_prestasi_pelanggaran_siswa`
--
ALTER TABLE `tr_prestasi_pelanggaran_siswa`
  ADD PRIMARY KEY (`ID_PRESTASI_PELANGGARAN_SISWA`),
  ADD UNIQUE KEY `TR_PRESTASI_PELANGGARAN_SISWA_` (`ID_PRESTASI_PELANGGARAN_SISWA`),
  ADD KEY `RELATION_2369_FK` (`KODE_TA`);

--
-- Indeks untuk tabel `tr_prestasi_pelatihan_karyawan`
--
ALTER TABLE `tr_prestasi_pelatihan_karyawan`
  ADD PRIMARY KEY (`ID_PRESTASI_PELATIHAN`),
  ADD UNIQUE KEY `TR_PRESTASI_PELATIHAN_KARYAWAN` (`ID_PRESTASI_PELATIHAN`),
  ADD KEY `RELATION_7011_FK` (`NIP_KARYAWAN`);

--
-- Indeks untuk tabel `tr_rapor`
--
ALTER TABLE `tr_rapor`
  ADD PRIMARY KEY (`ID_TR_RAPOR`),
  ADD UNIQUE KEY `TR_RAPOR_PK` (`ID_TR_RAPOR`),
  ADD KEY `RELATION_5967_FK` (`ID_SISWA_KELAS`),
  ADD KEY `RELATION_5971_FK` (`KODE_MAPEL`);

--
-- Indeks untuk tabel `tr_stock_opname`
--
ALTER TABLE `tr_stock_opname`
  ADD PRIMARY KEY (`ID_STOCK_OPNAME`),
  ADD UNIQUE KEY `TR_STOCK_OPNAME_PK` (`ID_STOCK_OPNAME`),
  ADD KEY `RELATION_1207_FK` (`ID_INVENTARIS`);

--
-- Indeks untuk tabel `tr_tracer`
--
ALTER TABLE `tr_tracer`
  ADD PRIMARY KEY (`ID_TRACER`),
  ADD UNIQUE KEY `TR_TRACER_PK` (`ID_TRACER`),
  ADD KEY `PERTANYAAN_TR_TRACER_FK2` (`ID_MST_PERTANYAAN`),
  ADD KEY `RELATION_2383_FK` (`ID_SISWA_TETAP`);

--
-- Indeks untuk tabel `tr_wawancara`
--
ALTER TABLE `tr_wawancara`
  ADD PRIMARY KEY (`ID_WAWANCARA`),
  ADD UNIQUE KEY `TR_WAWANCARA_PK` (`ID_WAWANCARA`),
  ADD KEY `RELATION_252_FK` (`ID_PENDAFTARAN`),
  ADD KEY `RELATION_265_FK` (`NIP_KARYAWAN`);

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `activity_log`
--
ALTER TABLE `activity_log`
  ADD CONSTRAINT `activity_log_ibfk_1` FOREIGN KEY (`ID_ACCESS_LOG`) REFERENCES `access_log` (`ID_ACCESS_LOG`);

--
-- Ketidakleluasaan untuk tabel `cp_koleksi`
--
ALTER TABLE `cp_koleksi`
  ADD CONSTRAINT `cp_koleksi_ibfk_1` FOREIGN KEY (`ISBN`) REFERENCES `mst_koleksi_buku` (`ISBN`),
  ADD CONSTRAINT `cp_koleksi_ibfk_2` FOREIGN KEY (`ID_MST_LAPORAN`) REFERENCES `mst_koleksi_laporan` (`ID_MST_LAPORAN`);

--
-- Ketidakleluasaan untuk tabel `dokumen_calon_siswa`
--
ALTER TABLE `dokumen_calon_siswa`
  ADD CONSTRAINT `dokumen_calon_siswa_ibfk_1` FOREIGN KEY (`ID_PENDAFTARAN`) REFERENCES `tr_pendaftaran` (`ID_PENDAFTARAN`);

--
-- Ketidakleluasaan untuk tabel `dokumen_karyawan`
--
ALTER TABLE `dokumen_karyawan`
  ADD CONSTRAINT `dokumen_karyawan_ibfk_1` FOREIGN KEY (`NIP_KARYAWAN`) REFERENCES `mst_karyawan` (`NIP_KARYAWAN`);

--
-- Ketidakleluasaan untuk tabel `dokumen_prestasi_pelatihan`
--
ALTER TABLE `dokumen_prestasi_pelatihan`
  ADD CONSTRAINT `dokumen_prestasi_pelatihan_ibfk_1` FOREIGN KEY (`ID_PRESTASI_PELATIHAN`) REFERENCES `tr_prestasi_pelatihan_karyawan` (`ID_PRESTASI_PELATIHAN`);

--
-- Ketidakleluasaan untuk tabel `dtl_fpd`
--
ALTER TABLE `dtl_fpd`
  ADD CONSTRAINT `dtl_fpd_ibfk_1` FOREIGN KEY (`ID_FPD`) REFERENCES `fpd_anggaran` (`ID_FPD`),
  ADD CONSTRAINT `dtl_fpd_ibfk_2` FOREIGN KEY (`ID_DT_PROGKER`) REFERENCES `dtl_program_kerja` (`ID_DT_PROGKER`);

--
-- Ketidakleluasaan untuk tabel `dtl_program_kerja`
--
ALTER TABLE `dtl_program_kerja`
  ADD CONSTRAINT `dtl_program_kerja_ibfk_1` FOREIGN KEY (`ID_PROGRAM_KERJA`) REFERENCES `mst_program_kerja` (`ID_PROGRAM_KERJA`),
  ADD CONSTRAINT `dtl_program_kerja_ibfk_2` FOREIGN KEY (`ID_REF_DANA`) REFERENCES `ref_sumber_dana` (`ID_REF_DANA`);

--
-- Ketidakleluasaan untuk tabel `dt_evaluasi_mandiri`
--
ALTER TABLE `dt_evaluasi_mandiri`
  ADD CONSTRAINT `dt_evaluasi_mandiri_ibfk_1` FOREIGN KEY (`ID_MST_EVALUASI_MANDIRI`) REFERENCES `mst_evaluasi_mandiri` (`ID_MST_EVALUASI_MANDIRI`),
  ADD CONSTRAINT `dt_evaluasi_mandiri_ibfk_2` FOREIGN KEY (`ID_TR_EVALUASI_MANDIRI`) REFERENCES `tr_evaluasi_mandiri` (`ID_TR_EVALUASI_MANDIRI`);

--
-- Ketidakleluasaan untuk tabel `dt_jurnal_harian_guru`
--
ALTER TABLE `dt_jurnal_harian_guru`
  ADD CONSTRAINT `dt_jurnal_harian_guru_ibfk_1` FOREIGN KEY (`ID_JURNAL_MENGAJAR`) REFERENCES `tr_jurnal_mengajar` (`ID_JURNAL_MENGAJAR`),
  ADD CONSTRAINT `dt_jurnal_harian_guru_ibfk_2` FOREIGN KEY (`ID_LESSON_PLAN`) REFERENCES `tr_lesson_plan` (`ID_LESSON_PLAN`);

--
-- Ketidakleluasaan untuk tabel `dt_jurnal_karyawan`
--
ALTER TABLE `dt_jurnal_karyawan`
  ADD CONSTRAINT `dt_jurnal_karyawan_ibfk_1` FOREIGN KEY (`ID_TR_JURNAL_KARYAWAN`) REFERENCES `tr_jurnal_karyawan` (`ID_TR_JURNAL_KARYAWAN`);

--
-- Ketidakleluasaan untuk tabel `dt_jurnal_manajemen`
--
ALTER TABLE `dt_jurnal_manajemen`
  ADD CONSTRAINT `dt_jurnal_manajemen_ibfk_1` FOREIGN KEY (`ID_JURNAL_MANAJEMEN`) REFERENCES `tr_jurnal_manajemen` (`ID_JURNAL_MANAJEMEN`);

--
-- Ketidakleluasaan untuk tabel `dt_jurnal_walikelas`
--
ALTER TABLE `dt_jurnal_walikelas`
  ADD CONSTRAINT `dt_jurnal_walikelas_ibfk_1` FOREIGN KEY (`ID_JURNAL_WALI`) REFERENCES `tr_jurnal_walikelas` (`ID_JURNAL_WALI`);

--
-- Ketidakleluasaan untuk tabel `dt_nilai`
--
ALTER TABLE `dt_nilai`
  ADD CONSTRAINT `dt_nilai_ibfk_1` FOREIGN KEY (`ID_SISWA_KELAS`) REFERENCES `siswa_kelas` (`ID_SISWA_KELAS`),
  ADD CONSTRAINT `dt_nilai_ibfk_2` FOREIGN KEY (`KODE_MAPEL`) REFERENCES `mst_mapel` (`KODE_MAPEL`);

--
-- Ketidakleluasaan untuk tabel `dt_pembelian_bahan_baku`
--
ALTER TABLE `dt_pembelian_bahan_baku`
  ADD CONSTRAINT `dt_pembelian_bahan_baku_ibfk_1` FOREIGN KEY (`ID_BAHAN_BAKU`) REFERENCES `mst_bahan_baku` (`ID_BAHAN_BAKU`),
  ADD CONSTRAINT `dt_pembelian_bahan_baku_ibfk_2` FOREIGN KEY (`ID_TR_PEMBELIAN_BAHAN`) REFERENCES `tr_pembelian_bahan_baku` (`ID_TR_PEMBELIAN_BAHAN`);

--
-- Ketidakleluasaan untuk tabel `dt_peminjaman_inventaris`
--
ALTER TABLE `dt_peminjaman_inventaris`
  ADD CONSTRAINT `dt_peminjaman_inventaris_ibfk_1` FOREIGN KEY (`ID_TR_PEMINJAMAN_INV`) REFERENCES `tr_peminjaman_inventaris` (`ID_TR_PEMINJAMAN_INV`),
  ADD CONSTRAINT `dt_peminjaman_inventaris_ibfk_2` FOREIGN KEY (`ID_INVENTARIS`) REFERENCES `mst_inventaris` (`ID_INVENTARIS`),
  ADD CONSTRAINT `dt_peminjaman_inventaris_ibfk_3` FOREIGN KEY (`ID_RUANG`) REFERENCES `mst_ruang` (`ID_RUANG`);

--
-- Ketidakleluasaan untuk tabel `dt_pengeluaran_coffeeshop`
--
ALTER TABLE `dt_pengeluaran_coffeeshop`
  ADD CONSTRAINT `dt_pengeluaran_coffeeshop_ibfk_1` FOREIGN KEY (`ID_TR_PENGELUARAN`) REFERENCES `tr_pengeluaran_coffeeshop` (`ID_TR_PENGELUARAN`);

--
-- Ketidakleluasaan untuk tabel `dt_penjualan`
--
ALTER TABLE `dt_penjualan`
  ADD CONSTRAINT `dt_penjualan_ibfk_1` FOREIGN KEY (`ID_TR_PENJUALAN`) REFERENCES `tr_penjualan_coffeeshop` (`ID_TR_PENJUALAN`),
  ADD CONSTRAINT `dt_penjualan_ibfk_2` FOREIGN KEY (`ID_MENU_COFFEESHOP`) REFERENCES `menu_coffeeshop` (`ID_MENU_COFFEESHOP`),
  ADD CONSTRAINT `dt_penjualan_ibfk_3` FOREIGN KEY (`ID_PROMO`) REFERENCES `promo` (`ID_PROMO`);

--
-- Ketidakleluasaan untuk tabel `dt_promo`
--
ALTER TABLE `dt_promo`
  ADD CONSTRAINT `dt_promo_ibfk_1` FOREIGN KEY (`ID_PROMO`) REFERENCES `promo` (`ID_PROMO`),
  ADD CONSTRAINT `dt_promo_ibfk_2` FOREIGN KEY (`ID_MENU_COFFEESHOP`) REFERENCES `menu_coffeeshop` (`ID_MENU_COFFEESHOP`);

--
-- Ketidakleluasaan untuk tabel `dt_resep`
--
ALTER TABLE `dt_resep`
  ADD CONSTRAINT `dt_resep_ibfk_1` FOREIGN KEY (`ID_BAHAN_BAKU`) REFERENCES `mst_bahan_baku` (`ID_BAHAN_BAKU`),
  ADD CONSTRAINT `dt_resep_ibfk_2` FOREIGN KEY (`ID_MENU_COFFEESHOP`) REFERENCES `menu_coffeeshop` (`ID_MENU_COFFEESHOP`);

--
-- Ketidakleluasaan untuk tabel `dt_tr_pkg`
--
ALTER TABLE `dt_tr_pkg`
  ADD CONSTRAINT `dt_tr_pkg_ibfk_1` FOREIGN KEY (`ID_TR_PKG`) REFERENCES `tr_pkg` (`ID_TR_PKG`),
  ADD CONSTRAINT `dt_tr_pkg_ibfk_2` FOREIGN KEY (`ID_MST_PKG`) REFERENCES `mst_pkg` (`ID_MST_PKG`);

--
-- Ketidakleluasaan untuk tabel `fpd_anggaran`
--
ALTER TABLE `fpd_anggaran`
  ADD CONSTRAINT `fpd_anggaran_ibfk_1` FOREIGN KEY (`ID_PROGRAM_KERJA`) REFERENCES `mst_program_kerja` (`ID_PROGRAM_KERJA`);

--
-- Ketidakleluasaan untuk tabel `guru_mapel`
--
ALTER TABLE `guru_mapel`
  ADD CONSTRAINT `guru_mapel_ibfk_1` FOREIGN KEY (`NIP_KARYAWAN`) REFERENCES `mst_karyawan` (`NIP_KARYAWAN`),
  ADD CONSTRAINT `guru_mapel_ibfk_2` FOREIGN KEY (`KODE_MAPEL`) REFERENCES `mst_mapel` (`KODE_MAPEL`);

--
-- Ketidakleluasaan untuk tabel `hst_kelas`
--
ALTER TABLE `hst_kelas`
  ADD CONSTRAINT `hst_kelas_ibfk_1` FOREIGN KEY (`ID_SISWA_TETAP`) REFERENCES `mst_siswa` (`ID_SISWA_TETAP`),
  ADD CONSTRAINT `hst_kelas_ibfk_2` FOREIGN KEY (`KODE_TA`) REFERENCES `ref_ta` (`KODE_TA`);

--
-- Ketidakleluasaan untuk tabel `jabatan_menu`
--
ALTER TABLE `jabatan_menu`
  ADD CONSTRAINT `jabatan_menu_ibfk_1` FOREIGN KEY (`ID_SI_ROLE_MENU`) REFERENCES `mst_si_menu` (`ID_SI_ROLE_MENU`),
  ADD CONSTRAINT `jabatan_menu_ibfk_2` FOREIGN KEY (`ID_JABATAN`) REFERENCES `ref_jabatan_str` (`ID_JABATAN`);

--
-- Ketidakleluasaan untuk tabel `jadwal_coffeeshop`
--
ALTER TABLE `jadwal_coffeeshop`
  ADD CONSTRAINT `jadwal_coffeeshop_ibfk_1` FOREIGN KEY (`ID_ROLE_COFFEESHOP`) REFERENCES `role_coffeeshop` (`ID_ROLE_COFFEESHOP`),
  ADD CONSTRAINT `jadwal_coffeeshop_ibfk_2` FOREIGN KEY (`ID_SISWA_TETAP`) REFERENCES `mst_siswa` (`ID_SISWA_TETAP`),
  ADD CONSTRAINT `jadwal_coffeeshop_ibfk_3` FOREIGN KEY (`NIP_KARYAWAN`) REFERENCES `mst_karyawan` (`NIP_KARYAWAN`),
  ADD CONSTRAINT `jadwal_coffeeshop_ibfk_4` FOREIGN KEY (`ID_NILAI_KINERJA`) REFERENCES `nilai_kinerja_coffeeshop` (`ID_NILAI_KINERJA`);

--
-- Ketidakleluasaan untuk tabel `keranjang_coffeeshop`
--
ALTER TABLE `keranjang_coffeeshop`
  ADD CONSTRAINT `keranjang_coffeeshop_ibfk_1` FOREIGN KEY (`ID_MENU_COFFEESHOP`) REFERENCES `menu_coffeeshop` (`ID_MENU_COFFEESHOP`);

--
-- Ketidakleluasaan untuk tabel `log_barang_coffeeshop`
--
ALTER TABLE `log_barang_coffeeshop`
  ADD CONSTRAINT `log_barang_coffeeshop_ibfk_1` FOREIGN KEY (`ID_INVENTARIS_COFFEESHOP`) REFERENCES `inventaris_barang_coffeeshop` (`ID_INVENTARIS_COFFEESHOP`);

--
-- Ketidakleluasaan untuk tabel `modul_ajar`
--
ALTER TABLE `modul_ajar`
  ADD CONSTRAINT `modul_ajar_ibfk_1` FOREIGN KEY (`ID_KKTP`) REFERENCES `mst_kriteria_ketuntasan` (`ID_KKTP`);

--
-- Ketidakleluasaan untuk tabel `mst_arah_tujuan_pembelajaran`
--
ALTER TABLE `mst_arah_tujuan_pembelajaran`
  ADD CONSTRAINT `mst_arah_tujuan_pembelajaran_ibfk_1` FOREIGN KEY (`ID_TUJUAN_PEMB`) REFERENCES `mst_tujuan_pembelajaran` (`ID_TUJUAN_PEMB`),
  ADD CONSTRAINT `mst_arah_tujuan_pembelajaran_ibfk_2` FOREIGN KEY (`ID_GURU_MAPEL`) REFERENCES `guru_mapel` (`ID_GURU_MAPEL`);

--
-- Ketidakleluasaan untuk tabel `mst_calon_siswa`
--
ALTER TABLE `mst_calon_siswa`
  ADD CONSTRAINT `mst_calon_siswa_ibfk_1` FOREIGN KEY (`KODE_TA`) REFERENCES `ref_ta` (`KODE_TA`);

--
-- Ketidakleluasaan untuk tabel `mst_coa`
--
ALTER TABLE `mst_coa`
  ADD CONSTRAINT `mst_coa_ibfk_1` FOREIGN KEY (`MST_ID_MASTER_COA`) REFERENCES `mst_coa` (`ID_MASTER_COA`);

--
-- Ketidakleluasaan untuk tabel `mst_inventaris`
--
ALTER TABLE `mst_inventaris`
  ADD CONSTRAINT `mst_inventaris_ibfk_1` FOREIGN KEY (`ID_KAT_BARANG`) REFERENCES `ref_kategori_barang` (`ID_KAT_BARANG`),
  ADD CONSTRAINT `mst_inventaris_ibfk_2` FOREIGN KEY (`ID_PEMBELIAN`) REFERENCES `tr_pembelian_inventaris` (`ID_PEMBELIAN`),
  ADD CONSTRAINT `mst_inventaris_ibfk_3` FOREIGN KEY (`ID_TR_LAPORAN`) REFERENCES `tr_laporan_kerusakan` (`ID_TR_LAPORAN`);

--
-- Ketidakleluasaan untuk tabel `mst_karyawan`
--
ALTER TABLE `mst_karyawan`
  ADD CONSTRAINT `mst_karyawan_ibfk_1` FOREIGN KEY (`ID_UNIT`) REFERENCES `mst_unit` (`ID_UNIT`);

--
-- Ketidakleluasaan untuk tabel `mst_kegiatan`
--
ALTER TABLE `mst_kegiatan`
  ADD CONSTRAINT `mst_kegiatan_ibfk_1` FOREIGN KEY (`MST_ID_KEGIATAN`) REFERENCES `mst_kegiatan` (`ID_KEGIATAN`);

--
-- Ketidakleluasaan untuk tabel `mst_kelas`
--
ALTER TABLE `mst_kelas`
  ADD CONSTRAINT `mst_kelas_ibfk_1` FOREIGN KEY (`ID_TINGKAT`) REFERENCES `mst_tingkat` (`ID_TINGKAT`);

--
-- Ketidakleluasaan untuk tabel `mst_koleksi_buku`
--
ALTER TABLE `mst_koleksi_buku`
  ADD CONSTRAINT `mst_koleksi_buku_ibfk_1` FOREIGN KEY (`ID_REF_KOLEKSI`) REFERENCES `ref_koleksi` (`ID_REF_KOLEKSI`);

--
-- Ketidakleluasaan untuk tabel `mst_koleksi_laporan`
--
ALTER TABLE `mst_koleksi_laporan`
  ADD CONSTRAINT `mst_koleksi_laporan_ibfk_1` FOREIGN KEY (`ID_PKL_SISWA`) REFERENCES `pkl_siswa` (`ID_PKL_SISWA`);

--
-- Ketidakleluasaan untuk tabel `mst_kriteria_ketuntasan`
--
ALTER TABLE `mst_kriteria_ketuntasan`
  ADD CONSTRAINT `mst_kriteria_ketuntasan_ibfk_1` FOREIGN KEY (`ID_ATP`) REFERENCES `mst_arah_tujuan_pembelajaran` (`ID_ATP`),
  ADD CONSTRAINT `mst_kriteria_ketuntasan_ibfk_2` FOREIGN KEY (`ID_MODUL_AJAR`) REFERENCES `modul_ajar` (`ID_MODUL_AJAR`);

--
-- Ketidakleluasaan untuk tabel `mst_mapel`
--
ALTER TABLE `mst_mapel`
  ADD CONSTRAINT `mst_mapel_ibfk_1` FOREIGN KEY (`ID_KURIKULUM`) REFERENCES `mst_kurikulum` (`ID_KURIKULUM`),
  ADD CONSTRAINT `mst_mapel_ibfk_2` FOREIGN KEY (`ID_PROG_KEAHLIAN`) REFERENCES `ref_program_keahlian` (`ID_PROG_KEAHLIAN`),
  ADD CONSTRAINT `mst_mapel_ibfk_3` FOREIGN KEY (`ID_KONSENTRASI_KEAHLIAN`) REFERENCES `ref_konsentrasi_keahlian` (`ID_KONSENTRASI_KEAHLIAN`);

--
-- Ketidakleluasaan untuk tabel `mst_pertanyaan_tracer`
--
ALTER TABLE `mst_pertanyaan_tracer`
  ADD CONSTRAINT `mst_pertanyaan_tracer_ibfk_1` FOREIGN KEY (`ID_TRACER`) REFERENCES `tr_tracer` (`ID_TRACER`);

--
-- Ketidakleluasaan untuk tabel `mst_program_kerja`
--
ALTER TABLE `mst_program_kerja`
  ADD CONSTRAINT `mst_program_kerja_ibfk_1` FOREIGN KEY (`ID_TA_ANGGARAN`) REFERENCES `ref_tahun_anggaran` (`ID_TA_ANGGARAN`),
  ADD CONSTRAINT `mst_program_kerja_ibfk_2` FOREIGN KEY (`ID_UNIT`) REFERENCES `mst_unit` (`ID_UNIT`),
  ADD CONSTRAINT `mst_program_kerja_ibfk_3` FOREIGN KEY (`ID_TAN`) REFERENCES `ref_tan` (`ID_TAN`),
  ADD CONSTRAINT `mst_program_kerja_ibfk_4` FOREIGN KEY (`ID_MASTER_COA`) REFERENCES `mst_coa` (`ID_MASTER_COA`),
  ADD CONSTRAINT `mst_program_kerja_ibfk_5` FOREIGN KEY (`ID_KEGIATAN`) REFERENCES `mst_kegiatan` (`ID_KEGIATAN`);

--
-- Ketidakleluasaan untuk tabel `mst_prota_prosem`
--
ALTER TABLE `mst_prota_prosem`
  ADD CONSTRAINT `mst_prota_prosem_ibfk_1` FOREIGN KEY (`ID_ATP`) REFERENCES `mst_arah_tujuan_pembelajaran` (`ID_ATP`),
  ADD CONSTRAINT `mst_prota_prosem_ibfk_2` FOREIGN KEY (`KODE_MAPEL`) REFERENCES `mst_mapel` (`KODE_MAPEL`);

--
-- Ketidakleluasaan untuk tabel `mst_siswa`
--
ALTER TABLE `mst_siswa`
  ADD CONSTRAINT `mst_siswa_ibfk_1` FOREIGN KEY (`ID_PENDAFTARAN`) REFERENCES `tr_pendaftaran` (`ID_PENDAFTARAN`),
  ADD CONSTRAINT `mst_siswa_ibfk_2` FOREIGN KEY (`KODE_TA`) REFERENCES `ref_ta` (`KODE_TA`);

--
-- Ketidakleluasaan untuk tabel `mst_si_menu`
--
ALTER TABLE `mst_si_menu`
  ADD CONSTRAINT `mst_si_menu_ibfk_1` FOREIGN KEY (`ID_SI`) REFERENCES `mst_si` (`ID_SI`);

--
-- Ketidakleluasaan untuk tabel `mst_tujuan_pembelajaran`
--
ALTER TABLE `mst_tujuan_pembelajaran`
  ADD CONSTRAINT `mst_tujuan_pembelajaran_ibfk_1` FOREIGN KEY (`ID_CAP_PEMB`) REFERENCES `mst_capaian_pembelajaran` (`ID_CAP_PEMB`);

--
-- Ketidakleluasaan untuk tabel `mst_unit`
--
ALTER TABLE `mst_unit`
  ADD CONSTRAINT `mst_unit_ibfk_1` FOREIGN KEY (`NIP_KARYAWAN`) REFERENCES `mst_karyawan` (`NIP_KARYAWAN`);

--
-- Ketidakleluasaan untuk tabel `nilai_kinerja_coffeeshop`
--
ALTER TABLE `nilai_kinerja_coffeeshop`
  ADD CONSTRAINT `nilai_kinerja_coffeeshop_ibfk_1` FOREIGN KEY (`ID_SISWA_TETAP`) REFERENCES `mst_siswa` (`ID_SISWA_TETAP`),
  ADD CONSTRAINT `nilai_kinerja_coffeeshop_ibfk_2` FOREIGN KEY (`ID_JADWAL_COFFEESHOP`) REFERENCES `jadwal_coffeeshop` (`ID_JADWAL_COFFEESHOP`);

--
-- Ketidakleluasaan untuk tabel `pendaf_pkl`
--
ALTER TABLE `pendaf_pkl`
  ADD CONSTRAINT `pendaf_pkl_ibfk_1` FOREIGN KEY (`KODE_TA`) REFERENCES `ref_ta` (`KODE_TA`);

--
-- Ketidakleluasaan untuk tabel `pkl_siswa`
--
ALTER TABLE `pkl_siswa`
  ADD CONSTRAINT `pkl_siswa_ibfk_1` FOREIGN KEY (`ID_PENDAF_PKL`) REFERENCES `pendaf_pkl` (`ID_PENDAF_PKL`),
  ADD CONSTRAINT `pkl_siswa_ibfk_2` FOREIGN KEY (`ID_SISWA_TETAP`) REFERENCES `mst_siswa` (`ID_SISWA_TETAP`),
  ADD CONSTRAINT `pkl_siswa_ibfk_3` FOREIGN KEY (`ID_MITRA_PKL`) REFERENCES `mitra_pkl` (`ID_MITRA_PKL`),
  ADD CONSTRAINT `pkl_siswa_ibfk_4` FOREIGN KEY (`NIP_KARYAWAN`) REFERENCES `mst_karyawan` (`NIP_KARYAWAN`);

--
-- Ketidakleluasaan untuk tabel `presensi_siswa`
--
ALTER TABLE `presensi_siswa`
  ADD CONSTRAINT `presensi_siswa_ibfk_1` FOREIGN KEY (`ID_TR_JADWAL`) REFERENCES `tr_jadwal` (`ID_TR_JADWAL`),
  ADD CONSTRAINT `presensi_siswa_ibfk_2` FOREIGN KEY (`ID_SISWA_KELAS`) REFERENCES `siswa_kelas` (`ID_SISWA_KELAS`);

--
-- Ketidakleluasaan untuk tabel `prestasi_calon_siswa`
--
ALTER TABLE `prestasi_calon_siswa`
  ADD CONSTRAINT `prestasi_calon_siswa_ibfk_1` FOREIGN KEY (`KODE_CALON`) REFERENCES `mst_calon_siswa` (`KODE_CALON`);

--
-- Ketidakleluasaan untuk tabel `rapor_integritas`
--
ALTER TABLE `rapor_integritas`
  ADD CONSTRAINT `rapor_integritas_ibfk_1` FOREIGN KEY (`ID_REF_INTEGRITAS`) REFERENCES `ref_integritas` (`ID_REF_INTEGRITAS`),
  ADD CONSTRAINT `rapor_integritas_ibfk_2` FOREIGN KEY (`ID_SISWA_TETAP`) REFERENCES `mst_siswa` (`ID_SISWA_TETAP`);

--
-- Ketidakleluasaan untuk tabel `ref_integritas`
--
ALTER TABLE `ref_integritas`
  ADD CONSTRAINT `ref_integritas_ibfk_1` FOREIGN KEY (`REF_ID_REF_INTEGRITAS`) REFERENCES `ref_integritas` (`ID_REF_INTEGRITAS`);

--
-- Ketidakleluasaan untuk tabel `ref_kecamatan`
--
ALTER TABLE `ref_kecamatan`
  ADD CONSTRAINT `ref_kecamatan_ibfk_1` FOREIGN KEY (`ID_KOTA_KAB`) REFERENCES `ref_kota_kab` (`ID_KOTA_KAB`);

--
-- Ketidakleluasaan untuk tabel `ref_kelurahan`
--
ALTER TABLE `ref_kelurahan`
  ADD CONSTRAINT `ref_kelurahan_ibfk_1` FOREIGN KEY (`ID_KECAMATAN`) REFERENCES `ref_kecamatan` (`ID_KECAMATAN`);

--
-- Ketidakleluasaan untuk tabel `ref_konsentrasi_keahlian`
--
ALTER TABLE `ref_konsentrasi_keahlian`
  ADD CONSTRAINT `ref_konsentrasi_keahlian_ibfk_1` FOREIGN KEY (`ID_PROG_KEAHLIAN`) REFERENCES `ref_program_keahlian` (`ID_PROG_KEAHLIAN`);

--
-- Ketidakleluasaan untuk tabel `ref_kota_kab`
--
ALTER TABLE `ref_kota_kab`
  ADD CONSTRAINT `ref_kota_kab_ibfk_1` FOREIGN KEY (`ID_PROVINSI`) REFERENCES `ref_provinsi` (`ID_PROVINSI`);

--
-- Ketidakleluasaan untuk tabel `ref_penerimaan`
--
ALTER TABLE `ref_penerimaan`
  ADD CONSTRAINT `ref_penerimaan_ibfk_1` FOREIGN KEY (`REF_ID_REF_PENERIMAAN`) REFERENCES `ref_penerimaan` (`ID_REF_PENERIMAAN`);

--
-- Ketidakleluasaan untuk tabel `ref_pm`
--
ALTER TABLE `ref_pm`
  ADD CONSTRAINT `ref_pm_ibfk_1` FOREIGN KEY (`REF_ID_REF_PM`) REFERENCES `ref_pm` (`ID_REF_PM`);

--
-- Ketidakleluasaan untuk tabel `ref_program_keahlian`
--
ALTER TABLE `ref_program_keahlian`
  ADD CONSTRAINT `ref_program_keahlian_ibfk_1` FOREIGN KEY (`ID_KURIKULUM`) REFERENCES `mst_kurikulum` (`ID_KURIKULUM`);

--
-- Ketidakleluasaan untuk tabel `ref_sumber_dana`
--
ALTER TABLE `ref_sumber_dana`
  ADD CONSTRAINT `ref_sumber_dana_ibfk_1` FOREIGN KEY (`REF_ID_REF_DANA`) REFERENCES `ref_sumber_dana` (`ID_REF_DANA`);

--
-- Ketidakleluasaan untuk tabel `ref_tarif`
--
ALTER TABLE `ref_tarif`
  ADD CONSTRAINT `ref_tarif_ibfk_1` FOREIGN KEY (`ID_JENIS_TARIF`) REFERENCES `ref_jenis_tarif` (`ID_JENIS_TARIF`),
  ADD CONSTRAINT `ref_tarif_ibfk_2` FOREIGN KEY (`ID_TA_ANGGARAN`) REFERENCES `ref_tahun_anggaran` (`ID_TA_ANGGARAN`);

--
-- Ketidakleluasaan untuk tabel `siswa_kelas`
--
ALTER TABLE `siswa_kelas`
  ADD CONSTRAINT `siswa_kelas_ibfk_1` FOREIGN KEY (`ID_SISWA_TETAP`) REFERENCES `mst_siswa` (`ID_SISWA_TETAP`),
  ADD CONSTRAINT `siswa_kelas_ibfk_2` FOREIGN KEY (`ID_KELAS`) REFERENCES `mst_kelas` (`ID_KELAS`),
  ADD CONSTRAINT `siswa_kelas_ibfk_3` FOREIGN KEY (`KODE_TA`) REFERENCES `ref_ta` (`KODE_TA`);

--
-- Ketidakleluasaan untuk tabel `stok_menu`
--
ALTER TABLE `stok_menu`
  ADD CONSTRAINT `stok_menu_ibfk_1` FOREIGN KEY (`ID_MENU_COFFEESHOP`) REFERENCES `menu_coffeeshop` (`ID_MENU_COFFEESHOP`);

--
-- Ketidakleluasaan untuk tabel `tagihan_siswa`
--
ALTER TABLE `tagihan_siswa`
  ADD CONSTRAINT `tagihan_siswa_ibfk_1` FOREIGN KEY (`ID_SISWA_TETAP`) REFERENCES `mst_siswa` (`ID_SISWA_TETAP`),
  ADD CONSTRAINT `tagihan_siswa_ibfk_2` FOREIGN KEY (`ID_JENIS_PEMBAYARAN`) REFERENCES `ref_jenis_pembayaran` (`ID_JENIS_PEMBAYARAN`);

--
-- Ketidakleluasaan untuk tabel `tr_cicilan`
--
ALTER TABLE `tr_cicilan`
  ADD CONSTRAINT `tr_cicilan_ibfk_1` FOREIGN KEY (`ID_PEMBAYARAN`) REFERENCES `tr_pembayaran` (`ID_PEMBAYARAN`);

--
-- Ketidakleluasaan untuk tabel `tr_evaluasi_mandiri`
--
ALTER TABLE `tr_evaluasi_mandiri`
  ADD CONSTRAINT `tr_evaluasi_mandiri_ibfk_1` FOREIGN KEY (`NIP_KARYAWAN`) REFERENCES `mst_karyawan` (`NIP_KARYAWAN`);

--
-- Ketidakleluasaan untuk tabel `tr_ijin_cuti`
--
ALTER TABLE `tr_ijin_cuti`
  ADD CONSTRAINT `tr_ijin_cuti_ibfk_1` FOREIGN KEY (`NIP_KARYAWAN`) REFERENCES `mst_karyawan` (`NIP_KARYAWAN`);

--
-- Ketidakleluasaan untuk tabel `tr_jabatan`
--
ALTER TABLE `tr_jabatan`
  ADD CONSTRAINT `tr_jabatan_ibfk_1` FOREIGN KEY (`ID_JABATAN`) REFERENCES `ref_jabatan_str` (`ID_JABATAN`),
  ADD CONSTRAINT `tr_jabatan_ibfk_2` FOREIGN KEY (`NIP_KARYAWAN`) REFERENCES `mst_karyawan` (`NIP_KARYAWAN`);

--
-- Ketidakleluasaan untuk tabel `tr_jadwal`
--
ALTER TABLE `tr_jadwal`
  ADD CONSTRAINT `tr_jadwal_ibfk_1` FOREIGN KEY (`NIP_KARYAWAN`) REFERENCES `mst_karyawan` (`NIP_KARYAWAN`),
  ADD CONSTRAINT `tr_jadwal_ibfk_2` FOREIGN KEY (`KODE_MAPEL`) REFERENCES `mst_mapel` (`KODE_MAPEL`),
  ADD CONSTRAINT `tr_jadwal_ibfk_3` FOREIGN KEY (`ID_KELAS`) REFERENCES `mst_kelas` (`ID_KELAS`);

--
-- Ketidakleluasaan untuk tabel `tr_jurnal_karyawan`
--
ALTER TABLE `tr_jurnal_karyawan`
  ADD CONSTRAINT `tr_jurnal_karyawan_ibfk_1` FOREIGN KEY (`NIP_KARYAWAN`) REFERENCES `mst_karyawan` (`NIP_KARYAWAN`);

--
-- Ketidakleluasaan untuk tabel `tr_jurnal_manajemen`
--
ALTER TABLE `tr_jurnal_manajemen`
  ADD CONSTRAINT `tr_jurnal_manajemen_ibfk_1` FOREIGN KEY (`NIP_KARYAWAN`) REFERENCES `mst_karyawan` (`NIP_KARYAWAN`);

--
-- Ketidakleluasaan untuk tabel `tr_jurnal_mengajar`
--
ALTER TABLE `tr_jurnal_mengajar`
  ADD CONSTRAINT `tr_jurnal_mengajar_ibfk_1` FOREIGN KEY (`NIP_KARYAWAN`) REFERENCES `mst_karyawan` (`NIP_KARYAWAN`);

--
-- Ketidakleluasaan untuk tabel `tr_jurnal_walikelas`
--
ALTER TABLE `tr_jurnal_walikelas`
  ADD CONSTRAINT `tr_jurnal_walikelas_ibfk_1` FOREIGN KEY (`NIP_KARYAWAN`) REFERENCES `mst_karyawan` (`NIP_KARYAWAN`);

--
-- Ketidakleluasaan untuk tabel `tr_kunjungan_perpus`
--
ALTER TABLE `tr_kunjungan_perpus`
  ADD CONSTRAINT `tr_kunjungan_perpus_ibfk_1` FOREIGN KEY (`ID_SISWA_TETAP`) REFERENCES `mst_siswa` (`ID_SISWA_TETAP`);

--
-- Ketidakleluasaan untuk tabel `tr_laporan_kerusakan`
--
ALTER TABLE `tr_laporan_kerusakan`
  ADD CONSTRAINT `tr_laporan_kerusakan_ibfk_1` FOREIGN KEY (`NIP_KARYAWAN`) REFERENCES `mst_karyawan` (`NIP_KARYAWAN`);

--
-- Ketidakleluasaan untuk tabel `tr_lesson_plan`
--
ALTER TABLE `tr_lesson_plan`
  ADD CONSTRAINT `tr_lesson_plan_ibfk_1` FOREIGN KEY (`ID_ATP`) REFERENCES `mst_arah_tujuan_pembelajaran` (`ID_ATP`),
  ADD CONSTRAINT `tr_lesson_plan_ibfk_2` FOREIGN KEY (`KODE_MAPEL`) REFERENCES `mst_mapel` (`KODE_MAPEL`),
  ADD CONSTRAINT `tr_lesson_plan_ibfk_3` FOREIGN KEY (`ID_KELAS`) REFERENCES `mst_kelas` (`ID_KELAS`);

--
-- Ketidakleluasaan untuk tabel `tr_pembayaran`
--
ALTER TABLE `tr_pembayaran`
  ADD CONSTRAINT `tr_pembayaran_ibfk_1` FOREIGN KEY (`ID_SISWA_TETAP`) REFERENCES `mst_siswa` (`ID_SISWA_TETAP`),
  ADD CONSTRAINT `tr_pembayaran_ibfk_2` FOREIGN KEY (`KODE_TA`) REFERENCES `ref_ta` (`KODE_TA`),
  ADD CONSTRAINT `tr_pembayaran_ibfk_3` FOREIGN KEY (`ID_JENIS_PEMBAYARAN`) REFERENCES `ref_jenis_pembayaran` (`ID_JENIS_PEMBAYARAN`),
  ADD CONSTRAINT `tr_pembayaran_ibfk_4` FOREIGN KEY (`ID_TAGIHAN_SISWA`) REFERENCES `tagihan_siswa` (`ID_TAGIHAN_SISWA`),
  ADD CONSTRAINT `tr_pembayaran_ibfk_5` FOREIGN KEY (`REF_ID_JENIS_PEMBAYARAN`) REFERENCES `ref_jenis_pembayaran` (`ID_JENIS_PEMBAYARAN`);

--
-- Ketidakleluasaan untuk tabel `tr_pembelian_bahan_baku`
--
ALTER TABLE `tr_pembelian_bahan_baku`
  ADD CONSTRAINT `tr_pembelian_bahan_baku_ibfk_1` FOREIGN KEY (`ID_JADWAL_COFFEESHOP`) REFERENCES `jadwal_coffeeshop` (`ID_JADWAL_COFFEESHOP`);

--
-- Ketidakleluasaan untuk tabel `tr_pembelian_inventaris`
--
ALTER TABLE `tr_pembelian_inventaris`
  ADD CONSTRAINT `tr_pembelian_inventaris_ibfk_1` FOREIGN KEY (`ID_REF_PEMBELIAN`) REFERENCES `ref_pembelian` (`ID_REF_PEMBELIAN`);

--
-- Ketidakleluasaan untuk tabel `tr_peminjaman`
--
ALTER TABLE `tr_peminjaman`
  ADD CONSTRAINT `tr_peminjaman_ibfk_1` FOREIGN KEY (`ID_SISWA_TETAP`) REFERENCES `mst_siswa` (`ID_SISWA_TETAP`),
  ADD CONSTRAINT `tr_peminjaman_ibfk_2` FOREIGN KEY (`ID_CP_KOLEKSI`) REFERENCES `cp_koleksi` (`ID_CP_KOLEKSI`),
  ADD CONSTRAINT `tr_peminjaman_ibfk_3` FOREIGN KEY (`NIP_KARYAWAN`) REFERENCES `mst_karyawan` (`NIP_KARYAWAN`);

--
-- Ketidakleluasaan untuk tabel `tr_peminjaman_inventaris`
--
ALTER TABLE `tr_peminjaman_inventaris`
  ADD CONSTRAINT `tr_peminjaman_inventaris_ibfk_1` FOREIGN KEY (`NIP_KARYAWAN`) REFERENCES `mst_karyawan` (`NIP_KARYAWAN`);

--
-- Ketidakleluasaan untuk tabel `tr_pemusnahan_buku`
--
ALTER TABLE `tr_pemusnahan_buku`
  ADD CONSTRAINT `tr_pemusnahan_buku_ibfk_1` FOREIGN KEY (`ID_CP_KOLEKSI`) REFERENCES `cp_koleksi` (`ID_CP_KOLEKSI`);

--
-- Ketidakleluasaan untuk tabel `tr_pendaftaran`
--
ALTER TABLE `tr_pendaftaran`
  ADD CONSTRAINT `tr_pendaftaran_ibfk_1` FOREIGN KEY (`KODE_CALON`) REFERENCES `mst_calon_siswa` (`KODE_CALON`),
  ADD CONSTRAINT `tr_pendaftaran_ibfk_2` FOREIGN KEY (`KODE_TA`) REFERENCES `ref_ta` (`KODE_TA`);

--
-- Ketidakleluasaan untuk tabel `tr_penempatan_inventaris`
--
ALTER TABLE `tr_penempatan_inventaris`
  ADD CONSTRAINT `tr_penempatan_inventaris_ibfk_1` FOREIGN KEY (`ID_INVENTARIS`) REFERENCES `mst_inventaris` (`ID_INVENTARIS`),
  ADD CONSTRAINT `tr_penempatan_inventaris_ibfk_2` FOREIGN KEY (`ID_RUANG`) REFERENCES `mst_ruang` (`ID_RUANG`);

--
-- Ketidakleluasaan untuk tabel `tr_penerimaan`
--
ALTER TABLE `tr_penerimaan`
  ADD CONSTRAINT `tr_penerimaan_ibfk_1` FOREIGN KEY (`ID_REF_PENERIMAAN`) REFERENCES `ref_penerimaan` (`ID_REF_PENERIMAAN`),
  ADD CONSTRAINT `tr_penerimaan_ibfk_2` FOREIGN KEY (`ID_REF_DANA`) REFERENCES `ref_sumber_dana` (`ID_REF_DANA`);

--
-- Ketidakleluasaan untuk tabel `tr_penghapusan_inventaris`
--
ALTER TABLE `tr_penghapusan_inventaris`
  ADD CONSTRAINT `tr_penghapusan_inventaris_ibfk_1` FOREIGN KEY (`ID_INVENTARIS`) REFERENCES `mst_inventaris` (`ID_INVENTARIS`);

--
-- Ketidakleluasaan untuk tabel `tr_penjualan_coffeeshop`
--
ALTER TABLE `tr_penjualan_coffeeshop`
  ADD CONSTRAINT `tr_penjualan_coffeeshop_ibfk_1` FOREIGN KEY (`ID_JADWAL_COFFEESHOP`) REFERENCES `jadwal_coffeeshop` (`ID_JADWAL_COFFEESHOP`),
  ADD CONSTRAINT `tr_penjualan_coffeeshop_ibfk_2` FOREIGN KEY (`ID_DISKON`) REFERENCES `diskon` (`ID_DISKON`);

--
-- Ketidakleluasaan untuk tabel `tr_pkg`
--
ALTER TABLE `tr_pkg`
  ADD CONSTRAINT `tr_pkg_ibfk_1` FOREIGN KEY (`NIP_KARYAWAN`) REFERENCES `mst_karyawan` (`NIP_KARYAWAN`),
  ADD CONSTRAINT `tr_pkg_ibfk_2` FOREIGN KEY (`KODE_TA`) REFERENCES `ref_ta` (`KODE_TA`);

--
-- Ketidakleluasaan untuk tabel `tr_pm`
--
ALTER TABLE `tr_pm`
  ADD CONSTRAINT `tr_pm_ibfk_1` FOREIGN KEY (`ID_PROGRAM_KERJA`) REFERENCES `mst_program_kerja` (`ID_PROGRAM_KERJA`),
  ADD CONSTRAINT `tr_pm_ibfk_2` FOREIGN KEY (`ID_REF_PM`) REFERENCES `ref_pm` (`ID_REF_PM`);

--
-- Ketidakleluasaan untuk tabel `tr_presensi_karyawan`
--
ALTER TABLE `tr_presensi_karyawan`
  ADD CONSTRAINT `tr_presensi_karyawan_ibfk_1` FOREIGN KEY (`NIP_KARYAWAN`) REFERENCES `mst_karyawan` (`NIP_KARYAWAN`);

--
-- Ketidakleluasaan untuk tabel `tr_prestasi_pelanggaran_siswa`
--
ALTER TABLE `tr_prestasi_pelanggaran_siswa`
  ADD CONSTRAINT `tr_prestasi_pelanggaran_siswa_ibfk_1` FOREIGN KEY (`KODE_TA`) REFERENCES `ref_ta` (`KODE_TA`);

--
-- Ketidakleluasaan untuk tabel `tr_prestasi_pelatihan_karyawan`
--
ALTER TABLE `tr_prestasi_pelatihan_karyawan`
  ADD CONSTRAINT `tr_prestasi_pelatihan_karyawan_ibfk_1` FOREIGN KEY (`NIP_KARYAWAN`) REFERENCES `mst_karyawan` (`NIP_KARYAWAN`);

--
-- Ketidakleluasaan untuk tabel `tr_rapor`
--
ALTER TABLE `tr_rapor`
  ADD CONSTRAINT `tr_rapor_ibfk_1` FOREIGN KEY (`ID_SISWA_KELAS`) REFERENCES `siswa_kelas` (`ID_SISWA_KELAS`),
  ADD CONSTRAINT `tr_rapor_ibfk_2` FOREIGN KEY (`KODE_MAPEL`) REFERENCES `mst_mapel` (`KODE_MAPEL`);

--
-- Ketidakleluasaan untuk tabel `tr_stock_opname`
--
ALTER TABLE `tr_stock_opname`
  ADD CONSTRAINT `tr_stock_opname_ibfk_1` FOREIGN KEY (`ID_INVENTARIS`) REFERENCES `mst_inventaris` (`ID_INVENTARIS`);

--
-- Ketidakleluasaan untuk tabel `tr_tracer`
--
ALTER TABLE `tr_tracer`
  ADD CONSTRAINT `tr_tracer_ibfk_1` FOREIGN KEY (`ID_MST_PERTANYAAN`) REFERENCES `mst_pertanyaan_tracer` (`ID_MST_PERTANYAAN`),
  ADD CONSTRAINT `tr_tracer_ibfk_2` FOREIGN KEY (`ID_SISWA_TETAP`) REFERENCES `mst_siswa` (`ID_SISWA_TETAP`);

--
-- Ketidakleluasaan untuk tabel `tr_wawancara`
--
ALTER TABLE `tr_wawancara`
  ADD CONSTRAINT `tr_wawancara_ibfk_1` FOREIGN KEY (`ID_PENDAFTARAN`) REFERENCES `tr_pendaftaran` (`ID_PENDAFTARAN`),
  ADD CONSTRAINT `tr_wawancara_ibfk_2` FOREIGN KEY (`NIP_KARYAWAN`) REFERENCES `mst_karyawan` (`NIP_KARYAWAN`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
