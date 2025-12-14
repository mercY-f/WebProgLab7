<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторая работа №7 - PHP Основы</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>Лабораторная работа №7</h1>

        <nav>
            <a href="index.php" class="active">Задачи 1-9</a>
            <a href="calculator.php">Калькулятор</a>
            <a href="upload.php">Загрузка файлов</a>
            <a href="gallery.php">Галерея</a>
        </nav>

        <section>
            <div class="task-header">
                <span class="task-number">Задание 1</span>
                <h2>Рекурсивное возведение в степень</h2>
            </div>
            <div class="result-box">
                <?php
                function power($val, $pow)
                {
                    if ($pow == 0)
                        return 1;
                    if ($pow == 1)
                        return $val;
                    return $val * power($val, $pow - 1);
                }

                $val = 2;
                $pow = 10;
                echo "2 в степени 10 = " . power($val, $pow);
                ?>
            </div>
        </section>

        <section>
            <div class="task-header">
                <span class="task-number">Задание 2</span>
                <h2>Текущее время (со cклонениями)</h2>
            </div>
            <div class="result-box">
                <?php
                function get_declension($number, $titles)
                {
                    $cases = array(2, 0, 1, 1, 1, 2);
                    return $titles[($number % 100 > 4 && $number % 100 < 20) ? 2 : $cases[min($number % 10, 5)]];
                }

                function get_current_time_string()
                {
                    $h = (int) date('G');
                    $m = (int) date('i');

                    $h_str = $h . ' ' . get_declension($h, array('час', 'часа', 'часов'));
                    $m_str = $m . ' ' . get_declension($m, array('минута', 'минуты', 'минут'));

                    return $h_str . ' ' . $m_str;
                }

                echo get_current_time_string();
                ?>
            </div>
        </section>

        <section>
            <div class="task-header">
                <span class="task-number">Задание 3</span>
                <h2>Числа от 0 до 100, кратные 3 (while)</h2>
            </div>
            <div class="result-box">
                <?php
                $i = 0;
                while ($i <= 100) {
                    if ($i % 3 == 0) {
                        echo $i . " ";
                    }
                    $i++;
                }
                ?>
            </div>
        </section>

        <section>
            <div class="task-header">
                <span class="task-number">Задание 4</span>
                <h2>Четные/Нечетные (do...while)</h2>
            </div>
            <div class="result-box">
                <?php
                function print_parity_numbers()
                {
                    $j = 0;
                    do {
                        echo $j . " – ";
                        if ($j == 0)
                            echo "это ноль";
                        elseif ($j % 2 == 0)
                            echo "четное число";
                        else
                            echo "нечетное число";
                        echo "\n";
                        $j++;
                    } while ($j <= 10);
                }

                print_parity_numbers();
                ?>
            </div>
        </section>

        <section>
            <div class="task-header">
                <span class="task-number">Задание 5</span>
                <h2>Цикл for с пустым телом</h2>
            </div>
            <div class="result-box">
                <?php
                for ($k = 0; $k < 10; print $k++ . " ") { /* здесь пусто */
                }
                ?>
            </div>
        </section>

        <section>
            <div class="task-header">
                <span class="task-number">Задание 6</span>
                <h2>Массивы (Области и Города)</h2>
            </div>
            <div class="result-box">
                <?php
                $regions = [
                    'Московская область' => ['Москва', 'Зеленоград', 'Клин'],
                    'Ленинградская область' => ['Санкт-Петербург', 'Всеволожск', 'Павловск', 'Кронштадт'],
                    'Рязанская область' => ['Рязань', 'Касимов', 'Скопин'],
                    'Краснодарский край' => ['Краснодар', 'Сочи', 'Анапа']
                ];

                foreach ($regions as $region => $cities) {
                    echo $region . ": " . implode(", ", $cities) . "\n";
                }
                ?>
            </div>
        </section>

        <section>
            <div class="task-header">
                <span class="task-number">Задание 7</span>
                <h2>Города на букву «К»</h2>
            </div>
            <div class="result-box">
                <?php
                foreach ($regions as $region => $cities) {
                    $k_cities = array_filter($cities, function ($city) {
                        return mb_substr($city, 0, 1) === 'К';
                    });

                    if (!empty($k_cities)) {
                        echo $region . ": " . implode(", ", $k_cities) . "\n";
                    }
                }
                ?>
            </div>
        </section>

        <section>
            <div class="task-header">
                <span class="task-number">Задание 8</span>
                <h2>Транслитерация</h2>
            </div>
            <div class="result-box">
                <?php
                $translit_map = [
                    'а' => 'a',
                    'б' => 'b',
                    'в' => 'v',
                    'г' => 'g',
                    'д' => 'd',
                    'е' => 'e',
                    'ё' => 'yo',
                    'ж' => 'zh',
                    'з' => 'z',
                    'и' => 'i',
                    'й' => 'y',
                    'к' => 'k',
                    'л' => 'l',
                    'м' => 'm',
                    'н' => 'n',
                    'о' => 'o',
                    'п' => 'p',
                    'р' => 'r',
                    'с' => 's',
                    'т' => 't',
                    'у' => 'u',
                    'ф' => 'f',
                    'х' => 'kh',
                    'ц' => 'ts',
                    'ч' => 'ch',
                    'ш' => 'sh',
                    'щ' => 'shch',
                    'ъ' => '',
                    'ы' => 'y',
                    'ь' => '',
                    'э' => 'e',
                    'ю' => 'yu',
                    'я' => 'ya',
                    'А' => 'A',
                    'Б' => 'B',
                    'В' => 'V',
                    'Г' => 'G',
                    'Д' => 'D',
                    'Е' => 'E',
                    'Ё' => 'YO',
                    'Ж' => 'ZH',
                    'З' => 'Z',
                    'И' => 'I',
                    'Й' => 'Y',
                    'К' => 'K',
                    'Л' => 'L',
                    'М' => 'M',
                    'Н' => 'N',
                    'О' => 'O',
                    'П' => 'P',
                    'Р' => 'R',
                    'С' => 'S',
                    'Т' => 'T',
                    'У' => 'U',
                    'Ф' => 'F',
                    'Х' => 'KH',
                    'Ц' => 'TS',
                    'Ч' => 'CH',
                    'Ш' => 'SH',
                    'Щ' => 'SHCH',
                    'Ъ' => '',
                    'Ы' => 'Y',
                    'Ь' => '',
                    'Э' => 'E',
                    'Ю' => 'YU',
                    'Я' => 'YA'
                ];

                function transliterate($string, $map)
                {
                    return strtr($string, $map);
                }

                $test_string = "Съешь ещё этих мягких французских булок, да выпей чаю.";
                echo "Исходная строка: " . $test_string . "\n";
                echo "Транслит: " . transliterate($test_string, $translit_map);
                ?>
            </div>
        </section>

        <section>
            <div class="task-header">
                <span class="task-number">Задание 9</span>
                <h2>Транслитерация + замена пробелов</h2>
            </div>
            <div class="result-box">
                <?php
                function translit_and_underscore($string, $map)
                {
                    $transliterated = strtr($string, $map);
                    return str_replace(' ', '_', $transliterated);
                }

                echo "Исходная строка: " . $test_string . "\n";
                echo "Результат: " . translit_and_underscore($test_string, $translit_map);
                ?>
            </div>
        </section>
    </div>
</body>

</html>