<?php

require_once __DIR__ . '/../models/Job.php';

class JobController {
    private $job;

    public function __construct() {
        require_once __DIR__ . '/../config/Database.php';

        $database = new Database();
        $db = $database->connect();

        $this->job = new Job($db);
    }

    // 🔹 Show all jobs
public function index() {

    $search = $_GET['search'] ?? null;
    $status = $_GET['status'] ?? null;

    $jobs = $this->job->getAll($search, $status);
    $stats = $this->job->getStats();

    require __DIR__ . '/../views/jobs/index.php';
}

    // 🔹 Show create form
    public function create() {
        require __DIR__ . '/../views/jobs/create.php';
    }

    // 🔹 Store new job
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = [
                'company' => $_POST['company'],
                'title' => $_POST['title'],
                'status' => $_POST['status'],
                'applied_date' => $_POST['applied_date'],
                'notes' => $_POST['notes']
            ];

            $this->job->create($data);
header("Location: index.php?success=1");
            exit;
        }
    }

    // 🔹 Show edit form
    public function edit($id) {
        $job = $this->job->getById($id);
        require __DIR__ . '/../views/jobs/edit.php';
    }

    // 🔹 Update job
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = [
                'company' => $_POST['company'],
                'title' => $_POST['title'],
                'status' => $_POST['status'],
                'applied_date' => $_POST['applied_date'],
                'notes' => $_POST['notes']
            ];

            $this->job->update($id, $data);

            header("Location: index.php");
            exit;
        }
    }

    // 🔹 Delete job
    public function delete($id) {
        $this->job->delete($id);

        header("Location: index.php");
        exit;
    }
}