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

if (isset($_GET['action']) && $_GET['action'] == 'getUserData') {
    if (isset($_SESSION['email'])) {
        $userEmail = $_SESSION['email'];

        $stmt = $conn->prepare("SELECT username, email FROM users WHERE email = ?");
        $stmt->bind_param("s", $userEmail);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo json_encode($result->fetch_assoc());
        } else {
            echo json_encode(["error" => "User not found"]);
        }
        $stmt->close();
    } else {
        echo json_encode(["error" => "No email in session"]);
    }
    exit();
}

if (isset($_POST['update'])) {
    if (isset($_SESSION['email'])) {
        $userEmail = $_SESSION['email'];

        $newUsername = $_POST['new_username'];
        $newEmail = $_POST['new_email'];
        $oldPassword = $_POST['old_password'];
        $newPassword = $_POST['new_password'];

        $stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
        $stmt->bind_param("s", $userEmail);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if (password_verify($oldPassword, $row['password'])) {
                $updateSql = "UPDATE users SET ";
                $params = [];
                $types = '';

                if (!empty($newUsername)) {
                    $updateSql .= "username = ?, ";
                    $params[] = $newUsername;
                    $types .= 's';
                }

                if (!empty($newEmail)) {
                    $updateSql .= "email = ?, ";
                    $params[] = $newEmail;
                    $types .= 's';
                }

                if (!empty($newPassword)) {
                    $hashedNewPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                    $updateSql .= "password = ?, ";
                    $params[] = $hashedNewPassword;
                    $types .= 's';
                }

                $updateSql = rtrim($updateSql, ', ') . " WHERE email = ?";
                $params[] = $userEmail;
                $types .= 's';

                $stmt = $conn->prepare($updateSql);
                $stmt->bind_param($types, ...$params);

                if ($stmt->execute()) {
                    if (!empty($newEmail)) {
                        $_SESSION['email'] = $newEmail;
                    }
                    header("Location: account.php");
                    exit();
                } else {
                    echo "Erreur: " . $stmt->error;
                }
                $stmt->close();
            } else {
                echo "Ancien mot de passe incorrect.";
            }
        } else {
            echo "Utilisateur non trouvé.";
        }
    } else {
        echo "No email in session";
    }
}
$conn->close();
?>