<?php

declare(strict_types=1);
require_once __DIR__ . '/../src/ContactForm.php';

use PHPMailer\PHPMailer\PHPMailer;

final class FakeContactMailer extends PHPMailer
{
    public bool $sent = false;
    public bool $fail = false;
    public function send()
    {
        if ($this->fail) {
            throw new RuntimeException('SIMULATED_INTERNAL_DETAIL');
        }
        $this->sent = true;
        return true;
    }
}

$config = [
    'SMTP_HOST' => 'smtp.example.com', 'SMTP_PORT' => '587',
    'SMTP_USERNAME' => 'fake-user', 'SMTP_PASSWORD' => 'fake-password',
    'SMTP_FROM_EMAIL' => 'sender@example.com', 'SMTP_FROM_NAME' => 'Example',
    'SMTP_TO_EMAIL' => 'recipient@example.com', 'RECAPTCHA_SECRET_KEY' => 'fake-secret',
];
$post = ['name' => '<b>Ada</b>', 'email' => 'ada@example.com', 'phone' => '+56000000000',
    'subject' => '<script>test</script>', 'message' => "Hello\nWorld", 'g-recaptcha-response' => 'fake-token'];
$passed = 0;
$check = static function (bool $ok, string $name) use (&$passed): void {
    if (!$ok) { throw new RuntimeException('Failed: ' . $name); }
    $passed++;
    echo "[OK] $name\n";
};
$mail = new FakeContactMailer(true);
$verified = 0;
$form = new ContactForm(static fn ($key) => $config[$key],
    static function ($secret, $token) use (&$verified, $check): bool {
        $check($secret === 'fake-secret' && $token === 'fake-token', 'verification receives synthetic credentials');
        $verified++;
        return true;
    }, static fn () => $mail);
$check($form->handle('GET', $post)[0] === 405, 'rejects GET');
foreach (['name', 'email', 'phone', 'subject', 'message', 'g-recaptcha-response'] as $field) {
    $bad = $post; $bad[$field] = [];
    $check($form->handle('POST', $bad)[0] === 400, 'rejects array: ' . $field);
}
foreach (['name', 'email', 'phone', 'message', 'g-recaptcha-response'] as $field) {
    $bad = $post; unset($bad[$field]);
    $check($form->handle('POST', $bad)[0] === 400, 'requires: ' . $field);
}
$bad = $post; $bad['email'] = 'invalid';
$check($form->handle('POST', $bad)[0] === 400, 'rejects invalid email');
$check($verified === 0 && !$mail->sent, 'invalid input makes no external calls');
foreach (array_keys($config) as $missing) {
    $formMissing = new ContactForm(static fn ($key) => $key === $missing ? '' : $config[$key],
        static function (): never { throw new LogicException('Must not verify'); });
    $check($formMissing->handle('POST', $post) === [503, 'El formulario no está disponible temporalmente.'], 'missing config: ' . $missing);
}
$failedCaptcha = new ContactForm(static fn ($key) => $config[$key], static fn () => false,
    static function (): never { throw new LogicException('Must not send'); });
$check($failedCaptcha->handle('POST', $post)[0] === 400, 'failed captcha prevents send');
$networkFailure = new ContactForm(static fn ($key) => $config[$key], static function (): never { throw new RuntimeException('SIMULATED_INTERNAL_DETAIL'); });
$check($networkFailure->handle('POST', $post) === [502, 'No se pudo enviar el mensaje. Intenta nuevamente.'], 'verification failure sanitized');
$check($form->handle('POST', $post) === [200, 'OK'] && $mail->sent, 'successful send preserves OK contract');
$check($mail->Mailer === 'smtp' && $mail->SMTPAuth && $mail->Port === 587 && $mail->SMTPSecure === PHPMailer::ENCRYPTION_STARTTLS, 'SMTP transport preserved');
$check($mail->SMTPOptions['ssl']['verify_peer'] && $mail->SMTPOptions['ssl']['verify_peer_name'] && !$mail->SMTPOptions['ssl']['allow_self_signed'], 'TLS verification enabled');
$check($mail->Timeout === 10 && $mail->SMTPDebug === 0, 'bounded SMTP timeout and no debug');
$check(str_contains($mail->Body, '&lt;b&gt;Ada&lt;/b&gt;') && !str_contains($mail->Body, '<script>'), 'HTML fields escaped');
$mail->fail = true;
$check($form->handle('POST', $post) === [502, 'No se pudo enviar el mensaje. Intenta nuevamente.'], 'SMTP exception sanitized');
echo "$passed checks passed; no network or real credentials used.\n";
