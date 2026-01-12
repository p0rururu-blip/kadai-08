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
            <div class="container px-5 py-24 mx-auto">
                <div class="flex flex-col text-center w-full mb-12">
                    <h1 class="sm:text-3xl text-2xl font-medium title-font mb-4 text-gray-900">ログイン画面</h1>
                    <p class="lg:w-2/3 mx-auto leading-relaxed text-base">Todo管理を行うため、ログインをしてください。</p>
                </div>
                <form name="login" action="login_act.php" method="post">

                    <div class="flex lg:w-2/3 w-full sm:flex-row flex-col mx-auto px-8 sm:space-x-4 sm:space-y-0 space-y-4 sm:px-0 items-end">
                        <div class="relative flex-grow w-full">
                            <label for="userid" class="leading-7 text-sm text-gray-600">userid</label>
                            <input type="text" id="userid" name="userid" pattern="[a-zA-Z0-9]+" title="半角英数字のみ使用できます" class="w-full bg-white rounded border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                        </div>
                        <div class="relative flex-grow w-full">
                            <label for="pw" class="leading-7 text-sm text-gray-600">パスワード</label>
                            <input type="text" id="pw" name="pw" pattern="[a-zA-Z0-9]+" title="半角英数字のみ使用できます" class="w-full bg-white rounded border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                        </div>
                        <button class="text-white bg-blue-500 border-0 py-2 px-8 focus:outline-none hover:bg-blue-600 rounded text-lg">Button</button>
                    </div>
                </form>
            </div>
        </section>


    </main>

    <?php include 'footer.html'; ?>



</body>

<script>



</script>


</html>