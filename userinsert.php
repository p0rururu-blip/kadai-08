<?php
//$_SESSION使うよ！
session_start();

//※htdocsと同じ階層に「includes」を作成してfuncs.phpを入れましょう！
//include "../../includes/funcs.php";
include "funcs.php";
// sschk();

//1. POSTデータ取得
$full_name      = filter_input( INPUT_POST, "full_name" );
$email       = filter_input( INPUT_POST, "email" );
$userid       = filter_input( INPUT_POST, "userid" );
$pw = filter_input( INPUT_POST, "pw" );
$pw       = password_hash($pw, PASSWORD_DEFAULT);   //パスワードハッシュ化
$dispname = filter_input( INPUT_POST, "dispname" );
$level = filter_input( INPUT_POST, "level" );

$_SESSION["full_name"]="$full_name";
$_SESSION["userid"]="$userid";
$_SESSION["pw"]="$pw";

//2. DB接続します
$pdo = db_conn();

//３．データ登録SQL作成
$sql = "INSERT INTO user_table1(full_name,email,userid,pw,dispname,level)VALUES(:full_name,:email,:userid,:pw,:dispname,:level)";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':full_name', $full_name, PDO::PARAM_STR); //Integer（数値の場合 PDO::PARAM_INT)
$stmt->bindValue(':email', $email, PDO::PARAM_STR); //Integer（数値の場合 PDO::PARAM_INT)
$stmt->bindValue(':userid', $userid, PDO::PARAM_STR); //Integer（数値の場合 PDO::PARAM_INT)::PARAM_STR); //Integer（数値の場合 PDO::PARAM_INT)
$stmt->bindValue(':pw', $pw, PDO::PARAM_STR); //Integer（数値の場合 PDO::PARAM_INT)
$stmt->bindValue(':dispname', $dispname, PDO::PARAM_STR); //Integer（数値の場合 PDO::PARAM_INT)
$stmt->bindValue(':level', $level, PDO::PARAM_INT); //Integer（数値の場合 PDO::PARAM_INT)

$status = $stmt->execute();

//４．データ登録処理後
if ($status == false) {
    sql_error($stmt);
} else {
    redirect("user.php");
}
