<?php 

if(!isset($_SESSION)){
    session_start();
}

function sanitize_input($param){
    return htmlspecialchars(trim(strip_tags($param)), ENT_QUOTES, 'UTF-8');
}

function post_method_redirect($location){
    if(!empty($location)){
        $_SESSION["error"] = "کاربر محترم: درخواست ارسال اطلاعات، نامعتبر می باشد!";
        header("Location: $location");
        exit();
    }
}

function csrf_token_redirect($location){
    if(!empty($location)){
        $_SESSION["error"] = "کاربر محترم: توکن (CSRF) نامعتبر میباشد!";
        header("Location: $location ");
        exit();
    }
}

function success_authenticate_redirect($location){
    if(!empty($location)){
        $_SESSION["success"] = "محترم " . sanitize_input($_SESSION["employee_name"]) . " ورود با موفقیت انجام شد!";
        header("Location: $location");
        exit();
    }
}

function inactive_account_redirect($location){
    if(!empty($location)){
        $_SESSION["error"] = "کاربر محترم: حساب کاربری شما غیر فعال گردیده است!";
        header("Location: $location");
        exit();
    }
}

function incorrect_password_redirect($location){
    if(!empty($location)){
        $_SESSION["error"] = "لطفاً رمز عبور درست را وارد کنید!";
        header("Location: $location");
        exit();
    }
}

function incorrect_username_redirect($location){
    if(!empty($location)){
        $_SESSION["error"] = "لطفاً نام کاربری درست را وارد کنید!";
        header("Location: $location");
        exit();
    }
}

function try_catch_redirect($location){
    if(!empty($location)){
        $_SESSION["error"] = "مشکلی در اجرای دستور شما وجود دارد!";
        header("Location: $location");
        exit();
    }
}

function unknown_error_redirect($location){
    if(!empty($location)){
        $_SESSION["error"] = "مشکل ناشناخته رخ داده است!";
        header("Location: $location");
        exit();
    }
}

function restrict_case_redirect($location){
    if(!empty($location)){
        $_SESSION["error"] = "لطفاً ابتدا وارد حساب کاربری خود شوید!";
        header("Location: $location");
        exit();
    }
}

function add_done_redirect($location){
    if(!empty($location)){
        $_SESSION["success"] = "اطلاعات مورد نظر موفقانه در سیستم ثبت شد!";
        header("Location: $location");
        exit();
    }
}

function add_failed_redirect($location){
    if(!empty($location)){
        $_SESSION["error"] = "اطلاعات مورد نظر در سیستم ثبت نشد!";
        header("Location: $location");
        exit();
    }
}

function empty_redirect($location){
    if(!empty($location)){
        $_SESSION["error"] = "لطفاً ابتدا یک مورد را انتخاب نمائید!";
        header("Location: $location");
        exit();
    }
}

function edit_done_redirect($location){
    if(!empty($location)){
        $_SESSION["success"] = "اطلاعات مورد نظر موفقانه تصحیح شد!";
        header("Location: $location");
        exit();
    }
}

function meeting_done_redirect($location){
    if(!empty($location)){
        $_SESSION["success"] = "ملاقات مورد نظر موفقانه ثبت شد!";
        header("Location: $location");
        exit();
    }
}


function meeting_failed_redirect($location){
    if(!empty($location)){
        $_SESSION["danger"] = "ملاقات مورد نظر ثبت نشد، دوباره کوشش نمائید!";
        header("Location: $location");
        exit();
    }
}

function reject_done_redirect($location){
    if(!empty($location)){
        $_SESSION["success"] = "ملاقات مورد نظر رد شد!";
        header("Location: $location");
        exit();
    }
}

function reject_failed_redirect($location){
    if(!empty($location)){
        $_SESSION["danger"] = "ملاقات مورد نظر رد نشد، دوباره کوشش نمائید!";
        header("Location: $location");
        exit();
    }
}
function exit_done_redirect($location){
    if(!empty($location)){
        $_SESSION["success"] = "ثبت خروج موفقانه صورت گرفت!";
        header("Location: $location");
        exit();
    }
}

function exit_failed_redirect($location){
    if(!empty($location)){
        $_SESSION["danger"] = "ثبت خروج صورت نگرفت!";
        header("Location: $location");
        exit();
    }
}

function edit_failed_redirect($location){
    if(!empty($location)){
        $_SESSION["error"] = "هیچ تغیراتی اعمال نشد!";
        header("Location: $location");
        exit();
    }
}

function delete_done_redirect($location){
    if(!empty($location)){
        $_SESSION["success"] = "اطلاعات مورد نظر موفقانه حذف شد!";
        header("Location: $location");
        exit();
    }
}

function delete_failed_redirect($location){
    if(!empty($location)){
        $_SESSION["error"] = "اطلاعات مورد نظر حذف نشد!";
        header("Location: $location");
        exit();
    }
}

function find_failed_redirect($location){
    if(!empty($location)){
        $_SESSION["error"] = "هیچ مورد مشابه یافت نشد!";
        header("Location: $location");
        exit();
    }
}
