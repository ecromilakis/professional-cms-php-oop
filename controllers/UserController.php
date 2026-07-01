<?php

class UserController
{
    private User $userModel;
    private Role $roleModel;

    public function __construct(?User $userModel = null, ?Role $roleModel = null)
    {
        $this->userModel = $userModel ?? new User();
        $this->roleModel = $roleModel ?? new Role();
    }

    public function index(): void
    {
        requireAuth();
        $user = currentUser();
        $users = $this->userModel->findAll();
        $flash = getFlash();
        include __DIR__ . '/../views/users/index.php';
    }

    public function create(): void
    {
        requireAuth();
        $user = currentUser();
        $roles = $this->roleModel->findAll();
        $flash = getFlash();
        include __DIR__ . '/../views/users/form.php';
    }

    public function store(): void
    {
        requireAuth();
        validateCsrf();

        $data = $this->userData();
        $errors = requiredErrors($data, [
            'name' => 'El nombre',
            'email' => 'El email',
            'password' => 'La contrasena',
            'role_id' => 'El rol',
        ]);

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'El email no tiene un formato valido.';
        }

        if (strlen($data['password']) < 8) {
            $errors[] = 'La contrasena debe tener al menos 8 caracteres.';
        }

        if ($errors) {
            setFlash('danger', implode(' ', $errors));
            redirect('index.php?page=users_create');
        }

        $this->userModel->create($data);
        setFlash('success', 'Usuario creado correctamente.');
        redirect('index.php?page=users');
    }

    public function edit(int $id): void
    {
        requireAuth();
        $userRecord = $this->userModel->findById($id);

        if (!$userRecord) {
            setFlash('danger', 'Usuario no encontrado.');
            redirect('index.php?page=users');
        }

        $user = currentUser();
        $roles = $this->roleModel->findAll();
        $flash = getFlash();
        include __DIR__ . '/../views/users/form.php';
    }

    public function update(int $id): void
    {
        requireAuth();
        validateCsrf();

        $data = $this->userData();
        $errors = requiredErrors($data, [
            'name' => 'El nombre',
            'email' => 'El email',
            'role_id' => 'El rol',
        ]);

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'El email no tiene un formato valido.';
        }

        if ($data['password'] !== '' && strlen($data['password']) < 8) {
            $errors[] = 'La contrasena debe tener al menos 8 caracteres.';
        }

        if ($errors) {
            setFlash('danger', implode(' ', $errors));
            redirect('index.php?page=users_edit&id=' . $id);
        }

        $this->userModel->update($id, $data);
        setFlash('success', 'Usuario actualizado correctamente.');
        redirect('index.php?page=users');
    }

    public function delete(int $id): void
    {
        requireAuth();
        validateCsrf();

        if ($id === (int)($_SESSION['user_id'] ?? 0)) {
            setFlash('danger', 'No puedes eliminar tu propio usuario activo.');
            redirect('index.php?page=users');
        }

        $this->userModel->delete($id);
        setFlash('success', 'Usuario eliminado correctamente.');
        redirect('index.php?page=users');
    }

    private function userData(): array
    {
        return [
            'name' => trim($_POST['name'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'role_id' => (int)($_POST['role_id'] ?? 0),
        ];
    }
}
