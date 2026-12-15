<?php
date_default_timezone_set('Asia/Tokyo'); // 日本時間にする

// 1. フォームから送られてきた値を受け取る
$name    = $_POST['name'];
$season  = $_POST['season'];
$comment = $_POST['comment'];
$date    = date('Y-m-d H:i');

// 2. 1行分のデータにする(項目の間はタブで区切る。改行は消しておく)
$comment = str_replace(["\r", "\n", "\t"], ' ', $comment);
$line = $date . "\t" . $name . "\t" . $season . "\t" . $comment . "\n";

// 3. data.txt の最後に追記する(ファイルがなければ自動で作られる)
file_put_contents('data.txt', $line, FILE_APPEND | LOCK_EX);
?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <title>送信完了</title>
</head>

<body>
  <h1>回答ありがとうございました！</h1>
  <p><a href="index.php">入力画面へ戻る</a></p>
  <p><a href="read.php">みんなの回答を見る</a></p>
</body>

</html>