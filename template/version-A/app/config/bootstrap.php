<?php
declare(strict_types=1);

$config = require __DIR__ . '/config.php';

Flight::set('app.config', $config);
Flight::set('flight.views.path', $config['views_path']);

/*
 * Décommenter une fois la base de données créée :
 *
 * $db = $config['db'];
 * $dsn = sprintf(
 *     'mysql:host=%s;dbname=%s;charset=%s',
 *     $db['host'],
 *     $db['name'],
 *     $db['charset']
 * );
 * Flight::register('db', PDO::class, [
 *     $dsn,
 *     $db['user'],
 *     $db['pass'],
 *     [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],
 * ]);
 */

/**
 * Helper de rendu avec layout commun (header + contenu de la vue + footer).
 */
Flight::map('renderPage', function (string $view, array $data = []): void {
    Flight::render($view, $data, 'content');
    Flight::render('layout', $data);
});

require __DIR__ . '/routes.php';
