<?php

class Comment extends BaseModel
{
    public function findAll(): array
    {
        $stmt = $this->db->query('SELECT c.*, a.title AS article_title FROM comments c LEFT JOIN articles a ON a.id = c.article_id ORDER BY c.id DESC');
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT c.*, a.title AS article_title FROM comments c LEFT JOIN articles a ON a.id = c.article_id WHERE c.id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $comment = $stmt->fetch();

        return $comment ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO comments (article_id, author_name, author_email, content, status, created_at, updated_at) VALUES (:article_id, :author_name, :author_email, :content, :status, NOW(), NOW())');
        $stmt->execute([
            'article_id' => $data['article_id'],
            'author_name' => $data['author_name'],
            'author_email' => $data['author_email'],
            'content' => $data['content'],
            'status' => $data['status'] ?? 'pending',
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare('UPDATE comments SET article_id = :article_id, author_name = :author_name, author_email = :author_email, content = :content, status = :status, updated_at = NOW() WHERE id = :id');
        return $stmt->execute([
            'id' => $id,
            'article_id' => $data['article_id'],
            'author_name' => $data['author_name'],
            'author_email' => $data['author_email'],
            'content' => $data['content'],
            'status' => $data['status'] ?? 'pending',
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM comments WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function count(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) AS total FROM comments');
        return (int) $stmt->fetchColumn();
    }
}
