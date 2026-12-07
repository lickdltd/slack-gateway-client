# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.2.0] - 2026-12-07

### Added
- `SlackReactionDto` and `SlackGatewayPublisher::publishReaction()` — add an emoji reaction to a message, or remove one. Published to the High, Normal or Low queue with `"type": "reaction"`. Needs a slack-gateway version that understands reactions, and the gateway's bot needs the `reactions:write` scope.
- `SlackGatewayReactionPublisherInterface`, aliased to the publisher in the Laravel service provider and the Symfony bundle. It is a separate interface so existing implementations of `SlackGatewayPublisherInterface` are unaffected.

## [2.1.0] - 2026-06-24

### Added
- Optional `queue_suffix` support in `SlackGatewayPublisher` — when set, appended after the queue type to form the full queue name (e.g. prefix `lickd-slack`, type `high`, suffix `test` → `lickd-slack-high-test`). Allows producers to target environment-specific queues without changing the queue prefix convention.
- `queue_suffix` config key in the Laravel service provider (`services.slack_gateway.queue_suffix`, read from `SLACK_GATEWAY_QUEUE_SUFFIX`) and Symfony bundle configuration.

## [2.0.0] - 2026-06-03

### Added
- `taskToken` field on `SlackMessageDto` (WEB-10965)
- `SlackFileMessageDto` DTO for file upload messages (WEB-10967)
- `FileUpload` queue support for routing file upload messages (WEB-10967)

## [1.0.0] - 2026-05-24

### Added
- `SlackGatewayPublisher` — publishes messages to a Slack gateway via AWS SQS
- `SlackGatewayPublisherInterface` — interface for type-hinting and mocking in consuming apps
- `SlackMessageDto` — readonly DTO carrying channel, text, blocks, attachments, thread timestamp, idempotency key, and source
- `SlackQueue` enum — `High`, `Normal`, and `Low` priority cases; queue names derived as `{prefix}-high`, `{prefix}-normal`, `{prefix}-low`
- Laravel service provider with auto-discovery support
- Symfony bundle with `SlackGatewayClientExtension` and `Configuration`
- PHPUnit test suite covering publisher behaviour and Symfony DI wiring
- GitHub Actions CI across PHP 8.2, 8.3, and 8.4
