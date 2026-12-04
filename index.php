<?php
/**
 * Scamlytics Front Controller
 *
 * Handles basic page routing for all application screens.
 */

require_once __DIR__ . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'app.php';
require_once __DIR__ . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'db.php';
require_once __DIR__ . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'helpers.php';

$routes = get_app_routes();
$requestedPage = trim((string) ($_GET['page'] ?? 'dashboard'));

if (!array_key_exists($requestedPage, $routes)) {
    $activePage = 'dashboard';
    $routeNotice = 'The requested screen was not found. Showing the Dashboard instead.';
} else {
    $activePage = $requestedPage;
    $routeNotice = '';
}

$pageTitle = $routes[$activePage]['title'];
$pageFile = BASE_PATH . DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR . $routes[$activePage]['file'];

require BASE_PATH . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'header.php';

if ($routeNotice !== '') {
    echo '<div class="alert alert-warning">' . e($routeNotice) . '</div>';
}

if (file_exists($pageFile)) {
    require $pageFile;
} else {
    echo '<div class="alert alert-error">Page module could not be loaded.</div>';
}

require BASE_PATH . DIRECTORY_SEPARATOR . 'includes' . DIRECTORY_SEPARATOR . 'footer.php';
