<?php
use src\User;

require 'init.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page = 'register.php';
$error = null;

// Сохраняем состояние: был ли админ авторизован до отправки формы
$isAdminCurrentUser = (isset($user) && !$user->isGuest && $user->isAdmin());

// Создаем отдельный объект для нового регистрируемого пользователя, 
// чтобы НЕ затирать текущего авторизованного админа в переменной $user
$newUser = new User($request, $db);

if ($request->isPost) {
    $newUser->load($request->post());
    try {
        $newUser->validate();
        if ($newUser->save()) {
            
            $_SESSION['flash'] = 'Пользователь успешно зарегистрирован!';
            
            // Если регистрировал админ, мы НЕ вызываем автоматический логин под новым юзером.
            // Просто перезагружаем страницу, оставаясь админом.
            if ($isAdminCurrentUser) {
                header('Location: register.php');
                exit();
            }
            
            // Если регистрировался обычный гость — автоматически авторизуем его
            $newUser->login();
            header('Location: account.php');
            exit();
        }
    } catch (\src\exceptions\InvalidArgumentException $e) {
        $error = $e->getMessage();
    }
}

if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}
