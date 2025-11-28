<?php

namespace App\Core\DbProvider;

interface PreparedStatement
{
    public function bind_param(string $types, ...$values);
    public function execute();
    public function get_result(): QueryResult;
}
