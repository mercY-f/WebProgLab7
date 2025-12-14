<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Загрузка файлов</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>Лабораторная работа №7</h1>
        <nav>
            <a href="index.php">Задачи 1-9</a>
            <a href="calculator.php">Калькулятор</a>
            <a href="upload.php" class="active">Загрузка файлов</a>
            <a href="gallery.php">Галерея</a>
        </nav>

        <section>
            <div class="task-header">
                <span class="task-number">Задание 11</span>
                <h2>Загрузка файлов на сервер</h2>
            </div>

            <?php
            $message = '';
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['userfile'])) {
                $uploadDir = 'uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir);
                }

                $fileName = basename($_FILES['userfile']['name']);
                $uploadFile = $uploadDir . $fileName;

                if (move_uploaded_file($_FILES['userfile']['tmp_name'], $uploadFile)) {
                    $message = "<div class='upload-success'>Файл корректен и был успешно загружен.<br>Имя файла: <strong>" . htmlspecialchars($fileName) . "</strong></div>";
                } else {
                    $message = "<div style='color: var(--error-color);'>Возможная атака с помощью файловой загрузки, или файл не был выбран!</div>";
                }
            }
            ?>

            <div class="calculator-form">
                <form enctype="multipart/form-data" action="" method="POST">
                    <input type="hidden" name="MAX_FILE_SIZE" value="3000000" />
                    <div>
                        <input name="userfile" type="file" />
                    </div>
                    <button type="submit">Загрузить файл</button>
                </form>

                <?php if ($message): ?>
                    <div class="result-box" style="margin-top: 1rem; text-align: center;">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>
</body>

</html>