<?php
require_once 'db/connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['user_type'] === 'admin') {
    header("Location: admin/dashboard.php");
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? '';
    $desc = trim($_POST['description'] ?? '');

    $valid_types = ['health', 'security', 'logistics', 'other'];
    if (!in_array($type, $valid_types) || strlen($desc) < 10) {
        $message = "الرجاء اختيار نوع البلاغ وإدخال وصف كافٍ.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO reports (user_id, report_type, description) VALUES (?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $type, $desc]);
            $_SESSION['success'] = "تم إرسال البلاغ بنجاح. سيتم متابعته من قبل الجهة المختصة.";
            header("Location: track_reports.php");
            exit;
        } catch (Exception $e) {
            $message = "فشل إرسال البلاغ. حاول لاحقًا.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>إرسال بلاغ - الميسرون</title>
    <style>
        :root {
            --primary: #1a5e8a;
            --secondary: #28a745;
            --danger: #d9534f;
            --light: #f8f9fa;
            --white: #ffffff;
            --gray: #6c757d;
            --orange: #ffc107;
            --dark-bg: #1b74cdff;
        }

        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            margin: 0;
            padding: 0;
        }

        body {
            background: linear-gradient(135deg, #1a5e8a 0%, #2c7bb6 100%);
            color: #333;
            padding: 70px 20px 20px;
            min-height: 100vh;
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: var(--white);
            padding: 12px 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
        }

        .logo {
            font-size: 1.3rem;
            font-weight: bold;
            color: var(--primary);
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 12px;
        }

        .nav-link {
            background: var(--primary);
            color: white;
            padding: 6px 15px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: background 0.3s;
        }

        .nav-link:hover {
            background: #154a6d;
        }

        .logout-btn {
            background: var(--danger);
            color: white;
            padding: 6px 15px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s;
        }

        .logout-btn:hover {
            background: #c9302c;
        }

        .container {
            max-width: 700px;
            margin: 0 auto;
        }

        .report-form {
            background: var(--white);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        .form-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .form-header h1 {
            color: var(--danger);
            font-size: 1.8rem;
            margin: 0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #444;
        }

        select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(26, 94, 138, 0.2);
        }

        textarea {
            height: 150px;
            resize: vertical;
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background: var(--danger);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-submit:hover {
            background: #c9302c;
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

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: bold;
        }

        .back-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 10px 15px;
            }
            .report-form {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="logout.php" class="logout-btn">تسجيل الخروج</a>
        <div class="nav-links">
            <a href="dashboard.php" class="nav-link">لوحة التحكم</a>
            <a href="track_reports.php" class="nav-link">بلاغاتي</a>
            <a href="campaigns.php" class="nav-link">الحملات</a>
        </div>
        <a href="#" class="logo">الميسِّرون</a>
    </div>

    <div class="container">
        <div class="report-form">
            <div class="form-header">
                <h1>إرسال بلاغ جديد</h1>
                <p style="color: var(--gray); margin-top: 8px; font-size: 1rem;">سيتم متابعة بلاغك من قبل الجهة المختصة</p>
            </div>

            <?php if ($message): ?>
                <div class="message error"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="type">نوع البلاغ</label>
                    <select id="type" name="type" required>
                        <option value="">اختر النوع</option>
                        <option value="health">بلاغ طبي</option>
                        <option value="security">بلاغ أمني</option>
                        <option value="logistics">بلاغ لوجستي (سكن، نقل، إعاشة)</option>
                        <option value="other">أخرى</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="description">وصف البلاغ (رجاءً كن دقيقًا)</label>
                    <textarea id="description" name="description" placeholder="اكتب تفاصيل البلاغ هنا..." required></textarea>
                </div>
                <button type="submit" class="btn-submit">إرسال البلاغ</button>
            </form>

            <div class="back-link">
                <a href="dashboard.php">← العودة إلى لوحة التحكم</a>
            </div>
        </div>
    </div>
</body>
</html>