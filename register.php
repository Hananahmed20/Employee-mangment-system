<?php

include "db.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $phone = trim($_POST["phone"]);
    $department = trim($_POST["department"]);
    $status = trim($_POST["status"]);

    // التحقق من البيانات
    if (
        empty($name) ||
        empty($email) ||
        empty($password) ||
        empty($phone) ||
        empty($department) ||
        empty($status)
    ) {

        $message = "يرجى تعبئة جميع الحقول.";
        $messageType = "danger";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "يرجى إدخال بريد إلكتروني صحيح.";
        $messageType = "danger";

    } elseif (strlen($password) < 6) {

        $message = "كلمة المرور يجب أن تكون 6 أحرف على الأقل.";
        $messageType = "danger";

    } else {

        // التأكد أن البريد غير مستخدم
        $check = $conn->prepare(
            "SELECT id FROM employees WHERE email = ?"
        );

        $check->bind_param("s", $email);
        $check->execute();

        $result = $check->get_result();

        if ($result->num_rows > 0) {

            $message = "البريد الإلكتروني مستخدم بالفعل.";
            $messageType = "warning";

        } else {

            // تشفير كلمة المرور
            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // كل حساب جديد يكون Employee
            $role = "employee";

            // إضافة الموظف
            $stmt = $conn->prepare(
                "INSERT INTO employees
                (name, email, password, role, phone, department, status)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssssss",
                $name,
                $email,
                $hashedPassword,
                $role,
                $phone,
                $department,
                $status
            );

            if ($stmt->execute()) {

                header("Location: login.php?registered=1");
                exit;

            } else {

                $message = "حدث خطأ أثناء إنشاء الحساب.";
                $messageType = "danger";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>إنشاء حساب - نظام إدارة الموظفين</title>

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

        .register-container {
            max-width: 650px;
            margin: 40px auto;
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

        .footer {
            background-color: #004280;
            color: white;
            text-align: center;
            padding: 15px 0;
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


<!-- Register -->

<div class="container">

    <div class="register-container">

        <div class="card">

            <div class="card-header text-center py-3">

                <h4 class="mb-0">

                    <i class="bi bi-person-plus-fill"></i>

                    إنشاء حساب جديد

                </h4>

            </div>


            <div class="card-body p-4">


                <?php if ($message != ""): ?>

                    <div class="alert alert-<?php echo $messageType; ?> text-center">

                        <i class="bi bi-exclamation-circle"></i>

                        <?php echo htmlspecialchars($message); ?>

                    </div>

                <?php endif; ?>


                <form method="POST">


                    <!-- Name -->

                    <div class="mb-3">

                        <label class="form-label">

                            <i class="bi bi-person"></i>

                            الاسم الكامل

                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            placeholder="أدخل الاسم الكامل"
                            required
                        >

                    </div>


                    <!-- Email -->

                    <div class="mb-3">

                        <label class="form-label">

                            <i class="bi bi-envelope"></i>

                            البريد الإلكتروني

                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="example@email.com"
                            required
                        >

                    </div>


                    <!-- Password -->

                    <div class="mb-3">

                        <label class="form-label">

                            <i class="bi bi-lock"></i>

                            كلمة المرور

                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="أدخل كلمة المرور"
                            minlength="6"
                            required
                        >

                        <small class="text-muted">

                            يجب أن تكون كلمة المرور 6 أحرف على الأقل.

                        </small>

                    </div>


                    <!-- Phone -->

                    <div class="mb-3">

                        <label class="form-label">

                            <i class="bi bi-telephone"></i>

                            رقم الهاتف

                        </label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            placeholder="أدخل رقم الهاتف"
                            required
                        >

                    </div>


                    <!-- Department -->

                    <div class="mb-3">

                        <label class="form-label">

                            <i class="bi bi-diagram-3"></i>

                            القسم

                        </label>

                        <select
                            name="department"
                            class="form-select"
                            required
                        >

                            <option value="">
                                اختر القسم
                            </option>

                            <option value="تكنولوجيا المعلومات">
                                تكنولوجيا المعلومات
                            </option>

                            <option value="الموارد البشرية">
                                الموارد البشرية
                            </option>

                            <option value="التسويق">
                                التسويق
                            </option>

                            <option value="المالية">
                                المالية
                            </option>

                            <option value="الإدارة">
                                الإدارة
                            </option>

                        </select>

                    </div>


                    <!-- Status -->

                    <div class="mb-3">

                        <label class="form-label">

                            <i class="bi bi-person-vcard"></i>

                            الحالة الاجتماعية

                        </label>

                        <select
                            name="status"
                            class="form-select"
                            required
                        >

                            <option value="">
                                اختر الحالة
                            </option>

                            <option value="أعزب">
                                أعزب
                            </option>

                            <option value="متزوج">
                                متزوج
                            </option>

                        </select>

                    </div>


                    <!-- Submit -->

                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                    >

                        <i class="bi bi-person-plus"></i>

                        إنشاء الحساب

                    </button>


                </form>


                <hr>


                <!-- Login Link -->

                <div class="text-center">

                    <p class="mb-2">

                        لديك حساب بالفعل؟

                    </p>

                    <a
                        href="login.php"
                        class="btn btn-outline-primary"
                    >

                        <i class="bi bi-box-arrow-in-left"></i>

                        تسجيل الدخول

                    </a>

                </div>


            </div>

        </div>

    </div>

</div>


<!-- Footer -->

<div class="footer">

    نظام إدارة الموظفين © 2026 - EYAS Media Group

</div>


</body>

</html>