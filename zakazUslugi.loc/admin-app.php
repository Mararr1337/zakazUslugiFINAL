<?php require 'src/init-admin-app.php'; ?>
<?php include 'src/header.php' ?>

<main id="main" class="flex-shrink-0" role="main">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Главная</a></li>
                <li class="breadcrumb-item"><a href="admin-panel.php">заявки</a></li>
                <li class="breadcrumb-item active">просмотр</li>
            </ol>
        </nav>
        <div class="application-index">
            <h1>Заявка на посещение</h1>

            <div class="feedback-index p-3">
                <form id="w0" action="" method="post">
                    <div class="mb-3">
                        <label class="form-label">Выберите дату</label>
                        <input type="date" class="form-control" name="date" value="<?= htmlspecialchars($applicationData['date'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Выберите время посещения</label>
                        <input type="time" class="form-control" name="time" value="<?= htmlspecialchars($applicationData['time'] ?? '') ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">изменить время</button>
                </form>
            </div>

            <div class="card" style="width: 18rem;">
                <div class="card-body">
                    <h3 class="card-title"><?= htmlspecialchars($applicationData['reason'] ?? '') ?></h3>
                    <p class="card-text">Пользователь: <?= htmlspecialchars($applicationData['user_id'] ?? '') ?></p>
                    <p class="card-text"><?= htmlspecialchars($applicationData['text'] ?? '') ?></p>
                    <div class="card-text">
                        <div class="opacity-50">дата и время посещения:</div>
                        <?= htmlspecialchars($applicationData['date'] ?? '') ?> <?= htmlspecialchars($applicationData['time'] ?? '') ?>
                    </div>
                    <div class="card-text">
                        <div class="opacity-50">дата и время создания:</div>
                        <?= htmlspecialchars($applicationData['create_at'] ?? '') ?>
                    </div>
                    
                    <!-- ИСПРАВЛЕНИЕ: Переводим сырую цифру статуса в понятный текст -->
                    <div class="card-text mb-3">
                        <div class="opacity-50">статус:</div>
                        <strong>
                            <?php 
                            $status_id = (int)($applicationData['status_id'] ?? $applicationData['status'] ?? 1);
                            if ($status_id === 1) echo 'На посещение';
                            if ($status_id === 2) echo 'Время забронировано';
                            if ($status_id === 3) echo 'Услуга оказана';
                            if ($status_id === 4) echo 'Посещение перенесено';
                            ?>
                        </strong>
                    </div>
                    
                    <!-- Кнопка подтверждения с правильным параметром set_status=2 -->
                    <a class="btn btn-primary" href="admin-panel.php?id=<?= $applicationData['id'] ?>&set_status=2">подтвердить</a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'src/footer.php' ?>
