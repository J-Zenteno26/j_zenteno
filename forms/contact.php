<?php

declare(strict_types=1);

ini_set('display_errors', '0');
require_once __DIR__ . '/../src/ContactForm.php';
header('Content-Type: text/plain; charset=UTF-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
[$status, $message] = (new ContactForm())->handle($_SERVER['REQUEST_METHOD'] ?? '', $_POST);
http_response_code($status);
echo $message;
