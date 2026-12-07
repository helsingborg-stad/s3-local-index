<?php

declare(strict_types=1);

namespace S3_Local_Index\Config;

use S3_Local_Index\HookableInterface;
use WpService\Contracts\AddFilter;

/**
 * Configuration provider for S3 Local Index plugin with custom cache directory support.
 *
 * Applies the custom cache directory if provided, otherwise falls back to the default.
 */
class ApplyCustomCacheDirectoryToConfig implements HookableInterface
{
    public function __construct(
        private ?string $customCacheDirectory,
        private AddFilter $wpService,
    ) {}

    public function addHooks(): void
    {
        $this->wpService->addFilter('S3_Local_Index/Config/GetCacheDirectory', [$this, 'applyCustomCacheDirectory']);
    }

    public function applyCustomCacheDirectory(string $defaultCacheDirectory): string
    {
        if (is_string($this->customCacheDirectory)) {
            return $this->customCacheDirectory;
        }

        return $defaultCacheDirectory;
    }
}
