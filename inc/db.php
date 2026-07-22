<?php
// DB接続情報
$host = 'localhost';
$user = 'root';
$pass = 'Sample pass';
$dbname = 'Sample dbname';

try {
    // まずDBなしで接続
    $pdo = new PDO("mysql:host={$host};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // データベースが無ければ作成
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    
    // 作成したDBを選択
    $pdo->exec("USE `{$dbname}`");

    // usersテーブルが無ければ作成
    $createTableSql = "
    CREATE TABLE IF NOT EXISTS `users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(50) NOT NULL UNIQUE,
        `password` VARCHAR(255) NOT NULL,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";
    $pdo->exec($createTableSql);

    // 初期ユーザー（admin / admin123）が存在しなければ作成 ※脆弱性になるため公開用ツールを作成するときは削除する
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM `users` WHERE `username` = 'admin'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $hashPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $insertStmt = $pdo->prepare("INSERT INTO `users` (`username`, `password`) VALUES ('admin', :password)");
        $insertStmt->execute([':password' => $hashPassword]);
    }

} catch (PDOException $e) {
    die("データベース接続エラー: " . $e->getMessage());
}