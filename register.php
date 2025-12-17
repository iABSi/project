<?php
require_once 'db/connect.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $national_id = trim($_POST['national_id']);
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];

    if (empty($national_id) || empty($full_name) || empty($phone) || empty($password)) {
        $message = "الرجاء تعبئة جميع الحقول.";
    } else {
        try {
            // تحقق من عدم وجود الهوية مسبقًا
            $stmt = $pdo->prepare("SELECT id FROM users WHERE national_id = ?");
            $stmt->execute([$national_id]);
            if ($stmt->fetch()) {
                $message = "رقم الهوية مستخدم مسبقًا.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (national_id, full_name, phone, password) VALUES (?, ?, ?, ?)");
                $stmt->execute([$national_id, $full_name, $phone, $hashed_password]);
                header("Location: login.php?registered=1");
                exit;
            }
        } catch (Exception $e) {
            $message = "حدث خطأ، حاول لاحقًا.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>التسجيل - الميسرون</title>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { background: #f8f9fa; margin: 0; padding: 20px; }
        .container { max-width: 500px; margin: 40px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #1a5e8a; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #333; }
        input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; }
        button { width: 100%; padding: 12px; background: #1a5e8a; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; }
        button:hover { background: #154a6d; }
        .message { padding: 10px; margin: 15px 0; border-radius: 5px; background: #f8d7da; color: #721c24; text-align: center; }
        .login-link { text-align: center; margin-top: 20px; }
        .login-link a { color: #1a5e8a; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h1>إنشاء حساب جديد</h1>
        <?php if ($message): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label for="national_id">رقم الهوية أو جواز السفر</label>
                <input type="text" id="national_id" name="national_id" required>
            </div>
            <div class="form-group">
                <label for="full_name">الاسم الكامل</label>
                <input type="text" id="full_name" name="full_name" required>
            </div>
            <div class="form-group">
                <label for="phone">رقم الجوال</label>
                <input type="tel" id="phone" name="phone" required>
            </div>
            <div class="form-group">
                <label for="password">كلمة المرور</label>
                <input type="password" id="password" name="password" required minlength="6">
            </div>
            <button type="submit">إنشاء الحساب</button>
        </form>
        <div class="login-link">
            هل لديك حساب؟ <a href="login.php">سجّل الدخول</a>
        </div>
    </div>
</body>
</html>