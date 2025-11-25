<?php
// Подключаем ядро приложения
require_once 'core/init.php';

$router = new Router();

// Определяем маршруты
$router->addRoute('GET', '/', function() {
    include 'header.php';
    ?>
    <main>
        <div class="container">
            <h1>Добро пожаловать на главную страницу</h1>
            <p>Это пример содержимого главной страницы.</p>
        </div>
    </main>
    <?php
    include 'footer.php';
});

// Добавим еще несколько примеров маршрутов
$router->addRoute('GET', '/about', function() {
    include 'header.php';
    ?>
    <main>
        <div class="container">
            <h1>О нас</h1>
            <p>Это страница о нас.</p>
        </div>
    </main>
    <?php
    include 'footer.php';
});

$router->addRoute('GET', '/contact', function() {
    include 'header.php';
    ?>
    <main>
        <div class="container">
            <h1>Контакты</h1>
            <p>Это страница с контактами.</p>
        </div>
    </main>
    <?php
    include 'footer.php';
});

// Пример маршрута с параметрами
$router->addRoute('GET', '/user/{id}', function($id) {
    include 'header.php';
    ?>
    <main>
        <div class="container">
            <h1>Профиль пользователя</h1>
            <p>ID пользователя: <?php echo htmlspecialchars($id); ?></p>
        </div>
    </main>
    <?php
    include 'footer.php';
});

// Обрабатываем запрос
$router->handleRequest();
?>
