<?php

namespace App\Core\DbProvider;

interface DbProvider
{
    public function create_connection(): DbConnection;
}
