<?php

require_once __DIR__ . '/includes/demo-discovery.php';

$routes = [
    '/' => 'pages/home.php',
];

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$page = $routes[$uri] ?? null;
$demoName = null;

if (!$page && preg_match('#^/([a-z0-9_-]+)/([a-z0-9_-]+)$#', $uri, $matches)) {
    $candidate = $matches[1] . '/' . $matches[2];
    $demoRoot = __DIR__ . '/demos/' . $candidate;

    if (is_file($demoRoot . '/index.html')
        && is_file($demoRoot . '/style.css')
        && is_file($demoRoot . '/script.js')) {
        $demoName = $candidate;
        $page = 'pages/demo.php';
    }
}

if ($uri === '/') {
    $title = 'Accueil';
    $activePage = '/';
} elseif ($demoName) {
    $title = demoDisplayName($demoName);
    $activePage = $uri;
} else {
    http_response_code(404);
    $title = 'Page introuvable';
    $activePage = '';
}

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/sidebar.php';

if ($page) {
    require __DIR__ . '/' . $page;
} else {
    echo '<main class="p-10"><h1 class="text-3xl font-bold">404 - Page introuvable</h1><a href="/" class="text-violet-400 underline mt-4 inline-block">Retour à l’accueil</a></main>';
}

require __DIR__ . '/includes/footer.php';