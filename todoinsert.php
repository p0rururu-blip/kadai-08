<?php
//1. POSTデータ取得
$tododate = $_POST["tododate"];
$todotext = $_POST["todotext"];
$todolimit = $_POST["todolimit"];
$todosumi = $_POST["todosumi"];
$templck = $_POST["templck"];
$temptext = $_POST["temptext"];
$todocolor = $_POST["todocolor"];
$tantou = $_POST["tantou"];
$tododetail = $_POST["tododetail"];
$meitxt   = $_POST['meitxt']   ?? [];
$meilimit = $_POST['meilimit'] ?? [];
$meisumi  = $_POST['meisumi']  ?? [];

//2. DB接続します
include("funcs.php");
$pdo = db_conn();

//３．データ登録SQL作成
$stmt = $pdo->prepare("INSERT INTO tasks(taskname,indate,todate,color,tantoname,naiyo,task_flg)VALUES(:todotext,:tododate,:todolimit,:todocolor,:tantou,:tododetail,:todosumi)");
$stmt->bindValue(':todotext', $todotext, PDO::PARAM_STR);      //Integer（数値の場合 PDO::PARAM_INT)
$stmt->bindValue(':tododate', $tododate, PDO::PARAM_STR);        //Integer（数値の場合 PDO::PARAM_INT)
$stmt->bindValue(':todolimit', $todolimit, PDO::PARAM_STR);        //Integer（数値の場合 PDO::PARAM_INT)
$stmt->bindValue(':todocolor', $todocolor, PDO::PARAM_STR);    //Integer（数値の場合 PDO::PARAM_INT)
$stmt->bindValue(':tantou', $tantou, PDO::PARAM_STR);    //Integer（数値の場合 PDO::PARAM_INT)
$stmt->bindValue(':tododetail', $tododetail, PDO::PARAM_STR);  //Integer（数値の場合 PDO::PARAM_INT)
$stmt->bindValue(':todosumi', $todosumi, PDO::PARAM_STR);    //Integer（数値の場合 PDO::PARAM_INT)
$status = $stmt->execute(); //実行

$stmt = $pdo->prepare("SELECT id FROM tasks WHERE taskname=:todotext AND indate=:tododate AND todate=:todolimit AND color=:todocolor AND tantoname=:tantou AND naiyo=:tododetail AND task_flg=:todosumi");
$stmt->bindValue(':todotext', $todotext, PDO::PARAM_STR);      //Integer（数値の場合 PDO::PARAM_INT)
$stmt->bindValue(':tododate', $tododate, PDO::PARAM_STR);        //Integer（数値の場合 PDO::PARAM_INT)
$stmt->bindValue(':todolimit', $todolimit, PDO::PARAM_STR);        //Integer（数値の場合 PDO::PARAM_INT)
$stmt->bindValue(':todocolor', $todocolor, PDO::PARAM_STR);    //Integer（数値の場合 PDO::PARAM_INT)
$stmt->bindValue(':tantou', $tantou, PDO::PARAM_STR);    //Integer（数値の場合 PDO::PARAM_INT)
$stmt->bindValue(':tododetail', $tododetail, PDO::PARAM_STR);  //Integer（数値の場合 PDO::PARAM_INT)
$stmt->bindValue(':todosumi', $todosumi, PDO::PARAM_STR);    //Integer（数値の場合 PDO::PARAM_INT)
$status = $stmt->execute(); //実行

if ($status == false) {
    sql_error($stmt);
} else {
    $row = $stmt->fetch();
}

$stmt = $pdo->prepare(
    "INSERT INTO tasks_detail
     (tasksid, cono, coname, cotodate, co_flg)
     VALUES (:tasksid, :cono, :coname, :cotodate, :co_flg)"
);

for ($i = 1; $i <= 10; $i++) {

    if (
        empty($meitxt[$i]) &&
        empty($meilimit[$i]) &&
        empty($meisumi[$i])
    ) {
        continue; // 全部空ならスキップ
    }

    $stmt->bindValue(':tasksid', $row['id'], PDO::PARAM_INT);
    $stmt->bindValue(':cono', $i, PDO::PARAM_INT);
    $stmt->bindValue(':coname', $meitxt[$i] ?? '', PDO::PARAM_STR);
    $stmt->bindValue(':cotodate', $meilimit[$i] ?? null, PDO::PARAM_STR);
    $stmt->bindValue(':co_flg', $meisumi[$i] ?? '', PDO::PARAM_STR);
    $stmt->execute();
}

//４．データ登録処理後
if($status==false){
  sql_error($stmt);
}else{
  redirect("todolist.php");
}
?>

