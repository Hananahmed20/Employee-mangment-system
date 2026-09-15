مشروع نظام إدارة الموظفين

هذا المشروع هو نظام ويب متكامل لإدارة بيانات الموظفين تم تطويره باستخدام:
- Frontend: HTML, CSS, Bootstrap
- Backend: PHP
- قاعدة البيانات: MySQL

مميزات النظام:
1. إضافة موظف جديد
2. عرض قائمة الموظفين
3. تعديل بيانات الموظفين
4. حذف الموظفين
5. البحث عن الموظفين حسب الاسم أو القسم

متطلبات التشغيل:
- خادم محلي (XAMPP, WAMP, etc.)
- PHP 7.0 أو أعلى
- MySQL 5.6 أو أعلى

خطوات التنصيب:
1. ضع ملفات المشروع في مجلد داخل htdocs (لـ XAMPP)
2. شغّل خادم Apache وMySQL من لوحة تحكم XAMPP
3. افتح متصفحك واذهب إلى http://localhost/phpmyadmin
4. أنشئ قاعدة بيانات جديدة باسم employee_management
5. استورد ملف database.sql إلى قاعدة البيانات
6. افتح المتصهل واذهب إلى http://localhost/اسم_المجلد

معلومات الدخول إلى قاعدة البيانات (يمكن تعديلها في ملف config.php):
- Host: localhost
- Database: employee_management
- Username: root
- Password: (فارغ)

 