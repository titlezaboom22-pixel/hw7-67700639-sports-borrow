<?php
/**
 * รันครั้งเดียวเพื่อสร้างตาราง borrow_records (ถ้ายังไม่มี)
 * เข้าได้ผ่านเบราว์เซอร์: http://localhost:8080/init_borrow_table.php
 */
require 'config/db.php';

$sql = "CREATE TABLE IF NOT EXISTS `borrow_records` (
    `id` int unsigned NOT NULL AUTO_INCREMENT,
    `equipment_id` int unsigned NOT NULL,
    `borrower_name` varchar(255) NOT NULL,
    `quantity` int unsigned NOT NULL DEFAULT 1,
    `borrowed_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `returned_at` datetime DEFAULT NULL,
    `status` enum('borrowed','returned') NOT NULL DEFAULT 'borrowed',
    PRIMARY KEY (`id`),
    KEY `equipment_id` (`equipment_id`),
    KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

try {
    $conn->exec($sql);
    echo "✅ ตาราง borrow_records พร้อมใช้งานแล้ว (หรือมีอยู่แล้ว)";
} catch (PDOException $e) {
    echo "❌ เกิดข้อผิดพลาด: " . $e->getMessage();
}
