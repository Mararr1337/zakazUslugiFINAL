<?php
require 'init.php';

if ($user->isGuest) {
    header('Location: login.php');
    exit();
}
if (!$user->isAdmin()) {
    header('Location: login.php');
    exit();
}

// 1. ОБРАБОТКА ИЗМЕНЕНИЯ СТАТУСА (Кнопки Подтвердить / Завершить)
if (isset($_GET['id']) && isset($_GET['status_id'])) {
    $status_id = (int)$_GET['status_id'];
    $id = (int)$_GET['id'];

    $db->query("SET FOREIGN_KEY_CHECKS = 0");

    $sql = "UPDATE `application` SET `status_id` = $status_id WHERE `id` = $id";
    $db->query($sql); 
    
    $db->query("SET FOREIGN_KEY_CHECKS = 1");
    
    header('Location: admin-panel.php');
    exit();
}

// Получаем абсолютно все заявки без ограничения по дате через стандартный рабочий класс
$application = new \src\Application($request, $db);
$applications = $application->findAll();
if ($applications === null) {
    $applications = [];
}

// 2. СТРОГАЯ ФИЛЬТРАЦИЯ ПО ПОЛЮ status_id ИЗ ФОРМЫ
if (!empty($_GET['ApplicationSearch']['status_id'])) {
    $status_id = (int)$_GET['ApplicationSearch']['status_id'];
    
    $applications = array_filter($applications, function($app) use ($status_id) {
        return (int)$app['status_id'] === $status_id;
    });
}
