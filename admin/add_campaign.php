<?php
require_once '../db/connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $license = trim($_POST['license_number']);
    $location = trim($_POST['location']);
    $phone = trim($_POST['contact_phone']);
    $services = trim($_POST['services']);
    $price = $_POST['price'];

    if (empty($name) || empty($license) || empty($location) || empty($phone) || empty($services) || empty($price)) {
        $message = "الرجاء تعبئة جميع الحقول.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO campaigns (name, license_number, location, contact_phone, services, price) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $license, $location, $phone, $services, $price]);
        $_SESSION['success'] = "تمت إضافة الحملة بنجاح!";
        header("Location: ../campaigns.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة حملة - الأدمن</title>
    <style>
        body { font-family: Tahoma; background: #f8f9fa; padding: 20px; }
        .container { max-width: 700px; margin: auto; background: white; padding: 20px; border-radius: 10px; }
        h2 { text-align: center; color: #1a5e8a; }
        .form-group { margin: 15px 0; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        textarea { height: 100px; }
        button { background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; width: 100%; }
        .back { text-align: center; margin-top: 20px; }
        .back a { color: #1a5e8a; text-decoration: none; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin: 15px 0; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h2>إضافة حملة جديدة</h2>
        <?php if ($message): ?>
            <div class="error"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>اسم الحملة</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>رقم الترخيص</label>
                <input type="text" name="license_number" required>
            </div>
            <div class="form-group">
                <label>الموقع</label>
                <input type="text" name="location" required>
            </div>
            <div class="form-group">
                <label>رقم الاتصال</label>
                <input type="text" name="contact_phone" required>
            </div>
            <div class="form-group">
                <label>الخدمات (اكتب كل خدمة في سطر)</label>
                <textarea name="services" required></textarea>
            </div>
            <div class="form-group">
                <label>السعر (ريال)</label>
                <input type="number" step="0.01" name="price" min="0" required>
            </div>
            <button type="submit">إضافة الحملة</button>
        </form>
        <div class="back">
            <a href="../campaigns.php">← العودة إلى قائمة الحملات</a>
        </div>
    </div>
</body>
</html>