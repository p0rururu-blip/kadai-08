<html>

<head>
    <title>アンケート入力画面</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>都道府県アンケート入力画面</title>
    <script src="js/jquery-2.1.3.min.js"></script>
    <link rel="stylesheet" href="css/sample.css">
    <!-- <script src="/js/autotasks.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>

    <?php include 'header.html'; ?>

    <section class="text-gray-600 body-font">
        <div class="container px-5 py-2 mx-auto">
            <div class="flex flex-col text-center w-full mb-12">
                <h1 class="sm:text-3xl text-2xl font-medium title-font mb-4 text-gray-900">【アンケート】都道府県に関するアンケートにご協力ください。</h1>
            </div>
            <div class="flex flex-col text-center w-full mb-12">
                <p class="lg:w-2/3 mx-auto leading-relaxed text-base">はじめに、あなたに関する情報を記入してください。</p>
            </div>
            <form action="write.php" method="post">
                <div class="flex lg:w-2/3 w-full sm:flex-row flex-col mx-auto px-8 sm:space-x-4 sm:px-0 items-end">
                    <div class="relative flex-grow">
                        <label for="age" class="leading-7 text-sm text-gray-600">あなたの年齢（区分）</label>
                        <select id="age" name="age" class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-blue-500 focus:bg-transparent focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                            <option value="" selected>選択してください</option>
                            <option value="01～10歳">1～10歳</option>
                            <option value="11～20歳">11～20歳</option>
                            <option value="21～30歳">21～30歳</option>
                            <option value="31～40歳">31～40歳</option>
                            <option value="41～50歳">41～50歳</option>
                            <option value="51～60歳">51～60歳</option>
                            <option value="61～70歳">61～70歳</option>
                            <option value="71～80歳">71～80歳</option>
                            <option value="81歳以上">81歳以上</option>
                        </select>
                    </div>
                    <div class="relative flex-grow">
                        <label for="sex" class="leading-7 text-sm text-gray-600">あなたの性別</label>
                        <select id="sex" name="sex" class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-blue-500 focus:bg-transparent focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                            <option value="" selected>選択してください</option>
                            <option value="男性">男性</option>
                            <option value="女性">女性</option>
                            <option value="その他">その他</option>
                        </select>
                    </div>
                    <div class="relative flex-grow">
                        <label for="birthpref" class="leading-7 text-sm text-gray-600">出身都道府県</label>
                        <select id="birthpref" name="birthpref" class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-blue-500 focus:bg-transparent focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                            <option value="" selected>選択してください</option>
                            <option value="01 北海道">01 北海道</option>
                            <option value="02 青森県">02 青森県</option>
                            <option value="03 岩手県">03 岩手県</option>
                            <option value="04 宮城県">04 宮城県</option>
                            <option value="05 秋田県">05 秋田県</option>
                            <option value="06 山形県">06 山形県</option>
                            <option value="07 福島県">07 福島県</option>
                            <option value="08 茨城県">08 茨城県</option>
                            <option value="09 栃木県">09 栃木県</option>
                            <option value="10 群馬県">10 群馬県</option>
                            <option value="11 埼玉県">11 埼玉県</option>
                            <option value="12 千葉県">12 千葉県</option>
                            <option value="13 東京都">13 東京都</option>
                            <option value="14 神奈川県">14 神奈川県</option>
                            <option value="15 新潟県">15 新潟県</option>
                            <option value="16 富山県">16 富山県</option>
                            <option value="17 石川県">17 石川県</option>
                            <option value="18 福井県">18 福井県</option>
                            <option value="19 山梨県">19 山梨県</option>
                            <option value="20 長野県">20 長野県</option>
                            <option value="21 岐阜県">21 岐阜県</option>
                            <option value="22 静岡県">22 静岡県</option>
                            <option value="22 静岡県">22 静岡県</option>
                            <option value="23 愛知県">23 愛知県</option>
                            <option value="24 三重県">24 三重県</option>
                            <option value="25 滋賀県">25 滋賀県</option>
                            <option value="26 京都府">26 京都府</option>
                            <option value="27 大阪府">27 大阪府</option>
                            <option value="28 兵庫県">28 兵庫県</option>
                            <option value="29 奈良県">29 奈良県</option>
                            <option value="30 和歌山県">30 和歌山県</option>
                            <option value="31 鳥取県">31 鳥取県</option>
                            <option value="32 島根県">32 島根県</option>
                            <option value="33 岡山県">33 岡山県</option>
                            <option value="34 広島県">34 広島県</option>
                            <option value="35 山口県">35 山口県</option>
                            <option value="36 徳島県">36 徳島県</option>
                            <option value="37 香川県">37 香川県</option>
                            <option value="38 愛媛県">38 愛媛県</option>
                            <option value="39 高知県">39 高知県</option>
                            <option value="40 福岡県">40 福岡県</option>
                            <option value="41 佐賀県">41 佐賀県</option>
                            <option value="42 長崎県">42 長崎県</option>
                            <option value="43 熊本県">43 熊本県</option>
                            <option value="44 大分県">44 大分県</option>
                            <option value="45 宮崎県">45 宮崎県</option>
                            <option value="46 鹿児島県">46 鹿児島県</option>
                            <option value="47 沖縄県">47 沖縄県</option>
                            <option value="その他、国外等">その他、国外等</option>
                        </select>
                    </div>
                    <div class="relative flex-grow">
                        <label for="curpref" class="leading-7 text-sm text-gray-600">在住都道府県</label>
                        <select id="curpref" name="curpref" class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-blue-500 focus:bg-transparent focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                            <option value="" selected>選択してください</option>
                            <option value="01 北海道">01 北海道</option>
                            <option value="02 青森県">02 青森県</option>
                            <option value="03 岩手県">03 岩手県</option>
                            <option value="04 宮城県">04 宮城県</option>
                            <option value="05 秋田県">05 秋田県</option>
                            <option value="06 山形県">06 山形県</option>
                            <option value="07 福島県">07 福島県</option>
                            <option value="08 茨城県">08 茨城県</option>
                            <option value="09 栃木県">09 栃木県</option>
                            <option value="10 群馬県">10 群馬県</option>
                            <option value="11 埼玉県">11 埼玉県</option>
                            <option value="12 千葉県">12 千葉県</option>
                            <option value="13 東京都">13 東京都</option>
                            <option value="14 神奈川県">14 神奈川県</option>
                            <option value="15 新潟県">15 新潟県</option>
                            <option value="16 富山県">16 富山県</option>
                            <option value="17 石川県">17 石川県</option>
                            <option value="18 福井県">18 福井県</option>
                            <option value="19 山梨県">19 山梨県</option>
                            <option value="20 長野県">20 長野県</option>
                            <option value="21 岐阜県">21 岐阜県</option>
                            <option value="22 静岡県">22 静岡県</option>
                            <option value="22 静岡県">22 静岡県</option>
                            <option value="23 愛知県">23 愛知県</option>
                            <option value="24 三重県">24 三重県</option>
                            <option value="25 滋賀県">25 滋賀県</option>
                            <option value="26 京都府">26 京都府</option>
                            <option value="27 大阪府">27 大阪府</option>
                            <option value="28 兵庫県">28 兵庫県</option>
                            <option value="29 奈良県">29 奈良県</option>
                            <option value="30 和歌山県">30 和歌山県</option>
                            <option value="31 鳥取県">31 鳥取県</option>
                            <option value="32 島根県">32 島根県</option>
                            <option value="33 岡山県">33 岡山県</option>
                            <option value="34 広島県">34 広島県</option>
                            <option value="35 山口県">35 山口県</option>
                            <option value="36 徳島県">36 徳島県</option>
                            <option value="37 香川県">37 香川県</option>
                            <option value="38 愛媛県">38 愛媛県</option>
                            <option value="39 高知県">39 高知県</option>
                            <option value="40 福岡県">40 福岡県</option>
                            <option value="41 佐賀県">41 佐賀県</option>
                            <option value="42 長崎県">42 長崎県</option>
                            <option value="43 熊本県">43 熊本県</option>
                            <option value="44 大分県">44 大分県</option>
                            <option value="45 宮崎県">45 宮崎県</option>
                            <option value="46 鹿児島県">46 鹿児島県</option>
                            <option value="47 沖縄県">47 沖縄県</option>
                            <option value="その他、国外等">その他、国外等</option>
                        </select>
                    </div>

                </div>
                <div class="flex flex-col text-center w-full mb-12">
                    <p class="lg:w-2/3 mx-auto mt-10 leading-relaxed text-base">次に、あなたの「都道府県に関する思い、意識」を入力してください。</p>
                </div>

                <div class="flex lg:w-2/3 w-full sm:flex-row flex-col mx-auto px-8 sm:space-x-4 sm:px-0 items-end">
                    <div class="relative flex-grow w-2/5">
                        <label for="birthplike" class="leading-7 text-sm text-gray-600">出身都道府県は好きですか？</label>
                        <select id="birthplike" name="birthplike" class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-blue-500 focus:bg-transparent focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                            <option value="" selected>選択してください</option>
                            <option value="01_とても好き">とても好き</option>
                            <option value="02_少し好き">少し好き</option>
                            <option value="03_好きでも嫌いでもない">好きでも嫌いでもない</option>
                            <option value="04_少し嫌い">少し嫌い</option>
                            <option value="05_とても嫌い">とても嫌い</option>
                        </select>
                    </div>
                    <div class="relative flex-grow w-full">
                        <label for="birthreason" class="leading-7 text-sm text-gray-600">その理由を記入してください</label>
                        <input type="text" id="birthreason" name="birthreason" class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-blue-500 focus:bg-transparent focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                    </div>
                </div>
                <div class="flex lg:w-2/3 w-full sm:flex-row flex-col mx-auto px-8 sm:space-x-4 sm:px-0 items-end">

                    <div class="relative flex-grow w-2/5">
                        <label for="curlike" class="leading-7 text-sm text-gray-600">現在住んでいる都道府県は好きですか？</label>
                        <select id="curlike" name="curlike" class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-blue-500 focus:bg-transparent focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                            <option value="" selected>選択してください</option>
                            <option value="01_とても好き">とても好き</option>
                            <option value="02_少し好き">少し好き</option>
                            <option value="03_好きでも嫌いでもない">好きでも嫌いでもない</option>
                            <option value="04_少し嫌い">少し嫌い</option>
                            <option value="05_とても嫌い">とても嫌い</option>
                        </select>
                    </div>
                    <div class="relative flex-grow w-full">
                        <label for="curreason" class="leading-7 text-sm text-gray-600">その理由を記入してください</label>
                        <input type="text" id="curreason" name="curreason" class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-blue-500 focus:bg-transparent focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                    </div>
                </div>

                <div class="flex lg:w-2/3 w-full sm:flex-row flex-col mx-auto px-8 sm:space-x-4 sm:px-0 items-end">

                    <div class="relative flex-grow w-2/5">
                        <label for="gotop" class="leading-7 text-sm text-gray-600">一番旅行に行きたい都道府県を選択してください。</label>
                        <select id="gotop" name="gotop" class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-blue-500 focus:bg-transparent focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                            <option value="" selected>選択してください</option>
                            <option value="01 北海道">01 北海道</option>
                            <option value="02 青森県">02 青森県</option>
                            <option value="03 岩手県">03 岩手県</option>
                            <option value="04 宮城県">04 宮城県</option>
                            <option value="05 秋田県">05 秋田県</option>
                            <option value="06 山形県">06 山形県</option>
                            <option value="07 福島県">07 福島県</option>
                            <option value="08 茨城県">08 茨城県</option>
                            <option value="09 栃木県">09 栃木県</option>
                            <option value="10 群馬県">10 群馬県</option>
                            <option value="11 埼玉県">11 埼玉県</option>
                            <option value="12 千葉県">12 千葉県</option>
                            <option value="13 東京都">13 東京都</option>
                            <option value="14 神奈川県">14 神奈川県</option>
                            <option value="15 新潟県">15 新潟県</option>
                            <option value="16 富山県">16 富山県</option>
                            <option value="17 石川県">17 石川県</option>
                            <option value="18 福井県">18 福井県</option>
                            <option value="19 山梨県">19 山梨県</option>
                            <option value="20 長野県">20 長野県</option>
                            <option value="21 岐阜県">21 岐阜県</option>
                            <option value="22 静岡県">22 静岡県</option>
                            <option value="22 静岡県">22 静岡県</option>
                            <option value="23 愛知県">23 愛知県</option>
                            <option value="24 三重県">24 三重県</option>
                            <option value="25 滋賀県">25 滋賀県</option>
                            <option value="26 京都府">26 京都府</option>
                            <option value="27 大阪府">27 大阪府</option>
                            <option value="28 兵庫県">28 兵庫県</option>
                            <option value="29 奈良県">29 奈良県</option>
                            <option value="30 和歌山県">30 和歌山県</option>
                            <option value="31 鳥取県">31 鳥取県</option>
                            <option value="32 島根県">32 島根県</option>
                            <option value="33 岡山県">33 岡山県</option>
                            <option value="34 広島県">34 広島県</option>
                            <option value="35 山口県">35 山口県</option>
                            <option value="36 徳島県">36 徳島県</option>
                            <option value="37 香川県">37 香川県</option>
                            <option value="38 愛媛県">38 愛媛県</option>
                            <option value="39 高知県">39 高知県</option>
                            <option value="40 福岡県">40 福岡県</option>
                            <option value="41 佐賀県">41 佐賀県</option>
                            <option value="42 長崎県">42 長崎県</option>
                            <option value="43 熊本県">43 熊本県</option>
                            <option value="44 大分県">44 大分県</option>
                            <option value="45 宮崎県">45 宮崎県</option>
                            <option value="46 鹿児島県">46 鹿児島県</option>
                            <option value="47 沖縄県">47 沖縄県</option>
                            <option value="その他、国外等">その他、国外等</option>
                        </select>
                    </div>
                    <div class="relative flex-grow w-full">
                        <label for="gotoreason" class="leading-7 text-sm text-gray-600">その理由を記入してください</label>
                        <input type="text" id="gotoreason" name="gotoreason" class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-blue-500 focus:bg-transparent focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                    </div>

                </div>
                <div class="flex lg:w-2/3 w-full sm:flex-row flex-col mx-auto px-8 sm:space-x-4 sm:px-0 items-end">

                    <div class="relative flex-grow w-2/5">
                        <label for="livep" class="leading-7 text-sm text-gray-600">引っ越すとしたらどの都道府県が良いですか？</label>
                        <select id="livep" name="livep" class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-blue-500 focus:bg-transparent focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                            <option value="" selected>選択してください</option>
                            <option value="01 北海道">01 北海道</option>
                            <option value="02 青森県">02 青森県</option>
                            <option value="03 岩手県">03 岩手県</option>
                            <option value="04 宮城県">04 宮城県</option>
                            <option value="05 秋田県">05 秋田県</option>
                            <option value="06 山形県">06 山形県</option>
                            <option value="07 福島県">07 福島県</option>
                            <option value="08 茨城県">08 茨城県</option>
                            <option value="09 栃木県">09 栃木県</option>
                            <option value="10 群馬県">10 群馬県</option>
                            <option value="11 埼玉県">11 埼玉県</option>
                            <option value="12 千葉県">12 千葉県</option>
                            <option value="13 東京都">13 東京都</option>
                            <option value="14 神奈川県">14 神奈川県</option>
                            <option value="15 新潟県">15 新潟県</option>
                            <option value="16 富山県">16 富山県</option>
                            <option value="17 石川県">17 石川県</option>
                            <option value="18 福井県">18 福井県</option>
                            <option value="19 山梨県">19 山梨県</option>
                            <option value="20 長野県">20 長野県</option>
                            <option value="21 岐阜県">21 岐阜県</option>
                            <option value="22 静岡県">22 静岡県</option>
                            <option value="22 静岡県">22 静岡県</option>
                            <option value="23 愛知県">23 愛知県</option>
                            <option value="24 三重県">24 三重県</option>
                            <option value="25 滋賀県">25 滋賀県</option>
                            <option value="26 京都府">26 京都府</option>
                            <option value="27 大阪府">27 大阪府</option>
                            <option value="28 兵庫県">28 兵庫県</option>
                            <option value="29 奈良県">29 奈良県</option>
                            <option value="30 和歌山県">30 和歌山県</option>
                            <option value="31 鳥取県">31 鳥取県</option>
                            <option value="32 島根県">32 島根県</option>
                            <option value="33 岡山県">33 岡山県</option>
                            <option value="34 広島県">34 広島県</option>
                            <option value="35 山口県">35 山口県</option>
                            <option value="36 徳島県">36 徳島県</option>
                            <option value="37 香川県">37 香川県</option>
                            <option value="38 愛媛県">38 愛媛県</option>
                            <option value="39 高知県">39 高知県</option>
                            <option value="40 福岡県">40 福岡県</option>
                            <option value="41 佐賀県">41 佐賀県</option>
                            <option value="42 長崎県">42 長崎県</option>
                            <option value="43 熊本県">43 熊本県</option>
                            <option value="44 大分県">44 大分県</option>
                            <option value="45 宮崎県">45 宮崎県</option>
                            <option value="46 鹿児島県">46 鹿児島県</option>
                            <option value="47 沖縄県">47 沖縄県</option>
                            <option value="その他、国外等">その他、国外等</option>
                        </select>
                    </div>
                    <div class="relative flex-grow w-full">
                        <label for="livereason" class="leading-7 text-sm text-gray-600">その理由を記入してください</label>
                        <input type="text" id="livereason" name="livereason" class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-blue-500 focus:bg-transparent focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                    </div>

                </div>

                <div class="flex lg:w-2/3 w-full sm:flex-row flex-col mx-auto px-8 sm:space-x-4 sm:space-y-0 space-y-4 sm:px-0 items-end">
                    <div class="relative flex-grow w-full">
                        <label for="koneta" class="leading-7 text-sm text-gray-600">最後に、都道府県に関する小ネタを記入してください。</label>
                        <input type="text" id="koneta" name="koneta" class="w-full bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:border-blue-500 focus:bg-transparent focus:ring-2 focus:ring-blue-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                    </div>

                    <input type="submit" value="送信" class="w-40 text-white bg-blue-500 border-0 py-2 px-8 focus:outline-none hover:bg-blue-600 rounded text-lg"></button>
                </div>
            </form>
        </div>
    </section>

    <?php include 'footer.html'; ?>


</body>

</html>