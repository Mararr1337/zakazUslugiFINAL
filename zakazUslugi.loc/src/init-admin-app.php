<?php
require 'init.php';

if ($user->isGuest || !$user->isAdmin()) {
    header('Location: login.php');
    exit();
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    // Если ID передан некорректно или отсутствует, отправляем на 404
    header('Location: 404.php');
    exit();
}

$application = new \src\Application($request, $db);
$applicationData = $application->getId($id);

// ЗАДАЧА 1: Если запрашивается несуществующая заявка — делаем редирект на 404.php
if (empty($applicationData)) {
    header('Location: 404.php');
    exit();
}

$applicationData = $applicationData[0]; 

if ($request->isPost) {
    $data = $request->post();
    
    try {
        if (empty($data['date'])) {
            throw new InvalidArgumentException('Не указана дата');
        }
        if (empty($data['time'])) {
            throw new InvalidArgumentException('Не указано время');
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['date'])) {
            throw new InvalidArgumentException('Неверный формат даты');
        }
        if (!preg_match('/^\d{2}:\d{2}$/', $data['time'])) {
            throw new InvalidArgumentException('Неверный формат времени');
        }

        $application->id = $id;
        
        // Обновляем дату, время и автоматически меняем статус на 4 ("Посещение перенесено")
        $application->update([
            'date' => $data['date'], 
            'time' => $data['time'],
            'status_id' => 4
        ]);
        
        // После успешного изменения времени перенаправляем обратно на страницу с заявками
        header('Location: admin-panel.php');
        exit();

    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    }
}
?>
