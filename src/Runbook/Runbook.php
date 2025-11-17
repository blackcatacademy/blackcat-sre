<?php

declare(strict_types=1);

namespace BlackCat\SRE\Runbook;

use InvalidArgumentException;

final class Runbook
{
    private function __construct(
        private readonly string $id,
        private readonly string $title,
        private readonly array $steps
    ) {
    }

    /**
     * @param array<string,mixed> $payload
     */
    public static function fromArray(array $payload): self
    {
        foreach (['id', 'title', 'steps'] as $field) {
            if (!isset($payload[$field])) {
                throw new InvalidArgumentException("Runbook missing {$field}");
            }
        }

        return new self(
            (string) $payload['id'],
            (string) $payload['title'],
            array_values($payload['steps'])
        );
    }

    public function id(): string
    {
        return $this->id;
    }

    public function title(): string
    {
        return $this->title;
    }

    /**
     * @return array<int,string>
     */
    public function steps(): array
    {
        return $this->steps;
    }
}
