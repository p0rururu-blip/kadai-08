<?php





?>

<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TODOリスト MySQL版</title>
    <script src="js/jquery-2.1.3.min.js"></script>
    <link rel="stylesheet" href="css/sample.css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

    <?php include 'header.html'; ?>

    <main>
        <section class="text-gray-600 body-font mx-auto w-260">
            <div class="container px-5 mx-auto flex flex-wrap">
                <div class="flex border-2 rounded-lg border-gray-200 border-opacity-50 p-8">
                    <div
                        class="w-16 h-16 sm:mr-8 sm:mb-0 mb-4 inline-flex items-center justify-center rounded-full bg-blue-100 text-blue-500">
                        <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" class="w-10 h-10" viewBox="0 0 24 24">
                            <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                    <div class="flex-grow">
                        <h2 class="text-gray-900 text-lg title-font font-medium mb-3">Chat欄</h2>
                        <div class="container px-5 mx-auto flex flex-wrap">
                            <div class="p-4 lg:w-1/2 md:w-full">
                                名前：<input type="text" id="uname" class="bg-blue-100 rounded-lg w-60">
                                <p class="text-light text-xs ml-10 m-3 text-gray-500">チャットに記入する名前を入力してください。</p>
                            </div>
                            <div class="p-4 lg:w-1/2 md:w-full bg-gray-100 rounded-lg ">
                                <textarea id="text" cols="40" rows="3" class="bg-blue-100 rounded-lg"
                                    placeholder="進捗報告のほか、その時の気分。皆に伝えたいこと等を自由に記入してください。（Enterを押すと送信されます。注意！）"></textarea>
                                <button id="send"
                                    class="w-20 bg-blue-200 rounded-lg p-1 m-1 hover:scale-120 hover:bg-blue-300">送信</button>
                            </div>
                            <div id="output" style="overflow: auto;height: 200px;"
                                class="w-full bg-yellow-50 m-2 rounded-lg "></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="text-gray-600 body-font">
            <div class="container px-5 py-24 mx-auto flex flex-wrap">
                <div class="flex flex-wrap -m-4">
                    <div class="p-4 lg:w-1/2 md:w-full">
                        <div
                            class="flex border-2 rounded-lg border-gray-200 border-opacity-50 p-8 sm:flex-row flex-col">
                            <div
                                class="w-16 h-16 sm:mr-8 sm:mb-0 mb-4 inline-flex items-center justify-center rounded-full bg-blue-100 text-blue-500 flex-shrink-0">
                                <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" class="w-8 h-8" viewBox="0 0 24 24">
                                    <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1zM4 22v-7"></path>
                                </svg>
                            </div>
                            <div class="flex-grow">
                                <h2 class="text-gray-900 text-lg title-font font-medium mb-3">TODOリスト</h2>
                                <p class="leading-relaxed text-base">TODO一覧の確認と、タスク数の確認ができます。</p>
                                <a class="mt-3 text-blue-500 inline-flex items-center" href="todolist.php">
                                    <svg fill="none" stroke="currentColor" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2" class="w-4 h-4 ml-2"
                                        viewBox="0 0 24 24">
                                        <path d="M5 12h14M12 5l7 7-7 7"></path>
                                    </svg>
                                    TODO一覧画面
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="p-4 lg:w-1/2 md:w-full">
                        <div
                            class="flex border-2 rounded-lg border-gray-200 border-opacity-50 p-8 sm:flex-row flex-col">
                            <div
                                class="w-16 h-16 sm:mr-8 sm:mb-0 mb-4 inline-flex items-center justify-center rounded-full bg-blue-100 text-blue-500 flex-shrink-0">
                                <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" class="w-10 h-10" viewBox="0 0 24 24">
                                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                                </svg>
                            </div>
                            <div class="flex-grow">
                                <h2 class="text-gray-900 text-lg title-font font-medium mb-3">todo「新規」入力画面</h2>
                                <p class="leading-relaxed text-base">新しいTODOの登録およびサブタスクの登録ができます。</p>
                                <a class="mt-3 text-blue-500 inline-flex items-center" href="todoinput.php">
                                    <svg fill="none" stroke="currentColor" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2" class="w-4 h-4 ml-2"
                                        viewBox="0 0 24 24">
                                        <path d="M5 12h14M12 5l7 7-7 7"></path>
                                    </svg>
                                    TODO「新規」入力画面
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="p-4 lg:w-1/2 md:w-full">
                        <div
                            class="flex border-2 rounded-lg border-gray-200 border-opacity-50 p-8 sm:flex-row flex-col">
                            <div
                                class="w-16 h-16 sm:mr-8 sm:mb-0 mb-4 inline-flex items-center justify-center rounded-full bg-blue-100 text-blue-500 flex-shrink-0">
                                <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" class="w-10 h-10" viewBox="0 0 24 24">
                                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M23 21v-2a4 4 0 00-3-3.87m-4-12a4 4 0 010 7.75"></path>
                                    <!-- <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path> -->
                                </svg>
                            </div>
                            <div class="flex-grow">
                                <h2 class="text-gray-900 text-lg title-font font-medium mb-3">タスク自動生成（試験中）</h2>
                                <p class="leading-relaxed text-base">TODOを入力すると、タスクを自動生成します。</p>
                                <a class="mt-3 text-blue-500 inline-flex items-center" href="autotasks.php">
                                    <svg fill="none" stroke="currentColor" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2" class="w-4 h-4 ml-2"
                                        viewBox="0 0 24 24">
                                        <path d="M5 12h14M12 5l7 7-7 7"></path>
                                    </svg>
                                    タスク自動生成（試験中）
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="p-4 lg:w-1/2 md:w-full">
                        <div
                            class="flex border-2 rounded-lg border-gray-200 border-opacity-50 p-8 sm:flex-row flex-col">
                            <div
                                class="w-16 h-16 sm:mr-8 sm:mb-0 mb-4 inline-flex items-center justify-center rounded-full bg-blue-100 text-blue-500 flex-shrink-0">
                                <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" class="w-10 h-10" viewBox="0 0 24 24">
                                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M23 21v-2a4 4 0 00-3-3.87m-4-12a4 4 0 010 7.75"></path>
                                    <!-- <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path> -->
                                </svg>
                            </div>
                            <div class="flex-grow">
                                <h2 class="text-gray-900 text-lg title-font font-medium mb-3">都道府県アンケート</h2>
                                <p class="leading-relaxed text-base">都道府県に関するアンケートにご協力ください</p>
                                <a class="mt-3 text-blue-500 inline-flex items-center" href="question.php">
                                    <svg fill="none" stroke="currentColor" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2" class="w-4 h-4 ml-2"
                                        viewBox="0 0 24 24">
                                        <path d="M5 12h14M12 5l7 7-7 7"></path>
                                    </svg>
                                    都道府県アンケート
                                </a>
                                <a class="mt-3 text-blue-500 inline-flex items-center" href="view.php">
                                    <svg fill="none" stroke="currentColor" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2" class="w-4 h-4 ml-2"
                                        viewBox="0 0 24 24">
                                        <path d="M5 12h14M12 5l7 7-7 7"></path>
                                    </svg>
                                    結果表示サイト
                                </a>
                                <a class="mt-3 text-blue-200 inline-flex items-center text-xs" href="question2.php">
                                    <svg fill="none" stroke="currentColor" stroke-linecap="round"
                                        stroke-linejoin="round" stroke-width="2" class="w-4 h-4 ml-2"
                                        viewBox="0 0 24 24">
                                        <path d="M5 12h14M12 5l7 7-7 7"></path>
                                    </svg>
                                    (こっそり)ダミーデータ作成用サイト
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>



        <div class="circle-container">
            <div class="input-wrapper">
                <input type="text" class="circular-input" maxlength="1">
            </div>
            <div class="input-wrapper">
                <input type="text" class="circular-input" maxlength="1">
            </div>
            <div class="input-wrapper">
                <input type="text" class="circular-input" maxlength="1">
            </div>
            <div class="input-wrapper">
                <input type="text" class="circular-input" maxlength="1">
            </div>
            <div class="input-wrapper">
                <input type="text" class="circular-input" maxlength="1">
            </div>
        </div>





    </main>

    <?php include 'footer.html'; ?>



</body>

<script type="module">
    // Import the functions you need from the SDKs you need
    import {
        initializeApp
    } from "https://www.gstatic.com/firebasejs/12.6.0/firebase-app.js";
    import {
        getDatabase,
        ref,
        push,
        set,
        onChildAdded,
        remove,
        onChildRemoved
    }
    from "https://www.gstatic.com/firebasejs/12.6.0/firebase-database.js";
    // TODO: Add SDKs for Firebase products that you want to use
    // https://firebase.google.com/docs/web/setup#available-libraries

    // Your web app's Firebase configuration
    const firebaseConfig = {
    };
    // Initialize Firebase
    const app = initializeApp(firebaseConfig);
    const db = getDatabase(app); // RealtimeDatabase使うよ
    const dbRef = ref(db, "todolist"); // RealtimeDatabase"todolist"を使うよ

    window.onload = function() {
        for (let i = 0; i < localStorage.length; i++) {
            const key = localStorage.key(i); //KEY名を取得
            const storagevalue = localStorage.getItem(key); //Valueを取得
            if (storagevalue && key == 'chatname') {
                uname.value = storagevalue;
            }
        };

    }

    //データ登録(Click)
    $("#send").on("click", function() {
        let now = new Date();
        let nowmont = now.getMonth();
        let nowmonth = nowmont + 1;
        let nowdate = now.getDate();
        let nowhour = now.getHours();
        let nowminutes = now.getMinutes();
        let nowseconds = now.getSeconds();
        let inputtime = nowmonth + "月" + nowdate + "日" + nowhour + ":" + nowminutes + ":" + nowseconds;
        console.log(inputtime);
        const msg = {
            uname: $("#uname").val(),
            text: $("#text").val(),
            datetime: inputtime
        }
        const newPostRef = push(dbRef); //ユニークKEYを生成
        set(newPostRef, msg); //"chat"にユニークKEYをつけてオブジェクトデータを登録
        localStorage.setItem("chatname", uname.value);
    });

    //データ登録(Enter)
    $("#text").on("keydown", function(e) {
        console.log(e); //e変数の中身を確認！！
        let now = new Date();
        let nowmont = now.getMonth();
        let nowmonth = nowmont + 1;
        let nowdate = now.getDate();
        let nowhour = now.getHours();
        let nowminutes = now.getMinutes();
        let nowseconds = now.getSeconds();
        let inputtime = nowmonth + "月" + nowdate + "日" + nowhour + ":" + nowminutes + ":" + nowseconds;
        console.log(inputtime);
        if (e.keyCode == 13) { //EnterKey=13
            const msg = {
                uname: $("#uname").val(),
                text: $("#text").val(),
                datetime: inputtime
            }
            const newPostRef = push(dbRef); //ユニークKEYを生成
            set(newPostRef, msg); //"chat"にユニークKEYをつけてオブジェクトデータを登録
            localStorage.setItem("chatname", uname.value);
        }
    });

    //最初にデータ取得＆onSnapshotでリアルタイムにデータを取得
    onChildAdded(dbRef, function(data) {
        const msg = data.val(); //オブジェクトデータを取得し、変数msgに代入
        const key = data.key; //データのユニークキー（削除や更新に使用可能）
        //表示用テキスト・HTMLを作成
        let h = '<p><span class="font-light text-xs">(';
        h += msg.datetime;
        h += '</span>)<span class="text-red-700 font-bold">';
        h += msg.uname;
        h += '</span><span class="text-blue-900">[より]</span>　';
        h += msg.text;
        $("#output").prepend(h); //#outputの最初に追加
    });
</script>


</html>