<?php


session_start();
include("funcs.php");
sschk();


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TODOリスト MySQL版</title>
    <script src="js/jquery-2.1.3.min.js"></script>
    <link rel="stylesheet" href="css/sample.css">
    <!-- <script src="/js/autotasks.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

    <?php include 'header.html'; ?>

    <section class="text-gray-600 body-font">
        <div class="container px-5 py-24 mx-auto flex flex-wrap">
            <div class="md:w-2/5">
                <h2 class="sm:text-3xl text-2xl text-gray-900 font-medium title-font p-1 m-1">タスク自動生成モード</h2>
                <div>
                    <ul>
                        <li>Geminiさんに依頼して、TODOからタスクを生成します。</li>
                        <li></li>
                    </ul>
                    <p><input type="text" placeholder="TODOを入力してね" id="target"
                            class="w-100 m-6 mb-1 bg-blue-100 rounded-lg hover:scale-120 hover:bg-red-100"></p>
                    <p><input type="text" placeholder="おおよその想定作業時間（単位：時間）を記入してね。" id="targettime"
                            class="w-100 m-6 mb-1 bg-blue-100 rounded-lg hover:scale-120 hover:bg-red-100"></p>
                    <button id="taskgen"
                        class="w-40 bg-blue-200 rounded-lg p-1 ml-80 m-1 mb-10 hover:scale-120 hover:bg-blue-300">タスク生成</button>
                </div>
                <div id="setpara">
                    <ul class="w-full pr-30 text-right">
                        <li>会社の業種　　　　　：<input type="text" id="gyoushu"
                                class="w-60 m-1 bg-violet-100 rounded-lg hover:scale-110 hover:bg-violet-200"></li>
                        <li>会社の規模　　　　　：<input type="text" id="kkibo"
                                class="w-60 m-1 bg-violet-100 rounded-lg hover:scale-110 hover:bg-violet-200"></li>
                        <li>所属部署の職種　　　：<input type="text" id="shokushu"
                                class="w-60 m-1 bg-violet-100 rounded-lg hover:scale-110 hover:bg-violet-200"></li>
                        <li>部署の規模　　　　　：<input type="text" id="bkibo"
                                class="w-60 m-1 bg-violet-100 rounded-lg hover:scale-110 hover:bg-violet-200"></li>
                        <li>現在の職位　　　　　：<input type="text" id="shokui"
                                class="w-60 m-1 bg-violet-100 rounded-lg hover:scale-110 hover:bg-violet-200"></li>
                        <li>部下の人数　　　　　：<input type="text" id="bukasuu"
                                class="w-60 m-1 bg-violet-100 rounded-lg hover:scale-110 hover:bg-violet-200"></li>
                        <li>作業担当者が得意なこと：<input type="text" id="tokui"
                                class="w-60 m-1 bg-yellow-50 rounded-lg hover:scale-110 hover:bg-yellow-100"></li>
                        <li>作業担当者が苦手なこと：<input type="text" id="nigate"
                                class="w-60 m-1 bg-yellow-50 rounded-lg hover:scale-110 hover:bg-yellow-100"></li>
                        <li>その他配慮すべきこと　　：<input type="text" id="hairyo"
                                class="w-60 m-1 bg-yellow-50 rounded-lg hover:scale-110 hover:bg-yellow-100"></li>
                    </ul>

                </div>
            </div>
            <div class="md:w-3/5 md:pl-6">
                <p id="receivetext" class="leading-relaxed text-base"></p>
                <div class="flex md:mt-4 mt-6">
                    <div class="md:w-2/5">
                        <h2 class="sm:text-3xl text-2xl text-gray-900 font-medium title-font p-1 m-1">タスク生成結果</h2>
                        <div>
                            <table>
                                <tr class="m-1 flex text-center bg-blue-100 rounded-lg">
                                    <td class="w-10">No.</td>
                                    <td class="w-20">ウェイト</td>
                                    <td class="w-100">作業内容</td>
                                    <td class="w-20">転記</td>
                                </tr>
                                <!-- <span id="tasklist"></span> -->
                                <tr class="m-1 flex text-center bg-blue-50 rounded-lg">
                                    <td class="w-10">01</td>
                                    <td class="w-20"><input type="text" size="3" name="" id="tl01w"></td>
                                    <td class="w-100"><input type="text" size="50" name="" id="tl01con"></td>
                                    <td class="w-20"><input type="checkbox" name="" id="tl01ten"></td>
                                </tr>
                                <tr class="m-1 flex text-center bg-blue-50 rounded-lg">
                                    <td class="w-10">02</td>
                                    <td class="w-20"><input type="text" size="3" name="" id="tl02w"></td>
                                    <td class="w-100"><input type="text" size="50" name="" id="tl02con"></td>
                                    <td class="w-20"><input type="checkbox" name="" id="tl02ten"></td>
                                </tr>
                                <tr class="m-1 flex text-center bg-blue-50 rounded-lg">
                                    <td class="w-10">03</td>
                                    <td class="w-20"><input type="text" size="3" name="" id="tl03w"></td>
                                    <td class="w-100"><input type="text" size="50" name="" id="tl03con"></td>
                                    <td class="w-20"><input type="checkbox" name="" id="tl03ten"></td>
                                </tr>
                                <tr class="m-1 flex text-center bg-blue-50 rounded-lg">
                                    <td class="w-10">04</td>
                                    <td class="w-20"><input type="text" size="3" name="" id="tl04w"></td>
                                    <td class="w-100"><input type="text" size="50" name="" id="tl04con"></td>
                                    <td class="w-20"><input type="checkbox" name="" id="tl04ten"></td>
                                </tr>
                                <tr class="m-1 flex text-center bg-blue-50 rounded-lg">
                                    <td class="w-10">05</td>
                                    <td class="w-20"><input type="text" size="3" name="" id="tl05w"></td>
                                    <td class="w-100"><input type="text" size="50" name="" id="tl05con"></td>
                                    <td class="w-20"><input type="checkbox" name="" id="tl05ten"></td>
                                </tr>
                                <tr class="m-1 flex text-center bg-blue-50 rounded-lg">
                                    <td class="w-10">06</td>
                                    <td class="w-20"><input type="text" size="3" name="" id="tl06w"></td>
                                    <td class="w-100"><input type="text" size="50" name="" id="tl06con"></td>
                                    <td class="w-20"><input type="checkbox" name="" id="tl06ten"></td>
                                </tr>
                                <tr class="m-1 flex text-center bg-blue-50 rounded-lg">
                                    <td class="w-10">07</td>
                                    <td class="w-20"><input type="text" size="3" name="" id="tl07w"></td>
                                    <td class="w-100"><input type="text" size="50" name="" id="tl07con"></td>
                                    <td class="w-20"><input type="checkbox" name="" id="tl07ten"></td>
                                </tr>
                                <tr class="m-1 flex text-center bg-blue-50 rounded-lg">
                                    <td class="w-10">08</td>
                                    <td class="w-20"><input type="text" size="3" name="" id="tl08w"></td>
                                    <td class="w-100"><input type="text" size="50" name="" id="tl08con"></td>
                                    <td class="w-20"><input type="checkbox" name="" id="tl08ten"></td>
                                </tr>
                                <tr class="m-1 flex text-center bg-blue-50 rounded-lg">
                                    <td class="w-10">09</td>
                                    <td class="w-20"><input type="text" size="3" name="" id="tl09w"></td>
                                    <td class="w-100"><input type="text" size="50" name="" id="tl09con"></td>
                                    <td class="w-20"><input type="checkbox" name="" id="tl09ten"></td>
                                </tr>
                                <tr class="m-1 flex text-center bg-blue-50 rounded-lg">
                                    <td class="w-10">10</td>
                                    <td class="w-20"><input type="text" size="3" name="" id="tl10w"></td>
                                    <td class="w-100"><input type="text" size="50" name="" id="tl10con"></td>
                                    <td class="w-20"><input type="checkbox" name="" id="tl10ten"></td>
                                </tr>
                            </table>

                            <table class="bg-red-200 h-10 w-150 rounded-lg content-center ">
                                <tr>
                                    <td class="w-33 bg-red-100 rounded-lg p-1 m-1 content-center ">TODOナンバー：</td>
                                    <td class="bg-red-100 rounded-lg p-1 m-1 hover:scale-120 hover:bg-red-300"><input
                                            type="number" id="todono" name="todono" size="3" /></td>
                                    <td><button id="save"
                                            class="w-20 bg-red-100 rounded-lg p-1 m-1 hover:scale-120 hover:bg-red-300">登録</button>
                                    </td>
                                    <td><button id="reset"
                                            class="w-20 bg-red-100 rounded-lg p-1 m-1 hover:scale-120 hover:bg-red-300">リセット</button>
                                    </td>
                                    <td><button id="deltodo"
                                            class="w-20 bg-red-100 rounded-lg p-1 m-1 hover:scale-120 hover:bg-red-300">削除</button>
                                    </td>
                                </tr>
                            </table>



                        </div>

                        <button
                            class="inline-flex text-white bg-blue-500 border-0 py-1 px-4 focus:outline-none hover:bg-blue-600 rounded">Button</button>
                        <a class="text-blue-500 inline-flex items-center ml-4">Learn More
                            <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" class="w-4 h-4 ml-2" viewBox="0 0 24 24">
                                <path d="M5 12h14M12 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
    </section>

    <?php include 'footer.html'; ?>

</body>


<script type="module">
    // require('dotenv').config();
    // import 'dotenv/config';

    // import { GoogleGenAI } from 'https://esm.run/@google/genai';
    import {
        GoogleGenAI
    } from 'https://cdn.jsdelivr.net/npm/@google/genai@1.33.0/+esm';
    // import { GoogleGenerativeAI } from "https://esm.run/@google/generative-ai";
    const GEMINI_API_KEY = ""
    const ai = new GoogleGenAI({
        apiKey: GEMINI_API_KEY
    });

    $("#taskgen").on("click", function() {
        localStorage.setItem("gyoushu_", gyoushu.value);
        localStorage.setItem("kkibo_", kkibo.value);
        localStorage.setItem("shokushu_", shokushu.value);
        localStorage.setItem("bkibo_", bkibo.value);
        localStorage.setItem("shokui_", shokui.value);
        localStorage.setItem("bukasuu_", bukasuu.value);
        localStorage.setItem("tokui_", tokui.value);
        localStorage.setItem("nigate_", nigate.value);
        localStorage.setItem("hairyo_", hairyo.value);
        localStorage.setItem("lasttodo_", target.value);
        localStorage.setItem("lasttodotime_", targettime.value);

        async function main() {
            const requestq = "背景情報：会社の業種：" + gyoushu.value + "会社の規模：" + kkibo.value + "所属部署：" + shokushu.value + "部署の規模：" + bkibo.value + "現在の職位：" + shokui.value + "現在の職位：" + bukasuu.value +
                "やってほしいこと：「" + target.value + "」という業務について、管理職から担当者へ業務の作業指示を行います。合計で" + targettime.value + "時間程度の作業を想定しています。内容を整理して作業レベルに分解し、効率的な作業の順番と作業時間の配分を箇条書きで記載してほしい。 その他備考： 作業担当者が得意なこと：" + tokui.value + "作業担当者が苦手なこと：" +
                nigate.value + "その他配慮すべきこと：" + hairyo.value + "フォーマット・箇条書き 1項目30文字まで・項目数 10項目まで（9項目以下でも問題ありません。）・言語 日本語で・作業を行う順番で・項目の最初に「・Task」と01～10の数字をつけて・数字は01からの連番で・全体を100とした場合の作業時間の配分を01～99の整数でつける 例：・Task01_05_指示書を読んで内容を理解する。 項目ごとに改行をせず結果だけ返してください。";
            const response = await ai.models.generateContent({
                model: "gemini-2.5-flash",
                // model: "gemini-2.5-flash-lite",
                contents: requestq,
            });

            console.log(response.text);
            const taskStrin = response.text;
            // 生成AIに「改行をせず」と指示しても気まぐれに改行が入ってくるので、取得した文字列から改行を強制的に除去する。
            const taskString = taskStrin.replace(/\r?\n/g, "");

            function parseTasks(taskString) {
                // 1. 各タスクの区切り文字「・」で文字列を分割する
                //    最初の空文字列を排除するため、slice(1) を使用する
                const taskList = taskString.split('・').slice(1);

                // 2. 分割された各タスク文字列を解析し、オブジェクトに変換する
                const tasks = taskList.map(task => {
                    // 正規表現を使用して各要素をキャプチャする
                    // ^(Task\d{2})_(\d{2})_(.+)$ は以下の要素を意味する:
                    // ^      : 行頭
                    // (Task\d{2}) : 'Task'に続く2桁の数字 (タスクNo)
                    // _      : 区切り文字のアンダースコア
                    // (\d{2})  : 2桁の数字 (ウェイト)
                    // _      : 区切り文字のアンダースコア
                    // (.+)   : 残りのすべての文字 (作業内容)
                    // $      : 行末
                    const match = task.match(/^(Task\d{2})_(\d{2})_(.+)$/);

                    if (match) {
                        // マッチした場合、キャプチャグループから値を取り出しオブジェクトを作成する
                        return {
                            taskNo: match[1], // 例: "Task01"
                            weight: parseInt(match[2], 10), // 例: 10 (数値に変換)
                            content: match[3] // 例: "忘年会目的と基本方針を決定する。"
                        };
                    } else {
                        // マッチしなかった場合はnullなどを返すか、エラーハンドリングを行う
                        console.error("解析に失敗したタスク:", task);
                        return null;
                    }
                });

                // 解析に失敗した要素を除外する
                return tasks.filter(task => task !== null);
            }

            const parsedTasks = parseTasks(taskString);

            // 結果の確認
            console.log(parsedTasks);

            // return tasks;
            // }

            // 3. タスクデータを生成
            const taskData = parseTasks(taskString);

            // 4. オブジェクトをJSON文字列に変換
            const jsonData = JSON.stringify(taskData);

            // 5. LocalStorageに保存
            // キー名を 'gentasks' とします
            localStorage.setItem('gentasks', jsonData);

            console.log("タスクデータが LocalStorage に保存されました。");
            console.log("保存されたJSONデータ:", jsonData);


            const tasksget = localStorage.getItem('gentasks');
            console.log(tasksget);
            const parsedgettasks = JSON.parse(tasksget);
            console.log(parsedgettasks);
            console.log(parsedgettasks[0]["taskNo"]);

            if (parsedgettasks[0]["taskNo"] && parsedgettasks[0]["taskNo"] == "Task01") {
                const weight01 = parsedgettasks[0]["weight"];
                tl01w.value = weight01;
                const content01 = parsedgettasks[0]["content"];
                tl01con.value = content01;
            };
            if (parsedgettasks[1]["taskNo"] && parsedgettasks[1]["taskNo"] == "Task02") {
                const weight02 = parsedgettasks[1]["weight"];
                tl02w.value = weight02;
                const content02 = parsedgettasks[1]["content"];
                tl02con.value = content02;
            };
            if (parsedgettasks[2]["taskNo"] && parsedgettasks[2]["taskNo"] == "Task03") {
                const weight03 = parsedgettasks[2]["weight"];
                tl03w.value = weight03;
                const content03 = parsedgettasks[2]["content"];
                tl03con.value = content03;
            };
            if (parsedgettasks[3]["taskNo"] && parsedgettasks[3]["taskNo"] == "Task04") {
                const weight04 = parsedgettasks[3]["weight"];
                tl04w.value = weight04;
                const content04 = parsedgettasks[3]["content"];
                tl04con.value = content04;
            };
            if (parsedgettasks[4]["taskNo"] && parsedgettasks[4]["taskNo"] == "Task05") {
                const weight05 = parsedgettasks[4]["weight"];
                tl05w.value = weight05;
                const content05 = parsedgettasks[4]["content"];
                tl05con.value = content05;
            };
            if (parsedgettasks[5]["taskNo"] && parsedgettasks[5]["taskNo"] == "Task06") {
                const weight06 = parsedgettasks[5]["weight"];
                tl06w.value = weight06;
                const content06 = parsedgettasks[5]["content"];
                tl06con.value = content06;
            };
            if (parsedgettasks[6]["taskNo"] && parsedgettasks[6]["taskNo"] == "Task07") {
                const weight07 = parsedgettasks[6]["weight"];
                tl07w.value = weight07;
                const content07 = parsedgettasks[6]["content"];
                tl07con.value = content07;
            };
            if (parsedgettasks[7]["taskNo"] && parsedgettasks[7]["taskNo"] == "Task08") {
                const weight08 = parsedgettasks[7]["weight"];
                tl08w.value = weight08;
                const content08 = parsedgettasks[7]["content"];
                tl08con.value = content08;
            };
            if (parsedgettasks[8]["taskNo"] && parsedgettasks[8]["taskNo"] == "Task09") {
                const weight09 = parsedgettasks[8]["weight"];
                tl09w.value = weight09;
                const content09 = parsedgettasks[8]["content"];
                tl09con.value = content09;
            };
            if (parsedgettasks[9]["taskNo"] && parsedgettasks[9]["taskNo"] == "Task10") {
                const weight10 = parsedgettasks[9]["weight"];
                tl10w.value = weight10;
                const content10 = parsedgettasks[9]["content"];
                tl10con.value = content10;
            };
        }
        main();

    });


    //リセット クリックイベント
    $("#reset").on("click", function() {
        const lasttodo_ = localStorage.getItem("lasttodo_");
        target.value = lasttodo_;
        const targettime_ = localStorage.getItem("lasttodotime_");
        targettime.value = targettime_;
        const tasksget = localStorage.getItem('gentasks');
        console.log(tasksget);
        const parsedgettasks = JSON.parse(tasksget);
        console.log(parsedgettasks);
        console.log(parsedgettasks[0]["taskNo"]);

        if (parsedgettasks[0]["taskNo"] && parsedgettasks[0]["taskNo"] == "Task01") {
            const weight01 = parsedgettasks[0]["weight"];
            tl01w.value = weight01;
            const content01 = parsedgettasks[0]["content"];
            tl01con.value = content01;
        };
        if (parsedgettasks[1]["taskNo"] && parsedgettasks[1]["taskNo"] == "Task02") {
            const weight02 = parsedgettasks[1]["weight"];
            tl02w.value = weight02;
            const content02 = parsedgettasks[1]["content"];
            tl02con.value = content02;
        };
        if (parsedgettasks[2]["taskNo"] && parsedgettasks[2]["taskNo"] == "Task03") {
            const weight03 = parsedgettasks[2]["weight"];
            tl03w.value = weight03;
            const content03 = parsedgettasks[2]["content"];
            tl03con.value = content03;
        };
        if (parsedgettasks[3]["taskNo"] && parsedgettasks[3]["taskNo"] == "Task04") {
            const weight04 = parsedgettasks[3]["weight"];
            tl04w.value = weight04;
            const content04 = parsedgettasks[3]["content"];
            tl04con.value = content04;
        };
        if (parsedgettasks[4]["taskNo"] && parsedgettasks[4]["taskNo"] == "Task05") {
            const weight05 = parsedgettasks[4]["weight"];
            tl05w.value = weight05;
            const content05 = parsedgettasks[4]["content"];
            tl05con.value = content05;
        };
        if (parsedgettasks[5]["taskNo"] && parsedgettasks[5]["taskNo"] == "Task06") {
            const weight06 = parsedgettasks[5]["weight"];
            tl06w.value = weight06;
            const content06 = parsedgettasks[5]["content"];
            tl06con.value = content06;
        };
        if (parsedgettasks[6]["taskNo"] && parsedgettasks[6]["taskNo"] == "Task07") {
            const weight07 = parsedgettasks[6]["weight"];
            tl07w.value = weight07;
            const content07 = parsedgettasks[6]["content"];
            tl07con.value = content07;
        };
        if (parsedgettasks[7]["taskNo"] && parsedgettasks[7]["taskNo"] == "Task08") {
            const weight08 = parsedgettasks[7]["weight"];
            tl08w.value = weight08;
            const content08 = parsedgettasks[7]["content"];
            tl08con.value = content08;
        };
        if (parsedgettasks[8]["taskNo"] && parsedgettasks[8]["taskNo"] == "Task09") {
            const weight09 = parsedgettasks[8]["weight"];
            tl09w.value = weight09;
            const content09 = parsedgettasks[8]["content"];
            tl09con.value = content09;
        };
        if (parsedgettasks[9]["taskNo"] && parsedgettasks[9]["taskNo"] == "Task10") {
            const weight10 = parsedgettasks[9]["weight"];
            tl10w.value = weight10;
            const content10 = parsedgettasks[9]["content"];
            tl10con.value = content10;
        };

    });

    for (let i = 0; i < localStorage.length; i++) {
        const todono_ = document.getElementById("todono").value;
        const key = localStorage.key(i); //KEY名を取得
        const storagevalue = localStorage.getItem(key); //Valueを取得
        const partBeforeUnderscore = key.split('_')[0];
        const partAferUnderscore = key.split('_')[1];
        if (partBeforeUnderscore == todono.value) {
            const inputElement = document.getElementById(partAferUnderscore);
            if (inputElement && inputElement.tagName.toLowerCase() === 'input') {
                inputElement.value = storagevalue;
                console.log(`Key "${key}" processed. Set input #${partAferUnderscore} value to "${storagevalue}".`);
            }
            if (inputElement && inputElement.tagName.toLowerCase() === "textarea") {
                inputElement.value = storagevalue;
                console.log(`Key "${key}" processed. Set input #${partAferUnderscore} value to "${storagevalue}".`);
            }
            if (inputElement && inputElement.type == "checkbox" && storagevalue == "true") {
                inputElement.checked = true;
                console.log(`Key "${key}" processed. Set input #${partAferUnderscore} value to "${storagevalue}".`);
            }
        }
    }
</script>


<script>
    window.onload = function() {
        for (let i = 0; i < localStorage.length; i++) {
            const key = localStorage.key(i); //KEY名を取得
            const storagevalue = localStorage.getItem(key); //Valueを取得
            if (storagevalue && key == 'gyoushu_') {
                gyoushu.value = storagevalue;
            }
            if (storagevalue && key == 'kkibo_') {
                kkibo.value = storagevalue;
            }
            if (storagevalue && key == 'shokushu_') {
                shokushu.value = storagevalue;
            }
            if (storagevalue && key == 'bkibo_') {
                bkibo.value = storagevalue;
            }
            if (storagevalue && key == 'shokui_') {
                shokui.value = storagevalue;
            }
            if (storagevalue && key == 'bukasuu_') {
                bukasuu.value = storagevalue;
            }
            if (storagevalue && key == 'tokui_') {
                tokui.value = storagevalue;
            }
            if (storagevalue && key == 'nigate_') {
                nigate.value = storagevalue;
            }
            if (storagevalue && key == 'hairyo_') {
                hairyo.value = storagevalue;
            }
        }
    };
</script>


</html>