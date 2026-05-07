<?php
class Category {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getById($id) {
        return $this->db->fetchOne("SELECT * FROM categories WHERE id = ?", [$id]);
    }

    public function getWithRecentArticles($limit = 3) {
        $sql = "SELECT DISTINCT c.* 
            FROM categories c
            INNER JOIN article_categories ac ON c.id = ac.category_id
            ORDER BY c.name";

        $categories = $this->db->fetchAll($sql);

        foreach ($categories as &$category) {
            $sql = "SELECT a.id, a.title, a.image, a.created_at, a.views 
                FROM articles a
                INNER JOIN article_categories ac ON a.id = ac.article_id
                WHERE ac.category_id = ?
                ORDER BY a.created_at DESC
                LIMIT " . (int)$limit;

            $category['recent_articles'] = $this->db->fetchAll($sql, [$category['id']]);
            $category['articles_count'] = count($category['recent_articles']);
        }

        return $categories;
    }

    public function getArticles($categoryId, $sort = 'date', $offset = 0, $limit = 10) {
        $orderBy = $sort === 'views' ? 'a.views DESC' : 'a.created_at DESC';

        $sql = "SELECT a.* 
            FROM articles a
            JOIN article_categories ac ON a.id = ac.article_id
            WHERE ac.category_id = ?
            ORDER BY {$orderBy}
            LIMIT " . (int)$limit . " OFFSET " . (int)$offset;

        return $this->db->fetchAll($sql, [$categoryId]);
    }
    
    public function getArticlesCount($categoryId) {
        $result = $this->db->fetchOne(
            "SELECT COUNT(*) as count FROM article_categories WHERE category_id = ?",
            [$categoryId]
        );
        return $result['count'];
    }
}
