<?php

declare(strict_types=1);

namespace Lickd\SlackGatewayClient;

use Aws\Sqs\SqsClient;
use Lickd\SlackGatewayClient\Contracts\SlackGatewayPublisherInterface;
use Lickd\SlackGatewayClient\Contracts\SlackGatewayReactionPublisherInterface;
use Lickd\SlackGatewayClient\DataTransferObjects\SlackMessageDto;
use Lickd\SlackGatewayClient\DataTransferObjects\SlackReactionDto;
use Lickd\SlackGatewayClient\Enums\SlackQueue;
use Psr\Log\LoggerInterface;

final class SlackGatewayPublisher implements SlackGatewayPublisherInterface, SlackGatewayReactionPublisherInterface
{
    public function __construct(
        private readonly SqsClient $sqsClient,
        private readonly LoggerInterface $logger,
        private readonly string $queueBaseUrl,
        private readonly string $queuePrefix,
        private readonly string $queueSuffix = '',
    ) {
        if (!preg_match('/^[a-zA-Z0-9\-_]+$/', $queuePrefix)) {
            throw new \InvalidArgumentException(
                'Queue prefix must be non-empty and contain only alphanumeric characters, hyphens, and underscores.'
            );
        }

        if ($queueSuffix !== '' && !preg_match('/^[a-zA-Z0-9\-_]+$/', $queueSuffix)) {
            throw new \InvalidArgumentException(
                'Queue suffix must contain only alphanumeric characters, hyphens, and underscores.'
            );
        }
    }

    public function publish(SlackMessageDto $message, SlackQueue $queue): void
    {
        $this->sqsClient->sendMessage([
            'QueueUrl'    => $this->queueUrl($queue),
            'MessageBody' => json_encode([
                'channel'        => $message->channel,
                'text'           => $message->text,
                'blocks'         => $message->blocks,
                'attachments'    => $message->attachments,
                'threadTs'       => $message->threadTs,
                'idempotencyKey' => $message->idempotencyKey,
                'taskToken'      => $message->taskToken,
                'source'         => $message->source,
            ], JSON_THROW_ON_ERROR),
        ]);

        $this->logger->info('Slack message published to SQS', [
            'class'           => self::class,
            'function'        => __FUNCTION__,
            'channel'         => $message->channel,
            'queue'           => $queue->name,
            'source'          => $message->source,
            'idempotency_key' => $message->idempotencyKey,
        ]);
    }

    /**
     * Messages with no `type` are posts, so a gateway that predates
     * reactions fails this message instead of posting it.
     */
    public function publishReaction(SlackReactionDto $reaction, SlackQueue $queue): void
    {
        if ($queue === SlackQueue::FileUpload) {
            throw new \InvalidArgumentException('Reactions cannot be published to the file upload queue.');
        }

        $this->sqsClient->sendMessage([
            'QueueUrl'    => $this->queueUrl($queue),
            'MessageBody' => json_encode([
                'type'           => 'reaction',
                'channel'        => $reaction->channel,
                'timestamp'      => $reaction->timestamp,
                'name'           => $reaction->name,
                'remove'         => $reaction->remove,
                'idempotencyKey' => $reaction->idempotencyKey,
                'source'         => $reaction->source,
            ], JSON_THROW_ON_ERROR),
        ]);

        $this->logger->info('Slack reaction published to SQS', [
            'class'           => self::class,
            'function'        => __FUNCTION__,
            'channel'         => $reaction->channel,
            'reaction'        => $reaction->name,
            'remove'          => $reaction->remove,
            'queue'           => $queue->name,
            'source'          => $reaction->source,
            'idempotency_key' => $reaction->idempotencyKey,
        ]);
    }

    private function queueUrl(SlackQueue $queue): string
    {
        $suffix = $this->queueSuffix !== '' ? '-' . $this->queueSuffix : '';

        return rtrim($this->queueBaseUrl, '/') . '/' . $this->queuePrefix . '-' . $queue->suffix() . $suffix;
    }
}
