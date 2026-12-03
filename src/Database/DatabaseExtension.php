<?php

declare(strict_types=1);

namespace SiloKit\Database;

use SiloKit\Contracts\Module\Extension;

/**
 * Registry entry for the database module: `$kit->extension('database')`.
 * Skeleton only. Its capabilities come after its contracts are drafted in Silokit/contracts.
 */
final class DatabaseExtension implements Extension
{
    public static function name(): string
    {
        return 'database';
    }
}
