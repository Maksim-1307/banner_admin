<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: auth.php');
    exit;
}

if (isset($_POST['delete_index'])) {
    $bannersFile = __DIR__ . '/data/banners.json';
    if (file_exists($bannersFile)) {
        $banners = json_decode(file_get_contents($bannersFile), true) ?: [];
        $index = (int)$_POST['delete_index'];
        
        if (isset($banners[$index])) {
            $imagePath = __DIR__ . '/' . $banners[$index]['image_url'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
            array_splice($banners, $index, 1);
            file_put_contents($bannersFile, json_encode($banners, JSON_PRETTY_PRINT));
            
            header('Location: dashboard.php?msg=Баннер успешно удален');
            exit;
        }
    }
    header('Location: dashboard.php?error=Баннер не найден');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['banner_image'])) {
    $link = $_POST['banner_link'] ?? '';
    
    if (empty($link)) {
        header('Location: dashboard.php?error=Ссылка не может быть пустой');
        exit;
    }
    
    if ($_FILES['banner_image']['error'] !== UPLOAD_ERR_OK) {
        header('Location: dashboard.php?error=Ошибка загрузки файла');
        exit;
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'video/mp4'];
    $fileType = mime_content_type($_FILES['banner_image']['tmp_name']);
    
    if (!in_array($fileType, $allowedTypes)) {
        header('Location: dashboard.php?error=Разрешены только JPG, PNG, GIF, WebP и MP4 файлы');
        exit;
    }
    
    if ($_FILES['banner_image']['size'] > 2 * 1024 * 1024) {
        header('Location: dashboard.php?error=Размер файла не должен превышать 2MB, иначе сайт будет долго грузиться');
        exit;
    }
    
    $uploadDir = __DIR__ . '/uploads/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $extension = pathinfo($_FILES['banner_image']['name'], PATHINFO_EXTENSION);
    $filename = uniqid('banner_') . '.' . $extension;
    $filePath = $uploadDir . $filename;
    
    if (move_uploaded_file($_FILES['banner_image']['tmp_name'], $filePath)) {
        $bannersFile = __DIR__ . '/data/banners.json';
        $banners = [];
        
        if (file_exists($bannersFile)) {
            $banners = json_decode(file_get_contents($bannersFile), true) ?: [];
        }
        
        $newBanner = [
            'image_url' => 'uploads/' . $filename,
            'link' => $link,
            'date' => date('Y-m-d H:i:s')
        ];
        
        $banners = [$newBanner];
        file_put_contents($bannersFile, json_encode($banners, JSON_PRETTY_PRINT));
        
        header('Location: dashboard.php?msg=Баннер успешно добавлен');
        exit;
    } else {
        header('Location: dashboard.php?error=Ошибка при сохранении файла');
        exit;
    }
}

header('Location: dashboard.php');
exit;
?>