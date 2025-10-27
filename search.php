<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Results</title>
    <link rel="stylesheet" href="search.css">
</head>
<body>
    <div class="container">
        <?php
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "ecostage";
        
        $conn = new mysqli($servername, $username, $password, $dbname);
        
        if ($conn->connect_error) {
            die("Échec de la connexion: " . $conn->connect_error);
        }
        
        if (isset($_GET['search'])) {
            $searchQuery = $conn->real_escape_string($_GET['search']);
            $sql = "SELECT * FROM products WHERE name LIKE '%$searchQuery%' OR description LIKE '%$searchQuery%'";
            $result = $conn->query($sql);
        
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<a class="deco" href="produit/produit.php?id=' . $row['id'] . '">';
                    echo '<div class="search-item">';
                    echo '<img src="' . $row['image'] . '" alt="' . $row['name'] . '">';
                    echo '<h3>' . $row['name'] . '</h3>';
                    echo '<p class="price">' . $row['price'] . ' DH</p>';
                    echo '</div>';
                    echo '</a>';
                }
            } else {
                echo "<p>No results found</p>";
            }
        }
        $conn->close();
        ?>
    </div>
</body>
</html>
