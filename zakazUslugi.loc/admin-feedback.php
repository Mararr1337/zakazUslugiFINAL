<?php require 'src/init-AdminFeedbacks.php'; ?>
<?php include 'src/header.php'; ?>

<main id="main" class="flex-shrink-0" role="main">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Главная</a></li>
                <li class="breadcrumb-item active">Модерация отзывов</li>
            </ol>
        </nav>

        <h1 class="mb-4">Модерация отзывов</h1>

        <!-- Переключатели режимов просмотра -->
        <div class="mb-4">
            <a href="admin-feedback.php?only_new=1" class="btn <?= isset($_GET['only_new']) ? 'btn-warning' : 'btn-outline-warning' ?>">Только новые</a>
            <a href="admin-feedback.php" class="btn <?= !isset($_GET['only_new']) ? 'btn-secondary' : 'btn-outline-secondary' ?>">Показать все</a>
        </div>

        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php if (!empty($feedbacks)): ?>
                <?php foreach($feedbacks as $item): ?>
                <div class="col">
                    <div class="card h-100" style="width: 18rem;">
                        <?php if(!empty($item['image'])): ?>
                            <img src="<?= htmlspecialchars($item['image']) ?>" class="card-img-top" alt="Отзыв" style="height: 150px; object-fit: cover;">
                        <?php endif; ?>
                        
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title"><?= htmlspecialchars($item['user_name'] ?? 'Отзыв') ?></h5>
                                <p class="card-text"><?= htmlspecialchars($item['feedback'] ?? '') ?></p>
                                <p class="text-muted small">Текущий статус: 
                                    <strong>
                                        <?php 
                                        if((int)$item['status_id'] === 1) echo 'Новый';
                                        if((int)$item['status_id'] === 2) echo 'Опубликован';
                                        if((int)$item['status_id'] === 3) echo 'Отклонен';
                                        ?>
                                    </strong>
                                </p>
                            </div>

                            <div class="d-flex gap-2 mt-3">
                                <?php 
                                $current_filter = isset($_GET['only_new']) ? '&only_new=1' : ''; 
                                $status = (int)$item['status_id'];
                                ?>

                                <?php if ($status === 1): ?>
                                    <a class="btn btn-success btn-sm" href="admin-feedback.php?id=<?= $item['id'] ?>&set_status=2<?= $current_filter ?>">Опубликовать</a>
                                    <a class="btn btn-danger btn-sm" href="admin-feedback.php?id=<?= $item['id'] ?>&set_status=3<?= $current_filter ?>">Отклонить</a>
                                
                                <?php elseif ($status === 2): ?>
                                    <a class="btn btn-danger btn-sm" href="admin-feedback.php?id=<?= $item['id'] ?>&set_status=3<?= $current_filter ?>">Отклонить</a>
                                
                                <?php elseif ($status === 3): ?>
                                    <a class="btn btn-success btn-sm" href="admin-feedback.php?id=<?= $item['id'] ?>&set_status=2<?= $current_filter ?>">Опубликовать</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 w-100">
                    <p class="text-muted bg-light p-4 rounded text-center">Отзывов в выбранной категории не найдено.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include 'src/footer.php'; ?>
