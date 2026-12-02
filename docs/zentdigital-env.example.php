<?php
// Copy outside the repository/public directory before entering real values.
// Existing environment values are preserved when a placeholder is empty.
$values = [
    'SMTP_HOST' => 'smtp.example.com',
    'SMTP_PORT' => '587',
    'SMTP_USERNAME' => '',
    'SMTP_PASSWORD' => '',
    'SMTP_FROM_EMAIL' => 'sender@example.com',
    'SMTP_FROM_NAME' => 'Example',
    'SMTP_TO_EMAIL' => 'recipient@example.com',
    'RECAPTCHA_SECRET_KEY' => '',
    'GOOGLE_CLIENT_ID' => '',
    'GOOGLE_CLIENT_SECRET' => '',
    'GOOGLE_REDIRECT_URI' => '',
    'GOOGLE_OAUTH_ADMIN_USER' => '',
    'GOOGLE_OAUTH_ADMIN_PASSWORD_HASH' => '',
    'GOOGLE_OAUTH_TOKEN_FILE' => '',
    'GOOGLE_BUSINESS_ACCOUNT_ID' => '',
    'GOOGLE_BUSINESS_LOCATION_ID' => '',
    'GOOGLE_BUSINESS_LOCATION_NAME' => '',
    'GOOGLE_BUSINESS_CACHE_FILE' => '',
    'GOOGLE_BUSINESS_CACHE_TTL' => '',
];
foreach ($values as $name => $value) {
    if ($value !== '') {
        putenv($name . '=' . $value);
    }
}
