<?php
require_once '../db/connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// عدد الحملات
$stmt = $pdo->query("SELECT COUNT(*) as total FROM campaigns");
$campaigns_count = $stmt->fetch()['total'];

// عدد البلاغات
$stmt = $pdo->query("SELECT COUNT(*) as total FROM reports");
$reports_count = $stmt->fetch()['total'];

// عدد المستخدمين
$stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
$users_count = $stmt->fetch()['total'];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>لوحة تحكم الأدمن - الميسرون</title>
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

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--white);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            text-align: center;
        }

        .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: var(--primary);
        }

        .stat-label {
            font-size: 16px;
            color: var(--gray);
        }

        .admin-actions {
            display: grid;
            grid-template-columns: 1fr;
            gap: 15px;
            margin-bottom: 30px;
        }

        .admin-btn {
            background: var(--primary);
            color: white;
            padding: 15px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: bold;
            text-align: center;
            transition: background 0.3s;
        }

        .admin-btn:hover {
            background: #154a6d;
        }

        .logout-section {
            text-align: center;
            margin-top: 30px;
        }

        .logout-btn-full {
            background: var(--danger);
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s;
            display: inline-block;
        }

        .logout-btn-full:hover {
            background: #c9302c;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 10px 15px;
            }
            .stats {
                grid-template-columns: 1fr;
            }
            .admin-actions {
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- الشريط العلوي الثابت -->
    <div class="navbar">
        <a href="../logout.php" class="logout-btn">تسجيل الخروج</a>
        <div class="nav-links">
            <a href="../dashboard.php" class="nav-link">لوحة التحكم</a>
            <a href="../campaigns.php" class="nav-link">الحملات</a>
            <a href="../track_reports.php" class="nav-link">بلاغاتي</a>
        </div>
        <a href="#" class="logo">الميسِّرون</a>
    </div>

    <div class="container">
        <div class="header">
            <h1>لوحة تحكم الأدمن</h1>
            <p>مرحبًا، <?= htmlspecialchars($_SESSION['full_name']) ?> 👋</p>
        </div>

        <!-- الإحصائيات -->
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?= $users_count ?></div>
                <div class="stat-label">عدد المستخدمين</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $reports_count ?></div>
                <div class="stat-label">عدد البلاغات</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $campaigns_count ?></div>
                <div class="stat-label">عدد الحملات</div>
            </div>
        </div>

        <!-- أزرار الإدارة -->
        <div class="admin-actions">
            <a href="manage_reports.php" class="admin-btn">إدارة البلاغات</a>
            <a href="manage_campaigns.php" class="admin-btn">إدارة الحملات</a>
            <a href="manage_users.php" class="admin-btn">إدارة المستخدمين</a>
        </div>

        <!-- زر تسجيل الخروج -->
        <div class="logout-section">
            <a href="../logout.php" class="logout-btn-full">🔐 تسجيل الخروج</a>
        </div>
    </div>
</body>
</html>