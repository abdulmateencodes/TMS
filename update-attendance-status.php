<?php
require 'authentication.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user_id   = $_SESSION['admin_id'] ?? null;
$user_role = $_SESSION['user_role'] ?? null;

if (!$user_id || $user_role != 4) { // Only Team Leader
    header('Location: index.php');
    exit;
}

if (!isset($_POST['emp_id'], $_POST['status'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$emp_id = intval($_POST['emp_id']);
$status = $_POST['status']; // 'present', 'absent', 'leave'

try {
    $db = $obj_admin->db;

    if ($status === 'present') {
        // Create or update today's attendance
        $stmt = $db->prepare("SELECT * FROM attendance_info WHERE atn_user_id=:uid AND DATE(in_time) = CURDATE()");
        $stmt->execute([':uid'=>$emp_id]);
        $att = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$att) {
            $insert = $db->prepare("INSERT INTO attendance_info (atn_user_id, in_time) VALUES (:uid, NOW())");
            $insert->execute([':uid'=>$emp_id]);
        }
    } elseif ($status === 'absent') {
        // Mark absent (insert if not exists)
        $stmt = $db->prepare("SELECT * FROM attendance_info WHERE atn_user_id=:uid AND DATE(in_time) = CURDATE()");
        $stmt->execute([':uid'=>$emp_id]);
        $att = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$att) {
            $insert = $db->prepare("INSERT INTO attendance_info (atn_user_id, in_time, out_time, total_duration) VALUES (:uid, NULL, NULL, 'Absent')");
            $insert->execute([':uid'=>$emp_id]);
        }
    } elseif ($status === 'leave') {
        // Mark leave
        $stmt = $db->prepare("SELECT * FROM attendance_info WHERE atn_user_id=:uid AND DATE(in_time) = CURDATE()");
        $stmt->execute([':uid'=>$emp_id]);
        $att = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$att) {
            $insert = $db->prepare("INSERT INTO attendance_info (atn_user_id, in_time, out_time, total_duration) VALUES (:uid, NULL, NULL, 'Leave')");
            $insert->execute([':uid'=>$emp_id]);
        } else {
            // Update existing record
            $update = $db->prepare("UPDATE attendance_info SET total_duration='Leave' WHERE aten_id=:id");
            $update->execute([':id'=>$att['aten_id']]);
        }
    }

    echo json_encode(['success'=>true]);
} catch (Exception $e) {
    echo json_encode(['success'=>false, 'message'=>$e->getMessage()]);
}
