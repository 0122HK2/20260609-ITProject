<?php

require_once 'userModel.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $result = UserModel::register(
        $_POST['username'],
        $_POST['email'],
        $_POST['password']
    );

    $message = $result['message'];
}

?>

<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>新規登録</title>
</head>
<body>

<h1>新規登録</h1>

<p><?= htmlspecialchars($message) ?></p>

<form method="post">

    <p>
        ユーザー名<br>
        <input type="text" name="username">
    </p>

    <p>
        メールアドレス<br>
        <input type="email" name="email">
    </p>

    <p>
        パスワード<br>
        <input type="password" name="password">
    </p>

    <button type="submit">
        登録
    </button>

</form>

<hr>

<a href="login.php">ログインへ</a>

</body>
</html>