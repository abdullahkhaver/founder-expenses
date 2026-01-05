<?php

class BaseController
{
    protected function view($view, $data = [])
    {
        extract($data);
        require __DIR__ . '/../Views/' . $view . '.php';
    }

    protected function redirect($path)
    {
        header("Location: $path");
        exit;
    }
    protected function checkRole($roles = [])
{
    if (!in_array($_SESSION['user_role'], $roles)) {
        http_response_code(403);
        echo "403 - Forbidden";
        exit;
    }
}

}
