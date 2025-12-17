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
if (isset($_SESSION['success'])) {
    $message = '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success']) . '</div>';
    unset($_SESSION['success']);
} elseif (isset($_SESSION['error'])) {
    $message = '<div class="alert alert-error">' . htmlspecialchars($_SESSION['error']) . '</div>';
    unset($_SESSION['error']);
}

$user_id = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];

// جلب حجوزات المستخدم
$stmt = $pdo->prepare("
    SELECT b.id, b.permit_number, b.status, b.created_at, 
           c.name as campaign_name, c.location, c.price
    FROM bookings b
    JOIN campaigns c ON b.campaign_id = c.id
    WHERE b.user_id = ?
    ORDER BY b.created_at DESC
");
$stmt->execute([$user_id]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// جلب بلاغات المستخدم
$stmt = $pdo->prepare("
    SELECT r.id, r.report_type, r.description, r.status, r.created_at
    FROM reports r
    WHERE r.user_id = ?
    ORDER BY r.created_at DESC
");
$stmt->execute([$user_id]);
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>قائمة خدمة الحاج - الميسرون</title>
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

        .section {
            background: var(--white);
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        .section-title {
            font-size: 1.4rem;
            color: var(--primary);
            margin-bottom: 20px;
            text-align: center;
        }

        .booking-card, .report-card {
            background: #f8f9fa;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 10px;
            border-left: 4px solid var(--primary);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .card-title {
            font-size: 1.1rem;
            color: var(--primary);
            margin: 0;
        }

        .card-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 10px;
            margin: 10px 0;
            font-size: 0.95rem;
        }

        .info-item {
            background: white;
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ddd;
        }

        .info-label {
            font-weight: bold;
            color: #444;
        }

        .info-value {
            color: #555;
        }

        .status-new { color: var(--orange); }
        .status-confirmed { color: var(--secondary); }
        .status-cancelled { color: var(--danger); }
        .status-pending { color: var(--orange); }
        .status-resolved { color: var(--secondary); }

        .cancel-btn, .delete-btn {
            display: block;
            width: 100%;
            margin-top: 15px;
            padding: 8px;
            background: var(--danger);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            text-align: center;
            transition: background 0.3s;
        }

        .cancel-btn:hover, .delete-btn:hover {
            background: #c9302c;
        }

        .no-data {
            text-align: center;
            padding: 30px;
            color: var(--gray);
            font-style: italic;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 10px 15px;
            }
            .logo { font-size: 1.1rem; }
            .nav-links {
                gap: 8px;
                flex-wrap: wrap;
            }
            .card-info {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- الشريط العلوي الثابت -->
    <div class="navbar">
        <a href="logout.php" class="logout-btn">تسجيل الخروج</a>
        <div class="nav-links">
            <a href="track_reports.php" class="nav-link">بلاغاتي</a>
            <a href="report.php" class="nav-link">إرسل بلاغ</a>
            <a href="campaigns.php" class="nav-link">الحملات</a>
        </div>
        <a href="#" class="logo">الميسِّرون</a>
    </div>

    <div class="container">
        <div class="header">
            <h1>قائمة خدمة الحاج</h1>
            <p>مرحبًا، <?= htmlspecialchars($full_name) ?></p>
        </div>

        <?= $message ?>

        <!-- قسم الحجوزات -->
        <div class="section">
            <h2 class="section-title">حجوزاتي</h2>
            <?php if ($bookings): ?>
                <?php foreach ($bookings as $booking): ?>
                    <div class="booking-card">
                        <div class="card-header">
                            <h3 class="card-title"><?= htmlspecialchars($booking['campaign_name']) ?></h3>
                            <span>
                                <?php if ($booking['status'] === 'confirmed'): ?>
                                    <span class="status-confirmed">مؤكدة</span>
                                <?php elseif ($booking['status'] === 'cancelled'): ?>
                                    <span class="status-cancelled">ملغاة</span>
                                <?php else: ?>
                                    <span class="status-new">قيد الانتظار</span>
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="card-info">
                            <div class="info-item">
                                <span class="info-label">رقم التصريح:</span>
                                <span class="info-value"><?= htmlspecialchars($booking['permit_number'] ?? 'قيد الإصدار') ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">الموقع:</span>
                                <span class="info-value"><?= htmlspecialchars($booking['location']) ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">السعر:</span>
                                <span class="info-value"><?= number_format($booking['price'], 2) ?> ريال</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">تاريخ الحجز:</span>
                                <span class="info-value"><?= date('Y-m-d', strtotime($booking['created_at'])) ?></span>
                            </div>
                        </div>
                        <?php if ($booking['status'] !== 'cancelled'): ?>
                            <a href="cancel_booking.php?id=<?= $booking['id'] ?>" class="cancel-btn"
                               onclick="return confirm('هل أنت متأكد من إلغاء هذا الحجز؟')">
                                ❌ إلغاء الحجز
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-data">
                    <p>لا توجد حجوزات حالياً</p>
                    <p><a href="campaigns.php">تصفح الحملات والتسجيل</a></p>
                </div>
            <?php endif; ?>
        </div>

        <!-- قسم البلاغات -->
        <div class="section">
            <h2 class="section-title">بلاغاتي</h2>
            <?php if ($reports): ?>
                <?php foreach ($reports as $report): ?>
                    <div class="report-card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <?php
                                $types = ['health' => 'طبي', 'security' => 'أمني', 'logistics' => 'لوجستي', 'other' => 'أخرى'];
                                echo htmlspecialchars($types[$report['report_type']] ?? $report['report_type']);
                                ?>
                            </h3>
                            <span>
                                <?php
                                $statuses = ['new' => 'جديد', 'in_progress' => 'قيد المتابعة', 'resolved' => 'تم الحل'];
                                $status = $statuses[$report['status']] ?? $report['status'];
                                $class = match($report['status']) {
                                    'resolved' => 'status-resolved',
                                    'in_progress' => 'status-pending',
                                    default => 'status-new'
                                };
                                ?>
                                <span class="<?= $class ?>"><?= htmlspecialchars($status) ?></span>
                            </span>
                        </div>
                        <div class="card-info">
                            <div class="info-item">
                                <span class="info-label">الوصف:</span>
                                <span class="info-value"><?= nl2br(htmlspecialchars($report['description'])) ?></span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">تاريخ الإرسال:</span>
                                <span class="info-value"><?= date('Y-m-d H:i', strtotime($report['created_at'])) ?></span>
                            </div>
                        </div>
                        <?php if ($report['status'] !== 'resolved'): ?>
                            <a href="delete_report.php?id=<?= $report['id'] ?>" class="delete-btn"
                               onclick="return confirm('هل أنت متأكد من حذف هذا البلاغ؟')">
                                🗑️ حذف البلاغ
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-data">
                    <p>لا توجد بلاغات حالياً</p>
                    <p><a href="report.php">أرسل بلاغ جديد</a></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>