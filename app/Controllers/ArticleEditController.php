<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Route;
use App\Models\ArticleModel;
use App\Views\ArticleEditView;

class ArticleEditController extends Controller
{
    private ArticleModel $model;
    private ArticleEditView $view;

    public function __construct()
    {
        $this->model = new ArticleModel();
        $this->view = new ArticleEditView();
    }

    #[Route("GET", "/article-edit/{id}")]
    public function getArticle(string $id)
    {
        if (!is_numeric($id)) {
            $this->fail(400, "Invalid article id");
        }

        $this->model->dbConnect();
        $article = $this->model->getArticle($id);
        $this->model->dbClose();
        if ($article === null) {
            $this->fail(404, "");
        }

        $this->view->render($article);
    }
}
