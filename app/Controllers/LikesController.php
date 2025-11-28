<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Route;
use App\Models\ArticleModel;

class LikesController extends Controller
{
    private ArticleModel $model;

    public function __construct()
    {
        $this->model = new ArticleModel();
    }

    #[Route("POST", "/like/{id}")]
    public function like(string $id)
    {
        if (!is_numeric($id)) {
            $this->fail(400, "Invalid article id");
        }

        $this->model->dbConnect();
        $article = $this->model->getArticle($id);
        if ($article === null) {
            $this->fail(404, "");
        }
        if (!isset($_SESSION['liked'][$id])) {
            $_SESSION['liked'][$id] = false;
        }
        if ($_SESSION['liked'][$id]) {
            $this->fail(400, "Article already liked");
        }

        $this->model->addLike($id);
        $this->model->dbClose();
        $_SESSION['liked'][$id] = true;
    }

    #[Route("POST", "/dislike/{id}")]
    public function dislike(string $id)
    {
        if (!is_numeric($id)) {
            $this->fail(400, "Invalid article id");
        }

        $this->model->dbConnect();
        $article = $this->model->getArticle($id);
        if ($article === null) {
            $this->fail(404, "");
        }
        if (!isset($_SESSION['disliked'][$id])) {
            $_SESSION['disliked'][$id] = false;
        }
        if ($_SESSION['disliked'][$id]) {
            $this->fail(400, "Article already liked");
        }

        $this->model->addDislike($id);
        $this->model->dbClose();
        $_SESSION['disliked'][$id] = true;
    }
}