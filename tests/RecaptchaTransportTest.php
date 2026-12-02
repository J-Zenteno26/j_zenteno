<?php
// Run with php -n so fake cURL functions cannot make real requests.
declare(strict_types=1);
if (extension_loaded('curl')) { fwrite(STDERR, "Use php -n for this test.\n"); exit(1); }
foreach (['CURLOPT_POST', 'CURLOPT_POSTFIELDS', 'CURLOPT_HTTPHEADER', 'CURLOPT_RETURNTRANSFER', 'CURLOPT_FOLLOWLOCATION', 'CURLOPT_CONNECTTIMEOUT', 'CURLOPT_TIMEOUT', 'CURLOPT_SSL_VERIFYPEER', 'CURLOPT_SSL_VERIFYHOST', 'CURLOPT_PROTOCOLS', 'CURLPROTO_HTTPS', 'CURLINFO_RESPONSE_CODE'] as $i => $name) { define($name, $i + 1); }
if (!function_exists('curl_init')) {
function curl_init($url) { $GLOBALS['url'] = $url; return new stdClass(); }
function curl_setopt_array($handle, $options) { $GLOBALS['options'] = $options; return true; }
function curl_exec($handle) { return $GLOBALS['body']; }
function curl_getinfo($handle, $option) { return $GLOBALS['status']; }
function curl_close($handle) {}
}
require_once __DIR__ . '/../src/ContactForm.php';
$method = new ReflectionMethod(ContactForm::class, 'verifyRecaptcha');
$count = 0;
foreach ([[200, '{"success":true}', true], [200, '{"success":false}', false], [200, '{"success":"true"}', false], [200, '{', false], [200, 'null', false], [500, '{"success":true}', false], [200, false, false]] as [$status, $body, $expected]) {
    if ($method->invoke(null, 'fake-secret', 'fake-token') !== $expected) { throw new RuntimeException('Response validation failed'); }
    $count++;
}
parse_str($options[CURLOPT_POSTFIELDS], $fields);
if ($url !== 'https://www.google.com/recaptcha/api/siteverify' || !$options[CURLOPT_POST]
    || $fields !== ['secret' => 'fake-secret', 'response' => 'fake-token']
    || !$options[CURLOPT_SSL_VERIFYPEER] || $options[CURLOPT_SSL_VERIFYHOST] !== 2
    || $options[CURLOPT_FOLLOWLOCATION] || $options[CURLOPT_TIMEOUT] !== 8 || $options[CURLOPT_CONNECTTIMEOUT] !== 3) {
    throw new RuntimeException('Transport validation failed');
}
echo ($count + 1) . " reCAPTCHA transport checks passed; cURL simulated.\n";
