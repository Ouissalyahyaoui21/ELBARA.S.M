<?php
session_start();
session_destroy(); // حذف الجلسة
header("Location: login.php"); // العودة لصفحة الدخول
exit();
