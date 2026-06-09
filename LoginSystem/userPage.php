<?php

session_start();

/*
|--------------------------------------------------------------------------
| ログインチェック
|--------------------------------------------------------------------------
*/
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
    <title>ユーザーページ</title>
</head>
<body>

<h1>ユーザーページ</h1>

<p>
こんにちは、
<?= htmlspecialchars($user['username']) ?>
さん
</p>

<p>
このページはログイン中のユーザーのみ閲覧できます。
</p>

<hr>

<p>
<a href="mypage.php">マイページへ戻る</a>
</p>

<p>
<a href="logout.php">ログアウト</a>
</p>

</body>
</html>