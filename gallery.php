<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Галерея фотографий</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
            padding: 1rem 0;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 0.5rem;
            border: 1px solid var(--border-color);
            background: var(--bg-color);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .gallery-item:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        }

        .gallery-item a {
            display: block;
        }

        .gallery-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
            transition: transform 0.3s;
        }

        .gallery-item:hover img {
            transform: scale(1.05);
        }

        .gallery-item .filename {
            padding: 0.5rem;
            font-size: 0.75rem;
            color: var(--accent-color);
            text-align: center;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .upload-form {
            background: rgba(0, 0, 0, 0.2);
            padding: 1.5rem;
            border-radius: 0.5rem;
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
        }

        .upload-form form {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            align-items: center;
        }

        .upload-form input[type="file"] {
            flex: 1;
            min-width: 200px;
        }

        .upload-form button {
            padding: 0.75rem 2rem;
        }

        .message {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
        }

        .message.success {
            background: rgba(16, 185, 129, 0.2);
            border: 1px solid var(--success-color);
            color: var(--success-color);
        }

        .message.error {
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid var(--error-color);
            color: var(--error-color);
        }

        .empty-gallery {
            text-align: center;
            padding: 3rem;
            color: #64748b;
        }

        .empty-gallery svg {
            width: 64px;
            height: 64px;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
    </style>
</head>

<body>
    <?php
    // Configuration
    $uploadDir = 'gallery/';
    $thumbDir = 'gallery/thumbs/';
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $maxFileSize = 5 * 1024 * 1024; // 5MB
    $thumbWidth = 400;
    $thumbHeight = 400;

    // Create directories if they don't exist
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    if (!is_dir($thumbDir)) {
        mkdir($thumbDir, 0755, true);
    }

    $message = '';
    $messageType = '';

    // Handle file upload
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
        $file = $_FILES['image'];

        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $message = 'Ошибка загрузки файла.';
            $messageType = 'error';
        }
        // Check file type
        elseif (!in_array($file['type'], $allowedTypes)) {
            $message = 'Неверный тип файла. Разрешены только: JPG, PNG, GIF, WebP.';
            $messageType = 'error';
        }
        // Check file size
        elseif ($file['size'] > $maxFileSize) {
            $message = 'Файл слишком большой. Максимальный размер: 5MB.';
            $messageType = 'error';
        } else {
            // Generate unique filename
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $newFilename = uniqid('img_') . '.' . strtolower($extension);
            $uploadPath = $uploadDir . $newFilename;
            $thumbPath = $thumbDir . $newFilename;

            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                // Create thumbnail
                if (createThumbnail($uploadPath, $thumbPath, $thumbWidth, $thumbHeight)) {
                    $message = 'Изображение успешно загружено: ' . htmlspecialchars($file['name']);
                    $messageType = 'success';
                } else {
                    $message = 'Изображение загружено, но не удалось создать миниатюру.';
                    $messageType = 'error';
                }
            } else {
                $message = 'Не удалось сохранить файл.';
                $messageType = 'error';
            }
        }
    }

    function createThumbnail($source, $dest, $maxWidth, $maxHeight)
    {
        $imageInfo = getimagesize($source);
        if (!$imageInfo) {
            return false;
        }

        $width = $imageInfo[0];
        $height = $imageInfo[1];
        $mime = $imageInfo['mime'];

        $ratio = min($maxWidth / $width, $maxHeight / $height);
        if ($ratio >= 1) {
            $newWidth = $width;
            $newHeight = $height;
        } else {
            $newWidth = (int) ($width * $ratio);
            $newHeight = (int) ($height * $ratio);
        }

        switch ($mime) {
            case 'image/jpeg':
                $srcImage = imagecreatefromjpeg($source);
                break;
            case 'image/png':
                $srcImage = imagecreatefrompng($source);
                break;
            case 'image/gif':
                $srcImage = imagecreatefromgif($source);
                break;
            case 'image/webp':
                $srcImage = imagecreatefromwebp($source);
                break;
            default:
                return false;
        }

        if (!$srcImage) {
            return false;
        }

        $thumbImage = imagecreatetruecolor($newWidth, $newHeight);

        if ($mime === 'image/png' || $mime === 'image/gif') {
            imagealphablending($thumbImage, false);
            imagesavealpha($thumbImage, true);
            $transparent = imagecolorallocatealpha($thumbImage, 0, 0, 0, 127);
            imagefilledrectangle($thumbImage, 0, 0, $newWidth, $newHeight, $transparent);
        }

        imagecopyresampled($thumbImage, $srcImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        $result = false;
        switch ($mime) {
            case 'image/jpeg':
                $result = imagejpeg($thumbImage, $dest, 85);
                break;
            case 'image/png':
                $result = imagepng($thumbImage, $dest, 8);
                break;
            case 'image/gif':
                $result = imagegif($thumbImage, $dest);
                break;
            case 'image/webp':
                $result = imagewebp($thumbImage, $dest, 85);
                break;
        }

        imagedestroy($srcImage);
        imagedestroy($thumbImage);

        return $result;
    }

    function getImages($dir, $thumbDir)
    {
        $images = [];
        if (is_dir($dir)) {
            $files = scandir($dir);
            foreach ($files as $file) {
                if ($file === '.' || $file === '..' || $file === 'thumbs') {
                    continue;
                }
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    $thumbFile = $thumbDir . $file;
                    $images[] = [
                        'original' => $dir . $file,
                        'thumb' => file_exists($thumbFile) ? $thumbFile : $dir . $file,
                        'name' => $file
                    ];
                }
            }
        }
        return $images;
    }

    $images = getImages($uploadDir, $thumbDir);
    ?>

    <div class="container">
        <h1>Галерея фотографий</h1>

        <nav>
            <a href="index.php">Задачи 1-9</a>
            <a href="calculator.php">Калькулятор</a>
            <a href="upload.php">Загрузка файлов</a>
            <a href="gallery.php" class="active">Галерея</a>
        </nav>

        <section>
            <div class="task-header">
                <span class="task-number">Доп. задание</span>
                <h2>Галерея изображений</h2>
            </div>

            <!-- Upload Form -->
            <div class="upload-form">
                <form method="POST" enctype="multipart/form-data">
                    <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp" required>
                    <button type="submit">Загрузить изображение</button>
                </form>
                <p style="margin-top: 0.5rem; font-size: 0.875rem; color: #64748b;">
                    Разрешены: JPG, PNG, GIF, WebP. Макс. размер: 5MB
                </p>
            </div>

            <!-- Message -->
            <?php if ($message): ?>
                <div class="message <?php echo $messageType; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <!-- Gallery -->
            <?php if (empty($images)): ?>
                <div class="empty-gallery">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <p>Галерея пуста. Загрузите первое изображение!</p>
                </div>
            <?php else: ?>
                <div class="gallery">
                    <?php foreach ($images as $image): ?>
                        <div class="gallery-item">
                            <a href="<?php echo htmlspecialchars($image['original']); ?>" target="_blank">
                                <img src="<?php echo htmlspecialchars($image['thumb']); ?>"
                                    alt="<?php echo htmlspecialchars($image['name']); ?>">
                            </a>
                            <div class="filename"><?php echo htmlspecialchars($image['name']); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</body>

</html>