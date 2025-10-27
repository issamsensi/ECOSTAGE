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

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_category'])) {
    $category_name = $conn->real_escape_string($_POST['category_name']);
    $abbreviation = $conn->real_escape_string($_POST['abbreviation']);

    $check_sql = "SELECT * FROM categories WHERE abreviation = '$abbreviation'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        echo "<p>Erreur: L'abbréviation existe déjà!</p>";
    } else {
        $sql = "INSERT INTO categories (nom, abreviation) VALUES ('$category_name', '$abbreviation')";

        if ($conn->query($sql) === TRUE) {
            echo "<p>Catégorie ajoutée avec succès: " . htmlspecialchars($category_name) . "</p>";
        } else {
            echo "<p>Erreur lors de l'ajout de la catégorie: " . $conn->error . "</p>";
        }
    }
}

if (isset($_GET['delete_id'])) {
    $delete_id = $conn->real_escape_string($_GET['delete_id']);
    $conn->query("DELETE FROM categories WHERE id = $delete_id");
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_category'])) {
    $category_id = $conn->real_escape_string($_POST['category_id']);
    $category_name = $conn->real_escape_string($_POST['category_name']);
    $abbreviation = $conn->real_escape_string($_POST['abbreviation']);

    $check_sql = "SELECT * FROM categories WHERE abreviation = '$abbreviation' AND id != $category_id";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        echo "<p>Erreur: L'abbréviation existe déjà pour une autre catégorie!</p>";
    } else {
        $conn->query("UPDATE categories SET nom = '$category_name', abreviation = '$abbreviation' WHERE id = $category_id");
    }
}

$result = $conn->query("SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Catégories</title>
    <link rel="stylesheet" href="cat.css">
</head>
<body>
    <div class="container">
        <h2>Ajouter une Nouvelle Catégorie</h2>
        <form action="manage_categories.php" method="post">
            <input type="text" name="category_name" placeholder="Nom de la catégorie" required>
            <input type="text" name="abbreviation" placeholder="Abréviation" required>
            <button type="submit" name="add_category">Ajouter</button>
        </form>
    </div>
    <div class="container">
        <h2>Gérer les Catégories</h2>
        <table>
            <thead>
                <tr>
                    <th>Nom de la catégorie</th>
                    <th>Abréviation</th>
                    <th>Modifier</th>
                    <th>Supprimer</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['nom']); ?></td>
                        <td><?php echo htmlspecialchars($row['abreviation']); ?></td>
                        <td>
                            <form action="manage_categories.php" method="post">
                                <input type="hidden" name="category_id" value="<?php echo $row['id']; ?>">
                                <input type="text" name="category_name" value="<?php echo htmlspecialchars($row['nom']); ?>" required>
                                <input type="text" name="abbreviation" value="<?php echo htmlspecialchars($row['abreviation']); ?>" required>
                                <button type="submit" name="edit_category">Modifier</button>
                            </form>
                        </td>
                        <td><a href="manage_categories.php?delete_id=<?php echo $row['id']; ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer?');">Supprimer</a></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>