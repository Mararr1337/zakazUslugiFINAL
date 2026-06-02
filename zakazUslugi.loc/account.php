<?php require 'src/init-account.php'; ?>
<?php include 'src/header.php' ?>
        <main id="main" class="flex-shrink-0" role="main">
            <div class="container">
                <nav aria-label="breadcrumb">
                    <ol id="w4" class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Главная</a></li>
                        <li class="breadcrumb-item active" aria-current="page">заявки</li>
                    </ol>
                </nav>
                <div class="application-index">
    
                    <h1>заявки</h1>
    
                    <p>
                        <a class="btn btn-success" href="add-application.php">подать заявку</a>
                    </p>
                    <p>
                        <a class="btn btn-primary" href="change-password.php">сменить пароль</a>
                    </p>
    
                    <div id="p0" data-pjax-container="" data-pjax-push-state data-pjax-timeout="1000">
                        <div class="application-search">
                            <form id="w0" action="account.php" method="get" data-pjax="1">
                                <div class="form-group field-applicationsearch-status_id">
                                    <label class="control-label" for="applicationsearch-status_id">статус</label>
                                    <select id="applicationsearch-status_id" class="form-control" name="status_id">
                                        <option value="">выберите статус</option>
                                        <option value="1" <?= isset($_GET['status_id']) && $_GET['status_id'] == '1' ? 'selected' : '' ?>>На посещение</option>
                                        <option value="2" <?= isset($_GET['status_id']) && $_GET['status_id'] == '2' ? 'selected' : '' ?>>Время забронировано</option>
                                        <option value="3" <?= isset($_GET['status_id']) && $_GET['status_id'] == '3' ? 'selected' : '' ?>>Услуга оказана</option>
                                        <option value="4" <?= isset($_GET['status_id']) && $_GET['status_id'] == '4' ? 'selected' : '' ?>>Посещение перенесено</option>
                                    </select>
                                    <div class="help-block"></div>
                                </div>
                                <div class="form-group mb-3">
                                    <button type="submit" class="btn btn-primary">найти</button>
                                    <a class="btn btn-outline-secondary" href="account.php">сбросить</a>
                                </div>
                            </form>
                        </div>
                        <div id="w1" class="list-view">
                            <div class="row row-cols-1 row-cols-md-3 g-4">
                                <?php foreach($applications as $app): ?>
                                <div class="item col">
                                    <div class="card" style="width: 18rem;">
                                        <div class="card-body d-flex flex-column justify-content-between h-100">
                                            <div>
                                                <h5 class="card-title"><?= htmlspecialchars($app['reason']) ?></h5>
                                                <p class="card-text"><?= htmlspecialchars($app['text']) ?></p>
                                                <div class="card-text">
                                                    <div class="opacity-50">дата и время посещения:</div>
                                                    <?= $app['date'] ?> <?= $app['time'] ?>
                                                </div>
                                                <div class="card-text">
                                                    <div class="opacity-50">дата и время создания:</div>
                                                    <?= $app['create_at'] ?>
                                                </div>
                                                <div class="card-text mb-3">
                                                    <div class="opacity-50">статус:</div>
                                                    <strong>
                                                        <?php 
                                                        $statusId = (int)($app['status_id'] ?? $app['status']);
                                                        if ($statusId === 1) echo 'На посещение';
                                                        elseif ($statusId === 2) echo 'Время забронировано';
                                                        elseif ($statusId === 3) echo 'Услуга оказана';
                                                        elseif ($statusId === 4) echo 'Посещение перенесено';
                                                        else echo 'Неизвестно (' . $statusId . ')';
                                                        ?>
                                                    </strong>
                                                </div>
                                            </div>
                                            <div class="d-flex gap-2 mt-auto">
                                                <a class="btn btn-primary btn-sm" href="application.php?id=<?= $app['id'] ?>">просмотр</a>
                                                <a class="btn btn-danger btn-sm" href="delete-app.php?id=<?= $app['id'] ?>">отменить</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
<?php include 'src/footer.php' ?>
