<?php

namespace App\Core;

abstract class Controller
{
    # FIXME: do better
    private string $root;

    final public function redirect(string $new_url): never
    {
        if (!isset($this->root)) {
            $this->root = getenv("APP_ROOT");
        }
        header("Location: {$this->root}{$new_url}", true, 303);
        exit();
    }

    final public function fail(int $response_code, string $msg = ""): never
    {
        http_response_code($response_code);
        exit($msg);
    }
}