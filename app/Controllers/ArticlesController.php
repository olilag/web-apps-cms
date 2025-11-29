<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Route;
use App\Models\ArticleModel;
use App\Views\ArticlesView;

use function strlen;

class ArticlesController extends Controller
{
    private ArticleModel $model;
    private ArticlesView $view;

    public function __construct()
    {
        $this->model = new ArticleModel();
        $this->view = new ArticlesView();
    }

    #[Route("GET", "/")]
    #[Route("GET", "/articles")]
    public function listArticles()
    {
        $this->model->dbConnect();
        $articles = $this->model->getArticles();
        $this->model->dbClose();

        $this->view->render($articles);
    }

    #[Route("POST", "/")]
    #[Route("POST", "/articles")]
    public function newArticle()
    {
        $name = filter_input(INPUT_POST, 'name');
        if ($name === null || !$name || strlen($name) > 32) {
            $this->fail(400, 'Invalid article name');
        }

        $this->model->dbConnect();
        $id = $this->model->newArticle($name);
        $this->model->dbClose();

        $this->redirect("article-edit/$id");
    }
}