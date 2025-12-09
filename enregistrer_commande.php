<?php
// نبدأ بتضمين ملف الاتصال بقاعدة البيانات
include 'connexion_db.php';

// نُعرّف متغير لتتبع نجاح العملية
$success = false;

// نتحقق إذا تم إرسال البيانات عبر طريقة POST (أي عند الضغط على زر الإرسال)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // نحصل على اسم العميل من النموذج
    $nom = $_POST['nom_client'];
    // نحصل على رقم الهاتف من النموذج
    $tel = $_POST['telephone'];
    // نحصل على اسم المنتج من النموذج
    $produit = $_POST['product_name'];

    // نكتب استعلام SQL لإدخال البيانات في جدول "commandes"
    $sql = "INSERT INTO commandes (nom_client, telephone, produit) VALUES (?, ?, ?)";
    // نحضّر الاستعلام لحمايته من هجمات SQL injection
    $stmt = $conn->prepare($sql);
    // نربط القيم المدخلة بالاستعلام (ثلاث سلاسل نصية)
    $stmt->bind_param("sss", $nom, $tel, $produit);
    // ننفذ الاستعلام
    $stmt->execute();

    // نغير قيمة النجاح إلى true لأن العملية تمت بنجاح
    $success = true;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"> <!-- تحديد الترميز ليدعم اللغة العربية وغيرها -->
    <title>تأكيد الطلب</title> <!-- عنوان الصفحة في شريط المتصفح -->
    <link rel="stylesheet" href="style.css"> <!-- ربط بملف CSS خارجي -->
    <style>
        /* تنسيق عام للصفحة */
        body {
            font-family: 'Segoe UI', sans-serif; /* نوع الخط */
            background-color: #f0f0f0; /* لون خلفية الصفحة */
            text-align: center; /* محاذاة النصوص للوسط */
            padding-top: 100px; /* مسافة علوية */
        }

        /* تنسيق نافذة النجاح */
        .popup-success {
            display: inline-block; /* عرض العنصر بشكل مدمج مع كتلته */
            background-color: #24887b; /* خلفية خضراء مائلة للأزرق */
            color: white; /* لون النص أبيض */
            padding: 15px 30px; /* مسافة داخلية */
            border-radius: 10px; /* حواف دائرية */
            font-size: 18px; /* حجم الخط */
            font-weight: bold; /* جعل الخط عريض */
            box-shadow: 0 6px 12px rgba(0,0,0,0.2); /* ظل خارجي للصندوق */
            animation: fadeInOut 3s ease forwards; /* تطبيق حركة الظهور والاختفاء */
        }

        /* تعريف حركة الظهور والاختفاء */
        @keyframes fadeInOut {
            0% { opacity: 0; transform: translateY(-20px); } /* بداية: شفاف وأعلى */
            10% { opacity: 1; transform: translateY(0); } /* ظهور تدريجي */
            90% { opacity: 1; } /* يبقى ظاهرًا لبعض الوقت */
            100% { opacity: 0; transform: translateY(-20px); } /* ثم يختفي مجددًا */
        }
    </style>
</head>
<body>

<?php if ($success): ?>
    <!-- إذا تمت العملية بنجاح نعرض رسالة -->
    <div class="popup-success">✅ تم تسجيل طلبك بنجاح!</div>

    <script>
        // نعيد توجيه المستخدم بعد 3 ثواني إلى صفحة المنتجات
        setTimeout(function () {
            window.location.href = 'produits.php';
        }, 3000);
    </script>
<?php else: ?>
    <!-- إذا فشلت العملية نعرض رسالة خطأ -->
    <p>حدث خطأ أثناء معالجة الطلب.</p>
<?php endif; ?>

</body>
</html>
