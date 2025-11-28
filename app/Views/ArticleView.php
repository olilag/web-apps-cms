<?php

namespace App\Views;

class ArticleView
{
    public function render($result, $liked, $disliked)
    {
        include __DIR__ . '/../../templates/~header.php';
        include __DIR__ . '/../../templates/article/index.php';
        include __DIR__ . '/../../templates/~footer.php';
    }
}