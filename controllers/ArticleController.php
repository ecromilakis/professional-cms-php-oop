<?php

class ArticleController
{
    private Article $articleModel;
    private Category $categoryModel;

    public function __construct(?Article $articleModel = null, ?Category $categoryModel = null)
    {
        $this->articleModel = $articleModel ?? new Article();
        $this->categoryModel = $categoryModel ?? new Category();
    }

    public function index(): void
    {
        requireAuth();
        $user = currentUser();
        $articles = $this->articleModel->findAll();
        $flash = getFlash();
        include __DIR__ . '/../views/articles/index.php';
    }

    public function create(): void
    {
        requireAuth();
        $user = currentUser();
        $categories = $this->categoryModel->findAll();
        $flash = getFlash();
        include __DIR__ . '/../views/articles/form.php';
    }

    public function store(): void
    {
        requireAuth();
        validateCsrf();

        $data = $this->articleData();
        $errors = requiredErrors($data, ['title' => 'El titulo', 'content' => 'El contenido', 'category_id' => 'La categoria']);

        if ($errors) {
            setFlash('danger', implode(' ', $errors));
            redirect('index.php?page=articles_create');
        }

        $data['image'] = $this->uploadImage();
        $this->articleModel->create($data);
        setFlash('success', 'Articulo creado correctamente.');
        redirect('index.php?page=articles');
    }

    public function edit(int $id): void
    {
        requireAuth();
        $article = $this->articleModel->findById($id);

        if (!$article) {
            setFlash('danger', 'Articulo no encontrado.');
            redirect('index.php?page=articles');
        }

        $user = currentUser();
        $categories = $this->categoryModel->findAll();
        $flash = getFlash();
        include __DIR__ . '/../views/articles/form.php';
    }

    public function update(int $id): void
    {
        requireAuth();
        validateCsrf();

        $article = $this->articleModel->findById($id);
        if (!$article) {
            setFlash('danger', 'Articulo no encontrado.');
            redirect('index.php?page=articles');
        }

        $data = $this->articleData();
        $errors = requiredErrors($data, ['title' => 'El titulo', 'content' => 'El contenido', 'category_id' => 'La categoria']);

        if ($errors) {
            setFlash('danger', implode(' ', $errors));
            redirect('index.php?page=articles_edit&id=' . $id);
        }

        $data['image'] = $this->uploadImage() ?? ($_POST['existing_image'] ?: null);
        $this->articleModel->update($id, $data);
        setFlash('success', 'Articulo actualizado correctamente.');
        redirect('index.php?page=articles');
    }

    public function delete(int $id): void
    {
        requireAuth();
        validateCsrf();
        $this->articleModel->delete($id);
        setFlash('success', 'Articulo eliminado correctamente.');
        redirect('index.php?page=articles');
    }

    private function articleData(): array
    {
        $title = trim($_POST['title'] ?? '');
        $slug = trim($_POST['slug'] ?? '');

        return [
            'title' => $title,
            'slug' => $slug !== '' ? slugify($slug) : slugify($title),
            'content' => trim($_POST['content'] ?? ''),
            'category_id' => (int)($_POST['category_id'] ?? 0),
            'status' => in_array($_POST['status'] ?? 'draft', ['draft', 'published', 'archived'], true) ? $_POST['status'] : 'draft',
        ];
    }

    private function uploadImage(): ?string
    {
        if (empty($_FILES['image']['name'])) {
            return null;
        }

        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            setFlash('danger', 'No se pudo cargar la imagen.');
            redirect('index.php?page=articles');
        }

        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime = mime_content_type($_FILES['image']['tmp_name']);

        if (!isset($allowed[$mime])) {
            setFlash('danger', 'La imagen debe ser JPG, PNG o WEBP.');
            redirect('index.php?page=articles');
        }

        $targetDir = __DIR__ . '/../public/uploads/';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $fileName = bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
        move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $fileName);

        return 'uploads/' . $fileName;
    }
}
