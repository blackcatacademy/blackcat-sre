<?php

declare(strict_types=1);

namespace BlackCat\SRE\SLO;

use InvalidArgumentException;

final class SloDefinition
{
    private function __construct(
        private readonly string $service,
        private readonly float $target,
        private readonly string $window,
        private readonly array $alerts
    ) {
    }

    /**
     * @param array<string,mixed> $payload
     */
    public static function fromArray(array $payload): self
    {
        foreach (['service', 'target', 'window'] as $field) {
            if (!isset($payload[$field])) {
                throw new InvalidArgumentException("SLO missing {$field}");
            }
        }

        return new self(
            (string) $payload['service'],
            (float) $payload['target'],
            (string) $payload['window'],
            $payload['alerts'] ?? []
        );
    }

    public function service(): string
    {
        return $this->service;
    }

    public function target(): float
    {
        return $this->target;
    }

    public function window(): string
    {
        return $this->window;
    }

    /**
     * @return array<string,mixed>
     */
    public function alerts(): array
    {
        return $this->alerts;
    }
}
