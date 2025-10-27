<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ecostage";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Échec de la connexion: " . $conn->connect_error);
}

$productName = $conn->real_escape_string($_POST['product-name']);
$productDescription = $conn->real_escape_string($_POST['product-description']);
$productPrice = $conn->real_escape_string($_POST['product-price']);
$productCategory = $conn->real_escape_string($_POST['category']);

$productImage = "";
if (isset($_FILES['product-image']) && $_FILES['product-image']['error'] == 0) {

    $imagePath = "uploads/" . basename($_FILES["product-image"]["name"]);
    if (move_uploaded_file($_FILES["product-image"]["tmp_name"], $imagePath)) {
        $productImage = $conn->real_escape_string($imagePath);
    } else {
        die("Erreur lors du téléchargement de l'image.");
    }
} elseif (!empty($_POST['product-image-url'])) {
    $productImage = $conn->real_escape_string($_POST['product-image-url']);
}

$sql = "INSERT INTO products (name, description, price, category, image)
VALUES ('$productName', '$productDescription', '$productPrice', '$productCategory', '$productImage')";

if ($conn->query($sql) === TRUE) {
    header("Location: display_products.php");
} else {
    echo "Erreur: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>