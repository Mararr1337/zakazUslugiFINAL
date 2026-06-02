<?php
require 'init.php';

if($user->isGuest){
    header('Location: login.php');
    exit();
}

$application = new \src\Application($request, $db);
$applications = $application->findByColumn('user_id', $user->id);
if($applications === null) $applications = [];

// Фильтр по форме
// Фильтр по форме в личном кабинете
if (!empty($_GET['status_id'])) {
    $status_id = (int)$_GET['status_id'];
    
    $applications = array_filter($applications, function($app) use ($status_id) {
        // Массив соответствия цифр и текста
        $statuses = [1 => 'На посещение', 2 => 'Время забронировано', 3 => 'Услуга оказана', 4 => 'Посещение перенесено'];
        $status_text = isset($statuses[$status_id]) ? $statuses[$status_id] : '';
        
        // Проверяем: совпадает ли поле status с цифрой ИЛИ с текстом
        return $app['status'] == $status_id || $app['status'] === $status_text;
    });
}

