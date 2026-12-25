
<?php
ob_start();

$grandTotal = 0;
$orderNum = $order['fld_order_num'];
?>

<!-- Invoice Header -->
<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col">
                <h2 class="mb-1">Invoice</h2>
                <p class="text-muted mb-0">
                    Order #<?= htmlspecialchars($orderNum) ?>
                </p>
            </div>

            <div class="col-auto">
                <button type="button" class="btn btn-primary"
                        onclick="window.print()">
                    <i class="bi bi-printer me-1"></i>Print
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Invoice Information -->
<div class="card shadow-sm">
    <div class="card-body p-4">

        <div class="row mb-4">
            <div class="col-md-6">
                <h4>Cadenza House</h4>
                <p class="text-muted mb-0">Sales Invoice</p>
                <p class="text-muted mb-0">
                    Where Every Note Finds Its Voice.
                </p>
            </div>

            <div class="col-md-6 text-md-end">
                <strong>Invoice No.:</strong>
                <?= htmlspecialchars($orderNum) ?><br>

                <strong>Date:</strong>
                <?= htmlspecialchars($order['fld_order_date'] ?? '') ?>
            </div>
        </div>

        <hr>

        <div class="row mb-4">
            <div class="col-md-6">
                <strong>Customer</strong><br>
                <?= htmlspecialchars($order['fld_customer_name'] ?? $order['fld_customer_num'] ?? '') ?><br>
                <?= htmlspecialchars($order['fld_customer_phone'] ?? '') ?>
            </div>

            <div class="col-md-6 text-md-end">
                <strong>Staff</strong><br>
                <?= htmlspecialchars($order['fld_staff_name'] ?? $order['fld_staff_num'] ?? '') ?><br>
                <?= htmlspecialchars($order['fld_staff_email'] ?? '') ?>
            </div>
        </div>

        <!-- Product List -->
        <div class="table-responsive">
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($details)): ?>
                        <?php foreach ($details as $index => $detail): ?>

                            <?php
                            $unitPrice = (float) $detail['fld_product_price'];
                            $quantity = (int) $detail['fld_order_detail_quantity'];
                            $amount = $unitPrice * $quantity;
                            $grandTotal += $amount;
                            ?>

                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <?= htmlspecialchars($detail['fld_product_name']) ?>
                                </td>

                                <td>
                                    RM<?= number_format($unitPrice, 2) ?>
                                </td>

                                <td>
                                    <?= $quantity ?>
                                </td>

                                <td class="text-end">
                                    RM<?= number_format($amount, 2) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                No products found for this order.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Grand Total</th>
                        <th class="text-end">
                            RM<?= number_format($grandTotal, 2) ?>
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <a href="<?= BASE_URL ?>orderdetailcontroller/index/<?= htmlspecialchars($orderNum) ?>"
           class="btn btn-secondary back-button">
            <i class="bi bi-arrow-left me-1"></i>Back to Details
        </a>

    </div>
</div>

<!-- Print CSS -->
<style>
@media print {
    #mySidebar,
    #myBurger,
    .btn-primary,
    .back-button {
        display: none !important;
    }

    .card {
        box-shadow: none !important;
        border: none !important;
    }

    body,
    .container-fluid,
    .row,
    .col,
    .bg-light {
        background: white !important;
    }

    .p-4 {
        padding: 0 !important;
    }

    .table-responsive {
        overflow: visible !important;
    }
}
</style>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
