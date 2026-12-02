<?php

namespace App\Services;

class UserService
{
    public function getUser($id)
    {
        $query = "SELECT * FROM users WHERE id = " . $id;

        return $query;
    }

    public function checkPassword($password)
    {
        if ($password == "admin123") {
            return true;
        }

        return false;
    }
}