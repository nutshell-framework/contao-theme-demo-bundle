<?php

declare(strict_types=1);

namespace NutshellFramework\ContaoThemeDemoBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder('contao_theme_demo');

        $treeBuilder->getRootNode()
            ->children()
                // Master-Schalter. Pro Installation via .env, z. B. enabled: '%env(bool:THEME_DEMO)%'
                ->booleanNode('enabled')
                    ->defaultFalse()
                ->end()
                // Pro-Theme-Stylesheet (UI + [data-theme]-Paletten), absoluter Pfad ab Webroot.
                ->scalarNode('stylesheet')
                    ->defaultNull()
                ->end()
                // Optionaler Override für die Switcher-JS. Default: mitgelieferte Bundle-JS.
                ->scalarNode('script')
                    ->defaultValue('/bundles/contaothemedemo/theme-switcher.js')
                ->end()
                // localStorage-Schlüssel, muss zur JS passen.
                ->scalarNode('storage_key')
                    ->defaultValue('theme')
                ->end()
                // Pro-Theme-Liste der wählbaren Varianten.
                ->arrayNode('themes')
                    ->arrayPrototype()
                        ->children()
                            // leerer Key = „Original" (entfernt data-theme, :root greift)
                            ->scalarNode('key')->defaultValue('')->end()
                            ->scalarNode('label')->isRequired()->cannotBeEmpty()->end()
                        ->end()
                    ->end()
                ->end()
            ->end()
        ;

        return $treeBuilder;
    }
}
