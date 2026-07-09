<!-- # البحث عن موظفين -->
 <?php
require_once 'config.php';

$results = [];
$search_term = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $search_term = $_POST['search_term'];
    
    if (!empty($search_term)) {
        $stmt = $pdo->prepare("SELECT * FROM employees WHERE name LIKE ? OR department LIKE ? ORDER BY id DESC");
        $stmt->execute(["%$search_term%", "%$search_term%"]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>البحث عن موظف - نظام إدارة الموظفين</title>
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
        .table th {
            background-color: #004280;
            color: white;
        }
        .action-buttons .btn {
            margin-left: 5px;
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
                        <a class="nav-link active" href="search.php"><i class="bi bi-search"></i> البحث عن موظف</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="bi bi-search"></i> البحث عن موظف</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="input-group mb-4">
                                <input type="text" class="form-control" name="search_term" placeholder="ابحث باسم الموظف أو القسم..." value="<?php echo htmlspecialchars($search_term); ?>">
                                <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> بحث</button>
                            </div>
                        </form>

                        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                            <?php if (count($results) > 0): ?>
                                <div class="alert alert-info">تم العثور على <?php echo count($results); ?> نتيجة للبحث</div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>الاسم</th>
                                                <th>البريد الإلكتروني</th>
                                                <th>رقم الهاتف</th>
                                                <th>القسم</th>
                                                <th>الراتب</th>
                                                <th>الإجراءات</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($results as $employee): ?>
                                                <tr>
                                                    <td><?php echo $employee['id']; ?></td>
                                                    <td><?php echo htmlspecialchars($employee['name']); ?></td>
                                                    <td><?php echo htmlspecialchars($employee['email']); ?></td>
                                                    <td><?php echo htmlspecialchars($employee['phone']); ?></td>
                                                    <td><?php echo htmlspecialchars($employee['department']); ?></td>
                                                    <td><?php echo number_format($employee['salary'], 2); ?> ر.س</td>
                                                    <td class="action-buttons">
                                                        <a href="edit_employee.php?id=<?php echo $employee['id']; ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                                        <a href="delete_employee.php?id=<?php echo $employee['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا الموظف؟')"><i class="bi bi-trash"></i></a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-warning text-center">
                                    <i class="bi bi-exclamation-circle"></i> لم يتم العثور على أي نتائج للبحث
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>جميع الحقوق محفوظة &copy; 2025 - نظام إدارة الموظفين</p>
        <p>تم التطوير بواسطة [سها يوسف أحمد حمدان]</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>