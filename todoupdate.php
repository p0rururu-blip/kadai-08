<?php

session_start();
include("funcs.php");
sschk();

$id = $_GET["id"]; //?id~**を受け取る
$pdo = db_conn();

//２．データ登録SQL作成
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id=:id");
$stmt->bindValue(":id", $id, PDO::PARAM_INT);
$status = $stmt->execute();

//３．データ表示
if ($status == false) {
    sql_error($stmt);
} else {
    $row = $stmt->fetch();
}

//２．データ登録SQL作成
$stmt = $pdo->prepare("SELECT * FROM tasks_detail WHERE tasksid=:id");
$stmt->bindValue(":id", $id, PDO::PARAM_INT);
$status = $stmt->execute();

//３．データ表示
$row_detail = "";
if ($status == false) {
    sql_error($stmt);
} else {
    $row_detail = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// 1. DBから取得した値（例: 'orange' が保存されていたとする）
$selectedValue = $row['color'] ?? '';

// 2. 選択肢のデータ配列
$options = [
    ['value' => 'gray',    'text' => 'グレー'],
    ['value' => 'red',     'text' => '赤'],
    ['value' => 'orange',  'text' => 'オレンジ'],
    ['value' => 'amber',   'text' => '琥珀'],
    ['value' => 'yellow',  'text' => '黄'],
    ['value' => 'lime',    'text' => 'ライム'],
    ['value' => 'green',   'text' => '緑'],
    ['value' => 'emerald', 'text' => 'エメラルド'],
    ['value' => 'teal',    'text' => 'ティール'],
    ['value' => 'cyan',    'text' => 'シアン'],
    ['value' => 'sky',     'text' => 'スカイ'],
    ['value' => 'blue',    'text' => '青'],
    ['value' => 'indigo',  'text' => 'インディゴ'],
    ['value' => 'violet',  'text' => 'バイオレット'],
    ['value' => 'purple',  'text' => 'パープル'],
    ['value' => 'fuchsia', 'text' => 'フューシャ'],
    ['value' => 'pink',    'text' => 'ピンク'],
    ['value' => 'rose',    'text' => 'ローズ'],
    ['value' => 'slate',   'text' => 'スレート'],
    ['value' => 'zinc',    'text' => '亜鉛（ジンク）'],
    ['value' => 'neutral', 'text' => 'ニュートラル'],
    ['value' => 'stone',   'text' => 'ストーン'],
];


?>

<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TODOリスト MySQL版「todo更新画面」</title>
    <script src="js/jquery-2.1.3.min.js"></script>
    <link rel="stylesheet" href="css/sample.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>


<body>

    <?php include 'header.html'; ?>

    <main>

        <section class="text-gray-600 body-font">
            <form method="POST" action="todoupd2.php">
                <div class="container px-1 py-5 mx-auto flex flex-wrap items-center">
                    <div class="xl:w-1/2">
                        <table class="border-collapse">
                            <tr>
                                <td class="bg-gray-200 rounded-lg p-1 m-1">登録日</td>
                                <td colspan="3" class="bg-gray-200 rounded-lg p-1 m-1">Todo内容</td>
                                <td class="bg-gray-200 rounded-lg p-1 m-1">Todo期限</td>
                                <td class="bg-gray-200 rounded-lg p-1 m-1">済</td>
                            </tr>
                            <tr>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="date" name="tododate" value="<?= $row["indate"] ?>"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td colspan="3" class="bg-blue-100 rounded-lg p-1 m-1"><input type="text" name="todotext"
                                        size="40" value="<?= $row["taskname"] ?>"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="date" name="todolimit" value="<?= $row["todate"] ?>"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1">
                                    <input type="checkbox" name="todosumi" value="1" <?php echo ($row["task_flg"] == 1 ? 'checked' : ''); ?>
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" />
                                </td>
                            </tr>
                            <tr>
                                <td class="bg-gray-200 rounded-lg p-1 m-1">テンプレ化</td>
                                <td class="bg-gray-200 rounded-lg p-1 m-1">テンプレタイトル</td>
                                <td class="bg-gray-200 rounded-lg p-1 m-1">テーマカラー</td>
                                <td colspan="3" class="bg-gray-200 rounded-lg p-1 m-1">担当者</td>
                            </tr>
                            <tr>
                                <td class="bg-blue-100 rounded-lg p-1 m-1">
                                    <input type="hidden" name="templck" value="0">
                                    <input type="checkbox" name="templck" value="1"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" />
                                </td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="text" name="temptext" size="15"
                                        class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                <td class="bg-blue-100 rounded-lg p-1 m-1"><select name="todocolor" id="select" class="bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100">
                                        <?php foreach ($options as $option): ?>
                                            <option value="<?php echo htmlspecialchars($option['value'], ENT_QUOTES, 'UTF-8'); ?>"
                                                <?php echo ($option['value'] === $selectedValue) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($option['text'], ENT_QUOTES, 'UTF-8'); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select></td>
                                <td colspan="3" class="bg-blue-100 rounded-lg p-1 m-1"><input type="text" name="tantou" value="<?= $row["tantoname"] ?>"
                                        size="15" class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" />
                                </td>
                            </tr>
                            <tr>
                                <td colspan="6" class="bg-gray-200 p-1 m-1">説明欄</td>
                            </tr>
                            <td colspan="6" class="bg-blue-100 rounded-lg p-1 m-1"><textarea name="tododetail"
                                    id="tododetail" value="<?= $row["naiyo"] ?>"
                                    class="clr bg-blue-50 rounded-lg h-42 w-150 p-3 m-1 hover:scale-120 hover:bg-red-100"></textarea>
                            </td>
                        </table>
                    </div>


                    <div class="xl:w-1/2 rounded-lg">
                        <table class="border-collapse">
                            <tr>
                                <td class="bg-gray-200 rounded-lg p-1 m-1">項番</td>
                                <td class="bg-gray-200 w-106 rounded-lg p-1 m-1">内容記入欄</td>
                                <td class="bg-gray-200 rounded-lg p-1 m-1">期限欄</td>
                                <td class="bg-gray-200 rounded-lg p-1 m-1">済</td>
                            </tr>


                            <?php
                            $count = 1;
                            foreach ($row_detail as $v) {
                            ?>
                                <tr>
                                    <td class="bg-blue-200 rounded-lg p-1 m-1"><?= $count ?></td>
                                    <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="text" name="meitxt[<?= $count ?>]" size="30" value="<?= $v["coname"] ?>"
                                            class="clr bg-blue-50 w-100 rounded-lg hover:scale-120 hover:bg-red-100" />
                                    </td>
                                    <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="date" name="meilimit[<?= $count ?>]" value="<?= $v["cotodate"] ?>"
                                            class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                    <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="checkbox" name="meisumi[<?= $count ?>]" value="1" <?php echo ($v["co_flg"] == 1 ? 'checked' : ''); ?>
                                            class="clr bg-yellow-100 rounded-lg p-0.5 m-0.5 hover:scale-120 hover:bg-red-100" />
                                    </td>
                                </tr>
                            <?php $count++;
                            } ?>
                            <?php
                            for ($i = $count; $i <= 10; $i++) {
                            ?>
                                <tr>
                                    <td class="bg-blue-200 rounded-lg p-1 m-1"><?= $count ?></td>
                                    <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="text" name="meitxt[<?= $count ?>]" size="30" value=""
                                            class="clr bg-blue-50 w-100 rounded-lg hover:scale-120 hover:bg-red-100" />
                                    </td>
                                    <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="date" name="meilimit[<?= $count ?>]" value=""
                                            class="clr bg-blue-50 rounded-lg hover:scale-120 hover:bg-red-100" /></td>
                                    <td class="bg-blue-100 rounded-lg p-1 m-1"><input type="checkbox" name="meisumi[<?= $count ?>]" value=""
                                            class="clr bg-yellow-100 rounded-lg p-0.5 m-0.5 hover:scale-120 hover:bg-red-100" />
                                    </td>
                                </tr>
                            <?php $count++;
                            } ?>
                            <tr>
                                <input type="hidden" name="id" value="<?= $id ?>">
                                <td colspan="4" class="bg-orange-200 rounded-lg p-1 m-1 text-center font-bold hover:scale-120 hover:bg-orange-300"> <input type="submit"></td>
                            </tr>

                        </table>
                    </div>
                </div>
            </form>
        </section>

        <section class="text-gray-600 body-font flex justify-between">

            <div class="container px-1 py-5 mx-auto flex flex-wrap items-center">

                <table class="bg-green-200 h-10 rounded-lg content-center ml-60">
                    <tr>
                        <td><button onclick="location.href='todolist.php'" class="tolink w-50 bg-green-100 rounded-lg p-1 m-1 hover:scale-120 hover:bg-green-300">todo一覧へ</button></td>
                        <td><button onclick="location.href='index.php'" class="tolink w-50 bg-green-100 rounded-lg p-1 m-1 hover:scale-120 hover:bg-green-300">indexへ</button></td>
                    </tr>

                </table>

            </div>

        </section>

    </main>

    <?php include 'footer.html'; ?>

</body>

<script>
    const sharedOptions = [{
            value: '',
            text: ''
        }, {
            value: 'red',
            text: '赤'
        },
        {
            value: 'orange',
            text: 'オレンジ'
        },
        {
            value: 'amber',
            text: '琥珀'
        },
        {
            value: 'yellow',
            text: '黄'
        },
        {
            value: 'lime',
            text: 'ライム'
        },
        {
            value: 'green',
            text: '緑'
        },
        {
            value: 'emerald',
            text: 'エメラルド'
        },
        {
            value: 'teal',
            text: 'ティール'
        },
        {
            value: 'cyan',
            text: 'シアン'
        },
        {
            value: 'sky',
            text: 'スカイ'
        },
        {
            value: 'blue',
            text: '青'
        },
        {
            value: 'indigo',
            text: 'インディゴ'
        },
        {
            value: 'violet',
            text: 'バイオレット'
        },
        {
            value: 'purple',
            text: 'パープル'
        },
        {
            value: 'fuchsia',
            text: 'フューシャ'
        },
        {
            value: 'pink',
            text: 'ピンク'
        },
        {
            value: 'rose',
            text: 'ローズ'
        },
        {
            value: 'slate',
            text: 'スレート'
        },
        {
            value: 'gray',
            text: 'グレー'
        },
        {
            value: 'zinc',
            text: '亜鉛（ジンク）'
        },
        {
            value: 'neutral',
            text: 'ニュートラル'
        },
        {
            value: 'stone',
            text: 'ストーン'
        }
    ];

    // オプションを生成してselect要素に追加する関数
    function populateSelect(selectElement, options) {
        // まず既存のオプションをクリアする場合（任意）
        selectElement.innerHTML = '';

        options.forEach(optionData => {
            const option = document.createElement('option');
            option.value = optionData.value;
            option.textContent = optionData.text;
            selectElement.appendChild(option);
        });
    }

    // ページ読み込み完了後、または要素が利用可能になった時点で実行
    document.addEventListener('DOMContentLoaded', (event) => {
        // IDで要素を取得し、関数を呼び出す
        const selectElement1 = document.getElementById('select1');
        if (selectElement1) {
            populateSelect(selectElement1, sharedOptions);
        }

        // クラスで要素を取得し、それぞれの要素に関数を適用する
        const selectElements = document.querySelectorAll('.repeatable-select');
        selectElements.forEach(selectEl => {
            populateSelect(selectEl, sharedOptions);
        });
    });
</script>

</html>