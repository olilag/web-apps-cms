<?php

namespace App\Core\DbProvider\Pgsql;

use PgSql\Result;

use App\Core\DbProvider\QueryResult;

class PgSQLQueryResult implements QueryResult
{
    private Result $res;

    public function __construct(Result $res)
    {
        $this->res = $res;
    }

    public function fetch_assoc()
    {
        return pg_fetch_assoc($this->res);
    }
}
