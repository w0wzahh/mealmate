<?php

namespace Services;

use Models\User;
use Repositories\UserRepositoryInterface;

class AuthService
{
    private UserRepositoryInterface $users;

    public function __construct(UserRepositoryInterface $users)
    {
        $this->users = $users;
    }

    public function register(string $username, string $email, string $password, string $confirm): array
    {
        $errors = [];
        $username = trim($username);
        $email = trim($email);

        if (!preg_match('/^[A-Za-z0-9_]{3,40}$/', $username)) {
            $errors[] = 'Usernames need 3 to 40 characters (letters, digits, underscore).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }
        if ($errors) {
            return $errors;
        }

        if ($this->users->existsByUsernameOrEmail($username, $email)) {
            return ['Username or email is already taken.'];
        }

        $user = new User(null, $username, $email, 'user',
            password_hash($password, PASSWORD_DEFAULT));
        if (!$this->users->insert($user)) {
            return ['Something went wrong creating the account. Try again.'];
        }
        return [];
    }

    public function login(string $identifier, string $password): bool
    {
        $user = $this->users->findByIdentifier($identifier);
        if (!$user || !password_verify($password, (string)$user->getPasswordHash())) {
            return false;
        }
        session_regenerate_id(true);
        $_SESSION['uid'] = $user->getId();
        return true;
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain']);
        }
        session_destroy();
    }
}
