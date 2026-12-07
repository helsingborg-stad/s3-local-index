<?php

namespace S3_Local_Index\Config;

use PHPUnit\Framework\TestCase;
use WpService\Contracts\AddFilter;

class ApplyCustomCacheDirectoryToConfigTest extends TestCase
{
    public function testCustomCacheDirectoryFromConst()
    {
        $customCacheDirectory = '/path/to/custom/cache';
        $default = '/path/to/default/directory';
        $decorator = new ApplyCustomCacheDirectoryToConfig($customCacheDirectory, static::getWpService());

        $this->assertSame($customCacheDirectory, $decorator->applyCustomCacheDirectory($default));
    }

    public function testCustomCacheDirectoryFromNull()
    {
        $default = '/path/to/default/directory';
        $decorator = new ApplyCustomCacheDirectoryToConfig(null, static::getWpService());

        $this->assertSame($default, $decorator->applyCustomCacheDirectory($default));
    }

    public static function getWpService(): AddFilter
    {
        return new class implements AddFilter {
            public function addFilter(string $hookName, callable $callback, int $priority = 10, int $acceptedArgs = 1): true
            {
                return true;
            }
        };
    }
}
