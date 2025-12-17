<?php
require_once 'db/connect.php';

$message = '';
$show_register = isset($_GET['register']);

// معالجة تسجيل الدخول
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $national_id = trim($_POST['national_id']);
    $password = $_POST['password'];

    if (empty($national_id) || empty($password)) {
        $message = "الرجاء إدخال الهوية وكلمة المرور.";
    } else {
        $stmt = $pdo->prepare("SELECT id, national_id, full_name, password, user_type FROM users WHERE national_id = ?");
        $stmt->execute([$national_id]);
        $user = $stmt->fetch();

        if ($user && $password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['national_id'] = $user['national_id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['user_type'] = $user['user_type'];
            header("Location: dashboard.php");
            exit;
        } else {
            $message = "بيانات الدخول غير صحيحة.";
        }
    }
}

// معالجة التسجيل
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $national_id = trim($_POST['national_id']);
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];

    if (empty($national_id) || empty($full_name) || empty($phone) || empty($password)) {
        $message = "الرجاء تعبئة جميع الحقول.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE national_id = ?");
        $stmt->execute([$national_id]);
        if ($stmt->fetch()) {
            $message = "رقم الهوية مستخدم مسبقًا.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (national_id, full_name, phone, password) VALUES (?, ?, ?, ?)");
            $stmt->execute([$national_id, $full_name, $phone, $password]);
            $message = "تم إنشاء حسابك بنجاح! يمكنك تسجيل الدخول الآن.";
            $show_register = false;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="webtoken" content="...">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تسجيل الدخول - الميسرون</title>
    <style>
        :root {
            --primary: #1a5e8a;
            --secondary: #28a745;
            --white: #ffffff;
            --gray: #6c757d;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #1a5e8a 0%, #2c7bb6 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .auth-container {
            background: white;
            width: 100%;
            max-width: 450px;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 50px rgba(0,0,0,0.3);
        }

        .auth-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .auth-header h1 {
            color: var(--primary);
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .auth-header p {
            color: var(--gray);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(26, 94, 138, 0.2);
        }

        button {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #154a6d;
        }

        .toggle-form {
            text-align: center;
            margin-top: 20px;
            color: var(--gray);
        }

        .toggle-form a {
            color: var(--primary);
            text-decoration: none;
            font-weight: bold;
            margin: 0 5px;
        }

        .toggle-form a:hover {
            text-decoration: underline;
        }

        .message {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 8px;
            text-align: center;
            font-weight: bold;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .back-home {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: var(--primary);
            text-decoration: none;
            font-weight: bold;
        }

        .back-home:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-header">
            <h1><?= $show_register ? 'إنشاء حساب جديد' : 'تسجيل الدخول' ?></h1>
            <p>للوصول إلى خدمات منصة الميسّرون</p>
        </div>

        <?php if ($message): ?>
            <div class="message <?= strpos($message, 'بنجاح') !== false ? 'success' : 'error' ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <?php if ($show_register): ?>
            <form method="POST">
                <input type="hidden" name="register" value="1">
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
        <?php else: ?>
            <form method="POST">
                <input type="hidden" name="login" value="1">
                <div class="form-group">
                    <label for="national_id">رقم الهوية أو جواز السفر</label>
                    <input type="text" id="national_id" name="national_id" required>
                </div>
                <div class="form-group">
                    <label for="password">كلمة المرور</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit">تسجيل الدخول</button>
            </form>
        <?php endif; ?>

        <div class="toggle-form">
            <?php if ($show_register): ?>
                هل لديك حساب؟ <a href="login.php">سجّل الدخول</a>
            <?php else: ?>
                ليس لديك حساب؟ <a href="login.php?register=1">أنشئ حسابًا</a>
            <?php endif; ?>
        </div>

        <a href="index.php" class="back-home">← العودة إلى الصفحة الرئيسية</a>
    </div>
</body>
</html>