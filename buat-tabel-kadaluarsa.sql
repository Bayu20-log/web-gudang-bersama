-- Jalankan sekali di phpMyAdmin (database RAKSAKTI di InfinityFree), tab SQL.
CREATE TABLE IF NOT EXISTS `expiry_notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `item_id` bigint unsigned NOT NULL,
  `barang_masuk_id` bigint unsigned NOT NULL,
  `status` enum('segera','kadaluarsa') NOT NULL,
  `tanggal_kadaluarsa` datetime NOT NULL,
  `lokasi` varchar(255) DEFAULT NULL,
  `jumlah_sisa` int NOT NULL DEFAULT 0,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `is_resolved` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `expiry_notifications_barang_masuk_id_status_unique` (`barang_masuk_id`,`status`),
  KEY `expiry_notifications_item_id_foreign` (`item_id`),
  CONSTRAINT `expiry_notifications_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items` (`kode_barang`) ON DELETE CASCADE,
  CONSTRAINT `expiry_notifications_barang_masuk_id_foreign` FOREIGN KEY (`barang_masuk_id`) REFERENCES `barang_masuks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Catat di tabel migrations supaya Laravel tahu tabel ini sudah dibuat.
INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_11_19_090000_create_expiry_notifications_table', COALESCE(MAX(`batch`), 0) + 1 FROM `migrations`
WHERE NOT EXISTS (SELECT 1 FROM `migrations` WHERE `migration` = '2026_11_19_090000_create_expiry_notifications_table');
