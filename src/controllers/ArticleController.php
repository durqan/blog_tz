<?php
class ArticleController extends BaseController {
    public function show($id) {
        $articleModel = new Article();
        $article = $articleModel->getById($id);
        
        if (!$article) {
            http_response_code(404);
            $this->render('404.tpl');
            return;
        }
        
        $categories = $articleModel->getCategories($id);
        $categoryIds = array_column($categories, 'id');
        $similar = $articleModel->getSimilar($id, $categoryIds, 3);
        
        $this->render('article.tpl', [
            'title' => $article['title'],
            'article' => $article,
            'categories' => $categories,
            'similar' => $similar
        ]);
    }
}
