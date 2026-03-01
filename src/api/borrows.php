<?php
session_start();
header('Content-Type: application/json');
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized: กรุณาเข้าสู่ระบบ']);
    exit;
}

$action = $_REQUEST['action'] ?? '';

try {
    switch ($action) {
        case 'list_borrowed':
            // #region agent log
            $logPath = '/workspace/debug-7a54f2.log';
            $writeLog = function($msg, $data = []) use ($logPath) {
                $line = json_encode(['sessionId'=>'7a54f2','hypothesisId'=>'A,B,C','location'=>'api/borrows.php:list_borrowed','message'=>$msg,'data'=>$data,'timestamp'=>round(microtime(true)*1000)]) . "\n";
                @file_put_contents($logPath, $line, FILE_APPEND | LOCK_EX);
            };
            $writeLog('list_borrowed started', ['action'=>'list_borrowed']);
            // #endregion
            // ดึงรายการที่กำลังยืมอยู่ (status = borrowed) พร้อมชื่ออุปกรณ์
            $sql = "SELECT b.id, b.equipment_id, b.borrower_name, b.quantity, b.borrowed_at, e.name AS equipment_name
                    FROM borrow_records b
                    JOIN equipments e ON e.id = b.equipment_id
                    WHERE b.status = 'borrowed'
                    ORDER BY b.borrowed_at DESC";
            $stmt = $conn->query($sql);
            $data = $stmt->fetchAll();
            // #region agent log
            $writeLog('list_borrowed result', ['row_count'=>count($data)]);
            // #endregion
            echo json_encode(['status' => 'success', 'data' => $data]);
            break;

        case 'create_borrow':
            $equipmentId = (int)($_POST['equipment_id'] ?? 0);
            $borrowerName = trim($_POST['borrower_name'] ?? '');
            $quantity = (int)($_POST['quantity'] ?? 1);
            if ($equipmentId <= 0 || $borrowerName === '' || $quantity <= 0) {
                echo json_encode(['status' => 'error', 'message' => 'กรุณากรอกข้อมูลให้ครบ']);
                exit;
            }
            $stmt = $conn->prepare("SELECT available_qty FROM equipments WHERE id = :id");
            $stmt->execute([':id' => $equipmentId]);
            $eq = $stmt->fetch();
            if (!$eq || (int)$eq['available_qty'] < $quantity) {
                echo json_encode(['status' => 'error', 'message' => 'อุปกรณ์ไม่เพียงพอหรือไม่พบรายการ']);
                exit;
            }
            $conn->beginTransaction();
            $conn->prepare("INSERT INTO borrow_records (equipment_id, borrower_name, quantity, status) VALUES (:eid, :name, :qty, 'borrowed')")->execute([':eid' => $equipmentId, ':name' => $borrowerName, ':qty' => $quantity]);
            $conn->prepare("UPDATE equipments SET available_qty = available_qty - :qty WHERE id = :id")->execute([':qty' => $quantity, ':id' => $equipmentId]);
            $conn->commit();
            echo json_encode(['status' => 'success', 'message' => 'บันทึกรายการยืมเรียบร้อย']);
            break;

        case 'confirm_return':
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) {
                echo json_encode(['status' => 'error', 'message' => 'ไม่พบรหัสรายการ']);
                exit;
            }

            $conn->beginTransaction();
            $stmt = $conn->prepare("SELECT equipment_id, quantity FROM borrow_records WHERE id = :id AND status = 'borrowed'");
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch();
            if (!$row) {
                $conn->rollBack();
                echo json_encode(['status' => 'error', 'message' => 'ไม่พบรายการหรือคืนแล้ว']);
                exit;
            }

            $equipmentId = (int)$row['equipment_id'];
            $qty = (int)$row['quantity'];

            $conn->prepare("UPDATE borrow_records SET status = 'returned', returned_at = NOW() WHERE id = :id")->execute([':id' => $id]);
            $conn->prepare("UPDATE equipments SET available_qty = available_qty + :qty WHERE id = :id")->execute([':qty' => $qty, ':id' => $equipmentId]);
            $conn->commit();

            echo json_encode(['status' => 'success', 'message' => 'ยืนยันการคืนอุปกรณ์เรียบร้อยแล้ว']);
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
            break;
    }
} catch (PDOException $e) {
    if (isset($conn) && $conn->inTransaction()) {
        $conn->rollBack();
    }
    // #region agent log
    $logPath = '/workspace/debug-7a54f2.log';
    $line = json_encode(['sessionId'=>'7a54f2','hypothesisId'=>'A','location'=>'api/borrows.php:catch','message'=>'PDOException','data'=>['error'=>$e->getMessage()],'timestamp'=>round(microtime(true)*1000)]) . "\n";
    @file_put_contents($logPath, $line, FILE_APPEND | LOCK_EX);
    // #endregion
    echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);
}
