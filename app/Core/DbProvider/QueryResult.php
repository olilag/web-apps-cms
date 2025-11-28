<?php

namespace App\Core\DbProvider;

interface QueryResult
{
    public function fetch_assoc();
}
