<?php

namespace App\Core\DbProvider\Mysqli;

use mysqli;

use App\Core\DbProvider\DbConnection;
use App\Core\DbProvider\PreparedStatement;


class MySQLiConnection implements DbConnection
{
    private ?mysqli $conn = null;

    public function connect(
        ?string $hostname = null,
        ?string $username = null,
        ?string $password = null,
        ?string $database = null,
        ?int $port = null,
        ?string $socket = null
    ) {
        $this->conn?->close();
        $this->conn = new mysqli($hostname, $username, $password, $database, $port, $socket);
    }

    public function close()
    {
        $this->conn?->close();
    }

    public function prepare(string $query): PreparedStatement
    {
        return new MySQLiPreparedStatement($this->conn, $query);
    }

    public int|string $insert_id { get => $this->conn?->insert_id; }
}
