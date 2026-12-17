<?php
declare(strict_types=1);

// Autoloader simple sans Composer pour les classes du dossier app/
spl_autoload_register(function (string $class): void {
    $prefix = 'app\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file = __DIR__ . '/../app/' . str_replace('\\', DIRECTORY_SEPARATOR, $relative) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

require_once __DIR__ . '/../app/core/Flight.php';
require_once __DIR__ . '/../app/config/bootstrap.php';

Flight::start();
