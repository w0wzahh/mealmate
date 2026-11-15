<?php

namespace Controllers;

use Repositories\UserRepository;
use Services\AuthService;

class AuthController extends BaseController
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService(new UserRepository());
    }

    public function login(): void
    {
        if (current_user()) {
            redirect(url(''));
        }

        $errors = [];
        $identifier = '';

        if ($this->isPost()) {
            csrf_check();
            $identifier = trim($_POST['identifier'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($identifier === '' || $password === '') {
                $errors[] = 'Please fill in both fields.';
            } elseif ($this->authService->login($identifier, $password)) {
                flash_set('ok', 'Welcome back.');
                redirect(url(''));
            } else {
                $errors[] = 'Incorrect username/email or password.';
            }
        }

        $this->renderView('login', [
            'page_title' => 'Log in',
            'errors'     => $errors,
            'identifier' => $identifier,
        ]);
    }

    public function register(): void
    {
        if (current_user()) {
            redirect(url(''));
        }

        $errors = [];
        $username = $email = '';

        if ($this->isPost()) {
            csrf_check();
            $username = $_POST['username'] ?? '';
            $email = $_POST['email'] ?? '';
            $errors = $this->authService->register(
                $username, $email,
                $_POST['password'] ?? '', $_POST['confirm'] ?? ''
            );
            if (!$errors) {
                $this->authService->login($username, $_POST['password']);
                flash_set('party', 'You\'re in! Account created.');
                redirect(url(''));
            }
        }

        $this->renderView('register', [
            'page_title' => 'Sign up',
            'errors'     => $errors,
            'username'   => $username,
            'email'      => $email,
        ]);
    }

    public function logout(): void
    {
        if (!$this->isPost()) {
            redirect(url(''));
        }
        csrf_check();
        $this->authService->logout();
        redirect(url(''));
    }
}
