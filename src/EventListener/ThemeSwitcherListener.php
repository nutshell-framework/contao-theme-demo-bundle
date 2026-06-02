<?php

declare(strict_types=1);

namespace NutshellFramework\ContaoThemeDemoBundle\EventListener;

use Contao\CoreBundle\Routing\ScopeMatcher;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Twig\Environment;

/**
 * Injiziert das Demo-Theme-Switcher-Overlay in jede HTML-Frontend-Response,
 * sofern aktiviert. Kommt ohne Datenbank-Records (Modul/Layout) aus, der
 * Schalter liegt allein in der Konfiguration bzw. .env der jeweiligen
 * Installation.
 */
class ThemeSwitcherListener
{
    /**
     * @param array<array{key: string, label: string}> $themes
     */
    public function __construct(
        private readonly bool $enabled,
        private readonly ?string $stylesheet,
        private readonly string $script,
        private readonly string $storageKey,
        private readonly array $themes,
        private readonly Environment $twig,
        private readonly ScopeMatcher $scopeMatcher,
    ) {
    }

    public function __invoke(ResponseEvent $event): void
    {
        if (!$this->enabled || !$event->isMainRequest() || [] === $this->themes) {
            return;
        }

        if (!$this->scopeMatcher->isFrontendMainRequest($event)) {
            return;
        }

        $response = $event->getResponse();

        $contentType = $response->headers->get('Content-Type', '');
        if ('' !== $contentType && !str_contains((string) $contentType, 'text/html')) {
            return;
        }

        $content = $response->getContent();
        if (false === $content || !str_contains($content, '</body>')) {
            return;
        }

        $head = $this->twig->render('@ContaoThemeDemo/head.html.twig', [
            'stylesheet' => $this->stylesheet,
            'storage_key' => $this->storageKey,
        ]);

        $body = $this->twig->render('@ContaoThemeDemo/switcher.html.twig', [
            'themes' => $this->themes,
            'script' => $this->script,
        ]);

        if (str_contains($content, '</head>')) {
            $content = str_replace('</head>', $head."</head>", $content);
        }

        $content = str_replace('</body>', $body."</body>", $content);

        $response->setContent($content);
    }
}
