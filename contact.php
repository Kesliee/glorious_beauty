<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $message  = trim($_POST['message'] ?? '');

    if (!empty($fullname) && !empty($email) && !empty($message)) {
        $stmt = $pdo->prepare("INSERT INTO contacts (fullname, email, message) VALUES (?, ?, ?)");
        $stmt->execute([$fullname, $email, $message]);
        header('Location: index.php?success=1#contact');
        exit;
    }
}
header('Location: index.php');
exit;