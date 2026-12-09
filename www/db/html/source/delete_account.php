<?php
    session_start();
    require(__DIR__ . '/../../../config/database.php');

    header('Content-Type: application/json');

    if (!isset($_SESSION['user_id'])) {
        echo json_encode(["status" => "error"]);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // Vérification du mot de passe
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();

        if (password_verify($_POST['passwordT'], $user['password'])) {

            // Vérification des commandes en cours
            $checkOrders = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE id_users = ? AND statu > 0");
            $checkOrders->execute([$_SESSION['user_id']]);
            $ordersCount = $checkOrders->fetchColumn();

            if ($ordersCount > 0) {
                echo json_encode(["status" => "ordersStatu"]);
                exit;
            }

            // Suppression du compte
            $delete = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $delete->execute([$_SESSION['user_id']]);

            session_destroy();

            echo json_encode(["status" => "success"]);
        } else {
            echo json_encode(["status" => "error"]);
        }

        exit;
    }

    echo json_encode(["status" => "error"]);
    exit;
?>