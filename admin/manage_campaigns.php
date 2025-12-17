<?php
require_once '../db/connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$message = '';

// معالجة إضافة حملة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_campaign'])) {
    $name = trim($_POST['name']);
    $license = trim($_POST['license_number']);
    $location = trim($_POST['location']);
    $phone = trim($_POST['contact_phone']);
    $services = trim($_POST['services']);
    $price = $_POST['price'];

    if (empty($name) || empty($license) || empty($location) || empty($phone) || empty($services) || empty($price)) {
        $message = "الرجاء تعبئة جميع الحقول.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO campaigns (name, license_number, location, contact_phone, services, price) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $license, $location, $phone, $services, $price]);
            $message = "تم إضافة الحملة بنجاح!";
        } catch (Exception $e) {
            $message = "فشل إضافة الحملة. حاول لاحقًا.";
        }
    }
}

// معالجة تحديث حملة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_campaign'])) {
    $id = (int)$_POST['campaign_id'];
    $name = trim($_POST['name']);
    $license = trim($_POST['license_number']);
    $location = trim($_POST['location']);
    $phone = trim($_POST['contact_phone']);
    $services = trim($_POST['services']);
    $price = $_POST['price'];

    if (empty($name) || empty($license) || empty($location) || empty($phone) || empty($services) || empty($price)) {
        $message = "الرجاء تعبئة جميع الحقول.";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE campaigns SET name = ?, license_number = ?, location = ?, contact_phone = ?, services = ?, price = ? WHERE id = ?");
            $stmt->execute([$name, $license, $location, $phone, $services, $price, $id]);
            $message = "تم تحديث الحملة بنجاح!";
            // بعد التعديل، لا تبقَ في وضع التحرير
            header("Location: manage_campaigns.php?message=updated");
            exit;
        } catch (Exception $e) {
            $message = "فشل تحديث الحملة. حاول لاحقًا.";
        }
    }
}

// معالجة حذف حملة
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM campaigns WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: manage_campaigns.php?message=deleted");
    exit;
}

// رسائل النجاح
if (isset($_GET['message'])) {
    if ($_GET['message'] === 'deleted') {
        $message = "تم حذف الحملة بنجاح!";
    } elseif ($_GET['message'] === 'updated') {
        $message = "تم تحديث الحملة بنجاح!";
    }
}

// جلب جميع الحملات
$stmt = $pdo->query("SELECT * FROM campaigns ORDER BY price ASC");
$campaigns = $stmt->fetchAll(PDO::FETCH_ASSOC);

// إذا كان هناك ID للتعديل، جلب بيانات الحملة
$editing_campaign = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM campaigns WHERE id = ?");
    $stmt->execute([$id]);
    $editing_campaign = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>إدارة الحملات - الأدمن</title>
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

        .form-section {
            background: var(--white);
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        .form-title {
            font-size: 1.4rem;
            color: var(--primary);
            margin-bottom: 20px;
            text-align: center;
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

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(26, 94, 138, 0.2);
        }

        button {
            width: 100%;
            padding: 12px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #154a6d;
        }

        .campaign-card {
            background: var(--white);
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            position: relative;
            border: 1px solid rgba(26, 94, 138, 0.1);
        }

        .campaign-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .campaign-name {
            font-size: 1.1rem;
            color: var(--primary);
            margin: 0;
        }

        .campaign-price {
            font-size: 1.1rem;
            font-weight: bold;
            color: var(--secondary);
        }

        .campaign-details {
            margin: 10px 0;
            font-size: 0.95rem;
        }

        .campaign-details p {
            margin: 5px 0;
            color: #555;
        }

        .campaign-services {
            background: #f1f8ff;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
        }

        .campaign-actions {
            margin-top: 10px;
            display: flex;
            gap: 5px;
        }

        .edit-btn {
            background: #ffc107;
            color: #000;
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 13px;
        }

        .edit-btn:hover {
            background: #e0a800;
        }

        .delete-btn {
            background: #dc3545;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 13px;
        }

        .delete-btn:hover {
            background: #c82333;
        }

        .no-campaigns {
            text-align: center;
            padding: 30px;
            background: var(--white);
            border-radius: 10px;
            color: var(--gray);
        }

        @media (max-width: 600px) {
            .campaign-header {
                flex-direction: column;
                gap: 10px;
            }
            .campaign-actions {
                flex-direction: column;
                gap: 5px;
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
            <h1>إدارة الحملات</h1>
            <p>يمكنك إضافة، تعديل، أو حذف الحملات من هنا</p>
        </div>

        <?php if ($message): ?>
            <div class="alert <?= strpos($message, 'فشل') !== false ? 'alert-error' : 'alert-success' ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <!-- نموذج إضافة حملة (يظهر فقط إذا لم تكن في وضع التعديل) -->
        <?php if (!$editing_campaign): ?>
        <div class="form-section">
            <h2 class="form-title">إضافة حملة جديدة</h2>
            <form method="POST">
                <input type="hidden" name="add_campaign" value="1">
                <div class="form-group">
                    <label for="name">اسم الحملة</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="license_number">رقم الترخيص</label>
                    <input type="text" id="license_number" name="license_number" required>
                </div>
                <div class="form-group">
                    <label for="location">الموقع</label>
                    <input type="text" id="location" name="location" required>
                </div>
                <div class="form-group">
                    <label for="contact_phone">رقم الاتصال</label>
                    <input type="text" id="contact_phone" name="contact_phone" required>
                </div>
                <div class="form-group">
                    <label for="services">الخدمات (اكتب كل خدمة في سطر)</label>
                    <textarea id="services" name="services" required></textarea>
                </div>
                <div class="form-group">
                    <label for="price">السعر (ريال)</label>
                    <input type="number" step="0.01" id="price" name="price" min="0" required>
                </div>
                <button type="submit">إضافة الحملة</button>
            </form>
        </div>
        <?php endif; ?>

        <!-- نموذج تعديل حملة (إذا كان هناك حملة قيد التعديل) -->
        <?php if ($editing_campaign): ?>
            <div class="form-section">
                <h2 class="form-title">تعديل حملة: <?= htmlspecialchars($editing_campaign['name']) ?></h2>
                <form method="POST">
                    <input type="hidden" name="edit_campaign" value="1">
                    <input type="hidden" name="campaign_id" value="<?= $editing_campaign['id'] ?>">
                    <div class="form-group">
                        <label for="name">اسم الحملة</label>
                        <input type="text" id="name" name="name" value="<?= htmlspecialchars($editing_campaign['name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="license_number">رقم الترخيص</label>
                        <input type="text" id="license_number" name="license_number" value="<?= htmlspecialchars($editing_campaign['license_number']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="location">الموقع</label>
                        <input type="text" id="location" name="location" value="<?= htmlspecialchars($editing_campaign['location']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="contact_phone">رقم الاتصال</label>
                        <input type="text" id="contact_phone" name="contact_phone" value="<?= htmlspecialchars($editing_campaign['contact_phone']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="services">الخدمات</label>
                        <textarea id="services" name="services" required><?= htmlspecialchars($editing_campaign['services']) ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="price">السعر (ريال)</label>
                        <input type="number" step="0.01" id="price" name="price" value="<?= htmlspecialchars($editing_campaign['price']) ?>" min="0" required>
                    </div>
                    <button type="submit">تحديث الحملة</button>
                </form>
            </div>
        <?php endif; ?>

        <!-- قائمة الحملات -->
        <div class="section">
            <h2 class="form-title">جميع الحملات</h2>
            <?php if ($campaigns): ?>
                <?php foreach ($campaigns as $camp): ?>
                    <div class="campaign-card">
                        <div class="campaign-header">
                            <div class="campaign-name"><?= htmlspecialchars($camp['name']) ?></div>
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
                        <div class="campaign-actions">
                            <a href="?action=edit&id=<?= $camp['id'] ?>" class="edit-btn">✏️ تعديل</a>
                            <a href="?action=delete&id=<?= $camp['id'] ?>" 
                               class="delete-btn"
                               onclick="return confirm('هل أنت متأكد من حذف هذه الحملة؟')">
                                🗑️ حذف
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-campaigns">
                    <p>لا توجد حملات حالياً</p>
                    <p>يمكنك إضافة حملة جديدة من أعلى الصفحة.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>