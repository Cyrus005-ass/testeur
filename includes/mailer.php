<?php

declare(strict_types=1);

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

function send_feedback_notification(array $owner, array $campaign, array $feedback): bool
{
    if (!class_exists(PHPMailer::class)) {
        return false;
    }

    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = MAIL_HOST;
        $mail->Port = MAIL_PORT;
        $mail->SMTPAuth = true;
        $mail->Username = MAIL_USERNAME;
        $mail->Password = MAIL_PASSWORD;
        $mail->SMTPSecure = MAIL_ENCRYPTION;
        $mail->CharSet = 'UTF-8';
        $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
        $mail->addAddress($owner['email'], trim(($owner['firstname'] ?? '') . ' ' . ($owner['lastname'] ?? '')));
        $mail->isHTML(true);
        $mail->Subject = tr('Forge - New feedback for ', 'Forge - Nouveau retour pour ') . ($campaign['name'] ?? tr('your campaign', 'votre campagne'));
        $mail->Body = '<div style="font-family:Arial,sans-serif;color:#111827;line-height:1.6">'
            . '<h2 style="margin:0 0 16px">New feedback received</h2>'
            . '<p><strong>Project:</strong> ' . e($campaign['name'] ?? '') . '</p>'
            . '<p><strong>Tester:</strong> ' . e(($feedback['firstname'] ?? '') . ' ' . ($feedback['lastname'] ?? '')) . '</p>'
            . '<p><strong>Rating:</strong> ' . e((string) ($feedback['rating'] ?? '-')) . '/5</p>'
            . '<p><strong>Overall feedback</strong><br>' . nl2br(e($feedback['overall_feedback'] ?? '')) . '</p>'
            . '</div>';
        $mail->AltBody = 'New feedback received for ' . ($campaign['name'] ?? '') . PHP_EOL . ($feedback['overall_feedback'] ?? '');
        $mail->send();

        return true;
    } catch (Exception $exception) {
        error_log('Forge mail error: ' . $exception->getMessage());
        return false;
    }
}
