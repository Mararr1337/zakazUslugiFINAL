<?php require 'src/init-AdminPanel.php'; ?>
<?php include 'src/header.php'; ?>

<main id="main" class="flex-shrink-0" role="main">
    <div class="container">
        
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Главная</a></li>
                <li class="breadcrumb-item active">Панель администратора</li>
            </ol>
        </nav>

        <div class="admin-index">
            <h1 class="mb-4">Заявки</h1>

            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php if (!empty($applications)): ?>
                    <?php foreach ($applications as $item): ?>
                        
                        <?php 
                        // БЕЗОПАСНЫЙ СПОСОБ: Используем объект нового пользователя, чтобы узнать имя по ID
                        $userId = (int)($item['user_id'] ?? 0);
                        $senderName = $userId; // По умолчанию оставляем цифру, если пользователя не найдут
                        
                        if ($userId > 0) {
                            $searchUser = new \src\User($request, $db);
                            $foundUserData = $searchUser->getId($userId);
                            if (!empty($foundUserData) && isset($foundUserData[0]['name'])) {
                                $senderName = $foundUserData[0]['name']; // Заменяем цифру на реальное ФИО
                            }
                        }
                        ?>

                        <div class="col">
                            <div class="card h-100 shadow-sm" style="width: 18rem;">
                                <div class="card-body d-flex flex-column justify-content-between">
                                    <div>
                                        <h5 class="card-title text-dark fw-bold mb-2">
                                            <?= htmlspecialchars($item['reason'] ?? 'Заявка') ?>
                                        </h5>
                                        <p class="card-text text-muted small mb-3">
                                            <?= htmlspecialchars($item['text'] ?? '') ?>
                                        </p>
                                        
                                        <div class="mb-2 small">
                                            <span class="text-muted">дата и время посещения:</span><br>
                                            <strong><?= htmlspecialchars($item['date'] ?? '') ?></strong>
                                        </div>
                                        
                                        <div class="mb-2 small">
                                            <span class="text-muted">дата и время создания:</span><br>
                                            <span class="text-secondary"><?= htmlspecialchars($item['create_at'] ?? '') ?></span>
                                        </div>
                                        
                                        <div class="mb-3 small">
                                            <span class="text-muted">отправитель:</span><br>
                                            <!-- Вывод имени вместо цифры -->
                                            <strong><?= htmlspecialchars($senderName) ?></strong>
                                        </div>
                                    </div>

                                    <div class="mt-3 pt-2 border-top">
                                        <div class="card-text mb-3 small">
                                            <span class="text-muted">текущий статус:</span><br>
                                            <strong>
                                                <?php 
                                                $status_id = (int)($item['status_id'] ?? 1);
                                                if ($status_id === 1) echo 'На посещение';
                                                if ($status_id === 2) echo 'Время забронировано';
                                                if ($status_id === 3) echo 'Услуга оказана';
                                                if ($status_id === 4) echo 'Посещение перенесено';
                                                ?>
                                            </strong>
                                        </div>

                                        <div class="d-flex gap-2">
                                            <a class="btn btn-primary btn-sm w-50" href="admin-app.php?id=<?= $item['id'] ?>">просмотр</a>
                                            
                                            <?php if ((int)$item['status_id'] === 1): ?>
                                                <a class="btn btn-success btn-sm w-50" href="admin-panel.php?id=<?= $item['id'] ?>&status_id=2">Подтвердить</a>
                                            <?php elseif ((int)$item['status_id'] === 2 || (int)$item['status_id'] === 4): ?>
                                                <a class="btn btn-danger btn-sm w-50" href="admin-panel.php?id=<?= $item['id'] ?>&status_id=3">Завершить</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 w-100">
                        <div class="alert alert-info text-center py-4">
                            Заявок не найдено.
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</main>

<?php include 'src/footer.php'; ?>
