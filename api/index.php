<?php

// Kembalikan prefix /api jika terpotong oleh runtime Vercel saat routing ke /api/index.php
$uri = $_SERVER['REQUEST_URI'] ?? '/';
if ($uri !== '/' && $uri !== '/api' && !str_starts_with($uri, '/api/')) {
    $_SERVER['REQUEST_URI'] = '/api' . $uri;
}

require __DIR__ . '/../public/index.php';