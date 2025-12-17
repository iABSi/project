<?php
require_once 'db/connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['campaign_id']) || !is_numeric($_GET['campaign_id'])) {
    $_SESSION['error'] = "حملة غير صالحة.";
    header("Location: campaigns.php");
    exit;
}

$campaign_id = (int)$_GET['campaign_id'];
$user_id = $_SESSION['user_id'];

// تحقق من أن الحملة موجودة
$stmt = $pdo->prepare("SELECT name FROM campaigns WHERE id = ?");
$stmt->execute([$campaign_id]);
$campaign = $stmt->fetch();

if (!$campaign) {
    $_SESSION['error'] = "الحملة غير موجودة.";
    header("Location: campaigns.php");
    exit;
}

// تحقق من أن المستخدم لم يحجز مسبقًا (باستثناء الملغاة)
$stmt = $pdo->prepare("SELECT id FROM bookings WHERE user_id = ? AND campaign_id = ? AND status != 'cancelled'");
$stmt->execute([$user_id, $campaign_id]);
if ($stmt->fetch()) {
    $_SESSION['error'] = "لقد سجلت في هذه الحملة مسبقًا.";
    header("Location: campaigns.php");
    exit;
}

// ✅ إذا كان هناك حجز ملغى، نعيد تفعيله
$stmt = $pdo->prepare("SELECT id FROM bookings WHERE user_id = ? AND campaign_id = ? AND status = 'cancelled'");
$stmt->execute([$user_id, $campaign_id]);
$cancelled_booking = $stmt->fetch();

if ($cancelled_booking) {
    // تحديث الحجز الملغى ليصبح "قيد الانتظار"
    $stmt = $pdo->prepare("UPDATE bookings SET status = 'pending', permit_number = NULL, created_at = NOW() WHERE id = ?");
    $stmt->execute([$cancelled_booking['id']]);
} else {
    // إنشاء حجز جديد
    $stmt = $pdo->prepare("INSERT INTO bookings (user_id, campaign_id) VALUES (?, ?)");
    $stmt->execute([$user_id, $campaign_id]);
}

$_SESSION['success'] = "تم التسجيل في الحملة بنجاح!";
header("Location: campaigns.php");
exit;
?>