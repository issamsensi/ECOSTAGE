<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ecostage";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Échec de la connexion: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECO STAGE</title>
    <link rel="stylesheet" href="stag.css">
</head>
<body>
    <header>
        <div class="top-bar">
            <div class="menu-icon">
                <img src="images/menu.png" alt="Menu Icon" onclick="toggleMenu()" id="me">
            </div>
            <div class="logo">
                <img src="images/20240816_143739.png" alt="stage eco Logo" id="logo">
            </div>
            <div class="account-icon">
                <img src="images/user.png" alt="Account Icon" onclick="toggleAccountMenu()" id="me">
            </div>
        </div>
        <div class="search-bar">
            <form method="GET" action="">
                <input type="text" name="search" placeholder="recherche sur les catalogues" id="searchInput" onkeyup="searchProducts()">
            </form>
            <div id="searchResults"></div>
        </div>
    </header>

    <div id="side-menu" class="side-menu">
        <a href="javascript:void(0)" class="closebtn" onclick="closeMenu()" id="cancel">&times;</a>
        <a href=""><div class="mini"><img src="images/about.png" alt="about us" id="men">About Us</div></a>
        <a href="#"><div class="mini"><img src="images/home.png" alt="home" id="men">Home</div></a>
        <a href="https://wa.me/+212658987985"><div class="mini"><img src="images/contact.png" alt="contact us" id="men">Contact Us</div></a>

        <?php
        $categoriesResult = $conn->query("SELECT * FROM categories");
        if ($categoriesResult->num_rows > 0) {
            while ($category = $categoriesResult->fetch_assoc()) {
                $categoryName = htmlspecialchars($category['nom']);
                $categoryAbbr = htmlspecialchars($category['abreviation']);
                echo '<a href="#' . $categoryAbbr . '"><div class="mini">' . $categoryName . '</div></a>';
            }
        }
        ?>
    </div>

    <div id="account-menu" class="side-menu">
        <a href="javascript:void(0)" class="closebtn" onclick="closeAccountMenu()">&times;</a>
        <a><?php
                if(isset($_SESSION) && !empty($_SESSION)){
                    $email = $_SESSION['email'];
                    $sqlname = "SELECT username FROM users WHERE email = '$email'";
                    $name = $conn->query($sqlname);

                    if ($name->num_rows > 0) {
                        $row = $name->fetch_assoc();
                        $username = $row['username'];
                        
                        echo '<a href="account/account.php">' . htmlspecialchars($username) . '</a>';
                    }
                } 
                else {
                    echo '<a href="login/login.html">LOGIN</a>';
                }
        ?></a>
        <?php
            if(isset($_SESSION) && !empty($_SESSION)){
                $emaill = $_SESSION['email'];
                $sqlad = "SELECT resp FROM users WHERE email = '$emaill'";
                $admin = $conn->query($sqlad);
                if ($admin->num_rows > 0){
                    $row = $admin->fetch_assoc();
                    $respon = $row['resp'];
                    if($respon === "admin"){
                        echo '<a href="admin/admin.html">admin</a>';
                    }
                    else{
                        echo '<a href="account/account.php">user</a>';
                    }
                }
                else{
                    echo 'pas de compte';
                }

            }
        ?>
        <a name="logout" href="login/login.html" >LOGOUT</a>
    </div>

    <main>

    <?php

        $categoriesResult = $conn->query("SELECT * FROM categories");

        if ($categoriesResult->num_rows > 0) {
            while ($category = $categoriesResult->fetch_assoc()) {
                $categoryName = htmlspecialchars($category['nom']);
                $categoryAbbr = htmlspecialchars($category['abreviation']);
                
                echo '<div class="page-title" id="' . $categoryAbbr . '"><h1>' . $categoryName . '</h1></div>';
                echo '<section class="product-grid">';
                
                $productsResult = $conn->query("SELECT * FROM products WHERE category = '$categoryAbbr'");
                
                if ($productsResult->num_rows > 0) {
                    while ($product = $productsResult->fetch_assoc()) {
                        echo '<a class="deco" href="produit/produit.php?id=' . htmlspecialchars($product['id']) . '">';
                        echo '<div class="product-card">';
                        echo '<img src="' . htmlspecialchars($product['image']) . '" alt="' . htmlspecialchars($product['name']) . '">';
                        echo '<h3>' . htmlspecialchars($product['name']) . '</h3>';
                        echo '<p class="price">' . htmlspecialchars($product['price']) . ' DH</p>';
                        echo '<p class="stock">En Stock</p>';
                        echo '<button>Ajouter au panier</button>';
                        echo '</div>';
                        echo '</a>';
                    }
                } else {
                    echo "<p>Aucun produit trouvé pour cette catégorie.</p>";
                }
                echo '</section>';
            }
        } else {
            echo "<p>Aucune catégorie trouvée</p>";
        }

        $conn->close();
        ?>
    </main>

    <footer>
        <div class="footer-section">
            <h3>STAGE ECO</h3>
            <p>BORJ MOULAY OMAR , HAMRIA , MEKNES</p>
            <p>Contact: <a href="tel:+0658987985">06 58 98 79 85</a></p>
        </div>
        <div class="footer-section">
            <h3>ECO STAGE</h3>
            <ul>
                <li><a href="#">PHONES</a></li>
                <li><a href="#">LAPTOPS</a></li>
                <li><a href="#">GAMES</a></li>
                <li><a href="#">ACCESSOIRES</a></li>
            </ul>
        </div>
    </footer>

    <script src="stage.js"></script>
</body>
</html>