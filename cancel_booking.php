<?php
require_once 'db/connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = "حجز غير صالح.";
    header("Location: dashboard.php");
    exit;
}

$booking_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// تحقق أن الحجز يخص المستخدم
$stmt = $pdo->prepare("SELECT id, status FROM bookings WHERE id = ? AND user_id = ?");
$stmt->execute([$booking_id, $user_id]);
$booking = $stmt->fetch();

if (!$booking) {
    $_SESSION['error'] = "لا يمكنك إلغاء هذا الحجز.";
    header("Location: dashboard.php");
    exit;
}

if ($booking['status'] === 'cancelled') {
    $_SESSION['error'] = "هذا الحجز ملغى بالفعل.";
    header("Location: dashboard.php");
    exit;
}

// تحديث الحالة إلى "ملغاة"
$stmt = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ?");
$stmt->execute([$booking_id]);

$_SESSION['success'] = "تم إلغاء الحجز بنجاح.";
header("Location: dashboard.php");
exit;
?>