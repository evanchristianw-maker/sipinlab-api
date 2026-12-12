<?php

// Paksa Symfony/Laravel menganggap entry point berada di root (/index.php), bukan /api/index.php
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

// Pastikan REQUEST_URI tetap diawali /api
$uri = $_SERVER['REQUEST_URI'] ?? '/';
if ($uri !== '/' && $uri !== '/api' && !str_starts_with($uri, '/api/')) {
    $_SERVER['REQUEST_URI'] = '/api' . (str_starts_with($uri, '/') ? $uri : '/' . $uri);
}

require __DIR__ . '/../public/index.php';