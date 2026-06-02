<?php require 'src/init-feedback.php';?>
<?php include 'src/header.php'; ?>

    <main id="main" class="flex-shrink-0" role="main">
        <div class="container">
            <h1>Добавить отзыв</h1>
            
            <?php if(!empty($error)): ?>
                <div class="alert alert-warning"><?= $error ?></div>
            <?php endif ?>
            
            <div class="feedback-index p-3">
                <form id="w0" action="" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="_csrf"
                        value="Y8NMvvT3LR7_0FE4QlfcxYPKc6Y2OK44IrCGNdMqbagnjTjstcRneKWCP3EvEIap9vpLxXJbx1sS4-9C6ksc4w==">
                    <div class="mb-3 field-feedback-fio required">
                        <label class="form-label" for="feedback-fio">фио</label>
                        <input type="text" id="feedback-fio" class="form-control" name="name" value="<?= $feedback->getName() ?? '' ?>"
                            aria-required="true">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3 field-feedback-phone required">
                        <label class="form-label" for="feedback-phone">телефон</label>
                        <input type="text" id="feedback-phone" class="form-control" name="phone" value="<?= $feedback->getPhone() ?? '' ?>"
                            aria-required="true" placeholder="+79998887766">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3 field-feedback-text required">
                        <label class="form-label" for="feedback-text">отзыв</label>
                        <textarea id="feedback-text" class="form-control" name="feedback"
                            aria-required="true"><?= $feedback->getFeedback() ?? '' ?></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3 field-feedback-imagefile">
                        <label class="form-label" for="feedback-imagefile">фото</label>
                        <input type="hidden" name="Feedback[imageFile]" value=""><input type="file"
                            id="feedback-imagefile" class="form-control" name="imageFile">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3 field-feedback-agree required">
                        <div class="form-check">
                            <input type="hidden" name="agree" value="0"><input type="checkbox"
                                id="feedback-agree" class="form-check-input" name="agree" value="1"
                                aria-required="true">
                            <label class="form-check-label" for="feedback-agree">Согласие на обработку персональных данных</label>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">отправить</button>
                    </div>
                </form>
            </div>

            <div class="mt-5">
                <hr>
                <h2 class="my-4">Отзывы клиентов</h2>
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <?php if (!empty($feedbacks)): ?>
                        <?php foreach($feedbacks as $item): ?>
                            <div class="col">
                                <div class="card h-100 shadow-sm">
                                    <?php if(!empty($item['image'])): ?>
                                        <img src="<?= htmlspecialchars($item['image']) ?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Фото к отзыву">
                                    <?php endif; ?>
                                    <div class="card-body">
                                        <h5 class="card-title"><?= htmlspecialchars($item['user_name'] ?? '') ?></h5>
                                        <p class="card-text"><?= htmlspecialchars($item['feedback'] ?? '') ?></p>
                                        <small class="text-muted">Телефон: <?= htmlspecialchars($item['phone'] ?? '') ?></small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">Отзывов пока нет.</p>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </main>

<?php include 'src/footer.php'; ?>
