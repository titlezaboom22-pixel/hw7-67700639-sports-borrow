<?php
/**
 * รันครั้งเดียวเพื่อเพิ่มอุปกรณ์ตัวอย่างลงตาราง equipments
 * เปิดในเบราว์เซอร์: http://localhost:8080/init_equipments_sample.php
 */
require 'config/db.php';

$samples = [
    ['ลูกฟุตบอล (Molten)', 50],
    ['ไม้แบดมินตัน (Yonex)', 30],
    ['ลูกบาสเกตบอล (Spalding)', 30],
    ['ไม้ปิงปอง (Butterfly)', 20],
    ['เชือกกระโดด', 25],
];

try {
    $stmt = $conn->prepare("INSERT INTO `equipments` (`name`, `total_qty`, `available_qty`, `status`) VALUES (:name, :total_qty, :available_qty, 'active')");
    $count = 0;
    foreach ($samples as $row) {
        $stmt->execute([':name' => $row[0], ':total_qty' => $row[1], ':available_qty' => $row[1]]);
        $count++;
    }
    echo "✅ เพิ่มอุปกรณ์ตัวอย่าง " . $count . " รายการเรียบร้อยแล้ว<br><br>";
    echo "<a href=\"equipments.php\">ไปที่หน้าจัดการคลังอุปกรณ์</a> | <a href=\"borrow_return.php\">ไปที่ทำรายการยืม-คืน</a>";
} catch (PDOException $e) {
    echo "❌ เกิดข้อผิดพลาด: " . htmlspecialchars($e->getMessage());
}
