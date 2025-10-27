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

if (isset($_GET['id'])) {
    $product_id = $conn->real_escape_string($_GET['id']);
    
    $sql = "SELECT * FROM products WHERE id = $product_id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    } else {
        die("Produit introuvable!");
    }
} else {
    die("ID du produit manquant!");
}

$sql_categories = "SELECT * FROM categories";
$result_categories = $conn->query($sql_categories);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['product-name']);
    $description = $conn->real_escape_string($_POST['product-description']);
    $price = $conn->real_escape_string($_POST['product-price']);
    $category_abbreviation = $conn->real_escape_string($_POST['category']);
    $image_url = $conn->real_escape_string($_POST['product-image-url']);

    $update_sql = "UPDATE products SET name='$name', description='$description', price='$price', category='$category_abbreviation', image='$image_url' WHERE id=$product_id";

    if ($conn->query($update_sql) === TRUE) {
        echo "Produit mis à jour avec succès!";
        header("Location: display_products.php");
        exit;
    } else {
        echo "Erreur lors de la mise à jour du produit: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le Produit</title>
    <link rel="stylesheet" href="editt.css">
</head>
<body>
    <header>
        <h1>Modifier le Produit</h1>
    </header>

    <main>
        <div class="form-container">
            <form id="edit-form" action="edit.php?id=<?php echo $product_id; ?>" method="post">
                <div class="form-group">
                    <label for="product-name">Nom du Produit :</label>
                    <input type="text" id="product-name" name="product-name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="product-description">Description du Produit :</label>
                    <textarea id="product-description" name="product-description" rows="5" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="product-price">Prix :</label>
                    <input type="number" id="product-price" name="product-price" min="0" value="<?php echo htmlspecialchars($product['price']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="category">Catégorie :</label>
                    <select id="category" name="category" required>
                        <?php 
                        if ($result_categories->num_rows > 0) {
                            while ($row = $result_categories->fetch_assoc()) {
                                $selected = ($row['abreviation'] == $product['category']) ? 'selected' : '';
                                echo "<option value='" . htmlspecialchars($row['abreviation']) . "' $selected>" . htmlspecialchars($row['nom']) . "</option>";
                            }
                        } else {
                            echo "<option value=''>Aucune catégorie trouvée</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="product-image-url">Lien de l'image du Produit :</label>
                    <input type="text" id="product-image-url" name="product-image-url" value="<?php echo htmlspecialchars($product['image']); ?>">
                </div>
                <button type="submit" class="submit-button">Mettre à jour le Produit</button>
            </form>
        </div>
    </main>

    <footer>
        <p>Tous droits réservés &copy; 2024</p>
    </footer>
</body>
</html>