<?php
include 'connexion_db.php'; 
include 'header.php';

$sql = "SELECT * FROM produits";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<link rel="stylesheet" href="style.css">
<meta charset="UTF-8">
<title>Nos Produits</title>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f5f5f5;
        color: #333;
    }
    .container {
        max-width: 1100px;
        margin: auto;
        padding: 20px;
    }
    h1 {
        text-align: center;
        margin-bottom: 30px;
        color: #24887b;
    }
    .produits {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
    }
    .card {
        background: #fff;
        border: 1.5px solid #24887b;
        border-radius: 12px;
        overflow: hidden;
        text-align: center;
        padding: 15px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.2);
    }
    .card img {
        max-width: 100%;
        height: 160px;
        object-fit: cover;
        border-radius: 8px;
    }
    .info {
        margin-top: 10px;
    }
    .info h3 {
        margin: 10px 0 5px;
        color: #24887b;
    }
    .info p {
        margin: 5px 0;
        font-weight: bold;
        color: #444;
    }
    .btns {
        margin-top: 10px;
        display: flex;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .btn {
        padding: 7px 14px;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        cursor: pointer;
    }
    .acheter-btn {
        background-color: #24887b;
        color: white;
    }
    .annuler {
        background-color: #777;
        color: white;
    }
    @media (max-width: 600px) {
        .card img {
            height: 120px;
        }
        .btn {
            font-size: 0.85em;
            padding: 6px 10px;
        }
    }
    
    /* ستايل النافذة المنبثقة للإلغاء */
    .popup-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.6);
        z-index: 2000;
        justify-content: center;
        align-items: center;
    }
    .popup-content {
        background: white;
        padding: 25px;
        border-radius: 12px;
        max-width: 350px;
        width: 90%;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }
    .popup-buttons {
        margin-top: 20px;
        display: flex;
        justify-content: center;
        gap: 10px;
    }
</style>
</head>
<body>

<div class="container">
    <h1>🛍️ Our Product</h1>
    <div class="produits">
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="card">
                <img src="images/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['nom']) ?>">
                <div class="info">
                    <h3><?= htmlspecialchars($row['nom']) ?></h3>
                    <p><?= htmlspecialchars($row['prix']) ?> DA</p>
                    <div class="btns">
                        <button class="btn acheter-btn">🛒 شراء</button>
                        <button class="btn annuler">❌ إلغاء</button>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- ✅ نافذة منبثقة لطلب معلومات العميل -->
<div id="popup-form" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background-color:rgba(0,0,0,0.6); z-index:2000;">
  <div style="background:white; padding:20px; max-width:400px; margin:100px auto; border-radius:10px; position:relative;">
    <h3>معلومات الشراء</h3>
    <form method="POST" action="enregistrer_commande.php">
      <input type="hidden" id="product_name" name="product_name">
      <label>الاسم الكامل:</label><br>
      <input type="text" name="nom_client" required><br><br>
      <label>رقم الهاتف:</label><br>
      <input type="text" name="telephone" required><br><br>
      <button type="submit" class="btn acheter-btn">تأكيد الطلب</button>
      <button type="button" class="btn annuler" onclick="closePopup()">إلغاء</button>
    </form>
  </div>
</div>

<!-- نافذة الإلغاء المنبثقة الجديدة -->
<div id="cancel-popup" class="popup-overlay">
    <div class="popup-content">
        <h3>تم إلغاء الشراء!</h3>
        <p>لن يتم تنفيذ عملية الشراء</p>
        <div class="popup-buttons">
            <button class="btn acheter-btn" onclick="closeCancelPopup()">موافق</button>
        </div>
    </div>
</div>

<script>
    // عند الضغط على "شراء"
    const acheterButtons = document.querySelectorAll('.acheter-btn');
    acheterButtons.forEach(button => {
        button.addEventListener('click', function () {
            const card = this.closest('.card');
            const productName = card.querySelector('h3').textContent;
            document.getElementById('product_name').value = productName;
            document.getElementById('popup-form').style.display = 'block';
        });
    });

    function closePopup() {
        document.getElementById('popup-form').style.display = 'none';
    }
    
    function closeCancelPopup() {
        document.getElementById('cancel-popup').style.display = 'none';
    }

    // زر "إلغاء" العادي (في البطاقات)
    const annulerButtons = document.querySelectorAll('.annuler');
    annulerButtons.forEach(button => {
        button.addEventListener('click', () => {
            document.getElementById('cancel-popup').style.display = 'flex';
        });
    });
</script>

</body>
</html>