<?php
require_once 'BaseController.php';
require_once __DIR__ . '/../Models/Founder.php';

class FounderController extends BaseController
{
    public function index()
    {
        requireAuth();
        $this->checkRole(['admin','founder','viewer']);

        $founders = Founder::all();
        $this->view('founders/index', ['founders' => $founders]);
    }

    public function createForm()
    {
        requireAuth();
        $this->checkRole(['admin','founder']);
        $this->view('founders/create');
    }

    public function create()
    {
        requireAuth();
        $this->checkRole(['admin','founder']);

        $data = [
            'name' => $_POST['name'],
            'role' => $_POST['role'],
            'share_percentage' => $_POST['share_percentage'],
            'active' => $_POST['active'] ?? 1
        ];

        Founder::create($data);
        $this->redirect('/founders');
    }

public function editForm()
{
    requireAuth();
    $this->checkRole(['admin','founder']);

    $id = $_GET['id'] ?? null; // Only for edit form
    if (!$id || !($founder = Founder::find($id))) {
        http_response_code(404);
        echo "404 - Founder not found";
        exit;
    }

    $this->view('founders/edit', ['founder' => $founder]);
}


public function edit()
{
    requireAuth();
    $this->checkRole(['admin','founder']);

    $id = $_POST['id'] ?? null; // Must come from hidden input
    if (!$id) {
        http_response_code(400);
        echo "400 - Missing ID";
        exit;
    }

    $founder = Founder::find($id);
    if (!$founder) {
        http_response_code(404);
        echo "404 - Founder not found";
        exit;
    }

    $data = [
        'name' => $_POST['name'] ?? $founder['name'],
        'role' => $_POST['role'] ?? $founder['role'],
        'share_percentage' => $_POST['share_percentage'] ?? $founder['share_percentage'],
        'active' => isset($_POST['active']) ? 1 : 0
    ];

    Founder::update($id, $data);

    $this->redirect('/founders');
}



}
