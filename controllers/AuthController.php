<?php
// Controller: register, login, logout
class AuthController
{
    public function showLogin(): void
    {
        view('auth/login', ['title' => 'Log in', 'old' => []]);
    }

    public function login(): void
    {
        verify_csrf();
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = User::findByEmail($email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            view('auth/login', [
                'title' => 'Log in',
                'old' => ['email' => $email],
                'errors' => ['Wrong email or password.'],
            ]);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_name'] = $user['name'];
        flash('success', 'Welcome back, ' . $user['name'] . '!');
        redirect('expenses');
    }

    public function showRegister(): void
    {
        view('auth/register', ['title' => 'Create account', 'old' => []]);
    }

    public function register(): void
    {
        verify_csrf();
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm'] ?? '';

        // Server-side validation (repeats the JavaScript checks)
        $errors = [];
        if (mb_strlen($name) < 2) $errors[] = 'Name must be at least 2 characters.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
        if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
        if ($password !== $confirm) $errors[] = 'Passwords do not match.';
        if (!$errors && User::findByEmail($email)) $errors[] = 'This email is already registered.';

        if ($errors) {
            view('auth/register', [
                'title' => 'Create account',
                'old' => ['name' => $name, 'email' => $email],
                'errors' => $errors,
            ]);
            return;
        }

        $id = User::create($name, $email, $password);
        session_regenerate_id(true);
        $_SESSION['user_id'] = $id;
        $_SESSION['user_name'] = $name;
        flash('success', 'Account created. Start adding your expenses!');
        redirect('expenses');
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        session_start();
        flash('success', 'You have been logged out.');
        redirect('login');
    }
}
