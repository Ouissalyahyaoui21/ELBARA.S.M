<?php
include 'connexion_db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_commande'])) {
    $id = $_POST['id_commande'];
    $nom = $_POST['nom_client'];
    $tel = $_POST['telephone'];

    // حذف الطلب من قاعدة البيانات
    $sql = "DELETE FROM commandes WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// إعادة التوجيه مع إعادة إرسال الاسم والهاتف لعرض القائمة من جديد
echo "<form id='rediriger' method='POST' action='voir_achats.php'>
        <input type='hidden' name='nom_client' value='".htmlspecialchars($nom)."'>
        <input type='hidden' name='telephone' value='".htmlspecialchars($tel)."'>
      </form>
      <script>document.getElementById('rediriger').submit();</script>";
?>
