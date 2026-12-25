
<?php

class OrderDetailController extends Controller {

    private $detailModel;
    private $orderModel;
    private $productModel;

    public function __construct() {
        $this->detailModel = $this->model("orderdetailmodel");
        $this->orderModel = $this->model("ordermodel");
        $this->productModel = $this->model("productmodel");
    }

    // Display details belonging to one order
    public function index($orderNum = null) {
        if ($orderNum === null || $orderNum === '') {
            exit;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $order = $this->orderModel->readById($orderNum);

        if (!$order) {
            exit;
        }

        $_SESSION['current_order_num'] = $orderNum;

        $this->view("orderdetails", [
            "order" => $order,
            "details" => $this->detailModel->readByOrder($orderNum),
            "products" => $this->productModel->readAll()
        ]);
    }

    // Save a new order detail
    public function save() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $data = $_POST;
        $this->detailModel->create($data);

        $this->index($_SESSION['current_order_num']);
    }

    // Edit an order detail
    public function edit($id) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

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
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $data = $_POST;
        $this->detailModel->update($data);

        $this->index($_SESSION['current_order_num']);
    }

    // Delete an order detail
    public function delete($id) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $detail = $this->detailModel->readById($id);

        if (!$detail) {
            exit;
        }

        $_SESSION['current_order_num'] = $detail['fld_order_num'];

        $this->detailModel->delete($id);

        $this->index($_SESSION['current_order_num']);
    }

}

?>
