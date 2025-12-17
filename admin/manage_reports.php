<?php
require_once '../db/connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$message = '';

// معالجة تحديث حالة البلاغ
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $report_id = (int)$_POST['report_id'];
    $status = $_POST['status'];

    if (in_array($status, ['new', 'in_progress', 'resolved'])) {
        try {
            $stmt = $pdo->prepare("UPDATE reports SET status = ? WHERE id = ?");
            $stmt->execute([$status, $report_id]);
            $message = "تم تحديث حالة البلاغ بنجاح!";
        } catch (Exception $e) {
            $message = "فشل تحديث الحالة. حاول لاحقًا.";
        }
    }
}

// معالجة حذف بلاغ
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM reports WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: manage_reports.php?message=deleted");
    exit;
}

// رسالة نجاح الحذف
if (isset($_GET['message']) && $_GET['message'] === 'deleted') {
    $message = "تم حذف البلاغ بنجاح!";
}

// جلب جميع البلاغات مع بيانات المستخدم
$stmt = $pdo->query("
    SELECT r.id, r.report_type, r.description, r.status, r.created_at,
           u.full_name AS user_name, u.national_id AS user_national_id
    FROM reports r
    JOIN users u ON r.user_id = u.id
    ORDER BY r.created_at DESC
");
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

// دوال مساعدة
function getReportTypeLabel($type) {
    $labels = [
        'health' => 'طبي',
        'security' => 'أمني',
        'logistics' => 'لوجستي',
        'other' => 'أخرى'
    ];
    return $labels[$type] ?? $type;
}

function getStatusOptions($current_status) {
    $options = [
        'new' => 'جديد',
        'in_progress' => 'قيد المتابعة',
        'resolved' => 'تم الحل'
    ];
    $html = '';
    foreach ($options as $value => $label) {
        $selected = ($value === $current_status) ? 'selected' : '';
        $html .= "<option value='{$value}' {$selected}>{$label}</option>";
    }
    return $html;
}

function getStatusBadge($status) {
    $colors = [
        'new' => '#ffc107',
        'in_progress' => '#17a2b8',
        'resolved' => '#28a745'
    ];
    $labels = [
        'new' => 'جديد',
        'in_progress' => 'قيد المتابعة',
        'resolved' => 'تم الحل'
    ];
    $color = $colors[$status] ?? '#6c757d';
    $label = $labels[$status] ?? $status;
    return "<span style='background-color: {$color}20; color: {$color}; padding: 4px 10px; border-radius: 20px; font-weight: bold; font-size: 0.9rem;'>{$label}</span>";
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>إدارة البلاغات - الأدمن</title>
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

        .report-card {
            background: var(--white);
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            position: relative;
            border: 1px solid rgba(26, 94, 138, 0.1);
        }

        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .report-type {
            font-size: 1.1rem;
            font-weight: bold;
            color: var(--primary);
        }

        .report-user {
            font-size: 0.95rem;
            color: var(--gray);
        }

        .report-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 10px;
            margin: 10px 0;
            font-size: 0.95rem;
        }

        .info-item {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 8px;
            border-left: 4px solid var(--primary);
        }

        .info-label {
            font-weight: bold;
            color: #444;
            display: block;
            margin-bottom: 4px;
        }

        .info-value {
            color: #555;
            word-break: break-word;
        }

        .report-description {
            background: #f8f9fa;
            padding: 12px;
            border-radius: 8px;
            margin: 15px 0;
            border-left: 4px solid var(--orange);
        }

        .report-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .status-form {
            flex: 1;
            min-width: 150px;
        }

        .status-form select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        .delete-btn {
            background: var(--danger);
            color: white;
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s;
            white-space: nowrap;
        }

        .delete-btn:hover {
            background: #c9302c;
        }

        .no-reports {
            text-align: center;
            padding: 30px;
            background: var(--white);
            border-radius: 10px;
            color: var(--gray);
        }

        @media (max-width: 600px) {
            .report-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .report-actions {
                flex-direction: column;
            }
            .status-form {
                width: 100%;
            }
        }
    </style>
</head>
<body>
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
            <h1>إدارة البلاغات</h1>
            <p>يمكنك مشاهدة، تعديل حالة، أو حذف أي بلاغ</p>
        </div>

        <?php if ($message): ?>
            <div class="alert <?= strpos($message, 'فشل') !== false ? 'alert-error' : 'alert-success' ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <!-- قائمة البلاغات -->
        <?php if ($reports): ?>
            <?php foreach ($reports as $report): ?>
                <div class="report-card">
                    <div class="report-header">
                        <div class="report-type"><?= getReportTypeLabel($report['report_type']) ?></div>
                        <div class="report-user">
                            <strong>المستخدم:</strong> <?= htmlspecialchars($report['user_name']) ?> (<?= htmlspecialchars($report['user_national_id']) ?>)
                        </div>
                    </div>

                    <div class="report-description">
                        <?= nl2br(htmlspecialchars($report['description'])) ?>
                    </div>

                    <div class="report-info">
                        <div class="info-item">
                            <span class="info-label">الحالة الحالية</span>
                            <span class="info-value"><?= getStatusBadge($report['status']) ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">تاريخ الإرسال</span>
                            <span class="info-value"><?= date('Y-m-d H:i', strtotime($report['created_at'])) ?></span>
                        </div>
                    </div>

                    <div class="report-actions">
                        <form method="POST" class="status-form">
                            <input type="hidden" name="update_status" value="1">
                            <input type="hidden" name="report_id" value="<?= $report['id'] ?>">
                            <select name="status" onchange="this.form.submit()">
                                <?= getStatusOptions($report['status']) ?>
                            </select>
                        </form>
                        <a href="?action=delete&id=<?= $report['id'] ?>" 
                           class="delete-btn"
                           onclick="return confirm('هل أنت متأكد من حذف هذا البلاغ؟')">
                            🗑️ حذف البلاغ
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-reports">
                <p>لا توجد بلاغات حالياً</p>
                <p>سيتم إضافتها عندما يرسل المستخدمون بلاغاتهم.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>