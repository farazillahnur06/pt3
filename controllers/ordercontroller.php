
<?php

class OrderController extends Controller {

    private $orderModel;
    private $customerModel;
    private $staffModel;
    private $orderDetailModel;

    public function __construct() {
        $this->orderModel = $this->model("ordermodel");
        $this->customerModel = $this->model("customermodel");
        $this->staffModel = $this->model("staffmodel");
        $this->orderDetailModel = $this->model("orderdetailmodel");
    }

    // Display all orders
    public function index() {
        $this->view("orders", [
            "orders" => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs" => $this->staffModel->readAll()
        ]);
    }

    // Save a new order
    public function save() {
        $data = $_POST;
        $orderNum = $this->orderModel->create($data);

        $this->index();
    }

    // Edit an order
    public function edit($id) {
        $order = $this->orderModel->readById($id);

        if (!$order) {
            exit;
        }

        $this->view("orders", [
            "aorder" => $order,
            "orders" => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs" => $this->staffModel->readAll()
        ]);
    }

    // Update an order
    public function update() {
        $data = $_POST;
        $this->orderModel->update($data);

        $this->index();
    }

    // Delete an order
    public function delete($id) {
        $order = $this->orderModel->readById($id);

        if (!$order) {
            exit;
        }

        $this->orderModel->delete($id);
        $this->index();
    }

    // Generate invoice for an order
    public function invoice($orderNum) {
        $order = $this->orderModel->readById($orderNum);

        if (!$order) {
            exit;
        }

        $details = $this->orderDetailModel->readByOrder($orderNum);

        $this->view("invoice", [
            "order" => $order,
            "details" => $details
        ]);
    }

}

?>
