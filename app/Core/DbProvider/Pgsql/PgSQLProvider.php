<?php

namespace App\Core\DbProvider\Pgsql;

use App\Core\DbProvider\DbProvider;
use App\Core\DbProvider\DbConnection;

class PgSQLProvider implements DbProvider
{
    public function create_connection(): DbConnection
    {
        return new PgSQLConnection();
    }
}
