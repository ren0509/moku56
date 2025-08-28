<?php
require 'db.php';

// ログインしていない場合は login.php にリダイレクト
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// タスク追加
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['title'])) {
    $stmt = $pdo->prepare("INSERT INTO tasks (user_id, title) VALUES (?, ?)");
    $stmt->execute([$_SESSION['user_id'], $_POST['title']]);
}

// タスク削除
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
    $stmt->execute([$_GET['delete'], $_SESSION['user_id']]);
}

// タスク取得
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$tasks = $stmt->fetchAll();
?>

<h2>ToDo リスト - <?php echo htmlspecialchars($_SESSION['username']); ?></h2>
<a href="logout.php">ログアウト</a>

<h3>タスク追加</h3>
<form method="post">
    タスク名: <input name="title" required>
    <input type="submit" value="追加">
</form>

<h3>タスク一覧</h3>
<ul>
<?php foreach ($tasks as $task): ?>
    <li>
        <?php echo htmlspecialchars($task['title']); ?>
        <a href="?delete=<?php echo $task['id']; ?>">削除</a>
    </li>
<?php endforeach; ?>
</ul>
