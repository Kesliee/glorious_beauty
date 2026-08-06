<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$messages = $pdo->query("SELECT * FROM contacts ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Messages | Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .msg-container { padding: 40px 8%; }
        .msg-card { border: 1px solid #ddd; padding: 15px; border-radius: 6px; margin-bottom: 15px; background: #fafafa; }
        body.dark-mode .msg-card { background: #222; border-color: #444; }
    </style>
</head>
<body>

<div class="msg-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1>Contact Form Submissions</h1>
        <a href="admin.php" class="btn">Back to Dashboard</a>
    </div>

    <?php if (empty($messages)): ?>
        <p>No messages received yet.</p>
    <?php else: ?>
        <?php foreach ($messages as $msg): ?>
            <div class="msg-card">
                <h4><?= htmlspecialchars($msg['fullname']) ?> (<a href="mailto:<?= htmlspecialchars($msg['email']) ?>"><?= htmlspecialchars($msg['email']) ?></a>)</h4>
                <small style="color: #888;"><?= $msg['created_at'] ?></small>
                <p style="margin-top: 10px;"><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

</body>
</html>