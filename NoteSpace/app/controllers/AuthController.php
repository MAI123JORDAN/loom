<?php

declare(strict_types=1);

class AuthController
{
    private User $userModel;

    public function __construct(PDO $database)
    {
        $this->userModel = new User($database);
    }

    public function register(): void
    {
        $errors = [];
        $name = '';
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!hasValidCsrfToken()) {
                $errors[] = 'Your form session expired. Please try again.';
            } else {
                $name = trim($_POST['name'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';

                if ($name === '' || strlen($name) > 100) {
                    $errors[] = 'Enter a name up to 100 characters long.';
                }

                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'Enter a valid email address.';
                }

                if (!is_string($password) || strlen($password) < 8) {
                    $errors[] = 'Use a password with at least 8 characters.';
                }

                if (!$errors && $this->userModel->findByEmail($email)) {
                    $errors[] = 'An account with that email already exists.';
                }

                if (!$errors) {
                    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                    try {
                        $this->userModel->create($name, $email, $passwordHash);
                        header('Location: /?page=login&registered=1');
                        exit;
                    } catch (PDOException $exception) {
                        // The unique email constraint also protects against
                        // two registrations arriving at the same time.
                        error_log($exception->getMessage());
                        $errors[] = 'Registration could not be completed.';
                    }
                }
            }
        }

        $title = 'Create account - NoteSpace';
        $contentView = dirname(__DIR__) . '/views/signup.php';
        require dirname(__DIR__) . '/views/layout.php';
    }

    public function login(): void
    {
        $error = '';
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (!hasValidCsrfToken()) {
                $error = 'Your form session expired. Please try again.';
            } else {
                $user = $this->userModel->findByEmail($email);

                // Use the same message for unknown emails and wrong passwords.
                if ($user && is_string($password)
                    && password_verify($password, $user['password_hash'])) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    header('Location: /?page=dashboard');
                    exit;
                }

                $error = 'Email or password is incorrect.';
            }
        }

        $registered = isset($_GET['registered']);
        $title = 'Sign in - NoteSpace';
        $contentView = dirname(__DIR__) . '/views/login.php';
        require dirname(__DIR__) . '/views/layout.php';
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hasValidCsrfToken()) {
            http_response_code(405);
            exit('Invalid logout request.');
        }

        $_SESSION = [];
        session_regenerate_id(true);
        session_destroy();

        header('Location: /?page=login');
        exit;
    }
}
