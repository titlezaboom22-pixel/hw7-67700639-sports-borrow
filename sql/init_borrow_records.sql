-- รันใน phpMyAdmin: เลือกฐานข้อมูล sports_borrow_db แล้วไปแท็บ SQL แล้ววางแล้วกด Go
-- ใช้สำหรับสร้างตาราง borrow_records และใส่ข้อมูลตัวอย่าง (รายการยืม)

-- 1) สร้างตาราง borrow_records (ถ้ายังไม่มี)
CREATE TABLE IF NOT EXISTS `borrow_records` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2) ใส่ข้อมูลตัวอย่าง (รายการที่กำลังยืมอยู่)
-- ต้องมีข้อมูลในตาราง equipments ก่อน (เพิ่มจากหน้า "จัดการคลังอุปกรณ์" หรือใส่ใน phpMyAdmin)
-- แก้ 1 ใน equipment_id ให้เป็น id จริงของอุปกรณ์ในตาราง equipments (เช่น 1, 2, 3)

INSERT INTO `borrow_records` (`equipment_id`, `borrower_name`, `quantity`, `status`) VALUES
(1, 'สมชาย ใจดี', 2, 'borrowed'),
(1, 'สมหญิง รักเรียน', 1, 'borrowed');

-- อัปเดต available_qty ให้ตรงกับจำนวนที่ถูกยืม (พร้อมใช้งาน = ทั้งหมด - ที่ยืมอยู่)
UPDATE equipments e
INNER JOIN (
    SELECT equipment_id, SUM(quantity) AS borrowed
    FROM borrow_records
    WHERE status = 'borrowed'
    GROUP BY equipment_id
) b ON e.id = b.equipment_id
SET e.available_qty = e.total_qty - b.borrowed;
