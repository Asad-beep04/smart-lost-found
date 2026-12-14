<?php
// lib/mailer.php — match alert emails through PHPMailer (SMTP)

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailException;

require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';

function sendMail(string $to, string $toName, string $subject, string $html): bool
{
    global $config;
    $smtp = $config['smtp'];
    if (empty($smtp['enabled'])) {
        error_log("Email not sent (SMTP is off in config.php): $subject -> $to");
        return false;
    }

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = $smtp['host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $smtp['user'];
        $mail->Password   = $smtp['pass'];
        $mail->SMTPSecure = (int) $smtp['port'] === 465 ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = (int) $smtp['port'];
        $mail->Timeout    = 10;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom($smtp['from'], $smtp['from_name']);
        $mail->addAddress($to, $toName);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $html;
        $mail->AltBody = strip_tags(str_replace('<br>', "\n", $html));
        return $mail->send();
    } catch (MailException $e) {
        error_log('Mail error: ' . $mail->ErrorInfo);   // the report is still saved
        return false;
    }
}

// Tell BOTH people that their reports may belong together
function sendMatchEmail(PDO $pdo, int $newId, array $match): void
{
    global $config;
    $new  = q($pdo, "SELECT i.id, i.title, i.type, u.name, u.email
                     FROM items i JOIN users u ON u.id = i.user_id WHERE i.id = ?", [$newId])->fetch();
    $base = rtrim($config['app_url'], '/');
    $e    = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');

    // 1) the person who reported earlier
    $link = $base . '/item.php?id=' . (int) $new['id'];
    sendMail($match['owner_email'], $match['owner_name'],
        'Possible match for "' . $match['title'] . '"',
        'Hi ' . $e($match['owner_name']) . ',<br><br>'
        . 'A new <b>' . $e($new['type']) . '</b> report may match your item <b>' . $e($match['title']) . '</b>.<br>'
        . 'Open it here: <a href="' . $e($link) . '">' . $e($link) . '</a><br><br>Smart Lost &amp; Found');

    // 2) the person who just reported
    $link = $base . '/item.php?id=' . (int) $match['id'];
    sendMail($new['email'], $new['name'],
        'Possible match for "' . $new['title'] . '"',
        'Hi ' . $e($new['name']) . ',<br><br>'
        . 'Your report <b>' . $e($new['title']) . '</b> may match an existing <b>' . $e($match['type']) . '</b> report.<br>'
        . 'Open it here: <a href="' . $e($link) . '">' . $e($link) . '</a><br><br>Smart Lost &amp; Found');
}
