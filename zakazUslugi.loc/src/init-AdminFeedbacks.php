<?php
require 'init.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page = 'admin-feedback.php';

// Строгая проверка прав администратора
if ($user->isGuest || !$user->isAdmin()) {
    header('Location: login.php');
    exit();
}

// 1. СМЕНА СТАТУСОВ ОТЗЫВОВ (Опубликовать / Отклонить)
if (isset($_GET['id']) && isset($_GET['set_status'])) {
    $feedback_id = (int)$_GET['id'];
    $new_status = (int)$_GET['set_status'];

    // Гарантируем наличие статусов в таблице status
    $db->query("INSERT INTO `status` (`id`, `name`) VALUES 
        (1, 'Новый'), 
        (2, 'Опубликован'), 
        (3, 'Отклонен') 
        ON DUPLICATE KEY UPDATE `name` = VALUES(`name`)");

    // Обновляем статус строго одной выбранной записи (добавлен LIMIT 1)
    $sql = "UPDATE `feedback` SET `status_id` = $new_status WHERE `id` = $feedback_id LIMIT 1";
    $db->query($sql);

    // Возвращаемся обратно, сохраняя текущий выбранный режим фильтрации
    $redirect_url = 'admin-feedback.php' . (isset($_GET['only_new']) ? '?only_new=1' : '');
    header('Location: ' . $redirect_url);
    exit();
}

// 2. ПОЛУЧЕНИЕ АБСОЛЮТНО ВСЕХ ОТЗЫВОВ ИЗ БАЗЫ ДАННЫХ
$sql_admin = "SELECT * FROM `feedback` ORDER BY `id` DESC";
$feedbacks = $db->querySql($sql_admin) ?? [];

// 3. ФИЛЬТРАЦИЯ ТОЛЬКО НОВЫХ ОТЗЫВОВ (работает при ?only_new=1)
if (isset($_GET['only_new']) && $_GET['only_new'] == '1') {
    $feedbacks = array_filter($feedbacks, function($item) {
        return (int)($item['status_id'] ?? 0) === 1;
    });
}
