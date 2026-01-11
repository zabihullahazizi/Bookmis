<?php require_once "layout/header.php"; ?>
<?php require_once "includes/jdf.inc.php"; ?>
<!-- Mobile Menu Toggle Button -->
<button class="menu-toggle-btn" id="menuToggle">
    <i class="fas fa-list"></i>
</button> 
<!-- Sidebar Overlay for Mobile -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Main Content -->
<div class="container">

<!-- Header with Tabs -->
<div class="card mb-4">
    <div class="card-header border-0 pt-3">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h3 class="header-title mb-0">سیستم مدیریت اجرائیه</h3>
                <p class="text-muted mb-0">آمار و اطلاعات سیستم - <?php echo jdate("Y/m/d"); ?> هـ.ش</p>
            </div>
            <div class="d-flex align-items-center">
                <!-- Search Box -->
                <div class="input-group me-3" style="width: 300px;">
                    <input type="text" class="form-control" placeholder="جستجو در اسناد، نامه‌ها، کاربران...">
                    <button class="btn btn-outline-secondary" type="button">
                        <i class="fa-solid fa-search mt-1"></i>
                    </button>
                </div>
                <!-- Add Button (Optional - if you still want it) -->
                <a href="logout.php" class="btn btn-outline-secondary" onclick="return confirm('کاربر محترم! آیا مطمئن هستید، از سیستم خارج شوید؟')">
                    خروج از سیستم
                </a>
            </div>
        </div>
    </div>
    
    <!-- Tabs Menu -->
    <div class="card-body pt-0 pb-2">
        <ul class="nav nav-tabs" id="managementTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="dashboard-tab" data-bs-toggle="tab" data-bs-target="#dashboard" type="button" role="tab">
                    <i class="fa-solid fa-chart-line me-1"></i> داشبورد
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="documents-tab" data-bs-toggle="tab" data-bs-target="#documents" type="button" role="tab">
                    <i class="fa-solid fa-file-alt me-1"></i> اسناد
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="reports-tab" data-bs-toggle="tab" data-bs-target="#reports" type="button" role="tab">
                    <i class="fa-solid fa-chart-bar me-1"></i> گزارشات
                </button>
            </li>
        </ul>
    </div>
</div>

<!-- Tab Contents -->
<div class="tab-content" id="managementTabsContent">
    <div class="tab-pane fade show active" id="dashboard" role="tabpanel">
        <!-- محتوای داشبورد -->
        <?php require_once "layout/boxes.php"; ?>
        <?php require_once "layout/general-view.php"; ?>
        <?php require_once "layout/recent-view.php"; ?>
    </div>
    
    <div class="tab-pane fade" id="documents" role="tabpanel">
        <!-- محتوای بخش اسناد -->
<div class="">
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h4 class="mb-0">لیست تمام اسناد</h4>
                    <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasWithBothOptions" aria-controls="offcanvasWithBothOptions">
                        <i class="fa-solid fa-plus me-2"></i>ثبت سند جدید
                    </button>
                </div>
                <div class="card-body">
                    <!-- محتوای لیست اسناد -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Offcanvas فرم ثبت سند -->
<div class="offcanvas offcanvas-end" style="width: 700px;" data-bs-scroll="true" tabindex="-1" id="offcanvasWithBothOptions" aria-labelledby="offcanvasWithBothOptionsLabel">
    <div class="offcanvas-header bg-light">
        <h5 class="offcanvas-title fw-bold text-primary" id="offcanvasWithBothOptionsLabel">
            <i class="fas fa-file-alt me-2"></i>ثبت سند جدید
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <form action="" method="post" class="needs-validation" novalidate autocomplete="off" enctype="multipart/form-data">
            
            <!-- بخش 1: اطلاعات مرسل الیه -->
            <fieldset class="border p-3 mb-4 rounded">
                <legend class="w-auto px-2 fw-bold text-primary">
                    <i class="fas fa-user-friends me-2"></i>اطلاعات مرسل الیه
                </legend>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="receiver_administration_id" class="form-label">
                            <i class="fas fa-building me-1"></i> اداره گیرنده
                            <span class="text-danger">*</span>
                        </label>
                        <select name="receiver_administration_id" id="receiver_administration_id" class="form-select" required>
                            
                        </select>
                        <div class="invalid-feedback">لطفاً اداره گیرنده را انتخاب نمایید</div>
                    </div>
                    <div class="col-md-6">
                        <label for="receiver_department_id" class="form-label">
                            <i class="fas fa-sitemap me-1"></i> ریاست/بخش گیرنده
                            <span class="text-danger">*</span>
                        </label>
                        <select name="receiver_department_id" id="receiver_department_id" class="form-select" disabled required>
                            
                        </select>
                        <div class="invalid-feedback">لطفاً ریاست گیرنده را انتخاب نمایید</div>
                    </div>
                </div>
            </fieldset>
            <!-- پایان بخش اطلاعات مرسل الیه -->
            
            <!-- بخش 2: اطلاعات مرسل -->
            <fieldset class="border p-3 mb-4 rounded">
                <legend class="w-auto px-2 fw-bold text-primary">
                    <i class="fas fa-user me-2"></i>اطلاعات مرسل
                </legend>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="sender_administration_id" class="form-label">
                            <i class="fas fa-building me-1"></i> اداره ارسال کننده
                            <span class="text-danger">*</span>
                        </label>
                        <select name="sender_administration_id" id="sender_administration_id" class="form-select" required>
                            <option value="" selected disabled>انتخاب کنید</option>
                        </select>
                        <div class="invalid-feedback">لطفاً اداره ارسال کننده را انتخاب نمایید</div>
                    </div>
                    <div class="col-md-6">
                        <label for="sender_department_id" class="form-label">
                            <i class="fas fa-sitemap me-1"></i> ریاست/بخش ارسال کننده
                            <span class="text-danger">*</span>
                        </label>
                        <select name="sender_department_id" id="sender_department_id" class="form-select" required>
                            <option value="" selected>انتخاب کنید</option>
                        </select>
                        <div class="invalid-feedback">لطفاً ریاست ارسال کننده را انتخاب نمایید</div>
                    </div>
                </div>
            </fieldset>
            <!-- پایان بخش اطلاعات مرسل -->
            
            <!-- بخش 3: اطلاعات پایه سند -->
            <fieldset class="border p-3 mb-4 rounded">
                <legend class="w-auto px-2 fw-bold text-primary">
                    <i class="fas fa-info-circle me-2"></i>اطلاعات پایه سند
                </legend>
                
                <!-- نوعیت سند و نوعیت مکتوب -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="fas fa-file-signature me-1"></i> نوعیت سند
                            <span class="text-danger">*</span>
                        </label>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="document_type" id="maktoob" value="مکتوب" checked>
                            <label class="form-check-label" for="maktoob">
                                <i class="fas fa-envelope me-1"></i>مکتوب
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="document_type" id="estilam" value="استعلام">
                            <label class="form-check-label" for="estilam">
                                <i class="fas fa-question-circle me-1"></i>استعلام
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="document_type" id="paishnihad" value="پیشنهاد">
                            <label class="form-check-label" for="paishnihad">
                                <i class="fas fa-lightbulb me-1"></i>پیشنهاد
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="document_type" id="farman" value="فرمان">
                            <label class="form-check-label" for="farman">
                                <i class="fas fa-gavel me-1"></i>فرمان
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="document_type" id="hokm" value="حکم">
                            <label class="form-check-label" for="hokm">
                                <i class="fas fa-balance-scale me-1"></i>حکم
                            </label>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">
                            <i class="fas fa-exchange-alt me-1"></i> جهت مکتوب
                            <span class="text-danger">*</span>
                        </label>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="maktoob_type" id="sadira" value="صادره" checked>
                            <label class="form-check-label" for="sadira">
                                <i class="fas fa-paper-plane me-1"></i>صادره
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="maktoob_type" id="warida" value="وارده">
                            <label class="form-check-label" for="warida">
                                <i class="fas fa-inbox me-1"></i>وارده
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="maktoob_type" id="no_one" value="هیچکدام">
                            <label class="form-check-label" for="no_one">
                                <i class="fas fa-minus-circle me-1"></i>هیچکدام
                            </label>
                        </div>
                    </div>
                </div>
                
                <!-- شماره‌های سند -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="maktoob_number" class="form-label">
                            <i class="fas fa-hashtag me-1"></i> شماره سند
                            <span class="text-success">*</span>
                        </label>
                        <input type="text" name="maktoob_number" id="maktoob_number" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label for="rasidat_number" class="form-label">
                            <i class="fas fa-list-ol me-1"></i> شماره رسیدات
                            <span class="text-success">*</span>
                        </label>
                        <input type="text" name="rasidat_number" id="rasidat_number" class="form-control">
                    </div>
                </div>

                <!-- اولویت سند-->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="maktoob_proirity" class="form-label">
                            <i class="fas fa-hashtag me-1"></i> اولویت سند
                            <span class="text-success">*</span>
                        </label>
                        <div class="form-check">
                            <label for="normal" class="form-check-label">عادی</label>
                            <input type="radio" name="maktoob_proirity" id="normal" vlaue="عادی" class="form-check-input" checked>
                        </div>
                        <div class="form-check">
                            <label for="emergency" class="form-check-label">عاجل</label>
                            <input type="radio" name="maktoob_proirity" id="emergency" vlaue="عاجل" class="form-check-input">
                        </div>
                        <div class="form-check">
                            <label for="agreement" class="form-check-label">اطمینانیه</label>
                            <input type="radio" name="maktoob_proirity" id="agreement" vlaue="اطمینانیه" class="form-check-input">
                        </div>
                        <div class="form-check">
                            <label for="notice" class="form-check-label">ابلاغیه</label>
                            <input type="radio" name="maktoob_proirity" id="notice" vlaue="ابلاغیه" class="form-check-input">
                        </div>
                        <div class="form-check">
                            <label for="other" class="form-check-label">سایر</label>
                            <input type="radio" name="maktoob_proirity" id="other" vlaue="سایر" class="form-check-input">
                        </div>
                    </div>
                </div>
                
                <!-- تاریخ‌های سند -->
                <div class="row mb-3 datetime-wrapper">
                    <div class="col-md-6">
                        <label for="send_date" class="form-label">
                            <i class="fas fa-calendar-alt me-1"></i> تاریخ صدور
                            <span class="text-success">*</span>
                        </label>
                        <input type="text" name="send_date" id="send_date" class="form-control hijri-date-input">
                    </div>
                    <div class="col-md-6">
                        <label for="receive_date" class="form-label">
                            <i class="fas fa-calendar-check me-1"></i> تاریخ دریافت
                            <span class="text-success">*</span>
                        </label>
                        <input type="text" name="receive_date" id="receive_date" data-jdp class="form-control hijri-date-input">
                    </div>
                </div>
                
                <!-- موضوع و حوزه سند -->
                <div class="row mb-3">
                    <div class="col-md-8">
                        <label for="document_title" class="form-label">
                            <i class="fas fa-heading me-1"></i> موضوع سند
                            <span class="text-success">*</span>
                        </label>
                        <textarea name="document_title" id="document_title" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="fas fa-globe me-1"></i> حوزه سند
                            <span class="text-danger">*</span>
                        </label>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="is_inside" id="inside" value="داخلی" checked>
                            <label class="form-check-label" for="inside">
                                <i class="fas fa-home me-1"></i>داخلی
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="is_inside" id="outinside" value="بیرونی">
                            <label class="form-check-label" for="outinside">
                                <i class="fas fa-external-link-alt me-1"></i>بیرونی
                            </label>
                        </div>
                    </div>
                </div>
            </fieldset>
            <!-- پایان بخش اطلاعات پایه سند -->
            
            <!-- بخش 4: اطلاعات امضاء کننده -->
            <fieldset class="border p-3 mb-4 rounded">
                <legend class="w-auto px-2 fw-bold text-primary">
                    <i class="fas fa-signature me-2"></i>اطلاعات امضاء کننده
                </legend>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="signatory_name" class="form-label">
                            <i class="fas fa-user-edit me-1"></i> نام امضاء کننده
                            <span class="text-success">*</span>
                        </label>
                        <input type="text" name="signatory_name" id="signatory_name" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label for="signatory_position" class="form-label">
                            <i class="fas fa-user-tie me-1"></i> سمت امضاء کننده
                            <span class="text-success">*</span>
                        </label>
                        <input type="text" name="signatory_position" id="signatory_position" class="form-control">
                    </div>
                </div>
            </fieldset>
            <!-- پایان بخش اطلاعات امضاء کننده -->
            
            <!-- بخش 5: اطلاعات بایگانی -->
            <fieldset class="border p-3 mb-4 rounded">
                <legend class="w-auto px-2 fw-bold text-primary">
                    <i class="fas fa-archive me-2"></i>اطلاعات بایگانی
                </legend>
                
                <!-- بایگانی ریاست -->
                <div class="row mb-3 datetime-wrapper">
                    <div class="col-12">
                        <h6 class="border-bottom pb-2 mb-3">
                            <i class="fas fa-sitemap me-2"></i>بایگانی ریاست
                        </h6>
                    </div>
                    <div class="col-md-6">
                        <label for="department_archive_id" class="form-label">
                            <i class="fas fa-hashtag me-1"></i> شماره قید وارده (ریاست)
                            <span class="text-success">*</span>
                        </label>
                        <input type="text" name="department_archive_id" id="department_archive_id" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label for="department_archive_date" class="form-label">
                            <i class="fas fa-calendar me-1"></i> تاریخ قید وارده (ریاست)
                            <span class="text-success">*</span>
                        </label>
                        <input type="text" name="department_archive_date" id="department_archive_date" class="form-control hijri-date-input">
                    </div>
                </div>
                
                <!-- بایگانی اداره اسناد -->
                <div class="row mb-2 datetime-wrapper">
                    <div class="col-12">
                        <h6 class="border-bottom pb-2 mb-3">
                            <i class="fas fa-building me-2"></i>بایگانی اداره اسناد
                        </h6>
                    </div>
                    <div class="col-md-6">
                        <label for="administration_archive_id" class="form-label">
                            <i class="fas fa-hashtag me-1"></i> شماره قید وارده (اسناد)
                            <span class="text-success">*</span>
                        </label>
                        <input type="text" name="administration_archive_id" id="administration_archive_id" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label for="administration_archive_date" class="form-label">
                            <i class="fas fa-calendar me-1"></i> تاریخ قید وارده (اسناد)
                            <span class="text-success">*</span>
                        </label>
                        <input type="text" name="administration_archive_date" id="administration_archive_date" class="form-control hijri-date-input">
                    </div>
                </div>
            </fieldset>
            <!-- پایان بخش اطلاعات بایگانی -->
            
            <!-- بخش 6: اطلاعات اجراآت و فایل -->
            <fieldset class="border p-3 mb-4 rounded">
                <legend class="w-auto px-2 fw-bold text-primary">
                    <i class="fas fa-tasks me-2"></i>اطلاعات اجراآت و فایل
                </legend>
                
                <!-- اجراآت انجام شده -->
                <div class="row mb-3">
                    <div class="col-12">
                        <label for="performance" class="form-label">
                            <i class="fas fa-clipboard-check me-1"></i> اجراآت انجام شده
                            <span class="text-success">*</span>
                        </label>
                        <textarea name="performance" id="performance" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                
                <!-- اطلاعات دوسیه و فایل -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="file_id" class="form-label">
                            <i class="fas fa-folder me-1"></i> شماره دوسیه
                            <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="file_id" id="file_id" class="form-control" required>
                        <div class="invalid-feedback">لطفاً شماره دوسیه را وارد نمایید</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="document_link" class="form-label">
                            <i class="fas fa-file-pdf me-1"></i> فایل PDF سند
                            <span class="text-danger">*</span>
                        </label>
                        <input type="file" name="document_link" id="document_link" class="form-control" accept=".pdf" required>
                        <div class="invalid-feedback">لطفاً فایل سند را انتخاب نمایید</div>
                    </div>
                </div>
            </fieldset>
            <!-- پایان بخش اطلاعات اجراآت و فایل -->
            
            <!-- توضیحات نمادها -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="alert alert-info">
                        <div class="row">
                            <div class="col-md-6">
                                <small><span class="text-danger">*</span> فیلدهای ضروری (اجباری)</small>
                            </div>
                            <div class="col-md-6">
                                <small><span class="text-success">*</span> فیلدهای اختیاری</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- دکمه‌های اقدام -->
            <div class="row mt-4">
                <div class="col-12 d-flex justify-content-between">
                    <button type="submit" class="btn btn-lg btn-primary" id="document_add_btn">
                        <i class="fas fa-save me-2"></i>ثبت سند
                    </button>
                    <button type="reset" class="btn btn-lg btn-outline-secondary" id="document_reset_btn">
                        <i class="fas fa-redo me-2"></i>پاک کردن فرم
                    </button>
                    <button type="button" class="btn btn-lg btn-outline-danger" data-bs-dismiss="offcanvas">
                        <i class="fas fa-times me-2"></i>انصراف
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
    </div>
    
    <div class="tab-pane fade" id="reports" role="tabpanel">
        <!-- محتوای بخش گزارشات -->
        <div class="alert alert-info mt-3">
            <i class="fa-solid fa-info-circle me-2"></i>
            محتوای بخش گزارشات - این قسمت می‌تواند گزارشات مختلف سیستم را نمایش دهد.
        </div>
    </div>
    
</div>
<!-- Toast contrainer -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100;">
    <div class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true" id="successToast">
        <div class="d-flex">
        <div class="toast-body">
            <span id="successMsg"></span>
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
    <div class="toast align-items-center text-bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true" id="errorToast">
        <div class="d-flex">
        <div class="toast-body">
            <span id="errorMsg"></span>
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
<!-- Toast contrainer -->
<?php require_once "layout/footer.php"; ?>

