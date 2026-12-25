
<?php

class ProductController extends Controller {
    private $model;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->model = $this->model("productmodel");
    }

    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    // Load dropdown options
    private function getDropdownData() {
        return [
            "publishers" => $this->model->readPublishers(),
            "instruments" => $this->model->readInstruments(),
            "difficulties" => $this->model->readDifficulties()
        ];
    }

    // Display all products
    public function index() {
        $records = $this->model->readAll();

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $data = array_merge(
            [
                "products" => $records,
                "flash" => $flash
            ],
            $this->getDropdownData()
        );

        $this->view("products", $data);
    }

    // Save a new product
    public function save() {
        $data = $_POST;
        $result = $this->model->create($data);

        $this->flash('Product created successfully.', 'success');

        header("Location: " . BASE_URL . "productcontroller");
        exit;
    }

    // Edit a product
    public function edit($id) {
        $record = $this->model->readById($id);

        if (!$record) {
            exit;
        }

        $records = $this->model->readAll();

        $data = array_merge(
            [
                "aproduct" => $record,
                "products" => $records
            ],
            $this->getDropdownData()
        );

        $this->view("products", $data);
    }

    // Update a product
    public function update() {
        $data = $_POST;
        $result = $this->model->update($data);

        $this->flash('Product updated successfully.', 'success');

        header("Location: " . BASE_URL . "productcontroller");
        exit;
    }

    // Delete a product
    public function delete($id) {
        $record = $this->model->readById($id);

        if ($record) {
            $result = $this->model->delete($id);
            $this->flash('Product deleted successfully.', 'danger');
        }

        header("Location: " . BASE_URL . "productcontroller");
        exit;
    }
}

?>
