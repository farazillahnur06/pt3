
<?php

class StaffController extends Controller {

    private $model;

    public function __construct() {
        $this->model = $this->model("staffmodel");
    }

    // Display all staff records
    public function index() {
        $records = $this->model->readAll();
        $this->view("staffs", ["staffs" => $records]);
    }

    // Save a new staff record
    public function save() {
        $data = $_POST;
        $result = $this->model->create($data);

        $this->index();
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

        $this->index();
    }

    // Delete a staff record
    public function delete($id) {
        $record = $this->model->readById($id);

        if ($record) {
            $result = $this->model->delete($id);
        }

        $this->index();
    }
}

?>
