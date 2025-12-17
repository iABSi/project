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

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT id, report_type, description, status, created_at 
    FROM reports 
    WHERE user_id = ? 
    ORDER BY created_at DESC
");
$stmt->execute([$user_id]);
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

function getReportTypeLabel($type) {
    $labels = ['health' => 'طبي', 'security' => 'أمني', 'logistics' => 'لوجستي', 'other' => 'أخرى'];
    return $labels[$type] ?? $type;
}

function getStatusLabelAndColor($status) {
    $map = [
        'new' => ['text' => 'جديد', 'color' => '#ffc107'],
        'in_progress' => ['text' => 'قيد المتابعة', 'color' => '#17a2b8'],
        'resolved' => ['text' => 'تم الحل', 'color' => '#28a745']
    ];
    return $map[$status] ?? ['text' => $status, 'color' => '#6c757d'];
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>بلاغاتي - الميسرون</title>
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

        .report-card {
            background: var(--white);
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .report-type {
            font-size: 1.3rem;
            color: var(--primary);
            font-weight: bold;
        }

        .report-date {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .report-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
        }

        .report-description {
            margin: 15px 0;
            line-height: 1.6;
            color: #555;
        }

        .no-reports {
            text-align: center;
            padding: 40px;
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            color: var(--gray);
        }

        .no-reports h3 {
            color: var(--primary);
            margin-bottom: 15px;
        }

        .no-reports a {
            color: var(--primary);
            text-decoration: none;
            font-weight: bold;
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
            .report-header {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="logout.php" class="logout-btn">تسجيل الخروج</a>
        <div class="nav-links">
            <a href="dashboard.php" class="nav-link">لوحة التحكم</a>
            <a href="report.php" class="nav-link">إرسل بلاغ</a>
            <a href="campaigns.php" class="nav-link">الحملات</a>
        </div>
        <a href="#" class="logo">الميسِّرون</a>
    </div>

    <div class="container">
        <div class="header">
            <h1>بلاغاتي</h1>
            <p>جميع البلاغات التي أرسلتها وحالتها الحالية</p>
        </div>

        <?php if ($reports): ?>
            <?php foreach ($reports as $report): ?>
                <?php $statusInfo = getStatusLabelAndColor($report['status']); ?>
                <div class="report-card">
                    <div class="report-header">
                        <div class="report-type"><?= getReportTypeLabel($report['report_type']) ?></div>
                        <div class="report-date"><?= date('Y-m-d H:i', strtotime($report['created_at'])) ?></div>
                    </div>
                    <div class="report-status" style="background-color: <?= $statusInfo['color'] ?>15; color: <?= $statusInfo['color'] ?>;">
                        <?= htmlspecialchars($statusInfo['text']) ?>
                    </div>
                    <div class="report-description"><?= nl2br(htmlspecialchars($report['description'])) ?></div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-reports">
                <h3>لا توجد بلاغات حالياً</h3>
                <p>يمكنك إرسال بلاغ جديد من <a href="report.php">هنا</a>.</p>
            </div>
        <?php endif; ?>

        <div class="back-link">
            <a href="dashboard.php">← العودة إلى لوحة التحكم</a>
        </div>
    </div>
</body>
</html>