
<?php

class OrderController extends Controller {

    private $orderModel;
    private $customerModel;
    private $staffModel;
    private $orderDetailModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->orderModel = $this->model("ordermodel");
        $this->customerModel = $this->model("customermodel");
        $this->staffModel = $this->model("staffmodel");
        $this->orderDetailModel = $this->model("orderdetailmodel");
    }

    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    // Display all orders
    public function index() {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("orders", [
            "orders" => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs" => $this->staffModel->readAll(),
            "flash" => $flash
        ]);
    }

    // Save a new order
    public function save() {
        $data = $_POST;
        $orderNum = $this->orderModel->create($data);

        $this->flash('Order created successfully.', 'success');

        header("Location: " . BASE_URL . "ordercontroller");
        exit;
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

        $this->flash('Order updated successfully.', 'success');

        header("Location: " . BASE_URL . "ordercontroller");
        exit;
    }

    // Delete an order
    public function delete($id) {
        $order = $this->orderModel->readById($id);

        if (!$order) {
            exit;
        }

        $this->orderModel->delete($id);

        $this->flash('Order deleted successfully.', 'danger');

        header("Location: " . BASE_URL . "ordercontroller");
        exit;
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
