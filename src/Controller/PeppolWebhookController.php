<?php

namespace Wexample\SymfonyRemotePeppol\Controller;

use Psr\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Wexample\SymfonyRemotePeppol\Class\PeppolTransmission;
use Wexample\SymfonyRemotePeppol\Event\DocumentReceivedEvent;
use Wexample\SymfonyRemotePeppol\Event\TransmissionUpdatedEvent;
use Wexample\SymfonyRemotePeppol\Service\AccessPointRegistry;
use Wexample\SymfonyRemoteWebhook\Helper\WebhookHelper;

/**
 * Where access points post their news; each item becomes an event.
 */
#[Route(path: '/_peppol', name: 'peppol_')]
class PeppolWebhookController
{
    public function __construct(
        private readonly AccessPointRegistry $registry,
        private readonly EventDispatcherInterface $eventDispatcher,
    ) {
    }

    #[Route(path: '/webhook/{provider}', name: 'webhook', methods: ['POST'])]
    public function webhook(
        string $provider,
        Request $request
    ): Response {
        // A listener that throws answers 500: the access point posts again later.
        return WebhookHelper::receive($this->registry->findWebhookParser($provider), $request, function (array $items): void {
            foreach ($items as $item) {
                $this->eventDispatcher->dispatch($item instanceof PeppolTransmission
                    ? new TransmissionUpdatedEvent($item)
                    : new DocumentReceivedEvent($item));
            }
        });
    }
}
