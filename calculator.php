<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Калькулятор</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>Лабораторная работа №7</h1>
        <nav>
            <a href="index.php">Задачи 1-9</a>
            <a href="calculator.php" class="active">Калькулятор</a>
            <a href="upload.php">Загрузка файлов</a>
            <a href="gallery.php">Галерея</a>
        </nav>

        <section>
            <div class="task-header">
                <span class="task-number">Задание 10</span>
                <h2>Калькулятор</h2>
            </div>

            <?php
            $val1 = isset($_POST['val1']) ? $_POST['val1'] : '';
            $val2 = isset($_POST['val2']) ? $_POST['val2'] : '';
            $result = '';

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['operation'])) {
                if ($val1 === '' || $val2 === '') {
                    $result = "Пожалуйста, введите оба числа.";
                } else {
                    $v1 = floatval($val1);
                    $v2 = floatval($val2);

                    switch ($_POST['operation']) {
                        case '+':
                            $result = $v1 + $v2;
                            break;
                        case '-':
                            $result = $v1 - $v2;
                            break;
                        case '*':
                            $result = $v1 * $v2;
                            break;
                        case '/':
                            if ($v2 == 0) {
                                $result = "Ошибка: деление на ноль!";
                            } else {
                                $result = $v1 / $v2;
                            }
                            break;
                    }
                }
            }
            ?>

            <div class="calculator-form">
                <form method="POST" action="">
                    <div>
                        <input type="number" step="any" name="val1" placeholder="Число 1"
                            value="<?php echo htmlspecialchars($val1); ?>">
                    </div>
                    <div>
                        <input type="number" step="any" name="val2" placeholder="Число 2"
                            value="<?php echo htmlspecialchars($val2); ?>">
                    </div>

                    <div class="btn-group">
                        <button type="submit" name="operation" value="+">+</button>
                        <button type="submit" name="operation" value="-">-</button>
                        <button type="submit" name="operation" value="*">×</button>
                        <button type="submit" name="operation" value="/">÷</button>
                    </div>
                </form>

                <?php if ($result !== ''): ?>
                    <div class="result-box" style="text-align: center; font-size: 1.25rem;">
                        <strong>Результат: <?php echo htmlspecialchars($result); ?></strong>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>
</body>

</html>