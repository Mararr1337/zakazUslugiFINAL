<?php

use src\Feedback;
use src\services\Request;
use src\services\Db;

require 'init.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// РЕШЕНИЕ: Объявляем глобальную переменную для флеш-сообщений
global $flash;
$flash = null;

if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']); 
}

$page = 'feedback.php';
$feedback = new Feedback($request, $db);
$error = null; 

if ($request->isPost) {
    $feedback->loadFromForm($request->post(), $_FILES['imageFile']);
    
    try {
        $feedback->validate();
        
        if ($feedback->save()) {
            $_SESSION['flash'] = 'Отзыв успешно добавлен и отправлен на модерацию!';
            header('Location: ' . $_SERVER['REQUEST_URI']);
            exit;
        }
    } catch (\Throwable $e) {
        $error = $e->getMessage();
    }
}

if (isset($_GET['id'])) {
    $feedback_id = (int)$_GET['id'];
    $currentFeedback = $feedback->getId($feedback_id); 
    
    if (empty($currentFeedback)) {
        header('Location: 404.php');
        exit();
    }
}

$feedbacks = $feedback->findAll();
if ($feedbacks === null) {
    $feedbacks = [];
}
?>
