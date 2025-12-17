<?php
require_once '../db/connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$message = '';

// منع حذف المستخدم الحالي
$current_user_id = $_SESSION['user_id'];

// معالجة حذف مستخدم
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($id === $current_user_id) {
        $message = "لا يمكنك حذف حسابك الحالي.";
    } else {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: manage_users.php?message=deleted");
        exit;
    }
}

// رسالة نجاح الحذف
if (isset($_GET['message']) && $_GET['message'] === 'deleted') {
    $message = "تم حذف المستخدم بنجاح!";
}

// جلب جميع المستخدمين
$stmt = $pdo->query("SELECT id, national_id, full_name, phone, user_type FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>إدارة المستخدمين - الأدمن</title>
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
            --admin-bg: #e3f2fd;
            --user-bg: #f1f8e9;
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

        .users-table {
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 16px;
            text-align: right;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f8f9fa;
            color: var(--primary);
            font-weight: bold;
            font-size: 1.1rem;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr.admin-row {
            background-color: var(--admin-bg);
        }

        tr.user-row {
            background-color: var(--user-bg);
        }

        .user-type-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
        }

        .admin-badge {
            background-color: #e3f2fd;
            color: #1565c0;
        }

        .user-badge {
            background-color: #f1f8e9;
            color: #33691e;
        }

        .delete-btn {
            background: var(--danger);
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: background 0.3s;
        }

        .delete-btn:hover {
            background: #c9302c;
        }

        .no-users {
            text-align: center;
            padding: 40px;
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            color: var(--gray);
        }

        .no-users h3 {
            color: var(--primary);
            margin-bottom: 15px;
        }

        @media (max-width: 600px) {
            th, td {
                padding: 12px 8px;
                font-size: 0.95rem;
            }
            .user-actions {
                white-space: nowrap;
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
            <h1>إدارة المستخدمين</h1>
            <p>يمكنك عرض أو حذف أي مستخدم من النظام</p>
        </div>

        <?php if ($message): ?>
            <div class="alert <?= strpos($message, 'لا يمكنك') !== false ? 'alert-error' : 'alert-success' ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <?php if ($users): ?>
            <div class="users-table">
                <table>
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>الهوية</th>
                            <th>الجوال</th>
                            <th>النوع</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr class="<?= $user['user_type'] === 'admin' ? 'admin-row' : 'user-row' ?>">
                                <td><?= htmlspecialchars($user['full_name']) ?></td>
                                <td><?= htmlspecialchars($user['national_id']) ?></td>
                                <td><?= htmlspecialchars($user['phone']) ?></td>
                                <td>
                                    <?php if ($user['user_type'] === 'admin'): ?>
                                        <span class="user-type-badge admin-badge">مسؤول</span>
                                    <?php else: ?>
                                        <span class="user-type-badge user-badge">مستخدم</span>
                                    <?php endif; ?>
                                </td>
                                <td class="user-actions">
                                    <?php if ($user['id'] !== $current_user_id): ?>
                                        <a href="?action=delete&id=<?= $user['id'] ?>" 
                                           class="delete-btn"
                                           onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟ لن تتمكن من استعادته.')">
                                            🗑️ حذف
                                        </a>
                                    <?php else: ?>
                                        <span style="color: #6c757d; font-size: 0.9rem;">(حسابك)</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="no-users">
                <h3>لا توجد مستخدمين</h3>
                <p>سيتم إضافتهم عند تسجيل الدخول الأول.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>