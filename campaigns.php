<?php
require_once 'db/connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// إذا كان مسؤولًا، وجهه إلى لوحة التحكم الإدارية
if ($_SESSION['user_type'] === 'admin') {
    header("Location: admin/dashboard.php");
    exit;
}

$message = '';
if (isset($_SESSION['success'])) {
    $message = '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success']) . '</div>';
    unset($_SESSION['success']);
} elseif (isset($_SESSION['error'])) {
    $message = '<div class="alert alert-error">' . htmlspecialchars($_SESSION['error']) . '</div>';
    unset($_SESSION['error']);
}

$stmt = $pdo->query("SELECT * FROM campaigns ORDER BY price ASC");
$campaigns = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>الحملات المرخصة - الميسرون</title>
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
            padding: 70px 20px 20px; /* مساحة للشريط العلوي */
            min-height: 100vh;
        }

        /* الشريط العلوي */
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
            max-width: 900px;
            margin: 0 auto;
        }

        .header {
            background: var(--white);
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 25px;
        }

        .header h1 {
            color: var(--primary);
            font-size: 1.8rem;
            margin: 0;
        }

        .header p {
            color: var(--gray);
            font-size: 1.1rem;
            margin-top: 5px;
        }

        .alert {
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 25px;
            text-align: center;
            font-weight: bold;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .campaign-card {
            background: var(--white);
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            position: relative;
            border: 1px solid rgba(26, 94, 138, 0.1);
        }

        .campaign-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .campaign-title {
            font-size: 1.4rem;
            color: var(--primary);
            margin: 0;
        }

        .campaign-price {
            font-size: 1.3rem;
            font-weight: bold;
            color: var(--secondary);
        }

        .campaign-details {
            margin: 15px 0;
            font-size: 0.95rem;
        }

        .campaign-details p {
            margin: 8px 0;
            color: #555;
        }

        .campaign-services {
            background: #f1f8ff;
            padding: 12px;
            border-radius: 8px;
            margin: 15px 0;
        }

        .btn-book {
            display: inline-block;
            padding: 10px 25px;
            background: var(--primary);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: background 0.3s;
        }

        .btn-book:hover {
            background: #154a6d;
        }

        .no-campaigns {
            text-align: center;
            padding: 40px;
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            color: var(--gray);
        }

        @media (max-width: 600px) {
            .campaign-header {
                flex-direction: column;
                gap: 10px;
            }
            .campaign-price {
                font-size: 1.1rem;
            }
            .nav-links {
                gap: 8px;
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
    <!-- الشريط العلوي الثابت -->
    <div class="navbar">
        <a href="logout.php" class="logout-btn">تسجيل الخروج</a>
        <div class="nav-links">
            <a href="dashboard.php" class="nav-link">لوحة التحكم</a>
            <a href="report.php" class="nav-link">إرسل بلاغ</a>
            <a href="track_reports.php" class="nav-link">بلاغاتي</a>
        </div>
        <a href="#" class="logo">الميسِّرون</a>
    </div>

    <div class="container">
        <div class="header">
            <h1>الحملات المرخصة</h1>
            <p>تصفح الحملات المعتمدة من وزارة الحج، وسجّل بأمان وثقة.</p>
        </div>

        <?= $message ?>

        <?php if ($campaigns): ?>
            <?php foreach ($campaigns as $camp): ?>
                <div class="campaign-card">
                    <div class="campaign-header">
                        <h2 class="campaign-title"><?= htmlspecialchars($camp['name']) ?></h2>
                        <div class="campaign-price"><?= number_format($camp['price'], 2) ?> ريال</div>
                    </div>
                    <div class="campaign-details">
                        <p><strong>رقم الترخيص:</strong> <?= htmlspecialchars($camp['license_number']) ?></p>
                        <p><strong>الموقع:</strong> <?= htmlspecialchars($camp['location']) ?></p>
                        <p><strong>الاتصال:</strong> <?= htmlspecialchars($camp['contact_phone']) ?></p>
                    </div>
                    <div class="campaign-services">
                        <strong>الخدمات:</strong><br>
                        <?= nl2br(htmlspecialchars($camp['services'])) ?>
                    </div>
                    <a href="book.php?campaign_id=<?= $camp['id'] ?>" class="btn-book">التسجيل في الحملة</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-campaigns">
                <h3>لا توجد حملات متاحة حالياً</h3>
                <p>سيتم إضافة الحملات قريبًا بإذن الله.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>