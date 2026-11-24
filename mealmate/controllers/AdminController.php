<?php

namespace Controllers;

use PDOException;
use Repositories\AdminRepository;
use Repositories\CategoryRepository;
use Repositories\InteractionRepository;
use Repositories\RecipeRepository;
use Repositories\UserRepository;
use Services\AdminService;
use Services\RecipeService;
use Services\UserService;

class AdminController extends BaseController
{
    private AdminService $adminService;
    private UserService $userService;
    private RecipeService $recipeService;
    private CategoryRepository $categories;

    public function __construct()
    {
        $interactions = new InteractionRepository();
        $this->adminService = new AdminService(new AdminRepository(), $interactions);
        $this->userService = new UserService(new UserRepository());
        $this->recipeService = new RecipeService(new RecipeRepository(), new CategoryRepository());
        $this->categories = new CategoryRepository();
    }

    public function index(): void
    {
        require_admin();
        $this->renderView('admin/dashboard', [
            'page_title' => 'Admin',
        ] + $this->adminService->dashboard());
    }

    public function users(): void
    {
        require_admin();
        $me = current_user();

        if ($this->isPost()) {
            csrf_check();
            $id = (int)($_POST['id'] ?? 0);
            if ($id === (int)$me['id']) {
                flash_set('err', 'You cannot modify your own account here.');
            } elseif (($_POST['action'] ?? '') === 'role') {
                $this->userService->setRole($id, $_POST['role'] ?? '');
                flash_set('ok', 'Role updated.');
            } elseif (($_POST['action'] ?? '') === 'delete') {
                $this->userService->deleteUser($id);
                flash_set('ok', 'User deleted.');
            }
            redirect(url('admin-users'));
        }

        $this->renderView('admin/users', [
            'page_title' => 'Admin · Users',
            'users'      => $this->userService->allUsers(),
            'me'         => $me,
        ]);
    }

    public function categories(): void
    {
        require_admin();

        if ($this->isPost()) {
            csrf_check();
            $action = $_POST['action'] ?? '';
            $id = (int)($_POST['id'] ?? 0);
            $name = trim($_POST['name'] ?? '');

            try {
                if ($action === 'add' && $name !== '') {
                    $this->categories->insert(new \Models\Category(null, mb_substr($name, 0, 60)));
                    flash_set('ok', 'Category added.');
                } elseif ($action === 'rename' && $id > 0 && $name !== '') {
                    $this->categories->update(new \Models\Category($id, mb_substr($name, 0, 60)));
                    flash_set('ok', 'Category renamed.');
                } elseif ($action === 'delete' && $id > 0) {
                    $this->categories->delete($id);
                    flash_set('ok', 'Category deleted.');
                }
            } catch (PDOException $e) {
                flash_set('err', $e->getCode() === '23000'
                    ? 'Cannot complete: name already exists or category is in use.'
                    : 'Database error.');
            }
            redirect(url('admin-categories'));
        }

        $this->renderView('admin/categories', [
            'page_title' => 'Admin · Categories',
            'categories' => $this->categories->findAllWithCounts(),
        ]);
    }

    public function recipes(): void
    {
        require_admin();
        $this->renderView('admin/recipes', [
            'page_title' => 'Admin · Recipes',
            'recipes'    => $this->recipeService->adminList(trim($_GET['q'] ?? '')),
            'q'          => trim($_GET['q'] ?? ''),
        ]);
    }

    public function comments(): void
    {
        require_admin();

        if ($this->isPost()) {
            csrf_check();
            $this->adminService->deleteComment((int)($_POST['id'] ?? 0));
            flash_set('ok', 'Comment deleted.');
            redirect(url('admin-comments'));
        }

        $this->renderView('admin/comments', [
            'page_title' => 'Admin · Comments',
            'comments'   => $this->adminService->latestComments(100),
        ]);
    }
}
