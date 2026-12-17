<?php
declare(strict_types=1);

$config = require __DIR__ . '/config.php';

Flight::set('app.config', $config);
Flight::set('flight.views.path', $config['views_path']);

Flight::register('db', PDO::class, [
    'sqlite:' . $config['db']['sqlite_path'],
    null,
    null,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ],
]);

/**
 * Helper de rendu avec layout commun (header + contenu de la vue + footer).
 */
Flight::map('renderPage', function (string $view, array $data = []): void {
    Flight::render($view, $data, 'content');
    Flight::render('layout', $data);
});

require __DIR__ . '/routes.php';
