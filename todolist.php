<?php
//１．関数群の読み込み

session_start();
include("funcs.php");
sschk();

//２．データ登録SQL作成
$pdo = db_conn();
$sql = "SELECT * FROM tasks";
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

//２．データ登録SQL作成
$pdo = db_conn();
// $sql = "SELECT tasksid, COUNT(*) AS record_count FROM tasks_detail GROUP BY tasksid;";
$sql = "SELECT * FROM tasks_detail";
$stmt = $pdo->prepare($sql);
$status = $stmt->execute();

//３．データ表示
$tasks_detail = "";
if ($status == false) {
    sql_error($stmt);
} else {
    $tasks_detail = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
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
                    <th class="bg-gray-200 rounded-lg p-0.5 m-0.5">TODONo.</th>
                    <th class="bg-gray-200 rounded-lg p-0.5 m-0.5">TODO名</th>
                    <th class="bg-gray-200 rounded-lg p-0.5 m-0.5">TODO期限</th>
                    <th class="bg-gray-200 rounded-lg p-0.5 m-0.5">担当者</th>
                    <th class="bg-gray-200 rounded-lg p-0.5 m-0.5">(全タスク数)</th>
                </tr>
                <?php foreach ($values as $v) { ?>
                    <tr>
                        <td class="numb bg-gray-200 bg-<?= $v["color"] ?>-200 rounded-lg p-0.5 m-0.5"><?= $v["id"] ?></td>
                        <td class="bg-gray-200 bg-<?= $v["color"] ?>-200 rounded-lg p-0.5 m-0.5"><a href="todoupdate.php?id=<?= $v["id"] ?>"><input type="text" size="40" value="<?= $v["taskname"] ?>"
                                    class="clr bg-<?= $v["color"] ?>-100 rounded-lg p-0.5 m-0.5 hover:scale-120 hover:bg-red-100" /></a></td>
                        <td class="bg-gray-200 bg-<?= $v["color"] ?>-200 rounded-lg p-0.5 m-0.5"><a href="todoupdate.php?id=<?= $v["id"] ?>"><input type="date" value="<?= $v["todate"] ?>"
                                    class="clr bg-<?= $v["color"] ?>-100 rounded-lg p-0.5 m-0.5 hover:scale-120 hover:bg-red-100" /></a></td>
                        <td class="bg-gray-200 bg-<?= $v["color"] ?>-200 rounded-lg p-0.5 m-0.5"><a href="todoupdate.php?id=<?= $v["id"] ?>"><input type="text" size="20" value="<?= $v["tantoname"] ?>"
                                    class="clr bg-<?= $v["color"] ?>-100 rounded-lg p-0.5 m-0.5 hover:scale-120 hover:bg-red-100" /></a></td>
                        <td class="numb bg-gray-200 bg-<?= $v["color"] ?>-200 rounded-lg p-0.5 m-0.5"><a href="todoupdate.php?id=<?= $v["id"] ?>"></a></td>
                    </tr>
                <?php } ?>
            </table>
        </div>

        <table class="bg-green-200 h-10 rounded-lg content-center ml-60">
            <tr>
                <td><button onclick="location.href='todoinput.php'"
                        class="tolink w-50 bg-green-100 rounded-lg p-0.5 m-0.5 hover:scale-120 hover:bg-green-300">todo「新規」入力画面へ</button>
                </td>
                <td><button onclick="location.href='tasklist.php'"
                        class="tolink w-50 bg-green-100 rounded-lg p-0.5 m-0.5 hover:scale-120 hover:bg-green-300">タスク一覧へ</button>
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