<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin</title>
    
    <style>
   header 
   {
     height: 100%;
     width: 100%;
     background-color:#24887b;
     color: #000;
   }
   header h1
   {
    text-align:center;
    color:black;
   }
   nav a 
   {
    color: #f3de43;
    font-weight: bold;
    text-decoration: none;
    transform: translate(-400px,50px);
    letter-spacing:normal;
    word-spacing: 5%;
    text-align:center;
   }
   img {
    width: 20%;
    height: 50%; 
    border-radius: 100px;
    display:inlign-block;

    }
       nav span {
    margin-left:450px;
    transform: translate(-200px,40px); 
    text-align:center;
    background-color:white;
}
.banner
{
    display:inline-block;
}
   




    </style>
</head>
<body>
<header>
        <img src="images/photo.jpg" alt="AlBaraa Market" class="banner">
        <h1>Welcome to your home El Bara Supermarket</h1>
        <nav> 
            <span><a href="add_product.php">Add Products</a></span> <br> <br>
             <span><a href="produits.php" style="color: crimson;">View Products</a></span> <br> <br>
             <span><a href="commandes.php">Product List</a></span> <br> <br>
             <span><a href="index.html" style="color: crimson;">home</a></span> <br> <br>
             <span><a href="login.php">login</a></span> <br> <br>
             <span><a href="logout.php" style="color: crimson;">logout</a></span> 
             <header>
        </nav>
</header>
</body>
</html>