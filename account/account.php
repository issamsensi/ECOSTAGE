<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ecostage";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Compte</title>
    <link rel="stylesheet" href="accountt.css">
</head>
<body>

    <div class="container">
        <h2>Mon Compte</h2>
        <div id="account-info">
            <p><strong>Nom d'utilisateur:</strong> <span id="username"><?php
                     if(isset($_SESSION) && !empty($_SESSION)){
                        $email = $_SESSION['email'];
                        $sqlname = "SELECT username FROM users WHERE email = '$email'";
                        $name = $conn->query($sqlname);
                        $row = $name->fetch_assoc();
                        $username = $row['username'];
                        echo $username; 
                     }else{
                        echo "";
                     }
            ?></span></p>
            <p><strong>Email:</strong> <span id="email"><?php if(isset($_SESSION) && !empty($_SESSION)){echo $email;}else{echo "";} ?></span></p>
            <button id="edit-button">Modifier les informations</button>
            <a id="fd" href="../login/login.html">
            <button id="logout-button" name="logout">quitter le compte</button>
            </a>
        </div>
        
        <div id="edit-form" style="display: none;">
            <form action="modification.php" method="POST">
                <label for="new-username">Nom d'utilisateur:</label>
                <input type="text" name="new_username" id="new-username">
                
                <label for="new-email">Email:</label>
                <input type="email" name="new_email" id="new-email">
                
                <label for="old-password">Ancien mot de passe:</label>
                <input type="password" name="old_password" id="old-password" required>
                
                <label for="new-password">Nouveau mot de passe:</label>
                <input type="password" name="new_password" id="new-password">
                
                <button type="submit" name="update">Mettre à jour</button>
            </form>
        </div>
    </div>

    <script src="accountt.js"></script>
</body>
</html>