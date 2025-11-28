<?php

namespace App\Core\DbProvider;

use Exception;

class DbProviders
{
    public static function get_provider(string $provider): DbProvider
    {
        switch ($provider) {
            case "mysqli":
                return new Mysqli\MySQLiProvider();
            case "pgsql":
                return new Pgsql\PgSQLProvider();
            default:
                throw new Exception("Unsupported DB provider");
        }
    }
}
