<?php

declare(strict_types=1);

namespace NutshellFramework\ContaoThemeDemoBundle\ContaoManager;

use Contao\CoreBundle\ContaoCoreBundle;
use Contao\ManagerPlugin\Bundle\BundlePluginInterface;
use Contao\ManagerPlugin\Bundle\Config\BundleConfig;
use Contao\ManagerPlugin\Bundle\Parser\ParserInterface;
use NutshellFramework\ContaoThemeDemoBundle\ContaoThemeDemoBundle;

class Plugin implements BundlePluginInterface
{
    public function getBundles(ParserInterface $parser): array
    {
        return [
            BundleConfig::create(ContaoThemeDemoBundle::class)
                ->setLoadAfter([ContaoCoreBundle::class]),
        ];
    }
}
