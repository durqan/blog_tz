<?php
class CategoryController extends BaseController {
    public function show($id) {
        $categoryModel = new Category();
        $category = $categoryModel->getById($id);
        
        if (!$category) {
            http_response_code(404);
            $this->render('404.tpl');
            return;
        }
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'date';
        $limit = 5;
        $offset = ($page - 1) * $limit;
        
        $totalArticles = $categoryModel->getArticlesCount($id);
        $totalPages = ceil($totalArticles / $limit);
        
        $articles = $categoryModel->getArticles($id, $sort, $offset, $limit);
        
        $this->render('category.tpl', [
            'title' => $category['name'],
            'category' => $category,
            'articles' => $articles,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'currentSort' => $sort,
            'sorts' => ['date' => 'По дате', 'views' => 'По просмотрам']
        ]);
    }
}
