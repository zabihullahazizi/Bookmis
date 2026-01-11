<?php 

require_once "layout/header.php";

if(!isset($_SESSION)){
    session_start();
}

if(!isset($_SESSION["csrf_token"]) || empty($_SESSION["csrf_token"])){
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

?>
<div class="row vw-100 vh-100 d-flex justify-content-center align-items-center bg-light">
    <div class="col-xl-4 col-lg-4 col-md-5 col-sm-11 col-xs-12">
        <main class="form-signin text-center m-auto">
            <div class="card shadow-lg border-1 rounded-5">
                <div class="card-body p-5">
                    <div class="row mb-2">
                        <div class="col">
                            <i class="fa-solid fa-user fa-4x mb-3 text-primary"></i>
                            <h4 class="mb-3 fw-normal text-dark">ورود به سیستم مدیریت اجرائیه</h4>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <?php require_once "includes/alerts.php"; ?>
                        </div>
                    </div>
                    <form action="<?php echo htmlspecialchars("authentication.php"); ?>" method="post" autocomplete="on">
                        
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control rounded-5" name="username" id="username" placeholder="name@example.com" required style="direction: rtl !important;"/>
                            <input type="hidden" name="csrf_token" id="csrf_token" value="<?php echo htmlspecialchars($_SESSION["csrf_token"] ?? ""); ?>">
                            <label for="floatingInput" class="text-muted">نام کاربری</label>
                        </div>

                        <div class="form-floating mb-3 position-relative">
                            <input type="password" class="form-control rounded-5" name="password" id="password" placeholder="Password" required style="direction: rtl !important;"/>
                            <label for="floatingPassword" class="text-muted">رمز عبور</label>
                            <button type="button" class="btn position-absolute end-0 top-50 translate-middle-y me-2" id="togglePassword" style="background: none; border: none; color: #6c757d;">
                                <i class="fa-solid fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col">
                                <button type="submit" name="login_btn" id="login_btn" class="btn btn-outline-primary rounded-5 w-100 py-3 rounded-3 fw-bold">ورود به سیستم</button>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col">
                                <a href="index.php" class="">برگشت</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordField = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    });

    setTimeout(() => {
        const url = new URL(window.location.href);

        // حذف پارامتر
        url.searchParams.delete('action');

        // تغییر URL بدون رفرش
        window.history.replaceState({}, document.title, url.toString());
    }, 3000); // 3000 میلی‌ثانیه = 3 ثانیه

</script>

<?php require_once "layout/footer.php"; ?>