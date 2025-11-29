<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Route;
use App\Models\ArticleModel;
use App\Views\ArticleView;

use function strlen;

class ArticleController extends Controller
{
    private ArticleModel $model;
    private ArticleView $view;

    public function __construct()
    {
        $this->model = new ArticleModel();
        $this->view = new ArticleView();
    }

    #[Route("GET", "/article/{id}")]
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
        if (!isset($_SESSION['liked'][$id])) {
            $_SESSION['liked'][$id] = false;
        }
        if (!isset($_SESSION['disliked'][$id])) {
            $_SESSION['disliked'][$id] = false;
        }

        $liked = $_SESSION['liked'][$id];
        $disliked = $_SESSION['disliked'][$id];

        $this->view->render($article, $liked, $disliked);
    }

    #[Route("POST", "/article/{id}")]
    public function updateArticle(string $id)
    {
        if (!is_numeric($id)) {
            $this->fail(400, "Invalid article id");
        }
        $name = filter_input(INPUT_POST, 'name');
        if ($name === null || !$name || strlen($name) > 32) {
            $this->fail(400, 'Invalid article name');
        }
        $content = filter_input(INPUT_POST, 'content');
        if ($content === null || $content === false || strlen($content) > 1024) {
            $this->fail(400, 'Invalid article content');
        }

        $this->model->dbConnect();
        $article = $this->model->getArticle($id);
        if ($article === null) {
            $this->fail(404, "");
        }
        $this->model->saveArticle($id, $name, $content);
        $this->model->dbClose();

        $this->redirect('articles');
    }

    #[Route("DELETE", "/article/{id}")]
    public function deleteArticle(string $id)
    {
        $this->model->dbConnect();
        $article = $this->model->getArticle($id);
        if ($article === null) {
            $this->fail(404, "");
        }
        $this->model->deleteArticle($id);
        $this->model->dbClose();
        $this->fail(204);
    }
}
