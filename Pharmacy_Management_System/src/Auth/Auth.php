<?php

namespace src\Auth;

class Auth
{
    private array $users = [];

    public function __construct()
    {
        $file = __DIR__ . "/../../data/users.json";

        if (!file_exists($file)) {
            throw new \RuntimeException("User data file not found: {$file}");
        }

        $json = file_get_contents($file);
        $this->users = json_decode($json, true) ?: [];
    }

    public function login(string $username, string $password): bool
    {
        foreach ($this->users as $user) {
            if (
                isset($user["username"], $user["password"]) &&
                $user["username"] === $username &&
                $user["password"] === $password
            ) {
                return true;
            }
        }

        return false;
    }
}
