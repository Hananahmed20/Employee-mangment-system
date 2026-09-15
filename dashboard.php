<?php

session_start();

// منع الدخول بدون تسجيل دخول
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$name = $_SESSION["name"];
$email = $_SESSION["email"];
$role = $_SESSION["role"];

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>لوحة التحكم - نظام إدارة الموظفين</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
    >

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

        .navbar .nav-link {
            color: white !important;
        }

        .navbar .nav-link:hover {
            color: #cce5ff !important;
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

        .stat-icon {
            font-size: 40px;
            color: #0066cc;
        }

        .footer {
            background-color: #004280;
            color: white;
            text-align: center;
            padding: 15px 0;
            margin-top: 40px;
        }

        .welcome-box {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-top: 30px;
        }

    </style>

</head>


<body>


<!-- Header -->

<div class="header">

    <div class="container">

        <h1>
            <i class="bi bi-people-fill"></i>
            نظام إدارة الموظفين
        </h1>

        <p class="mb-0">
            EYAS Media Group
        </p>

    </div>

</div>


<!-- Navigation -->

<nav class="navbar navbar-expand-lg">

    <div class="container">

        <a class="navbar-brand text-white fw-bold" href="dashboard.php">

            <i class="bi bi-speedometer2"></i>

            لوحة التحكم

        </a>


        <button
            class="navbar-toggler bg-light"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav"
        >

            <span class="navbar-toggler-icon"></span>

        </button>


        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav me-auto">

                <?php if ($role === "admin"): ?>

                    <li class="nav-item">

                        <a class="nav-link" href="index.php">

                            <i class="bi bi-person-lines-fill"></i>

                            الموظفون

                        </a>

                    </li>


        

                <?php endif; ?>


                <?php if ($role === "employee"): ?>

                    <li class="nav-item">

                        <a class="nav-link" href="#">

                            <i class="bi bi-file-earmark-text"></i>

                            طلباتي

                        </a>

                    </li>

                <?php endif; ?>


                <li class="nav-item">

                    <a class="nav-link" href="#">

                        <i class="bi bi-person"></i>

                        حسابي

                    </a>

                </li>

            </ul>


            <a
                href="logout.php"
                class="btn btn-danger"
            >

                <i class="bi bi-box-arrow-left"></i>

                تسجيل الخروج

            </a>

        </div>

    </div>

</nav>


<!-- Main Content -->

<div class="container">


    <!-- Welcome -->

    <div class="welcome-box">

        <div class="row align-items-center">

            <div class="col-md-8">

                <h2>

                    مرحبًا،

                    <?php echo htmlspecialchars($name); ?>

                    👋

                </h2>

                <p class="text-muted mb-0">

                    أهلاً بك في نظام إدارة الموظفين الخاص بـ EYAS Media Group.

                </p>

            </div>


            <div class="col-md-4 text-md-start text-center mt-3 mt-md-0">

                <?php if ($role === "admin"): ?>

                    <span class="badge bg-danger fs-6">

                        <i class="bi bi-shield-check"></i>

                        مدير النظام Admin

                    </span>

                <?php else: ?>

                    <span class="badge bg-primary fs-6">

                        <i class="bi bi-person"></i>

                        موظف Employee

                    </span>

                <?php endif; ?>

            </div>

        </div>

    </div>


    <!-- User Information -->

    <div class="card mt-4">

        <div class="card-header">

            <h5 class="mb-0">

                <i class="bi bi-person-circle"></i>

                معلومات الحساب

            </h5>

        </div>


        <div class="card-body">

            <div class="row">

                <div class="col-md-4 mb-3">

                    <strong>الاسم:</strong>

                    <p class="text-muted">

                        <?php echo htmlspecialchars($name); ?>

                    </p>

                </div>


                <div class="col-md-4 mb-3">

                    <strong>البريد الإلكتروني:</strong>

                    <p class="text-muted">

                        <?php echo htmlspecialchars($email); ?>

                    </p>

                </div>


                <div class="col-md-4 mb-3">

                    <strong>الصلاحية:</strong>

                    <p class="text-muted">

                        <?php echo htmlspecialchars($role); ?>

                    </p>

                </div>

            </div>

        </div>

    </div>


    <!-- Admin -->

    <?php if ($role === "admin"): ?>

        <h3 class="mt-4 mb-3">

            <i class="bi bi-shield-lock"></i>

            لوحة الإدارة

        </h3>


        <div class="row">


            <!-- Employees -->

            <div class="col-md-4">

                <div class="card text-center">

                    <div class="card-body">

                        <i class="bi bi-people stat-icon"></i>

                        <h4 class="mt-3">
                            الموظفون
                        </h4>

                        <p class="text-muted">

                            إدارة بيانات الموظفين وإضافة وتعديل وحذف الموظفين.

                        </p>

                        <a href="index.php" class="btn btn-primary">

                            إدارة الموظفين

                        </a>

                    </div>

                </div>

            </div>


            <!-- Departments -->

            <div class="col-md-4">

                <div class="card text-center">

                    <div class="card-body">

                        <i class="bi bi-diagram-3 stat-icon"></i>

                        <h4 class="mt-3">
                            الأقسام
                        </h4>

                        <p class="text-muted">

                            إدارة أقسام الشركة والموظفين التابعين لكل قسم.

                        </p>

                        <a href="#" class="btn btn-primary">

                            إدارة الأقسام

                        </a>

                    </div>

                </div>

            </div>


            <!-- Requests -->

            <div class="col-md-4">

                <div class="card text-center">

                    <div class="card-body">

                        <i class="bi bi-file-earmark-text stat-icon"></i>

                        <h4 class="mt-3">
                            الطلبات
                        </h4>

                        <p class="text-muted">

                            مراجعة الطلبات الإدارية المقدمة من الموظفين.

                        </p>

                        <a href="#" class="btn btn-primary">

                            إدارة الطلبات

                        </a>

                    </div>

                </div>

            </div>

        </div>


    <!-- Employee -->

    <?php else: ?>

        <h3 class="mt-4 mb-3">

            <i class="bi bi-person-workspace"></i>

            لوحة الموظف

        </h3>


        <div class="row">


            <!-- My Information -->

            <div class="col-md-6">

                <div class="card text-center">

                    <div class="card-body">

                        <i class="bi bi-person-vcard stat-icon"></i>

                        <h4 class="mt-3">
                            معلوماتي
                        </h4>

                        <p class="text-muted">

                            عرض معلوماتك الشخصية والوظيفية.

                        </p>

                        <a href="#" class="btn btn-primary">

                            عرض معلوماتي

                        </a>

                    </div>

                </div>

            </div>


 
             
        </div>

    <?php endif; ?>


</div>


<!-- Footer -->

<div class="footer">

    <div class="container">

        نظام إدارة الموظفين © 2026 - EYAS Media Group

    </div>

</div>


<!-- Bootstrap JS -->

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
</script>


</body>

</html>