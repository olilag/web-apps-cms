<?php

namespace App\Core\DbProvider\Mysqli;

use mysqli;
use mysqli_stmt;

use App\Core\DbProvider\PreparedStatement;
use App\Core\DbProvider\QueryResult;

class MySQLiPreparedStatement implements PreparedStatement
{
    private mysqli_stmt $stmt;

    public function __construct(mysqli $conn, string $query)
    {
        $this->stmt = $conn->prepare($query);
    }

    public function bind_param(string $types, ...$values)
    {
        $this->stmt->bind_param($types, ...$values);
    }

    public function execute()
    {
        $this->stmt->execute();
    }

    public function get_result(): QueryResult
    {
        $res = $this->stmt->get_result();
        return new MySQLiQueryResult($res);
    }
}
