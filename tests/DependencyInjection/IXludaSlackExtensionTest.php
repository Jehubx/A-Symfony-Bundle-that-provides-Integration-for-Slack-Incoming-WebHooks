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

namespace IXluda\SlackBundle\Tests\DependencyInjection;

use IXluda\SlackBundle\DependencyInjection\IXludaSlackExtension;
use Matthias\SymfonyDependencyInjectionTest\PhpUnit\AbstractExtensionTestCase;
use Nexy\Slack\Client;

final class IXludaSlackExtensionTest extends AbstractExtensionTestCase
{
    protected function getContainerExtensions(): array
    {
        return [
            new IXludaSlackExtension(),
        ];
    }

    public function testLoadWithMinimalConfiguration(): void
    {
        $this->load([
            'endpoint' => 'https://hooks.slack.com/services/XXXXX/XXXXX/XXXXX',
        ]);

        $this->assertContainerBuilderHasParameter('ixluda_slack.endpoint', 'https://hooks.slack.com/services/XXXXX/XXXXX/XXXXX');
        $this->assertContainerBuilderHasAlias('ixluda_slack.http.client', 'httplug.client');

        $this->assertContainerBuilderHasService('ixluda_slack.client', Client::class);
        $this->assertContainerBuilderHasServiceAlias(Client::class, 'ixluda_slack.client');
    }

    public function testLoadWithFullConfiguration(): void
    {
        $this->load([
            'endpoint' => 'https://hooks.slack.com/services/XXXXX/XXXXX/XXXXX',
            'channel' => '#test',
            'username' => 'John Doe',
            'icon' => ':ghost:',
            'link_names' => true,
            'unfurl_links' => true,
            'unfurl_media' => false,
            'allow_markdown' => false,
            'markdown_in_attachments' => ['text', 'pretext'],
            'http' => [
                'client' => 'my_http_client',
            ],
        ]);

        $this->assertContainerBuilderHasParameter('ixluda_slack.endpoint', 'https://hooks.slack.com/services/XXXXX/XXXXX/XXXXX');
        $this->assertContainerBuilderHasAlias('ixluda_slack.http.client', 'my_http_client');

        $this->assertContainerBuilderHasParameter('ixluda_slack.config', [
            'channel' => '#test',
            'username' => 'John Doe',
            'icon' => ':ghost:',
            'link_names' => true,
            'unfurl_links' => true,
            'unfurl_media' => false,
            'allow_markdown' => false,
            'markdown_in_attachments' => ['text', 'pretext'],
        ]);
    }
}
