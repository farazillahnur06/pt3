
<?php

class CustomerController extends Controller {

    private $model;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->model = $this->model("customermodel");
    }

    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    // Display all customers
    public function index() {
        $records = $this->model->readAll();

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $data = [
            "customers" => $records,
            "flash" => $flash
        ];

        $this->view("customers", $data);
    }

    // Save a new customer
    public function save() {
        $data = $_POST;
        $result = $this->model->create($data);

        $this->flash('Customer created successfully.', 'success');

        header("Location: " . BASE_URL . "customercontroller");
        exit;
    }

    // Edit a customer
    public function edit($id) {
        $record = $this->model->readById($id);
        $records = $this->model->readAll();

        $this->view("customers", [
            "acustomer" => $record,
            "customers" => $records
        ]);
    }

    // Update a customer
    public function update() {
        $data = $_POST;
        $result = $this->model->update($data);

        $this->flash('Customer updated successfully.', 'success');

        header("Location: " . BASE_URL . "customercontroller");
        exit;
    }

    // Delete a customer
    public function delete($id) {
        $record = $this->model->readById($id);

        if ($record) {
            $result = $this->model->delete($id);
            $this->flash('Customer deleted successfully.', 'danger');
        }

        header("Location: " . BASE_URL . "customercontroller");
        exit;
    }
}

?>
