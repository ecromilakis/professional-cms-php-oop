<?php

class CommentController
{
    private Comment $commentModel;
    private Article $articleModel;

    public function __construct(?Comment $commentModel = null, ?Article $articleModel = null)
    {
        $this->commentModel = $commentModel ?? new Comment();
        $this->articleModel = $articleModel ?? new Article();
    }

    public function index(): void
    {
        requireAuth();
        $user = currentUser();
        $comments = $this->commentModel->findAll();
        $flash = getFlash();
        include __DIR__ . '/../views/comments/index.php';
    }

    public function create(): void
    {
        requireAuth();
        $user = currentUser();
        $articles = $this->articleModel->findAll();
        $flash = getFlash();
        include __DIR__ . '/../views/comments/form.php';
    }

    public function store(): void
    {
        requireAuth();
        validateCsrf();

        $data = $this->commentData();
        $errors = requiredErrors($data, [
            'article_id' => 'El articulo',
            'author_name' => 'El autor',
            'author_email' => 'El email',
            'content' => 'El contenido',
        ]);

        if (!filter_var($data['author_email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'El email no tiene un formato valido.';
        }

        if ($errors) {
            setFlash('danger', implode(' ', $errors));
            redirect('index.php?page=comments_create');
        }

        $this->commentModel->create($data);
        setFlash('success', 'Comentario creado correctamente.');
        redirect('index.php?page=comments');
    }

    public function edit(int $id): void
    {
        requireAuth();
        $comment = $this->commentModel->findById($id);

        if (!$comment) {
            setFlash('danger', 'Comentario no encontrado.');
            redirect('index.php?page=comments');
        }

        $user = currentUser();
        $articles = $this->articleModel->findAll();
        $flash = getFlash();
        include __DIR__ . '/../views/comments/form.php';
    }

    public function update(int $id): void
    {
        requireAuth();
        validateCsrf();

        $data = $this->commentData();
        $errors = requiredErrors($data, [
            'article_id' => 'El articulo',
            'author_name' => 'El autor',
            'author_email' => 'El email',
            'content' => 'El contenido',
        ]);

        if (!filter_var($data['author_email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'El email no tiene un formato valido.';
        }

        if ($errors) {
            setFlash('danger', implode(' ', $errors));
            redirect('index.php?page=comments_edit&id=' . $id);
        }

        $this->commentModel->update($id, $data);
        setFlash('success', 'Comentario actualizado correctamente.');
        redirect('index.php?page=comments');
    }

    public function delete(int $id): void
    {
        requireAuth();
        validateCsrf();
        $this->commentModel->delete($id);
        setFlash('success', 'Comentario eliminado correctamente.');
        redirect('index.php?page=comments');
    }

    private function commentData(): array
    {
        return [
            'article_id' => (int)($_POST['article_id'] ?? 0),
            'author_name' => trim($_POST['author_name'] ?? ''),
            'author_email' => trim($_POST['author_email'] ?? ''),
            'content' => trim($_POST['content'] ?? ''),
            'status' => in_array($_POST['status'] ?? 'pending', ['pending', 'approved', 'rejected'], true) ? $_POST['status'] : 'pending',
        ];
    }
}
