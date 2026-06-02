<!DOCTYPE html>
<html lang="ru-RU" class="h-100">

<head>
    <title>Заказ услуги</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="css/bootstrap.css" rel="stylesheet">
    <link href="css/site.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body class="d-flex flex-column h-100">

    <?php 
    if (!isset($page)) {
        $page = basename($_SERVER['SCRIPT_NAME']);
    }
    ?>

    <header id="header">
        <nav class="navbar-expand-md navbar-dark bg-dark fixed-top navbar">
            <div class="container">
                <a class="navbar-brand" href="index.php">Заказ услуги</a>
                <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav-collapse"
                    aria-controls="nav-collapse" aria-expanded="false" aria-label="Переключить навигацию">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div id="nav-collapse" class="collapse navbar-collapse">
                    <ul class="navbar-nav nav">
                        
                        <!-- Отзывы -->
                        <li class="nav-item">
                            <a class="nav-link <?= ($page == 'feedback.php' || $page == 'admin-feedback.php') ? 'active' : '' ?>" href="feedback.php">отзывы</a>
                        </li>
                        
                        <?php if(isset($user) && $user->isGuest): ?>
                            <!-- Войти (только для гостей) -->
                            <li class="nav-item">
                                <a class="nav-link <?= $page == 'login.php' ? 'active' : '' ?>" href="login.php">войти</a>
                            </li>
                        <?php elseif(isset($user)): ?>
                            <!-- Выйти (для всех авторизованных, включая админа) -->
                            <li class="nav-item">
                                <a class="nav-link" href="logout.php"><?= htmlspecialchars($user->getLogin()) ?> выйти</a>
                            </li>
                        <?php endif ?>

                        <!-- ИСПРАВЛЕНИЕ: Регистрация скрыта от гостей и показывается ТОЛЬКО авторизованному админу -->
                        <?php if (isset($user) && !$user->isGuest && $user->isAdmin()): ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $page == 'register.php' ? 'active' : '' ?>" href="register.php">регистрация</a>
                            </li>
                        <?php endif; ?>
                        
                        <!-- Личный кабинет (показывается ТОЛЬКО обычным пользователям; для админа и гостей скрыт) -->
                        <?php if (isset($user) && (!$user->isGuest && !$user->isAdmin()) && $page !== 'login.php'): ?>
                            <li class="nav-item">
                                <a class="nav-link <?= ($page == 'account.php' || $page == 'application.php') ? 'active' : '' ?>" href="account.php">личный кабинет</a>
                            </li>
                        <?php endif; ?>
                        
                        <!-- Админка -->
                        <?php if(isset($user) && !$user->isGuest && $user->isAdmin()): ?>
                            <li class="nav-item">
                                <a class="nav-link <?= ($page == 'admin-panel.php' || $page == 'admin-app.php') ? 'active' : '' ?>" href="admin-panel.php">админка</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $page == 'admin-feedback.php' ? 'active' : '' ?>" href="admin-feedback.php">модерация отзывов</a>
                            </li>
                        <?php endif; ?>
                        
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    
    <div class="container">
    <?php 
    if (session_status() === PHP_SESSION_NONE) { session_start(); }

    $message = $_SESSION['flash'] ?? $flash ?? null;
    if (!empty($message)) : 
        unset($_SESSION['flash']); 
    ?>
        <div class="bg-success p-2 mb-3 text-white rounded"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
