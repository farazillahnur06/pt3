
<?php

class CustomerController extends Controller {

    private $model;

    public function __construct() {
        $this->model = $this->model("customermodel");
    }

    // Display all customers
    public function index() {
        $records = $this->model->readAll();
        $this->view("customers", ["customers" => $records]);
    }

    // Save a new customer
    public function save() {
        $data = $_POST;
        $result = $this->model->create($data);

        $this->index();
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

        $this->index();
    }

    // Delete a customer
    public function delete($id) {
        $record = $this->model->readById($id);

        if ($record) {
            $result = $this->model->delete($id);
        }

        $this->index();
    }
}

?>
