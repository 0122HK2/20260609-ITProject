<?php

session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];

?>

<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>マイページ</title>
</head>
<body>

<h1>マイページ</h1>

<p>
ようこそ、
<?= htmlspecialchars($user['username']) ?>
さん
</p>

<p>
メール:
<?= htmlspecialchars($user['email']) ?>
</p>

<hr>

<p>
<a href="userPage.php">
ユーザーページ
</a>
</p>

<p>
<a href="logout.php">
ログアウト
</a>
</p>

</body>
</html>