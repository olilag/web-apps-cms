<?php

namespace App\Core\DbProvider\Mysqli;

use App\Core\DbProvider\DbProvider;
use App\Core\DbProvider\DbConnection;


class MySQLiProvider implements DbProvider
{
    public function create_connection(): DbConnection
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        return new MySQLiConnection();
    }
}
