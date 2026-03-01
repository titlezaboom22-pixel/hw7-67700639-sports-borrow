<?php
session_start();
header('Content-Type: application/json');
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'กรุณาเข้าสู่ระบบ']);
    exit;
}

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
    echo json_encode(['status' => 'success', 'message' => 'เพิ่มอุปกรณ์ตัวอย่าง ' . $count . ' รายการเรียบร้อยแล้ว', 'count' => $count]);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'ฐานข้อมูล: ' . $e->getMessage()]);
}
