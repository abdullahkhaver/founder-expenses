<?php
require_once 'BaseController.php';
require_once __DIR__ . '/../Models/Expense.php';
require_once __DIR__ . '/../Models/Founder.php';
require_once __DIR__ . '/../Models/Category.php';

class ExpenseController extends BaseController
{
    public function index()
    {
        requireAuth();
        $this->checkRole(['admin','founder','viewer']);

        $filters = [];
        if (!empty($_GET['founder'])) $filters['founder'] = $_GET['founder'];
        if (!empty($_GET['category'])) $filters['category'] = $_GET['category'];
        if (!empty($_GET['month']) && !empty($_GET['year'])) {
            $filters['month'] = ['month'=>$_GET['month'],'year'=>$_GET['year']];
        }

        $expenses = Expense::all($filters);
        $founders = Founder::all();
        $categories = Category::all();

        $this->view('expenses/index', compact('expenses','founders','categories'));
    }

    public function createForm()
    {
        requireAuth();
        $this->checkRole(['admin','founder']);

        $founders = Founder::all();
        $categories = Category::all();

        $this->view('expenses/create', compact('founders','categories'));
    }

    public function create()
    {
        requireAuth();
        $this->checkRole(['admin','founder']);

        $data = [
            'title' => $_POST['title'],
            'amount' => $_POST['amount'],
            'category_id' => $_POST['category_id'],
            'paid_by' => $_POST['paid_by'],
            'expense_date' => $_POST['expense_date'],
            'notes' => $_POST['notes'] ?? null,
            'receipt' => $_POST['receipt'] ?? null
        ];

        Expense::create($data);
        $this->redirect('/expenses');
    }

    public function editForm()
    {
        requireAuth();
        $this->checkRole(['admin','founder']);

        $id = $_GET['id'] ?? null;
        if (!$id || !($expense = Expense::find($id))) {
            http_response_code(404);
            echo "Expense not found";
            exit;
        }

        $founders = Founder::all();
        $categories = Category::all();

        $this->view('expenses/edit', compact('expense','founders','categories'));
    }

    public function edit()
    {
        requireAuth();
        $this->checkRole(['admin','founder']);

        $id = $_POST['id'] ?? null;
        if (!$id || !Expense::find($id)) {
            http_response_code(404);
            echo "Expense not found";
            exit;
        }

        $data = [
            'title' => $_POST['title'],
            'amount' => $_POST['amount'],
            'category_id' => $_POST['category_id'],
            'paid_by' => $_POST['paid_by'],
            'expense_date' => $_POST['expense_date'],
            'notes' => $_POST['notes'] ?? null,
            'receipt' => $_POST['receipt'] ?? null
        ];

        Expense::update($id, $data);
        $this->redirect('/expenses');
    }

    public function delete()
    {
        requireAuth();
        $this->checkRole(['admin']);

        $id = $_POST['id'] ?? null;
        if ($id) Expense::delete($id);

        $this->redirect('/expenses');
    }

    // AUTO FOUNDER BALANCES
    public static function getBalances()
    {
        $db = Database::getInstance()->pdo();

        // Total paid per founder
        $stmt = $db->query("
            SELECT f.id, f.name,
                   COALESCE(SUM(e.amount),0) as paid
            FROM founders f
            LEFT JOIN expenses e ON e.paid_by=f.id
            GROUP BY f.id
        ");
        $paid = $stmt->fetchAll();

        // Total expenses
        $stmt2 = $db->query("SELECT COALESCE(SUM(amount),0) as total FROM expenses");
        $totalExpenses = $stmt2->fetch()['total'];

        $numFoundersStmt = $db->query("SELECT COUNT(*) as count FROM founders WHERE active=1");
        $numFounders = $numFoundersStmt->fetch()['count'];

        $balances = [];
        foreach ($paid as $p) {
            $owed = ($totalExpenses / $numFounders) - $p['paid'];
            $balances[] = [
                'id' => $p['id'],
                'name' => $p['name'],
                'paid' => $p['paid'],
                'owed' => round($owed,2)
            ];
        }

        return $balances;
    }
}
