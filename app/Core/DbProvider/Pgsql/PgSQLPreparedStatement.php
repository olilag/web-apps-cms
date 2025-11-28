<?php

namespace App\Core\DbProvider\Pgsql;

use PgSql\Connection;
use PgSql\Result;

use App\Core\DbProvider\PreparedStatement;
use App\Core\DbProvider\QueryResult;

class PgSQLPreparedStatement implements PreparedStatement
{
    private Connection $conn;
    private array $params = [];
    private ?Result $result = null;
    private int|string|null $last_id;
    private bool $returning = false;

    public function __construct(Connection $conn, int|string|null &$last_id, string $query)
    {
        $this->conn = $conn;
        $this->last_id = &$last_id;
        $query = $this->replace_query($query);
        pg_prepare($this->conn, "", $query);
    }

    private function replace_query(string $query): string
    {
        $count = substr_count($query, '?');
        for ($i = 1; $i <= $count; $i++) {
            $pos = strpos($query, '?');
            if ($pos !== false) {
                $query = substr_replace($query, "\$$i", $pos, strlen('?'));
            }
        }
        if (str_contains($query, "INSERT")) {
            $query .= "RETURNING id";
            $this->returning = true;
        }
        return $query;
    }

    public function bind_param(string $types, ...$values)
    {
        $this->params = [...$values];
    }

    public function execute()
    {
        $this->result = pg_execute($this->conn, "", $this->params);
        if ($this->returning) {
            $insert_row = pg_fetch_row($this->result);
            $this->last_id = $insert_row[0];
        }
    }

    public function get_result(): QueryResult
    {
        return new PgSQLQueryResult($this->result);
    }
}
