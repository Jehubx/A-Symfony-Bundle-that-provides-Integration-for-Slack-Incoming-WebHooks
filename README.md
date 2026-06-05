# IXludaSlackBundle

[![CI](https://github.com/ixluda-tech/slack-bundle/actions/workflows/ci.yml/badge.svg)](https://github.com/ixluda-tech/slack-bundle/actions/workflows/ci.yml)
[![Latest Stable Version](https://poser.pugx.org/ixluda-tech/slack-bundle/v/stable)](https://packagist.org/packages/ixluda-tech/slack-bundle)
[![License](https://poser.pugx.org/ixluda-tech/slack-bundle/license)](https://packagist.org/packages/ixluda-tech/slack-bundle)

A Symfony bundle that provides seamless integration for Slack Incoming WebHooks, built on top of the [nexylan/slack](https://github.com/nexylan/slack) library.

## Features

- **Easy Integration:** Send Slack messages from your Symfony application with minimal configuration.
- **Modern Symfony Support:** Fully compatible with Symfony 6.4 and 7.0.
- **Autowiring Ready:** Inject the Slack client directly into your services and controllers.
- **Decoupled HTTP:** Uses [HTTPlug](http://httplug.io/) for flexible HTTP client choices.

## Prerequisites

- PHP 8.1 or higher
- Symfony 6.4 or 7.0

## Installation

Install the bundle using Composer:

```bash
composer require ixluda-tech/slack-bundle php-http/guzzle7-adapter
```

*Note: You can use any HTTPlug-compatible adapter. Guzzle 7 is recommended.*

If you are not using Symfony Flex, enable the bundle manually:

```php
// config/bundles.php

return [
    // ...
    Http\HttplugBundle\HttplugBundle::class => ['all' => true],
    IXluda\SlackBundle\IXludaSlackBundle::class => ['all' => true],
];
```

## Configuration

Configure the bundle in your `config/packages/ixluda_slack.yaml` file:

```yaml
ixluda_slack:
    # Required: Your Slack Incoming WebHook URL
    endpoint: '%env(SLACK_WEBHOOK_URL)%'

    # Optional defaults
    channel: '#general'
    username: 'Symfony Bot'
    icon: ':ghost:'
    link_names: false
    unfurl_links: false
    unfurl_media: true
    allow_markdown: true
```

## Usage

### Autowiring

You can inject `Nexy\Slack\Client` directly into your services:

```php
use Nexy\Slack\Client as SlackClient;

class NotificationService
{
    public function __construct(
        private SlackClient $slack
    ) {}

    public function sendNotification(string $text): void
    {
        $message = $this->slack->createMessage();
        $message->setText($text);

        $this->slack->sendMessage($message);
    }
}
```

### Advanced Messages

```php
use Nexy\Slack\Attachment;

$message = $slack->createMessage();
$message
    ->to('#alerts')
    ->from('Security Bot')
    ->withIcon(':lock:')
    ->setText('Suspicious activity detected!')
;

$attachment = new Attachment();
$attachment
    ->setFallback('Activity details')
    ->setText('User: admin')
    ->setColor('danger')
;

$message->attach($attachment);

$slack->sendMessage($message);
```

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## License

This bundle is under the MIT license. See the [LICENSE](LICENSE) file for details.
