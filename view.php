<?php

$filename = 'data/anq01.txt'; // 読み込むCSVファイル名(行数確認)
$fileName = 'data/anq01.txt'; // 読み込むCSVファイル名(値情報取得)
$columnData = []; // 各列のデータを格納する配列
$row_count = 0; // 行数カウンター

// ファイルを開く（読み込みモード）
if (($handle = fopen($filename, "r")) !== FALSE) {
    // 1行ずつ読み込む
    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        $row_count++; // 行数を加算
        // ここで $data は1行分のデータを配列として保持しています
        // 例: $data[0]が1列目の値、$data[1]が2列目の値...
        // echo "1行目: " . implode(',', $data) . "\n"; // 読み込んだ行を表示
    }
    fclose($handle); // ファイルを閉じる
} else {
    echo "ファイルを開けませんでした。";
}

//echo "総行数: " . $row_count . "\n"; // 読み込んだ行数を出力

// 1行あたりの項目数（列数）をカウントしたい場合（各行でカウント）
// whileループ内で $col_count = count($data); のように使えます [1]。

if (($handle = fopen($fileName, "r")) !== FALSE) {
    // ヘッダー行を読み飛ばす (または取得して列名をキーとして利用する)
    $headers = fgetcsv($handle);
    if ($headers === FALSE) {
        // ヘッダー行がないか、ファイルが空の場合の処理
        fclose($handle);
        exit("CSVファイルにデータがありません。");
    }

    // データを読み込み、列ごとに整理する
    while (($row = fgetcsv($handle)) !== FALSE) {
        foreach ($row as $colIndex => $value) {
            // 各列の配列に値を追加していく
            $columnData[$colIndex][] = $value;
        }
    }
    fclose($handle);

    // 各列の値の出現頻度をカウントする
    $counts = [];
    foreach ($columnData as $colIndex => $values) {
        // array_count_values関数が各値の出現回数をカウントしてくれる
        $counts[$headers[$colIndex]] = array_count_values($values);
    }

    // 結果の表示
    //echo "<pre>";
    //print_r($counts);
    //echo "</pre>";

    foreach ($counts as $category => $items) {
        //echo "[$category]\n";

        // キー（label）を基準に降順ソート
        krsort($items);

        foreach ($items as $label => $series) {
            //    echo "label: $label, series: $series\n";
        }
    }

    foreach ($counts as $category => $items) {
        //echo "[$category]\n";

        // 値（series）を基準に降順ソート（キーを保持）
        arsort($items);

        foreach ($items as $label => $series) {
            //    echo "label: $label, series: $series\n";
        }
    }

    //ここから、グラフごとのデータ生成箇所
    $a01_data = $counts['a01'];

    // キー（項目名）で降順ソート
    arsort($a01_data);

    // それぞれの配列を抽出
    $labels = array_keys($a01_data);   // ["51～60歳", "31～40歳", "21～30歳"]
    $series = array_values($a01_data); // [1, 1, 2]

    // 表示
    //echo "series [" . implode(', ', $series) . "]\n";
    //echo "labels [" . implode(', ', $labels) . "]";
    $series01 = '[' . implode(', ', $series)  . ']';
    $labels01 = '["' . implode('", "', $labels)  . '"]';
    //　ここまでで一区切り。

    $a02_data = $counts['a02'];

    // キー（項目名）で降順ソート
    arsort($a02_data);

    // それぞれの配列を抽出
    $labels = array_keys($a02_data);   // ["51～60歳", "31～40歳", "21～30歳"]
    $series = array_values($a02_data); // [1, 1, 2]

    // 表示
    //echo "series [" . implode(', ', $series) . "]\n";
    //echo "labels [" . implode(', ', $labels) . "]";
    $series02 = '[' . implode(', ', $series)  . ']';
    $labels02 = '["' . implode('", "', $labels)  . '"]';

    $a03_data = $counts['a03'];

    // キー（項目名）で降順ソート
    arsort($a03_data);

    // それぞれの配列を抽出
    $labels = array_keys($a03_data);   // ["51～60歳", "31～40歳", "21～30歳"]
    $series = array_values($a03_data); // [1, 1, 2]

    // 表示
    //echo "series [" . implode(', ', $series) . "]\n";
    //echo "labels [" . implode(', ', $labels) . "]";
    $series03 = '[' . implode(', ', $series)  . ']';
    $labels03 = '["' . implode('", "', $labels)  . '"]';

    $a04_data = $counts['a04'];

    // キー（項目名）で降順ソート
    arsort($a04_data);

    // それぞれの配列を抽出
    $labels = array_keys($a04_data);   // ["51～60歳", "31～40歳", "21～30歳"]
    $series = array_values($a04_data); // [1, 1, 2]

    // 表示
    //echo "series [" . implode(', ', $series) . "]\n";
    //echo "labels [" . implode(', ', $labels) . "]";
    $series04 = '[' . implode(', ', $series)  . ']';
    $labels04 = '["' . implode('", "', $labels)  . '"]';

    $a05_data = $counts['a05'];

    // キー（項目名）で降順ソート
    arsort($a05_data);

    // それぞれの配列を抽出
    $labels = array_keys($a05_data);   // ["51～60歳", "31～40歳", "21～30歳"]
    $series = array_values($a05_data); // [1, 1, 2]

    // 表示
    //echo "series [" . implode(', ', $series) . "]\n";
    //echo "labels [" . implode(', ', $labels) . "]";
    $series05 = '[' . implode(', ', $series)  . ']';
    $labels05 = '["' . implode('", "', $labels)  . '"]';

    $a07_data = $counts['a07'];

    // キー（項目名）で降順ソート
    arsort($a07_data);

    // それぞれの配列を抽出
    $labels = array_keys($a07_data);   // ["51～60歳", "31～40歳", "21～30歳"]
    $series = array_values($a07_data); // [1, 1, 2]

    // 表示
    //echo "series [" . implode(', ', $series) . "]\n";
    //echo "labels [" . implode(', ', $labels) . "]";
    $series07 = '[' . implode(', ', $series)  . ']';
    $labels07 = '["' . implode('", "', $labels)  . '"]';

    $a09_data = $counts['a09'];

    // キー（項目名）で降順ソート
    arsort($a09_data);

    // それぞれの配列を抽出
    $labels = array_keys($a09_data);   // ["51～60歳", "31～40歳", "21～30歳"]
    $series = array_values($a09_data); // [1, 1, 2]

    // 表示
    //echo "series [" . implode(', ', $series) . "]\n";
    //echo "labels [" . implode(', ', $labels) . "]";
    $series09 = '[' . implode(', ', $series)  . ']';
    $labels09 = '["' . implode('", "', $labels)  . '"]';

    $a11_data = $counts['a11'];

    // キー（項目名）で降順ソート
    arsort($a11_data);

    // それぞれの配列を抽出
    $labels = array_keys($a11_data);   // ["51～60歳", "31～40歳", "21～30歳"]
    $series = array_values($a11_data); // [1, 1, 2]

    // 表示
    //echo "series [" . implode(', ', $series) . "]\n";
    //echo "labels [" . implode(', ', $labels) . "]";
    $series11 = '[' . implode(', ', $series)  . ']';
    $labels11 = '["' . implode('", "', $labels)  . '"]';
} else {
    echo "ファイルを開くことができませんでした。";
}


?>



<html>

<head>
    <title>アンケート結果表示ページ</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>チャットツール？（TODOリストWith Tailwindcss & Chat）</title>
    <script src="js/jquery-2.1.3.min.js"></script>
    <link rel="stylesheet" href="css/sample.css">
    <!-- <script src="/js/autotasks.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/apexcharts/dist/apexcharts.min.js"></script>
</head>

<body>

    <?php include 'header.html'; ?>

    <section class="text-gray-600 body-font overflow-hidden">
        <div class="container px-5 py-24 mx-auto">
            <div class="-my-8 divide-y-2 divide-gray-100">
                <div class="py-8 flex flex-wrap md:flex-nowrap">
                    <div class="md:w-64 md:mb-0 mb-6 flex-shrink-0 flex flex-col">
                        <span class="font-semibold title-font text-gray-700">アンケート結果の解析</span>
                        <span class="mt-1 mr-3 text-gray-500 text-sm">アンケート結果のファイルを解析し、傾向を確認します。</span>
                    </div>
                    <div class="md:flex-grow">
                        <h2 class="text-2xl font-medium text-gray-900 title-font mb-2">アンケート結果を確認する</h2>
                        <p class="leading-relaxed">アンケートの内容について、フリーワード以外の項目についてグラフ化して表示します。</p>
                        <p class="leading-relaxed">ApexChartsに丸投げですが、面白い感じで表現できました。</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="m-10 items-between bg-blue-50 rounded-2xl border border-blue-400">

        <section class="text-gray-600 body-font">
            <div class="container px-5 py-24 mx-auto">
                <div class="flex flex-wrap -m-4">
                    <div class="lg:w-4/9 p-4 m-4 w-full bg-red-50 rounded-2xl border border-blue-400">
                        <a class="block relative rounded overflow-hidden">
                            <div id="chart1"></div>
                        </a>
                        <div class="mt-4">
                            <h3 class="text-gray-500 text-xs tracking-widest title-font mb-1">年齢区分</h3>
                            <h2 class="text-gray-900 title-font text-lg font-medium">アンケート回答者の年齢傾向です</h2>
                        </div>
                    </div>
                    <div class="lg:w-4/9 p-4 m-4 w-full bg-red-50 rounded-2xl border border-blue-400">
                        <a class="block relative rounded overflow-hidden">
                            <div id="chart2"></div>
                        </a>
                        <div class="mt-4">
                            <h3 class="text-gray-500 text-xs tracking-widest title-font mb-1">性別</h3>
                            <h2 class="text-gray-900 title-font text-lg font-medium">回答者の性別の傾向です</h2>
                        </div>
                    </div>
                    <div class="lg:w-4/9 p-4 m-4 w-full bg-red-50 rounded-2xl border border-blue-400">
                        <a class="block relative rounded overflow-hidden">
                            <div id="chart3"></div>
                        </a>
                        <div class="mt-4">
                            <h3 class="text-gray-500 text-xs tracking-widest title-font mb-1">出身都道府県</h3>
                            <h2 class="text-gray-900 title-font text-lg font-medium">回答者の出身都道府県の傾向です</h2>
                        </div>
                    </div>
                    <div class="lg:w-4/9 p-4 m-4 w-full bg-red-50 rounded-2xl border border-blue-400">
                        <a class="block relative rounded overflow-hidden">
                            <div id="chart4"></div>
                        </a>
                        <div class="mt-4">
                            <h3 class="text-gray-500 text-xs tracking-widest title-font mb-1">居住都道府県</h3>
                            <h2 class="text-gray-900 title-font text-lg font-medium">回答者の居住都道府県の傾向です</h2>
                        </div>
                    </div>
                    <div class="lg:w-4/9 p-4 m-4 w-full bg-red-50 rounded-2xl border border-blue-400">
                        <a class="block relative rounded overflow-hidden">
                            <div id="chart5"></div>
                        </a>
                        <div class="mt-4">
                            <h3 class="text-gray-500 text-xs tracking-widest title-font mb-1">出身都道府県の好感度</h3>
                            <h2 class="text-gray-900 title-font text-lg font-medium">出身都道府県の好感度の傾向です</h2>
                        </div>
                    </div>
                    <div class="lg:w-4/9 p-4 m-4 w-full bg-red-50 rounded-2xl border border-blue-400">
                        <a class="block relative rounded overflow-hidden">
                            <div id="chart6"></div>
                        </a>
                        <div class="mt-4">
                            <h3 class="text-gray-500 text-xs tracking-widest title-font mb-1">居住都道府県の好感度</h3>
                            <h2 class="text-gray-900 title-font text-lg font-medium">回答者の居住都道府県の好感度の傾向です</h2>
                        </div>
                    </div>
                    <div class="lg:w-4/9 p-4 m-4 w-full bg-red-50 rounded-2xl border border-blue-400">
                        <a class="block relative rounded overflow-hidden">
                            <div id="chart7"></div>
                        </a>
                        <div class="mt-4">
                            <h3 class="text-gray-500 text-xs tracking-widest title-font mb-1">旅行先人気都道府県</h3>
                            <h2 class="text-gray-900 title-font text-lg font-medium">旅行先としての人気都道府県の一覧です</h2>
                        </div>
                    </div>
                    <div class="lg:w-4/9 p-4 m-4 w-full bg-red-50 rounded-2xl border border-blue-400">
                        <a class="block relative rounded overflow-hidden">
                            <div id="chart8"></div>
                        </a>
                        <div class="mt-4">
                            <h3 class="text-gray-500 text-xs tracking-widest title-font mb-1">居住希望都道府県</h3>
                            <h2 class="text-gray-900 title-font text-lg font-medium">引っ越し先としての人気都道府県の一覧です</h2>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </section>

    <?php include 'footer.html' ?>

</body>

</html>

<script>
    var options = {
        chart: {
            type: 'donut'
        },
        series: <?= $series01 ?>,
        labels: <?= $labels01 ?>
    }
    var chart = new ApexCharts(document.querySelector("#chart1"), options);
    chart.render();

    var options = {
        chart: {
            type: 'donut'
        },
        series: <?= $series02 ?>,
        labels: <?= $labels02 ?>
    }
    var chart = new ApexCharts(document.querySelector("#chart2"), options);
    chart.render();

    var options = {
        chart: {
            type: 'donut'
        },
        series: <?= $series03 ?>,
        labels: <?= $labels03 ?>
    }
    var chart = new ApexCharts(document.querySelector("#chart3"), options);
    chart.render();

    var options = {
        chart: {
            type: 'donut'
        },
        series: <?= $series04 ?>,
        labels: <?= $labels04 ?>
    }
    var chart = new ApexCharts(document.querySelector("#chart4"), options);
    chart.render();

    var options = {
        chart: {
            type: 'donut'
        },
        series: <?= $series05 ?>,
        labels: <?= $labels05 ?>
    }
    var chart = new ApexCharts(document.querySelector("#chart5"), options);
    chart.render();

    var options = {
        chart: {
            type: 'donut'
        },
        series: <?= $series07 ?>,
        labels: <?= $labels07 ?>
    }
    var chart = new ApexCharts(document.querySelector("#chart6"), options);
    chart.render();

    var options = {
        chart: {
            type: 'donut'
        },
        series: <?= $series09 ?>,
        labels: <?= $labels09 ?>
    }
    var chart = new ApexCharts(document.querySelector("#chart7"), options);
    chart.render();

    var options = {
        chart: {
            type: 'donut'
        },
        series: <?= $series11 ?>,
        labels: <?= $labels11 ?>
    }
    var chart = new ApexCharts(document.querySelector("#chart8"), options);
    chart.render();
</script>