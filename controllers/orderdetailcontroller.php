
<?php

class OrderDetailController extends Controller {

    private $detailModel;
    private $orderModel;
    private $productModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->detailModel = $this->model("orderdetailmodel");
        $this->orderModel = $this->model("ordermodel");
        $this->productModel = $this->model("productmodel");
    }

    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    // Display details belonging to one order
    public function index($orderNum = null) {
        if ($orderNum === null || $orderNum === '') {
            exit;
        }

        $order = $this->orderModel->readById($orderNum);

        if (!$order) {
            exit;
        }

        $_SESSION['current_order_num'] = $orderNum;

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("orderdetails", [
            "order" => $order,
            "details" => $this->detailModel->readByOrder($orderNum),
            "products" => $this->productModel->readAll(),
            "flash" => $flash
        ]);
    }

    // Save a new order detail
    public function save() {
        $data = $_POST;
        $this->detailModel->create($data);

        $this->flash('Order detail created successfully.', 'success');

        header("Location: " . BASE_URL . "orderdetailcontroller/index/" . $_SESSION['current_order_num']);
        exit;
    }

    // Edit an order detail
    public function edit($id) {
        $detail = $this->detailModel->readById($id);

        if (!$detail) {
            exit;
        }

        $_SESSION['current_order_num'] = $detail['fld_order_num'];

        $this->view("orderdetails", [
            "order" => $this->orderModel->readById($detail['fld_order_num']),
            "details" => $this->detailModel->readByOrder($detail['fld_order_num']),
            "products" => $this->productModel->readAll(),
            "adetail" => $detail
        ]);
    }

    // Update an order detail
    public function update() {
        $data = $_POST;
        $this->detailModel->update($data);

        $this->flash('Order detail updated successfully.', 'success');

        header("Location: " . BASE_URL . "orderdetailcontroller/index/" . $_SESSION['current_order_num']);
        exit;
    }

    // Delete an order detail
    public function delete($id) {
        $detail = $this->detailModel->readById($id);

        if (!$detail) {
            exit;
        }

        $_SESSION['current_order_num'] = $detail['fld_order_num'];

        $this->detailModel->delete($id);

        $this->flash('Order detail deleted successfully.', 'danger');

        header("Location: " . BASE_URL . "orderdetailcontroller/index/" . $_SESSION['current_order_num']);
        exit;
    }

}

?>
