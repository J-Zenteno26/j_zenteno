<?php

declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

require_once __DIR__ . '/PrivateConfig.php';
require_once __DIR__ . '/Exception.php';
require_once __DIR__ . '/PHPMailer.php';
require_once __DIR__ . '/SMTP.php';

final class ContactForm
{
    public function __construct(
        private ?Closure $configuration = null,
        private ?Closure $verify = null,
        private ?Closure $mailer = null
    ) {}

    /** @return array{0:int,1:string} */
    public function handle(string $method, array $post): array
    {
        if ($method !== 'POST') {
            return [405, 'Solicitud no permitida.'];
        }
        foreach (['name', 'email', 'phone', 'subject', 'message', 'g-recaptcha-response'] as $field) {
            if (isset($post[$field]) && !is_string($post[$field])) {
                return [400, 'Solicitud no válida.'];
            }
        }
        $name = trim($post['name'] ?? '');
        $email = trim($post['email'] ?? '');
        $phone = trim($post['phone'] ?? '');
        $subject = trim($post['subject'] ?? 'Nueva solicitud ZentDigital');
        $message = trim($post['message'] ?? '');
        $token = trim($post['g-recaptcha-response'] ?? '');
        if ($name === '' || $email === '' || $message === '') {
            return [400, 'Por favor completa todos los campos obligatorios.'];
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [400, 'El correo ingresado no es válido.'];
        }
        if ($phone === '') {
            return [400, 'Por favor ingresa tu número de contacto.'];
        }
        if ($token === '') {
            return [400, 'Por favor confirma que no eres un robot.'];
        }
        try {
            $get = $this->configuration ?? PrivateConfig::get(...);
            $config = [];
            foreach (['SMTP_HOST', 'SMTP_PORT', 'SMTP_USERNAME', 'SMTP_PASSWORD', 'SMTP_FROM_EMAIL', 'SMTP_FROM_NAME', 'SMTP_TO_EMAIL', 'RECAPTCHA_SECRET_KEY'] as $key) {
                $config[$key] = $get($key);
                if (!is_string($config[$key]) || $config[$key] === '') {
                    throw new RuntimeException('Missing configuration.');
                }
            }
            if (filter_var($config['SMTP_PORT'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]) === false
                || !filter_var($config['SMTP_FROM_EMAIL'], FILTER_VALIDATE_EMAIL)
                || !filter_var($config['SMTP_TO_EMAIL'], FILTER_VALIDATE_EMAIL)) {
                throw new RuntimeException('Invalid configuration.');
            }
        } catch (Throwable) {
            return [503, 'El formulario no está disponible temporalmente.'];
        }
        try {
            $verify = $this->verify ?? self::verifyRecaptcha(...);
            if ($verify($config['RECAPTCHA_SECRET_KEY'], $token) !== true) {
                return [400, 'No se pudo validar el reCAPTCHA.'];
            }
            $mail = $this->mailer === null ? new PHPMailer(true) : ($this->mailer)();
            $mail->isSMTP();
            $mail->Host = $config['SMTP_HOST'];
            $mail->SMTPAuth = true;
            $mail->Username = $config['SMTP_USERNAME'];
            $mail->Password = $config['SMTP_PASSWORD'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = (int) $config['SMTP_PORT'];
            $mail->Timeout = 10;
            $mail->getSMTPInstance()->Timelimit = 10;
            $mail->SMTPDebug = 0;
            $mail->SMTPOptions = ['ssl' => ['verify_peer' => true, 'verify_peer_name' => true, 'allow_self_signed' => false]];
            $mail->CharSet = 'UTF-8';
            $mail->setFrom($config['SMTP_FROM_EMAIL'], $config['SMTP_FROM_NAME']);
            $mail->addAddress($config['SMTP_TO_EMAIL'], $config['SMTP_FROM_NAME']);
            $mail->addReplyTo($email, $name);
            $mail->isHTML(true);
            $mail->Subject = 'Nueva solicitud Zent Digital: ' . $subject;
            $escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $mail->Body = '<h2>Nueva solicitud desde Zent Digital</h2>'
                . '<p><strong>Nombre:</strong> ' . $escape($name) . '</p>'
                . '<p><strong>Teléfono / WhatsApp:</strong> ' . $escape($phone) . '</p>'
                . '<p><strong>Email:</strong> ' . $escape($email) . '</p>'
                . '<p><strong>Asunto:</strong> ' . $escape($subject) . '</p>'
                . '<p><strong>Mensaje:</strong></p><p>' . nl2br($escape($message)) . '</p>';
            $mail->AltBody = "Nueva solicitud desde Zent Digital\n\nNombre: $name\nEmail: $email\nAsunto: $subject\nTeléfono / WhatsApp: $phone\nMensaje:\n$message";
            if (!$mail->send()) {
                throw new RuntimeException('Send failed.');
            }
            return [200, 'OK'];
        } catch (Throwable) {
            return [502, 'No se pudo enviar el mensaje. Intenta nuevamente.'];
        }
    }

    private static function verifyRecaptcha(string $secret, string $token): bool
    {
        $handle = curl_init('https://www.google.com/recaptcha/api/siteverify');
        if ($handle === false) {
            return false;
        }
        try {
            curl_setopt_array($handle, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => http_build_query(['secret' => $secret, 'response' => $token], '', '&', PHP_QUERY_RFC3986),
                CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => false,
                CURLOPT_CONNECTTIMEOUT => 3,
                CURLOPT_TIMEOUT => 8,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
            ]);
            $body = curl_exec($handle);
            $status = (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
            if (!is_string($body) || $status !== 200) {
                return false;
            }
            $result = json_decode($body, true);
            return is_array($result) && ($result['success'] ?? null) === true;
        } finally {
            curl_close($handle);
        }
    }
}
