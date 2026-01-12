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

    <section class="text-gray-600 body-font">
        <div class="container px-5 py-24 mx-auto flex items-center md:flex-row flex-col">
            <div class="flex flex-col md:pr-10 md:mb-0 mb-6 pr-0 w-full md:w-auto md:text-left text-center">
                <h2 class="text-xs text-blue-500 tracking-widest font-medium title-font mb-1">テストデータ作るのって、大変だよね</h2>
                <h1 class="md:text-3xl text-2xl font-medium title-font text-gray-900">こっそり、ランダムデータを作成しちゃおう。</h1>
            </div>
            <div class="flex md:ml-auto md:mr-0 mx-auto items-center flex-shrink-0 space-x-4">
                <button class="bg-gray-100 inline-flex py-3 px-5 rounded-lg items-center hover:bg-gray-200 focus:outline-none">
                    <!-- <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-6 h-6" viewBox="0 0 512 512">
                        <path d="M99.617 8.057a50.191 50.191 0 00-38.815-6.713l230.932 230.933 74.846-74.846L99.617 8.057zM32.139 20.116c-6.441 8.563-10.148 19.077-10.148 30.199v411.358c0 11.123 3.708 21.636 10.148 30.199l235.877-235.877L32.139 20.116zM464.261 212.087l-67.266-37.637-81.544 81.544 81.548 81.548 67.273-37.64c16.117-9.03 25.738-25.442 25.738-43.908s-9.621-34.877-25.749-43.907zM291.733 279.711L60.815 510.629c3.786.891 7.639 1.371 11.492 1.371a50.275 50.275 0 0027.31-8.07l266.965-149.372-74.849-74.847z"></path>
                        <path d="M22 11.08V12a10 10 0 11-5.93-9.14"></path>
                        <path d="M22 4L12 14.01l-3-3"></path>
                    </svg> -->
                    <span id="yare" class="ml-4 flex items-start flex-col leading-none">
                        <span class="text-xs text-gray-600 mb-1">ランダムデータ</span>
                        <span class="title-font font-medium">やっちゃえ！</span>
                    </span>
                </button>
                <!-- <button class="bg-gray-100 inline-flex py-3 px-5 rounded-lg items-center hover:bg-gray-200 focus:outline-none">
        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-6 h-6" viewBox="0 0 305 305">
          <path d="M40.74 112.12c-25.79 44.74-9.4 112.65 19.12 153.82C74.09 286.52 88.5 305 108.24 305c.37 0 .74 0 1.13-.02 9.27-.37 15.97-3.23 22.45-5.99 7.27-3.1 14.8-6.3 26.6-6.3 11.22 0 18.39 3.1 25.31 6.1 6.83 2.95 13.87 6 24.26 5.81 22.23-.41 35.88-20.35 47.92-37.94a168.18 168.18 0 0021-43l.09-.28a2.5 2.5 0 00-1.33-3.06l-.18-.08c-3.92-1.6-38.26-16.84-38.62-58.36-.34-33.74 25.76-51.6 31-54.84l.24-.15a2.5 2.5 0 00.7-3.51c-18-26.37-45.62-30.34-56.73-30.82a50.04 50.04 0 00-4.95-.24c-13.06 0-25.56 4.93-35.61 8.9-6.94 2.73-12.93 5.09-17.06 5.09-4.64 0-10.67-2.4-17.65-5.16-9.33-3.7-19.9-7.9-31.1-7.9l-.79.01c-26.03.38-50.62 15.27-64.18 38.86z"></path>
          <path d="M212.1 0c-15.76.64-34.67 10.35-45.97 23.58-9.6 11.13-19 29.68-16.52 48.38a2.5 2.5 0 002.29 2.17c1.06.08 2.15.12 3.23.12 15.41 0 32.04-8.52 43.4-22.25 11.94-14.5 17.99-33.1 16.16-49.77A2.52 2.52 0 00212.1 0z"></path>
        </svg>
        <span class="ml-4 flex items-start flex-col leading-none">
          <span class="text-xs text-gray-600 mb-1">Download on the</span>
          <span class="title-font font-medium">App Store</span>
        </span>
      </button> -->
            </div>
        </div>
    </section>

    <?php include 'footer.html'; ?>

</body>

</html>

<script>
    $("#yare").on("click", function() {
        const r1 = Math.ceil(Math.random() * 10);
        const r2 = Math.ceil(Math.random() * 10);
        const r3 = Math.ceil(Math.random() * 1000);
        const r4 = Math.ceil(Math.random() * 1000);
        const r5 = Math.ceil(Math.random() * 10);
        const r7 = Math.ceil(Math.random() * 10);
        const r9 = Math.ceil(Math.random() * 10000);
        const r11 = Math.ceil(Math.random() * 10000);
        if (r1 == 1) {
            age.value = "01～10歳";
        };
        if (r1 == 2) {
            age.value = "11～20歳";
        };
        if (r1 == 3) {
            age.value = "21～30歳";
        };
        if (r1 == 4) {
            age.value = "31～40歳";
        };
        if (r1 == 5) {
            age.value = "41～50歳";
        };
        if (r1 == 6) {
            age.value = "51～60歳";
        };
        if (r1 == 7) {
            age.value = "61～70歳";
        };
        if (r1 == 8) {
            age.value = "71～80歳";
        };
        if (r1 == 9) {
            age.value = "81歳以上";
        };
        if (r1 == 10) {
            age.value = "21～30歳";
        };
        if (r2 >= 1 && r2 < 5) {
            sex.value = "男性";
        };
        if (r2 >= 5 && r2 < 10) {
            sex.value = "女性";
        };
        if (r2 == 10) {
            sex.value = "その他";
        };
        if (r3 >= 0 && r3 < 41) {
            birthpref.value = "01 北海道";
        } else if (r3 >= 41 && r3 < 50) {
            birthpref.value = "02 青森県";
        } else if (r3 >= 50 && r3 < 59) {
            birthpref.value = "03 岩手県";
        } else if (r3 >= 59 && r3 < 77) {
            birthpref.value = "04 宮城県";
        } else if (r3 >= 77 && r3 < 84) {
            birthpref.value = "05 秋田県";
        } else if (r3 >= 84 && r3 < 92) {
            birthpref.value = "06 山形県";
        } else if (r3 >= 92 && r3 < 106) {
            birthpref.value = "07 福島県";
        } else if (r3 >= 106 && r3 < 129) {
            birthpref.value = "08 茨城県";
        } else if (r3 >= 129 && r3 < 144) {
            birthpref.value = "09 栃木県";
        } else if (r3 >= 144 && r3 < 159) {
            birthpref.value = "10 群馬県";
        } else if (r3 >= 159 && r3 < 218) {
            birthpref.value = "11 埼玉県";
        } else if (r3 >= 218 && r3 < 269) {
            birthpref.value = "12 千葉県";
        } else if (r3 >= 269 && r3 < 383) {
            birthpref.value = "13 東京都";
        } else if (r3 >= 383 && r3 < 458) {
            birthpref.value = "14 神奈川県";
        } else if (r3 >= 458 && r3 < 475) {
            birthpref.value = "15 新潟県";
        } else if (r3 >= 475 && r3 < 483) {
            birthpref.value = "16 富山県";
        } else if (r3 >= 483 && r3 < 492) {
            birthpref.value = "17 石川県";
        } else if (r3 >= 492 && r3 < 498) {
            birthpref.value = "18 福井県";
        } else if (r3 >= 498 && r3 < 504) {
            birthpref.value = "19 山梨県";
        } else if (r3 >= 504 && r3 < 520) {
            birthpref.value = "20 長野県";
        } else if (r3 >= 520 && r3 < 536) {
            birthpref.value = "21 岐阜県";
        } else if (r3 >= 536 && r3 < 564) {
            birthpref.value = "22 静岡県";
        } else if (r3 >= 564 && r3 < 625) {
            birthpref.value = "23 愛知県";
        } else if (r3 >= 625 && r3 < 639) {
            birthpref.value = "24 三重県";
        } else if (r3 >= 639 && r3 < 650) {
            birthpref.value = "25 滋賀県";
        } else if (r3 >= 650 && r3 < 670) {
            birthpref.value = "26 京都府";
        } else if (r3 >= 670 && r3 < 741) {
            birthpref.value = "27 大阪府";
        } else if (r3 >= 741 && r3 < 784) {
            birthpref.value = "28 兵庫県";
        } else if (r3 >= 784 && r3 < 794) {
            birthpref.value = "29 奈良県";
        } else if (r3 >= 794 && r3 < 801) {
            birthpref.value = "30 和歌山県";
        } else if (r3 >= 801 && r3 < 805) {
            birthpref.value = "31 鳥取県";
        } else if (r3 >= 805 && r3 < 810) {
            birthpref.value = "32 島根県";
        } else if (r3 >= 810 && r3 < 825) {
            birthpref.value = "33 岡山県";
        } else if (r3 >= 825 && r3 < 847) {
            birthpref.value = "34 広島県";
        } else if (r3 >= 847 && r3 < 857) {
            birthpref.value = "35 山口県";
        } else if (r3 >= 857 && r3 < 862) {
            birthpref.value = "36 徳島県";
        } else if (r3 >= 862 && r3 < 869) {
            birthpref.value = "37 香川県";
        } else if (r3 >= 869 && r3 < 879) {
            birthpref.value = "38 愛媛県";
        } else if (r3 >= 879 && r3 < 884) {
            birthpref.value = "39 高知県";
        } else if (r3 >= 884 && r3 < 925) {
            birthpref.value = "40 福岡県";
        } else if (r3 >= 925 && r3 < 931) {
            birthpref.value = "41 佐賀県";
        } else if (r3 >= 931 && r3 < 941) {
            birthpref.value = "42 長崎県";
        } else if (r3 >= 941 && r3 < 955) {
            birthpref.value = "43 熊本県";
        } else if (r3 >= 955 && r3 < 964) {
            birthpref.value = "44 大分県";
        } else if (r3 >= 964 && r3 < 972) {
            birthpref.value = "45 宮崎県";
        } else if (r3 >= 972 && r3 < 985) {
            birthpref.value = "46 鹿児島県";
        } else if (r3 >= 985 && r3 <= 1000) {
            birthpref.value = "47 沖縄県";
        }
        if (r4 >= 0 && r4 < 41) {
            curpref.value = "01 北海道";
        } else if (r4 >= 41 && r4 < 50) {
            curpref.value = "02 青森県";
        } else if (r4 >= 50 && r4 < 59) {
            curpref.value = "03 岩手県";
        } else if (r4 >= 59 && r4 < 77) {
            curpref.value = "04 宮城県";
        } else if (r4 >= 77 && r4 < 84) {
            curpref.value = "05 秋田県";
        } else if (r4 >= 84 && r4 < 92) {
            curpref.value = "06 山形県";
        } else if (r4 >= 92 && r4 < 106) {
            curpref.value = "07 福島県";
        } else if (r4 >= 106 && r4 < 129) {
            curpref.value = "08 茨城県";
        } else if (r4 >= 129 && r4 < 144) {
            curpref.value = "09 栃木県";
        } else if (r4 >= 144 && r4 < 159) {
            curpref.value = "10 群馬県";
        } else if (r4 >= 159 && r4 < 218) {
            curpref.value = "11 埼玉県";
        } else if (r4 >= 218 && r4 < 269) {
            curpref.value = "12 千葉県";
        } else if (r4 >= 269 && r4 < 383) {
            curpref.value = "13 東京都";
        } else if (r4 >= 383 && r4 < 458) {
            curpref.value = "14 神奈川県";
        } else if (r4 >= 458 && r4 < 475) {
            curpref.value = "15 新潟県";
        } else if (r4 >= 475 && r4 < 483) {
            curpref.value = "16 富山県";
        } else if (r4 >= 483 && r4 < 492) {
            curpref.value = "17 石川県";
        } else if (r4 >= 492 && r4 < 498) {
            curpref.value = "18 福井県";
        } else if (r4 >= 498 && r4 < 504) {
            curpref.value = "19 山梨県";
        } else if (r4 >= 504 && r4 < 520) {
            curpref.value = "20 長野県";
        } else if (r4 >= 520 && r4 < 536) {
            curpref.value = "21 岐阜県";
        } else if (r4 >= 536 && r4 < 564) {
            curpref.value = "22 静岡県";
        } else if (r4 >= 564 && r4 < 625) {
            curpref.value = "23 愛知県";
        } else if (r4 >= 625 && r4 < 639) {
            curpref.value = "24 三重県";
        } else if (r4 >= 639 && r4 < 650) {
            curpref.value = "25 滋賀県";
        } else if (r4 >= 650 && r4 < 670) {
            curpref.value = "26 京都府";
        } else if (r4 >= 670 && r4 < 741) {
            curpref.value = "27 大阪府";
        } else if (r4 >= 741 && r4 < 784) {
            curpref.value = "28 兵庫県";
        } else if (r4 >= 784 && r4 < 794) {
            curpref.value = "29 奈良県";
        } else if (r4 >= 794 && r4 < 801) {
            curpref.value = "30 和歌山県";
        } else if (r4 >= 801 && r4 < 805) {
            curpref.value = "31 鳥取県";
        } else if (r4 >= 805 && r4 < 810) {
            curpref.value = "32 島根県";
        } else if (r4 >= 810 && r4 < 825) {
            curpref.value = "33 岡山県";
        } else if (r4 >= 825 && r4 < 847) {
            curpref.value = "34 広島県";
        } else if (r4 >= 847 && r4 < 857) {
            curpref.value = "35 山口県";
        } else if (r4 >= 857 && r4 < 862) {
            curpref.value = "36 徳島県";
        } else if (r4 >= 862 && r4 < 869) {
            curpref.value = "37 香川県";
        } else if (r4 >= 869 && r4 < 879) {
            curpref.value = "38 愛媛県";
        } else if (r4 >= 879 && r4 < 884) {
            curpref.value = "39 高知県";
        } else if (r4 >= 884 && r4 < 925) {
            curpref.value = "40 福岡県";
        } else if (r4 >= 925 && r4 < 931) {
            curpref.value = "41 佐賀県";
        } else if (r4 >= 931 && r4 < 941) {
            curpref.value = "42 長崎県";
        } else if (r4 >= 941 && r4 < 955) {
            curpref.value = "43 熊本県";
        } else if (r4 >= 955 && r4 < 964) {
            curpref.value = "44 大分県";
        } else if (r4 >= 964 && r4 < 972) {
            curpref.value = "45 宮崎県";
        } else if (r4 >= 972 && r4 < 985) {
            curpref.value = "46 鹿児島県";
        } else if (r4 >= 985 && r4 <= 1000) {
            curpref.value = "47 沖縄県";
        }
        if (r5 >= 0 && r5 < 3) {
            birthplike.value = "01_とても好き";
        } else if (r5 >= 3 && r5 < 5) {
            birthplike.value = "02_少し好き";
        } else if (r5 >= 5 && r5 < 8) {
            birthplike.value = "03_好きでも嫌いでもない";
        } else if (r5 >= 8 && r5 < 9) {
            birthplike.value = "04_少し嫌い";
        } else if (r5 >= 9 && r5 <= 10) {
            birthplike.value = "05_とても嫌い";
        }
        if (r5 >= 0 && r5 < 3) {
            birthplike.value = "01_とても好き";
        } else if (r5 >= 3 && r5 < 5) {
            birthplike.value = "02_少し好き";
        } else if (r5 >= 5 && r5 < 8) {
            birthplike.value = "03_好きでも嫌いでもない";
        } else if (r5 >= 8 && r5 < 9) {
            birthplike.value = "04_少し嫌い";
        } else if (r5 >= 9 && r5 <= 10) {
            birthplike.value = "05_とても嫌い";
        }
        if (r7 >= 0 && r7 < 3) {
            curlike.value = "01_とても好き";
        } else if (r7 >= 3 && r7 < 5) {
            curlike.value = "02_少し好き";
        } else if (r7 >= 5 && r7 < 8) {
            curlike.value = "03_好きでも嫌いでもない";
        } else if (r7 >= 8 && r7 < 9) {
            curlike.value = "04_少し嫌い";
        } else if (r7 >= 9 && r7 <= 10) {
            curlike.value = "05_とても嫌い";
        }
        if (r9 >= 0 && r9 < 1550) {
            gotop.value = "01 北海道";
        } else if (r9 >= 1550 && r9 < 2750) {
            gotop.value = "47 沖縄県";
        } else if (r9 >= 2750 && r9 < 3800) {
            gotop.value = "26 京都府";
        } else if (r9 >= 3800 && r9 < 4750) {
            gotop.value = "13 東京都";
        } else if (r9 >= 4750 && r9 < 5450) {
            gotop.value = "27 大阪府";
        } else if (r9 >= 5450 && r9 < 5950) {
            gotop.value = "40 福岡県";
        } else if (r9 >= 5950 && r9 < 6400) {
            gotop.value = "14 神奈川県";
        } else if (r9 >= 6400 && r9 < 6800) {
            gotop.value = "17 石川県";
        } else if (r9 >= 6800 && r9 < 7150) {
            gotop.value = "22 静岡県";
        } else if (r9 >= 7150 && r9 < 7450) {
            gotop.value = "04 宮城県";
        } else if (r9 >= 7450 && r9 < 7700) {
            gotop.value = "28 兵庫県";
        } else if (r9 >= 7700 && r9 < 7950) {
            gotop.value = "34 広島県";
        } else if (r9 >= 7950 && r9 < 8150) {
            gotop.value = "09 栃木県";
        } else if (r9 >= 8150 && r9 < 8350) {
            gotop.value = "12 千葉県";
        } else if (r9 >= 8350 && r9 < 8550) {
            gotop.value = "20 長野県";
        } else if (r9 >= 8550 && r9 < 8720) {
            gotop.value = "43 熊本県";
        } else if (r9 >= 8720 && r9 < 8890) {
            gotop.value = "46 鹿児島県";
        } else if (r9 >= 8890 && r9 < 9040) {
            gotop.value = "23 愛知県";
        } else if (r9 >= 9040 && r9 < 9150) {
            gotop.value = "32 島根県";
        } else if (r9 >= 9150 && r9 < 9240) {
            gotop.value = "02 青森県";
        } else if (r9 >= 9240 && r9 < 9330) {
            gotop.value = "15 新潟県";
        } else if (r9 >= 9330 && r9 < 9420) {
            gotop.value = "24 三重県";
        } else if (r9 >= 9420 && r9 < 9510) {
            gotop.value = "44 大分県";
        } else if (r9 >= 9510 && r9 < 9580) {
            gotop.value = "07 福島県";
        } else if (r9 >= 9580 && r9 < 9650) {
            gotop.value = "33 岡山県";
        } else if (r9 >= 9650 && r9 < 9710) {
            gotop.value = "38 愛媛県";
        } else if (r9 >= 9710 && r9 < 9770) {
            gotop.value = "45 宮崎県";
        } else if (r9 >= 9770 && r9 < 9820) {
            gotop.value = "03 岩手県";
        } else if (r9 >= 9820 && r9 < 9860) {
            gotop.value = "10 群馬県";
        } else if (r9 >= 9860 && r9 < 9890) {
            gotop.value = "19 山梨県";
        } else if (r9 >= 9890 && r9 < 9915) {
            gotop.value = "25 滋賀県";
        } else if (r9 >= 9915 && r9 < 9935) {
            gotop.value = "08 茨城県";
        } else if (r9 >= 9935 && r9 < 9950) {
            gotop.value = "16 富山県";
        } else if (r9 >= 9950 && r9 < 9962) {
            gotop.value = "21 岐阜県";
        } else if (r9 >= 9962 && r9 < 9972) {
            gotop.value = "37 香川県";
        } else if (r9 >= 9972 && r9 < 9980) {
            gotop.value = "39 高知県";
        } else if (r9 >= 9980 && r9 < 9986) {
            gotop.value = "18 福井県";
        } else if (r9 >= 9986 && r9 < 9991) {
            gotop.value = "35 山口県";
        } else if (r9 >= 9991 && r9 < 9995) {
            gotop.value = "30 和歌山県";
        } else if (r9 >= 9995 && r9 < 9997) {
            gotop.value = "29 奈良県";
        } else if (r9 >= 9997 && r9 < 9998) {
            gotop.value = "11 埼玉県";
        } else if (r9 >= 9998 && r9 < 9999) {
            gotop.value = "41 佐賀県";
        } else if (r9 >= 9999 && r9 <= 10000) {
            gotop.value = "31 鳥取県";
        }
        if (r11 >= 0 && r11 < 950) {
            livep.value = "22 静岡県";
        } else if (r11 >= 950 && r11 < 1850) {
            livep.value = "40 福岡県";
        } else if (r11 >= 1850 && r11 < 2700) {
            livep.value = "20 長野県";
        } else if (r11 >= 2700 && r11 < 3500) {
            livep.value = "13 東京都";
        } else if (r11 >= 3500 && r11 < 4200) {
            livep.value = "14 神奈川県";
        } else if (r11 >= 4200 && r11 < 4850) {
            livep.value = "01 北海道";
        } else if (r11 >= 4850 && r11 < 5450) {
            livep.value = "28 兵庫県";
        } else if (r11 >= 5450 && r11 < 6000) {
            livep.value = "12 千葉県";
        } else if (r11 >= 6000 && r11 < 6500) {
            livep.value = "11 埼玉県";
        } else if (r11 >= 6500 && r11 < 6950) {
            livep.value = "27 大阪府";
        } else if (r11 >= 6950 && r11 < 7350) {
            livep.value = "23 愛知県";
        } else if (r11 >= 7350 && r11 < 7700) {
            livep.value = "04 宮城県";
        } else if (r11 >= 7700 && r11 < 8000) {
            livep.value = "34 広島県";
        } else if (r11 >= 8000 && r11 < 8300) {
            livep.value = "47 沖縄県";
        } else if (r11 >= 8300 && r11 < 8550) {
            livep.value = "09 栃木県";
        } else if (r11 >= 8550 && r11 < 8800) {
            livep.value = "08 茨城県";
        } else if (r11 >= 8800 && r11 < 9000) {
            livep.value = "10 群馬県";
        } else if (r11 >= 9000 && r11 < 9180) {
            livep.value = "26 京都府";
        } else if (r11 >= 9180 && r11 < 9330) {
            livep.value = "19 山梨県";
        } else if (r11 >= 9330 && r11 < 9450) {
            livep.value = "33 岡山県";
        } else if (r11 >= 9450 && r11 < 9550) {
            livep.value = "43 熊本県";
        } else if (r11 >= 9550 && r11 < 9640) {
            livep.value = "21 岐阜県";
        } else if (r11 >= 9640 && r11 < 9720) {
            livep.value = "15 新潟県";
        } else if (r11 >= 9720 && r11 < 9790) {
            livep.value = "37 香川県";
        } else if (r11 >= 9790 && r11 < 9850) {
            livep.value = "44 大分県";
        } else if (r11 >= 9850 && r11 < 9900) {
            livep.value = "17 石川県";
        } else if (r11 >= 9900 && r11 < 9930) {
            livep.value = "07 福島県";
        } else if (r11 >= 9930 && r11 < 9955) {
            livep.value = "38 愛媛県";
        } else if (r11 >= 9955 && r11 < 9975) {
            livep.value = "46 鹿児島県";
        } else if (r11 >= 9975 && r11 < 9985) {
            livep.value = "32 島根県";
        } else if (r11 >= 9985 && r11 < 9993) {
            livep.value = "31 鳥取県";
        } else if (r11 >= 9993 && r11 < 9997) {
            livep.value = "39 高知県";
        } else if (r11 >= 9997 && r11 <= 10000) {
            livep.value = "05 秋田県";
        }

    });
</script>