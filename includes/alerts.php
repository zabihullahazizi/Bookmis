
<?php if(isset($_SESSION["success"]) && !empty($_SESSION["success"])): ?>
    <div class="alert alert-success rounded-5" role="alert">
        <?php echo $_SESSION["success"]; unset($_SESSION["success"]); ?>
    </div>
<?php endif; ?>

<?php if(isset($_SESSION["error"]) && !empty($_SESSION["error"])): ?>
    <div class="alert alert-danger rounded-5" role="alert">
        <?php echo $_SESSION["error"]; unset($_SESSION["error"]); ?>
    </div>
<?php endif; ?>

<?php if(isset($_GET["action"]) && $_GET["action"] === "logout"): ?>
    <div class="alert alert-success rounded-5" role="alert">کاربر محترم: شما موفقانه از سیستم خارج شدید!</div>
<?php endif; ?>



<!-- Success -->
<?php if(isset($_SESSION["error"]) && !empty($_SESSION["error"])): ?>
    <?php if($_SESSION["error"] !== ""): ?>
        <div class="toast-container position-fixed top-0 start-0 p-2" style="z-index: 1100;">
            <div class="toast show align-items-center text-bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                <div class="toast-body">
                    <?php echo $_SESSION["error"]; unset($_SESSION["error"]); ?>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>
<!-- Error -->
<?php if(isset($_SESSION["success"]) && !empty($_SESSION["success"])): ?>
    <?php if($_SESSION["success"] !== ""): ?>
        <div class="toast-container position-fixed top-0 start-0 p-2" style="z-index: 1100;">
            <div class="toast show align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                <div class="toast-body">
                    <?php echo $_SESSION["success"]; unset($_SESSION["success"]); ?>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>