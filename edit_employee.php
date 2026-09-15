<!-- # تعديل بيانات موظف -->
 <?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$message = '';

// جلب بيانات الموظف للتعديل
$stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->execute([$id]);
$employee = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$employee) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];
    $status = $_POST['status'];

    // التحقق من صحة البيانات
    if (!empty($name) && !empty($email) && !empty($phone) && !empty($department) && !empty($status)) {
        try {
            $stmt = $pdo->prepare("UPDATE employees SET name = ?, email = ?, phone = ?, department = ?, status = ? WHERE id = ?");
            $stmt->execute([$name, $email, $phone, $department, $status, $id]);
            
            header("Location: index.php?message=" . urlencode("تم تعديل بيانات الموظف بنجاح"));
            exit();
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $message = "خطأ: البريد الإلكتروني مسجل مسبقاً";
            } else {
                $message = "خطأ في تعديل البيانات: " . $e->getMessage();
            }
        }
    } else {
        $message = "جميع الحقول مطلوبة";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل بيانات موظف - نظام إدارة الموظفين</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Tahoma', Arial, sans-serif;
            background-color: #f8f9fa;
        }
        .header {
            background: linear-gradient(135deg, #0066cc 0%, #003366 100%);
            color: white;
            padding: 20px 0;
            text-align: center;
        }
        .navbar {
            background-color: #004280;
        }
        .footer {
            background-color: #004280;
            color: white;
            text-align: center;
            padding: 15px 0;
            margin-top: 30px;
        }
        .card {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            border: none;
            border-radius: 10px;
        }
        .card-header {
            background: linear-gradient(135deg, #0066cc 0%, #004280 100%);
            color: white;
            border-radius: 10px 10px 0 0 !important;
        }
        .btn-primary {
            background-color: #0066cc;
            border: none;
        }
        .btn-primary:hover {
            background-color: #004280;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="bi bi-people-fill"></i> نظام إدارة الموظفين</h1>
        <p>نظام متكامل لإدارة بيانات الموظفين</p>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="bi bi-house-door"></i> الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="add_employee.php"><i class="bi bi-person-plus"></i> إضافة موظف</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="search.php"><i class="bi bi-search"></i> البحث عن موظف</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="bi bi-pencil"></i> تعديل بيانات الموظف</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($message)): ?>
                            <div class="alert alert-danger"><?php echo $message; ?></div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">الاسم الكامل</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($employee['name']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">البريد الإلكتروني</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($employee['email']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">رقم الهاتف</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($employee['phone']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="department" class="form-label">القسم</label>
                                <select class="form-select" id="department" name="department" required>
                                    <option value="">اختر القسم</option>
                                    <option value="تكنولوجيا المعلومات" <?php echo ($employee['department'] == 'تكنولوجيا المعلومات') ? 'selected' : ''; ?>>تكنولوجيا المعلومات</option>
                                    <option value="المالية" <?php echo ($employee['department'] == 'المالية') ? 'selected' : ''; ?>>المالية</option>
                                    <option value="المبيعات" <?php echo ($employee['department'] == 'المبيعات') ? 'selected' : ''; ?>>المبيعات</option>
                                    <option value="التسويق" <?php echo ($employee['department'] == 'التسويق') ? 'selected' : ''; ?>>التسويق</option>
                                    <option value="الموارد البشرية" <?php echo ($employee['department'] == 'الموارد البشرية') ? 'selected' : ''; ?>>الموارد البشرية</option>
                                    <option value="الدعم الفني" <?php echo ($employee['department'] == 'الدعم الفني') ? 'selected' : ''; ?>>الدعم الفني</option>
                                </select>
                            </div>
  <div class="mb-3">
                                <label for="status" class="form-label">الحالة</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="">اختر الحالة</option>
                                    <option value="متزوج ">متزوج </option>
                                    <option value="أعزب">أعزب</option>
                                     <option value="مطلقة">مطلقة</option>
                                     <option value="أرملة">أرملة</option>
                                </select>

                             </div>                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> حفظ التعديلات</button>
                                <a href="index.php" class="btn btn-secondary"><i class="bi bi-x-circle"></i> إلغاء</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>جميع الحقوق محفوظة &copy; 2026 - نظام إدارة الموظفين</p>
     </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>