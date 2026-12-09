<?php
    $host = "HOTE DB";
    $dbname = "NOM DB";
    $user = "NOM UTILISATEUR";
    $pass = "MOT DE PASSE";

    try {
        $pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    } catch (PDOException $e) {
        header("Location: error/500.html");
        die;
    }
?>