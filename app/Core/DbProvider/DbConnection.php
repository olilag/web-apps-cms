<?php

namespace App\Core\DbProvider;

interface DbConnection
{
    public function connect(
        ?string $hostname = null,
        ?string $username = null,
        ?string $password = null,
        ?string $database = null,
        ?int $port = null,
        ?string $socket = null
    );
    public function close();
    public function prepare(string $query): PreparedStatement;
    public int|string $insert_id { get; }
}
