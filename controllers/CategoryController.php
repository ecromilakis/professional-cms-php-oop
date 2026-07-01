<?php

class CategoryController
{
    private Category $categoryModel;

    public function __construct(?Category $categoryModel = null)
    {
        $this->categoryModel = $categoryModel ?? new Category();
    }

    public function index(): void
    {
        requireAuth();
        $user = currentUser();
        $categories = $this->categoryModel->findAll();
        $flash = getFlash();
        include __DIR__ . '/../views/categories/index.php';
    }

    public function create(): void
    {
        requireAuth();
        $user = currentUser();
        $flash = getFlash();
        include __DIR__ . '/../views/categories/form.php';
    }

    public function store(): void
    {
        requireAuth();
        validateCsrf();

        $data = $this->categoryData();
        $errors = requiredErrors($data, ['name' => 'El nombre']);

        if ($errors) {
            setFlash('danger', implode(' ', $errors));
            redirect('index.php?page=categories_create');
        }

        $this->categoryModel->create($data);
        setFlash('success', 'Categoria creada correctamente.');
        redirect('index.php?page=categories');
    }

    public function edit(int $id): void
    {
        requireAuth();
        $category = $this->categoryModel->findById($id);

        if (!$category) {
            setFlash('danger', 'Categoria no encontrada.');
            redirect('index.php?page=categories');
        }

        $user = currentUser();
        $flash = getFlash();
        include __DIR__ . '/../views/categories/form.php';
    }

    public function update(int $id): void
    {
        requireAuth();
        validateCsrf();

        $data = $this->categoryData();
        $errors = requiredErrors($data, ['name' => 'El nombre']);

        if ($errors) {
            setFlash('danger', implode(' ', $errors));
            redirect('index.php?page=categories_edit&id=' . $id);
        }

        $this->categoryModel->update($id, $data);
        setFlash('success', 'Categoria actualizada correctamente.');
        redirect('index.php?page=categories');
    }

    public function delete(int $id): void
    {
        requireAuth();
        validateCsrf();
        $this->categoryModel->delete($id);
        setFlash('success', 'Categoria eliminada correctamente.');
        redirect('index.php?page=categories');
    }

    private function categoryData(): array
    {
        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');

        return [
            'name' => $name,
            'slug' => $slug !== '' ? slugify($slug) : slugify($name),
        ];
    }
}
