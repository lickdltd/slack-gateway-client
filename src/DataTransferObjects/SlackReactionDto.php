<?php

declare(strict_types=1);

namespace Lickd\SlackGatewayClient\DataTransferObjects;

/**
 * An emoji reaction to add to, or remove from, a message.
 *
 * `channel` must be a channel ID (C0123456789), not a #name: Slack's
 * reactions API does not accept names. `timestamp` is the message's ts.
 * `name` is the emoji name without colons, e.g. "eyes".
 */
final readonly class SlackReactionDto
{
    public function __construct(
        public string $channel,
        public string $timestamp,
        public string $name,
        public bool $remove = false,
        public ?string $idempotencyKey = null,
        public string $source = 'unknown',
    ) {}
}
