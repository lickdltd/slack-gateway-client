<?php

declare(strict_types=1);

namespace Lickd\SlackGatewayClient\Contracts;

use Lickd\SlackGatewayClient\DataTransferObjects\SlackReactionDto;
use Lickd\SlackGatewayClient\Enums\SlackQueue;

/**
 * Separate from SlackGatewayPublisherInterface so existing implementations
 * of that interface keep working.
 */
interface SlackGatewayReactionPublisherInterface
{
    public function publishReaction(SlackReactionDto $reaction, SlackQueue $queue): void;
}
