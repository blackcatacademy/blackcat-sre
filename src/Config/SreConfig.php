<?php

declare(strict_types=1);

namespace BlackCat\SRE\Config;

use BlackCat\SRE\Runbook\Runbook;
use BlackCat\SRE\SLO\SloDefinition;
use InvalidArgumentException;

final class SreConfig
{
    /**
     * @param Runbook[] $runbooks
     * @param SloDefinition[] $slos
     */
    public function __construct(
        private readonly array $runbooks,
        private readonly array $slos,
        private readonly string $storageDir
    ) {
    }

    public static function fromFile(string $path): self
    {
        if (!is_file($path)) {
            throw new InvalidArgumentException("SRE config not found: {$path}");
        }

        $payload = require $path;
        if (!is_array($payload)) {
            throw new InvalidArgumentException('SRE config must return array');
        }

        $runbooks = [];
        foreach ($payload['runbooks'] ?? [] as $runbook) {
            $runbooks[] = Runbook::fromArray($runbook);
        }

        $slos = [];
        foreach ($payload['slos'] ?? [] as $slo) {
            $slos[] = SloDefinition::fromArray($slo);
        }

        return new self(
            $runbooks,
            $slos,
            (string) ($payload['storage_dir'] ?? __DIR__ . '/../../var')
        );
    }

    /**
     * @return Runbook[]
     */
    public function runbooks(): array
    {
        return $this->runbooks;
    }

    /**
     * @return SloDefinition[]
     */
    public function slos(): array
    {
        return $this->slos;
    }

    public function storageDir(): string
    {
        return $this->storageDir;
    }
}
