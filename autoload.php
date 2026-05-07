<?php
spl_autoload_register(function ($className) {
    $className = ltrim($className, '\\');
    $path = str_replace('\\', DIRECTORY_SEPARATOR, $className);
    
    $directories = [
        __DIR__ . '/src/controllers/',
        __DIR__ . '/src/models/',
        __DIR__ . '/src/core/',
        __DIR__ . '/src/helpers/',
    ];
    
    foreach ($directories as $baseDir) {
        $file = $baseDir . $path . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});
