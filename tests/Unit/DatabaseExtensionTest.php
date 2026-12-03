<?php

declare(strict_types=1);

namespace SiloKit\Database\Tests\Unit;

use PHPUnit\Framework\TestCase;
use SiloKit\Database\DatabaseExtension;

final class DatabaseExtensionTest extends TestCase
{
    public function testRegistryNameMatchesTheManifest(): void
    {
        $manifest = json_decode((string) file_get_contents(\dirname(__DIR__, 2) . '/silokit-module.json'), true, flags: JSON_THROW_ON_ERROR);
        self::assertSame($manifest['name'], DatabaseExtension::name(), 'Core refuses an extension whose name differs from its manifest');
    }
}
