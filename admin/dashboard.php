<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: auth.php');
    exit;
}

$banners = [];
$bannersFile = __DIR__ . '/data/banners.json';
if (file_exists($bannersFile)) {
    $banners = json_decode(file_get_contents($bannersFile), true) ?: [];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель - управление баннерами</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .upload-form { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .banners-list { background: white; padding: 20px; border-radius: 8px; }
        .banner-item { border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 4px; display: flex; gap: 20px; align-items: center; }
        .banner-item img { max-width: 150px; max-height: 100px; object-fit: contain; }
        .banner-info { flex: 1; }
        .delete-btn { background: #dc3545; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; }
        .delete-btn:hover { background: #c82333; }
        .message { padding: 10px; margin-bottom: 20px; border-radius: 4px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        input, button { margin: 5px 0; }
        input[type="text"], input[type="file"] { padding: 8px; width: 100%; max-width: 300px; }
        .submit-btn { background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
        .logout-btn { background: #6c757d; color: white; text-decoration: none; padding: 10px 15px; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Управление баннерами</h2>
            <a href="logout.php" class="logout-btn">Выйти</a>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <div class="message success"><?= htmlspecialchars($_GET['msg']) ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="message error"><?= htmlspecialchars($_GET['error']) ?></div>
        <?php endif; ?>

        <div class="upload-form">
            <h3>Добавить новый баннер</h3>
            <form action="upload.php" method="POST" enctype="multipart/form-data">
                <div>
                    <label>Изображение баннера (JPG, PNG, GIF до 2MB):</label><br>
                    <input type="file" name="banner_image" accept="image/*" required>
                </div>
                <div>
                    <label>Ссылка баннера:</label><br>
                    <input type="url" name="banner_link" placeholder="https://example.com" required>
                </div>
                <button type="submit" class="submit-btn">Добавить баннер</button>
            </form>
        </div>

        <div class="banners-list">
            <h3>Список баннеров</h3>
            <?php if (empty($banners)): ?>
                <p>Нет добавленных баннеров</p>
            <?php else: ?>
                <?php foreach ($banners as $index => $banner): ?>
                    <div class="banner-item">
                        <img src="<?= htmlspecialchars($banner['image_url']) ?>" alt="Баннер">
                        <div class="banner-info">
                            <p><strong>Ссылка:</strong> <a href="<?= htmlspecialchars($banner['link']) ?>" target="_blank"><?= htmlspecialchars($banner['link']) ?></a></p>
                            <p><strong>Дата добавления:</strong> <?= htmlspecialchars($banner['date']) ?></p>
                        </div>
                        <form action="upload.php" method="POST" style="margin:0;">
                            <input type="hidden" name="delete_index" value="<?= $index ?>">
                            <button type="submit" class="delete-btn" onclick="return confirm('Удалить баннер?')">Удалить</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>