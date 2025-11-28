<?php

namespace App\Core\DbProvider\Mysqli;

use mysqli_result;

use App\Core\DbProvider\QueryResult;

class MySQLiQueryResult implements QueryResult
{
    private mysqli_result $res;

    public function __construct(mysqli_result $res)
    {
        $this->res = $res;
    }

    public function fetch_assoc()
    {
        return $this->res->fetch_assoc();
    }
}
