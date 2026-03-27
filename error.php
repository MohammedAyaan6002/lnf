<?php
require_once __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <div class="error-template">
                    <h1 class="display-1">404</h1>
                    <h2>Page Not Found</h2>
                    <p class="lead">Sorry, the page you are looking for does not exist.</p>
                    <div class="error-actions">
                        <a href="<?php echo APP_BASE_URL; ?>/index.php" class="btn btn-primary btn-lg">
                            <span class="glyphicon glyphicon-home"></span> Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
