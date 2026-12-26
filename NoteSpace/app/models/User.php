<?php

declare(strict_types=1);

class User
{
    private PDO $database;

    // Receive PDO so this model can run queries using the shared connection.
    public function __construct(PDO $database)
    {
        $this->database = $database;
    }

    public function findByEmail(string $email): array|false
    {
        $statement = $this->database->prepare(
            'SELECT id, name, email, password_hash FROM users WHERE email = :email'
        );
        $statement->execute(['email' => $email]);

        return $statement->fetch();
    }

    public function create(string $name, string $email, string $passwordHash): bool
    {
        $statement = $this->database->prepare(
            'INSERT INTO users (name, email, password_hash) '
                . 'VALUES (:name, :email, :password_hash)'
        );

        return $statement->execute([
            'name' => $name,
            'email' => $email,
            'password_hash' => $passwordHash,
        ]);
    }
}
