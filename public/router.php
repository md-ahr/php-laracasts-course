<?php

// If the request maps to a real file in the public directory, serve it directly.
if (file_exists(__DIR__ . '/' . $_SERVER['REQUEST_URI']) && !is_dir(__DIR__ . '/' . $_SERVER['REQUEST_URI'])) {
    return false;
}

// Otherwise, route all requests through the application entry point.
require_once __DIR__ . '/index.php';
