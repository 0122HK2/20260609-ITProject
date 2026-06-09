<?php
// 1. セッションを開始する（ブラウザから送られたセッションIDを元に、サーバー上のデータを復元）
session_start();


// 2. アクセス数のカウント処理
if (isset($_SESSION['count'])) {
    // 2回目以降のアクセス：現在のカウントを1増やす
    $_SESSION['count']++;
} else {
    // 初めてのアクセス：1をセットする
    $_SESSION['count'] = 1;
}


// 表示用に変数に代入（エスケープ対策または型キャストを意識）
$count = (int) $_SESSION['count'];
?>


<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>セッションとクッキーを理解する</h1>
    <p>あなたは、<?= $count ?>回目の訪問です</p>
</body>

</html>