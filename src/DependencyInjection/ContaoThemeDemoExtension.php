<?php

declare(strict_types=1);

namespace NutshellFramework\ContaoThemeDemoBundle\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Loader\YamlFileLoader;

class ContaoThemeDemoExtension extends Extension
{
    public function load(array $configs, ContainerBuilder $container): void
    {
        $config = $this->processConfiguration(new Configuration(), $configs);

        $loader = new YamlFileLoader($container, new FileLocator(__DIR__.'/../../config'));
        $loader->load('services.yaml');

        $container->setParameter('contao_theme_demo.enabled', $config['enabled']);
        $container->setParameter('contao_theme_demo.stylesheet', $config['stylesheet']);
        $container->setParameter('contao_theme_demo.script', $config['script']);
        $container->setParameter('contao_theme_demo.storage_key', $config['storage_key']);
        $container->setParameter('contao_theme_demo.themes', $config['themes']);
    }

    public function getAlias(): string
    {
        return 'contao_theme_demo';
    }
}
