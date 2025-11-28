<?php

namespace App\Views;

class ArticleEditView
{
    public function render($result)
    {
        include __DIR__ . '/../../templates/~header.php';
        include __DIR__ . '/../../templates/article-edit/index.php';
        include __DIR__ . '/../../templates/~footer.php';
    }
}