
<?php
ob_start();

$isEdit = isset($astaff) && !empty($astaff);
?>

<!-- Staffs Page Header -->
<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Staffs</h2>
        <p class="text-muted mb-0">Manage and track all your staffs</p>
    </div>
</div>

<!-- Staff Form -->
<div class="card shadow-sm mb-4">
    <div class="card-body">

        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    Staff Form
                </h5>
                <small class="text-muted">
                    Fill in the details of a staff member
                </small>
            </div>

            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <hr>

        <form action="<?= BASE_URL ?>staffcontroller/<?= $isEdit ? 'update' : 'save' ?>"
              method="post" class="needs-validation" novalidate>

            <?php if ($isEdit): ?>
                <input type="hidden" name="original_staff_num"
                    value="<?= htmlspecialchars($astaff['fld_staff_num']) ?>">
            <?php endif; ?>

            <div class="row g-3">

                <!-- Staff ID -->
                <div class="col-md-3">
                    <label for="staff_num" class="form-label">
                        Staff ID <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="staff_num" id="staff_num"
                        class="form-control" placeholder="Enter Staff ID"
                        value="<?= $isEdit ? htmlspecialchars($astaff['fld_staff_num']) : '' ?>"
                        required>
                    <div class="invalid-feedback">
                        Please enter the Staff ID.
                    </div>
                </div>

                <!-- Name -->
                <div class="col-md-3">
                    <label for="staff_name" class="form-label">
                        Name <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="staff_name" id="staff_name"
                        class="form-control" placeholder="Enter Staff Name"
                        value="<?= $isEdit ? htmlspecialchars($astaff['fld_staff_name']) : '' ?>"
                        required>
                    <div class="invalid-feedback">
                        Please enter the Staff Name.
                    </div>
                </div>

                <!-- Phone Number -->
                <div class="col-md-3">
                    <label for="staff_phone" class="form-label">
                        Phone Number <span class="text-danger">*</span>
                    </label>

                    <input type="text" name="staff_phone" id="staff_phone"
                        class="form-control" placeholder="Enter Phone Number"
                        value="<?= $isEdit ? htmlspecialchars($astaff['fld_staff_phone']) : '' ?>"
                        required>
                    <div class="invalid-feedback">
                        Please enter the Phone Number.
                    </div>
                </div>

                <!-- Email Address -->
                <div class="col-md-3">
                    <label for="staff_email" class="form-label">
                        Email Address <span class="text-danger">*</span>
                    </label>

                    <input type="email" name="staff_email" id="staff_email"
                        class="form-control" placeholder="Enter Email Address"
                        value="<?= $isEdit ? htmlspecialchars($astaff['fld_staff_email']) : '' ?>"
                        required>
                    <div class="invalid-feedback">
                        Please enter a valid Email Address.
                    </div>
                </div>

            </div>

            <hr class="mt-4 mb-3">

            <!-- Form Buttons -->
            <div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    <?= $isEdit ? 'Update' : 'Create' ?>
                </button>

                <?php if ($isEdit): ?>
                    <a href="<?= BASE_URL ?>staffcontroller"
                        class="btn btn-secondary">
                        Cancel
                    </a>
                <?php else: ?>
                    <button type="reset" class="btn btn-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
                    </button>
                <?php endif; ?>
            </div>

        </form>
    </div>
</div>

<!-- Staff List -->
<div class="card shadow-sm">
    <div class="card-body">

        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Staff List
                </h5>

                <small class="text-muted">
                    View and manage all staff members
                </small>
            </div>

            <div class="col-auto">
                <span class="badge bg-success">
                    Total: <?= count($staffs) ?> items
                </span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table class="table table-striped table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>Staff ID</th>
                        <th>Name</th>
                        <th>Phone Number</th>
                        <th>Email Address</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($staffs)): ?>

                        <?php foreach ($staffs as $staff): ?>
                            <tr>
                                <td><?= htmlspecialchars($staff['fld_staff_num']) ?></td>
                                <td><?= htmlspecialchars($staff['fld_staff_name']) ?></td>
                                <td><?= htmlspecialchars($staff['fld_staff_phone']) ?></td>
                                <td><?= htmlspecialchars($staff['fld_staff_email']) ?></td>

                                <td>
                                    <a href="<?= BASE_URL ?>staffcontroller/edit/<?= urlencode($staff['fld_staff_num']) ?>"
                                        class="btn btn-sm btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <a href="<?= BASE_URL ?>staffcontroller/delete/<?= urlencode($staff['fld_staff_num']) ?>"
                                        class="btn btn-sm btn-danger" title="Delete"
                                        onclick="return confirm('Are you sure you want to delete this staff member?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                No staff records found.
                            </td>
                        </tr>

                    <?php endif; ?>
                </tbody>

            </table>
        </div>

    </div>
</div>

<?php if (!empty($flash)): ?>
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="staffToast" class="toast align-items-center text-bg-<?= htmlspecialchars($flash['context']) ?> border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= htmlspecialchars($flash['message']) ?>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toastEl = document.getElementById('staffToast');
    if (toastEl) {
        const toast = new bootstrap.Toast(toastEl, {
            autohide: true,
            delay: 4000
        });
        toast.show();
    }
});
</script>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
