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


        <section class="text-gray-600 body-font">
            <div class="container px-5 py-24 mx-auto flex flex-wrap items-center">
                <div class="lg:w-3/5 md:w-1/2 md:pr-16 lg:pr-0 pr-0">
                    <h1 class="title-font font-medium text-3xl text-gray-900">Todo管理アプリへようこそ</h1>
                    <p class="leading-relaxed mt-4">Todo管理を利用するために、ユーザー登録をお願いします。</p>
                </div>

                <div class="lg:w-2/6 md:w-1/2 bg-gray-100 rounded-lg p-8 flex flex-col md:ml-auto w-full mt-10 md:mt-0">
                    <h2 class="text-gray-900 text-lg font-medium title-font mb-5">ユーザー登録</h2>
                    <form action="userinsert.php" method="post">

                        <div class="relative mb-4">
                            <label for="full_name" class="leading-7 text-sm text-gray-600">氏名（姓と名の間は全角スペース）</label>
                            <input type="text" id="full_name" name="full_name" class="w-full bg-white rounded border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                        </div>
                        <div class="relative mb-4">
                            <label for="email" class="leading-7 text-sm text-gray-600">Email</label>
                            <input type="email" id="email" name="email" class="w-full bg-white rounded border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                        </div>
                        <div class="relative mb-4">
                            <label for="userid" class="leading-7 text-sm text-gray-600">ログインID(半角英数のみ)</label>
                            <input type="text" id="userid" name="userid" pattern="[a-zA-Z0-9]+" title="半角英数字のみ使用できます" class="w-full bg-white rounded border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                        </div>
                        <div class="relative mb-4">
                            <label for="pw" class="leading-7 text-sm text-gray-600">パスワード(半角英数のみ)</label>
                            <input type="text" id="pw" name="pw" pattern="[a-zA-Z0-9]+" title="半角英数字のみ使用できます" class="w-full bg-white rounded border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                        </div>
                        <div class="relative mb-4">
                            <label for="dispname" class="leading-7 text-sm text-gray-600">表示名称・ニックネーム</label>
                            <input type="text" id="dispname" name="dispname" class="w-full bg-white rounded border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                        </div>
                        <div class="relative mb-4">
                            <label for="level" class="leading-7 text-sm text-gray-600">権限</label>
                            <select id="level" name="level" class="w-full bg-white rounded border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                                <option value="0">一般ユーザー</option>
                                <option value="1">管理職</option>
                                <option value="2">システム管理者</option>

                        </div>
                        <input type="submit" class="mt-7 text-white bg-blue-500 border-0 py-2 px-8 focus:outline-none hover:bg-blue-600 rounded text-lg" value="送信">
                        <p class="text-xs text-gray-500 mt-3">認証については簡易的な実装です。</p>
                    </form>
                </div>
            </div>
        </section>



    </main>

    <?php include 'footer.html'; ?>



</body>

<script>



</script>


</html>