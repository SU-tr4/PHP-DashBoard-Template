<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ログインしていない場合はログイン画面にリダイレクト
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyTooL - ダッシュボード</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="app-header">
        <h1>MyTooL</h1>
        <div class="user-info">
            ログイン中: <?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?> さん
            <a href="logout.php">ログアウト</a>
        </div>
    </header>
    <div class="app-wrapper">