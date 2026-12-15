<?php
// 1. data.txt を1行ずつ読み込む(まだファイルがなければ空にする)
$lines = file_exists('data.txt') ? file('data.txt', FILE_IGNORE_NEW_LINES) : [];

// 画面に安全に表示するための関数(タグが入力されても動かないようにする)
function h($str)
{
  return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>みんなの回答</title>
  <style>
    body {
      font-family: sans-serif;
      max-width: 640px;
      margin: 40px auto;
      padding: 0 16px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th,
    td {
      border: 1px solid #ccc;
      padding: 8px;
      text-align: left;
    }

    th {
      background: #f0f0f0;
    }
  </style>
</head>

<body>
  <h1>みんなの回答</h1>

  <table>
    <tr>
      <th>日時</th>
      <th>名前</th>
      <th>好きな季節</th>
      <th>ひとこと</th>
    </tr>
    <?php foreach ($lines as $line): ?>
      <?php $col = explode("\t", $line); // タブで区切って項目に分ける 
      ?>
      <tr>
        <td><?= h($col[0] ?? '') ?></td>
        <td><?= h($col[1] ?? '') ?></td>
        <td><?= h($col[2] ?? '') ?></td>
        <td><?= h($col[3] ?? '') ?></td>
      </tr>
    <?php endforeach; ?>
  </table>

  <p><a href="index.php">入力画面へ戻る</a></p>
</body>

</html>