<?php

declare(strict_types=1);

namespace BlackCat\Sre;

/**
 * Auto-generated descriptor stub to anchor blackcat-sre source tree.
 * Populate orchestrators/services per docs/ROADMAP.md.
 */
final class Manifest
{
    public const REPOSITORY = 'blackcat-sre';

    public static function describe(): array
    {
        return [
            'repository' => self::REPOSITORY,
            'role' => 'Site Reliability tooling.',
            'integrations' => 'SLO configs, incident runbooks, automation integrated with observability.',
            'status' => 'bootstrap',
        ];
    }
}
