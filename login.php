<?php

session_start();

include "db.php";

$message = "";

if (isset($_GET["registered"])) {
    $message = "تم إنشاء الحساب بنجاح، يمكنك تسجيل الدخول الآن.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($email) || empty($password)) {

        $message = "يرجى إدخال البريد الإلكتروني وكلمة المرور.";

    } else {

        $stmt = $conn->prepare(
            "SELECT id, name, email, password, role
             FROM employees
             WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows == 1) {

            $employee = $result->fetch_assoc();

            if (password_verify($password, $employee["password"])) {

                $_SESSION["user_id"] = $employee["id"];
                $_SESSION["name"] = $employee["name"];
                $_SESSION["email"] = $employee["email"];
                $_SESSION["role"] = $employee["role"];

                header("Location: dashboard.php");
                exit;

            } else {
                $message = "البريد الإلكتروني أو كلمة المرور غير صحيحة.";
            }

        } else {
            $message = "البريد الإلكتروني أو كلمة المرور غير صحيحة.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>تسجيل الدخول - نظام إدارة الموظفين</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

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

        .login-container {
            max-width: 450px;
            margin: 60px auto;
        }

        .card {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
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

    <h1>
        <i class="bi bi-people-fill"></i>
        نظام إدارة الموظفين
    </h1>

    <p class="mb-0">
        EYAS Media Group
    </p>

</div>


<div class="container">

    <div class="login-container">

        <div class="card">

            <div class="card-header text-center py-3">

                <h4 class="mb-0">
                    <i class="bi bi-box-arrow-in-left"></i>
                    تسجيل الدخول
                </h4>

            </div>

            <div class="card-body p-4">

                <?php if ($message != ""): ?>

                    <div class="alert alert-warning text-center">

                        <i class="bi bi-exclamation-triangle"></i>

                        <?php echo htmlspecialchars($message); ?>

                    </div>

                <?php endif; ?>


                <form method="POST">

                    <div class="mb-3">

                        <label class="form-label">
                            <i class="bi bi-envelope"></i>
                            البريد الإلكتروني
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="أدخل البريد الإلكتروني"
                            required
                        >

                    </div>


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
                            required
                        >

                    </div>


                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                    >

                        <i class="bi bi-box-arrow-in-right"></i>

                        تسجيل الدخول

                    </button>

                </form>


                <hr>


                <div class="text-center">

                    <p class="mb-2">
                        ليس لديك حساب؟
                    </p>

                    <a
                        href="register.php"
                        class="btn btn-outline-primary"
                    >

                        <i class="bi bi-person-plus"></i>

                        إنشاء حساب جديد

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>


<div class="footer">

    نظام إدارة الموظفين © 2026

</div>


</body>
</html>