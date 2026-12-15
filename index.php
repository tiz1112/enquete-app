<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>かんたんアンケート</title>
  <style>
    body {
      font-family: sans-serif;
      max-width: 480px;
      margin: 40px auto;
      padding: 0 16px;
    }

    label {
      display: block;
      margin-top: 16px;
    }

    input,
    select,
    textarea {
      width: 100%;
      padding: 8px;
      box-sizing: border-box;
    }

    button {
      margin-top: 20px;
      padding: 10px 24px;
    }
  </style>
</head>

<body>
  <h1>かんたんアンケート</h1>

  <!-- 送信ボタンを押すと、入力内容が write.php に送られる -->
  <form action="write.php" method="post">
    <label>お名前
      <input type="text" name="name" required>
    </label>

    <label>好きな季節
      <select name="season">
        <option>春</option>
        <option>夏</option>
        <option>秋</option>
        <option>冬</option>
      </select>
    </label>

    <label>ひとこと
      <textarea name="comment" rows="3"></textarea>
    </label>

    <button type="submit">送信する</button>
  </form>

  <p><a href="read.php">みんなの回答を見る</a></p>
</body>

</html>