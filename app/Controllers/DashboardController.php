<?php
require_once 'BaseController.php';

class DashboardController extends BaseController
{
    public function index()
    {
        requireAuth();

        $this->view('dashboard/index', [
            'name' => $_SESSION['user_name'],
            'role' => $_SESSION['user_role']
        ]);
    }
}
