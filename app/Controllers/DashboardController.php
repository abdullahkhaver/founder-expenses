<?php
require_once 'BaseController.php';
require_once __DIR__ . '/../Controllers/ExpenseController.php';

class DashboardController extends BaseController
{
    public function index()
    {
        requireAuth();

        $balances = ExpenseController::getBalances();

        $this->view('dashboard/index', ['balances' => $balances]);
    }
}
