<?php
$age = $_POST["age"];
$sex = $_POST["sex"];
$birthpref = $_POST["birthpref"];
$curpref = $_POST["curpref"];
$birthplike = $_POST["birthplike"];
$birthreason = $_POST["birthreason"];
$curlike = $_POST["curlike"];
$curreason = $_POST["curreason"];
$gotop = $_POST["gotop"];
$gotoreason = $_POST["gotoreason"];
$livep = $_POST["livep"];
$livereason = $_POST["livereason"];
$koneta = $_POST["koneta"];
$c = ",";
$d = '"';

//文字作成
$str = $age . $c . $sex . $c . $birthpref . $c . $curpref . $c . $birthplike . $c . $d . $birthreason . $d . $c . $curlike . $c . $d . $curreason . $d . $c . $gotop . $c . $d . $gotoreason . $d . $c . $livep . $c . $d . $livereason . $d . $c . $d . $koneta . $d;
// $str = date("Y-m-d H:i:s");
//File書き込み
$file = fopen("data/anq01.txt", "a");    // ファイル読み込み
fwrite($file, $str . "\n"); // . は変数と文字を足す。このケースは改行コードを追加する。
fclose($file);
?>


<html>

<head>
    <title>アンケート記録ページ</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>チャットツール？（TODOリストWith Tailwindcss & Chat）</title>
    <script src="js/jquery-2.1.3.min.js"></script>
    <link rel="stylesheet" href="css/sample.css">
    <!-- <script src="/js/autotasks.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

    <?php include 'header.html'; ?>

    <section class="text-gray-600 body-font">
        <div class="container px-5 py-24 mx-auto">
            <div class="lg:w-2/3 flex flex-col sm:flex-row sm:items-center items-start mx-auto">
                <h1 class="flex-grow sm:pr-16 text-2xl font-medium title-font text-gray-900">アンケートにご協力くださいましてありがとうございました！</h1>
                <button onclick="location.href='view.php'" class="flex-shrink-0 text-white bg-blue-500 border-0 py-2 px-8 focus:outline-none hover:bg-blue-600 rounded text-lg mt-10 sm:mt-0">結果を見る</button>
            </div>
        </div>
    </section>

    <?php include 'footer.html' ?>


</body>



</html>