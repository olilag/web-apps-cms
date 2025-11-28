<?php

namespace App\Views;

class ArticlesView
{
    public function render($result)
    {
        include __DIR__ . '/../../templates/~header.php';
        include __DIR__ . '/../../templates/articles/index.php';
        include __DIR__ . '/../../templates/~footer.php';
    }
}