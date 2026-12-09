<?php
/*
 * Sending email. Settings: 'mail' in config.php (see config.example.php).
 *
 *   driver 'log'  -> nothing is sent; each email is saved as an .eml file in storage/mail/
 *                    (double-click to open it in Outlook / Thunderbird). Good for XAMPP.
 *   driver 'smtp' -> sent through your SMTP server with PHPMailer (run `composer install` once).
 *   driver 'off'  -> no emails at all, nothing saved (public demo: visitors' details aren't kept in files).
 *
 * Sending never stops the page: a failure is written to the PHP error log and send_mail() returns false.
 */

require_once __DIR__ . '/config.php';

const MAIL_LOG_DIR = __DIR__ . '/../storage/mail';

/** Mail settings with defaults, so an older config.php without a 'mail' section still works. */
function mail_config(): array
{
    $mail = (app_config()['mail'] ?? []) + [
        'driver'      => 'log',
        'from_email'  => 'no-reply@gosrilanka.com',
        'from_name'   => 'GO SRILANKA',
        'staff_email' => 'info@gosrilanka.com',
        'smtp'        => [],
    ];
    $mail['smtp'] += ['host' => '', 'port' => 587, 'encryption' => 'tls', 'username' => '', 'password' => ''];
    return $mail;
}

/**
 * Send one email. $message = ['subject' => ..., 'html' => ..., 'text' => ...] (see includes/emails.php).
 * $replyTo: address that replies should go to (e.g. the visitor, for staff notifications).
 */
function send_mail(string $to, array $message, ?string $replyTo = null): bool
{
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        error_log('[GO SRILANKA mail] Not sent, invalid address: ' . $to);
        return false;
    }

    $config = mail_config();
    if ($config['driver'] === 'off') {
        return true;
    }

    try {
        $mailer = phpmailer_available() ? build_phpmailer($config, $to, $message, $replyTo) : null;

        if ($config['driver'] === 'smtp') {
            if (!$mailer) {
                throw new RuntimeException('PHPMailer is missing. Run "composer install" in the project folder.');
            }
            $mailer->send();
            return true;
        }

        // 'log' driver: save the email instead of sending it.
        if (!is_dir(MAIL_LOG_DIR) && !mkdir(MAIL_LOG_DIR, 0775, true) && !is_dir(MAIL_LOG_DIR)) {
            throw new RuntimeException('Cannot create ' . MAIL_LOG_DIR);
        }
        if ($mailer) {
            $mailer->preSend();
            $raw = $mailer->getSentMIMEMessage();
        } else {
            $raw = simple_mime_message($config, $to, $message, $replyTo);
        }
        $file = MAIL_LOG_DIR . '/' . date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.eml';
        file_put_contents($file, $raw);
        return true;
    } catch (Throwable $e) {
        error_log('[GO SRILANKA mail] Not sent to ' . $to . ': ' . $e->getMessage());
        return false;
    }
}

function phpmailer_available(): bool
{
    static $available = null;
    if ($available === null) {
        $autoload = __DIR__ . '/../vendor/autoload.php';
        if (is_file($autoload)) {
            require_once $autoload;
        }
        $available = class_exists(\PHPMailer\PHPMailer\PHPMailer::class);
    }
    return $available;
}

function build_phpmailer(array $config, string $to, array $message, ?string $replyTo): \PHPMailer\PHPMailer\PHPMailer
{
    $mailer = new \PHPMailer\PHPMailer\PHPMailer(true);   // true = throw exceptions on errors
    $mailer->CharSet = \PHPMailer\PHPMailer\PHPMailer::CHARSET_UTF8;

    if ($config['driver'] === 'smtp') {
        $smtp = $config['smtp'];
        $mailer->isSMTP();
        $mailer->Host       = $smtp['host'];
        $mailer->Port       = (int) $smtp['port'];
        $mailer->SMTPSecure = $smtp['encryption'] === 'ssl'
            ? \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS
            : \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mailer->SMTPAuth   = $smtp['username'] !== '';
        $mailer->Username   = $smtp['username'];
        $mailer->Password   = $smtp['password'];
        $mailer->Timeout    = 15;
    }

    $mailer->setFrom($config['from_email'], $config['from_name']);
    $mailer->addAddress($to);
    if ($replyTo !== null && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
        $mailer->addReplyTo($replyTo);
    }
    $mailer->isHTML(true);
    $mailer->Subject = $message['subject'];
    $mailer->Body    = $message['html'];
    $mailer->AltBody = $message['text'];
    return $mailer;
}

/** A plain-text .eml for the 'log' driver when PHPMailer isn't installed. */
function simple_mime_message(array $config, string $to, array $message, ?string $replyTo): string
{
    $clean = fn (string $value): string => str_replace(["\r", "\n"], ' ', $value);   // no header injection
    $headers = [
        'Date: ' . date('r'),
        'From: ' . $clean($config['from_name']) . ' <' . $clean($config['from_email']) . '>',
        'To: ' . $clean($to),
        'Subject: =?UTF-8?B?' . base64_encode($clean($message['subject'])) . '?=',
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
    ];
    if ($replyTo !== null && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
        $headers[] = 'Reply-To: ' . $clean($replyTo);
    }
    return implode("\r\n", $headers) . "\r\n\r\n" . str_replace("\n", "\r\n", $message['text']);
}
