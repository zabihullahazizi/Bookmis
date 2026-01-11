<?php 

if(!isset($_SESSION)){
    session_start();
}

// Redirect functions
require_once "includes/redirect_function.php";

if(isset($_POST["login_btn"])) {

    // post method
    if($_SERVER["REQUEST_METHOD"] !== "POST"){
        post_method_redirect("login.php");
    } 

    // get post data
    $csrf_token = sanitize_input($_POST["csrf_token"]);
    $username = sanitize_input($_POST["username"]);
    $password = sanitize_input($_POST["password"]);

    // csrf token
    if($csrf_token !== $_SESSION["csrf_token"]){
        csrf_token_redirect("login.php");
    }

    require_once "controllers/loginController.php";
    $login = new LoginController($username, $password);

    $login_result = $login->loginCheck();

    switch($login_result):
        case 1004:
            success_authenticate_redirect("dashboard.php");
            break;
        case 1003:
            inactive_account_redirect("login.php");
            break;
        case 1002:
            incorrect_password_redirect("login.php");
            break;
        case 1001:
            incorrect_username_redirect("login.php");
            break;
        case 1000:
            try_catch_redirect("login.php");
            break;
        default:
            unknown_error_redirect("login.php");
            break;
    endswitch;
    

}




    

