<?php

namespace Wexample\SymfonyRemotePeppol\Interface;

use Wexample\SymfonyRemotePeppol\Class\PeppolTransmission;
use Wexample\SymfonyRemotePeppol\Class\ReceivedDocument;
use Wexample\SymfonyRemotePeppol\Exception\InvalidWebhookException;
use Wexample\SymfonyRemoteWebhook\Interface\WebhookParserInterface as BaseWebhookParserInterface;

/**
 * An access point posting its news: a transmission that moved, a document received.
 *
 * @extends BaseWebhookParserInterface<list<PeppolTransmission|ReceivedDocument>>
 */
interface WebhookParserInterface extends AccessPointProviderInterface, BaseWebhookParserInterface
{
    /**
     * Verifies the signature and reduces the call to what it reports; empty for
     * events that concern neither.
     *
     * @param array<string, string> $headers Lower-cased header names.
     * @return list<PeppolTransmission|ReceivedDocument>
     *
     * @throws InvalidWebhookException When the signature does not verify.
     */
    public function parseWebhook(
        string $payload,
        array $headers
    ): array;
}
