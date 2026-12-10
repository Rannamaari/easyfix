<?php

namespace App\Mail;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\MessageConverter;

/**
 * Sends the site's emails (request confirmations, status updates, password resets, login codes)
 * through Brevo's web API, using the Brevo API key from .env.
 */
class BrevoApiTransport extends AbstractTransport
{
    public function __construct(
        private string $apiKey,
        private string $senderAddress,
        private string $senderName,
    ) {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        $email = MessageConverter::toEmail($message->getOriginalMessage());

        $people = fn (array $addresses) => array_map(
            fn (Address $address) => array_filter(['email' => $address->getAddress(), 'name' => $address->getName()]),
            $addresses
        );

        // Brevo only accepts senders verified in the account, so every email goes out from the verified EasyFix address.
        $payload = array_filter([
            'sender' => ['name' => $this->senderName, 'email' => $this->senderAddress],
            'to' => $people($email->getTo()),
            'cc' => $people($email->getCc()),
            'bcc' => $people($email->getBcc()),
            'replyTo' => $people($email->getReplyTo())[0] ?? null,
            'subject' => $email->getSubject(),
            'htmlContent' => $email->getHtmlBody(),
            'textContent' => $email->getTextBody(),
        ]);

        $response = Http::timeout(15)
            ->withHeaders(['api-key' => $this->apiKey])
            ->acceptJson()
            ->asJson()
            ->post('https://api.brevo.com/v3/smtp/email', $payload);

        if (! $response->successful()) {
            throw new TransportException(sprintf(
                'Brevo refused the email (%d): %s',
                $response->status(),
                (string) ($response->json('message') ?? $response->json('code') ?? 'no reason given')
            ));
        }
    }

    public function __toString(): string
    {
        return 'brevo-api';
    }
}
