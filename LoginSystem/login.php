<?php

session_start();

require_once 'userModel.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user = UserModel::authenticate(
        $_POST['email'],
        $_POST['password']
    );

    if ($user) {

        $_SESSION['user'] = $user;

        header('Location: mypage.php');
        exit;
    }

    $message = 'メールアドレスまたはパスワードが違います';
}

?>

<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>ログイン</title>
</head>
<body>

<h1>ログイン</h1>

<p><?= htmlspecialchars($message) ?></p>

<form method="post">

    <p>
        メールアドレス<br>
        <input type="email" name="email">
    </p>

    <p>
        パスワード<br>
        <input type="password" name="password">
    </p>

    <button type="submit">
        ログイン
    </button>

</form>

<hr>

<a href="signup.php">新規登録</a>

</body>
</html>