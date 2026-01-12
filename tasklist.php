<?php

session_start();
include("funcs.php");
sschk();

//１．関数群の読み込み

//２．データ登録SQL作成
$pdo = db_conn();
$sql = "SELECT tasks_detail.id,tasks_detail.cono,tasks_detail.coname,tasks_detail.cotodate,tasks_detail.co_flg,tasks_detail.tasksid,tasks.taskname,tasks.todate,tasks.tantoname,tasks.color,tasks.task_flg,tasks.indate
FROM tasks_detail INNER JOIN tasks ON tasks_detail.tasksid = tasks.id ORDER BY tasks_detail.cotodate,tasks.indate";
$stmt = $pdo->prepare($sql);
$status = $stmt->execute();

//３．データ表示
$values = "";
if ($status == false) {
    sql_error($stmt);
}
//全データ取得
$values =  $stmt->fetchAll(PDO::FETCH_ASSOC); //PDO::FETCH_ASSOC[カラム名のみで取得できるモード]
// $json = json_encode($values, JSON_UNESCAPED_UNICODE);

?>
<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TODOリスト MySQL版「todo一覧画面」</title>
    <script src="js/jquery-2.1.3.min.js"></script>
    <link rel="stylesheet" href="css/sample.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
    <?php include 'header.html'; ?>
    <main>
        <div class="text-gray-600 body-font container px-1 py-5 mx-auto flex flex-wrap items-center">
            <table id="alllist" class="table1">
                <tr class="head">
                    <th class="bg-gray-200 rounded-lg p-0.5 m-0.5">Code</th>
                    <th class="bg-gray-200 rounded-lg p-0.5 m-0.5">Task番号</th>
                    <th class="bg-gray-200 rounded-lg p-0.5 m-0.5">Task名</th>
                    <th class="bg-gray-200 rounded-lg p-0.5 m-0.5">Task期限</th>
                    <th class="bg-gray-200 rounded-lg p-0.5 m-0.5">Task済</th>
                    <th class="bg-gray-200 rounded-lg p-0.5 m-0.5">TodoID.</th>
                    <th class="bg-gray-200 rounded-lg p-0.5 m-0.5">TODO名</th>
                    <th class="bg-gray-200 rounded-lg p-0.5 m-0.5">TODO期限</th>
                    <th class="bg-gray-200 rounded-lg p-0.5 m-0.5">担当者</th>
                    <th class="bg-gray-200 rounded-lg p-0.5 m-0.5">Todo済</th>
                </tr>
                <?php foreach ($values as $v) { ?>
                    <tr>
                        <td class="numb bg-<?= $v["color"] ?>-200 rounded-lg p-0.5 m-0.5"><?= $v["id"] ?><a href="todoupdate.php?id=<?= $v["tasksid"] ?>"></a></td>
                        <td class="numb bg-<?= $v["color"] ?>-200 rounded-lg p-0.5 m-0.5"><?= $v["cono"] ?><a href="todoupdate.php?id=<?= $v["tasksid"] ?>"></a></td>
                        <td class="bg-<?= $v["color"] ?>-200 rounded-lg p-0.5 m-0.5"><a href="todoupdate.php?id=<?= $v["tasksid"] ?>"><input type="text" size="20" value="<?= $v["coname"] ?>" /></a></td>
                        <td class="bg-<?= $v["color"] ?>-200 rounded-lg p-0.5 m-0.5"><a href="todoupdate.php?id=<?= $v["tasksid"] ?>"><input type="date" value="<?= $v["cotodate"] ?>" /></a></td>
                        <td class="bg-<?= $v["color"] ?>-200 rounded-lg p-1 m-1"><a href="todoupdate.php?id=<?= $v["tasksid"] ?>"><input type="checkbox" value="1" <?php echo ($v["co_flg"] == 1 ? 'checked' : ''); ?> /></a></td>
                        <td class="numb bg-<?= $v["color"] ?>-200 rounded-lg p-0.5 m-0.5"><a href="todoupdate.php?id=<?= $v["tasksid"] ?>"><?= $v["tasksid"] ?></a></td>
                        <td class="bg-<?= $v["color"] ?>-200 rounded-lg p-0.5 m-0.5"><a href="todoupdate.php?id=<?= $v["tasksid"] ?>"><input type="text" size="20" value="<?= $v["taskname"] ?>" /></a></td>
                        <td class="bg-<?= $v["color"] ?>-200 rounded-lg p-0.5 m-0.5"><a href="todoupdate.php?id=<?= $v["tasksid"] ?>"><input type="date" value="<?= $v["todate"] ?>" /></a></td>
                        <td class="bg-<?= $v["color"] ?>-200 rounded-lg p-0.5 m-0.5"><a href="todoupdate.php?id=<?= $v["tasksid"] ?>"><input type="text" size="20" value="<?= $v["tantoname"] ?>" /></a></td>
                        <td class="bg-<?= $v["color"] ?>-200 rounded-lg p-1 m-1"><a href="todoupdate.php?id=<?= $v["tasksid"] ?>"><input type="checkbox" value="1" <?php echo ($v["task_flg"] == 1 ? 'checked' : ''); ?> /></a></td>
                    </tr>
                <?php } ?>
            </table>
        </div>

        <table class="bg-green-200 h-10 rounded-lg content-center ml-60">
            <tr>
                <td><button onclick="location.href='todoinput.php'"
                        class="tolink w-50 bg-green-100 rounded-lg p-0.5 m-0.5 hover:scale-120 hover:bg-green-300">todo「新規」入力画面へ</button>
                </td>
                <td><button onclick="location.href='Todolist.php'"
                        class="tolink w-50 bg-green-100 rounded-lg p-0.5 m-0.5 hover:scale-120 hover:bg-green-300">Todo一覧へ</button>
                </td>
                <td><button onclick="location.href='index.php'"
                        class="tolink w-50 bg-green-100 rounded-lg p-0.5 m-0.5 hover:scale-120 hover:bg-green-300">indexへ</button>
                </td>
            </tr>
        </table>
    </main>
    <?php include 'footer.html'; ?>
</body>

<script>
</script>

</html>