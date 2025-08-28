<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->execute([$username, $password]);
    echo "登録完了!";
}
?>

<form method="post">
    ユーザー名: <input name="username"><br>
    パスワード: <input type="password" name="password"><br>
    <input type="submit" value="登録">
</form>
