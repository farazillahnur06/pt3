
<?php

class StaffController extends Controller {

    private $model;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->model = $this->model("staffmodel");
    }

    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    // Display all staff records
    public function index() {
        $records = $this->model->readAll();

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $data = [
            "staffs" => $records,
            "flash" => $flash
        ];

        $this->view("staffs", $data);
    }

    // Save a new staff record
    public function save() {
        $data = $_POST;
        $result = $this->model->create($data);

        $this->flash('Staff created successfully.', 'success');

        header("Location: " . BASE_URL . "staffcontroller");
        exit;
    }

    // Edit a staff record
    public function edit($id) {
        $record = $this->model->readById($id);
        $records = $this->model->readAll();

        $this->view("staffs", [
            "astaff" => $record,
            "staffs" => $records
        ]);
    }

    // Update a staff record
    public function update() {
        $data = $_POST;
        $result = $this->model->update($data);

        $this->flash('Staff updated successfully.', 'success');

        header("Location: " . BASE_URL . "staffcontroller");
        exit;
    }

    // Delete a staff record
    public function delete($id) {
        $record = $this->model->readById($id);

        if ($record) {
            $result = $this->model->delete($id);
            $this->flash('Staff deleted successfully.', 'danger');
        }

        header("Location: " . BASE_URL . "staffcontroller");
        exit;
    }
}

?>
