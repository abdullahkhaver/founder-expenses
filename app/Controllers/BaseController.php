<?php

class BaseController
{
    protected function view($view, $data = [])
    {
        // Extract variables
        extract($data);

        // Capture the view content
        ob_start();
        require __DIR__ . '/../Views/' . $view . '.php';
        $content = ob_get_clean();

        // Render the layout
        require __DIR__ . '/../Views/layout.php';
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
