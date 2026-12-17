<?php

namespace App\Mail;

use PHPMailer\PHPMailer\Exception as PhpMailerException;
use PHPMailer\PHPMailer\PHPMailer;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;

final class PhpMailerTransport extends AbstractTransport
{
    public function __construct(private readonly PHPMailer $client, array $config)
    {
        parent::__construct();

        $client->isSMTP();
        $client->Host = (string) $config['host'];
        $client->Port = (int) $config['port'];
        $client->Timeout = 15;
        $client->Username = (string) $config['username'];
        $client->Password = (string) $config['password'];
        $client->SMTPAuth = $client->Username !== '';
        $client->SMTPSecure = match ($config['scheme'] ?? null) {
            'smtp' => PHPMailer::ENCRYPTION_STARTTLS,
            'smtps' => PHPMailer::ENCRYPTION_SMTPS,
            null => $client->Port === 465 ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS,
            default => throw new TransportException('Use smtp or smtps for MAIL_SCHEME.'),
        };
    }

    protected function doSend(SentMessage $message): void
    {
        // Keep Laravel's original MIME body, attachments and envelope recipients.
        $envelope = $message->getEnvelope();

        try {
            if (! $this->client->smtpConnect()) {
                throw new TransportException('PHPMailer could not connect to the SMTP server.');
            }

            $smtp = $this->client->getSMTPInstance();
            if (! $smtp->mail($envelope->getSender()->getEncodedAddress())) {
                throw new TransportException('SMTP rejected the sender. Check MAIL_FROM_ADDRESS.');
            }

            foreach ($envelope->getRecipients() as $recipient) {
                if (! $smtp->recipient($recipient->getEncodedAddress())) {
                    throw new TransportException('SMTP rejected a recipient.');
                }
            }

            if (! $smtp->data($message->toString())) {
                throw new TransportException('SMTP did not accept the email.');
            }
        } catch (PhpMailerException $error) {
            throw new TransportException($error->getMessage(), 0, $error);
        } finally {
            $this->client->smtpClose();
        }
    }

    public function __toString(): string
    {
        return 'phpmailer';
    }
}
