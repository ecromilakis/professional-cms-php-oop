<?php

class DashboardController
{
    public function index(): void
    {
        requireAuth();
        $user = currentUser();

        $stats = [
            'articles' => (new Article())->count(),
            'comments' => (new Comment())->count(),
            'categories' => (new Category())->count(),
            'users' => (new User())->count(),
        ];

        $flash = getFlash();
        include __DIR__ . '/../views/dashboard/index.php';
    }
}
