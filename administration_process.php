<?php 
if(!isset(($_SESSION))){
    session_start();
}

// Include Administration Controller
require_once "controllers/administrationController.php";
$administration = new AdministrationController();

// Fetch all data
if(isset($_GET["action"]) && $_GET["action"] === "fetchData") {
    $data = $administration->fetch_all();
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode(["data" => $data]);
    exit;
}

// Insert Data
if(isset($_GET["action"]) && $_GET["action"] === "insertData") {
    $administration_name = $_POST["administration_name"];
    $employee_id = $_SESSION["employee_id"];
    $employee_name = $_SESSION["employee_name"];
    
    $data = [
        "administration_name" => $administration_name,
        "creator_id"          => $employee_id,
        "creator_name"        => $employee_name
    ];

    if($administration->store($data)) {
        echo json_encode(["statusCode" => 200, "message" => "اطلاعات مورد نظر موفقانه ثبت شد!"]);
        exit;
    }else{
        echo json_encode(["statusCode" => 300, "message" => "اطلاعات مورد نظر ثبت نشد!"]);
        exit;
    }

}

if(isset($_GET["action"]) && $_GET["action"] === "fetchDepartmentsbyAdministration") {
    $receiver_administration_id = $_POST["receiver_administration_id"];
    $row_departments = $administration->fetch_some($receiver_administration_id) ?? [];
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(["data" => $row_departments]);
    exit;
}