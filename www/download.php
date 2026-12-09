<?php
    session_start();
    require_once 'config/database.php';

    if (!isset($_SESSION['user_id'])) {
        header("Location: error/403.html");
        exit;
    }

    $userId = $_SESSION['user_id'];

    $stmt = $pdo->prepare("
        SELECT o.id_cmds, o.filename
        FROM orders o
        WHERE o.id_users = :user_id
        ORDER BY o.id_cmds DESC
        LIMIT 1
    ");

    $stmt->execute([
        'user_id' => $userId
    ]);

    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order || empty($order['filename'])) {
        header("Location: error/404.html");
        exit;
    }

    $filename = basename($order['filename']);
    $filePath = __DIR__ . '/../archives/' . $filename;

    if (!file_exists($filePath)) {
        header("Location: error/404.html");
        exit;
    }

    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($filePath));

    readfile($filePath);
    exit;
?>
