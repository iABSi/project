<?php
require_once 'db/connect.php';

$is_logged_in = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>الميسرون - منصة خدمة الحجاج</title>
    <style>
        :root {
            --primary: #1a5e8a;
            --secondary: #28a745;
            --light: #f8f9fa;
            --white: #ffffff;
            --gray: #6c757d;
            --dark-bg: #1b74cdff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f0f8ff 0%, #e6f2ff 50%, #d0e6ff 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--primary);
            font-size: 1.2rem;
            text-decoration: none;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            gap: 15px;
        }

        .nav-link {
            color: var(--dark);
            text-decoration: none;
            font-weight: 500;
            padding: 8px 15px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: var(--primary);
            background: rgba(26, 94, 138, 0.1);
        }

        .auth-btn {
            background: var(--primary);
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .auth-btn:hover {
            background: #154a6d;
        }

        .hero {
            max-width: 1200px;
            margin: 50px auto;
            padding: 30px;
            text-align: center;
        }

        .hero-title {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.1rem;
            color: var(--gray);
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .btn-enter {
            background: var(--primary);
            color: white;
            padding: 14px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 1.2rem;
            font-weight: bold;
            transition: all 0.3s ease;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(26, 94, 138, 0.3);
        }

        .btn-enter:hover {
            background: #154a6d;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(26, 94, 138, 0.4);
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 50px;
            padding: 0 20px;
        }

        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
            border: 1px solid rgba(26, 94, 138, 0.1);
            cursor: pointer;
        }

        .feature-card:hover {
            transform: translateY(-8px);
        }

        .feature-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 20px;
        }

        .feature-title {
            font-size: 1.3rem;
            color: var(--primary);
            margin-bottom: 12px;
        }

        .feature-desc {
            color: var(--gray);
            line-height: 1.6;
        }

        .footer {
            text-align: center;
            padding: 30px;
            color: var(--gray);
            background: rgba(255, 255, 255, 0.95);
            margin-top: 60px;
            border-top: 1px solid rgba(0,0,0,0.1);
            font-size: 0.95rem;
        }

        @media (max-width: 600px) {
            .hero-title { font-size: 2.2rem; }
            .btn-enter { padding: 12px 30px; font-size: 1.1rem; }
            .navbar {
                flex-direction: column;
                gap: 15px;
            }
            .nav-links {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- الشريط العلوي -->
    <div class="navbar">
        <a href="#" class="logo">الميسِّرون</a>
        <?php if ($is_logged_in): ?>
            <div class="nav-links">
                <a href="dashboard.php" class="nav-link">لوحة التحكم</a>
                <a href="logout.php" class="auth-btn">تسجيل الخروج</a>
            </div>
        <?php else: ?>
            <div class="nav-links">
                <a href="login.php" class="auth-btn">الدخول إلى المنصة</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- المحتوى الرئيسي -->
    <div class="hero">
        <h1 class="hero-title">منصتك الرقمية لتيسير رحلة الحج</h1>
        <p class="hero-subtitle">تواصل مع الحملات المعتمدة والجهات الحكومية بسهولة وأمان.</p>
        <?php if (!$is_logged_in): ?>
            <a href="login.php" class="btn-enter">الدخول إلى المنصة</a>
        <?php endif; ?>
    </div>

    <!-- المربعات الثلاثة -->
    <div class="features">
        <!-- لوحة تحكم موحدة -->
        <div class="feature-card" onclick="window.location='<?= $is_logged_in ? 'dashboard.php' : 'login.php' ?>'">
            <div class="feature-icon">📊</div>
            <h3 class="feature-title">لوحة تحكم موحدة</h3>
            <p class="feature-desc">كل تفاصيل رحلتك في مكان واحد: التصاريح، المواعيد، معلومات الحملة.</p>
        </div>

        <!-- نظام بلاغات ذكي -->
        <div class="feature-card" onclick="window.location='<?= $is_logged_in ? 'report.php' : 'login.php' ?>'">
            <div class="feature-icon">🚨</div>
            <h3 class="feature-title">نظام بلاغات ذكي</h3>
            <p class="feature-desc">أرسل بلاغك الطبي أو الأمني أو اللوجستي، وتتبع حالته لحظة بلحظة.</p>
        </div>

        <!-- التسجيل في الحملات المرخصة -->
        <div class="feature-card" onclick="window.location='<?= $is_logged_in ? 'campaigns.php' : 'login.php' ?>'">
            <div class="feature-icon">✅</div>
            <h3 class="feature-title">التسجيل في الحملات المرخصة</h3>
            <p class="feature-desc">تصفح الحملات المعتمدة من وزارة الحج، وسجّل بأمان وثقة.</p>
        </div>
    </div>

    <!-- التذييل -->
    <div class="footer">
        <p>&copy; 1447ه - منصة "الميسِّرون" لخدمة ضيوف الرحمن</p>
    </div>
</body>
</html>