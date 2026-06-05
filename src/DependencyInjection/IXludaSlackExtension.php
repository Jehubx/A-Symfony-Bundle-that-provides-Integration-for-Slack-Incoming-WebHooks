<?php

declare(strict_types=1);

/*
 * This file is part of the iXluda-Tech packages.
 *
 * (c) iXluda-Tech <contact@ixluda.tech>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace IXluda\SlackBundle\DependencyInjection;

use Symfony\Component\Config\FileLocator;
use Symfony\Component\DependencyInjection\Alias;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\XmlFileLoader;
use Symfony\Component\HttpKernel\DependencyInjection\Extension;

final class IXludaSlackExtension extends Extension
{
    /**
     * {@inheritdoc}
     */
    public function load(array $configs, ContainerBuilder $container): void
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        $container->setParameter('ixluda_slack.endpoint', $config['endpoint']);
        $container->setAlias('ixluda_slack.http.client', new Alias($config['http']['client'], false));

        // Unset the not needed keys for the Slack config.
        unset($config['http'], $config['endpoint']);
        $container->setParameter('ixluda_slack.config', $config);

        $loader = new XmlFileLoader($container, new FileLocator(__DIR__.'/../Resources/config'));
        $loader->load('client.xml');
    }
}
