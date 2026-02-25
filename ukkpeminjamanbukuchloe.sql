-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 25, 2026 at 06:15 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ukkpeminjamanbukuchloe`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `log_type` varchar(255) NOT NULL,
  `activity` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `module` varchar(255) DEFAULT NULL,
  `performed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `performed_by_type` varchar(255) DEFAULT NULL,
  `target_id` bigint(20) UNSIGNED DEFAULT NULL,
  `target_type` varchar(255) DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `ip_address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `log_type`, `activity`, `description`, `module`, `performed_by`, `performed_by_type`, `target_id`, `target_type`, `metadata`, `ip_address`, `created_at`, `updated_at`) VALUES
(1, 'security', 'user_logout', 'User admin logged out', 'authentication', 1, 'admin', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 08:21:43', '2026-02-25 08:21:43'),
(2, 'security', 'user_login', 'User chloe logged in successfully', 'authentication', 51, 'member', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 08:26:19', '2026-02-25 08:26:19'),
(3, 'transaction', 'borrow', 'Member meminjam buku: Ekonomi Kelas XI', 'transactions', NULL, NULL, 51, 'member', '{\"book_id\":274,\"book_title\":\"Ekonomi Kelas XI\",\"transaction_code\":\"TRX20260225152633780\"}', '127.0.0.1', '2026-02-25 08:26:33', '2026-02-25 08:26:33'),
(4, 'transaction', 'return', 'Member mengembalikan buku: Ekonomi Kelas XI', 'transactions', NULL, NULL, 51, 'member', '{\"book_id\":274,\"book_title\":\"Ekonomi Kelas XI\",\"transaction_code\":\"TRX20260225152633780\",\"fine\":0,\"days_overdue\":0}', '127.0.0.1', '2026-02-25 08:26:43', '2026-02-25 08:26:43'),
(5, 'transaction', 'borrow', 'Member meminjam buku: Kimia untuk SMA Kelas XII', 'transactions', NULL, NULL, 51, 'member', '{\"book_id\":257,\"book_title\":\"Kimia untuk SMA Kelas XII\",\"transaction_code\":\"TRX20260225152646212\"}', '127.0.0.1', '2026-02-25 08:26:46', '2026-02-25 08:26:46'),
(6, 'security', 'user_login', 'User chloe logged in successfully', 'authentication', 51, 'member', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 08:34:04', '2026-02-25 08:34:04'),
(7, 'transaction', 'borrow', 'Member meminjam buku: Kimia untuk SMA Kelas XI', 'transactions', NULL, NULL, 51, 'member', '{\"book_id\":256,\"book_title\":\"Kimia untuk SMA Kelas XI\",\"transaction_code\":\"TRX20260225153427194\"}', '127.0.0.1', '2026-02-25 08:34:27', '2026-02-25 08:34:27'),
(8, 'transaction', 'return', 'Member mengembalikan buku: Kimia untuk SMA Kelas XI', 'transactions', NULL, NULL, 51, 'member', '{\"book_id\":256,\"book_title\":\"Kimia untuk SMA Kelas XI\",\"transaction_code\":\"TRX20260225153427194\",\"fine\":2000,\"days_overdue\":2}', '127.0.0.1', '2026-02-25 08:35:24', '2026-02-25 08:35:24'),
(9, 'transaction', 'borrow', 'Member meminjam buku: Kimia untuk SMA Kelas XII', 'transactions', NULL, NULL, 51, 'member', '{\"book_id\":257,\"book_title\":\"Kimia untuk SMA Kelas XII\",\"transaction_code\":\"TRX20260225153533896\"}', '127.0.0.1', '2026-02-25 08:35:33', '2026-02-25 08:35:33'),
(10, 'security', 'user_login', 'User admin logged in successfully', 'authentication', 1, 'admin', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 08:42:08', '2026-02-25 08:42:08'),
(11, 'user_management', 'delete_book', 'Menghapus buku: Kimia untuk SMA Kelas XI', 'books', 1, 'admin', NULL, NULL, '{\"deleted_book_data\":{\"id\":256,\"kode_buku\":\"BK055\",\"judul\":\"Kimia untuk SMA Kelas XI\",\"pengarang\":\"Tim Guru Kimia\",\"penerbit\":\"Erlangga\",\"tahun_terbit\":2014,\"isbn\":\"9781035673787\",\"cover_image\":\"1772002420_C0045100110.png\",\"deleted_at\":null,\"deskripsi\":\"Buku Kimia untuk SMA Kelas XI karya Tim Guru Kimia. Penerbit Erlangga.\",\"stok\":7,\"kategori\":\"Pelajaran\",\"lokasi_rak\":\"F5\",\"status\":\"tersedia\",\"created_at\":\"2026-02-25T15:18:59.000000Z\",\"updated_at\":\"2026-02-25T15:35:24.000000Z\"}}', '127.0.0.1', '2026-02-25 08:56:57', '2026-02-25 08:56:57'),
(12, 'security', 'user_logout', 'User admin logged out', 'authentication', 1, 'admin', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:12:24', '2026-02-25 09:12:24'),
(13, 'security', 'user_login', 'User chloe logged in successfully', 'authentication', 51, 'member', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:14:51', '2026-02-25 09:14:51'),
(14, 'transaction', 'return', 'Member mengembalikan buku: Kimia untuk SMA Kelas XII', 'transactions', NULL, NULL, 51, 'member', '{\"book_id\":257,\"book_title\":\"Kimia untuk SMA Kelas XII\",\"transaction_code\":\"TRX20260225153533896\",\"fine\":-3678.5589788078705,\"days_overdue\":0}', '127.0.0.1', '2026-02-25 09:17:07', '2026-02-25 09:17:07'),
(15, 'transaction', 'borrow', 'Member meminjam buku: Biologi untuk SMA Kelas X', 'transactions', NULL, NULL, 51, 'member', '{\"book_id\":258,\"book_title\":\"Biologi untuk SMA Kelas X\",\"transaction_code\":\"TRX20260225161717346\"}', '127.0.0.1', '2026-02-25 09:17:17', '2026-02-25 09:17:17'),
(16, 'security', 'user_logout', 'User chloe logged out', 'authentication', 51, 'member', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:24:44', '2026-02-25 09:24:44'),
(17, 'security', 'user_login', 'User admin logged in successfully', 'authentication', 1, 'admin', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:25:28', '2026-02-25 09:25:28'),
(18, 'security', 'user_logout', 'User admin logged out', 'authentication', 1, 'admin', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:31:17', '2026-02-25 09:31:17'),
(19, 'security', 'user_login', 'User chloe logged in successfully', 'authentication', 51, 'member', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:31:32', '2026-02-25 09:31:32'),
(20, 'transaction', 'borrow', 'Member meminjam buku: Kimia untuk SMA Kelas XII', 'transactions', NULL, NULL, 51, 'member', '{\"book_id\":257,\"book_title\":\"Kimia untuk SMA Kelas XII\",\"transaction_code\":\"TRX20260225163142580\"}', '127.0.0.1', '2026-02-25 09:31:42', '2026-02-25 09:31:42'),
(21, 'transaction', 'borrow', 'Member meminjam buku: Biologi untuk SMA Kelas XI', 'transactions', NULL, NULL, 51, 'member', '{\"book_id\":259,\"book_title\":\"Biologi untuk SMA Kelas XI\",\"transaction_code\":\"TRX20260225163218996\"}', '127.0.0.1', '2026-02-25 09:32:18', '2026-02-25 09:32:18'),
(22, 'security', 'user_logout', 'User chloe logged out', 'authentication', 51, 'member', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:33:31', '2026-02-25 09:33:31'),
(23, 'security', 'user_login', 'User admin logged in successfully', 'authentication', 1, 'admin', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:33:37', '2026-02-25 09:33:37'),
(24, 'user_management', 'create_book', 'Menambah buku baru: d', 'books', 1, 'admin', NULL, NULL, '{\"book_id\":302,\"kode_buku\":\"d\",\"judul\":\"d\",\"pengarang\":\"d\",\"penerbit\":\"d\",\"stok\":1}', '127.0.0.1', '2026-02-25 09:40:57', '2026-02-25 09:40:57'),
(25, 'user_management', 'update_book', 'Mengupdate buku: d', 'books', 1, 'admin', NULL, NULL, '{\"book_id\":302,\"old_data\":{\"id\":302,\"kode_buku\":\"d\",\"judul\":\"d\",\"pengarang\":\"d\",\"penerbit\":\"d\",\"tahun_terbit\":2026,\"isbn\":\"d\",\"cover_image\":\"1772037657_chefria.jpg\",\"deleted_at\":null,\"deskripsi\":\"d\",\"stok\":1,\"kategori\":\"referensi\",\"lokasi_rak\":\"dd\",\"status\":\"tersedia\",\"created_at\":\"2026-02-25T16:40:57.000000Z\",\"updated_at\":\"2026-02-25T16:40:57.000000Z\"},\"new_data\":{\"_token\":\"Z6nfyutBtRVPQQkYgXGm2bKHZGwsGldvWCeu4UPm\",\"_method\":\"PUT\",\"kode_buku\":\"dd\",\"isbn\":\"d\",\"judul\":\"d\",\"pengarang\":\"d\",\"penerbit\":\"d\",\"tahun_terbit\":\"2026\",\"stok\":\"1\",\"kategori\":\"referensi\",\"lokasi_rak\":\"dd\",\"status\":\"tersedia\",\"deskripsi\":\"d\"}}', '127.0.0.1', '2026-02-25 09:41:03', '2026-02-25 09:41:03'),
(26, 'user_management', 'delete_book', 'Menghapus buku: d', 'books', 1, 'admin', NULL, NULL, '{\"deleted_book_data\":{\"id\":302,\"kode_buku\":\"dd\",\"judul\":\"d\",\"pengarang\":\"d\",\"penerbit\":\"d\",\"tahun_terbit\":2026,\"isbn\":\"d\",\"cover_image\":\"1772037657_chefria.jpg\",\"deleted_at\":null,\"deskripsi\":\"d\",\"stok\":1,\"kategori\":\"referensi\",\"lokasi_rak\":\"dd\",\"status\":\"tersedia\",\"created_at\":\"2026-02-25T16:40:57.000000Z\",\"updated_at\":\"2026-02-25T16:41:03.000000Z\"}}', '127.0.0.1', '2026-02-25 09:41:06', '2026-02-25 09:41:06'),
(27, 'user_management', 'create_member', 'Menambah member baru: dd', 'members', 1, 'admin', NULL, NULL, '{\"member_id\":52,\"nisn\":\"dd\",\"username\":\"dd\",\"nama_lengkap\":\"dd\",\"kelas\":\"dd\",\"jurusan\":\"d\"}', '127.0.0.1', '2026-02-25 09:41:37', '2026-02-25 09:41:37'),
(28, 'security', 'user_logout', 'User admin logged out', 'authentication', 1, 'admin', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:41:48', '2026-02-25 09:41:48'),
(29, 'security', 'user_login', 'User dd logged in successfully', 'authentication', 52, 'member', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:41:54', '2026-02-25 09:41:54'),
(30, 'security', 'user_logout', 'User dd logged out', 'authentication', 52, 'member', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:41:59', '2026-02-25 09:41:59'),
(31, 'security', 'user_login', 'User admin logged in successfully', 'authentication', 1, 'admin', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:42:14', '2026-02-25 09:42:14'),
(32, 'security', 'user_logout', 'User admin logged out', 'authentication', 1, 'admin', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:44:02', '2026-02-25 09:44:02'),
(33, 'security', 'user_login', 'User chloe logged in successfully', 'authentication', 51, 'member', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:44:10', '2026-02-25 09:44:10'),
(34, 'security', 'user_logout', 'User chloe logged out', 'authentication', 51, 'member', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:45:22', '2026-02-25 09:45:22'),
(35, 'security', 'user_login', 'User admin logged in successfully', 'authentication', 1, 'admin', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:45:36', '2026-02-25 09:45:36'),
(36, 'security', 'user_logout', 'User admin logged out', 'authentication', 1, 'admin', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:46:02', '2026-02-25 09:46:02'),
(37, 'security', 'user_login', 'User chloe logged in successfully', 'authentication', 51, 'member', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:46:09', '2026-02-25 09:46:09'),
(38, 'transaction', 'return', 'Member mengembalikan buku: Biologi untuk SMA Kelas X', 'transactions', NULL, NULL, 51, 'member', '{\"book_id\":258,\"book_title\":\"Biologi untuk SMA Kelas X\",\"transaction_code\":\"TRX20260225161717346\",\"fine\":3699.145128391204,\"days_overdue\":3.699145128391204}', '127.0.0.1', '2026-02-25 09:46:46', '2026-02-25 09:46:46'),
(39, 'transaction', 'return', 'Member mengembalikan buku: Edensor', 'transactions', NULL, NULL, 51, 'member', '{\"book_id\":204,\"book_title\":\"Edensor\",\"transaction_code\":\"TRX20260225164235567\",\"fine\":0,\"days_overdue\":0}', '127.0.0.1', '2026-02-25 09:46:56', '2026-02-25 09:46:56'),
(40, 'security', 'user_logout', 'User chloe logged out', 'authentication', 51, 'member', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:47:01', '2026-02-25 09:47:01'),
(41, 'security', 'user_login', 'User admin logged in successfully', 'authentication', 1, 'admin', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:47:08', '2026-02-25 09:47:08'),
(42, 'security', 'user_logout', 'User admin logged out', 'authentication', 1, 'admin', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:47:32', '2026-02-25 09:47:32'),
(43, 'security', 'user_login', 'User chloe logged in successfully', 'authentication', 51, 'member', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:47:41', '2026-02-25 09:47:41'),
(44, 'transaction', 'return', 'Member mengembalikan buku: Biologi untuk SMA Kelas XI', 'transactions', NULL, NULL, 51, 'member', '{\"book_id\":259,\"book_title\":\"Biologi untuk SMA Kelas XI\",\"transaction_code\":\"TRX20260225163218996\",\"fine\":2702.5316711921296,\"days_overdue\":2.7025316711921294}', '127.0.0.1', '2026-02-25 09:51:38', '2026-02-25 09:51:38'),
(45, 'transaction', 'return', 'Member mengembalikan buku: Kimia untuk SMA Kelas XII', 'transactions', NULL, NULL, 51, 'member', '{\"book_id\":257,\"book_title\":\"Kimia untuk SMA Kelas XII\",\"transaction_code\":\"TRX20260225163142580\",\"fine\":5702.556689965279,\"days_overdue\":5.702556689965278}', '127.0.0.1', '2026-02-25 09:51:40', '2026-02-25 09:51:40'),
(46, 'transaction', 'borrow', 'Member meminjam buku: Biologi untuk SMA Kelas XI', 'transactions', NULL, NULL, 51, 'member', '{\"book_id\":259,\"book_title\":\"Biologi untuk SMA Kelas XI\",\"transaction_code\":\"TRX20260225165217911\"}', '127.0.0.1', '2026-02-25 09:52:17', '2026-02-25 09:52:17'),
(47, 'security', 'user_logout', 'User chloe logged out', 'authentication', 51, 'member', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:52:59', '2026-02-25 09:52:59'),
(48, 'security', 'user_login', 'User admin logged in successfully', 'authentication', 1, 'admin', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 09:53:06', '2026-02-25 09:53:06'),
(49, 'transaction', 'payment_approved_auto_return', 'Pembayaran PAY1772038373444 disetujui dan buku Biologi untuk SMA Kelas XI dikembalikan otomatis', 'payments', NULL, 'admin', 210, 'transaction', NULL, NULL, '2026-02-25 10:02:49', '2026-02-25 10:02:49'),
(50, 'security', 'user_logout', 'User admin logged out', 'authentication', 1, 'admin', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 10:02:57', '2026-02-25 10:02:57'),
(51, 'security', 'user_login', 'User chloe logged in successfully', 'authentication', 51, 'member', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 10:03:06', '2026-02-25 10:03:06'),
(52, 'transaction', 'borrow', 'Member meminjam buku: Biologi untuk SMA Kelas X', 'transactions', NULL, NULL, 51, 'member', '{\"book_id\":258,\"book_title\":\"Biologi untuk SMA Kelas X\",\"transaction_code\":\"TRX20260225170802292\"}', '127.0.0.1', '2026-02-25 10:08:02', '2026-02-25 10:08:02'),
(53, 'transaction', 'borrow', 'Member meminjam buku: Biologi untuk SMA Kelas X', 'transactions', NULL, NULL, 51, 'member', '{\"book_id\":258,\"book_title\":\"Biologi untuk SMA Kelas X\",\"transaction_code\":\"TRX20260225170813434\"}', '127.0.0.1', '2026-02-25 10:08:13', '2026-02-25 10:08:13'),
(54, 'transaction', 'return', 'Member mengembalikan buku: Biologi untuk SMA Kelas X', 'transactions', NULL, NULL, 51, 'member', '{\"book_id\":258,\"book_title\":\"Biologi untuk SMA Kelas X\",\"transaction_code\":\"TRX20260225170802292\",\"fine\":0,\"days_overdue\":0}', '127.0.0.1', '2026-02-25 10:08:19', '2026-02-25 10:08:19'),
(55, 'transaction', 'borrow', 'Member meminjam buku: Biologi untuk SMA Kelas XI', 'transactions', NULL, NULL, 51, 'member', '{\"book_id\":259,\"book_title\":\"Biologi untuk SMA Kelas XI\",\"transaction_code\":\"TRX20260225170856499\"}', '127.0.0.1', '2026-02-25 10:08:56', '2026-02-25 10:08:56'),
(56, 'transaction', 'borrow', 'Member meminjam buku: Biologi untuk SMA Kelas X', 'transactions', NULL, NULL, 51, 'member', '{\"book_id\":258,\"book_title\":\"Biologi untuk SMA Kelas X\",\"transaction_code\":\"TRX20260225171407682\"}', '127.0.0.1', '2026-02-25 10:14:07', '2026-02-25 10:14:07'),
(57, 'transaction', 'return', 'Member mengembalikan buku: Biologi untuk SMA Kelas X', 'transactions', NULL, NULL, 51, 'member', '{\"book_id\":258,\"book_title\":\"Biologi untuk SMA Kelas X\",\"transaction_code\":\"TRX20260225171407682\",\"fine\":0,\"days_overdue\":0}', '127.0.0.1', '2026-02-25 10:14:11', '2026-02-25 10:14:11'),
(58, 'security', 'user_logout', 'User chloe logged out', 'authentication', 51, 'member', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 10:14:13', '2026-02-25 10:14:13'),
(59, 'security', 'user_login', 'User admin logged in successfully', 'authentication', 1, 'admin', NULL, NULL, NULL, '127.0.0.1', '2026-02-25 10:14:20', '2026-02-25 10:14:20'),
(60, 'transaction', 'payment_approved_auto_return', 'Pembayaran PAY1772039401698 disetujui dan buku Biologi untuk SMA Kelas XI dikembalikan otomatis', 'payments', NULL, 'admin', 213, 'transaction', NULL, NULL, '2026-02-25 10:14:24', '2026-02-25 10:14:24');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `no_telepon` varchar(255) DEFAULT NULL,
  `role` enum('admin','super_admin') NOT NULL DEFAULT 'admin',
  `status` enum('aktif','tidak_aktif') NOT NULL DEFAULT 'aktif',
  `photo` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `nama_lengkap`, `username`, `password`, `email`, `no_telepon`, `role`, `status`, `photo`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin', '$2y$12$IRF2k.GBTBQxfS4YsbVwzeM3umWCp7xqMY3sTx/bBAJCq.4tYSsEa', 'admin@perpustakaan.sch.id', NULL, 'super_admin', 'aktif', NULL, NULL, '2026-02-25 07:50:42', '2026-02-25 07:50:42'),
(2, 'Petugas Perpustakaan', 'petugas', '$2y$12$jT7ulyAKfDn8nCr1bhE6vuRmy2IgJiganJyiXonRgY8CocCRlvqHa', 'petugas@perpustakaan.sch.id', NULL, 'admin', 'aktif', NULL, NULL, '2026-02-25 07:50:43', '2026-02-25 07:50:43');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_buku` varchar(255) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `pengarang` varchar(255) NOT NULL,
  `penerbit` varchar(255) NOT NULL,
  `tahun_terbit` int(11) NOT NULL,
  `isbn` varchar(255) DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `kategori` varchar(255) DEFAULT NULL,
  `lokasi_rak` varchar(255) DEFAULT NULL,
  `status` enum('tersedia','dipinjam','rusak','hilang') NOT NULL DEFAULT 'tersedia',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `kode_buku`, `judul`, `pengarang`, `penerbit`, `tahun_terbit`, `isbn`, `cover_image`, `deleted_at`, `deskripsi`, `stok`, `kategori`, `lokasi_rak`, `status`, `created_at`, `updated_at`) VALUES
(202, 'BK001', 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2013, '9781960619849', '1771992048_mtk-sma-kelas-10.png', NULL, 'Buku Laskar Pelangi karya Andrea Hirata. Penerbit Bentang Pustaka.', 11, 'Novel', 'A1', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(203, 'BK002', 'Sang Pemimpi', 'Andrea Hirata', 'Bentang Pustaka', 2006, '9782681902127', '1771992058_BLK_FUSKX2021670148.jpg', NULL, 'Buku Sang Pemimpi karya Andrea Hirata. Penerbit Bentang Pustaka.', 11, 'Novel', 'A2', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(204, 'BK003', 'Edensor', 'Andrea Hirata', 'Bentang Pustaka', 2010, '9787548233735', '1771991955_covFL-12.jpg', NULL, 'Buku Edensor karya Andrea Hirata. Penerbit Bentang Pustaka.', 8, 'Novel', 'A3', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 09:46:56'),
(205, 'BK004', 'Maryamah Karpov', 'Andrea Hirata', 'Bentang Pustaka', 2009, '9786931711392', '1771992170_LiT-Planet-Luna-1.jpg', NULL, 'Buku Maryamah Karpov karya Andrea Hirata. Penerbit Bentang Pustaka.', 9, 'Novel', 'A4', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(206, 'BK005', 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 2020, '9781230386418', '1771992092_Sejarah-Indonesia-Masa-awal-kemerdekaan-sampai-demokrasi-terpimpin.jpg', NULL, 'Buku Bumi Manusia karya Pramoedya Ananta Toer. Penerbit Hasta Mitra.', 9, 'Novel', 'A5', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(207, 'BK006', 'Anak Semua Bangsa', 'Pramoedya Ananta Toer', 'Hasta Mitra', 2020, '9788562047059', '1771992092_Sejarah-Indonesia-Masa-awal-kemerdekaan-sampai-demokrasi-terpimpin.jpg', NULL, 'Buku Anak Semua Bangsa karya Pramoedya Ananta Toer. Penerbit Hasta Mitra.', 12, 'Novel', 'A6', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(208, 'BK007', 'Jejak Langkah', 'Pramoedya Ananta Toer', 'Hasta Mitra', 2002, '9784581182607', '1771991968_Sang_Pemimpi_ofLeeOG.jpg', NULL, 'Buku Jejak Langkah karya Pramoedya Ananta Toer. Penerbit Hasta Mitra.', 11, 'Novel', 'A7', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(209, 'BK008', 'Rumah Kaca', 'Pramoedya Ananta Toer', 'Hasta Mitra', 2001, '9788720377215', '1771991955_covFL-12.jpg', NULL, 'Buku Rumah Kaca karya Pramoedya Ananta Toer. Penerbit Hasta Mitra.', 14, 'Novel', 'A8', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(210, 'BK009', 'Saman', 'Ayu Utami', 'Kepustakaan Populer Gramedia', 1990, '9786500942864', '1771991968_Sang_Pemimpi_ofLeeOG.jpg', NULL, 'Buku Saman karya Ayu Utami. Penerbit Kepustakaan Populer Gramedia.', 11, 'Novel', 'A9', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(211, 'BK010', 'Larung', 'Ayu Utami', 'Kepustakaan Populer Gramedia', 2007, '9781442058383', '1771992048_mtk-sma-kelas-10.png', NULL, 'Buku Larung karya Ayu Utami. Penerbit Kepustakaan Populer Gramedia.', 14, 'Novel', 'A10', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(212, 'BK011', 'Pulang', 'Leila S. Chudori', 'Kepustakaan Populer Gramedia', 1992, '9781862780397', '1771992222_BLK_PK2020632608.jpg', NULL, 'Buku Pulang karya Leila S. Chudori. Penerbit Kepustakaan Populer Gramedia.', 13, 'Novel', 'B1', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(213, 'BK012', 'Lelaki Tiga Warna', 'Pramoedya Ananta Toer', 'Hasta Mitra', 2014, '9788980977550', '1771992412_96479_f.jpg', NULL, 'Buku Lelaki Tiga Warna karya Pramoedya Ananta Toer. Penerbit Hasta Mitra.', 1, 'Novel', 'B2', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(214, 'BK013', 'Cantik Itu Luka', 'Eka Kurniawan', 'Gramedia', 1992, '9783788044781', '1771992222_BLK_PK2020632608.jpg', NULL, 'Buku Cantik Itu Luka karya Eka Kurniawan. Penerbit Gramedia.', 8, 'Novel', 'B3', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(215, 'BK014', 'Man Tiger', 'Eka Kurniawan', 'Verso', 2006, '9789402429674', '1771992412_96479_f.jpg', NULL, 'Buku Man Tiger karya Eka Kurniawan. Penerbit Verso.', 3, 'Novel', 'B4', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(216, 'BK015', 'Seperti Dendam, Rindu Harus Dibayar Tuntas', 'Eka Kurniawan', 'Gramedia', 1990, '9785359248469', '1771991968_Sang_Pemimpi_ofLeeOG.jpg', NULL, 'Buku Seperti Dendam, Rindu Harus Dibayar Tuntas karya Eka Kurniawan. Penerbit Gramedia.', 10, 'Novel', 'B5', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(217, 'BK016', 'Dilan 1990', 'Pidi Baiq', 'Pastel Books', 2015, '9782838896183', '1771992222_BLK_PK2020632608.jpg', NULL, 'Buku Dilan 1990 karya Pidi Baiq. Penerbit Pastel Books.', 6, 'Novel', 'B6', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(218, 'BK017', 'Dilan 1991', 'Pidi Baiq', 'Pastel Books', 1990, '9784175884339', '1771992058_BLK_FUSKX2021670148.jpg', NULL, 'Buku Dilan 1991 karya Pidi Baiq. Penerbit Pastel Books.', 13, 'Novel', 'B7', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(219, 'BK018', 'Milea', 'Pidi Baiq', 'Pastel Books', 2023, '9785772386657', '1771992412_96479_f.jpg', NULL, 'Buku Milea karya Pidi Baiq. Penerbit Pastel Books.', 11, 'Novel', 'B8', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(220, 'BK019', 'Pernikahan Dini', 'Pidi Baiq', 'Pastel Books', 1998, '9786819711391', '1771991955_covFL-12.jpg', NULL, 'Buku Pernikahan Dini karya Pidi Baiq. Penerbit Pastel Books.', 14, 'Novel', 'B9', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(221, 'BK020', 'Rumah Lebah', 'Pidi Baiq', 'Pastel Books', 1997, '9788352950202', '1771991968_Sang_Pemimpi_ofLeeOG.jpg', NULL, 'Buku Rumah Lebah karya Pidi Baiq. Penerbit Pastel Books.', 8, 'Novel', 'B10', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(222, 'BK021', 'Negeri 5 Menara', 'Ahmad Fuadi', 'Gramedia', 2021, '9789025169095', '1771991968_Sang_Pemimpi_ofLeeOG.jpg', NULL, 'Buku Negeri 5 Menara karya Ahmad Fuadi. Penerbit Gramedia.', 9, 'Novel', 'C1', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(223, 'BK022', 'Ranah 3 Warna', 'Ahmad Fuadi', 'Gramedia', 2010, '9784203666972', '1771992222_BLK_PK2020632608.jpg', NULL, 'Buku Ranah 3 Warna karya Ahmad Fuadi. Penerbit Gramedia.', 10, 'Novel', 'C2', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(224, 'BK023', 'Rantau 1 Muara', 'Ahmad Fuadi', 'Gramedia', 2020, '9788879446687', '1771992261_C0045100110.png', NULL, 'Buku Rantau 1 Muara karya Ahmad Fuadi. Penerbit Gramedia.', 2, 'Novel', 'C3', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(225, 'BK024', 'Pulang ke Pelabuhan', 'Ahmad Fuadi', 'Gramedia', 1990, '9787366724067', '1771991968_Sang_Pemimpi_ofLeeOG.jpg', NULL, 'Buku Pulang ke Pelabuhan karya Ahmad Fuadi. Penerbit Gramedia.', 14, 'Novel', 'C4', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(226, 'BK025', 'Ayat-Ayat Cinta', 'Habiburrahman El Shirazy', 'Republika', 1992, '9787317135445', '1771992048_mtk-sma-kelas-10.png', NULL, 'Buku Ayat-Ayat Cinta karya Habiburrahman El Shirazy. Penerbit Republika.', 5, 'Novel', 'C5', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(227, 'BK026', 'Ketika Cinta Bertasbih', 'Habiburrahman El Shirazy', 'Republika', 2019, '9782769840282', '1771992058_BLK_FUSKX2021670148.jpg', NULL, 'Buku Ketika Cinta Bertasbih karya Habiburrahman El Shirazy. Penerbit Republika.', 12, 'Novel', 'C6', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(228, 'BK027', 'Dalam Mihrab Cinta', 'Habiburrahman El Shirazy', 'Republika', 1990, '9783024189373', '1772002420_C0045100110.png', NULL, 'Buku Dalam Mihrab Cinta karya Habiburrahman El Shirazy. Penerbit Republika.', 5, 'Novel', 'C7', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(229, 'BK028', 'Pudarnya Pesona Cleopatra', 'Habiburrahman El Shirazy', 'Republika', 2003, '9788049901335', '1771992412_96479_f.jpg', NULL, 'Buku Pudarnya Pesona Cleopatra karya Habiburrahman El Shirazy. Penerbit Republika.', 4, 'Novel', 'C8', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(230, 'BK029', 'Cinta Suci Zahrana', 'Habiburrahman El Shirazy', 'Republika', 2004, '9783261466621', '1771992170_LiT-Planet-Luna-1.jpg', NULL, 'Buku Cinta Suci Zahrana karya Habiburrahman El Shirazy. Penerbit Republika.', 10, 'Novel', 'C9', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(231, 'BK030', 'Bumi', 'Tere Liye', 'Gramedia', 2001, '9783283649857', '1771991968_Sang_Pemimpi_ofLeeOG.jpg', NULL, 'Buku Bumi karya Tere Liye. Penerbit Gramedia.', 8, 'Novel', 'C10', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(232, 'BK031', 'Bulan', 'Tere Liye', 'Gramedia', 1991, '9788538820417', '1771991968_Sang_Pemimpi_ofLeeOG.jpg', NULL, 'Buku Bulan karya Tere Liye. Penerbit Gramedia.', 14, 'Novel', 'D1', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(233, 'BK032', 'Matahari', 'Tere Liye', 'Gramedia', 2015, '9782974051348', '1772002420_C0045100110.png', NULL, 'Buku Matahari karya Tere Liye. Penerbit Gramedia.', 7, 'Novel', 'D2', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(234, 'BK033', 'Bintang', 'Tere Liye', 'Gramedia', 2010, '9784805139007', '1771992048_mtk-sma-kelas-10.png', NULL, 'Buku Bintang karya Tere Liye. Penerbit Gramedia.', 16, 'Novel', 'D3', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:42:36'),
(235, 'BK034', 'Ceros dan Batozar', 'Tere Liye', 'Gramedia', 1998, '9788489043290', '1771992261_C0045100110.png', NULL, 'Buku Ceros dan Batozar karya Tere Liye. Penerbit Gramedia.', 4, 'Novel', 'D4', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(236, 'BK035', 'Burlian', 'Tere Liye', 'Gramedia', 2015, '9788742197965', '1771992412_96479_f.jpg', NULL, 'Buku Burlian karya Tere Liye. Penerbit Gramedia.', 2, 'Novel', 'D5', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(237, 'BK036', 'Misteri Desa Penari', 'SimpleMan', 'Bukune', 1998, '9782855003813', '1771992170_LiT-Planet-Luna-1.jpg', NULL, 'Buku Misteri Desa Penari karya SimpleMan. Penerbit Bukune.', 2, 'Novel', 'D6', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(238, 'BK037', 'Badai Pasti Berlalu', 'Marga T', 'Gramedia', 1995, '9789338987847', '1771992261_C0045100110.png', NULL, 'Buku Badai Pasti Berlalu karya Marga T. Penerbit Gramedia.', 7, 'Novel', 'D7', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(239, 'BK038', 'Layar Terkembang', 'Sutan Takdir Alisjahbana', 'Balai Pustaka', 1997, '9787810455643', '1771991955_covFL-12.jpg', NULL, 'Buku Layar Terkembang karya Sutan Takdir Alisjahbana. Penerbit Balai Pustaka.', 13, 'Novel', 'D8', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(240, 'BK039', 'Siti Nurbaya', 'Marah Rusli', 'Balai Pustaka', 2011, '9781339660000', '1771992222_BLK_PK2020632608.jpg', NULL, 'Buku Siti Nurbaya karya Marah Rusli. Penerbit Balai Pustaka.', 4, 'Novel', 'D9', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(241, 'BK040', 'Salah Asuhan', 'Abdul Muis', 'Balai Pustaka', 1994, '9783712814431', '1771992412_96479_f.jpg', NULL, 'Buku Salah Asuhan karya Abdul Muis. Penerbit Balai Pustaka.', 12, 'Novel', 'D10', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(242, 'BK041', 'Tenggelamnya Kapal Van Der Wijck', 'Hamka', 'Gramedia', 2019, '9789641710313', '1771992058_BLK_FUSKX2021670148.jpg', NULL, 'Buku Tenggelamnya Kapal Van Der Wijck karya Hamka. Penerbit Gramedia.', 9, 'Novel', 'E1', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(243, 'BK042', 'Di Bawah Lindungan Kaabah', 'Hamka', 'Gramedia', 2019, '9785919418631', '1771992092_Sejarah-Indonesia-Masa-awal-kemerdekaan-sampai-demokrasi-terpimpin.jpg', NULL, 'Buku Di Bawah Lindungan Kaabah karya Hamka. Penerbit Gramedia.', 1, 'Novel', 'E2', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(244, 'BK043', 'Merantau', 'Hamka', 'Gramedia', 1999, '9789820459757', '1771992412_96479_f.jpg', NULL, 'Buku Merantau karya Hamka. Penerbit Gramedia.', 5, 'Novel', 'E3', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(245, 'BK044', 'Robohnya Surau Kami', 'Ali Akbar Navis', 'Gramedia', 2007, '9784174051033', '1771992222_BLK_PK2020632608.jpg', NULL, 'Buku Robohnya Surau Kami karya Ali Akbar Navis. Penerbit Gramedia.', 12, 'Novel', 'E4', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(246, 'BK045', 'Saman', 'Ayu Utami', 'KPG', 2007, '9789003232602', '1771991955_covFL-12.jpg', NULL, 'Buku Saman karya Ayu Utami. Penerbit KPG.', 8, 'Novel', 'E5', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(247, 'BK046', 'Suplemen', 'Djenar Maesa Ayu', 'Gramedia', 1995, '9786183106531', '1772002420_C0045100110.png', NULL, 'Buku Suplemen karya Djenar Maesa Ayu. Penerbit Gramedia.', 4, 'Novel', 'E6', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(248, 'BK047', 'Jangan Main-Main dengan Kelaminmu', 'Djenar Maesa Ayu', 'Gramedia', 2019, '9785333945893', '1771991955_covFL-12.jpg', NULL, 'Buku Jangan Main-Main dengan Kelaminmu karya Djenar Maesa Ayu. Penerbit Gramedia.', 7, 'Novel', 'E7', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(249, 'BK048', 'Matematika untuk SMA Kelas X', 'Tim Guru Matematika', 'Erlangga', 2010, '9784599900248', '1772002420_C0045100110.png', NULL, 'Buku Matematika untuk SMA Kelas X karya Tim Guru Matematika. Penerbit Erlangga.', 12, 'Pelajaran', 'E8', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(250, 'BK049', 'Matematika untuk SMA Kelas XI', 'Tim Guru Matematika', 'Erlangga', 2006, '9782681995247', '1771992412_96479_f.jpg', NULL, 'Buku Matematika untuk SMA Kelas XI karya Tim Guru Matematika. Penerbit Erlangga.', 4, 'Pelajaran', 'E9', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(251, 'BK050', 'Matematika untuk SMA Kelas XII', 'Tim Guru Matematika', 'Erlangga', 2017, '9786917322022', '1771992261_C0045100110.png', NULL, 'Buku Matematika untuk SMA Kelas XII karya Tim Guru Matematika. Penerbit Erlangga.', 7, 'Pelajaran', 'E10', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(252, 'BK051', 'Fisika untuk SMA Kelas X', 'Tim Guru Fisika', 'Erlangga', 2019, '9781487651432', '1771991968_Sang_Pemimpi_ofLeeOG.jpg', NULL, 'Buku Fisika untuk SMA Kelas X karya Tim Guru Fisika. Penerbit Erlangga.', 12, 'Pelajaran', 'F1', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(253, 'BK052', 'Fisika untuk SMA Kelas XI', 'Tim Guru Fisika', 'Erlangga', 2023, '9781037078487', '1771992170_LiT-Planet-Luna-1.jpg', NULL, 'Buku Fisika untuk SMA Kelas XI karya Tim Guru Fisika. Penerbit Erlangga.', 11, 'Pelajaran', 'F2', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(254, 'BK053', 'Fisika untuk SMA Kelas XII', 'Tim Guru Fisika', 'Erlangga', 2015, '9789610821509', '1772002420_C0045100110.png', NULL, 'Buku Fisika untuk SMA Kelas XII karya Tim Guru Fisika. Penerbit Erlangga.', 11, 'Pelajaran', 'F3', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(255, 'BK054', 'Kimia untuk SMA Kelas X', 'Tim Guru Kimia', 'Erlangga', 2015, '9784497350426', '1772002420_C0045100110.png', NULL, 'Buku Kimia untuk SMA Kelas X karya Tim Guru Kimia. Penerbit Erlangga.', 7, 'Pelajaran', 'F4', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(256, 'BK055', 'Kimia untuk SMA Kelas XI', 'Tim Guru Kimia', 'Erlangga', 2014, '9781035673787', '1772002420_C0045100110.png', '2026-02-25 08:56:57', 'Buku Kimia untuk SMA Kelas XI karya Tim Guru Kimia. Penerbit Erlangga.', 7, 'Pelajaran', 'F5', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:56:57'),
(257, 'BK056', 'Kimia untuk SMA Kelas XII', 'Tim Guru Kimia', 'Erlangga', 1996, '9788502271509', '1771991968_Sang_Pemimpi_ofLeeOG.jpg', NULL, 'Buku Kimia untuk SMA Kelas XII karya Tim Guru Kimia. Penerbit Erlangga.', 5, 'Pelajaran', 'F6', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 09:51:40'),
(258, 'BK057', 'Biologi untuk SMA Kelas X', 'Tim Guru Biologi', 'Erlangga', 2001, '9786777809589', '1771992048_mtk-sma-kelas-10.png', NULL, 'Buku Biologi untuk SMA Kelas X karya Tim Guru Biologi. Penerbit Erlangga.', 1, 'Pelajaran', 'F7', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 10:14:11'),
(259, 'BK058', 'Biologi untuk SMA Kelas XI', 'Tim Guru Biologi', 'Erlangga', 1996, '9783954838518', '1771992170_LiT-Planet-Luna-1.jpg', NULL, 'Buku Biologi untuk SMA Kelas XI karya Tim Guru Biologi. Penerbit Erlangga.', 15, 'Pelajaran', 'F8', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 10:14:24'),
(260, 'BK059', 'Biologi untuk SMA Kelas XII', 'Tim Guru Biologi', 'Erlangga', 2020, '9788100943291', '1771991968_Sang_Pemimpi_ofLeeOG.jpg', NULL, 'Buku Biologi untuk SMA Kelas XII karya Tim Guru Biologi. Penerbit Erlangga.', 8, 'Pelajaran', 'F9', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(261, 'BK060', 'Bahasa Indonesia Kelas X', 'Tim Guru Bahasa', 'Yudhistira', 2010, '9781257798737', '1771992222_BLK_PK2020632608.jpg', NULL, 'Buku Bahasa Indonesia Kelas X karya Tim Guru Bahasa. Penerbit Yudhistira.', 3, 'Pelajaran', 'F10', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(262, 'BK061', 'Bahasa Indonesia Kelas XI', 'Tim Guru Bahasa', 'Yudhistira', 2021, '9786862722704', '1771992058_BLK_FUSKX2021670148.jpg', NULL, 'Buku Bahasa Indonesia Kelas XI karya Tim Guru Bahasa. Penerbit Yudhistira.', 9, 'Pelajaran', 'G1', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(263, 'BK062', 'Bahasa Indonesia Kelas XII', 'Tim Guru Bahasa', 'Yudhistira', 2023, '9785324810573', '1771991968_Sang_Pemimpi_ofLeeOG.jpg', NULL, 'Buku Bahasa Indonesia Kelas XII karya Tim Guru Bahasa. Penerbit Yudhistira.', 12, 'Pelajaran', 'G2', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(264, 'BK063', 'Bahasa Inggris Kelas X', 'Tim Guru Bahasa', 'Yudhistira', 2000, '9782952888738', '1771992412_96479_f.jpg', NULL, 'Buku Bahasa Inggris Kelas X karya Tim Guru Bahasa. Penerbit Yudhistira.', 5, 'Pelajaran', 'G3', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(265, 'BK064', 'Bahasa Inggris Kelas XI', 'Tim Guru Bahasa', 'Yudhistira', 2002, '9782759192847', '1771992092_Sejarah-Indonesia-Masa-awal-kemerdekaan-sampai-demokrasi-terpimpin.jpg', NULL, 'Buku Bahasa Inggris Kelas XI karya Tim Guru Bahasa. Penerbit Yudhistira.', 1, 'Pelajaran', 'G4', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(266, 'BK065', 'Bahasa Inggris Kelas XII', 'Tim Guru Bahasa', 'Yudhistira', 1998, '9786182365850', '1771992222_BLK_PK2020632608.jpg', NULL, 'Buku Bahasa Inggris Kelas XII karya Tim Guru Bahasa. Penerbit Yudhistira.', 8, 'Pelajaran', 'G5', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(267, 'BK066', 'Sejarah Indonesia Kelas X', 'Tim Guru Sejarah', 'Yudhistira', 1992, '9785905719521', '1771992170_LiT-Planet-Luna-1.jpg', NULL, 'Buku Sejarah Indonesia Kelas X karya Tim Guru Sejarah. Penerbit Yudhistira.', 12, 'Pelajaran', 'G6', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(268, 'BK067', 'Sejarah Indonesia Kelas XI', 'Tim Guru Sejarah', 'Yudhistira', 1993, '9788415813025', '1772002420_C0045100110.png', NULL, 'Buku Sejarah Indonesia Kelas XI karya Tim Guru Sejarah. Penerbit Yudhistira.', 12, 'Pelajaran', 'G7', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(269, 'BK068', 'Sejarah Indonesia Kelas XII', 'Tim Guru Sejarah', 'Yudhistira', 1995, '9789647998792', '1771992412_96479_f.jpg', NULL, 'Buku Sejarah Indonesia Kelas XII karya Tim Guru Sejarah. Penerbit Yudhistira.', 7, 'Pelajaran', 'G8', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(270, 'BK069', 'Geografi Kelas X', 'Tim Guru Geografi', 'Yudhistira', 2020, '9786086324910', '1771991968_Sang_Pemimpi_ofLeeOG.jpg', NULL, 'Buku Geografi Kelas X karya Tim Guru Geografi. Penerbit Yudhistira.', 3, 'Pelajaran', 'G9', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(271, 'BK070', 'Geografi Kelas XI', 'Tim Guru Geografi', 'Yudhistira', 2020, '9784664333306', '1771992222_BLK_PK2020632608.jpg', NULL, 'Buku Geografi Kelas XI karya Tim Guru Geografi. Penerbit Yudhistira.', 9, 'Pelajaran', 'G10', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(272, 'BK071', 'Geografi Kelas XII', 'Tim Guru Geografi', 'Yudhistira', 2004, '9789508676696', '1771992412_96479_f.jpg', NULL, 'Buku Geografi Kelas XII karya Tim Guru Geografi. Penerbit Yudhistira.', 1, 'Pelajaran', 'H1', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(273, 'BK072', 'Ekonomi Kelas X', 'Tim Guru Ekonomi', 'Erlangga', 2002, '9787718562823', '1771992412_96479_f.jpg', NULL, 'Buku Ekonomi Kelas X karya Tim Guru Ekonomi. Penerbit Erlangga.', 14, 'Pelajaran', 'H2', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(274, 'BK073', 'Ekonomi Kelas XI', 'Tim Guru Ekonomi', 'Erlangga', 2019, '9784652178014', '1771991955_covFL-12.jpg', NULL, 'Buku Ekonomi Kelas XI karya Tim Guru Ekonomi. Penerbit Erlangga.', 11, 'Pelajaran', 'H3', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:26:43'),
(275, 'BK074', 'Ekonomi Kelas XII', 'Tim Guru Ekonomi', 'Erlangga', 2002, '9789150908450', '1771992261_C0045100110.png', NULL, 'Buku Ekonomi Kelas XII karya Tim Guru Ekonomi. Penerbit Erlangga.', 11, 'Pelajaran', 'H4', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(276, 'BK075', 'Sosiologi Kelas X', 'Tim Guru Sosiologi', 'Yudhistira', 2023, '9783142349061', '1771992058_BLK_FUSKX2021670148.jpg', NULL, 'Buku Sosiologi Kelas X karya Tim Guru Sosiologi. Penerbit Yudhistira.', 6, 'Pelajaran', 'H5', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(277, 'BK076', 'Sosiologi Kelas XI', 'Tim Guru Sosiologi', 'Yudhistira', 2013, '9787850930027', '1771991968_Sang_Pemimpi_ofLeeOG.jpg', NULL, 'Buku Sosiologi Kelas XI karya Tim Guru Sosiologi. Penerbit Yudhistira.', 7, 'Pelajaran', 'H6', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(278, 'BK077', 'Sosiologi Kelas XII', 'Tim Guru Sosiologi', 'Yudhistira', 2013, '9788786182441', '1771992412_96479_f.jpg', NULL, 'Buku Sosiologi Kelas XII karya Tim Guru Sosiologi. Penerbit Yudhistira.', 9, 'Pelajaran', 'H7', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(279, 'BK078', 'Pendidikan Kewarganegaraan Kelas X', 'Tim Guru PKn', 'Erlangga', 1997, '9785450443965', '1771992092_Sejarah-Indonesia-Masa-awal-kemerdekaan-sampai-demokrasi-terpimpin.jpg', NULL, 'Buku Pendidikan Kewarganegaraan Kelas X karya Tim Guru PKn. Penerbit Erlangga.', 14, 'Pelajaran', 'H8', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(280, 'BK079', 'Pendidikan Kewarganegaraan Kelas XI', 'Tim Guru PKn', 'Erlangga', 2016, '9788289790311', '1771992170_LiT-Planet-Luna-1.jpg', NULL, 'Buku Pendidikan Kewarganegaraan Kelas XI karya Tim Guru PKn. Penerbit Erlangga.', 4, 'Pelajaran', 'H9', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(281, 'BK080', 'Pendidikan Kewarganegaraan Kelas XII', 'Tim Guru PKn', 'Erlangga', 2015, '9784020584497', '1771992048_mtk-sma-kelas-10.png', NULL, 'Buku Pendidikan Kewarganegaraan Kelas XII karya Tim Guru PKn. Penerbit Erlangga.', 11, 'Pelajaran', 'H10', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(282, 'BK081', 'Pendidikan Agama Islam Kelas X', 'Tim Guru Agama', 'Erlangga', 2009, '9787004753008', '1771992222_BLK_PK2020632608.jpg', NULL, 'Buku Pendidikan Agama Islam Kelas X karya Tim Guru Agama. Penerbit Erlangga.', 13, 'Pelajaran', 'I1', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(283, 'BK082', 'Pendidikan Agama Islam Kelas XI', 'Tim Guru Agama', 'Erlangga', 2005, '9781697892277', '1771992058_BLK_FUSKX2021670148.jpg', NULL, 'Buku Pendidikan Agama Islam Kelas XI karya Tim Guru Agama. Penerbit Erlangga.', 1, 'Pelajaran', 'I2', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(284, 'BK083', 'Pendidikan Agama Islam Kelas XII', 'Tim Guru Agama', 'Erlangga', 1994, '9789624204077', '1772002420_C0045100110.png', NULL, 'Buku Pendidikan Agama Islam Kelas XII karya Tim Guru Agama. Penerbit Erlangga.', 4, 'Pelajaran', 'I3', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(285, 'BK084', 'Seni Budaya Kelas X', 'Tim Guru Seni', 'Yudhistira', 2006, '9787836063142', '1771992170_LiT-Planet-Luna-1.jpg', NULL, 'Buku Seni Budaya Kelas X karya Tim Guru Seni. Penerbit Yudhistira.', 6, 'Pelajaran', 'I4', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(286, 'BK085', 'Seni Budaya Kelas XI', 'Tim Guru Seni', 'Yudhistira', 2021, '9786751921089', '1771991968_Sang_Pemimpi_ofLeeOG.jpg', NULL, 'Buku Seni Budaya Kelas XI karya Tim Guru Seni. Penerbit Yudhistira.', 3, 'Pelajaran', 'I5', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(287, 'BK086', 'Seni Budaya Kelas XII', 'Tim Guru Seni', 'Yudhistira', 2009, '9787004116143', '1771991968_Sang_Pemimpi_ofLeeOG.jpg', NULL, 'Buku Seni Budaya Kelas XII karya Tim Guru Seni. Penerbit Yudhistira.', 9, 'Pelajaran', 'I6', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(288, 'BK087', 'Penjaskes Kelas X', 'Tim Guru Penjaskes', 'Erlangga', 2016, '9786967293999', '1771992261_C0045100110.png', NULL, 'Buku Penjaskes Kelas X karya Tim Guru Penjaskes. Penerbit Erlangga.', 7, 'Pelajaran', 'I7', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(289, 'BK088', 'Penjaskes Kelas XI', 'Tim Guru Penjaskes', 'Erlangga', 1993, '9787052142646', '1771992222_BLK_PK2020632608.jpg', NULL, 'Buku Penjaskes Kelas XI karya Tim Guru Penjaskes. Penerbit Erlangga.', 7, 'Pelajaran', 'I8', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(290, 'BK089', 'Penjaskes Kelas XII', 'Tim Guru Penjaskes', 'Erlangga', 2007, '9789521411289', '1771992048_mtk-sma-kelas-10.png', NULL, 'Buku Penjaskes Kelas XII karya Tim Guru Penjaskes. Penerbit Erlangga.', 10, 'Pelajaran', 'I9', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(291, 'BK090', 'TIK Kelas X', 'Tim Guru TIK', 'Erlangga', 2015, '9781362765818', '1771992170_LiT-Planet-Luna-1.jpg', NULL, 'Buku TIK Kelas X karya Tim Guru TIK. Penerbit Erlangga.', 13, 'Pelajaran', 'I10', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(292, 'BK091', 'TIK Kelas XI', 'Tim Guru TIK', 'Erlangga', 1997, '9789816939607', '1771991955_covFL-12.jpg', NULL, 'Buku TIK Kelas XI karya Tim Guru TIK. Penerbit Erlangga.', 13, 'Pelajaran', 'J1', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(293, 'BK092', 'TIK Kelas XII', 'Tim Guru TIK', 'Erlangga', 2004, '9789627558964', '1772002420_C0045100110.png', NULL, 'Buku TIK Kelas XII karya Tim Guru TIK. Penerbit Erlangga.', 9, 'Pelajaran', 'J2', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(294, 'BK093', 'Kamus Besar Bahasa Indonesia', 'Tim KBBI', 'Balai Pustaka', 2023, '9782052232815', '1771992048_mtk-sma-kelas-10.png', NULL, 'Buku Kamus Besar Bahasa Indonesia karya Tim KBBI. Penerbit Balai Pustaka.', 11, 'Referensi', 'J3', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(295, 'BK094', 'Kamus Inggris Indonesia', 'John M. Echols', 'Gramedia', 2006, '9786985261851', '1771992170_LiT-Planet-Luna-1.jpg', NULL, 'Buku Kamus Inggris Indonesia karya John M. Echols. Penerbit Gramedia.', 7, 'Referensi', 'J4', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(296, 'BK095', 'Kamus Indonesia Inggris', 'John M. Echols', 'Gramedia', 2002, '9784365663711', '1772002420_C0045100110.png', NULL, 'Buku Kamus Indonesia Inggris karya John M. Echols. Penerbit Gramedia.', 4, 'Referensi', 'J5', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(297, 'BK096', 'Atlas Dunia', 'Tim Kartografi', 'Gramedia', 1997, '9783116146333', '1771992261_C0045100110.png', NULL, 'Buku Atlas Dunia karya Tim Kartografi. Penerbit Gramedia.', 4, 'Referensi', 'J6', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(298, 'BK097', 'Atlas Indonesia', 'Tim Kartografi', 'Gramedia', 2020, '9788475304155', '1771992058_BLK_FUSKX2021670148.jpg', NULL, 'Buku Atlas Indonesia karya Tim Kartografi. Penerbit Gramedia.', 3, 'Referensi', 'J7', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(299, 'BK098', 'Ensiklopedia IPA', 'Tim Ilmuwan', 'Erlangga', 2001, '9784230285562', '1771992261_C0045100110.png', NULL, 'Buku Ensiklopedia IPA karya Tim Ilmuwan. Penerbit Erlangga.', 6, 'Referensi', 'J8', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(300, 'BK099', 'Ensiklopedia IPS', 'Tim Sejarawan', 'Erlangga', 1996, '9781389282730', '1771992048_mtk-sma-kelas-10.png', NULL, 'Buku Ensiklopedia IPS karya Tim Sejarawan. Penerbit Erlangga.', 1, 'Referensi', 'J9', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(301, 'BK100', 'Ensiklopedia Umum', 'Tim Ensiklopedia', 'Gramedia', 1992, '9788790975384', '1771992058_BLK_FUSKX2021670148.jpg', NULL, 'Buku Ensiklopedia Umum karya Tim Ensiklopedia. Penerbit Gramedia.', 7, 'Referensi', 'J10', 'tersedia', '2026-02-25 08:18:59', '2026-02-25 08:18:59'),
(302, 'dd', 'd', 'd', 'd', 2026, 'd', '1772037657_chefria.jpg', '2026-02-25 09:41:06', 'd', 1, 'referensi', 'dd', 'tersedia', '2026-02-25 09:40:57', '2026-02-25 09:41:06');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nisn` varchar(255) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `kelas` varchar(255) NOT NULL,
  `jurusan` varchar(255) DEFAULT NULL,
  `no_telepon` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `status` enum('aktif','tidak_aktif') NOT NULL DEFAULT 'aktif',
  `tanggal_lahir` date DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `nisn`, `nama_lengkap`, `username`, `password`, `jenis_kelamin`, `kelas`, `jurusan`, `no_telepon`, `email`, `alamat`, `status`, `tanggal_lahir`, `photo`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, '608868169', 'Indah Putra', 'indah1', '$2y$12$fRhLasir2lQu6Ns7KBhGvOT3i5aLY6nBF5vZ5sq12nTd2WyNbYgmS', 'L', 'XI IPA 4', 'IPA', '08627801001', 'indah1@email.com', 'Jl. Contoh No. 276', 'aktif', '2008-10-08', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(2, '584303996', 'Muhammad Kuswandari', 'muhammad2', '$2y$12$rVRTFzxYxt9jGfXomHgfIertzsjG5NGmomXNKPCKrPThF6GCYiGhW', 'P', 'XII IPS 5', 'IPS', '08116925310', 'muhammad2@email.com', 'Jl. Contoh No. 444', 'aktif', '2007-05-06', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(3, '576680457', 'Budi Setiawan', 'budi3', '$2y$12$ULpiTxEtJIyDzmLbqte3bOKYsEXylEI4KPdJIBbLS9feTTtjw7Xxu', 'L', 'XII IPS 4', 'IPS', '08233075897', 'budi3@email.com', 'Jl. Contoh No. 234', 'aktif', '2006-12-20', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(4, '397163891', 'Doni Santoso', 'doni4', '$2y$12$M4TFU0ilj84g1u/hWpnR.eqecMPNCtHPBhHFxX8v5iDrOIO7AemwC', 'L', 'XI IPA 1', 'IPA', '08593603232', 'doni4@email.com', 'Jl. Contoh No. 864', 'aktif', '2005-07-02', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(5, '341702286', 'Bayu Rachmawati', 'bayu5', '$2y$12$dJ151n8lq2dd1SOxLQ.fQ.Rbj2O95B/.nM7Uy7DpLWSwbuXy3Ortm', 'L', 'XI IPS 4', 'IPS', '08240430495', 'bayu5@email.com', 'Jl. Contoh No. 452', 'aktif', '2004-08-20', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(6, '447646555', 'Nur Mulyani', 'nur6', '$2y$12$7CNjUM0nQeL4gRuQO30MW.poDAT/u8XT..mvJhx4eQdbjYR4c7qKa', 'P', 'X IPS 2', 'IPS', '08570394354', 'nur6@email.com', 'Jl. Contoh No. 70', 'aktif', '2004-12-05', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(7, '613393625', 'Muhammad Putra', 'muhammad7', '$2y$12$Ju2w5/az4GiBcMi/dRBq2eejzKZxZ3gXi32bhAZLkoEhhL/kask8i', 'P', 'XI IPA 4', 'IPA', '08207144381', 'muhammad7@email.com', 'Jl. Contoh No. 575', 'aktif', '2007-03-22', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(8, '206666309', 'Nur Anggraini', 'nur8', '$2y$12$9XkUwIQ0QOmyrrctSu4f4umRn/nqSDTi7E45V63MAsXGFoiv2grW.', 'P', 'XI IPA 5', 'IPA', '08689469249', 'nur8@email.com', 'Jl. Contoh No. 351', 'aktif', '2008-04-10', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(9, '713342718', 'Hendra Sari', 'hendra9', '$2y$12$bytm61633MTw6BZsbbIMu.RF0Kluqf0xxIlxC22722xXh7tFQj3l.', 'P', 'XII IPA 4', 'IPA', '08310562513', 'hendra9@email.com', 'Jl. Contoh No. 111', 'aktif', '2004-07-05', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(10, '884799709', 'Doni Nugroho', 'doni10', '$2y$12$qGaAM6p74jpKiPoFvuPyEunkW9.ewHKsIre0cUIy0eo32sK3nn/HC', 'L', 'X IPS 2', 'IPS', '08964053454', 'doni10@email.com', 'Jl. Contoh No. 572', 'aktif', '2005-06-12', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(11, '553082139', 'Ahmad Sari', 'ahmad11', '$2y$12$u6Jff98ABQ3EQyHXDZzapeiPX41j2Y4uTa.xApeQeQ/sKmhljgXPC', 'L', 'XII IPA 1', 'IPA', '08572436739', 'ahmad11@email.com', 'Jl. Contoh No. 784', 'aktif', '2007-10-10', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(12, '839358518', 'Fajar Susanti', 'fajar12', '$2y$12$6ZsQJSDjh5JIOp4R6d0xUuAnbTIri.axu/Ko87v4MtipRzseAJoSG', 'P', 'XII IPS 2', 'IPS', '08606650371', 'fajar12@email.com', 'Jl. Contoh No. 117', 'aktif', '2005-09-19', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(13, '711522660', 'Indah Rachmawati', 'indah13', '$2y$12$O17EADzsW.RXa9X0hWy0sehmlcNw5.xM8/hI/eI/5.v3vF5mcC3ky', 'P', 'X IPS 5', 'IPS', '08863739201', 'indah13@email.com', 'Jl. Contoh No. 296', 'aktif', '2005-09-06', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(14, '603026707', 'Lisa Sutrisno', 'lisa14', '$2y$12$oZZPUxxDDS7uNANyD6frte.2fdiel1hBZquCCwVhcK18eNZ15Xazm', 'L', 'XI IPS 5', 'IPS', '08753447679', 'lisa14@email.com', 'Jl. Contoh No. 154', 'aktif', '2007-03-21', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(15, '508328151', 'Citra Hidayatullah', 'citra15', '$2y$12$z3msSklP2cA2UZmQZBkan.uEVH0vHCT4gj45WdVNa0EOg5tUa4Ttu', 'P', 'XI IPA 5', 'IPA', '08818296649', 'citra15@email.com', 'Jl. Contoh No. 957', 'aktif', '2004-10-23', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(16, '820095343', 'Citra Kuswandari', 'citra16', '$2y$12$Ull3emp1Ybu2XVlTjuWRt.rgu4Q18LKSixaGJdtR2xQHzr.pVW3jS', 'P', 'XI IPA 3', 'IPA', '08370479236', 'citra16@email.com', 'Jl. Contoh No. 72', 'aktif', '2006-12-07', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(17, '679530893', 'Indah Anggraini', 'indah17', '$2y$12$50wXrEfLanf2i76g8HhcE.KeaorfSZdwXnRTm2YrR1vQeZjmOyiOe', 'L', 'X IPA 3', 'IPA', '08304077594', 'indah17@email.com', 'Jl. Contoh No. 311', 'aktif', '2006-02-16', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(18, '450955077', 'Budi Saputra', 'budi18', '$2y$12$vfElXZi2yWnggE2Y4Vlac.dSuR1lUI2cX3JqESfzv9yT3nljF8Lpy', 'L', 'XI IPA 3', 'IPA', '08810631550', 'budi18@email.com', 'Jl. Contoh No. 471', 'aktif', '2006-01-10', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(19, '971703249', 'Bayu Hidayatullah', 'bayu19', '$2y$12$C3KvyagR7e2sbWMOeEhSWed2IO56mg9Kn7fU92DFZQCgh6oAtPvuW', 'L', 'XII IPS 4', 'IPS', '08652206462', 'bayu19@email.com', 'Jl. Contoh No. 700', 'aktif', '2008-04-06', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(20, '814229941', 'Muhammad Pratiwi', 'muhammad20', '$2y$12$znytj7pxy1P1l0XtLQw9VOAgMALhXH5gGGveSljIzBcctjit.i4fW', 'P', 'XII IPA 3', 'IPA', '08882878236', 'muhammad20@email.com', 'Jl. Contoh No. 606', 'aktif', '2008-04-28', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(21, '396982721', 'Rina Susanti', 'rina21', '$2y$12$1dGfYE8ohRAvbOd4Mkh1.euw/J1y7yDJMQjZq0Cjxqx6O2R7HL6V.', 'P', 'XI IPS 5', 'IPS', '08692279277', 'rina21@email.com', 'Jl. Contoh No. 574', 'aktif', '2007-06-22', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(22, '172812101', 'Lisa Putra', 'lisa22', '$2y$12$JQtXEdHOhG49DN6Wpa69iOdlpfANJqSTTs42hQBOMDmK1sLJWM2am', 'L', 'X IPS 1', 'IPS', '08307006253', 'lisa22@email.com', 'Jl. Contoh No. 927', 'aktif', '2004-08-09', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(23, '334755462', 'Ahmad Hidayatullah', 'ahmad23', '$2y$12$42Tdy7b81RaZFsOIBaJKBO7JXTZyGS5JsX9B88FFtF4ReitNgX4X2', 'P', 'XI IPA 3', 'IPA', '08833944853', 'ahmad23@email.com', 'Jl. Contoh No. 760', 'aktif', '2005-04-24', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(24, '202032305', 'Hendra Susanti', 'hendra24', '$2y$12$c0WfTxDMswp41SqoZ5XStuUBOq9JMbg3kETQ4Ysx/pdXLzcg.Z6Aa', 'P', 'XII IPS 3', 'IPS', '08449189325', 'hendra24@email.com', 'Jl. Contoh No. 455', 'aktif', '2008-12-20', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(25, '737652164', 'Hendra Hidayat', 'hendra25', '$2y$12$IOgXpwWIZ1Sxq87j.60lru6dH8xOkpPEOwUeYDSpLDE3r/V7tFKtG', 'L', 'XII IPS 4', 'IPS', '08144398920', 'hendra25@email.com', 'Jl. Contoh No. 443', 'aktif', '2008-09-12', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(26, '861459918', 'Rizki Wijaya', 'rizki26', '$2y$12$2lgAuRkukgrCIm6KmOpYCOsewmuEMsQJog7jJoewZzP.0hxtubewu', 'L', 'XII IPA 3', 'IPA', '08105548968', 'rizki26@email.com', 'Jl. Contoh No. 45', 'aktif', '2006-06-30', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(27, '460617547', 'Joko Saputra', 'joko27', '$2y$12$URhX.zdSyKt0Zv.L8KWVweElfdr.y6blhUQ0owCPtE2qQQIZGAJvO', 'P', 'XI IPS 2', 'IPS', '08180411337', 'joko27@email.com', 'Jl. Contoh No. 900', 'aktif', '2006-12-12', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(28, '533478880', 'Lisa Kusuma', 'lisa28', '$2y$12$9/f/n6idv6xhc/tu8FY7bOHZpdwe15CX5fFOwTlDT7Ns3eyNVtgAK', 'L', 'XI IPS 1', 'IPS', '08785409861', 'lisa28@email.com', 'Jl. Contoh No. 36', 'aktif', '2008-08-04', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(29, '385027458', 'Dewi Susanti', 'dewi29', '$2y$12$9sXf6o19dbBhT3DkbJMbM.qU8OfzCYvmSSdEX6HGi.b7bdz2WKVw.', 'P', 'XII IPS 4', 'IPS', '08976752512', 'dewi29@email.com', 'Jl. Contoh No. 255', 'aktif', '2004-08-29', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(30, '463720192', 'Budi Kuswandari', 'budi30', '$2y$12$ibljojAIuhNZbAHP0lxIleItknZvKpFQ6i7Kslu.RzvTqD5bp3iDS', 'L', 'XII IPA 4', 'IPA', '08124452968', 'budi30@email.com', 'Jl. Contoh No. 172', 'aktif', '2006-07-31', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(31, '936785782', 'Sarah Sari', 'sarah31', '$2y$12$ofew45UcDQsFLLDXfGa6jOTBZ.XLvuLR6i18aqWkRXOXi7fbIEfEG', 'L', 'X IPA 4', 'IPA', '08370823059', 'sarah31@email.com', 'Jl. Contoh No. 382', 'aktif', '2005-08-28', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(32, '666323790', 'Muhammad Hidayat', 'muhammad32', '$2y$12$amiYfh3HcAFGzyhxVbClP.bINkAfFMdwkEtXOgAyb6lqWSiP2GBd.', 'P', 'X IPA 5', 'IPA', '08811510265', 'muhammad32@email.com', 'Jl. Contoh No. 358', 'aktif', '2007-03-03', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(33, '349163426', 'Maya Kuswandari', 'maya33', '$2y$12$yjL9dzCNX3cYm59lrpd.vuWAUQ9VBhIXqJfTkHgyzUeBbQ8rds3Y.', 'L', 'XI IPS 5', 'IPS', '08153874085', 'maya33@email.com', 'Jl. Contoh No. 902', 'aktif', '2008-11-05', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(34, '164170692', 'Maya Rachmawati', 'maya34', '$2y$12$FOd5FJCo38zTZxDK1j4TiOMMTC6u/RtoYzFQx2prSrn8UTJ4QcpXy', 'P', 'XII IPA 3', 'IPA', '08191292498', 'maya34@email.com', 'Jl. Contoh No. 413', 'aktif', '2005-02-17', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(35, '177380553', 'Sarah Saputra', 'sarah35', '$2y$12$uDmM9WjtotRBYp9XB33lCelgF815F/PUWKDRdN3KENS0U5KvXwbFu', 'L', 'XII IPA 5', 'IPA', '08134330193', 'sarah35@email.com', 'Jl. Contoh No. 177', 'aktif', '2005-06-30', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(36, '347465923', 'Hendra Kuswandari', 'hendra36', '$2y$12$wr51xkUwB2Vm2YYbgKSR6OeWpaEwivWM0XOOjFL47sRLjW4qiPDE2', 'P', 'XI IPA 5', 'IPA', '08115524104', 'hendra36@email.com', 'Jl. Contoh No. 337', 'aktif', '2004-03-07', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(37, '967941600', 'Hendra Hidayat', 'hendra37', '$2y$12$95kpGH5mSRZyXDqhPUhJ1enw77g/WMHfwRlZazJW3InJUeO7q.D/C', 'L', 'XI IPS 1', 'IPS', '08916209440', 'hendra37@email.com', 'Jl. Contoh No. 253', 'aktif', '2004-06-21', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(38, '606868781', 'Bayu Sutrisno', 'bayu38', '$2y$12$uqp4378/Q4bkmEBMf3CFROT3ysrznHxvxn/rr5TQ20YF2Xaqia03i', 'P', 'XII IPS 4', 'IPS', '08845087052', 'bayu38@email.com', 'Jl. Contoh No. 826', 'aktif', '2006-07-18', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(39, '804249812', 'Rizki Kusuma', 'rizki39', '$2y$12$zt8Z8IEd3f9.6KoTzAkBbu5vCnW6AxNBQfIYx45ABd7W9opZHP6Du', 'L', 'XII IPA 4', 'IPA', '08105439203', 'rizki39@email.com', 'Jl. Contoh No. 316', 'aktif', '2008-03-17', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(40, '509359761', 'Rina Susanti', 'rina40', '$2y$12$k9nFGyEHaWUxYAUXPh6e2.J6tICiH/lrDx531s3M7amKf0XFBILzi', 'L', 'X IPS 5', 'IPS', '08588162377', 'rina40@email.com', 'Jl. Contoh No. 715', 'aktif', '2007-05-17', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(41, '353650976', 'Bayu Kuswandari', 'bayu41', '$2y$12$oVD0MKQle8QeSdYAlQBEZ.Gnbzcrc/9TMIG9p8q1.4nQVbElEo2E.', 'P', 'X IPA 5', 'IPA', '08604851487', 'bayu41@email.com', 'Jl. Contoh No. 885', 'aktif', '2004-11-16', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(42, '777500226', 'Sarah Putra', 'sarah42', '$2y$12$3HOm.SnSevRQbbXgUKDwWe13NZ5DLpLa/gAfIxGRS.c3H9a.4sFSi', 'P', 'X IPA 3', 'IPA', '08520958558', 'sarah42@email.com', 'Jl. Contoh No. 272', 'aktif', '2004-11-26', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(43, '649146751', 'Fajar Hidayat', 'fajar43', '$2y$12$3jpriCKz8rvzNSRQXg3TCO4YhRpUPXcTxRTDJUaBWcTwsEIZAEUcq', 'L', 'XII IPA 2', 'IPA', '08835013573', 'fajar43@email.com', 'Jl. Contoh No. 858', 'aktif', '2007-12-10', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(44, '621658719', 'Dewi Saputra', 'dewi44', '$2y$12$haKfT/Au/yMWI6KqrCGFSuBwSiGYRUAPTAiWTx9OynkGJ4VUdhdYG', 'L', 'X IPA 4', 'IPA', '08719156287', 'dewi44@email.com', 'Jl. Contoh No. 73', 'aktif', '2005-01-11', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(45, '764172775', 'Muhammad Anggraini', 'muhammad45', '$2y$12$AIKwnzSnjHaK49mRCtlO4e9/MUTYwdAjWA583WEZhAWozdPyyraPO', 'P', 'XI IPS 1', 'IPS', '08647479040', 'muhammad45@email.com', 'Jl. Contoh No. 834', 'aktif', '2005-10-01', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(46, '182835872', 'Dewi Sutrisno', 'dewi46', '$2y$12$L.mvRAJ/PUQkX5pCzDpQ3.DMlw0GicdTQ5I8Ob8Dzcs9jJVranfhm', 'L', 'XII IPA 1', 'IPA', '08323105897', 'dewi46@email.com', 'Jl. Contoh No. 968', 'aktif', '2005-06-01', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(47, '472523507', 'Rizki Santoso', 'rizki47', '$2y$12$GQoE1t6nSVk2Joco0dEme.ahbYG8EUlJ4bFDV9sIyc2YsT/bhViRq', 'P', 'XII IPS 5', 'IPS', '08281271392', 'rizki47@email.com', 'Jl. Contoh No. 474', 'aktif', '2005-10-20', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(48, '685950297', 'Abdul Fitriani', 'abdul48', '$2y$12$SM2MsqT8uvnLm5KvQe9geOhbP9fb2HjA/Z6nZMNyUuibfGQoghsHe', 'P', 'XI IPS 1', 'IPS', '08181082303', 'abdul48@email.com', 'Jl. Contoh No. 588', 'aktif', '2006-11-15', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(49, '141205650', 'Muhammad Saputra', 'muhammad49', '$2y$12$n1h8h/g9GQLDvIf1syKsleWkcLVcRYx4iFXm4bKC1lA5ec0vvSqeW', 'L', 'XI IPS 3', 'IPS', '08700694986', 'muhammad49@email.com', 'Jl. Contoh No. 942', 'aktif', '2006-06-22', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(50, '235940245', 'Citra Sari', 'citra50', '$2y$12$md/x2gqxryEI0aFAk5a6QuVV9H8685Ao/bBDMMXEyf2Bs3vtwrkLO', 'L', 'XI IPA 1', 'IPA', '08806295104', 'citra50@email.com', 'Jl. Contoh No. 178', 'aktif', '2006-06-11', NULL, NULL, '2026-02-25 07:50:54', '2026-02-25 07:50:54'),
(51, '213123', 'chloe', 'chloe', '$2y$12$mLWV8j0zu2tUkQwHo11Z6eajVJB6EqPDC8SUeDLKuWnFsEVbq0.FW', 'P', 'RPL 12 A', 'RPL', '07832156316', 'chloe@gmail.com', 'disono', 'aktif', '2026-02-03', NULL, NULL, '2026-02-25 08:26:11', '2026-02-25 08:26:11'),
(52, 'dd', 'dd', 'dd', '$2y$12$sJHrt.bbl4GFYV2zXblGUuRG/MKjuU7zePlb4gRQPknHpSgd5sVg2', 'L', 'dd', 'd', '324234', 'dd@gmail.com', 'asda', 'aktif', '2026-02-25', NULL, NULL, '2026-02-25 09:41:37', '2026-02-25 09:41:37');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_02_25_023349_create_books_table', 1),
(5, '2026_02_25_023349_create_members_table', 1),
(6, '2026_02_25_023405_create_transactions_table', 1),
(7, '2026_02_25_023455_create_admins_table', 1),
(8, '2026_02_25_025538_add_photo_to_admins_table', 1),
(9, '2026_02_25_025538_add_photo_to_members_table', 1),
(10, '2026_02_25_025601_create_settings_table', 1),
(11, '2026_02_25_035235_create_user_logs_table', 1),
(12, '2026_02_25_035238_create_activity_logs_table', 1),
(13, '2026_02_25_035623_add_image_to_books_table', 1),
(14, '2026_02_25_064024_add_deleted_at_to_books_table', 1),
(15, '2026_02_25_070000_add_index_to_books_table', 2),
(16, '2026_02_25_080000_add_payment_columns_to_transactions_table', 3),
(17, '2026_02_25_080000_create_payments_table', 4),
(18, '2026_02_25_171148_add_no_fine_to_payments_metode_pembayaran', 5);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_pembayaran` varchar(255) NOT NULL,
  `transaction_id` bigint(20) UNSIGNED NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `jumlah` decimal(10,2) NOT NULL,
  `metode_pembayaran` enum('transfer','tunai','e-wallet','no_fine') NOT NULL DEFAULT 'transfer',
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `keterangan` text DEFAULT NULL,
  `tanggal_pembayaran` timestamp NULL DEFAULT NULL,
  `tanggal_approve` timestamp NULL DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `catatan_admin` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `kode_pembayaran`, `transaction_id`, `member_id`, `jumlah`, `metode_pembayaran`, `bukti_pembayaran`, `status`, `keterangan`, `tanggal_pembayaran`, `tanggal_approve`, `approved_by`, `catatan_admin`, `created_at`, `updated_at`) VALUES
(3, 'PAY1772037989874', 208, 51, 2698.95, 'tunai', 'payment_1772037989_QcUJvA8MiD.jpg', 'approved', 'd', '2026-02-25 09:46:29', '2026-02-25 09:47:29', 1, 'rerer', '2026-02-25 09:46:29', '2026-02-25 09:47:29'),
(4, 'PAY1772038373444', 210, 51, 9703.40, 'e-wallet', 'payment_1772038373_N9rQDN8OBA.jpg', 'approved', 'gege', '2026-02-25 09:52:53', '2026-02-25 10:02:49', 1, 'oke', '2026-02-25 09:52:53', '2026-02-25 10:02:49'),
(5, 'PAY1772039401698', 213, 51, 1715.29, 'transfer', 'payment_1772039401_voAcY02X4x.jpg', 'approved', 'dd', '2026-02-25 10:10:01', '2026-02-25 10:14:24', 1, NULL, '2026-02-25 10:10:01', '2026-02-25 10:14:24'),
(6, 'PAY1772039555895', 154, 50, 0.00, 'no_fine', NULL, 'approved', 'Tidak ada denda - buku dikembalikan tepat waktu', '2026-02-25 10:12:35', '2026-02-25 10:12:35', 1, 'Otomatis: Tidak ada denda', '2026-02-25 10:12:35', '2026-02-25 10:12:35');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'text',
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `type`, `description`, `created_at`, `updated_at`) VALUES
(1, 'app_name', 'PBSMA', 'text', 'Nama aplikasi', '2026-02-25 07:59:26', '2026-02-25 09:42:46'),
(2, 'app_description', NULL, 'text', 'Deskripsi aplikasi', '2026-02-25 07:59:26', '2026-02-25 07:59:26'),
(3, 'max_loan_days', '7', 'integer', 'Maksimal hari peminjaman', '2026-02-25 07:59:26', '2026-02-25 07:59:26'),
(4, 'fine_per_day', '1000', 'integer', 'Denda per hari', '2026-02-25 07:59:26', '2026-02-25 07:59:26'),
(5, 'max_books', '3', 'integer', 'Maksimal buku per siswa', '2026-02-25 07:59:26', '2026-02-25 07:59:26'),
(6, 'app_logo', '1772031566_logopinjambuku.png', 'image', 'Logo aplikasi', '2026-02-25 07:59:26', '2026-02-25 07:59:26');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_transaksi` varchar(255) NOT NULL,
  `member_id` bigint(20) UNSIGNED NOT NULL,
  `book_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `batas_pengembalian` date NOT NULL,
  `status` enum('dipinjam','dikembalikan','terlambat','menunggu_pembayaran','pembayaran_ditolak') NOT NULL DEFAULT 'dipinjam',
  `denda` int(11) NOT NULL DEFAULT 0,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tanggal_pembayaran` date DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `catatan_pembayaran` text DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `kode_transaksi`, `member_id`, `book_id`, `tanggal_pinjam`, `tanggal_kembali`, `batas_pengembalian`, `status`, `denda`, `keterangan`, `created_at`, `updated_at`, `tanggal_pembayaran`, `bukti_pembayaran`, `catatan_pembayaran`, `approved_at`, `approved_by`) VALUES
(154, 'TRX00001', 50, 215, '2026-02-23', '2026-03-04', '2026-03-02', 'dikembalikan', 3747, 'Transaksi peminjaman buku Man Tiger', '2026-02-25 08:31:58', '2026-02-25 08:31:58', NULL, NULL, NULL, NULL, NULL),
(155, 'TRX00002', 43, 280, '2026-02-02', '2026-02-04', '2026-02-09', 'dikembalikan', 0, 'Transaksi peminjaman buku Pendidikan Kewarganegaraan Kelas XI', '2026-02-25 08:31:58', '2026-02-25 08:31:58', NULL, NULL, NULL, NULL, NULL),
(156, 'TRX00003', 11, 222, '2026-02-04', '2026-02-05', '2026-02-11', 'dikembalikan', 0, 'Transaksi peminjaman buku Negeri 5 Menara', '2026-02-25 08:31:58', '2026-02-25 08:31:58', NULL, NULL, NULL, NULL, NULL),
(157, 'TRX00004', 43, 297, '2026-02-24', '2026-03-02', '2026-03-03', 'dikembalikan', 0, 'Transaksi peminjaman buku Atlas Dunia', '2026-02-25 08:31:58', '2026-02-25 08:31:58', NULL, NULL, NULL, NULL, NULL),
(158, 'TRX00005', 25, 293, '2026-02-06', NULL, '2026-02-13', 'terlambat', 2059, 'Transaksi peminjaman buku TIK Kelas XII', '2026-02-25 08:31:58', '2026-02-25 08:31:58', NULL, NULL, NULL, NULL, NULL),
(159, 'TRX00006', 29, 272, '2026-02-20', '2026-03-01', '2026-02-27', 'dikembalikan', 1607, 'Transaksi peminjaman buku Geografi Kelas XII', '2026-02-25 08:31:58', '2026-02-25 08:31:58', NULL, NULL, NULL, NULL, NULL),
(160, 'TRX00007', 40, 297, '2026-02-22', NULL, '2026-03-01', 'terlambat', 7203, 'Transaksi peminjaman buku Atlas Dunia', '2026-02-25 08:31:58', '2026-02-25 08:31:58', NULL, NULL, NULL, NULL, NULL),
(161, 'TRX00008', 24, 204, '2026-02-19', NULL, '2026-02-26', 'dipinjam', 0, 'Transaksi peminjaman buku Edensor', '2026-02-25 08:31:58', '2026-02-25 08:31:58', NULL, NULL, NULL, NULL, NULL),
(162, 'TRX00009', 15, 285, '2026-02-07', NULL, '2026-02-14', 'dipinjam', 0, 'Transaksi peminjaman buku Seni Budaya Kelas X', '2026-02-25 08:31:58', '2026-02-25 08:31:58', NULL, NULL, NULL, NULL, NULL),
(163, 'TRX00010', 42, 203, '2026-01-30', '2026-02-02', '2026-02-06', 'dikembalikan', 0, 'Transaksi peminjaman buku Sang Pemimpi', '2026-02-25 08:31:58', '2026-02-25 08:31:58', NULL, NULL, NULL, NULL, NULL),
(164, 'TRX00011', 21, 236, '2026-01-29', '2026-01-31', '2026-02-05', 'dikembalikan', 0, 'Transaksi peminjaman buku Burlian', '2026-02-25 08:31:58', '2026-02-25 08:31:58', NULL, NULL, NULL, NULL, NULL),
(165, 'TRX00012', 34, 271, '2026-02-09', NULL, '2026-02-16', 'dipinjam', 0, 'Transaksi peminjaman buku Geografi Kelas XI', '2026-02-25 08:31:58', '2026-02-25 08:31:58', NULL, NULL, NULL, NULL, NULL),
(166, 'TRX00013', 30, 234, '2026-02-11', '2026-02-25', '2026-02-18', 'dikembalikan', 8477, 'Transaksi peminjaman buku Bintang', '2026-02-25 08:31:58', '2026-02-25 08:42:36', '2026-02-20', 'sample_payment_13.jpg', NULL, '2026-02-25 08:42:36', 1),
(167, 'TRX00014', 51, 235, '2026-02-07', NULL, '2026-02-14', 'terlambat', 4040, 'Transaksi peminjaman buku Ceros dan Batozar', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-20', 'sample_payment_13.jpg', NULL, NULL, NULL),
(168, 'TRX00015', 33, 284, '2026-01-29', '2026-02-01', '2026-02-05', 'dikembalikan', 0, 'Transaksi peminjaman buku Pendidikan Agama Islam Kelas XII', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-20', 'sample_payment_13.jpg', NULL, NULL, NULL),
(169, 'TRX00016', 19, 280, '2026-02-24', '2026-03-01', '2026-03-03', 'dikembalikan', 0, 'Transaksi peminjaman buku Pendidikan Kewarganegaraan Kelas XI', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-20', 'sample_payment_13.jpg', NULL, NULL, NULL),
(170, 'TRX00017', 17, 293, '2026-02-11', NULL, '2026-02-18', 'dipinjam', 0, 'Transaksi peminjaman buku TIK Kelas XII', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-20', 'sample_payment_13.jpg', NULL, NULL, NULL),
(171, 'TRX00018', 14, 236, '2026-01-28', NULL, '2026-02-04', 'terlambat', 3571, 'Transaksi peminjaman buku Burlian', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-20', 'sample_payment_13.jpg', NULL, NULL, NULL),
(172, 'TRX00019', 44, 223, '2026-02-12', '2026-02-12', '2026-02-19', 'dikembalikan', 0, 'Transaksi peminjaman buku Ranah 3 Warna', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-20', 'sample_payment_13.jpg', NULL, NULL, NULL),
(173, 'TRX00020', 15, 280, '2026-02-21', '2026-02-26', '2026-02-28', 'dikembalikan', 0, 'Transaksi peminjaman buku Pendidikan Kewarganegaraan Kelas XI', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-20', 'sample_payment_13.jpg', NULL, NULL, NULL),
(174, 'TRX00021', 49, 217, '2026-01-29', NULL, '2026-02-05', 'terlambat', 8198, 'Transaksi peminjaman buku Dilan 1990', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-20', 'sample_payment_13.jpg', NULL, NULL, NULL),
(175, 'TRX00022', 40, 204, '2026-02-07', NULL, '2026-02-14', 'terlambat', 5192, 'Transaksi peminjaman buku Edensor', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-20', 'sample_payment_13.jpg', NULL, NULL, NULL),
(176, 'TRX00023', 32, 212, '2026-02-02', NULL, '2026-02-09', 'dipinjam', 0, 'Transaksi peminjaman buku Pulang', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-20', 'sample_payment_13.jpg', NULL, NULL, NULL),
(177, 'TRX00024', 33, 271, '2026-02-02', NULL, '2026-02-09', 'pembayaran_ditolak', 3024, 'Transaksi peminjaman buku Geografi Kelas XI', '2026-02-25 08:31:58', '2026-02-25 08:43:07', '2026-02-15', 'sample_payment_24.jpg', 'wses (DITOLAK: 25-02-2026 15:43)', NULL, 1),
(178, 'TRX00025', 39, 288, '2026-02-16', NULL, '2026-02-24', 'terlambat', 3863, 'Transaksi peminjaman buku Penjaskes Kelas X', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-15', 'sample_payment_24.jpg', NULL, NULL, NULL),
(179, 'TRX00026', 5, 253, '2026-02-06', '2026-02-12', '2026-02-13', 'dikembalikan', 0, 'Transaksi peminjaman buku Fisika untuk SMA Kelas XI', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-15', 'sample_payment_24.jpg', NULL, NULL, NULL),
(180, 'TRX00027', 22, 297, '2026-02-07', '2026-02-07', '2026-02-14', 'dikembalikan', 0, 'Transaksi peminjaman buku Atlas Dunia', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-15', 'sample_payment_24.jpg', NULL, NULL, NULL),
(181, 'TRX00028', 40, 255, '2026-01-27', '2026-02-05', '2026-02-03', 'dikembalikan', 4031, 'Transaksi peminjaman buku Kimia untuk SMA Kelas X', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-15', 'sample_payment_24.jpg', NULL, NULL, NULL),
(182, 'TRX00029', 19, 216, '2026-02-08', '2026-02-10', '2026-02-15', 'dikembalikan', 0, 'Transaksi peminjaman buku Seperti Dendam, Rindu Harus Dibayar Tuntas', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-15', 'sample_payment_24.jpg', NULL, NULL, NULL),
(183, 'TRX00030', 14, 285, '2026-02-03', '2026-02-08', '2026-02-10', 'dikembalikan', 0, 'Transaksi peminjaman buku Seni Budaya Kelas X', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-15', 'sample_payment_24.jpg', NULL, NULL, NULL),
(184, 'TRX00031', 45, 245, '2026-02-22', NULL, '2026-03-01', 'menunggu_pembayaran', 4333, 'Transaksi peminjaman buku Robohnya Surau Kami', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-25', 'sample_payment_31.jpg', NULL, NULL, NULL),
(185, 'TRX00032', 21, 229, '2026-02-23', '2026-02-28', '2026-03-02', 'dikembalikan', 0, 'Transaksi peminjaman buku Pudarnya Pesona Cleopatra', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-25', 'sample_payment_31.jpg', NULL, NULL, NULL),
(186, 'TRX00033', 48, 228, '2026-02-09', '2026-02-10', '2026-02-16', 'dikembalikan', 0, 'Transaksi peminjaman buku Dalam Mihrab Cinta', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-25', 'sample_payment_31.jpg', NULL, NULL, NULL),
(187, 'TRX00034', 23, 228, '2026-01-30', '2026-01-30', '2026-02-06', 'dikembalikan', 0, 'Transaksi peminjaman buku Dalam Mihrab Cinta', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-25', 'sample_payment_31.jpg', NULL, NULL, NULL),
(188, 'TRX00035', 40, 251, '2026-02-05', NULL, '2026-02-12', 'dipinjam', 0, 'Transaksi peminjaman buku Matematika untuk SMA Kelas XII', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-25', 'sample_payment_31.jpg', NULL, NULL, NULL),
(189, 'TRX00036', 42, 257, '2026-02-16', '2026-02-16', '2026-02-23', 'dikembalikan', 0, 'Transaksi peminjaman buku Kimia untuk SMA Kelas XII', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-25', 'sample_payment_31.jpg', NULL, NULL, NULL),
(190, 'TRX00037', 25, 270, '2026-02-17', NULL, '2026-02-24', 'dipinjam', 0, 'Transaksi peminjaman buku Geografi Kelas X', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-25', 'sample_payment_31.jpg', NULL, NULL, NULL),
(191, 'TRX00038', 4, 247, '2026-01-29', NULL, '2026-02-05', 'menunggu_pembayaran', 7482, 'Transaksi peminjaman buku Suplemen', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-21', 'sample_payment_38.jpg', NULL, NULL, NULL),
(192, 'TRX00039', 8, 289, '2026-02-05', '2026-02-10', '2026-02-12', 'dikembalikan', 0, 'Transaksi peminjaman buku Penjaskes Kelas XI', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-21', 'sample_payment_38.jpg', NULL, NULL, NULL),
(193, 'TRX00040', 51, 228, '2026-01-31', '2026-02-02', '2026-02-07', 'dikembalikan', 0, 'Transaksi peminjaman buku Dalam Mihrab Cinta', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-21', 'sample_payment_38.jpg', NULL, NULL, NULL),
(194, 'TRX00041', 40, 267, '2026-01-26', '2026-02-04', '2026-02-02', 'dikembalikan', 1307, 'Transaksi peminjaman buku Sejarah Indonesia Kelas X', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-21', 'sample_payment_38.jpg', NULL, NULL, NULL),
(195, 'TRX00042', 26, 247, '2026-02-22', '2026-03-01', '2026-03-01', 'dikembalikan', 0, 'Transaksi peminjaman buku Suplemen', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-21', 'sample_payment_38.jpg', NULL, NULL, NULL),
(196, 'TRX00043', 30, 271, '2026-02-09', '2026-02-17', '2026-02-16', 'dikembalikan', 1102, 'Transaksi peminjaman buku Geografi Kelas XI', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-21', 'sample_payment_38.jpg', NULL, NULL, NULL),
(197, 'TRX00044', 17, 276, '2026-02-24', NULL, '2026-03-03', 'dipinjam', 0, 'Transaksi peminjaman buku Sosiologi Kelas X', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-21', 'sample_payment_38.jpg', NULL, NULL, NULL),
(198, 'TRX00045', 48, 254, '2026-02-18', NULL, '2026-02-25', 'terlambat', 8805, 'Transaksi peminjaman buku Fisika untuk SMA Kelas XII', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-21', 'sample_payment_38.jpg', NULL, NULL, NULL),
(199, 'TRX00046', 29, 253, '2026-02-12', NULL, '2026-02-19', 'dipinjam', 0, 'Transaksi peminjaman buku Fisika untuk SMA Kelas XI', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-21', 'sample_payment_38.jpg', NULL, NULL, NULL),
(200, 'TRX00047', 32, 210, '2026-02-13', '2026-02-20', '2026-02-20', 'dikembalikan', 0, 'Transaksi peminjaman buku Saman', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-21', 'sample_payment_38.jpg', NULL, NULL, NULL),
(201, 'TRX00048', 37, 282, '2026-02-20', '2026-02-23', '2026-02-27', 'dikembalikan', 0, 'Transaksi peminjaman buku Pendidikan Agama Islam Kelas X', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-21', 'sample_payment_38.jpg', NULL, NULL, NULL),
(202, 'TRX00049', 18, 251, '2026-01-31', '2026-02-06', '2026-02-07', 'dikembalikan', 0, 'Transaksi peminjaman buku Matematika untuk SMA Kelas XII', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-21', 'sample_payment_38.jpg', NULL, NULL, NULL),
(203, 'TRX00050', 20, 253, '2026-02-13', '2026-02-22', '2026-02-20', 'dikembalikan', 4224, 'Transaksi peminjaman buku Fisika untuk SMA Kelas XI', '2026-02-25 08:31:58', '2026-02-25 08:31:58', '2026-02-21', 'sample_payment_38.jpg', NULL, NULL, NULL),
(204, 'TRX20260225153427194', 51, 256, '2026-02-25', '2026-02-25', '2026-02-23', 'dikembalikan', 2000, NULL, '2026-02-25 08:34:27', '2026-02-25 08:35:24', NULL, NULL, NULL, NULL, NULL),
(205, 'TRX20260225153533896', 51, 257, '2026-02-25', '2026-02-25', '2026-02-22', 'dikembalikan', -3679, NULL, '2026-02-25 08:35:33', '2026-02-25 09:17:07', NULL, NULL, NULL, NULL, NULL),
(206, 'TRX20260225161717346', 51, 258, '2026-02-25', '2026-02-25', '2026-02-22', 'dikembalikan', 3699, 'Denda telah dibayar, buku dapat dikembalikan', '2026-02-25 09:17:17', '2026-02-25 09:46:46', NULL, NULL, NULL, NULL, NULL),
(207, 'TRX20260225163142580', 51, 257, '2026-02-25', '2026-02-25', '2026-02-20', 'dikembalikan', 5703, 'Denda telah dibayar, buku dapat dikembalikan', '2026-02-25 09:31:42', '2026-02-25 09:51:40', NULL, NULL, NULL, NULL, NULL),
(208, 'TRX20260225163218996', 51, 259, '2026-02-25', '2026-02-25', '2026-02-23', 'dikembalikan', 2703, 'Denda telah dibayar, buku dapat dikembalikan', '2026-02-25 09:32:18', '2026-02-25 09:51:38', NULL, NULL, NULL, NULL, NULL),
(209, 'TRX20260225164235567', 51, 204, '2026-02-25', '2026-02-25', '2026-02-28', 'dikembalikan', 0, NULL, '2026-02-25 09:42:35', '2026-02-25 09:46:56', NULL, NULL, NULL, NULL, NULL),
(210, 'TRX20260225165217911', 51, 259, '2026-02-25', '2026-02-25', '2026-02-16', 'dikembalikan', 9703, 'Denda telah dibayar dan disetujui, buku dikembalikan otomatis', '2026-02-25 09:52:17', '2026-02-25 10:02:49', NULL, NULL, NULL, NULL, NULL),
(211, 'TRX20260225170802292', 51, 258, '2026-02-25', '2026-02-25', '2026-03-04', 'dikembalikan', 0, NULL, '2026-02-25 10:08:02', '2026-02-25 10:08:19', NULL, NULL, NULL, NULL, NULL),
(212, 'TRX20260225170813434', 51, 258, '2026-02-25', '2026-02-25', '2026-03-04', 'dikembalikan', 0, NULL, '2026-02-25 10:08:13', '2026-02-25 10:11:07', NULL, NULL, NULL, NULL, NULL),
(213, 'TRX20260225170856499', 51, 259, '2026-02-25', '2026-02-25', '2026-02-24', 'dikembalikan', 1715, 'Denda telah dibayar dan disetujui, buku dikembalikan otomatis', '2026-02-25 10:08:56', '2026-02-25 10:14:24', NULL, NULL, NULL, NULL, NULL),
(214, 'TRX20260225171407682', 51, 258, '2026-02-25', '2026-02-25', '2026-03-04', 'dikembalikan', 0, NULL, '2026-02-25 10:14:07', '2026-02-25 10:14:11', NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_logs`
--

CREATE TABLE `user_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_type` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `action` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_logs`
--

INSERT INTO `user_logs` (`id`, `user_type`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `old_values`, `new_values`, `created_at`, `updated_at`) VALUES
(1, 'admin', 1, 'logout', 'User admin logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 08:21:43', '2026-02-25 08:21:43'),
(2, 'member', 51, 'login', 'User chloe logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 08:26:19', '2026-02-25 08:26:19'),
(3, 'member', 51, 'borrow', 'Meminjam buku: Ekonomi Kelas XI', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 08:26:33', '2026-02-25 08:26:33'),
(4, 'member', 51, 'return', 'Mengembalikan buku: Ekonomi Kelas XI', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 08:26:43', '2026-02-25 08:26:43'),
(5, 'member', 51, 'borrow', 'Meminjam buku: Kimia untuk SMA Kelas XII', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 08:26:46', '2026-02-25 08:26:46'),
(6, 'member', 51, 'login', 'User chloe logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 08:34:04', '2026-02-25 08:34:04'),
(7, 'member', 51, 'borrow', 'Meminjam buku: Kimia untuk SMA Kelas XI', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 08:34:27', '2026-02-25 08:34:27'),
(8, 'member', 51, 'return', 'Mengembalikan buku: Kimia untuk SMA Kelas XI', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 08:35:24', '2026-02-25 08:35:24'),
(9, 'member', 51, 'borrow', 'Meminjam buku: Kimia untuk SMA Kelas XII', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 08:35:33', '2026-02-25 08:35:33'),
(10, 'admin', 1, 'login', 'User admin logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 08:42:08', '2026-02-25 08:42:08'),
(11, 'admin', 1, 'delete_book', 'Menghapus buku: Kimia untuk SMA Kelas XI', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, '{\"deleted_book_data\":{\"id\":256,\"kode_buku\":\"BK055\",\"judul\":\"Kimia untuk SMA Kelas XI\",\"pengarang\":\"Tim Guru Kimia\",\"penerbit\":\"Erlangga\",\"tahun_terbit\":2014,\"isbn\":\"9781035673787\",\"cover_image\":\"1772002420_C0045100110.png\",\"deleted_at\":null,\"deskripsi\":\"Buku Kimia untuk SMA Kelas XI karya Tim Guru Kimia. Penerbit Erlangga.\",\"stok\":7,\"kategori\":\"Pelajaran\",\"lokasi_rak\":\"F5\",\"status\":\"tersedia\",\"created_at\":\"2026-02-25T15:18:59.000000Z\",\"updated_at\":\"2026-02-25T15:35:24.000000Z\"}}', '2026-02-25 08:56:57', '2026-02-25 08:56:57'),
(12, 'admin', 1, 'logout', 'User admin logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:12:24', '2026-02-25 09:12:24'),
(13, 'member', 51, 'login', 'User chloe logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:14:51', '2026-02-25 09:14:51'),
(14, 'member', 51, 'return', 'Mengembalikan buku: Kimia untuk SMA Kelas XII', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:17:07', '2026-02-25 09:17:07'),
(15, 'member', 51, 'borrow', 'Meminjam buku: Biologi untuk SMA Kelas X', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:17:17', '2026-02-25 09:17:17'),
(16, 'member', 51, 'logout', 'User chloe logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:24:44', '2026-02-25 09:24:44'),
(17, 'admin', 1, 'login', 'User admin logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:25:28', '2026-02-25 09:25:28'),
(18, 'admin', 1, 'logout', 'User admin logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:31:17', '2026-02-25 09:31:17'),
(19, 'member', 51, 'login', 'User chloe logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:31:32', '2026-02-25 09:31:32'),
(20, 'member', 51, 'borrow', 'Meminjam buku: Kimia untuk SMA Kelas XII', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:31:42', '2026-02-25 09:31:42'),
(21, 'member', 51, 'borrow', 'Meminjam buku: Biologi untuk SMA Kelas XI', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:32:18', '2026-02-25 09:32:18'),
(22, 'member', 51, 'logout', 'User chloe logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:33:31', '2026-02-25 09:33:31'),
(23, 'admin', 1, 'login', 'User admin logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:33:37', '2026-02-25 09:33:37'),
(24, 'admin', 1, 'create_book', 'Menambah buku baru: d', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, '{\"book_id\":302,\"kode_buku\":\"d\",\"judul\":\"d\",\"pengarang\":\"d\",\"penerbit\":\"d\",\"stok\":1}', '2026-02-25 09:40:57', '2026-02-25 09:40:57'),
(25, 'admin', 1, 'update_book', 'Mengupdate buku: d', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, '{\"book_id\":302,\"old_data\":{\"id\":302,\"kode_buku\":\"d\",\"judul\":\"d\",\"pengarang\":\"d\",\"penerbit\":\"d\",\"tahun_terbit\":2026,\"isbn\":\"d\",\"cover_image\":\"1772037657_chefria.jpg\",\"deleted_at\":null,\"deskripsi\":\"d\",\"stok\":1,\"kategori\":\"referensi\",\"lokasi_rak\":\"dd\",\"status\":\"tersedia\",\"created_at\":\"2026-02-25T16:40:57.000000Z\",\"updated_at\":\"2026-02-25T16:40:57.000000Z\"},\"new_data\":{\"_token\":\"Z6nfyutBtRVPQQkYgXGm2bKHZGwsGldvWCeu4UPm\",\"_method\":\"PUT\",\"kode_buku\":\"dd\",\"isbn\":\"d\",\"judul\":\"d\",\"pengarang\":\"d\",\"penerbit\":\"d\",\"tahun_terbit\":\"2026\",\"stok\":\"1\",\"kategori\":\"referensi\",\"lokasi_rak\":\"dd\",\"status\":\"tersedia\",\"deskripsi\":\"d\"}}', '2026-02-25 09:41:03', '2026-02-25 09:41:03'),
(26, 'admin', 1, 'delete_book', 'Menghapus buku: d', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, '{\"deleted_book_data\":{\"id\":302,\"kode_buku\":\"dd\",\"judul\":\"d\",\"pengarang\":\"d\",\"penerbit\":\"d\",\"tahun_terbit\":2026,\"isbn\":\"d\",\"cover_image\":\"1772037657_chefria.jpg\",\"deleted_at\":null,\"deskripsi\":\"d\",\"stok\":1,\"kategori\":\"referensi\",\"lokasi_rak\":\"dd\",\"status\":\"tersedia\",\"created_at\":\"2026-02-25T16:40:57.000000Z\",\"updated_at\":\"2026-02-25T16:41:03.000000Z\"}}', '2026-02-25 09:41:06', '2026-02-25 09:41:06'),
(27, 'admin', 1, 'create_member', 'Menambah member baru: dd', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, '{\"member_id\":52,\"nisn\":\"dd\",\"username\":\"dd\",\"nama_lengkap\":\"dd\",\"kelas\":\"dd\",\"jurusan\":\"d\"}', '2026-02-25 09:41:37', '2026-02-25 09:41:37'),
(28, 'admin', 1, 'logout', 'User admin logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:41:48', '2026-02-25 09:41:48'),
(29, 'member', 52, 'login', 'User dd logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:41:54', '2026-02-25 09:41:54'),
(30, 'member', 52, 'logout', 'User dd logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:41:59', '2026-02-25 09:41:59'),
(31, 'admin', 1, 'login', 'User admin logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:42:14', '2026-02-25 09:42:14'),
(32, 'admin', 1, 'logout', 'User admin logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:44:02', '2026-02-25 09:44:02'),
(33, 'member', 51, 'login', 'User chloe logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:44:10', '2026-02-25 09:44:10'),
(34, 'member', 51, 'logout', 'User chloe logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:45:22', '2026-02-25 09:45:22'),
(35, 'admin', 1, 'login', 'User admin logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:45:36', '2026-02-25 09:45:36'),
(36, 'admin', 1, 'logout', 'User admin logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:46:02', '2026-02-25 09:46:02'),
(37, 'member', 51, 'login', 'User chloe logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:46:09', '2026-02-25 09:46:09'),
(38, 'member', 51, 'return', 'Mengembalikan buku: Biologi untuk SMA Kelas X', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:46:46', '2026-02-25 09:46:46'),
(39, 'member', 51, 'return', 'Mengembalikan buku: Edensor', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:46:56', '2026-02-25 09:46:56'),
(40, 'member', 51, 'logout', 'User chloe logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:47:01', '2026-02-25 09:47:01'),
(41, 'admin', 1, 'login', 'User admin logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:47:08', '2026-02-25 09:47:08'),
(42, 'admin', 1, 'logout', 'User admin logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:47:32', '2026-02-25 09:47:32'),
(43, 'member', 51, 'login', 'User chloe logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:47:41', '2026-02-25 09:47:41'),
(44, 'member', 51, 'return', 'Mengembalikan buku: Biologi untuk SMA Kelas XI', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:51:38', '2026-02-25 09:51:38'),
(45, 'member', 51, 'return', 'Mengembalikan buku: Kimia untuk SMA Kelas XII', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:51:40', '2026-02-25 09:51:40'),
(46, 'member', 51, 'borrow', 'Meminjam buku: Biologi untuk SMA Kelas XI', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:52:17', '2026-02-25 09:52:17'),
(47, 'member', 51, 'logout', 'User chloe logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:52:59', '2026-02-25 09:52:59'),
(48, 'admin', 1, 'login', 'User admin logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 09:53:06', '2026-02-25 09:53:06'),
(49, 'admin', 1, 'logout', 'User admin logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 10:02:57', '2026-02-25 10:02:57'),
(50, 'member', 51, 'login', 'User chloe logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 10:03:06', '2026-02-25 10:03:06'),
(51, 'member', 51, 'borrow', 'Meminjam buku: Biologi untuk SMA Kelas X', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 10:08:02', '2026-02-25 10:08:02'),
(52, 'member', 51, 'borrow', 'Meminjam buku: Biologi untuk SMA Kelas X', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 10:08:13', '2026-02-25 10:08:13'),
(53, 'member', 51, 'return', 'Mengembalikan buku: Biologi untuk SMA Kelas X', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 10:08:19', '2026-02-25 10:08:19'),
(54, 'member', 51, 'borrow', 'Meminjam buku: Biologi untuk SMA Kelas XI', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 10:08:56', '2026-02-25 10:08:56'),
(55, 'member', 51, 'borrow', 'Meminjam buku: Biologi untuk SMA Kelas X', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 10:14:07', '2026-02-25 10:14:07'),
(56, 'member', 51, 'return', 'Mengembalikan buku: Biologi untuk SMA Kelas X', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 10:14:11', '2026-02-25 10:14:11'),
(57, 'member', 51, 'logout', 'User chloe logged out', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 10:14:13', '2026-02-25 10:14:13'),
(58, 'admin', 1, 'login', 'User admin logged in', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', NULL, NULL, '2026-02-25 10:14:20', '2026-02-25 10:14:20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_log_type_activity_index` (`log_type`,`activity`),
  ADD KEY `activity_logs_performed_by_index` (`performed_by`),
  ADD KEY `activity_logs_created_at_index` (`created_at`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_username_unique` (`username`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `books_kode_buku_unique` (`kode_buku`),
  ADD UNIQUE KEY `books_isbn_unique` (`isbn`),
  ADD KEY `books_deleted_at_index` (`deleted_at`),
  ADD KEY `books_kategori_index` (`kategori`),
  ADD KEY `books_judul_index` (`judul`),
  ADD KEY `books_pengarang_index` (`pengarang`),
  ADD KEY `books_kode_buku_index` (`kode_buku`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `members_nisn_unique` (`nisn`),
  ADD UNIQUE KEY `members_username_unique` (`username`),
  ADD UNIQUE KEY `members_email_unique` (`email`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_kode_pembayaran_unique` (`kode_pembayaran`),
  ADD KEY `payments_transaction_id_foreign` (`transaction_id`),
  ADD KEY `payments_member_id_foreign` (`member_id`),
  ADD KEY `payments_approved_by_foreign` (`approved_by`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transactions_kode_transaksi_unique` (`kode_transaksi`),
  ADD KEY `transactions_member_id_foreign` (`member_id`),
  ADD KEY `transactions_book_id_foreign` (`book_id`),
  ADD KEY `transactions_approved_by_foreign` (`approved_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_logs`
--
ALTER TABLE `user_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_logs_user_type_user_id_index` (`user_type`,`user_id`),
  ADD KEY `user_logs_action_index` (`action`),
  ADD KEY `user_logs_created_at_index` (`created_at`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=303;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=215;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_logs`
--
ALTER TABLE `user_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `payments_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `transactions_book_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transactions_member_id_foreign` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
