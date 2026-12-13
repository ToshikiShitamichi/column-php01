<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <title>todo入力</title>
</head>

<body>
  <form action="todo_json_create.php" method="POST">
    <div>todo: <input type="text" name="todo"></div>
    <div>deadline: <input type="date" name="deadline"></div>
    <div><button>submit</button></div>
  </form>
  <a href="todo_json_read.php">一覧を見る</a>
</body>

</html>
