<?php

// Ensure writable temporary directories exist on Vercel serverless
foreach (['/tmp/views', '/tmp/cache', '/tmp/sessions'] as $directory) {
    if (! is_dir($directory)) {
        mkdir($directory, 0755, true);
    }
}

// Forward incoming requests to Laravel's front controller
require __DIR__.'/../public/index.php';
