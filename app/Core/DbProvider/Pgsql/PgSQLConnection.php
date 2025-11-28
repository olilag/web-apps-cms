<?php

namespace App\Core\DbProvider\Pgsql;

use PgSql\Connection;

use App\Core\DbProvider\DbConnection;
use App\Core\DbProvider\PreparedStatement;

class PgSQLConnection implements DbConnection
{
    private ?Connection $conn = null;
    private int|string|null $last_id = null;

    public function connect(
        ?string $hostname = null,
        ?string $username = null,
        ?string $password = null,
        ?string $database = null,
        ?int $port = null,
        ?string $socket = null
    ) {
        if ($this->conn !== null) {
            pg_close($this->conn);
        }
        $conn_str = $this->construct_connection_string($hostname, $username, $password, $database, $port, $socket);
        $this->conn = pg_connect($conn_str);
    }

    private function construct_connection_string(
        ?string $hostname = null,
        ?string $username = null,
        ?string $password = null,
        ?string $database = null,
        ?int $port = null,
        ?string $socket = null
    ): string {
        $conn_str = "";
        if ($socket !== null) {
            $hostname = $socket;
        }
        if ($hostname !== null) {
            $conn_str .= "host=$hostname ";
        }
        if ($username !== null) {
            $conn_str .= "user=$username ";
        }
        if ($password !== null) {
            $conn_str .= "password=$password ";
        }
        if ($database !== null) {
            $conn_str .= "dbname=$database ";
        }
        if ($port !== null) {
            $conn_str .= "port=$port ";
        }
        $conn_str .= "connect_timeout=5";
        return $conn_str;
    }

    public function close()
    {
        if ($this->conn !== null) {
            pg_close($this->conn);
        }
    }

    public function prepare(string $query): PreparedStatement
    {
        return new PgSQLPreparedStatement($this->conn, $this->last_id, $query);
    }

    public int|string $insert_id {
        get {
            return $this->last_id;
        }
    }
}
