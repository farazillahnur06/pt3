
<?php

class ProductController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("productmodel");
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

        $data = array_merge(
            ["products" => $records],
            $this->getDropdownData()
        );

        $this->view("products", $data);
    }

    // Save a new product
    public function save() {
        $data = $_POST;
        $result = $this->model->create($data);

        $this->index();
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

        $this->index();
    }

    // Delete a product
    public function delete($id) {
        $record = $this->model->readById($id);

        if ($record) {
            $result = $this->model->delete($id);
        }

        $this->index();
    }
}

?>
