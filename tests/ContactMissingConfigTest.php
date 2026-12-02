<?php
declare(strict_types=1);
// No external file is present in this workspace; clear process variables explicitly.
require_once __DIR__ . '/../src/ContactForm.php';
if (is_file(dirname(__DIR__, 2) . '/private/zentdigital-env.php')) {
    fwrite(STDERR, "Missing-configuration test requires an isolated workspace without private configuration.\n"); exit(1);
}
foreach (['SMTP_HOST', 'SMTP_PORT', 'SMTP_USERNAME', 'SMTP_PASSWORD', 'SMTP_FROM_EMAIL', 'SMTP_FROM_NAME', 'SMTP_TO_EMAIL', 'RECAPTCHA_SECRET_KEY'] as $key) { putenv($key); }
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST = ['name' => 'Ada', 'email' => 'ada@example.com', 'phone' => '000', 'message' => 'Test', 'g-recaptcha-response' => 'fake-token'];
ob_start();
require __DIR__ . '/../forms/contact.php';
$body = ob_get_clean();
if (http_response_code() !== 503 || $body !== 'El formulario no está disponible temporalmente.') { throw new RuntimeException('Missing configuration test failed'); }
echo "Endpoint without private configuration: 503, sanitized response.\n";
