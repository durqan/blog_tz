<?php
class Article {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function getById($id) {
        $this->incrementViews($id);
        return $this->db->fetchOne("SELECT * FROM articles WHERE id = ?", [$id]);
    }
    
    public function getCategories($articleId) {
        return $this->db->fetchAll(
            "SELECT c.* FROM categories c
             JOIN article_categories ac ON c.id = ac.category_id
             WHERE ac.article_id = ?",
            [$articleId]
        );
    }

    public function getSimilar($articleId, $categoryIds, $limit = 3) {
        if (empty($categoryIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($categoryIds), '?'));
        $params = $categoryIds;
        $params[] = $articleId;

        $sql = "SELECT DISTINCT a.* 
            FROM articles a
            JOIN article_categories ac ON a.id = ac.article_id
            WHERE ac.category_id IN ({$placeholders})
            AND a.id != ?
            ORDER BY a.created_at DESC
            LIMIT " . (int)$limit;

        return $this->db->fetchAll($sql, $params);
    }
    
    private function incrementViews($id) {
        $this->db->query("UPDATE articles SET views = views + 1 WHERE id = ?", [$id]);
    }
}
