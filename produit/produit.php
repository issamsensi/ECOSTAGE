<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Présentation du Produit</title>
    <link rel="stylesheet" href="produit.css">
</head>
<body>


    <main>
        <?php
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "ecostage";

        $conn = new mysqli($servername, $username, $password, $dbname);

        if ($conn->connect_error) {
            die("Échec de la connexion: " . $conn->connect_error);
        }

        if (isset($_GET['id'])) {
            $productId = intval($_GET['id']); 

 
            $sql = "SELECT * FROM products WHERE id = $productId";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                echo '<div class="product-container">';
                echo '<div class="product-image">';
                echo '<img src="../' . htmlspecialchars($row["image"]) . '" alt="">';
                echo '<img src="' . htmlspecialchars($row["image"]) . '" alt="">';
                echo '</div>';
                echo '<div class="product-details">';
                echo '<h2>' . htmlspecialchars($row["name"]) . '</h2>';
                echo '<p class="product-description">' . htmlspecialchars($row["description"]) . '</p>';
                echo '<p class="product-price">Prix: ' . htmlspecialchars($row["price"]) . ' MAD</p>';
                echo '<button class="buy-button">Acheter Maintenant</button>';
                echo '</div>';
                echo '</div>';
            } else {
                echo "<p>Produit non trouvé.</p>";
            }
        } else {
            echo "<p>Aucun produit spécifié.</p>";
        }

        
        $conn->close();
        ?>
    </main>

    <footer>
        <p>Tous droits réservés &copy; 2024</p>
    </footer>

    <script src="produit.js"></script>
</body>
</html>