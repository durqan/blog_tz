<?php
class HomeController extends BaseController {
    public function index() {
        $categoryModel = new Category();
        $categories = $categoryModel->getWithRecentArticles(3);
        
        $this->render('home.tpl', [
            'title' => 'Главная страница',
            'categories' => $categories
        ]);
    }
}
