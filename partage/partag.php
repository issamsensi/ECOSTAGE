<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ecostage";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Échec de la connexion à la base de données: " . $conn->connect_error);
}

$sql = "SELECT * FROM categories";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Téléchargement du Produit</title>
    <link rel="stylesheet" href="partag.css">
</head>
<body>
    <header>
        <h1>Partager un Nouveau Produit</h1>
    </header>

    <main>
        <div class="form-container">
            <form id="product-form" action="partage.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="product-name">Nom du Produit :</label>
                    <input type="text" id="product-name" name="product-name" required>
                </div>
                <div class="form-group">
                    <label for="product-description">Description du Produit :</label>
                    <textarea id="product-description" name="product-description" rows="5" required></textarea>
                </div>
                <div class="form-group">
                    <label for="product-price">Prix :</label>
                    <input type="number" id="product-price" name="product-price" min="0" required>
                </div>
                <div class="form-group">
                    <label for="category">Catégorie :</label>
                    <select id="category" name="category" required>
                        <?php 
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='" . htmlspecialchars($row['abreviation']) . "'>" . htmlspecialchars($row['nom']) . "</option>";
                            }
                        } else {
                            echo "<option value=''>Aucune catégorie trouvée</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="product-image">Télécharger l'image du produit :</label>
                    <input type="file" id="product-image" name="product-image" accept="image/*">
                </div>
                <div class="form-group">
                    <label for="product-image-url">Ou insérer le lien de l'image :</label>
                    <input type="url" id="product-image-url" name="product-image-url">
                </div>
                <button type="submit" class="submit-button">Télécharger le Produit</button>
            </form>
        </div>
    </main>

    <footer>
        <p>Tous droits réservés &copy; 2024</p>
    </footer>

    <script src="partage.js"></script>
</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['product-name']);
    $description = $conn->real_escape_string($_POST['product-description']);
    $price = $conn->real_escape_string($_POST['product-price']);
    $category_abbreviation = $conn->real_escape_string($_POST['category']);
    
    if (!empty($_FILES['product-image']['name'])) {
        $image_path = 'uploads/' . basename($_FILES['product-image']['name']);
        if (move_uploaded_file($_FILES['product-image']['tmp_name'], $image_path)) {
            $image_url = $image_path;
        } else {
            die("Erreur lors du téléchargement de l'image.");
        }
    } else {
        $image_url = $conn->real_escape_string($_POST['product-image-url']);
    }

    $sql = "INSERT INTO products (name, description, price, category, image) VALUES ('$name', '$description', '$price', '$category_abbreviation', '$image_url')";

    if ($conn->query($sql) === TRUE) {
        echo "Produit ajouté avec succès!";
        header("Location: display_products.php");
        exit;
    } else {
        echo "Erreur lors de l'ajout du produit: " . $conn->error;
    }
}
?>