<?php
class Seeder {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function run() {
        $this->seedCategories();
        $this->seedArticles();
        echo "Seeding completed!\n";
    }
    
    private function seedCategories() {
        $categories = [
            ['Технологии', 'Все о последних технологических новинках и инновациях'],
            ['Путешествия', 'Рассказы о путешествиях и полезные советы туристам'],
            ['Кулинария', 'Вкусные рецепты и кулинарные хитрости'],
            ['Спорт', 'Новости спорта и советы для здорового образа жизни'],
            ['Бизнес', 'Идеи для бизнеса и предпринимательство'],
        ];
        
        foreach ($categories as $cat) {
            $this->db->insert('categories', [
                'name' => $cat[0],
                'description' => $cat[1]
            ]);
        }
        
        echo "Categories seeded!\n";
    }
    
    private function seedArticles() {
        $titles = [
            'Технологии' => ['Новый iPhone представлен', 'Искусственный интеллект в 2024', 'Будущее квантовых компьютеров'],
            'Путешествия' => ['10 мест которые нужно посетить', 'Как сэкономить на билетах', 'Путеводитель по Бали'],
            'Кулинария' => ['Идеальный стейк', 'Секреты итальянской кухни', 'Десерты без выпечки'],
            'Спорт' => ['5 упражнений для пресса', 'Как начать бегать', 'Питание для спортсменов'],
            'Бизнес' => ['Как открыть свой бизнес', 'Маркетинг в соцсетях', 'Управление командой'],
        ];
        
        $images = [
            '/uploads/tech.jpg',
            '/uploads/travel.jpg',
            '/uploads/food.jpg',
            '/uploads/sport.jpg',
            '/uploads/business.jpg'
        ];
        
        $categoryIds = $this->db->fetchAll("SELECT id, name FROM categories");
        $categoryMap = [];
        foreach ($categoryIds as $cat) {
            $categoryMap[$cat['name']] = $cat['id'];
        }
        
        for ($i = 1; $i <= 25; $i++) {
            $categoryName = array_rand($titles);
            $titleIndex = array_rand($titles[$categoryName]);
            $title = $titles[$categoryName][$titleIndex] . " " . $i;
            
            $articleId = $this->db->insert('articles', [
                'image' => $images[array_rand($images)],
                'title' => $title,
                'description' => 'Краткое описание статьи: ' . $title,
                'content' => '<p>Полный текст статьи ' . $title . '. Здесь мог бы быть интересный контент. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p><p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>',
                'views' => rand(0, 1000)
            ]);
            
            $this->db->insert('article_categories', [
                'article_id' => $articleId,
                'category_id' => $categoryMap[$categoryName]
            ]);
        }
        
        echo "Articles seeded!\n";
    }
}
