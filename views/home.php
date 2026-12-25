
<?php
ob_start();
?>

<div class="card shadow-sm border-0 border-start border-5 mb-4"
     style="border-left-color: #3D7955 !important; background-color: #E8F0E9;">
    <div class="card-body p-4">
        <p class="text-uppercase fw-semibold mb-2"
           style="color: #3D7955; letter-spacing: 2px;">
            Welcome to
        </p>

        <h1 class="mb-2 fw-bold" style="color: #28543A;">
            Cadenza House
        </h1>

        <h5 class="mb-3" style="color: #55745D;">
            Where Every Note Finds Its Voice.
        </h5>

        <p class="mb-0" style="color: #365A43;">
            Discover digital sheet music for your favourite instruments.
            Whether you are a beginner or an experienced musician,
            find music that inspires your musical journey.
        </p>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <h4 class="mb-3">
            <i class="bi bi-music-note-beamed me-2"
               style="color: #3D7955;"></i>
            About Our Store
        </h4>

        <p>
            Cadenza House provides digital sheet music for musicians
            with different interests and skill levels. Our collection
            includes music for piano, guitar, violin, cello and flute.
        </p>

        <p class="mb-0">
            Explore our collection and find the right sheet music
            for your next musical performance.
        </p>

        <a href="<?= BASE_URL ?>productcontroller"
           class="btn mt-3 text-white"
           style="background-color: #3D7955;">
            <i class="bi bi-music-note-list me-1"></i>
            Explore Products
        </a>
    </div>
</div>

<div class="mb-3">
    <h4 class="mb-1">Explore Music Categories</h4>
    <p class="text-muted mb-0">
        Discover sheet music for different instruments.
    </p>
</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100"
             style="background-color: #F9E7B7;">
            <div class="card-body p-3">
                <i class="bi bi-music-note display-6"
                   style="color: #89651D;"></i>

                <h5 class="mt-2" style="color: #674B16;">
                    Piano
                </h5>

                <p class="mb-0" style="color: #785F2A;">
                    Explore sheet music for classical and modern
                    piano pieces.
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100"
             style="background-color: #DDE9FA;">
            <div class="card-body p-3">
                <i class="bi bi-music-note-list display-6"
                   style="color: #3266A5;"></i>

                <h5 class="mt-2" style="color: #244B7D;">
                    Guitar
                </h5>

                <p class="mb-0" style="color: #345C8C;">
                    Find sheet music for guitar players of
                    different skill levels.
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100"
             style="background-color: #F6DDDD;">
            <div class="card-body p-3">
                <i class="bi bi-vinyl display-6"
                   style="color: #A34242;"></i>

                <h5 class="mt-2" style="color: #823535;">
                    Strings and Winds
                </h5>

                <p class="mb-0" style="color: #8B4545;">
                    Discover music for violin, cello and flute.
                </p>
            </div>
        </div>
    </div>

</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">

        <h4 class="mb-1">Management Menu</h4>

        <p class="text-muted mb-4">
            Manage your store's products, customers, staff and orders
            using the sections below.
        </p>

        <a href="<?= BASE_URL ?>productcontroller"
           class="text-decoration-none text-dark">
            <div class="d-flex align-items-center p-3 mb-3 rounded"
                 style="background-color: #DDE9FA;">
                <div class="me-3">
                    <i class="bi bi-music-note-list fs-2"
                       style="color: #3266A5;"></i>
                </div>

                <div>
                    <h5 class="mb-1" style="color: #244B7D;">
                        Products
                    </h5>
                    <p class="mb-0 small" style="color: #345C8C;">
                        View and manage sheet music, prices,
                        instruments and stock quantities.
                    </p>
                </div>

                <i class="bi bi-chevron-right ms-auto"
                   style="color: #3266A5;"></i>
            </div>
        </a>

        <a href="<?= BASE_URL ?>customercontroller"
           class="text-decoration-none text-dark">
            <div class="d-flex align-items-center p-3 mb-3 rounded"
                 style="background-color: #F9E7B7;">
                <div class="me-3">
                    <i class="bi bi-people fs-2"
                       style="color: #89651D;"></i>
                </div>

                <div>
                    <h5 class="mb-1" style="color: #674B16;">
                        Customers
                    </h5>
                    <p class="mb-0 small" style="color: #785F2A;">
                        View customer profiles, contact details
                        and registration information.
                    </p>
                </div>

                <i class="bi bi-chevron-right ms-auto"
                   style="color: #89651D;"></i>
            </div>
        </a>

        <a href="<?= BASE_URL ?>staffcontroller"
           class="text-decoration-none text-dark">
            <div class="d-flex align-items-center p-3 mb-3 rounded"
                 style="background-color: #E0EBDD;">
                <div class="me-3">
                    <i class="bi bi-person-badge fs-2"
                       style="color: #3D7955;"></i>
                </div>

                <div>
                    <h5 class="mb-1" style="color: #28543A;">
                        Staffs
                    </h5>
                    <p class="mb-0 small" style="color: #365A43;">
                        View and manage staff information
                        and contact details.
                    </p>
                </div>

                <i class="bi bi-chevron-right ms-auto"
                   style="color: #3D7955;"></i>
            </div>
        </a>

        <a href="<?= BASE_URL ?>ordercontroller"
           class="text-decoration-none text-dark">
            <div class="d-flex align-items-center p-3 rounded"
                 style="background-color: #F6DDDD;">
                <div class="me-3">
                    <i class="bi bi-receipt fs-2"
                       style="color: #A34242;"></i>
                </div>

                <div>
                    <h5 class="mb-1" style="color: #823535;">
                        Orders
                    </h5>
                    <p class="mb-0 small" style="color: #8B4545;">
                        Review customer orders and access
                        order details and invoices.
                    </p>
                </div>

                <i class="bi bi-chevron-right ms-auto"
                   style="color: #A34242;"></i>
            </div>
        </a>

    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>
